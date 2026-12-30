<?php

namespace App\Http\Controllers;

use App\Models\{Appointment, ClinicNotification, ClinicSite, Patient, User};
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SiteController extends Controller
{
    public static function templates(): array
    {
        $file = public_path('demos/manifest.json');

        return is_file($file) ? array_column(json_decode(file_get_contents($file), true), null, 'id') : [];
    }

    public static function clinicSite(): ?ClinicSite
    {
        return ClinicSite::whereIn('user_id', User::where('clinic_id', clinic_id())->select('id'))->latest('updated_at')->first();
    }

    public function clinic()
    {
        $site = self::clinicSite();

        return $site ? $this->show($site->slug) : redirect()->route('demos');
    }

    public function landing()
    {
        return view('site.landing', ['templates' => self::templates()]);
    }

    public function my(Request $r)
    {
        if ($r->user()->role !== 'client') {
            abort_unless($r->user()->hasRole('doctor'), 403);

            return view('site.manage', ['site' => self::clinicSite(), 'templates' => self::templates()]);
        }

        return view('site.choose', ['site' => ClinicSite::where('user_id', $r->user()->id)->first(), 'templates' => self::templates(),
            'bookings' => DB::table('site_bookings')->join('clinic_sites', 'clinic_sites.id', '=', 'clinic_site_id')
                ->where('user_id', $r->user()->id)->latest('site_bookings.id')->limit(50)
                ->get(['site_bookings.name', 'site_bookings.phone', 'date', 'note'])]);
    }

    public function save(Request $r)
    {
        if ($r->user()->role !== 'client') {
            abort_unless($r->user()->hasRole('doctor'), 403);
            $layout = $r->validate(['layout' => ['required', Rule::in([...array_keys(config('demos.layouts')), ...array_keys(self::templates())])]])['layout'];
            $site = self::clinicSite() ?? new ClinicSite(['user_id' => $r->user()->id, 'slug' => Str::lower(Str::random(8))]);
            $site->fill([
                'layout' => $layout,
                'specialty' => $r->input('specialty', 'dental'),
                'name' => setting('clinic_name', config('app.name')),
                'phone' => setting('clinic_phone'),
                'address' => setting('clinic_address'),
            ]);
            abort_unless(config("demos.specialties.{$site->specialty}"), 422);
            $site->touch();

            return back()->with('success', t('تم اعتماد التصميم لموقع العيادة'));
        }

        $data = $r->validate([
            'name' => 'required|string|max:100',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:190',
            'specialty' => ['required', Rule::in(array_keys(config('demos.specialties')))],
            'layout' => ['required', Rule::in([...array_keys(config('demos.layouts')), ...array_keys(self::templates())])],
        ]);
        $site = ClinicSite::firstOrNew(['user_id' => $r->user()->id]);
        $site->slug ??= Str::lower(Str::random(8));
        $site->fill($data)->save();

        return back()->with('success', t('تم حفظ موقع عيادتك'));
    }

    public function show(string $slug)
    {
        $site = ClinicSite::where('slug', $slug)->firstOrFail();
        app()->instance('clinic.id', (int) User::findOrFail($site->user_id)->clinic_id);
        apply_country();

        if (User::where('id', $site->user_id)->where('role', '!=', 'client')->exists()) {
            $site->name = setting('clinic_name', $site->name);
            $site->phone = setting('clinic_phone', $site->phone);
            $site->address = setting('clinic_address', $site->address);
        }

        if ($t = self::templates()[$site->layout] ?? null) {
            return $this->page($t, $site->only('name', 'phone', 'address') + ['real' => true, 'logo' => setting('clinic_logo') ? asset(setting('clinic_logo')) : null], $slug);
        }

        return $this->render($site->specialty, $site->layout, $site->only('name', 'phone', 'address'), $slug);
    }

    public function preview(string $specialty, string $layout)
    {
        return $this->render($specialty, $layout, ['name' => t('اسم عيادتك'), 'phone' => null, 'address' => null]);
    }

    public function template(string $id)
    {
        abort_unless($t = self::templates()[$id] ?? null, 404);

        return $this->page($t, ['name' => $t['name'], 'phone' => '01000000000', 'address' => t('عنوان العيادة'), 'real' => false]);
    }

    public function book(Request $r, string $slug)
    {
        $site = ClinicSite::where('slug', $slug)->firstOrFail();
        app()->instance('clinic.id', (int) User::findOrFail($site->user_id)->clinic_id);
        apply_country();
        $data = $r->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:30',
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required|date_format:H:i',
            'note' => 'nullable|string|max:500',
            'email' => 'nullable|email|max:190',
            'service' => 'nullable|string|max:50',
        ]);
        if (User::where('id', $site->user_id)->where('role', '!=', 'client')->exists()) {
            $start = setting('work_start', '09:00');
            $end = setting('work_end', '21:00');
            // يدعم الدوام الذي يمتد بعد منتصف الليل
            $open = $start <= $end ? ($data['time'] >= $start && $data['time'] < $end) : ($data['time'] >= $start || $data['time'] < $end);
            if (! $open) {
                throw \Illuminate\Validation\ValidationException::withMessages(['time' => t('الحجز متاح من :from إلى :to', ['from' => $start, 'to' => $end])]);
            }
            if ($data['date'] === today()->toDateString() && $data['time'] <= now()->format('H:i')) {
                throw \Illuminate\Validation\ValidationException::withMessages(['time' => t('هذا الوقت انتهى، اختر وقتاً لاحقاً')]);
            }
            $taken = Appointment::where('date', $data['date'])->where('time', $data['time'])->whereNotIn('status', ['cancelled', 'no_show'])->get(['doctor_id']);
            $doctors = \App\Models\Doctor::where('active', true)->orderBy('id')->pluck('id');
            $doctorId = $doctors->diff($taken->pluck('doctor_id'))->first();
            // الحجز بدون طبيب محدد يشغل مكاناً أيضاً
            if (! $doctorId || $taken->count() >= $doctors->count()) {
                throw \Illuminate\Validation\ValidationException::withMessages(['time' => t('هذا الموعد محجوز، اختر وقتاً آخر')]);
            }
            $patient = Patient::firstWhere(['phone' => $data['phone'], 'name' => $data['name']])
                ?? Patient::create(['code' => Patient::nextCode(), 'name' => $data['name'], 'phone' => $data['phone']]);
            if (! $patient->email && ! empty($data['email'])) {
                $patient->update(['email' => $data['email']]);
            }
            Appointment::create(['patient_id' => $patient->id, 'doctor_id' => $doctorId, 'date' => $data['date'], 'time' => $data['time'], 'status' => 'pending', 'type' => $data['service'] ?? t('كشف'), 'notes' => trim(t('حجز من الموقع. ').($data['note'] ?? ''))]);
            ClinicNotification::send(t('حجز جديد من الموقع'), $data['name'].t(' يوم ').fdate($data['date']).t(' الساعة ').$data['time'], 'success', route('patients.show', $patient));
            if (! empty($data['email'])) {
                try {
                    \Illuminate\Support\Facades\Mail::send('mail.booking', ['d' => $data, 'clinic' => setting('clinic_name', 'Turath Med'), 'phone' => setting('clinic_phone')], fn ($m) => $m->to($data['email'])->subject(t('موعدك في ').setting('clinic_name', 'Turath Med')));
                } catch (\Throwable $e) {
                    report($e);
                }
            }
        } else {
            $data['note'] = trim($data['time'].' '.($data['note'] ?? ''));
            unset($data['time']);
            DB::table('site_bookings')->insert($data + ['clinic_site_id' => $site->id, 'created_at' => now(), 'updated_at' => now()]);
        }

        \App\Support\FormMailer::send(t('طلب حجز جديد'), ['name' => $r->name, 'phone' => $r->phone, 'date' => $r->date, 'time' => $r->time, 'note' => $r->note]);

        return redirect()->to(route('site.show', $slug))->with('booked', true);
    }

    private function page(array $t, array $clinic, ?string $slug = null)
    {
        $html = file_get_contents(public_path($t['path']));
        $base = '<base href="'.e(asset(dirname($t['path']))).'/">';
        $html = preg_replace_callback('/<head[^>]*>/i', fn ($m) => $m[0].$base, $html, 1);
        if ($clinic['real']) {
            $html = preg_replace_callback('#<title>.*?</title>#is', fn () => '<title>'.e($clinic['name']).'</title>', $html, 1);
        }
        $widgets = view('site.widgets', compact('clinic', 'slug'))->render();
        $script = view('site.inject', compact('clinic'))->render();
        $at = strripos($html, '<footer') ?: strripos($html, '</body>') ?: strlen($html);
        $html = substr_replace($html, $widgets, $at, 0);
        $end = strripos($html, '</body>') ?: strlen($html);

        return response(substr_replace($html, $script, $end, 0));
    }

    private function render(string $specialty, string $layout, array $clinic, ?string $slug = null)
    {
        $s = config("demos.specialties.$specialty");
        abort_unless($s && config("demos.layouts.$layout"), 404);

        return view("demos.$layout", compact('s', 'clinic', 'slug'));
    }
}

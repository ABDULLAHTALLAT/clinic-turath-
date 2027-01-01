<?php

namespace App\Http\Controllers;

use App\Models\{Appointment, ClinicNotification, ClinicSite, Patient, User};
use App\Support\{Booking, WhatsApp};
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;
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

    /** المواعيد المتاحة ليوم واحد، للساعة في صفحة الحجز. لا تكشف أي بيانات مرضى. */
    public function slots(Request $r, string $slug)
    {
        $this->useClinic(ClinicSite::where('slug', $slug)->firstOrFail());
        $date = $r->validate(['date' => 'required|date_format:Y-m-d'])['date'];

        return response()->json(['slots' => Booking::slots($date)]);
    }

    private function useClinic(ClinicSite $site): bool
    {
        $owner = User::findOrFail($site->user_id);
        app()->instance('clinic.id', (int) $owner->clinic_id);
        apply_country();

        return $owner->role !== 'client';
    }

    public function book(Request $r, string $slug)
    {
        $site = ClinicSite::where('slug', $slug)->firstOrFail();
        $real = $this->useClinic($site);
        $cfg = Booking::config();
        $data = $r->validate(Booking::rules(), [
            'date.before_or_equal' => t('الحجز متاح حتى :date', ['date' => Booking::lastDay()->toDateString()]),
        ]);
        $answers = [];
        foreach ($cfg['custom'] as $i => $f) {
            if (filled($data['custom'][$i] ?? null)) {
                $answers[] = $f['label'].': '.$data['custom'][$i];
            }
        }
        unset($data['custom']);
        $note = trim(implode(' | ', array_filter([$data['note'] ?? null, ...$answers])));
        $done = ['name' => $data['name'], 'date' => $data['date'], 'time' => $data['time'] ?? null, 'number' => null];

        if ($real) {
            // قفل قصير حتى لا يأخذ شخصان نفس الموعد
            $done = Cache::lock('book:'.clinic_id().':'.$data['date'], 10)->block(5, function () use ($data, $note, $cfg, $done) {
                $free = array_column(array_filter(Booking::slots($data['date']), fn ($s) => $s['free']), 't');
                $time = $cfg['mode'] === 'queue' ? ($free[0] ?? null) : $data['time'];
                if (! $time || ! in_array($time, $free, true)) {
                    throw ValidationException::withMessages(['time' => $cfg['mode'] === 'queue' ? t('لا توجد أماكن في هذا اليوم، اختر يوماً آخر') : t('هذا الموعد غير متاح، اختر وقتاً آخر')]);
                }
                $taken = Appointment::whereDate('date', $data['date'])->whereNotIn('status', ['cancelled', 'no_show'])->get(['doctor_id', 'time']);
                $busy = $taken->filter(fn ($a) => substr((string) $a->time, 0, 5) === $time)->pluck('doctor_id');
                $doctorId = \App\Models\Doctor::where('active', true)->orderBy('id')->pluck('id')->diff($busy)->first();

                $patient = Patient::firstWhere(['phone' => $data['phone'], 'name' => $data['name']])
                    ?? Patient::create(['code' => Patient::nextCode(), 'name' => $data['name'], 'phone' => $data['phone']]);
                if (! $patient->email && ! empty($data['email'])) {
                    $patient->update(['email' => $data['email']]);
                }
                $a = Appointment::create(['patient_id' => $patient->id, 'doctor_id' => $doctorId, 'date' => $data['date'], 'time' => $time, 'status' => 'pending', 'type' => $data['service'] ?? t('كشف'), 'notes' => trim(t('حجز من الموقع. ').$note)]);
                ClinicNotification::send(t('حجز جديد من الموقع'), $data['name'].t(' يوم ').fdate($data['date']).t(' الساعة ').$time, 'success', route('appointments.index', ['date' => $data['date']]));
                WhatsApp::newBooking($a);

                return ['time' => $time, 'number' => $cfg['mode'] === 'queue' ? $taken->count() + 1 : null] + $done;
            });
            if (! empty($data['email'])) {
                try {
                    \Illuminate\Support\Facades\Mail::send('mail.booking', ['d' => ['time' => $done['time']] + $data, 'clinic' => setting('clinic_name', 'Turath Med'), 'phone' => setting('clinic_phone')], fn ($m) => $m->to($data['email'])->subject(t('موعدك في ').setting('clinic_name', 'Turath Med')));
                } catch (\Throwable $e) {
                    report($e);
                }
            }
        } else {
            DB::table('site_bookings')->insert([
                'clinic_site_id' => $site->id, 'name' => $data['name'], 'phone' => $data['phone'], 'date' => $data['date'],
                'note' => mb_substr(trim(($data['time'] ?? '').' '.$note), 0, 500), 'created_at' => now(), 'updated_at' => now(),
            ]);
        }

        \App\Support\FormMailer::send(t('طلب حجز جديد'), ['name' => $data['name'], 'phone' => $data['phone'], 'date' => $data['date'], 'time' => $done['time'], 'note' => $note]);

        return redirect()->to(route('site.show', $slug))->with('booked', $done);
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

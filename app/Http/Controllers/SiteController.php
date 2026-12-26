<?php

namespace App\Http\Controllers;

use App\Models\{ClinicSite, User};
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

    public function landing()
    {
        return view('site.landing', ['templates' => self::templates()]);
    }

    public function showRegister()
    {
        return view('site.register');
    }

    public function register(Request $r)
    {
        $data = $r->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
        ]);
        Auth::login(User::create($data + ['role' => 'client']));
        $r->session()->regenerate();

        return redirect()->route('site.my');
    }

    public function my(Request $r)
    {
        return view('site.choose', ['site' => ClinicSite::where('user_id', $r->user()->id)->first(), 'templates' => self::templates(),
            'bookings' => DB::table('site_bookings')->join('clinic_sites', 'clinic_sites.id', '=', 'clinic_site_id')
                ->where('user_id', $r->user()->id)->latest('site_bookings.id')->limit(50)
                ->get(['site_bookings.name', 'site_bookings.phone', 'date', 'note'])]);
    }

    public function save(Request $r)
    {
        $data = $r->validate([
            'name' => 'required|string|max:100',
            'phone' => 'nullable|string|max:30',
            'languages' => 'required|array|min:1',
            'languages.*' => 'in:ar,en,tr,fr',
            'address' => 'nullable|string|max:190',
            'specialty' => ['required', Rule::in(array_keys(config('demos.specialties')))],
            'layout' => ['required', Rule::in([...array_keys(config('demos.layouts')), ...array_keys(self::templates())])],
        ]);
        $site = ClinicSite::firstOrNew(['user_id' => $r->user()->id]);
        $site->slug ??= Str::lower(Str::random(8));
        $data['languages'] = implode(',', $data['languages']);
        $site->fill($data)->save();

        return back()->with('success', 'تم حفظ موقع عيادتك');
    }

    public function show(string $slug)
    {
        $site = ClinicSite::where('slug', $slug)->firstOrFail();

        if ($t = self::templates()[$site->layout] ?? null) {
            return $this->page($t, $site->only('name', 'phone', 'address', 'languages') + ['real' => true], $slug);
        }

        return $this->render($site->specialty, $site->layout, $site->only('name', 'phone', 'address', 'languages'), $slug);
    }

    public function preview(string $specialty, string $layout)
    {
        return $this->render($specialty, $layout, ['name' => 'اسم عيادتك', 'phone' => null, 'address' => null]);
    }

    public function template(string $id)
    {
        abort_unless($t = self::templates()[$id] ?? null, 404);

        return $this->page($t, ['name' => $t['name'], 'phone' => '01000000000', 'address' => 'عنوان العيادة', 'real' => false]);
    }

    public function book(Request $r, string $slug)
    {
        $site = ClinicSite::where('slug', $slug)->firstOrFail();
        $data = $r->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:30',
            'date' => 'required|date|after_or_equal:today',
            'note' => 'nullable|string|max:500',
        ]);
        DB::table('site_bookings')->insert($data + ['clinic_site_id' => $site->id, 'created_at' => now(), 'updated_at' => now()]);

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
        $clinic['src'] = 'en';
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

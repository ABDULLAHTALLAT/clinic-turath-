<?php

namespace App\Http\Controllers;

use App\Models\{ClinicSite, User};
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
        return view('site.choose', ['site' => ClinicSite::where('user_id', $r->user()->id)->first(), 'templates' => self::templates()]);
    }

    public function save(Request $r)
    {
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

        return back()->with('success', 'تم حفظ موقع عيادتك');
    }

    public function show(string $slug)
    {
        $site = ClinicSite::where('slug', $slug)->firstOrFail();

        if ($t = self::templates()[$site->layout] ?? null) {
            return view('site.frame', ['title' => $site->name, 'src' => asset($t['path'])]);
        }

        return $this->render($site->specialty, $site->layout, $site->only('name', 'phone', 'address'));
    }

    public function preview(string $specialty, string $layout)
    {
        return $this->render($specialty, $layout, ['name' => 'اسم عيادتك', 'phone' => null, 'address' => null]);
    }

    private function render(string $specialty, string $layout, array $clinic)
    {
        $s = config("demos.specialties.$specialty");
        abort_unless($s && config("demos.layouts.$layout"), 404);

        return view("demos.$layout", compact('s', 'clinic'));
    }
}

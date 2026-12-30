<?php

namespace App\Http\Controllers;

use App\Models\{ClinicSite, Doctor, Setting};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SetupController extends Controller
{
    public function show()
    {
        return setting('clinic_name') ? redirect()->route('dashboard') : view('company.setup');
    }

    public function save(Request $r)
    {
        abort_if(clinic_id() === 1 || setting('clinic_name'), 403);
        $d = $r->validate([
            'clinic_name' => 'required|string|max:100',
            'clinic_specialty' => ['required', Rule::in(array_keys(config('demos.specialties')))],
            'logo' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'clinic_phone' => 'required|string|max:30',
            'clinic_whatsapp' => 'nullable|string|max:30',
            'clinic_address' => 'nullable|string|max:190',
            'tax_number' => 'nullable|string|max:30',
        ]);
        $user = $r->user();
        $c = country(null, $user->country);
        $d += ['country' => $user->country, 'currency' => $c['currency'], 'tax_rate' => $c['tax_rate']];
        if ($file = $r->file('logo')) {
            $name = Str::random(20).'.'.$file->extension();
            $file->move(public_path('uploads/logos'), $name);
            $d['clinic_logo'] = 'uploads/logos/'.$name;
        }
        unset($d['logo']);
        foreach ($d + ['contact_email' => $user->email] as $k => $v) {
            Setting::updateOrCreate(['key' => $k], ['value' => $v]);
        }
        Cache::forget('clinic.settings.'.clinic_id());
        $spec = config('demos.specialties.'.$d['clinic_specialty']);
        Doctor::create(['name' => $user->name, 'specialty' => $spec['name'], 'phone' => $user->phone, 'email' => $user->email]);
        ClinicSite::updateOrCreate(['user_id' => $user->id], [
            'slug' => Str::lower(Str::random(8)), 'name' => $d['clinic_name'], 'phone' => wa_number($d['clinic_whatsapp'] ?? $d['clinic_phone'], $user->country),
            'address' => $d['clinic_address'] ?? null, 'specialty' => $d['clinic_specialty'], 'layout' => 'split',
        ]);

        return redirect()->route('dashboard');
    }
}

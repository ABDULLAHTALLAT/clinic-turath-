<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use \App\Models\Concerns\Auditable;
    use \App\Models\Concerns\BelongsToClinic;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $guarded = [];
    protected $casts = ['upload_expires_at' => 'datetime', 'whatsapp_opt_out' => 'boolean'];
    protected $hidden = ['upload_token'];

    public function files() { return $this->hasMany(PatientFile::class); }

    public function uploadUrl(): string
    {
        if (! $this->upload_token || ! $this->upload_expires_at || now()->addDay()->gt($this->upload_expires_at)) {
            $this->forceFill(['upload_token' => \Illuminate\Support\Str::random(48), 'upload_expires_at' => now()->addDays(14)])->save();
        }

        return route('upload.show', $this->upload_token);
    }

    public function appointments() { return $this->hasMany(Appointment::class); }
    public function records() { return $this->hasMany(MedicalRecord::class); }
    public function prescriptions() { return $this->hasMany(Prescription::class); }
    public function invoices() { return $this->hasMany(Invoice::class); }

    public function getAgeAttribute(): ?int
    {
        return $this->birth_date ? Carbon::parse($this->birth_date)->age : null;
    }

    public function getInitialAttribute(): string { return mb_substr($this->name, 0, 1); }

    public function getColorAttribute(): string
    {
        return ['#3f4fa6', '#0ea5e9', '#16a34a', '#f59e0b', '#ec4899', '#8b5cf6', '#14b8a6'][$this->id % 7];
    }

    public static function nextCode(): string
    {
        return 'P-'.str_pad((string) (static::withoutGlobalScopes()->max('id') + 1), 4, '0', STR_PAD_LEFT);
    }
}

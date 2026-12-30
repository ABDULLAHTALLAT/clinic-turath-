<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use \App\Models\Concerns\Auditable;
    use \App\Models\Concerns\BelongsToClinic;

    protected $guarded = [];

    protected static function booted(): void
    {
        static::created(function ($a) {
            if (in_array($a->status, ['pending', 'confirmed']) && $a->date >= today()->toDateString()) {
                \App\Support\WhatsApp::appointment($a);
            }
        });
        static::updated(function ($a) {
            if ($a->wasChanged(['date', 'time']) && in_array($a->status, ['pending', 'confirmed']) && $a->date >= today()->toDateString()) {
                $a->forceFill(['reminded_at' => null])->saveQuietly();
                \App\Support\WhatsApp::appointment($a);
            }
        });
    }

    public function patient() { return $this->belongsTo(Patient::class)->withTrashed(); }
    public function doctor() { return $this->belongsTo(Doctor::class); }
    public function invoice() { return $this->hasOne(Invoice::class); }
}

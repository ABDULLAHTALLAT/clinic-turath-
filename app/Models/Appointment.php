<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use \App\Models\Concerns\BelongsToClinic;

    protected $guarded = [];

    public function patient() { return $this->belongsTo(Patient::class)->withTrashed(); }
    public function doctor() { return $this->belongsTo(Doctor::class); }
    public function invoice() { return $this->hasOne(Invoice::class); }
}

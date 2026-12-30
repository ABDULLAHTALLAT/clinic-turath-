<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicalRecord extends Model
{
    use \App\Models\Concerns\Auditable;
    use \App\Models\Concerns\BelongsToClinic;

    protected $guarded = [];

    public function patient() { return $this->belongsTo(Patient::class)->withTrashed(); }
    public function doctor() { return $this->belongsTo(Doctor::class); }
    public function prescriptions() { return $this->hasMany(Prescription::class); }
}

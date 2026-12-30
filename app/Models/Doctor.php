<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use \App\Models\Concerns\Auditable;
    use \App\Models\Concerns\BelongsToClinic;

    protected $guarded = [];
    protected $casts = ['work_days' => 'array', 'active' => 'boolean'];

    public function appointments() { return $this->hasMany(Appointment::class); }
    public function getInitialAttribute(): string { return mb_substr($this->name, 0, 1); }
}

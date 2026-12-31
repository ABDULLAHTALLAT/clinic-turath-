<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lab extends Model
{
    use \App\Models\Concerns\BelongsToClinic;
    use \App\Models\Concerns\Auditable;

    protected $guarded = [];
    protected $hidden = ['token'];
    protected $casts = ['active' => 'boolean'];
}

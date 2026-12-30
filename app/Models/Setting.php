<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use \App\Models\Concerns\Auditable;
    use \App\Models\Concerns\BelongsToClinic;

    public $timestamps = false;
    protected $guarded = [];
}

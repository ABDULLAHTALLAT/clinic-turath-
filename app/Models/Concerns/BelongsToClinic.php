<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait BelongsToClinic
{
    protected static function bootBelongsToClinic(): void
    {
        static::addGlobalScope('clinic', fn (Builder $q) => $q->where($q->getModel()->getTable().'.clinic_id', clinic_id()));
        static::creating(fn ($m) => $m->clinic_id = clinic_id());
    }
}

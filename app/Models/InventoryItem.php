<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryItem extends Model
{
    use \App\Models\Concerns\Auditable;
    use \App\Models\Concerns\BelongsToClinic;

    protected $guarded = [];

    public function getIsLowAttribute(): bool { return $this->quantity <= $this->min_quantity; }
}

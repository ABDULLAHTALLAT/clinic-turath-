<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryItem extends Model
{
    protected $guarded = [];

    public function getIsLowAttribute(): bool { return $this->quantity <= $this->min_quantity; }
}

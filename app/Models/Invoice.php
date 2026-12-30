<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use \App\Models\Concerns\Auditable;
    use \App\Models\Concerns\BelongsToClinic;

    protected $guarded = [];

    public function patient() { return $this->belongsTo(Patient::class)->withTrashed(); }
    public function items() { return $this->hasMany(InvoiceItem::class); }
    public function getRemainingAttribute(): float { return max(0, (float) $this->total - (float) $this->paid); }

    public static function nextNumber(): string
    {
        return 'INV-'.date('y').'-'.str_pad((string) (static::withoutGlobalScopes()->max('id') + 1), 5, '0', STR_PAD_LEFT);
    }

    public function refreshStatus(): void
    {
        $this->status = $this->paid <= 0 ? 'unpaid' : ($this->paid >= $this->total ? 'paid' : 'partial');
        $this->save();
    }
}

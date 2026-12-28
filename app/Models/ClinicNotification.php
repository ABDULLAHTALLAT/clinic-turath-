<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicNotification extends Model
{
    use \App\Models\Concerns\BelongsToClinic;

    protected $table = 'clinic_notifications';
    protected $guarded = [];
    protected $casts = ['read_at' => 'datetime'];

    public static function send(string $title, ?string $body = null, string $type = 'info', ?string $url = null): self
    {
        return static::create(compact('title', 'body', 'type', 'url'));
    }

    public function getIconAttribute(): string
    {
        return ['success' => 'bi-check-circle-fill', 'warning' => 'bi-exclamation-triangle-fill', 'danger' => 'bi-x-circle-fill', 'info' => 'bi-info-circle-fill'][$this->type] ?? 'bi-bell-fill';
    }
}

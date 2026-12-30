<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use \App\Models\Concerns\BelongsToClinic;

    public $timestamps = false;
    protected $guarded = [];
    protected $casts = ['created_at' => 'datetime'];

    /** يسجل من فعل ماذا. تُحفظ أسماء الحقول المعدلة فقط دون القيم الطبية. */
    public static function record(string $action, Model $model, array $fields = []): void
    {
        $user = auth()->user();
        static::create([
            'user_id' => $user?->id,
            'user_name' => $user?->name,
            'action' => $action,
            'subject' => class_basename($model),
            'subject_id' => $model->getKey(),
            'label' => $model->original_name ?? $model->name ?? $model->number ?? $model->patient?->name ?? $model->key,
            'fields' => implode(', ', $fields) ?: null,
            'ip' => request()->ip(),
            'created_at' => now(),
        ]);
    }
}

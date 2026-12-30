<?php

namespace App\Models\Concerns;

use App\Models\AuditLog;

trait Auditable
{
    protected static function bootAuditable(): void
    {
        $hidden = ['updated_at', 'password', 'remember_token', 'upload_token', 'upload_expires_at', 'wa_status', 'reminded_at', 'locale', 'deleted_at'];
        static::created(function ($m) {
            // التسجيل الذاتي لا يُكتب في سجل عيادة أخرى
            if (! $m instanceof \App\Models\User || auth()->check()) {
                AuditLog::record('created', $m);
            }
        });
        static::updated(function ($m) use ($hidden) {
            $fields = array_values(array_diff(array_keys($m->getChanges()), $hidden));
            if (isset($m->getChanges()['password'])) {
                $fields[] = 'password';
            }
            if ($fields) {
                AuditLog::record('updated', $m, $fields);
            }
        });
        static::deleted(fn ($m) => AuditLog::record('deleted', $m));
    }
}

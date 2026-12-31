<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use \App\Models\Concerns\Auditable;
    use \Illuminate\Notifications\Notifiable;

    protected $guarded = [];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed', 'languages' => 'array'];
    }

    public function hasRole(string ...$roles): bool
    {
        return $this->role === 'admin' || in_array($this->role, $roles, true);
    }

    public function getInitialAttribute(): string
    {
        return mb_substr($this->name, 0, 1);
    }
}

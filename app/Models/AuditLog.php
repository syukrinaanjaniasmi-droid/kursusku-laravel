<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class AuditLog extends Model
{
    protected $fillable = [
        'user_id', 'actor', 'role', 'action', 'model_type', 'model_id',
        'description', 'old_values', 'new_values', 'ip_address',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    public static function log(
        string $action,
        ?string $description = null,
        ?Model $model = null,
        ?array $old = null,
        ?array $new = null,
        ?User $actor = null
    ): void {
        $user = $actor ?? Auth::user();

        if (!$user) {
            return;
        }

        $hidden = ['password', 'remember_token'];

        static::create([
            'user_id'     => $user->id,
            'actor'       => $user->name ?? $user->username,
            'role'        => $user->role ?? 'admin',
            'action'      => strtoupper($action),
            'model_type'  => $model ? class_basename($model) : null,
            'model_id'    => $model?->getKey(),
            'description' => $description,
            'old_values'  => $old ? Arr::except($old, $hidden) : null,
            'new_values'  => $new ? Arr::except($new, $hidden) : null,
            'ip_address'  => request()->ip(),
        ]);
    }
}
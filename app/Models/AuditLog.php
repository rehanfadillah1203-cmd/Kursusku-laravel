<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    protected $fillable = ['user_id', 'action', 'model', 'model_id', 'description', 'ip_address'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function record(string $action, ?Model $model = null, ?string $description = null): void
    {
        try {
            static::create([
                'user_id'     => auth()->id(),
                'action'      => $action,
                'model'       => $model ? class_basename($model) : null,
                'model_id'    => $model?->getKey(),
                'description' => $description,
                'ip_address'  => request()->ip(),
            ]);
        } catch (\Throwable $e) {
            report($e); // pencatatan gagal tidak boleh merusak aplikasi
        }
    }
}
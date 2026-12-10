<?php

namespace App\Models\Concerns;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Event;

trait Auditable
{
    public static function bootAuditable(): void
    {
        Event::listen('eloquent.created: ' . static::class, function (Model $m) {
            AuditLog::record('create', $m, 'Menambah ' . class_basename($m) . ' #' . $m->getKey() . self::auditLabel($m));
        });

        Event::listen('eloquent.updated: ' . static::class, function (Model $m) {
            $fields = array_diff(array_keys($m->getChanges()), ['updated_at', 'remember_token']);
            if (empty($fields)) {
                return;
            }
            AuditLog::record('update', $m, 'Mengubah ' . class_basename($m) . ' #' . $m->getKey()
                . self::auditLabel($m) . ' (kolom: ' . implode(', ', $fields) . ')');
        });

        Event::listen('eloquent.deleted: ' . static::class, function (Model $m) {
            AuditLog::record('delete', $m, 'Menghapus ' . class_basename($m) . ' #' . $m->getKey() . self::auditLabel($m));
        });
    }

    private static function auditLabel(Model $m): string
    {
        $label = $m->getAttribute('name') ?? $m->getAttribute('code');

        return $label ? ' (' . $label . ')' : '';
    }
}
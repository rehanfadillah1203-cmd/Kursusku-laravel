<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $action = trim((string) $request->query('action'));
        $q = trim((string) $request->query('q'));

        $logs = AuditLog::with('user')
            ->when($action !== '', fn ($query) => $query->where('action', $action))
            ->when($q !== '', fn ($query) => $query->where('description', 'like', "%{$q}%"))
            ->latest()
            ->paginate(15)
            ->appends($request->query());

        $actions = AuditLog::select('action')->distinct()->orderBy('action')->pluck('action');

        return view('audit-logs.index', compact('logs', 'actions', 'action', 'q'));
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AuditLogController extends Controller
{
    public function index(Request $request): Response
    {
        $filters = $request->only(['user_id', 'action', 'auditable_type']);

        $logs = AuditLog::query()
            ->with('author:id,name,email')
            ->when($filters['user_id'] ?? null, fn ($q, $id) => $q->where('user_id', $id))
            ->when($filters['action'] ?? null, fn ($q, $a) => $q->where('action', $a))
            ->when($filters['auditable_type'] ?? null, fn ($q, $t) => $q->where('auditable_type', $t))
            ->latest('created_at')
            ->paginate(25)
            ->withQueryString()
            ->through(fn ($log) => [
                'id'             => $log->id,
                'action'         => $log->action,
                'auditable_type' => $log->auditable_type,
                'auditable_label' => $log->auditable_label,
                'auditable_id'   => $log->auditable_id,
                'old_values'     => $log->old_values,
                'new_values'     => $log->new_values,
                'ip'             => $log->ip,
                'author'         => $log->author?->name ?? 'Sistem',
                'author_email'   => $log->author?->email,
                'created_at'     => $log->created_at?->toDateTimeString(),
            ]);

        return Inertia::render('audit-log/Index', [
            'logs'    => $logs,
            'filters' => $filters,
            'users'   => User::orderBy('name')->get(['id', 'name']),
            'types'   => AuditLog::select('auditable_type')->distinct()->pluck('auditable_type'),
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuditLogController extends Controller
{
    /**
     * Menampilkan riwayat aktivitas sistem.
     * Hanya Admin yang boleh mengakses halaman ini.
     */
    public function index(Request $request)
    {
        abort_unless(
            Auth::check() && Auth::user()->hasRole('admin'),
            403,
            'Anda tidak memiliki izin untuk mengakses Audit Log.'
        );

        $query = AuditLog::with('user');

        // Filter berdasarkan aktivitas
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Pencarian aktivitas
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhere('entity_type', 'like', "%{$search}%")
                    ->orWhere('action', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $auditLogs = $query
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('audit-logs.index', compact('auditLogs'));
    }
}

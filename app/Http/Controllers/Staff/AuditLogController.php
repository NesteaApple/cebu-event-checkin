<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $actionFilter = trim((string) $request->input('action', ''));

        $query = AuditLog::with('staffUser')
            ->orderByDesc('created_at')
            ->orderByDesc('id');

        if ($actionFilter !== '') {
            $query->where('action', $actionFilter);
        }

        $logs = $query->paginate(30)->withQueryString();

        $availableActions = [
            'event.created' => 'Event Created',
            'event.updated' => 'Event Updated',
            'event.status_changed' => 'Event Status Changed',
            'registration.cancelled' => 'Registration Cancelled',
            'waitlist.promoted' => 'Waitlist Promoted',
            'checkin.recorded' => 'Check-in Recorded',
            'checkin.undone' => 'Check-in Undone',
            'staff.created' => 'Staff Account Created',
        ];

        return view('staff.audit-logs', [
            'logs' => $logs,
            'actionFilter' => $actionFilter,
            'availableActions' => $availableActions,
        ]);
    }
}

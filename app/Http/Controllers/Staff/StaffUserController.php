<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\StaffUser;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StaffUserController extends Controller
{
    public function index(): View
    {
        $staffUsers = StaffUser::orderBy('role')->orderBy('name')->get();

        return view('staff.users', [
            'staffUsers' => $staffUsers,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'username' => ['required', 'string', 'alpha_dash', 'min:3', 'max:50', 'unique:staff_users,username'],
            'password' => ['required', 'string', 'min:8', 'max:100'],
            'role' => ['required', Rule::in([StaffUser::ROLE_ORGANIZER, StaffUser::ROLE_DOOR_STAFF])],
        ]);

        $newStaff = StaffUser::create([
            'name' => trim($validated['name']),
            'username' => strtolower(trim($validated['username'])),
            'password_hash' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        AuditLog::create([
            'staff_user_id' => Auth::guard('staff')->id(),
            'action' => 'staff.created',
            'target_type' => 'staff_user',
            'target_id' => $newStaff->id,
            'metadata' => [
                'name' => $newStaff->name,
                'username' => $newStaff->username,
                'role' => $newStaff->role,
            ],
            'created_at' => Carbon::now('Asia/Manila'),
        ]);

        return redirect()
            ->route('staff.users.index')
            ->with('success', "Staff account \"{$newStaff->username}\" ({$newStaff->role}) created.");
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles', 'manager')->orderBy('id', 'asc')->get();
        $roles = Role::all();
        $managers = User::where('status', 'active')->get();

        return view('admin.users', compact('users', 'roles', 'managers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role_id' => 'required|exists:roles,id',
            'monthly_gross' => 'required|numeric|min:0',
        ]);

        $empCount = User::count() + 1;
        $employeeId = 'PRX-' . str_pad($empCount, 3, '0', STR_PAD_LEFT);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'employee_id' => $employeeId,
            'phone' => $request->phone,
            'designation' => $request->designation,
            'department' => $request->department,
            'join_date' => $request->join_date ?? now()->toDateString(),
            'monthly_gross' => $request->monthly_gross,
            'pan_number' => $request->pan_number,
            'pf_account_no' => $request->pf_account_no,
            'bank_account_no' => $request->bank_account_no,
            'bank_ifsc' => $request->bank_ifsc,
            'manager_id' => $request->manager_id,
            'status' => 'active',
        ]);

        $user->roles()->attach($request->role_id);

        AuditLogService::log(
            'USER_CREATED',
            'User & RBAC Management',
            "Super Admin / Admin created new employee {$user->name} ({$user->email}) with ID {$user->employee_id}."
        );

        return back()->with('success', "Employee {$user->name} registered successfully.");
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'monthly_gross' => 'required|numeric|min:0',
        ]);

        $user->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'designation' => $request->designation,
            'department' => $request->department,
            'monthly_gross' => $request->monthly_gross,
            'pan_number' => $request->pan_number,
            'pf_account_no' => $request->pf_account_no,
            'bank_account_no' => $request->bank_account_no,
            'manager_id' => $request->manager_id,
        ]);

        if ($request->filled('role_id')) {
            $user->roles()->sync([$request->role_id]);
        }

        AuditLogService::log(
            'USER_UPDATED',
            'User & RBAC Management',
            "Admin updated profile & CTC details for {$user->name}."
        );

        return back()->with('success', "User {$user->name} updated successfully.");
    }

    public function toggleStatus(User $user)
    {
        $newStatus = $user->status === 'active' ? 'inactive' : 'active';
        $user->update(['status' => $newStatus]);

        AuditLogService::log(
            'USER_STATUS_TOGGLED',
            'User & RBAC Management',
            "Employee account {$user->name} marked as " . strtoupper($newStatus)
        );

        return back()->with('success', "User {$user->name} status changed to {$newStatus}.");
    }
}

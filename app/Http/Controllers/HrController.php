<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\OnboardingChecklist;
use App\Models\User;
use App\Services\AuditLogService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HrController extends Controller
{
    public function leaves()
    {
        $user = Auth::user();
        $leaveTypes = LeaveType::all();

        if ($user->hasRole('hr_manager') || $user->hasRole('gm') || $user->hasRole('ceo')) {
            $pendingLeaves = LeaveRequest::with(['user', 'leaveType', 'approver'])->where('status', 'pending')->get();
            $allLeaves = LeaveRequest::with(['user', 'leaveType', 'approver'])->orderBy('id', 'desc')->get();
        } else {
            $pendingLeaves = LeaveRequest::with(['user', 'leaveType', 'approver'])->where('status', 'pending')->where(function($query) use ($user) {
                $query->where('user_id', $user->id)
                      ->orWhereHas('user', function($q) use ($user) {
                          $q->where('manager_id', $user->id);
                      });
            })->get();
            $allLeaves = LeaveRequest::with(['user', 'leaveType', 'approver'])->where('user_id', $user->id)->orderBy('id', 'desc')->get();
        }

        return view('hr.leaves', compact('pendingLeaves', 'allLeaves', 'leaveTypes'));
    }

    public function storeLeave(Request $request)
    {
        $request->validate([
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string',
        ]);

        $start = Carbon::parse($request->start_date);
        $end = Carbon::parse($request->end_date);
        $days = $start->diffInDays($end) + 1;

        $leave = LeaveRequest::create([
            'user_id' => Auth::id(),
            'leave_type_id' => $request->leave_type_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'total_days' => $days,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        AuditLogService::log(
            'LEAVE_APPLICATION_SUBMITTED',
            'Human Resources',
            "User " . Auth::user()->name . " applied for {$days} days of leave ({$request->start_date} to {$request->end_date})."
        );

        return back()->with('success', 'Leave application submitted successfully.');
    }

    public function updateLeaveStatus(Request $request, LeaveRequest $leaveRequest)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        $leaveRequest->update([
            'status' => $request->status,
            'approved_by' => Auth::id(),
            'rejection_reason' => $request->rejection_reason,
        ]);

        AuditLogService::log(
            'LEAVE_STATUS_UPDATED',
            'Human Resources',
            "Leave application #{$leaveRequest->id} for {$leaveRequest->user->name} was " . strtoupper($request->status) . " by " . Auth::user()->name
        );

        return back()->with('success', "Leave request {$request->status}.");
    }

    public function onboarding()
    {
        $employees = User::with('directReports')->get();
        $checklists = OnboardingChecklist::with('user')->orderBy('id', 'desc')->get();
        return view('hr.onboarding', compact('employees', 'checklists'));
    }

    public function toggleChecklist(OnboardingChecklist $checklist)
    {
        $newStatus = !$checklist->is_completed;
        $checklist->update([
            'is_completed' => $newStatus,
            'completed_at' => $newStatus ? now() : null,
        ]);

        AuditLogService::log(
            'ONBOARDING_TASK_TOGGLED',
            'Human Resources',
            "Task '{$checklist->task_name}' for {$checklist->user->name} marked as " . ($newStatus ? 'Completed' : 'Pending')
        );

        return back()->with('success', 'Checklist task toggled.');
    }
}

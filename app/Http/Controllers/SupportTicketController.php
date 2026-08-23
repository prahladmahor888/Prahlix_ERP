<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupportTicketController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $activeRole = session('active_role', $user->roles->first()?->slug ?? 'developer');

        if (in_array($activeRole, ['super_admin', 'admin', 'cto', 'devops', 'hr_manager'])) {
            $tickets = SupportTicket::with(['user', 'assignee'])->latest()->get();
        } else {
            $tickets = SupportTicket::with(['user', 'assignee'])->where('user_id', $user->id)->latest()->get();
        }

        $supportStaff = User::whereHas('roles', function ($q) {
            $q->whereIn('slug', ['super_admin', 'admin', 'devops', 'hr_manager', 'cto']);
        })->get();

        return view('support.index', compact('tickets', 'supportStaff'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'category' => 'required|string',
            'priority' => 'required|string',
            'description' => 'required|string',
        ]);

        $ticketCount = SupportTicket::count() + 1001;
        $ticket = SupportTicket::create([
            'ticket_number' => 'TIC-' . $ticketCount,
            'user_id' => Auth::id(),
            'category' => $request->category,
            'priority' => $request->priority,
            'status' => 'open',
            'subject' => $request->subject,
            'description' => $request->description,
        ]);

        AuditLogService::log(
            'TICKET_CREATED',
            'Helpdesk Support',
            "Support ticket {$ticket->ticket_number} logged by " . Auth::user()->name
        );

        return back()->with('success', "Support ticket {$ticket->ticket_number} created successfully!");
    }

    public function updateStatus(Request $request, SupportTicket $ticket)
    {
        $request->validate([
            'status' => 'required|string',
        ]);

        $ticket->update([
            'status' => $request->status,
            'assigned_to_user_id' => $request->assigned_to_user_id ?? $ticket->assigned_to_user_id,
        ]);

        AuditLogService::log(
            'TICKET_UPDATED',
            'Helpdesk Support',
            "Ticket {$ticket->ticket_number} status updated to {$request->status}."
        );

        return back()->with('success', "Ticket {$ticket->ticket_number} updated.");
    }
}

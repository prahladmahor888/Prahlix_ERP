<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\LeaveRequest;
use App\Models\PayrollBatch;
use App\Models\Payslip;
use App\Models\Project;
use App\Models\RecurringExpense;
use App\Models\Task;
use App\Models\User;
use App\Services\AgileMetricsService;
use App\Services\InvoiceLedgerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(AgileMetricsService $agileService, InvoiceLedgerService $invoiceService)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $activeRole = session('active_role', $user->roles->first()?->slug ?? 'developer');

        $data = [
            'user' => $user,
            'activeRole' => $activeRole,
            'allRoles' => $user->roles,
        ];

        switch ($activeRole) {
            case 'super_admin':
            case 'admin':
                // Master System Command: Users, Full P&L, Modules, Audit Logs
                $data['totalUsers'] = User::count();
                $data['activeUsers'] = User::where('status', 'active')->count();
                $data['totalPayrollYTD'] = PayrollBatch::sum('total_net') ?: 1850000;
                $data['totalRevenueYTD'] = Invoice::sum('total_amount') ?: 5200000;
                $data['activeProjectsCount'] = Project::where('status', 'active')->count();
                $data['pendingLeavesCount'] = LeaveRequest::where('status', 'pending')->count();
                $data['totalAssetsCount'] = Asset::count();
                $data['recentAuditLogs'] = \App\Models\AuditLog::with('user')->orderBy('id', 'desc')->take(6)->get();
                $data['allUsers'] = User::with('roles')->orderBy('id', 'asc')->get();
                return view('dashboard.admin', $data);

            case 'chairman':
                // Macro governance: Valuation, headcount, total payroll cost, YoY revenue
                $data['totalHeadcount'] = User::where('status', 'active')->count();
                $data['totalPayrollYTD'] = PayrollBatch::where('status', 'paid')->sum('total_net') ?: 1850000;
                $data['totalRevenueYTD'] = Invoice::where('status', 'paid')->sum('total_amount') ?: 4500000;
                $data['companyValuation'] = "₹12.5 Cr";
                $data['activeProjectsCount'] = Project::where('status', 'active')->count();
                return view('dashboard.chairman', $data);

            case 'ceo':
                // Full executive P&L, department costs, overall projects, CRM & payroll sign-off visibility
                $data['totalHeadcount'] = User::where('status', 'active')->count();
                $data['monthlyPayrollCost'] = PayrollBatch::orderBy('id', 'desc')->first()?->total_gross ?: 650000;
                $data['totalRevenue'] = Invoice::sum('total_amount') ?: 5200000;
                $data['pendingInvoicesTotal'] = Invoice::whereIn('status', ['sent', 'partially_paid', 'overdue'])->sum('total_amount');
                $data['recentBatches'] = PayrollBatch::orderBy('id', 'desc')->take(5)->get();
                $data['projects'] = Project::with('client')->take(5)->get();
                $data['leadsCount'] = Lead::count();
                return view('dashboard.ceo', $data);

            case 'gm':
                // Cross-department operational hub, projects status, CRM deal status, leave escalations
                $data['activeProjects'] = Project::where('status', 'active')->get();
                $data['pipelineDeals'] = Lead::whereIn('pipeline_stage', ['proposal', 'negotiation'])->get();
                $data['pendingLeaves'] = LeaveRequest::with('user', 'leaveType')->where('status', 'pending')->get();
                $data['totalAssetsCount'] = Asset::count();
                return view('dashboard.gm', $data);

            case 'cto':
                // Sprint velocity, burndown, bug severity distribution, critical bugs
                $data['bugSeverity'] = $agileService->getBugSeverityDistribution();
                $data['criticalBugs'] = Task::where('type', 'bug')->where('priority', 'critical')->where('status', '!=', 'done')->with('assignee', 'project')->get();
                $data['activeSprintTasks'] = Task::where('status', '!=', 'done')->with('assignee', 'project')->take(10)->get();
                $data['projects'] = Project::where('status', 'active')->get();
                $data['burndown'] = $agileService->getSprintBurndown(null);
                return view('dashboard.cto', $data);

            case 'finance_manager':
                // Payroll batch approval queue, AR aging table, invoices, recurring server expenses
                $data['pendingPayrollBatches'] = PayrollBatch::whereIn('status', ['draft', 'hr_submitted'])->get();
                $data['arAging'] = $invoiceService->getARAgingSummary();
                $data['recentInvoices'] = Invoice::with('client')->orderBy('id', 'desc')->take(8)->get();
                $data['recurringExpenses'] = RecurringExpense::where('status', 'active')->get();
                return view('dashboard.finance', $data);

            case 'hr_manager':
                // Attendance lock, payroll draft generator, leave approval queue, onboarding checklists
                $data['pendingLeaves'] = LeaveRequest::with('user', 'leaveType')->where('status', 'pending')->get();
                $data['activeEmployees'] = User::where('status', 'active')->get();
                $data['latestPayrollBatch'] = PayrollBatch::orderBy('id', 'desc')->first();
                return view('dashboard.hr', $data);

            case 'devops':
                // Asset registry, MAC/Serial tracking, asset assignment requests, recurring infra expenses
                $data['assets'] = Asset::with('currentAssignee')->orderBy('id', 'desc')->get();
                $data['unassignedAssetsCount'] = Asset::whereNull('current_assignee_id')->count();
                $data['recurringExpenses'] = RecurringExpense::get();
                return view('dashboard.devops', $data);

            case 'developer':
                // Personal Kanban tasks, personal assigned assets, personal leave requests, personal payslips
                $data['myTasks'] = Task::where('assignee_id', $user->id)->with('project')->get();
                $data['myAssets'] = Asset::where('current_assignee_id', $user->id)->get();
                $data['myLeaves'] = LeaveRequest::where('user_id', $user->id)->orderBy('id', 'desc')->get();
                $data['myPayslips'] = Payslip::where('user_id', $user->id)->orderBy('id', 'desc')->get();
                return view('dashboard.developer', $data);

            case 'beta_tester':
                // Sandboxed bug reporting interface & status list
                $data['reportedBugs'] = Task::where('reporter_id', $user->id)->where('type', 'bug')->get();
                return view('dashboard.beta_tester', $data);

            default:
                return view('dashboard.developer', $data);
        }
    }
}

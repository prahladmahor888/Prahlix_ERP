<?php

namespace App\Http\Controllers;

use App\Models\PayrollBatch;
use App\Models\Payslip;
use App\Services\AuditLogService;
use App\Services\PayrollEngineService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PayrollController extends Controller
{
    public function index()
    {
        $batches = PayrollBatch::with(['hrApprover', 'financeApprover'])->orderBy('year', 'desc')->orderBy('month', 'desc')->get();
        return view('payroll.index', compact('batches'));
    }

    public function show(PayrollBatch $batch)
    {
        $batch->load(['payslips.user', 'hrApprover', 'financeApprover']);
        return view('payroll.show', compact('batch'));
    }

    public function generateDraft(Request $request, PayrollEngineService $service)
    {
        $request->validate([
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer|min:2024',
        ]);

        $batch = $service->generatePayrollDraft((int)$request->month, (int)$request->year, Auth::id());

        AuditLogService::log(
            'PAYROLL_DRAFT_GENERATE',
            'Payroll',
            "Generated Payroll Draft Batch #{$batch->id} for Month {$batch->month}/{$batch->year} with Gross Total ₹" . number_format($batch->total_gross)
        );

        return redirect()->route('payroll.show', $batch->id)->with('success', 'Payroll Draft generated successfully with frozen attendance & statutory snapshot.');
    }

    public function submitToFinance(PayrollBatch $batch, PayrollEngineService $service)
    {
        $service->submitToFinance($batch, Auth::id());

        AuditLogService::log(
            'PAYROLL_HR_SUBMIT',
            'Payroll',
            "HR Manager submitted Payroll Batch #{$batch->id} ({$batch->month}/{$batch->year}) to Finance for sign-off."
        );

        return back()->with('success', 'Payroll Batch submitted to Finance for review & sign-off.');
    }

    public function approveByFinance(PayrollBatch $batch, PayrollEngineService $service)
    {
        $service->approveByFinance($batch, Auth::id());

        AuditLogService::log(
            'PAYROLL_FINANCE_APPROVE',
            'Payroll',
            "Finance Manager approved Payroll Batch #{$batch->id} ({$batch->month}/{$batch->year}). Total Net: ₹" . number_format($batch->total_net)
        );

        return back()->with('success', 'Payroll Batch approved by Finance. Ready for Disbursal.');
    }

    public function markDisbursed(PayrollBatch $batch, PayrollEngineService $service)
    {
        $service->markDisbursed($batch);

        AuditLogService::log(
            'PAYROLL_DISBURSED',
            'Payroll',
            "Disbursed salary for Payroll Batch #{$batch->id} ({$batch->month}/{$batch->year}) and published digital payslips."
        );

        return back()->with('success', 'Payroll marked as Disbursed! Payslips published to employee dashboards.');
    }

    public function viewPayslip(Payslip $payslip)
    {
        $user = Auth::user();
        $allowedRoles = ['super_admin', 'admin', 'chairman', 'ceo', 'gm', 'finance_manager', 'hr_manager'];
        
        $isAuthorized = ($user->id === $payslip->user_id) 
            || $user->isSuperAdmin() 
            || in_array(session('active_role'), $allowedRoles)
            || $user->roles()->whereIn('slug', $allowedRoles)->exists();

        if (!$isAuthorized) {
            abort(403, 'Unauthorized access to payslip');
        }

        $payslip->load(['user', 'batch']);

        AuditLogService::log(
            'PAYSLIP_VIEW',
            'Payroll',
            "User {$user->name} viewed Payslip #{$payslip->id} for employee {$payslip->user->name}."
        );

        return view('payroll.payslip', compact('payslip'));
    }
}

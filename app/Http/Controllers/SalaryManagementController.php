<?php

namespace App\Http\Controllers;

use App\Models\EmployeeBonus;
use App\Models\SalaryRevision;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SalaryManagementController extends Controller
{
    public function index()
    {
        $users = User::with(['roles'])->where('status', 'active')->orderBy('id', 'asc')->get();
        $revisions = SalaryRevision::with(['user', 'reviser'])->orderBy('id', 'desc')->take(10)->get();
        $bonuses = EmployeeBonus::with(['user'])->orderBy('id', 'desc')->take(10)->get();

        // Calculate totals
        $totalMonthlyPayrollCost = $users->sum('monthly_gross');
        $totalAnnualCTC = $totalMonthlyPayrollCost * 12;

        return view('salary.index', compact('users', 'revisions', 'bonuses', 'totalMonthlyPayrollCost', 'totalAnnualCTC'));
    }

    public function updateStructure(Request $request, User $user)
    {
        $request->validate([
            'monthly_gross' => 'required|numeric|min:0',
            'basic_percent' => 'required|numeric|min:10|max:100',
            'hra_percent' => 'required|numeric|min:0|max:100',
            'effective_date' => 'required|date',
        ]);

        $previousGross = $user->monthly_gross;
        $newGross = $request->monthly_gross;

        $user->update([
            'monthly_gross' => $newGross,
            'basic_percent' => $request->basic_percent,
            'hra_percent' => $request->hra_percent,
        ]);

        // Log salary revision history
        SalaryRevision::create([
            'user_id' => $user->id,
            'previous_gross' => $previousGross,
            'new_gross' => $newGross,
            'effective_date' => $request->effective_date,
            'revised_by' => Auth::id(),
            'reason' => $request->reason ?? 'Annual Salary Increment / Grade Adjustment',
        ]);

        AuditLogService::log(
            'SALARY_REVISED',
            'Salary Management Module',
            "Salary for {$user->name} revised from ₹" . number_format($previousGross) . " to ₹" . number_format($newGross) . " (Effective: {$request->effective_date})."
        );

        return back()->with('success', "Salary structure for {$user->name} updated successfully.");
    }

    public function storeBonus(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer|min:2024',
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'type' => 'required|in:bonus,incentive,penalty',
        ]);

        $user = User::findOrFail($request->user_id);

        EmployeeBonus::create([
            'user_id' => $user->id,
            'month' => $request->month,
            'year' => $request->year,
            'title' => $request->title,
            'amount' => $request->amount,
            'type' => $request->type,
            'status' => 'pending',
        ]);

        AuditLogService::log(
            'BONUS_AWARDED',
            'Salary Management Module',
            strtoupper($request->type) . " of ₹" . number_format($request->amount) . " ('{$request->title}') awarded to {$user->name} for Month {$request->month}/{$request->year}."
        );

        return back()->with('success', strtoupper($request->type) . " of ₹" . number_format($request->amount) . " added for {$user->name}.");
    }

    public function calculateCtc(Request $request)
    {
        $annualCtc = floatval($request->input('annual_ctc', 1200000));
        $monthlyGross = round($annualCtc / 12, 2);
        
        $basicPercent = floatval($request->input('basic_percent', 45));
        $hraPercent = floatval($request->input('hra_percent', 50));

        $basicPay = round($monthlyGross * ($basicPercent / 100), 2);
        $hra = round($basicPay * ($hraPercent / 100), 2);
        $specialAllowance = max(0, $monthlyGross - ($basicPay + $hra));

        $pfDeduction = round($basicPay * 0.12, 2);

        $tdsRate = 0;
        if ($annualCtc > 1200000) {
            $tdsRate = 0.15;
        } elseif ($annualCtc > 700000) {
            $tdsRate = 0.10;
        } elseif ($annualCtc > 500000) {
            $tdsRate = 0.05;
        }
        $tdsDeduction = round($monthlyGross * $tdsRate, 2);

        $netMonthlyPay = round($monthlyGross - ($pfDeduction + $tdsDeduction), 2);

        return response()->json([
            'annual_ctc' => $annualCtc,
            'monthly_gross' => $monthlyGross,
            'basic_pay' => $basicPay,
            'hra' => $hra,
            'special_allowance' => $specialAllowance,
            'pf_deduction' => $pfDeduction,
            'tds_deduction' => $tdsDeduction,
            'net_monthly_pay' => $netMonthlyPay,
        ]);
    }
}

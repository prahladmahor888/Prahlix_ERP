<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\PayrollBatch;
use App\Models\Payslip;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PayrollEngineService
{
    /**
     * Lock attendance & generate payroll draft batch for given month/year
     */
    public function generatePayrollDraft(int $month, int $year, ?int $hrUserId = null): PayrollBatch
    {
        return DB::transaction(function () use ($month, $year, $hrUserId) {
            $daysInMonth = Carbon::createFromDate($year, $month, 1)->daysInMonth;
            
            $batch = PayrollBatch::updateOrCreate(
                ['month' => $month, 'year' => $year],
                [
                    'status' => 'draft',
                    'attendance_locked_at' => now(),
                    'hr_approved_by' => $hrUserId,
                ]
            );

            $users = User::where('status', 'active')->get();

            $totalGross = 0;
            $totalDeductions = 0;
            $totalNet = 0;

            foreach ($users as $user) {
                // Calculate LWP days (Leave Without Pay)
                // Approved unpaid leaves or unapproved absences in month
                $approvedLeaveDays = LeaveRequest::where('user_id', $user->id)
                    ->where('status', 'approved')
                    ->whereMonth('start_date', $month)
                    ->whereYear('start_date', $year)
                    ->sum('total_days');

                $absentDays = Attendance::where('user_id', $user->id)
                    ->whereMonth('date', $month)
                    ->whereYear('date', $year)
                    ->where('status', 'absent')
                    ->count();

                // Standard allowance per month = 2 days (casual/sick). Excess is LWP.
                $lwpDays = max(0, ($approvedLeaveDays + $absentDays) - 2);
                $workedDays = max(0, $daysInMonth - $lwpDays);

                $grossSalary = $user->monthly_gross;
                
                // Pro-rating for mid-month joiner
                if ($user->join_date && $user->join_date->month == $month && $user->join_date->year == $year) {
                    $daysJoined = $daysInMonth - $user->join_date->day + 1;
                    $grossSalary = round(($user->monthly_gross / $daysInMonth) * $daysJoined, 2);
                }

                // Components
                $basicPay = round(($grossSalary * ($user->basic_percent / 100)), 2);
                $hra = round(($basicPay * ($user->hra_percent / 100)), 2);
                $specialAllowance = max(0, round($grossSalary - $basicPay - $hra, 2));

                // Pull bonuses/incentives & penalties awarded for this cycle
                $bonusEntries = \App\Models\EmployeeBonus::where('user_id', $user->id)
                    ->where('month', $month)
                    ->where('year', $year)
                    ->get();

                $bonus = $bonusEntries->whereIn('type', ['bonus', 'incentive'])->sum('amount');
                $penalty = $bonusEntries->where('type', 'penalty')->sum('amount');

                // LWP Deduction Formula: (Gross Salary / Days in Month) * LWP Days
                $lwpDeduction = round(($grossSalary / $daysInMonth) * $lwpDays, 2);

                // PF Deduction (Statutory 12% of Basic Pay)
                $pfDeduction = round($basicPay * 0.12, 2);

                // Statutory TDS (Income Tax) Estimation based on Annual CTC
                $annualCTC = $grossSalary * 12;
                $tdsRate = 0;
                if ($annualCTC > 1200000) {
                    $tdsRate = 0.15;
                } elseif ($annualCTC > 700000) {
                    $tdsRate = 0.10;
                } elseif ($annualCTC > 500000) {
                    $tdsRate = 0.05;
                }
                $tdsDeduction = round(($grossSalary * $tdsRate), 2);

                $totalEmployeeDeduction = $lwpDeduction + $pfDeduction + $tdsDeduction + $penalty;
                $netPay = max(0, $grossSalary + $bonus - $totalEmployeeDeduction);

                $snapshot = [
                    'locked_at' => now()->toIso8601String(),
                    'annual_ctc' => $annualCTC,
                    'tds_rate_percent' => $tdsRate * 100,
                    'pf_rate_percent' => 12,
                    'lwp_formula' => "({$grossSalary} / {$daysInMonth}) * {$lwpDays}",
                ];

                Payslip::updateOrCreate(
                    [
                        'payroll_batch_id' => $batch->id,
                        'user_id' => $user->id,
                    ],
                    [
                        'month' => $month,
                        'year' => $year,
                        'total_days_in_month' => $daysInMonth,
                        'worked_days' => $workedDays,
                        'lwp_days' => $lwpDays,
                        'basic_pay' => $basicPay,
                        'hra' => $hra,
                        'special_allowance' => $specialAllowance,
                        'bonus' => $bonus,
                        'gross_salary' => $grossSalary,
                        'pf_deduction' => $pfDeduction,
                        'tds_deduction' => $tdsDeduction,
                        'lwp_deduction' => $lwpDeduction,
                        'total_deductions' => $totalEmployeeDeduction,
                        'net_salary' => $netPay,
                        'status' => 'draft',
                        'snapshot_json' => $snapshot,
                    ]
                );

                $totalGross += $grossSalary;
                $totalDeductions += $totalEmployeeDeduction;
                $totalNet += $netPay;
            }

            $batch->update([
                'total_gross' => $totalGross,
                'total_deductions' => $totalDeductions,
                'total_net' => $totalNet,
            ]);

            return $batch;
        });
    }

    public function submitToFinance(PayrollBatch $batch, int $hrUserId): PayrollBatch
    {
        $batch->update([
            'status' => 'hr_submitted',
            'hr_approved_by' => $hrUserId,
        ]);
        return $batch;
    }

    public function approveByFinance(PayrollBatch $batch, int $financeUserId): PayrollBatch
    {
        $batch->update([
            'status' => 'finance_approved',
            'finance_approved_by' => $financeUserId,
        ]);
        return $batch;
    }

    public function markDisbursed(PayrollBatch $batch): PayrollBatch
    {
        DB::transaction(function () use ($batch) {
            $batch->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);

            $batch->payslips()->update([
                'status' => 'paid',
            ]);
        });

        return $batch;
    }
}

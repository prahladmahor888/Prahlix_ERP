<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payslip extends Model
{
    protected $fillable = [
        'payroll_batch_id',
        'user_id',
        'month',
        'year',
        'total_days_in_month',
        'worked_days',
        'lwp_days',
        'basic_pay',
        'hra',
        'special_allowance',
        'bonus',
        'gross_salary',
        'pf_deduction',
        'tds_deduction',
        'lwp_deduction',
        'total_deductions',
        'net_salary',
        'status',
        'snapshot_json',
    ];

    protected $casts = [
        'snapshot_json' => 'array',
        'basic_pay' => 'decimal:2',
        'hra' => 'decimal:2',
        'special_allowance' => 'decimal:2',
        'bonus' => 'decimal:2',
        'gross_salary' => 'decimal:2',
        'pf_deduction' => 'decimal:2',
        'tds_deduction' => 'decimal:2',
        'lwp_deduction' => 'decimal:2',
        'total_deductions' => 'decimal:2',
        'net_salary' => 'decimal:2',
    ];

    public function batch()
    {
        return $this->belongsTo(PayrollBatch::class, 'payroll_batch_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payroll_batches', function (Blueprint $table) {
            $table->id();
            $table->integer('month');
            $table->integer('year');
            $table->enum('status', ['draft', 'hr_submitted', 'finance_approved', 'paid'])->default('draft');
            $table->decimal('total_gross', 14, 2)->default(0);
            $table->decimal('total_deductions', 14, 2)->default(0);
            $table->decimal('total_net', 14, 2)->default(0);
            $table->timestamp('attendance_locked_at')->nullable();
            $table->foreignId('hr_approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('finance_approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->unique(['month', 'year']);
        });

        Schema::create('payslips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_batch_id')->constrained('payroll_batches')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->integer('month');
            $table->integer('year');
            $table->integer('total_days_in_month')->default(30);
            $table->integer('worked_days')->default(30);
            $table->integer('lwp_days')->default(0);
            
            // Earnings
            $table->decimal('basic_pay', 12, 2)->default(0);
            $table->decimal('hra', 12, 2)->default(0);
            $table->decimal('special_allowance', 12, 2)->default(0);
            $table->decimal('bonus', 12, 2)->default(0);
            $table->decimal('gross_salary', 12, 2)->default(0);

            // Deductions
            $table->decimal('pf_deduction', 12, 2)->default(0);
            $table->decimal('tds_deduction', 12, 2)->default(0);
            $table->decimal('lwp_deduction', 12, 2)->default(0);
            $table->decimal('total_deductions', 12, 2)->default(0);

            // Net
            $table->decimal('net_salary', 12, 2)->default(0);

            $table->enum('status', ['draft', 'published', 'paid'])->default('draft');
            $table->json('snapshot_json')->nullable(); // Frozen snapshot of tax slabs & inputs as of lock
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payslips');
        Schema::dropIfExists('payroll_batches');
    }
};

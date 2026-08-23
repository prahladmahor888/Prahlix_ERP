<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->nullable()->constrained('clients')->onDelete('cascade');
            $table->string('title');
            $table->string('source')->nullable();
            $table->text('requirement_summary')->nullable();
            $table->decimal('deal_value', 14, 2)->default(0);
            $table->enum('pipeline_stage', ['new', 'contacted', 'proposal', 'negotiation', 'won', 'lost'])->default('new');
            $table->timestamps();
        });

        Schema::create('milestones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');
            $table->string('title');
            $table->decimal('amount', 14, 2)->default(0);
            $table->date('due_date')->nullable();
            $table->enum('status', ['pending', 'achieved', 'invoiced'])->default('pending');
            $table->timestamps();
        });

        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->foreignId('client_id')->constrained('clients')->onDelete('cascade');
            $table->foreignId('milestone_id')->nullable()->constrained('milestones')->onDelete('set null');
            $table->date('issue_date');
            $table->date('due_date');
            $table->decimal('total_amount', 14, 2)->default(0);
            $table->decimal('paid_amount', 14, 2)->default(0);
            $table->enum('status', ['draft', 'sent', 'partially_paid', 'paid', 'overdue'])->default('draft');
            $table->timestamps();
        });

        Schema::create('payment_ledgers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('invoices')->onDelete('cascade');
            $table->foreignId('client_id')->constrained('clients')->onDelete('cascade');
            $table->date('payment_date');
            $table->decimal('amount', 14, 2)->default(0);
            $table->string('payment_method')->default('Bank Transfer');
            $table->string('reference_no')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_ledgers');
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('milestones');
        Schema::dropIfExists('leads');
    }
};

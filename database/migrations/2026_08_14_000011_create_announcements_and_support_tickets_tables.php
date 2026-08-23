<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Company Announcements
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content');
            $table->string('category')->default('general'); // general, policy, urgent, event
            $table->boolean('pinned')->default(false);
            $table->foreignId('posted_by_user_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });

        // 2. Internal IT & HR Helpdesk Support Tickets
        Schema::create('support_tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number')->unique(); // e.g. TIC-1001
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('category'); // hardware, software, payroll, hr, access
            $table->string('priority')->default('medium'); // low, medium, high, critical
            $table->string('status')->default('open'); // open, in_progress, resolved, closed
            $table->string('subject');
            $table->text('description');
            $table->foreignId('assigned_to_user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });

        // 3. Official Company Policies
        Schema::create('company_policies', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category'); // hr, it, security, compensation
            $table->string('version')->default('v1.0');
            $table->text('summary');
            $table->timestamps();
        });

        // 4. Annual Holiday Calendar
        Schema::create('holidays', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->date('date');
            $table->string('day');
            $table->string('type')->default('gazetted'); // gazetted, restricted
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('holidays');
        Schema::dropIfExists('company_policies');
        Schema::dropIfExists('support_tickets');
        Schema::dropIfExists('announcements');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salary_revisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->decimal('previous_gross', 12, 2)->default(0);
            $table->decimal('new_gross', 12, 2)->default(0);
            $table->date('effective_date');
            $table->foreignId('revised_by')->nullable()->constrained('users')->onDelete('set null');
            $table->string('reason')->nullable();
            $table->timestamps();
        });

        Schema::create('employee_bonuses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->integer('month');
            $table->integer('year');
            $table->string('title');
            $table->decimal('amount', 12, 2)->default(0);
            $table->enum('type', ['bonus', 'incentive', 'penalty'])->default('bonus');
            $table->enum('status', ['pending', 'applied'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_bonuses');
        Schema::dropIfExists('salary_revisions');
    }
};

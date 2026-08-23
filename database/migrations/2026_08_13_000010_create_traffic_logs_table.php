<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('traffic_logs', function (Blueprint $table) {
            $table->id();
            $table->string('ip_address', 45);
            $table->string('method', 10);
            $table->string('url', 500);
            $table->string('path', 255);
            $table->string('route_name')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->integer('status_code')->default(200);
            $table->decimal('response_time_ms', 8, 2)->default(0);
            $table->text('user_agent')->nullable();
            $table->string('device_type', 20)->default('Desktop');
            $table->string('country', 50)->default('India');
            $table->timestamps();

            $table->index(['created_at', 'status_code']);
            $table->index('ip_address');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('traffic_logs');
    }
};

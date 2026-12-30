<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('laundry_name', 120);
            $table->string('contact_name', 120);
            $table->string('email', 150)->nullable()->index();
            $table->string('phone', 30)->nullable()->index();
            $table->string('city', 100)->nullable();
            $table->string('source', 50)->default('manual');
            $table->string('status', 30)->default('new')->index();
            $table->foreignId('recommended_plan_id')->nullable()->constrained('plans')->nullOnDelete();
            $table->foreignId('converted_tenant_id')->nullable()->constrained('tenants')->nullOnDelete();
            $table->timestamp('last_contacted_at')->nullable();
            $table->date('next_follow_up_at')->nullable()->index();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('lead_outreach_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->foreignId('sent_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('channel', 20);
            $table->string('subject', 180)->nullable();
            $table->text('message');
            $table->foreignId('plan_id')->nullable()->constrained('plans')->nullOnDelete();
            $table->string('recipient', 150)->nullable();
            $table->string('status', 20)->default('sent');
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_outreach_logs');
        Schema::dropIfExists('leads');
    }
};

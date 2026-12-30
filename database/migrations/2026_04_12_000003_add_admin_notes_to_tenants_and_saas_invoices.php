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
        Schema::table('tenants', function (Blueprint $table) {
            $table->text('admin_notes')->nullable()->after('trial_ends_at');
        });

        Schema::table('saas_invoices', function (Blueprint $table) {
            $table->string('payment_method', 50)->nullable()->after('payment_gateway_ref');
            $table->string('notes', 255)->nullable()->after('payment_method');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn('admin_notes');
        });

        Schema::table('saas_invoices', function (Blueprint $table) {
            $table->dropColumn(['payment_method', 'notes']);
        });
    }
};

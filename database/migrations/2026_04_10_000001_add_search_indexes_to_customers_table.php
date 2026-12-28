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
        Schema::table('customers', function (Blueprint $table) {
            $table->index(['tenant_id', 'phone'], 'customers_tenant_phone_index');
            $table->index(['tenant_id', 'name'], 'customers_tenant_name_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropIndex('customers_tenant_phone_index');
            $table->dropIndex('customers_tenant_name_index');
        });
    }
};

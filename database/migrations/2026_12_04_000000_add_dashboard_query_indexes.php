<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales', fn (Blueprint $table) => $table->index(['created_at', 'user_id'], 'sales_created_user_index'));
        Schema::table('sale_items', fn (Blueprint $table) => $table->index(['product_id', 'sale_id'], 'sale_items_product_sale_index'));
        Schema::table('payments', fn (Blueprint $table) => $table->index(['paid_at', 'method'], 'payments_paid_method_index'));
        Schema::table('debts', fn (Blueprint $table) => $table->index(['customer_id', 'status'], 'debts_customer_status_index'));
        Schema::table('stock_movements', fn (Blueprint $table) => $table->index(['product_id', 'created_at'], 'stock_product_created_index'));
    }

    public function down(): void
    {
        Schema::table('sales', fn (Blueprint $table) => $table->dropIndex('sales_created_user_index'));
        Schema::table('sale_items', fn (Blueprint $table) => $table->dropIndex('sale_items_product_sale_index'));
        Schema::table('payments', fn (Blueprint $table) => $table->dropIndex('payments_paid_method_index'));
        Schema::table('debts', fn (Blueprint $table) => $table->dropIndex('debts_customer_status_index'));
        Schema::table('stock_movements', fn (Blueprint $table) => $table->dropIndex('stock_product_created_index'));
    }
};

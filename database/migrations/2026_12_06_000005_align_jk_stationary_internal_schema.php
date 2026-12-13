<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('categories') && ! Schema::hasColumn('categories', 'deleted_at')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->softDeletes();
            });
        }

        if (Schema::hasTable('customers') && ! Schema::hasColumn('customers', 'deleted_at')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->softDeletes();
            });
        }

        if (Schema::hasTable('sales')) {
            if (DB::getDriverName() === 'mysql') {
                DB::statement("ALTER TABLE sales MODIFY status VARCHAR(20) NOT NULL DEFAULT 'paid'");
            } else {
                Schema::table('sales', function (Blueprint $table) {
                    $table->string('status', 20)->default('paid')->change();
                });
            }

            if (! Schema::hasIndex('sales', 'sales_customer_status_index')) {
                Schema::table('sales', fn (Blueprint $table) => $table->index(['customer_id', 'status'], 'sales_customer_status_index'));
            }
        }

        if (Schema::hasTable('payments')) {
            if (DB::getDriverName() === 'mysql') {
                DB::statement('ALTER TABLE payments MODIFY method VARCHAR(30) NOT NULL');
            } else {
                Schema::table('payments', function (Blueprint $table) {
                    $table->string('method', 30)->change();
                });
            }
        }

        if (Schema::hasTable('stock_movements')) {
            if (DB::getDriverName() === 'mysql') {
                DB::statement("ALTER TABLE stock_movements MODIFY type VARCHAR(20) NOT NULL DEFAULT 'adjustment'");
                DB::statement('ALTER TABLE stock_movements MODIFY balance_after INT NULL');
            } else {
                Schema::table('stock_movements', function (Blueprint $table) {
                    $table->string('type', 20)->default('adjustment')->change();
                    $table->integer('balance_after')->nullable()->change();
                });
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('sales') && Schema::hasIndex('sales', 'sales_customer_status_index')) {
            Schema::table('sales', fn (Blueprint $table) => $table->dropIndex('sales_customer_status_index'));
        }

        if (Schema::hasTable('customers') && Schema::hasColumn('customers', 'deleted_at')) {
            Schema::table('customers', fn (Blueprint $table) => $table->dropSoftDeletes());
        }

        if (Schema::hasTable('categories') && Schema::hasColumn('categories', 'deleted_at')) {
            Schema::table('categories', fn (Blueprint $table) => $table->dropSoftDeletes());
        }
    }
};

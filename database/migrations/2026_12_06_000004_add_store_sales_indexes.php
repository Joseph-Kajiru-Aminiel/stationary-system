<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach ([
            ['users', 'users_role_index', ['role']],
            ['sales', 'sales_sold_status_index', ['sold_at', 'status']],
            ['payments', 'payments_sale_paid_index', ['sale_id', 'paid_at']],
        ] as [$tableName, $indexName, $columns]) {
            if (! Schema::hasIndex($tableName, $indexName)) {
                Schema::table($tableName, fn (Blueprint $table) => $table->index($columns, $indexName));
            }
        }
    }

    public function down(): void
    {
        foreach ([
            ['users', 'users_role_index'],
            ['sales', 'sales_sold_status_index'],
            ['payments', 'payments_sale_paid_index'],
        ] as [$tableName, $indexName]) {
            if (Schema::hasIndex($tableName, $indexName)) {
                Schema::table($tableName, fn (Blueprint $table) => $table->dropIndex($indexName));
            }
        }
    }
};

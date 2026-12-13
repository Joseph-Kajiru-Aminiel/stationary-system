<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'role')) {
                $table->string('role', 30)->default('cashier')->after('email');
            }
        });
        if (! Schema::hasIndex('users', 'users_role_index')) {
            Schema::table('users', fn (Blueprint $table) => $table->index('role', 'users_role_index'));
        }
        Schema::table('categories', function (Blueprint $table) {
            if (! Schema::hasColumn('categories', 'description')) {
                $table->text('description')->nullable()->after('name');
            }
            if (! Schema::hasColumn('categories', 'image')) {
                $table->string('image')->nullable()->after('description');
            }
        });
        if (! Schema::hasIndex('categories', 'categories_name_unique')) {
            Schema::table('categories', fn (Blueprint $table) => $table->unique('name', 'categories_name_unique'));
        }

        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'image')) {
                $table->string('image')->nullable()->after('description');
            }
            if (! Schema::hasColumn('products', 'old_price')) {
                $table->decimal('old_price', 15, 2)->nullable()->after('sell_price');
            }
            if (! Schema::hasColumn('products', 'min_stock')) {
                $table->unsignedInteger('min_stock')->default(5)->after('stock');
            }
            if (! Schema::hasColumn('products', 'unit')) {
                $table->string('unit', 40)->default('kipande')->after('min_stock');
            }
            if (! Schema::hasColumn('products', 'deleted_at')) {
                $table->softDeletes();
            }
        });
        DB::statement('UPDATE products SET min_stock = low_stock_alert');
        if (! Schema::hasIndex('products', 'products_min_stock_index')) {
            Schema::table('products', fn (Blueprint $table) => $table->index(['stock', 'min_stock'], 'products_min_stock_index'));
        }

        Schema::table('customers', function (Blueprint $table) {
            if (! Schema::hasColumn('customers', 'notes')) {
                $table->text('notes')->nullable()->after('address');
            }
        });
        if (! Schema::hasIndex('customers', 'customers_phone_unique')) {
            Schema::table('customers', fn (Blueprint $table) => $table->unique('phone', 'customers_phone_unique'));
        }

        Schema::table('sales', function (Blueprint $table) {
            if (! Schema::hasColumn('sales', 'invoice_no')) {
                $table->string('invoice_no')->nullable()->after('invoice_number');
            }
            if (! Schema::hasColumn('sales', 'paid_amount')) {
                $table->decimal('paid_amount', 15, 2)->default(0)->after('paid');
            }
            if (! Schema::hasColumn('sales', 'balance')) {
                $table->decimal('balance', 15, 2)->default(0)->after('paid_amount');
            }
            if (! Schema::hasColumn('sales', 'sold_at')) {
                $table->timestamp('sold_at')->nullable()->after('created_at');
            }
        });
        DB::table('sales')->whereNull('invoice_no')->update(['invoice_no' => DB::raw('invoice_number')]);
        DB::table('sales')->whereNull('sold_at')->update(['sold_at' => DB::raw('created_at')]);
        DB::statement('UPDATE sales SET paid_amount = paid, balance = CASE WHEN total > paid THEN total - paid ELSE 0 END');
        if (! Schema::hasIndex('sales', 'sales_invoice_no_unique')) {
            Schema::table('sales', fn (Blueprint $table) => $table->unique('invoice_no', 'sales_invoice_no_unique'));
        }
        if (! Schema::hasIndex('sales', 'sales_sold_status_index')) {
            Schema::table('sales', fn (Blueprint $table) => $table->index(['sold_at', 'status'], 'sales_sold_status_index'));
        }

        Schema::table('sale_items', function (Blueprint $table) {
            if (! Schema::hasColumn('sale_items', 'buy_price')) {
                $table->decimal('buy_price', 15, 2)->default(0)->after('cost_price');
            }
            if (! Schema::hasColumn('sale_items', 'line_total')) {
                $table->decimal('line_total', 15, 2)->default(0)->after('subtotal');
            }
        });
        DB::statement('UPDATE sale_items SET buy_price = cost_price, line_total = subtotal');

        Schema::table('payments', function (Blueprint $table) {
            if (! Schema::hasColumn('payments', 'sale_id')) {
                $table->foreignId('sale_id')->nullable()->after('id')->constrained()->nullOnDelete();
            }
            if (! Schema::hasColumn('payments', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('sale_id')->constrained()->nullOnDelete();
            }
            if (! Schema::hasColumn('payments', 'reference')) {
                $table->string('reference')->nullable()->after('transaction_reference');
            }
        });
        if (Schema::hasColumn('payments', 'payable_type') && Schema::hasColumn('payments', 'payable_id')) {
            DB::table('payments')
                ->where('payable_type', 'App\\Models\\Sale')
                ->whereNull('sale_id')
                ->update(['sale_id' => DB::raw('payable_id')]);
        }
        DB::table('payments')->whereNull('reference')->update(['reference' => DB::raw('transaction_reference')]);
        if (! Schema::hasIndex('payments', 'payments_sale_paid_index')) {
            Schema::table('payments', fn (Blueprint $table) => $table->index(['sale_id', 'paid_at'], 'payments_sale_paid_index'));
        }

        Schema::table('stock_movements', function (Blueprint $table) {
            if (! Schema::hasColumn('stock_movements', 'note')) {
                $table->text('note')->nullable()->after('reason');
            }
        });
        DB::table('stock_movements')->whereNull('note')->update(['note' => DB::raw('reason')]);

        $this->increaseMoneyPrecision();
        $this->relaxLegacyEnumsForNewStatuses();
    }

    public function down(): void
    {
        $this->restoreLegacyEnums();
        $this->dropIndexIfExists('sales', 'sales_invoice_no_unique');
        $this->dropIndexIfExists('sales', 'sales_sold_status_index');
        $this->dropIndexIfExists('payments', 'payments_sale_paid_index');
        $this->dropIndexIfExists('users', 'users_role_index');
        $this->dropIndexIfExists('customers', 'customers_phone_unique');
        $this->dropIndexIfExists('products', 'products_min_stock_index');
        $this->dropIndexIfExists('categories', 'categories_name_unique');
        if (Schema::hasColumn('payments', 'sale_id')) {
            Schema::table('payments', fn (Blueprint $table) => $table->dropForeign(['sale_id']));
        }
        if (Schema::hasColumn('payments', 'user_id')) {
            Schema::table('payments', fn (Blueprint $table) => $table->dropForeign(['user_id']));
        }

        foreach ([
            'users' => ['role'],
            'categories' => ['description', 'image'],
            'products' => ['image', 'old_price', 'min_stock', 'unit', 'deleted_at'],
            'customers' => ['notes'],
            'sales' => ['invoice_no', 'paid_amount', 'balance', 'sold_at'],
            'sale_items' => ['buy_price', 'line_total'],
            'payments' => ['sale_id', 'user_id', 'reference'],
            'stock_movements' => ['note'],
        ] as $tableName => $columns) {
            $present = array_values(array_filter($columns, fn (string $column) => Schema::hasColumn($tableName, $column)));
            if ($present !== []) {
                Schema::table($tableName, fn (Blueprint $table) => $table->dropColumn($present));
            }
        }
    }

    private function increaseMoneyPrecision(): void
    {
        $moneyColumns = [
            'customers' => ['debt_limit'],
            'suppliers' => ['balance'],
            'products' => ['buy_price', 'sell_price', 'offer_price'],
            'purchases' => ['total', 'paid'],
            'purchase_items' => ['unit_cost', 'subtotal'],
            'sales' => ['subtotal', 'discount', 'tax', 'total', 'paid', 'paid_amount', 'balance'],
            'sale_items' => ['unit_price', 'cost_price', 'subtotal', 'buy_price', 'line_total'],
            'payments' => ['amount'],
            'debts' => ['amount', 'paid_amount'],
            'orders' => ['delivery_fee', 'total'],
            'order_items' => ['unit_price', 'subtotal'],
            'print_jobs' => ['estimated_price'],
            'expenses' => ['amount'],
        ];

        foreach ($moneyColumns as $tableName => $columns) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName, $columns) {
                foreach ($columns as $column) {
                    if (Schema::hasColumn($tableName, $column)) {
                        $definition = $table->decimal($column, 15, 2);
                        if ($tableName === 'products' && $column === 'offer_price') {
                            $definition->nullable();
                        }
                        $definition->change();
                    }
                }
            });
        }
    }

    private function relaxLegacyEnumsForNewStatuses(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("ALTER TABLE sales MODIFY status VARCHAR(20) NOT NULL DEFAULT 'paid'");
        DB::statement('ALTER TABLE payments MODIFY method VARCHAR(30) NOT NULL');
        DB::statement("ALTER TABLE stock_movements MODIFY type VARCHAR(20) NOT NULL DEFAULT 'adjustment'");
    }

    private function restoreLegacyEnums(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::table('sales')->where('status', 'unpaid')->update(['status' => 'debt']);
        DB::table('sales')->where('status', 'cancelled')->update(['status' => 'returned']);
        DB::table('payments')->where('method', 'airtel_money')->update(['method' => 'airtel']);
        DB::table('stock_movements')->where('type', 'in')->update(['type' => 'purchase']);
        DB::table('stock_movements')->where('type', 'out')->update(['type' => 'damage']);
        DB::table('stock_movements')->where('type', 'cancel')->update(['type' => 'return']);
        DB::statement("ALTER TABLE sales MODIFY status ENUM('paid','partial','debt','returned') NOT NULL DEFAULT 'paid'");
        DB::statement("ALTER TABLE payments MODIFY method ENUM('cash','mpesa','tigopesa','airtel','halopesa','bank') NOT NULL");
        DB::statement("ALTER TABLE stock_movements MODIFY type ENUM('purchase','sale','adjustment','damage','return') NOT NULL DEFAULT 'adjustment'");
    }

    private function dropIndexIfExists(string $table, string $index): void
    {
        if (Schema::hasIndex($table, $index)) {
            Schema::table($table, fn (Blueprint $blueprint) => $blueprint->dropIndex($index));
        }
    }
};

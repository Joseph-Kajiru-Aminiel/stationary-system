<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
            $table->boolean('is_active')->default(true)->after('password');
            $table->boolean('must_change_password')->default(false)->after('is_active');
            $table->timestamp('password_changed_at')->nullable()->after('must_change_password');
            $table->text('two_factor_secret')->nullable()->after('password_changed_at');
        });
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('offer_price', 12, 2)->nullable()->after('sell_price');
        });
        Schema::table('sales', function (Blueprint $table) {
            $table->softDeletes();
            $table->string('delete_reason')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn(['deleted_at', 'delete_reason']);
        });
        Schema::table('products', fn (Blueprint $table) => $table->dropColumn('offer_price'));
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'is_active', 'must_change_password', 'password_changed_at', 'two_factor_secret']);
        });
    }
};

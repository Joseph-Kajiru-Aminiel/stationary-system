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
        Schema::create('print_jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->string('file_path');
            $table->enum('size', ['A4', 'A3'])->default('A4');
            $table->enum('color_mode', ['bw', 'color'])->default('bw');
            $table->integer('copies')->default(1);
            $table->enum('service', ['print', 'photocopy', 'lamination', 'binding'])->default('print');
            $table->decimal('estimated_price', 12, 2)->default(0);
            $table->enum('status', ['pending', 'processing', 'ready', 'completed', 'cancelled'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('print_jobs');
    }
};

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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users', 'id')->onDelete('cascade');
            $table->decimal('amount', 20, 8)->index();
            $table->string('coin', 15)->default('USDT');
            $table->string('transaction_type', 10)->default('credit'); // e.g., 'credit', 'debit'
            $table->string('status', 12); // e.g., 'pending|processing', 'completed', 'failed'
            $table->string('address', 255)->nullable()->index(); // Optional wallet code
            $table->string('hash')->nullable(); // Optional transaction hash
            $table->string('network', 20)->nullable(); // Optional network code
            $table->decimal('fee', 10, 2)->nullable(); // Optional fee code
            $table->decimal('markup', 10, 2)->nullable(); // Optional markup code
            $table->decimal('markup_total', 10, 2)->nullable(); // Optional markup total code
            $table->decimal('priceWithoutMarkup', 20, 8)->nullable(); // Optional price without markup code
            $table->timestamps();

            // Composite indexes
            $table->index(['user_id', 'transaction_type', 'status', 'coin']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};

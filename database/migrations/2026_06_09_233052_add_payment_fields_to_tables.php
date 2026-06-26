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
        Schema::table('fishing_sessions', function (Blueprint $table) {
            $table->decimal('price', 10, 2)->default(50000); // Rp 50,000 by default
        });

        Schema::table('reservations', function (Blueprint $table) {
            $table->decimal('total_price', 10, 2)->default(0);
            $table->string('payment_status')->default('unpaid'); // unpaid, paid
            $table->string('proof_of_payment')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fishing_sessions', function (Blueprint $table) {
            $table->dropColumn('price');
        });

        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn(['total_price', 'payment_status', 'proof_of_payment']);
        });
    }
};

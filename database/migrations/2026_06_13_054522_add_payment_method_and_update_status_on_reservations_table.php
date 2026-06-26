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
        Schema::table('reservations', function (Blueprint $table) {
            $table->string('payment_method')->nullable()->after('total_price');
            $table->string('payment_status')->default('Belum Bayar')->change();
        });

        \Illuminate\Support\Facades\DB::table('reservations')->where('payment_status', 'unpaid')->update(['payment_status' => 'Belum Bayar']);
        \Illuminate\Support\Facades\DB::table('reservations')->where('payment_status', 'paid')->update(['payment_status' => 'Lunas']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn('payment_method');
            $table->string('payment_status')->default('unpaid')->change();
        });
    }
};

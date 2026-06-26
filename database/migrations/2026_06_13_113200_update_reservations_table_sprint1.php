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
            // Drop old foreign keys first (safe guards for migrate:fresh or sequential running)
            if (Schema::hasColumn('reservations', 'fishing_spot_id')) {
                $table->dropForeign(['fishing_spot_id']);
                $table->dropColumn('fishing_spot_id');
            }
            if (Schema::hasColumn('reservations', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }

            // Add new foreign keys
            $table->foreignId('spot_id')->constrained()->cascadeOnDelete();
            $table->foreignId('angler_id')->nullable()->constrained()->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropForeign(['spot_id']);
            $table->dropColumn('spot_id');

            $table->dropForeign(['angler_id']);
            $table->dropColumn('angler_id');

            $table->foreignId('fishing_spot_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
        });
    }
};

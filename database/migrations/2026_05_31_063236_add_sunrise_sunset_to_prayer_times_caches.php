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
        Schema::table('prayer_times_caches', function (Blueprint $table) {
            $table->string('sunrise_time')->nullable()->after('isha_time');
            $table->string('sunset_time')->nullable()->after('sunrise_time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prayer_times_caches', function (Blueprint $table) {
            $table->dropColumn(['sunrise_time', 'sunset_time']);
        });
    }
};

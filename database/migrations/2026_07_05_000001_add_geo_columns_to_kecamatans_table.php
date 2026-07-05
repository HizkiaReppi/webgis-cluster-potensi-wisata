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
        Schema::table('kecamatans', function (Blueprint $table) {
            $table->decimal('latitude', 10, 8)->nullable()->after('slug');
            $table->decimal('longitude', 11, 8)->nullable()->after('latitude');
            $table->json('polygon_geojson')->nullable()->after('longitude');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kecamatans', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude', 'polygon_geojson']);
        });
    }
};

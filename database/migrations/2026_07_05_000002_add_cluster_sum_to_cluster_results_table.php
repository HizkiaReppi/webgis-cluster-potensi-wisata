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
        Schema::table('cluster_results', function (Blueprint $table) {
            $table->decimal('cluster_sum', 18, 4)->default(0)->after('cluster_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cluster_results', function (Blueprint $table) {
            $table->dropColumn('cluster_sum');
        });
    }
};

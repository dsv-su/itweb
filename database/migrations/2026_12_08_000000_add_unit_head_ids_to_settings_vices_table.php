<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings_vices', function (Blueprint $table) {
            $table->json('unit_head_ids')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('settings_vices', function (Blueprint $table) {
            $table->dropColumn('unit_head_ids');
        });
    }
};

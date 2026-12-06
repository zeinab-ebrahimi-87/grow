<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            // ستون slot برای ذخیره بخش (صبح/ظهر/شب یا روز هفته یا هفته ماه)
            $table->string('slot')->nullable()->after('timeframe');
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn('slot');
        });
    }
};
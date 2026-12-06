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
       Schema::create('goals', function (Blueprint $table) {
        $table->id();
        $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
        $table->string('title');
        $table->text('description')->nullable();
        $table->string('icon')->default('🎯'); // آیکون ایموجی برای هر هدف
        $table->integer('progress')->default(0); // درصد پیشرفت
        $table->date('target_date')->nullable(); // ددلاین
        $table->string('status')->default('in_progress'); // in_progress, completed, postponed
        $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goals');
    }
};

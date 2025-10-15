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
        Schema::create('skill_dev_progress_updates', function (Blueprint $table) {
            $table->id();

            $table->foreignId('developing_skill_id')->constrained()->onDelete('cascade');
            $table->date('date');

            // For Single Video
            $table->string('watched_till_time')->nullable();  
            $table->float('watched_till_hours', 5, 2)->nullable();
            $table->float('completed_hours_today', 5, 2)->default(0);

            // For other materials
            $table->unsignedInteger('completed_units_today')->nullable();

            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skill_dev_progress_updates');
    }

};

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
        Schema::create('developing_skills', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->string('title');
            $table->text('description')->nullable();
            $table->string('category')->nullable();

            $table->enum('status', ['Not Started', 'In Progress', 'Completed'])->default('Not Started');
            $table->float('progress', 5, 2)->default(0);

            $table->enum('study_material_type', [
                'Course', 'Documentation', 'Video Playlist', 'Single Video', 'Book'
            ]);

            // Different total units by type
            $table->unsignedInteger('total_modules')->nullable();
            $table->unsignedInteger('total_chapters')->nullable();
            $table->unsignedInteger('total_parts')->nullable();
            $table->unsignedInteger('total_pages')->nullable();


            // For Single Video
            $table->string('total_duration_time')->nullable();
            $table->float('total_duration_hours', 5, 2)->nullable();

            $table->string('resource_link')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('developing_skills');
    }
};

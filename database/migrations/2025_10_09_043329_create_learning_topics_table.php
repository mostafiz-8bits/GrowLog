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
        Schema::create('learning_topics', function (Blueprint $table) {
            $table->id();

            // User relation
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');

            // Main fields
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('category')->nullable();

            // Track progress status
            $table->enum('progress', ['Not Started', 'In Progress', 'Completed'])
                  ->default('Not Started');

            // Optional resource link
            $table->string('resource_link')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('learning_topics');
    }
};

/* Update
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('learning_topics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->string('title');
            $table->string('category')->nullable(); // e.g. "Web Dev", "AI", "Databases"
            $table->text('description')->nullable();
            $table->enum('status', ['planned', 'learning', 'completed'])->default('planned');
            $table->integer('progress')->default(0); // percentage (0–100)
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_topics');
    }
};
*/
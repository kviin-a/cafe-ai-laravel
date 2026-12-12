
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agent_steps', function (Blueprint $table) {
            $table->id();

            $table->foreignId('agent_run_id')
                  ->constrained('agent_runs')
                  ->cascadeOnDelete();

            $table->integer('step_number');

            $table->string('step_type');
            $table->string('tool_name')->nullable();

            $table->json('input')->nullable();
            $table->json('output')->nullable();

            $table->string('status')->default('pending');

            $table->text('error_message')->nullable();

            $table->integer('execution_time')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agent_steps');
    }
};

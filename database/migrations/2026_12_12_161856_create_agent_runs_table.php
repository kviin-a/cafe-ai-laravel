
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agent_runs', function (Blueprint $table) {
            $table->id();

            $table->string('agent_name')->default('cafe_ai');
            $table->text('user_message');

            $table->text('response')->nullable();

            $table->string('status')->default('pending');

            $table->string('model')->nullable();
            $table->integer('execution_time')->nullable();

            $table->json('metadata')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agent_runs');
    }
};

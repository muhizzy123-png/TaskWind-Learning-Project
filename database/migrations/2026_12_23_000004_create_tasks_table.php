<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();

            // Tasks outlive the people attached to them, so these become null.
            $table->foreignId('creator_id')->nullable()->index()->constrained('users')->nullOnDelete();
            $table->foreignId('assignee_id')->nullable()->constrained('users')->nullOnDelete();

            $table->string('title');
            $table->text('description')->nullable();
            $table->string('status')->default('todo'); // App\Enums\TaskStatus
            $table->string('priority')->default('medium'); // App\Enums\TaskPriority
            $table->date('due_date')->nullable();
            $table->unsignedInteger('position')->default(0); // order inside a Kanban column
            $table->timestamps();

            $table->index(['project_id', 'status', 'position']); // Kanban board
            $table->index(['assignee_id', 'due_date']); // "my tasks" by deadline
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};

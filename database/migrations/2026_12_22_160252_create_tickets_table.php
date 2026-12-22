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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket-id')->unique()->nullable(false);
            $table->string('summary')->nullable(false);
            $table->string('description')->nullable(true);
            $table->enum('status', ['todo', 'in-progress', 'done'])->nullable(false)->default('todo');
            $table->string('gh-pr')->nullable(true);
            $table->integer('position')->nullable(false)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};

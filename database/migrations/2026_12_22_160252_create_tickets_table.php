<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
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
            $table->string('summary')->nullable(false);
            $table->string('description')->nullable(true);
            $table->enum('status', ['todo', 'in-progress', 'done'])->nullable(false)->default('todo');
            $table->string('gh-pr')->nullable(true);

            // 'position' will be added later, because `integer()` does not enforce
            // that the value is actually integer
            // $table->integer('position')->nullable(false)->default(0);
            $table->timestamps();
        });

        DB::statement(<<<'SQL'
            ALTER TABLE tickets
            ADD COLUMN position INTEGER NOT NULL DEFAULT 0
            CHECK (typeof(position) = 'integer')
        SQL);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};

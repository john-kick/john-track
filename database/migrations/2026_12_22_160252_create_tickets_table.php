<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE TABLE tickets (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                summary VARCHAR NOT NULL
                    CONSTRAINT tickets_summary_nonempty CHECK (length(trim(summary)) > 0),
                description VARCHAR,
                status VARCHAR NOT NULL DEFAULT 'todo'
                    CHECK (status IN ('todo', 'in-progress', 'done')),
                gh_pr VARCHAR,
                position INTEGER NOT NULL DEFAULT 0
                    CHECK (typeof(position) = 'integer'),
                created_at DATETIME,
                updated_at DATETIME
            )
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

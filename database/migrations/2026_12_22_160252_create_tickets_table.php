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
                    CONSTRAINT tickets_summary_nonempty
                    -- Code points in the Unicode White_Space property.
                    CHECK (length(trim(summary, char(
                        9, 10, 11, 12, 13, 32, 133, 160, 5760,
                        8192, 8193, 8194, 8195, 8196, 8197, 8198, 8199, 8200, 8201, 8202,
                        8232, 8233, 8239, 8287, 12288
                    ))) > 0)
                    CONSTRAINT tickets_summary_single_line
                    -- LF, vertical tab, form feed, CR, next line, line separator, paragraph separator.
                    CHECK (summary NOT GLOB ('*[' || char(10, 11, 12, 13, 133, 8232, 8233) || ']*')),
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

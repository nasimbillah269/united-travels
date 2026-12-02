<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Inquiry references (UT-YY-NNNNNN) use the row id as the serial, so the next
 * inquiry must get id 2865 or higher: the first new reference is UT-26-002865.
 */
return new class extends Migration
{
    public const START = 2865;

    public function up(): void
    {
        $next = max(self::START, (int) DB::table('inquiries')->max('id') + 1);
        DB::statement('ALTER TABLE inquiries AUTO_INCREMENT = '.$next);
    }

    public function down(): void
    {
        // Nothing to undo: ids already issued must stay unique.
    }
};

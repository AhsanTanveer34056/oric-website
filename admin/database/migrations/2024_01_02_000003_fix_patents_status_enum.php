<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("UPDATE patents SET patent_status = 'Granted' WHERE patent_status = 'Rejected'");
        DB::statement("ALTER TABLE patents MODIFY patent_status ENUM('Filed','Under Examination','Published','Granted','Commercialized') NOT NULL DEFAULT 'Filed'");
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("ALTER TABLE patents MODIFY patent_status ENUM('Filed','Under Examination','Published','Granted','Rejected') NOT NULL DEFAULT 'Filed'");
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // MySQL-only: SQLite doesn't support MODIFY and the original migration already has correct values
        if (DB::connection()->getDriverName() !== 'mysql') {
            return;
        }

        // Widen to VARCHAR so existing data doesn't block intermediate UPDATE values
        DB::statement("ALTER TABLE events MODIFY type VARCHAR(50) NOT NULL DEFAULT 'workshop'");
        DB::statement("ALTER TABLE events MODIFY status VARCHAR(50) NOT NULL DEFAULT 'upcoming'");

        // Fix type values
        DB::statement("UPDATE events SET type = LOWER(type)");
        DB::statement("UPDATE events SET type = 'announcement' WHERE type NOT IN ('workshop','seminar','conference','announcement')");

        // Fix status values: normalize case, then remap old labels
        DB::statement("UPDATE events SET status = LOWER(status)");
        DB::statement("UPDATE events SET status = 'upcoming'  WHERE status IN ('open', 'almost full', 'almost_full')");
        DB::statement("UPDATE events SET status = 'cancelled' WHERE status IN ('closed', 'canceled')");
        DB::statement("UPDATE events SET status = 'upcoming'  WHERE status NOT IN ('upcoming','ongoing','completed','cancelled')");

        // Re-apply strict enum constraints
        DB::statement("ALTER TABLE events MODIFY type ENUM('workshop','seminar','conference','announcement') NOT NULL DEFAULT 'workshop'");
        DB::statement("ALTER TABLE events MODIFY status ENUM('upcoming','ongoing','completed','cancelled') NOT NULL DEFAULT 'upcoming'");
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("ALTER TABLE events MODIFY status ENUM('Upcoming','Open','Almost Full','Closed') NOT NULL DEFAULT 'Upcoming'");
        DB::statement("ALTER TABLE events MODIFY type ENUM('workshop','seminar','conference','other') NOT NULL");
    }
};
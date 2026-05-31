<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('contact_submissions', 'ip_address')) {
            Schema::table('contact_submissions', function (Blueprint $table) {
                $table->string('ip_address', 45)->nullable()->after('response');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('contact_submissions', 'ip_address')) {
            Schema::table('contact_submissions', function (Blueprint $table) {
                $table->dropColumn('ip_address');
            });
        }
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('newsletter_subscribers', 'unsubscribe_token')) {
            Schema::table('newsletter_subscribers', function (Blueprint $table) {
                $table->string('unsubscribe_token', 64)->nullable()->unique()->after('status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('newsletter_subscribers', 'unsubscribe_token')) {
            Schema::table('newsletter_subscribers', function (Blueprint $table) {
                $table->dropColumn('unsubscribe_token');
            });
        }
    }
};
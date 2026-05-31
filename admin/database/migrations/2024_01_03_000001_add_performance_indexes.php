<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // events — homepage and event-listing pages filter by status + date, and by type
        Schema::table('events', function (Blueprint $table) {
            $table->index(['status', 'event_date'], 'idx_events_status_date');
            $table->index('type', 'idx_events_type');
        });

        // research_projects — listing pages filter by status
        Schema::table('research_projects', function (Blueprint $table) {
            $table->index('status', 'idx_projects_status');
        });

        // publications — filtered by status, ordered by year
        Schema::table('publications', function (Blueprint $table) {
            $table->index(['status', 'year'], 'idx_publications_status_year');
        });

        // funding_opportunities — deadline widget orders by deadline_date
        Schema::table('funding_opportunities', function (Blueprint $table) {
            $table->index(['status', 'deadline_date'], 'idx_funding_status_deadline');
        });

        // newsletter_subscribers — unique email lookup on subscribe
        Schema::table('newsletter_subscribers', function (Blueprint $table) {
            $table->index('status', 'idx_newsletter_status');
        });

        // contact_submissions — admin lists filter by status
        Schema::table('contact_submissions', function (Blueprint $table) {
            $table->index('status', 'idx_contacts_status');
        });

        // news_announcements — filtered by status and publish_date
        Schema::table('news_announcements', function (Blueprint $table) {
            $table->index(['status', 'publish_date'], 'idx_news_status_date');
        });

        // success_stories — filtered by status
        Schema::table('success_stories', function (Blueprint $table) {
            $table->index('status', 'idx_stories_status');
        });

        // downloads — filtered by status
        Schema::table('downloads', function (Blueprint $table) {
            $table->index('status', 'idx_downloads_status');
        });

        // site_settings — key lookup on every getSetting() call
        Schema::table('site_settings', function (Blueprint $table) {
            // key column already has a unique constraint from migration, which creates an index
            // Adding an explicit one here only if missing
        });
    }

    public function down(): void
    {
        Schema::table('events',                function (Blueprint $t) { $t->dropIndex('idx_events_status_date'); $t->dropIndex('idx_events_type'); });
        Schema::table('research_projects',     function (Blueprint $t) { $t->dropIndex('idx_projects_status'); });
        Schema::table('publications',          function (Blueprint $t) { $t->dropIndex('idx_publications_status_year'); });
        Schema::table('funding_opportunities', function (Blueprint $t) { $t->dropIndex('idx_funding_status_deadline'); });
        Schema::table('newsletter_subscribers',function (Blueprint $t) { $t->dropIndex('idx_newsletter_status'); });
        Schema::table('contact_submissions',   function (Blueprint $t) { $t->dropIndex('idx_contacts_status'); });
        Schema::table('news_announcements',    function (Blueprint $t) { $t->dropIndex('idx_news_status_date'); });
        Schema::table('success_stories',       function (Blueprint $t) { $t->dropIndex('idx_stories_status'); });
        Schema::table('downloads',             function (Blueprint $t) { $t->dropIndex('idx_downloads_status'); });
    }
};
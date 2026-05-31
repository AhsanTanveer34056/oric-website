<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('group')->default('general');
            $table->string('label');
            $table->enum('type', ['text', 'textarea', 'url', 'email', 'phone'])->default('text');
            $table->timestamps();
        });

        // Seed default settings
        $defaults = [
            // About
            ['key' => 'about_introduction',  'group' => 'about',   'label' => 'Introduction Text',      'type' => 'textarea', 'value' => ''],
            ['key' => 'about_vision',         'group' => 'about',   'label' => 'Vision Statement',       'type' => 'textarea', 'value' => ''],
            ['key' => 'about_mission',        'group' => 'about',   'label' => 'Mission Statement',      'type' => 'textarea', 'value' => ''],
            ['key' => 'about_established',    'group' => 'about',   'label' => 'Year Established',       'type' => 'text',     'value' => '2003'],
            // Contact
            ['key' => 'contact_director_name', 'group' => 'contact', 'label' => 'Director Name',        'type' => 'text',     'value' => ''],
            ['key' => 'contact_director_email','group' => 'contact', 'label' => 'Director Email',        'type' => 'email',    'value' => 'director.oric@uaf.edu.pk'],
            ['key' => 'contact_phone',         'group' => 'contact', 'label' => 'Office Phone',          'type' => 'phone',    'value' => '+92-41-9200161'],
            ['key' => 'contact_address',       'group' => 'contact', 'label' => 'Office Address',        'type' => 'textarea', 'value' => 'ORIC Building, University of Agriculture, Faisalabad, Pakistan'],
            ['key' => 'contact_email',         'group' => 'contact', 'label' => 'General Email',         'type' => 'email',    'value' => 'oric@uaf.edu.pk'],
            // Social
            ['key' => 'social_facebook',  'group' => 'social', 'label' => 'Facebook URL',   'type' => 'url', 'value' => ''],
            ['key' => 'social_twitter',   'group' => 'social', 'label' => 'Twitter URL',    'type' => 'url', 'value' => ''],
            ['key' => 'social_linkedin',  'group' => 'social', 'label' => 'LinkedIn URL',   'type' => 'url', 'value' => ''],
            ['key' => 'social_youtube',   'group' => 'social', 'label' => 'YouTube URL',    'type' => 'url', 'value' => ''],
        ];

        foreach ($defaults as $setting) {
            DB::table('site_settings')->insert(array_merge($setting, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
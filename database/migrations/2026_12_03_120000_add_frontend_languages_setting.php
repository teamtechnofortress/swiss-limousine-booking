<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('app_settings')->insertOrIgnore([
            'key' => 'frontend_languages',
            'value' => '["en","de","fr","it","es"]',
            'type' => 'json',
            'group' => 'languages',
            'description' => 'Languages available in the customer website language selector. English is always enabled.',
            'is_secret' => false,
            'editable_by' => 'languages.manage',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Cache::forget('settings:public-values');
    }

    public function down(): void
    {
        DB::table('app_settings')->where('key', 'frontend_languages')->delete();
        Cache::forget('settings:public-values');
    }
};

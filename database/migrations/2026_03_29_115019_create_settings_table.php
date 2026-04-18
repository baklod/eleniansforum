<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // Seed defaults
        $defaults = [
            ['key' => 'forum_name',       'value' => 'Elenians'],
            ['key' => 'tagline',          'value' => 'Open community forum'],
            ['key' => 'notice_bar_text',  'value' => "You're browsing anonymously — no sign-up required. Just jump in and post."],
            ['key' => 'allow_threads',    'value' => '1'],
            ['key' => 'allow_replies',    'value' => '1'],
            ['key' => 'rate_limit',       'value' => '10'],
            ['key' => 'max_title_length', 'value' => '150'],
        ];

        foreach ($defaults as $row) {
            DB::table('settings')->insert(array_merge($row, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};

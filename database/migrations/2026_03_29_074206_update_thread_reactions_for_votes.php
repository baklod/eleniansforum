<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('thread_reactions', function (Blueprint $table) {
            $table->string('type')->default('up')->after('device_uuid');
        });

        Schema::table('threads', function (Blueprint $table) {
            $table->dropColumn('likes_count');
            $table->unsignedInteger('upvotes_count')->default(0)->after('views_count');
            $table->unsignedInteger('downvotes_count')->default(0)->after('upvotes_count');
        });
    }

    public function down(): void
    {
        Schema::table('threads', function (Blueprint $table) {
            $table->dropColumn(['upvotes_count', 'downvotes_count']);
            $table->unsignedInteger('likes_count')->default(0)->after('views_count');
        });

        Schema::table('thread_reactions', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
};

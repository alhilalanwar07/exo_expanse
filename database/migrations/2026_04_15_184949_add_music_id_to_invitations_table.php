<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('invitations') && ! Schema::hasColumn('invitations', 'music_id')) {
            Schema::table('invitations', function (Blueprint $table) {
                $table->foreignId('music_id')->nullable()->constrained('background_music')->nullOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('invitations') && Schema::hasColumn('invitations', 'music_id')) {
            Schema::table('invitations', function (Blueprint $table) {
                $table->dropForeign(['music_id']);
                $table->dropColumn('music_id');
            });
        }
    }
};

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
        if (Schema::hasTable('invitations') && ! Schema::hasColumn('invitations', 'theme_customization')) {
            Schema::table('invitations', function (Blueprint $table) {
                $table->json('theme_customization')->nullable()->after('theme_id')->comment('Stores custom colors, fonts, and CSS');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('invitations') && Schema::hasColumn('invitations', 'theme_customization')) {
            Schema::table('invitations', function (Blueprint $table) {
                $table->dropColumn('theme_customization');
            });
        }
    }
};

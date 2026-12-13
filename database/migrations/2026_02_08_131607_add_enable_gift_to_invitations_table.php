<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('invitations') && ! Schema::hasColumn('invitations', 'enable_gift')) {
            Schema::table('invitations', function (Blueprint $table) {
                $table->boolean('enable_gift')->default(false)->after('enable_gallery');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('invitations') && Schema::hasColumn('invitations', 'enable_gift')) {
            Schema::table('invitations', function (Blueprint $table) {
                $table->dropColumn('enable_gift');
            });
        }
    }
};

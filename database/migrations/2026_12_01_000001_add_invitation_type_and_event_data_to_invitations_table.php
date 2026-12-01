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
        Schema::table('invitations', function (Blueprint $table) {
            if (! Schema::hasColumn('invitations', 'invitation_type')) {
                $table->string('invitation_type', 50)
                    ->default('wedding')
                    ->index()
                    ->after('user_id');
            }

            if (! Schema::hasColumn('invitations', 'event_data')) {
                $table->json('event_data')
                    ->nullable()
                    ->after('custom_styles');
            }

            if (Schema::hasColumn('invitations', 'bride_name')) {
                $table->string('bride_name')->nullable()->change();
            }

            if (Schema::hasColumn('invitations', 'groom_name')) {
                $table->string('groom_name')->nullable()->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invitations', function (Blueprint $table) {
            if (Schema::hasColumn('invitations', 'event_data')) {
                $table->dropColumn('event_data');
            }

            if (Schema::hasColumn('invitations', 'invitation_type')) {
                $table->dropIndex(['invitation_type']);
                $table->dropColumn('invitation_type');
            }
        });
    }
};

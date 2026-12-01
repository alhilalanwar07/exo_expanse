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
        Schema::table('wishes', function (Blueprint $table) {
            if (! Schema::hasColumn('wishes', 'attendance_status')) {
                $table->string('attendance_status', 30)->nullable()->after('message');
            }

            if (! Schema::hasColumn('wishes', 'pax')) {
                $table->unsignedTinyInteger('pax')->default(1)->after('attendance_status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('wishes', function (Blueprint $table) {
            $cols = array_values(array_filter(
                ['attendance_status', 'pax'],
                fn (string $col) => Schema::hasColumn('wishes', $col)
            ));

            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });
    }
};

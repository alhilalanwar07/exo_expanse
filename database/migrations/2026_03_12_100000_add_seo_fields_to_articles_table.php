<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('articles')) {
            return;
        }

        Schema::table('articles', function (Blueprint $table) {
            if (! Schema::hasColumn('articles', 'meta_description')) {
                $table->string('meta_description', 160)->nullable()->after('excerpt');
            }
            if (! Schema::hasColumn('articles', 'focus_keyword')) {
                $table->string('focus_keyword', 100)->nullable()->after('meta_description');
            }
            if (! Schema::hasColumn('articles', 'meta_keywords')) {
                $table->string('meta_keywords', 255)->nullable()->after('focus_keyword');
            }
            if (! Schema::hasColumn('articles', 'reading_time')) {
                $table->unsignedSmallInteger('reading_time')->nullable()->after('meta_keywords');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('articles')) {
            return;
        }

        $cols = array_values(array_filter(
            ['meta_description', 'focus_keyword', 'meta_keywords', 'reading_time'],
            fn (string $col) => Schema::hasColumn('articles', $col)
        ));

        if ($cols !== []) {
            Schema::table('articles', function (Blueprint $table) use ($cols) {
                $table->dropColumn($cols);
            });
        }
    }
};

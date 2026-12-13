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
        if (! Schema::hasTable('themes')) {
            return;
        }

        Schema::table('themes', function (Blueprint $table) {
            if (! Schema::hasColumn('themes', 'primary_color')) {
                $table->string('primary_color')->nullable()->default('#FFFFFF');
            }
            if (! Schema::hasColumn('themes', 'secondary_color')) {
                $table->string('secondary_color')->nullable()->default('#4E4E4E');
            }
            if (! Schema::hasColumn('themes', 'accent_color')) {
                $table->string('accent_color')->nullable()->default('#D4AF37');
            }
            if (! Schema::hasColumn('themes', 'text_color')) {
                $table->string('text_color')->nullable()->default('#212529');
            }
            if (! Schema::hasColumn('themes', 'heading_color')) {
                $table->string('heading_color')->nullable()->default('#2C2C2C');
            }
            if (! Schema::hasColumn('themes', 'background_color')) {
                $table->string('background_color')->nullable()->default('#F8F9FA');
            }

            if (! Schema::hasColumn('themes', 'heading_font')) {
                $table->string('heading_font')->nullable()->default('Italiana');
            }
            if (! Schema::hasColumn('themes', 'body_font')) {
                $table->string('body_font')->nullable()->default('Roboto');
            }
            if (! Schema::hasColumn('themes', 'accent_font')) {
                $table->string('accent_font')->nullable()->default('Sacramento');
            }

            if (! Schema::hasColumn('themes', 'container_max_width')) {
                $table->integer('container_max_width')->nullable()->default(440);
            }
            if (! Schema::hasColumn('themes', 'heading_size')) {
                $table->integer('heading_size')->nullable()->default(32);
            }
            if (! Schema::hasColumn('themes', 'border_radius')) {
                $table->string('border_radius')->nullable()->default('8px');
            }

            if (! Schema::hasColumn('themes', 'overlay_gradient')) {
                $table->string('overlay_gradient')->nullable();
            }
            if (! Schema::hasColumn('themes', 'overlay_opacity')) {
                $table->integer('overlay_opacity')->nullable()->default(60);
            }
            if (! Schema::hasColumn('themes', 'button_style')) {
                $table->string('button_style')->nullable()->default('rounded');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('themes')) {
            return;
        }

        $cols = array_values(array_filter([
            'primary_color', 'secondary_color', 'accent_color',
            'text_color', 'heading_color', 'background_color',
            'heading_font', 'body_font', 'accent_font',
            'container_max_width', 'heading_size', 'border_radius',
            'overlay_gradient', 'overlay_opacity', 'button_style',
        ], fn (string $col) => Schema::hasColumn('themes', $col)));

        if ($cols !== []) {
            Schema::table('themes', function (Blueprint $table) use ($cols) {
                $table->dropColumn($cols);
            });
        }
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('invitation_photos')) {
            Schema::create('invitation_photos', function (Blueprint $table) {
                $table->id();
                $table->foreignId('invitation_id')->constrained()->cascadeOnDelete();
                $table->string('path');
                $table->string('caption')->nullable();
                $table->integer('order')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('invitation_photos');
    }
};

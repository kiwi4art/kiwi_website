<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Placeholder colour and size of each stored portfolio image (keyed by its -1440.webp path). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolio_image_meta', function (Blueprint $t) {
            $t->id(); $t->string('path',120)->unique(); $t->char('color',7);
            $t->unsignedSmallInteger('width')->nullable(); $t->unsignedSmallInteger('height')->nullable(); $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolio_image_meta');
    }
};

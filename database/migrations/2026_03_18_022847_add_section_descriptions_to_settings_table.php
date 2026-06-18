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
        Schema::table('settings', function (Blueprint $table) {
            $table->string('services_section_text')->nullable();
            $table->string('team_section_text')->nullable();
            $table->string('testimonials_section_text')->nullable();
            $table->string('contact_section_text')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'services_section_text',
                'team_section_text',
                'testimonials_section_text',
                'contact_section_text',
            ]);
        });
    }
};

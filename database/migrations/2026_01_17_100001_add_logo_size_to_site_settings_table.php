<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->integer('header_logo_width')->nullable()->after('site_favicon');
            $table->integer('header_logo_height')->nullable()->after('header_logo_width');
            $table->integer('footer_logo_width')->nullable()->after('header_logo_height');
            $table->integer('footer_logo_height')->nullable()->after('footer_logo_width');
        });
    }

    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn(['header_logo_width', 'header_logo_height', 'footer_logo_width', 'footer_logo_height']);
        });
    }
};

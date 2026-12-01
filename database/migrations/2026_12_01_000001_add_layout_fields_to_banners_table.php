<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('banners', function (Blueprint $table) {
            if (!Schema::hasColumn('banners', 'placement')) {
                $table->string('placement')->default('hero_main')->after('id')->index();
            }
            if (!Schema::hasColumn('banners', 'badge_text')) {
                $table->string('badge_text')->nullable()->after('subtitle');
            }
            if (!Schema::hasColumn('banners', 'button_text')) {
                $table->string('button_text')->nullable()->after('badge_text');
            }
            if (!Schema::hasColumn('banners', 'bg_color')) {
                $table->string('bg_color')->nullable()->after('button_text');
            }
            if (!Schema::hasColumn('banners', 'hide_text_overlay')) {
                $table->boolean('hide_text_overlay')->default(false)->after('is_active');
            }
        });
    }

    public function down(): void
    {
        Schema::table('banners', function (Blueprint $table) {
            foreach (['placement', 'badge_text', 'button_text', 'bg_color', 'hide_text_overlay'] as $col) {
                if (Schema::hasColumn('banners', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};

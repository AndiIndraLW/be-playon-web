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
        Schema::table('homepage_settings', function (Blueprint $table) {
            $table->string('problem_frame_title')->nullable()->after('section_1_button_link');
            $table->text('problem_frame_text_1')->nullable()->after('problem_frame_title');
            $table->text('problem_frame_text_2')->nullable()->after('problem_frame_text_1');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('homepage_settings', function (Blueprint $table) {
            $table->dropColumn([
                'problem_frame_title',
                'problem_frame_text_1',
                'problem_frame_text_2',
            ]);
        });
    }
};

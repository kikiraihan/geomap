<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('advertisement_cards', function (Blueprint $table) {
            $table->string('icon_color', 30)->default('#decfc0')->after('icon');
            $table->string('card_bg_color', 30)->default('#E8DFD6')->change();
            $table->string('card_text_color', 30)->default('#2B1E1A')->change();
            $table->string('button_bg_color', 30)->default('#E3A12B')->change();
            $table->string('button_text_color', 30)->default('#FFFFFF')->change();
        });

        // Mapping Tailwind class → hex for existing data conversion
        $bgMap = [
            'bg-alt' => '#E8DFD6', 'bg-primary-dark' => '#2B1E1A',
            'bg-secondary-brown' => '#4A342E', 'bg-accent' => '#E3A12B',
            'bg-white' => '#ffffff', 'bg-black' => '#000000',
        ];
        $textMap = [
            'text-primary-dark' => '#2B1E1A', 'text-accent' => '#E3A12B',
            'text-body' => '#2F2A28', 'text-white' => '#ffffff', 'text-black' => '#000000',
        ];

        $rows = DB::table('advertisement_cards')->get();
        foreach ($rows as $row) {
            DB::table('advertisement_cards')->where('id', $row->id)->update([
                'card_bg_color' => $bgMap[$row->card_bg_color] ?? $row->card_bg_color,
                'card_text_color' => $textMap[$row->card_text_color] ?? $row->card_text_color,
                'button_bg_color' => $bgMap[$row->button_bg_color] ?? $row->button_bg_color,
                'button_text_color' => $textMap[$row->button_text_color] ?? $row->button_text_color,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('advertisement_cards', function (Blueprint $table) {
            $table->dropColumn('icon_color');
            $table->string('card_bg_color', 30)->default('bg-alt')->change();
            $table->string('card_text_color', 30)->default('text-primary-dark')->change();
            $table->string('button_bg_color', 30)->default('bg-accent')->change();
            $table->string('button_text_color', 30)->default('text-white')->change();
        });
    }
};

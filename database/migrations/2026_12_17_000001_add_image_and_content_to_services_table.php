<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Revisi 2026-12: layanan punya halaman detail sendiri (model blog) —
 * gambar sampul + artikel panjang (penjelasan detail, contoh pekerjaan, harga).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->string('image')->nullable()->after('description');      // sampul (disk public, services/)
            $table->longText('content')->nullable()->after('image');         // artikel detail (HTML RichEditor)
            $table->string('meta_description', 300)->nullable()->after('content');
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['image', 'content', 'meta_description']);
        });
    }
};

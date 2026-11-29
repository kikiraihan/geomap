<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Produk digital / aplikasi GeoMap — ditampilkan di section "Produk" pada
 * landing page dan di halaman publik /produk. Dikelola dari admin → Produk.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('url')->nullable();              // alamat aplikasi (dibuka di tab baru)
            $table->string('tagline')->nullable();          // satu kalimat pendek
            $table->text('description')->nullable();
            $table->string('category', 100)->nullable();    // label kecil di atas nama
            $table->string('status', 20)->default('soon');  // live | beta | soon
            $table->json('audience')->nullable();           // untuk siapa (list string)
            $table->json('features')->nullable();           // fitur utama (list string)
            $table->string('pricing')->nullable();          // catatan harga singkat
            $table->string('cta_text', 100)->nullable();    // teks tombol kartu
            $table->string('monogram', 3)->nullable();      // 1–3 huruf pengganti logo
            $table->string('logo')->nullable();             // path di disk public
            $table->boolean('is_featured')->default(false); // kartu besar oranye di landing
            $table->boolean('is_active')->default(true);    // tampil di website atau tidak
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

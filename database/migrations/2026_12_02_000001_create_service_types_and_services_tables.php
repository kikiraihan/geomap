<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Katalog layanan GeoMap (halaman /layanan, admin → Layanan).
 * service_types = tipe/kategori umum (Pembuatan Peta, Pengolahan Data Spasial, ...),
 * services      = layanan yang bisa dipesan di bawah satu tipe.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('icon', 100)->nullable();          // kelas FontAwesome
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_type_id')->nullable()->constrained('service_types')->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('tagline')->nullable();             // satu kalimat pendek
            $table->text('description')->nullable();
            $table->string('price_type', 20)->default('quote'); // fixed | range | quote
            $table->unsignedBigInteger('price')->nullable();      // fixed (Rp)
            $table->unsignedBigInteger('price_min')->nullable();  // range (Rp)
            $table->unsignedBigInteger('price_max')->nullable();  // range (Rp)
            $table->string('price_unit', 100)->nullable();        // "per peta", "per lembar"
            $table->string('duration', 100)->nullable();          // estimasi pengerjaan
            $table->json('features')->nullable();                 // list string
            $table->json('deliverables')->nullable();             // list string: JPG, PDF, SHP ...
            $table->json('specs')->nullable();                    // [{label, value}] mis. Skala, Sistem koordinat
            $table->unsignedBigInteger('cost')->nullable();       // biaya modal per pesanan (internal, admin saja)
            $table->unsignedTinyInteger('margin_pct')->nullable(); // target margin % (internal, admin saja)
            $table->string('whatsapp_message')->nullable();       // pesan WA khusus (opsional)
            $table->boolean('show_price')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->string('badge_label', 50)->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
        Schema::dropIfExists('service_types');
    }
};

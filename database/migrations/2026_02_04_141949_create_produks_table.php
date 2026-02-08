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
        Schema::create('produks', function (Blueprint $table) {
            $table->id('ProdukId');
            $table->string('KodeProduk')->unique();
            $table->string('NamaProduk');
            $table->text('Deskripsi')->nullable();
            $table->decimal('HargaProduk',10,2);
            $table->decimal('StokProduk')->default(0);
            $table->foreignId('KategoriId')->constrained('kategories' , 'KategoriId')->onDelete('cascade');
            $table->string('Gambar')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};

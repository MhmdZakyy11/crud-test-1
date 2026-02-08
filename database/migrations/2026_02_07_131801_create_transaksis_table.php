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
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id('TransaksiId');
            $table->string('NoTransaksi')->unique();
            $table->foreignId('UserId')->constrained('users', 'UserId')->onDelete('cascade');
            $table->date('TanggalTransaksi')->constrained('users', 'UserId')->onDelete('cascade');
            $table->decimal('Total' , 15,2);
            $table->decimal('Bayar' , 15,2);
            $table->decimal('Kembalian' , 15,2);
            $table->enum('Status',['pending','sukses','batal'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};

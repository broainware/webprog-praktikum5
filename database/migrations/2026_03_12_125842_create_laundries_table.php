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
    Schema::create('laundries', function (Blueprint $table) {
        $table->id();
        $table->string('no_transaksi')->unique(); 
        $table->string('nama_pelanggan');        
        $table->string('jenis_layanan');         
        $table->float('berat_kg');               
        $table->timestamps();                   
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laundries');
    }
};

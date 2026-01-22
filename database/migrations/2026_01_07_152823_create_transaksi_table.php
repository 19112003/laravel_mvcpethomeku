<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('transaksis', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->foreignId('service_id')->constrained()->cascadeOnDelete();
        $table->dateTime('tanggal_order');
        $table->integer('total_harga');
        $table->enum('status', ['pending', 'selesai', 'batal'])->default('pending');
        $table->timestamps();
    });
   
}

    public function down()
    {
        Schema::dropIfExists('transaksis');
    }
};

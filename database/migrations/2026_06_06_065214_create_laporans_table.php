<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLaporansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('laporans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pembayaran_id')->constrained();
            $table->integer('jumlah_mahasiswa_baru_perprodi');
            $table->string('nama_lengkap');
            $table->string('nama_fakultas');
            $table->string('nama_program_studi');
            $table->integer('total_pemasukan_perprodi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('laporans');
    }
}

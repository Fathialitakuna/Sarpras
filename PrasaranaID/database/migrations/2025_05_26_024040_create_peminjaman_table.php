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
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable()->unique();
            $table->string('borrower_name');
            $table->unsignedBigInteger('barang_id');
            $table->integer('jumlah');
            $table->date('borrow_date');
            $table->string('lokasi');
            $table->date('return_date')->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();

            $table->foreign('barang_id')->references('id')->on('barangs')->onDelete('cascade');
        });
    }

    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};

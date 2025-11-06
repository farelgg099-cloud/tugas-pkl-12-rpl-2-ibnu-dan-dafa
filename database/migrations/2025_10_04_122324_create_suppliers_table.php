<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama supplier
            $table->string('phone')->nullable(); // Nomor kontak
            $table->string('email')->nullable();
            $table->string('address')->nullable();
            $table->string('product_name'); // Barang yang dijual
            $table->decimal('purchase_price', 12, 2)->default(0); // Harga beli barang
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};

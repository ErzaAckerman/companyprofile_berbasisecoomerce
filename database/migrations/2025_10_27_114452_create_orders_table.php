<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // Menambahkan kolom untuk menyimpan detail item per baris
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->integer('qty')->default(1);
            $table->text('alamat')->nullable();
            $table->string('telepon')->nullable();
            $table->decimal('total_harga', 15, 2)->default(0); // Ganti 'total' jadi 'total_harga'
            $table->string('status')->default('baru');
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

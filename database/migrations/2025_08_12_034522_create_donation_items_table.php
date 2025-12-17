<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donation_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('donation_id');
            $table->string('item_name');
            $table->integer('quantity')->default(1);
            $table->decimal('price', 10, 2)->default(0);
            $table->timestamps();

            // Relasi ke tabel donations
            $table->foreign('donation_id')->references('id')->on('donations')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donation_items');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->bigIncrements('id_cart_item');

            // HARUS SIGNED BIGINT (tanpa unsigned)
            $table->bigInteger('id_users');
            $table->bigInteger('id_servis');

            $table->unsignedInteger('quantity')->default(1);
            $table->timestamps();

            // 1 user + 1 servis = 1 baris
            $table->unique(['id_users', 'id_servis']);

            // Foreign key (SEKARANG SUDAH MATCH)
            $table->foreign('id_users')
                ->references('id_users')->on('users')
                ->onDelete('cascade');

            $table->foreign('id_servis')
                ->references('id_servis')->on('servis')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};

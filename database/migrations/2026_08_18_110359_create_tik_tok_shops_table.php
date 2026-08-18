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
        Schema::create('tik_tok_shops', function (Blueprint $table) {
            $table->id();

            $table->string('shop_id')->nullable()->index();
            $table->string('shop_cipher')->nullable()->index();
            $table->string('shop_name')->nullable();

            $table->text('access_token');
            $table->text('refresh_token');

            $table->unsignedBigInteger('access_token_expire_in')->nullable();
            $table->unsignedBigInteger('refresh_token_expire_in')->nullable();

            $table->string('seller_name')->nullable();
            $table->string('region')->nullable();

            $table->json('raw_data')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tik_tok_shops');
    }
};

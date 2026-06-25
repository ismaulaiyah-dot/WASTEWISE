<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEcoMarketplaceTables extends Migration
{
    public function up()
    {
        Schema::create('eco_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->text('description');
            $table->decimal('price', 12, 2)->default(0.00);
            $table->integer('price_points')->default(0);
            $table->string('category');
            $table->string('image')->nullable();
            $table->integer('stock')->default(10);
            $table->timestamps();
        });

        Schema::create('eco_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('buyer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('seller_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('eco_product_id')->constrained('eco_products')->onDelete('cascade');
            $table->integer('quantity')->default(1);
            $table->decimal('total_price', 12, 2)->default(0.00);
            $table->string('payment_method')->default('cash'); // 'cash' or 'points'
            $table->string('status')->default('completed'); // 'pending', 'completed'
            $table->timestamps();
        });

        Schema::create('product_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('eco_product_id')->constrained('eco_products')->onDelete('cascade');
            $table->integer('rating')->default(5);
            $table->text('review');
            $table->timestamps();
        });

        Schema::create('product_favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('eco_product_id')->constrained('eco_products')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('product_favorites');
        Schema::dropIfExists('product_reviews');
        Schema::dropIfExists('eco_orders');
        Schema::dropIfExists('eco_products');
    }
}

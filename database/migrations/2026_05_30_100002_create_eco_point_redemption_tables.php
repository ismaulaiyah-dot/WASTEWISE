<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEcoPointRedemptionTables extends Migration
{
    public function up()
    {
        Schema::create('rewards', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category'); // 'Voucher', 'Produk Eco', 'Benefit Digital'
            $table->integer('points_required');
            $table->string('image')->nullable();
            $table->text('description');
            $table->integer('stock')->default(100);
            $table->timestamps();
        });

        Schema::create('redemptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('reward_id')->constrained('rewards')->onDelete('cascade');
            $table->integer('points_spent');
            $table->string('status')->default('completed'); // 'pending', 'completed'
            $table->string('code')->unique();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('redemptions');
        Schema::dropIfExists('rewards');
    }
}

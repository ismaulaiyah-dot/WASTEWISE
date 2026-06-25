<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWasteExchangeTables extends Migration
{
    public function up()
    {
        Schema::create('waste_exchanges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('waste_category_id')->constrained('waste_categories')->onDelete('cascade');
            $table->decimal('weight', 8, 2); // in kg
            $table->string('photo')->nullable();
            $table->string('location');
            $table->string('condition'); // e.g. 'Kering', 'Bersih', 'Kotor'
            $table->string('status')->default('Available'); // 'Available', 'Requested', 'Negotiating', 'Approved', 'Completed'
            $table->timestamps();
        });

        Schema::create('partner_demands', function (Blueprint $table) {
            $table->id();
            $table->string('partner_name');
            $table->string('partner_type'); // 'UMKM', 'Bank Sampah', 'Industri'
            $table->foreignId('waste_category_id')->constrained('waste_categories')->onDelete('cascade');
            $table->decimal('required_weight', 8, 2);
            $table->string('location');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('partner_demands');
        Schema::dropIfExists('waste_exchanges');
    }
}

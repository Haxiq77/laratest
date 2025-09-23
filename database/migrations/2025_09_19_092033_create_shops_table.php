<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('shops', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type')->nullable();         // e.g. Food Court, Mall
            $table->decimal('distance', 6, 2)->nullable(); // km (e.g. 0.80)
            $table->string('image_path')->nullable();  // e.g. images/shops/shop1.jpg
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('shops');
    }
};
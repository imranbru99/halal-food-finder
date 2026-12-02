<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('halal_places', function (Blueprint $table) {
            $table->id();
            $table->string('place_name');
            $table->string('city_name');
            $table->string('certifier');
            $table->date('checked_on')->nullable();
            $table->boolean('current')->default(false);
            $table->string('cuisine');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('halal_places');
    }
};

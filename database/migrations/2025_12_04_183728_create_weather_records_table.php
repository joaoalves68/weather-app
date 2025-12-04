<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('weather_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('city_id')->constrained()->onDelete('cascade');
            $table->decimal('temperature', 5, 2);
            $table->decimal('feels_like', 5, 2);
            $table->decimal('temp_min', 5, 2);
            $table->decimal('temp_max', 5, 2);
            $table->integer('pressure');
            $table->integer('humidity');
            $table->string('weather_main');
            $table->string('weather_description');
            $table->string('weather_icon');
            $table->decimal('wind_speed', 5, 2);
            $table->integer('wind_deg');
            $table->integer('clouds');
            $table->timestamp('recorded_at');
            $table->timestamps();

            $table->unique(['city_id', 'recorded_at']);

            $table->index('recorded_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('weather_records');
    }
};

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
        Schema::create('services', function (Blueprint $table) {
            $table->id();

            $table->string('abreviatura', 50)->nullable();
            $table->string('nombre', 50)->nullable();
            $table->string('descripcion',50)->nullable();
            $table->integer('tiempo_estimado')->nullable();
            $table->string('tipos_id',50)->nullable();
            $table->integer('precio')->nullable();
            $table->integer('orden_visual')->nullable();
            $table->string('recomendaciones',50)->nullable();
            $table->boolean('requiere_cita')->default(false);
            $table->string('color_servicio', 50)->nullable();

             $table->unsignedBigInteger('status_id');
            $table->foreign('status_id')->references('id')->on('statuses')->onDelete('cascade');

            $table->unsignedBigInteger('business_id');
            $table->foreign('business_id')->references('id')->on('businesses')->onDelete('cascade'); 

            $table->unsignedBigInteger('category_id');
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};

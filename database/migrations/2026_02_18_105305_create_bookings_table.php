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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('fullname');
            $table->string('phone');
            $table->date('date');
            $table->time('heure_debut');
            $table->time('heure_fin');
            $table->string('parcours'); // 'journee' ou 'multi'
            $table->integer('adults')->default(1);
            $table->integer('nb_jours')->default(1);
            $table->decimal('total_price', 10, 2);
            $table->timestamps(); // created_at et updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};

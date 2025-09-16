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
        Schema::create('bookingsalle', function (Blueprint $table) {
            $table->id();
            $table->string('salle_id')->nullable();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('cni')->nullable();
            $table->string('Structure')->nullable();
            $table->string('date')->nullable();
            $table->string('periode')->nullable();
            $table->string('statut')->default('En attente');
            $table->string('Total')->nullable();
            $table->string('observation')->nullable();
            $table->string('date_paiement')->nullable();          
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookingsalle');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('table_id')
                ->constrained('tables')
                ->onDelete('cascade');

            // Optionnel : le client peut ne pas avoir de compte (réservation "anonyme")
            $table->foreignId('client_id')
                ->nullable()
                ->constrained('clients')
                ->onDelete('set null');

            // Renseignés si pas de compte client lié
            $table->string('nom_client')->nullable();
            $table->string('telephone_client')->nullable();

            $table->unsignedSmallInteger('nombre_personnes');
            $table->dateTime('date_debut');
            $table->dateTime('date_fin');

            $table->enum('statut', [
                'en_attente',
                'confirmee',
                'terminee',
                'annulee',
                'non_venue',
            ])->default('en_attente');

            $table->text('notes')->nullable();

            $table->timestamps();

            // Index pour les requêtes de disponibilité / planning (recherche de chevauchements)
            $table->index(['table_id', 'date_debut', 'date_fin']);
            $table->index('statut');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};

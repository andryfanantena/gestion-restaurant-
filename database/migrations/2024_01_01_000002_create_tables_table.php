<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table des tables physiques du restaurant (plan de salle).
     *
     * position_x / position_y : coordonnées en pourcentage (0.00 à 100.00)
     * utilisées pour le positionnement CSS (absolute / top / left) sur le plan de salle.
     */
    public function up(): void
    {
        Schema::create('tables', function (Blueprint $table) {
            $table->id();

            $table->foreignId('zone_id')
                ->constrained('zones')
                ->onDelete('cascade'); // si une zone est supprimée, ses tables le sont aussi

            $table->string('numero');
            $table->unsignedSmallInteger('capacite');

            $table->enum('forme', ['rond', 'carre', 'rectangle', 'ovale'])
                ->default('carre');

            // Coordonnées CSS en %, ex: 45.50 => left: 45.50%
            $table->decimal('position_x', 5, 2)->default(0);
            $table->decimal('position_y', 5, 2)->default(0);

            $table->enum('statut', [
                'libre',
                'reservee',
                'occupee',
                'a_nettoyer',
                'hors_service',
            ])->default('libre');

            $table->boolean('active')->default(true);

            $table->timestamps();

            // Un même numéro de table ne peut pas être dupliqué dans une même zone
            $table->unique(['zone_id', 'numero']);

            // Index utiles pour les filtres du plan de salle
            $table->index('statut');
            $table->index('capacite');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tables');
    }
};

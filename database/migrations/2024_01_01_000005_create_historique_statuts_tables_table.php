<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Journal d'audit des changements de statut d'une table.
     * Alimenté automatiquement via un Observer Eloquent (voir App\Observers\TableObserver).
     */
    public function up(): void
    {
        Schema::create('historique_statuts_tables', function (Blueprint $table) {
            $table->id();

            $table->foreignId('table_id')
                ->constrained('tables')
                ->onDelete('cascade');

            $table->string('ancien_statut')->nullable();
            $table->string('nouveau_statut');

            // Utilisateur (staff) à l'origine du changement. Nullable si changement automatique/système.
            $table->foreignId('modifie_par')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null');

            $table->dateTime('modifie_a');
            $table->text('raison')->nullable();

            // Pas de updated_at : c'est un log immuable, seul created_at a du sens.
            $table->timestamp('created_at')->nullable();

            $table->index(['table_id', 'modifie_a']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historique_statuts_tables');
    }
};

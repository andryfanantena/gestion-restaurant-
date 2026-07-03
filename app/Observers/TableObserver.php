<?php

namespace App\Observers;

use App\Models\HistoriqueStatutTable;
use App\Models\Table;
use Illuminate\Support\Facades\Auth;

/**
 * Observer responsable de la traçabilité du cycle de vie d'une table.
 *
 * À chaque update() d'une Table où le champ "statut" change, une ligne
 * est automatiquement insérée dans historique_statuts_tables, avec :
 * - l'ancien et le nouveau statut,
 * - l'utilisateur connecté à l'origine du changement (si authentifié),
 * - l'horodatage exact.
 *
 * Ceci centralise la logique d'audit : elle s'applique quelle que soit
 * la manière dont le statut est modifié (API, Admin, Job planifié, etc.)
 * tant que la mise à jour passe par Eloquent.
 */
class TableObserver
{
    public function updated(Table $table): void
    {
        if (! $table->wasChanged('statut')) {
            return;
        }

        $ancienStatut = $table->getOriginal('statut');
        $nouveauStatut = $table->statut;

        HistoriqueStatutTable::create([
            'table_id' => $table->id,
            'ancien_statut' => $ancienStatut instanceof \BackedEnum ? $ancienStatut->value : $ancienStatut,
            'nouveau_statut' => $nouveauStatut instanceof \BackedEnum ? $nouveauStatut->value : $nouveauStatut,
            'modifie_par' => Auth::id(),
            'modifie_a' => now(),
            'raison' => $table->raisonChangementStatut,
        ]);
    }

    /**
     * Trace également la création d'une table avec un statut initial différent de "libre",
     * utile par exemple si une table est créée directement "hors_service".
     */
    public function created(Table $table): void
    {
        HistoriqueStatutTable::create([
            'table_id' => $table->id,
            'ancien_statut' => null,
            'nouveau_statut' => $table->statut instanceof \BackedEnum ? $table->statut->value : $table->statut,
            'modifie_par' => Auth::id(),
            'modifie_a' => now(),
            'raison' => 'Création de la table',
        ]);
    }
}

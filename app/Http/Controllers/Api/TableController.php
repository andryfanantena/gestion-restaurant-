<?php

namespace App\Http\Controllers\Api;

use App\Enums\StatutTable;
use App\Http\Controllers\Controller;
use App\Http\Requests\FiltrerTablesRequest;
use App\Http\Requests\UpdateStatutTableRequest;
use App\Http\Resources\TableResource;
use App\Models\Table;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Contrôleur de l'API du Plan de Salle.
 *
 * Responsabilités :
 *  - GET  /api/tables        : liste des tables (filtrable par zone / capacité / statut)
 *                               avec leurs coordonnées X/Y pour le rendu CSS.
 *  - PATCH /api/tables/{id}/statut : transition de statut, avec écriture
 *                               automatique dans historique_statuts_tables.
 */
class TableController extends Controller
{
    /**
     * Liste des tables du plan de salle, filtrables par zone, capacité ou statut.
     *
     * Query params supportés :
     *  - zone_id          : ne renvoyer que les tables d'une zone donnée
     *  - capacite_min     : ne renvoyer que les tables pouvant accueillir au moins N personnes
     *  - statut           : filtrer par statut exact (libre, reservee, occupee, a_nettoyer, hors_service)
     *  - actives_seulement : (bool) n'inclure que les tables actives (par défaut: true)
     */
    public function index(FiltrerTablesRequest $request): AnonymousResourceCollection
    {
        $donnees = $request->validated();

        $query = Table::query()->with('zone');

        // Par défaut on n'affiche que les tables actives sur le plan de salle,
        // sauf si le client demande explicitement actives_seulement=false.
        if ($donnees['actives_seulement'] ?? true) {
            $query->actives();
        }

        if (! empty($donnees['zone_id'])) {
            $query->dansZone((int) $donnees['zone_id']);
        }

        if (! empty($donnees['capacite_min'])) {
            $query->capaciteMinimum((int) $donnees['capacite_min']);
        }

        if (! empty($donnees['statut'])) {
            $query->avecStatut(StatutTable::from($donnees['statut']));
        }

        // Tri stable : par zone puis par numéro, pratique pour un affichage de plan reproductible.
        $tables = $query->orderBy('zone_id')->orderBy('numero')->get();

        return TableResource::collection($tables);
    }

    /**
     * Affiche le détail d'une table (avec son historique récent de statuts).
     */
    public function show(Table $table): JsonResponse
    {
        $table->load(['zone', 'historiqueStatuts' => fn ($q) => $q->limit(20)]);

        return response()->json([
            'data' => new TableResource($table),
            'historique' => $table->historiqueStatuts->map(fn ($h) => [
                'ancien_statut' => $h->ancien_statut,
                'nouveau_statut' => $h->nouveau_statut,
                'modifie_par' => $h->modifie_par,
                'modifie_a' => $h->modifie_a?->toIso8601String(),
                'raison' => $h->raison,
            ]),
        ]);
    }

    /**
     * Met à jour le statut d'une table (changement d'état du cycle de vie).
     *
     * Le changement est automatiquement journalisé dans `historique_statuts_tables`
     * via App\Observers\TableObserver (déclenché par le evenement "updated" d'Eloquent).
     *
     * Les transitions incohérentes (ex: hors_service -> occupee) sont rejetées
     * via StatutTable::peutTransitionnerVers().
     */
    public function updateStatut(UpdateStatutTableRequest $request, Table $table): JsonResponse
    {
        $nouveauStatut = StatutTable::from($request->validated('statut'));
        $statutActuel = $table->statut;

        if ($statutActuel === $nouveauStatut) {
            return response()->json([
                'message' => 'La table est déjà dans ce statut.',
                'data' => new TableResource($table),
            ]);
        }

        if (! $statutActuel->peutTransitionnerVers($nouveauStatut)) {
            throw ValidationException::withMessages([
                'statut' => sprintf(
                    'Transition invalide : impossible de passer de "%s" à "%s".',
                    $statutActuel->label(),
                    $nouveauStatut->label(),
                ),
            ]);
        }

        DB::transaction(function () use ($table, $nouveauStatut, $request) {
            // Transporte la raison (non persistée sur le modèle) jusqu'à l'Observer.
            $table->raisonChangementStatut = $request->validated('raison');
            $table->statut = $nouveauStatut;
            $table->save(); // déclenche TableObserver::updated() -> log automatique
        });

        return response()->json([
            'message' => 'Statut mis à jour avec succès.',
            'data' => new TableResource($table->fresh('zone')),
        ]);
    }
}

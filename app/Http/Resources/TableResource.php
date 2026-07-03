<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Transforme une Table en JSON exploitable directement par le front-end
 * pour le positionnement CSS du plan de salle (left/top en %).
 */
class TableResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'numero' => $this->numero,
            'capacite' => $this->capacite,
            'forme' => $this->forme->value,
            'forme_label' => $this->forme->label(),

            // Coordonnées prêtes à l'emploi pour du CSS : style="left: {x}%; top: {y}%;"
            'position' => [
                'x' => (float) $this->position_x,
                'y' => (float) $this->position_y,
            ],

            'statut' => $this->statut->value,
            'statut_label' => $this->statut->label(),
            'statut_couleur' => $this->statut->couleur(),

            'active' => $this->active,

            'zone' => [
                'id' => $this->zone->id,
                'nom' => $this->zone->nom,
            ],

            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}

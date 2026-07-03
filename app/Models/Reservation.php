<?php

namespace App\Models;

use App\Enums\StatutReservation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'table_id',
        'client_id',
        'nom_client',
        'telephone_client',
        'nombre_personnes',
        'date_debut',
        'date_fin',
        'statut',
        'notes',
    ];

    protected $casts = [
        'date_debut' => 'datetime',
        'date_fin' => 'datetime',
        'statut' => StatutReservation::class,
        'nombre_personnes' => 'integer',
    ];

    /**
     * Une réservation concerne une table.
     */
    public function table(): BelongsTo
    {
        return $this->belongsTo(Table::class);
    }

    /**
     * Une réservation peut être liée à un client identifié (optionnel).
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Nom à afficher : celui du client lié si présent, sinon le nom saisi manuellement.
     */
    public function nomAffiche(): string
    {
        return $this->client?->nomComplet() ?? $this->nom_client ?? 'Client anonyme';
    }
}

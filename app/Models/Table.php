<?php

namespace App\Models;

use App\Enums\FormeTable;
use App\Enums\StatutTable;
use App\Observers\TableObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

/**
 * Modèle représentant une table physique du restaurant.
 *
 * #[ObservedBy] : syntaxe par attribut PHP introduite/étendue par Laravel,
 * équivalente à un enregistrement dans AppServiceProvider::boot()
 * via Table::observe(TableObserver::class).
 */
#[ObservedBy([TableObserver::class])]
class Table extends Model
{
    use HasFactory;

    /**
     * Nom de la table en base. Explicite ici car le nom "Table" du modèle
     * pourrait sembler ambigu — Laravel le déduirait correctement ("tables")
     * mais on le précise pour la clarté du code.
     */
    protected $table = 'tables';

    protected $fillable = [
        'zone_id',
        'numero',
        'capacite',
        'forme',
        'position_x',
        'position_y',
        'statut',
        'active',
    ];

    protected $casts = [
        'forme' => FormeTable::class,
        'statut' => StatutTable::class,
        'position_x' => 'decimal:2',
        'position_y' => 'decimal:2',
        'active' => 'boolean',
    ];

    /**
     * Propriété PHP "classique" (et non un attribut Eloquent) utilisée pour
     * transporter, le temps d'une requête, la raison d'un changement de
     * statut avant qu'elle soit consommée par TableObserver. Comme elle est
     * déclarée explicitement ici, elle n'est PAS persistée en base et ne
     * provoque donc pas d'erreur SQL "colonne inconnue".
     */
    public ?string $raisonChangementStatut = null;

    // ----------------------------------------------------------------
    // Relations
    // ----------------------------------------------------------------

    /**
     * Une table appartient à une zone.
     */
    public function zone(): BelongsTo
    {
        return $this->belongsTo(Zone::class);
    }

    /**
     * Une table peut avoir plusieurs réservations (passées, futures).
     */
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    /**
     * Historique complet des changements de statut de cette table.
     */
    public function historiqueStatuts(): HasMany
    {
        return $this->hasMany(HistoriqueStatutTable::class)->latest('modifie_a');
    }

    // ----------------------------------------------------------------
    // Scopes de requête (utilisés par TableController::index)
    // ----------------------------------------------------------------

    public function scopeActives(Builder $query): Builder
    {
        return $query->where('active', true);
    }

    public function scopeDansZone(Builder $query, int $zoneId): Builder
    {
        return $query->where('zone_id', $zoneId);
    }

    public function scopeCapaciteMinimum(Builder $query, int $capacite): Builder
    {
        return $query->where('capacite', '>=', $capacite);
    }

    public function scopeAvecStatut(Builder $query, StatutTable $statut): Builder
    {
        return $query->where('statut', $statut);
    }

    // ----------------------------------------------------------------
    // Helpers métier
    // ----------------------------------------------------------------

    /**
     * Vérifie si la table a une réservation confirmée chevauchant le créneau donné.
     */
    public function aUneReservationChevauchante(\DateTimeInterface $debut, \DateTimeInterface $fin): bool
    {
        return $this->reservations()
            ->whereIn('statut', ['en_attente', 'confirmee'])
            ->where('date_debut', '<', $fin)
            ->where('date_fin', '>', $debut)
            ->exists();
    }
}

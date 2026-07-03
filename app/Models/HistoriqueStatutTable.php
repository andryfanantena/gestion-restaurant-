<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistoriqueStatutTable extends Model
{
    protected $table = 'historique_statuts_tables';

    /**
     * Pas de colonne updated_at : log immuable.
     */
    public const UPDATED_AT = null;

    protected $fillable = [
        'table_id',
        'ancien_statut',
        'nouveau_statut',
        'modifie_par',
        'modifie_a',
        'raison',
    ];

    protected $casts = [
        'modifie_a' => 'datetime',
    ];

    public function table(): BelongsTo
    {
        return $this->belongsTo(Table::class);
    }

    /**
     * L'utilisateur (membre du staff) ayant effectué le changement.
     */
    public function modificateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'modifie_par');
    }
}

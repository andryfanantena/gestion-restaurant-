<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Zone extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'description',
    ];

    /**
     * Une zone possède plusieurs tables (plan de salle).
     */
    public function tables(): HasMany
    {
        return $this->hasMany(Table::class);
    }

    /**
     * Nombre total de places assises dans la zone (capacité cumulée).
     */
    public function capaciteTotale(): int
    {
        return $this->tables()->sum('capacite');
    }
}

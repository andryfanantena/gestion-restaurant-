<?php

namespace App\Enums;

/**
 * Cycle de vie d'une table dans le plan de salle.
 *
 * Implémente HasColor / HasLabel "maison" (méthodes simples) pour rester
 * indépendant de tout package tiers, tout en restant facilement
 * branchable sur Filament ou un front React/Vue si besoin.
 */
enum StatutTable: string
{
    case Libre = 'libre';
    case Reservee = 'reservee';
    case Occupee = 'occupee';
    case ANettoyer = 'a_nettoyer';
    case HorsService = 'hors_service';

    /**
     * Libellé humain (FR) pour affichage UI.
     */
    public function label(): string
    {
        return match ($this) {
            self::Libre => 'Libre',
            self::Reservee => 'Réservée',
            self::Occupee => 'Occupée',
            self::ANettoyer => 'À nettoyer',
            self::HorsService => 'Hors service',
        };
    }

    /**
     * Couleur indicative pour le plan de salle (utile pour le front-end).
     */
    public function couleur(): string
    {
        return match ($this) {
            self::Libre => '#22c55e',       // vert
            self::Reservee => '#eab308',    // jaune
            self::Occupee => '#ef4444',     // rouge
            self::ANettoyer => '#f97316',   // orange
            self::HorsService => '#6b7280', // gris
        };
    }

    /**
     * Transitions de statut autorisées depuis l'état courant.
     * Permet de centraliser les règles métier du cycle de vie
     * et d'éviter des transitions incohérentes (ex: hors_service -> occupee direct).
     *
     * @return array<StatutTable>
     */
    public function transitionsAutorisees(): array
    {
        return match ($this) {
            self::Libre => [self::Reservee, self::Occupee, self::HorsService],
            self::Reservee => [self::Occupee, self::Libre, self::HorsService],
            self::Occupee => [self::ANettoyer, self::HorsService],
            self::ANettoyer => [self::Libre, self::HorsService],
            self::HorsService => [self::Libre],
        };
    }

    public function peutTransitionnerVers(self $nouveauStatut): bool
    {
        return in_array($nouveauStatut, $this->transitionsAutorisees(), true);
    }
}

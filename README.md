# Plan de Salle — Backend Laravel 13

Backend pour la gestion du cycle de vie des tables d'un restaurant
(zones, tables, clients, réservations, historique d'audit).

> Vérifié compatible **Laravel 13** (sortie le 17 mars 2026, PHP 8.3 minimum,
> zéro breaking change depuis Laravel 12). Le code n'utilise que des API
> stables présentes depuis Laravel 11/12 (Enums natifs PHP en cast Eloquent,
> attribut `#[ObservedBy]`), donc 100% compatible Laravel 13 sans modification.

## 1. Installation

```bash
composer create-project laravel/laravel:^13.0 plan-de-salle
cd plan-de-salle
```

Copiez ensuite les dossiers `app/`, `database/migrations/` et `routes/api.php`
de cette livraison dans votre projet (en fusionnant avec l'arborescence existante).

### Activer routes/api.php (obligatoire en Laravel 11+/12/13)

Dans `bootstrap/app.php` :

```php
->withRouting(
    web: __DIR__.'/../routes/web.php',
    api: __DIR__.'/../routes/api.php',
    commands: __DIR__.'/../routes/console.php',
    health: '/up',
)
```

### Lancer les migrations

```bash
php artisan migrate
```

> La table `users` (référencée par `historique_statuts_tables.modifie_par`)
> est créée par la migration par défaut de Laravel — aucune action requise.

## 2. Arborescence livrée

```
app/
  Enums/
    StatutTable.php          # cycle de vie + règles de transition
    StatutReservation.php
    FormeTable.php
  Models/
    Zone.php                 # hasMany Table
    Table.php                # belongsTo Zone, hasMany Reservation/Historique
    Client.php                # hasMany Reservation
    Reservation.php           # belongsTo Table, belongsTo Client (nullable)
    HistoriqueStatutTable.php # log d'audit immuable
  Observers/
    TableObserver.php         # écrit automatiquement l'historique
  Http/
    Controllers/Api/TableController.php
    Requests/FiltrerTablesRequest.php
    Requests/UpdateStatutTableRequest.php
    Resources/TableResource.php
database/migrations/           # 5 migrations, dans l'ordre des FK
routes/api.php
```

## 3. Points clés de l'architecture

### Cycle de vie piloté par Enum + machine à états simple

`App\Enums\StatutTable` centralise non seulement les 5 statuts mais aussi
les **transitions autorisées** (`transitionsAutorisees()`), pour empêcher
par exemple de passer directement de `hors_service` à `occupee`. Le
contrôleur rejette toute transition invalide avec une `ValidationException`
(HTTP 422).

### Historique 100% automatique via Observer

`TableObserver::updated()` est déclenché par Eloquent à chaque `save()`
qui modifie réellement le champ `statut` (`wasChanged('statut')`). Cela
garantit que **toute** mise à jour de statut — qu'elle vienne de l'API,
d'un job planifié ou du panneau d'administration — est tracée, sans avoir
à dupliquer la logique de log dans chaque contrôleur.

L'attribut PHP `#[ObservedBy([TableObserver::class])]` sur le modèle
`Table` remplace l'enregistrement manuel dans `AppServiceProvider::boot()`.

### Coordonnées CSS prêtes à l'emploi

`TableResource` renvoie `position.x` / `position.y` en pourcentage
(`decimal:2`), directement utilisables côté front :

```css
.table { position: absolute; left: {{ x }}%; top: {{ y }}%; }
```

## 4. Endpoints exposés

| Méthode | URL                          | Description                                   |
|---------|-------------------------------|------------------------------------------------|
| GET     | `/api/tables`                 | Liste filtrable (`zone_id`, `capacite_min`, `statut`, `actives_seulement`) |
| GET     | `/api/tables/{table}`         | Détail d'une table + historique récent          |
| PATCH   | `/api/tables/{table}/statut`  | Changement de statut (`statut`, `raison` optionnelle) |

Exemple :

```bash
curl -X PATCH /api/tables/12/statut \
  -H "Content-Type: application/json" \
  -d '{"statut": "a_nettoyer", "raison": "Clients partis à 21h30"}'
```

## 5. Étapes suivantes suggérées (non incluses ici)

- `ReservationController` (CRUD + détection de chevauchements via
  `Table::aUneReservationChevauchante()`, déjà préparé sur le modèle).
- Policies (`TablePolicy`) pour remplacer le `authorize() => true` des
  Form Requests par de vraies règles de permissions staff/admin.
- Job planifié (`php artisan schedule`) qui repasse automatiquement une
  table de `a_nettoyer` à `libre` après X minutes, ou qui annule les
  réservations `en_attente` non confirmées à temps.
- Tests Pest/PHPUnit sur les transitions de statut et l'écriture de
  l'historique.

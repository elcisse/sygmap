# SYGMAP

Systeme de gestion de passation des marches publics, base sur Laravel 13, Livewire 4 et Spatie Permission.

## Objectif Du Document

Ce README sert de cadre d'equipe pour:

- l'architecture fonctionnelle et technique;
- les conventions de nommage;
- le workflow metier PRMP / Commission / DAF;
- les regles minimales de qualite avant merge.

## Stack Technique

- PHP 8.4+
- Laravel 13
- Livewire 4
- Spatie `spatie/laravel-permission`
- MySQL

## Architecture Projet

### Organisation Principale

- `app/Livewire`: composants par domaine metier.
- `resources/views/livewire`: vues associees, meme arborescence que `app/Livewire`.
- `routes/modules`: routes decoupees par module.
- `database/seeders`: seeders de roles/permissions et donnees initiales.
- `app/Services`: logique metier transversale (workflow, reporting, notifications).
- `app/Support/Enums`: etats et valeurs metier.
- `app/Support/DTO`: objets de transport de donnees.

### Domaines Metier Cibles

- `administration`
- `parametrage`
- `planification`
- `dao`
- `soumissions`
- `evaluations`
- `attributions`
- `contrats`
- `execution`
- `paiements`
- `litiges`
- `reporting`

## Conventions De Nommage

### Composants Livewire

- Namespace: `App\Livewire\<Domaine>\<SousDomaine>\<Action>`
- Classes: `PascalCase` (`Index`, `Create`, `Edit`, `Show`, `Form`, `Validate`)
- Exemple: `App\Livewire\Planification\PlansAnnuels\Index`

### Vues Blade Livewire

- Chemin: `resources/views/livewire/<domaine>/<sous-domaine>/<action>.blade.php`
- Format: `kebab-case`
- Exemple: `resources/views/livewire/planification/plans-annuels/index.blade.php`

### Routes

- 1 fichier par module sous `routes/modules`.
- Prefix et name alignes sur le module.
- Exemple dans `routes/modules/dao.php`:

```php
Route::middleware(['auth'])
    ->prefix('dao')
    ->name('dao.')
    ->group(function (): void {
        // ...
    });
```

### Permissions Spatie

- Format obligatoire: `module.action`
- Exemples: `dao.publish`, `soumissions.open`, `paiements.approve`
- Ne pas creer de permission hors nomenclature sans validation d'equipe.

### Roles

- Noms retenus:
- `Administrateur`
- `DAF`
- `PRMP`
- `Commission`
- `Contrôleur`
- `Fournisseur`

Le mapping est centralise dans `database/seeders/RolePermissionSeeder.php`.

## Workflow Metier Cible

Ce workflow est la base fonctionnelle actuelle. Les cas particuliers seront formalises ensuite (entente directe, recours, etc.).

### 1. Planification

- `PRMP` prepare et met a jour le plan.
- `DAF` controle et valide budgetairement.
- Sortie: besoins valides exploitables pour DAO.

Permissions cle:

- PRMP: `planification.view`, `planification.create`, `planification.edit`, `planification.validate`
- DAF: `planification.view`, `planification.validate`

### 2. Preparation Et Publication DAO

- `PRMP` cree, edite, publie les dossiers d'appel d'offres.
- `DAF` consulte pour coherence budgetaire.
- `Commission` consulte les elements pour la suite.

Permissions cle:

- PRMP: `dao.create`, `dao.edit`, `dao.publish`, `dao.validate`
- DAF: `dao.view`
- Commission: `dao.view`

### 3. Reception Et Ouverture Des Soumissions

- `Fournisseur` depose sa soumission.
- `PRMP` supervise la reception.
- `Commission` participe a l'ouverture.

Permissions cle:

- Fournisseur: `soumissions.register`, `soumissions.view`
- PRMP: `soumissions.view`, `soumissions.open`, `soumissions.validate`
- Commission: `soumissions.view`, `soumissions.open`

### 4. Evaluation Technique Et Financiere

- `Commission` attribue les notes et valide l'evaluation.
- `PRMP` suit et consolide.
- `DAF` consulte pour impact budgetaire.

Permissions cle:

- Commission: `evaluations.view`, `evaluations.score`, `evaluations.validate`
- PRMP: `evaluations.view`
- DAF: `evaluations.view`

### 5. Attribution

- `Commission` propose l'attribution.
- `PRMP` formalise la proposition/notification.
- `DAF` valide selon regles internes.
- `Contrôleur` effectue un controle de conformite.

Permissions cle:

- Commission: `attributions.view`, `attributions.propose`
- PRMP: `attributions.view`, `attributions.propose`, `attributions.validate`, `attributions.notify`
- DAF: `attributions.view`, `attributions.validate`
- Contrôleur: `attributions.view`, `attributions.validate`

### 6. Contractualisation

- `PRMP` prepare et signe.
- `DAF` valide en amont si necessaire.
- `Contrôleur` controle conformite.
- `Fournisseur` consulte l'etat.

Permissions cle:

- PRMP: `contrats.create`, `contrats.edit`, `contrats.sign`, `contrats.view`
- DAF: `contrats.view`, `contrats.validate`
- Contrôleur: `contrats.view`, `contrats.validate`
- Fournisseur: `contrats.view`

### 7. Execution Et Paiement

- `PRMP` suit l'execution.
- `DAF` approuve/valide les paiements.
- `Contrôleur` valide la conformite des paiements.

Permissions cle:

- PRMP: `execution.view`, `paiements.view`
- DAF: `paiements.view`, `paiements.approve`, `paiements.validate`
- Contrôleur: `execution.view`, `paiements.view`, `paiements.validate`

## Gouvernance De Developpement

### Regles De Base

- Pas de logique metier complexe dans les vues Blade.
- Centraliser les transitions d'etat dans `app/Services/Workflow`.
- Toute nouvelle permission doit etre ajoutee au seeder et documentee.
- Eviter les noms ambigus (`Gestion`, `Data`, `Helper`) sans contexte metier.

### Definition Of Done (DoD)

Une tache est consideree terminee si:

- le composant Livewire existe avec sa vue;
- la route est declaree dans le module adequat;
- les permissions sont definies et reliees aux roles;
- la validation metier minimale est presente;
- un test minimal est ajoute si la regle metier est critique.

## Demarrage Projet

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve
```

## Seeders De Reference

- `RolePermissionSeeder`: cree permissions + matrice roles.
- `ParametrageSeeder`: point d'entree des donnees de base metier.
- `AdminUserSeeder`: cree un administrateur initial.

## Evolution Du Cadre

Ce document est vivant. Toute decision d'architecture ou de workflow doit:

- etre discutee en equipe;
- etre appliquee dans le code;
- etre refleree dans ce README.

# Stratégie de tests

## Objectifs

Garantir que les flux critiques fonctionnent avant la livraison.

## Niveaux de tests

- tests unitaires pour les services et règles métier ;
- tests d'intégration pour les workflows ;
- tests API pour les endpoints versionnés ;
- tests de permissions et d'isolation par établissement ;
- tests d'interface pour les écrans Inertia ;
- tests de non-régression sur les parcours critiques.

## Priorités de couverture

1. Authentification et permissions.
2. Création et mise à jour patient.
3. Rendez-vous.
4. Admission et ticketing.
5. Consultation.
6. Prescription.
7. Facturation.
8. Notifications.

## Vérifications techniques

- `php artisan test` sur les suites ciblées ;
- `php artisan route:list` après modification de routes ;
- `npm run types:check` pour TypeScript ;
- `npm run check` pour les contrôles frontend ;
- vérification navigateur sur les nouvelles pages.

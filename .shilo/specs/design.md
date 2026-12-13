# Design

## Stack confirmée
- Backend : Laravel 13 (`laravel/framework` ^13.17), PHP ^8.3.
- Auth : Fortify.
- Frontend : React 19.2, Inertia 3, TypeScript 5.7, Vite Plus.
- Outils : Wayfinder, Pest, Pint, Larastan, Laravel Boost.

## État réel du starter
Les points d’entrée déjà présents sont `routes/web.php`, `routes/settings.php`, `resources/js/pages/welcome.tsx`, `resources/js/pages/dashboard.tsx`, `resources/js/pages/auth/login.tsx`, `resources/js/pages/settings/profile.tsx`, `resources/js/pages/settings/security.tsx` et `resources/js/pages/settings/appearance.tsx`.

## Structure cible
- Conserver les namespaces existants et les étendre par domaine : `app/Http/Controllers/{Domain}`, `app/Http/Requests/{Domain}`, `app/Actions/{Domain}`, `resources/js/pages/{domain}`.
- Réutiliser les layouts et composants existants avant d’en créer de nouveaux.
- Éviter de créer un second socle d’application ou un découpage parallèle.

## Organisation métier
Les domaines cibles sont :
1. Administration.
2. Patients.
3. Appointments.
4. Admissions / QueueManagement.
5. Consultations.
6. Laboratory / Imaging.
7. Prescriptions.
8. Billing.
9. Notifications.
10. Reporting.

Chaque domaine doit regrouper ses contrôleurs, requêtes, actions, politiques, événements et pages Inertia associées.

## Principes d’implémentation
- Les écritures sensibles doivent passer par validation explicite et, quand nécessaire, par transaction.
- Les accès doivent être filtrés par rôle, permission et périmètre métier.
- Les données médicales doivent rester privées par défaut.
- Les actions frontend doivent passer par les routes nommées ou Wayfinder, pas par des chaînes en dur.

## Stratégie de livraison
1. Stabiliser le socle auth / settings / dashboard.
2. Ajouter les fondations Administration et Patients.
3. Ajouter Rendez-vous puis Admission / File.
4. Ajouter Consultations.
5. Étendre vers Examens, Ordonnances, Facturation, Notifications et Reporting.

## Vérification
- Tests Pest ciblés sur chaque comportement ajouté.
- Vérification des routes après tout changement de routing.
- `npm run check`, `npm run types:check` et `npm run build` dès qu’une page React change.
- `vendor/bin/pint --dirty --format agent` dès qu’un fichier PHP change.
- Dans ce runtime, `php artisan route:list` reste à relancer après passage sur un PHP compatible avec le projet.

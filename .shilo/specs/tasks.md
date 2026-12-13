# Tasks

> Coche chaque tâche uniquement après vérification réelle.

## Phase 0 — cadrage et preuve du starter
- [x] Relever le stack réel et les versions depuis les manifests (`composer.json:11-31`, `package.json:5-53`).
- [x] Relever les routes de base déjà présentes (`routes/web.php:5-11`, `routes/settings.php:8-27`).
- [x] Relever les écrans Inertia déjà livrés (`resources/js/pages/auth/login.tsx:1-117`, `resources/js/pages/dashboard.tsx:1-20`).
- [ ] Rejouer `php artisan route:list` quand le runtime PHP sera compatible avec le projet.

## Phase 1 — squelette métier
- [ ] Créer l’ossature des domaines Administration, Patients, Appointments, Admissions, Consultations, Billing, Notifications et Reporting dans les namespaces existants.
- [ ] Ajouter les points d’entrée Inertia initiaux pour les premiers modules P0.
- [ ] Ajouter les contrôleurs, requêtes et actions Wayfinder nécessaires au premier flux métier.

## Phase 2 — MVP P0
- [ ] Authentification et autorisation.
- [ ] Isolation des données par établissement.
- [ ] Gestion des patients et du dossier patient.
- [ ] Rendez-vous de base.
- [ ] Admission et ticket d’attente.
- [ ] Consultation simple.
- [ ] Journal d’activité sur les actions sensibles.

## Phase 3 — extensions
- [ ] Carte patient et QR code sécurisé.
- [ ] Examens.
- [ ] Ordonnances PDF.
- [ ] Facturation simple.
- [ ] Notifications.
- [ ] Tableaux de bord et reporting.

## Phase 4 — qualité
- [ ] Ajouter les tests Pest nécessaires au périmètre modifié.
- [ ] Vérifier TypeScript sur les pages modifiées.
- [ ] Vérifier le build frontend sur les pages modifiées.
- [ ] Vérifier le formatage PHP sur les fichiers modifiés.
- [ ] Rejouer les vérifications de routing après toute modification de routes.

## Phase 5 — clôture
- [ ] Reporter les preuves de validation réelles.
- [ ] Ne cocher une tâche que si la vérification correspondante a réellement été exécutée.

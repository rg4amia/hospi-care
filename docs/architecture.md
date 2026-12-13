# Architecture technique cible

## Backend

- Laravel 13 / PHP 8.3.
- Architecture modulaire par domaines métier.
- API REST versionnée sous `/api/v1`.
- Authentification avec Sanctum.
- Autorisations avec Policies, Gates et Spatie Permission.
- Journal d'activité avec Spatie Activitylog.
- Events, Listeners, Jobs et Notifications pour les workflows.

## Frontend

- React 19.
- Inertia.js.
- TypeScript strict.
- Tailwind CSS.
- Composants UI réutilisables.
- Graphiques et tableaux pour les statistiques.

## Données

- PostgreSQL comme base principale.
- Migrations Laravel.
- Contraintes d'intégrité et clés étrangères.
- Soft deletes quand le besoin métier le justifie.
- Index sur les colonnes de recherche et de liaison.

## Temps réel et performance

- Redis pour cache, sessions, queues et verrous distribués.
- Reverb ou WebSockets pour les files d'attente et notifications live.
- Files de traitement pour les tâches asynchrones.

## Sécurité

- HTTPS obligatoire.
- Contrôle d'accès par établissement.
- Journalisation des consultations et des écritures sensibles.
- Limitation de débit sur les routes critiques.
- Stockage privé des documents.

## Organisation logique des modules

- Administration
- Patients
- Admissions
- Appointments
- QueueManagement
- MedicalRecords
- Consultations
- Laboratory
- Imaging
- Prescriptions
- Pharmacy
- Hospitalization
- Nursing
- Telemedicine
- HomeVisits
- Billing
- Insurance
- Notifications
- Reporting

## Choix d'implémentation

Les règles métiers critiques doivent être portées par des services applicatifs et protégées par des transactions PostgreSQL.

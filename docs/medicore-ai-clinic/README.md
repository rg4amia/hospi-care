# MediCore AI — Frontend clinique React + Inertia

Prototype UI fonctionnel de gestion clinique, conçu pour être intégré à un backend Laravel.

## Inclus
- Dashboard direction avec indicateurs, rendez-vous et file d'attente.
- 21 écrans métier : patients, carte QR, admissions, rendez-vous, ticketing, médecins, consultations, dossiers médicaux, laboratoire, ordonnances, pharmacie, hospitalisation, soins infirmiers, téléconsultation, visites à domicile, portail patient, facturation, assurances, statistiques, administration et notifications.
- Navigation latérale responsive.
- Recherche, filtres, formulaires de création/modification, suppression de démonstration et messages d'action.
- Aperçus spécifiques pour la carte QR et les tickets.
- Styles Tailwind et composants React réutilisables.

## Installation dans un projet Laravel existant

1. Copier `resources/js`, `resources/css`, `routes/web.php`, `vite.config.ts`, `tailwind.config.js`, `postcss.config.js`, `tsconfig.json` et les dépendances du `package.json` dans le projet Laravel.
2. Vérifier que Laravel Inertia React est installé et que le middleware Inertia est configuré.
3. Installer les dépendances :

```bash
npm install
```

4. Ajouter les routes de `routes/web.php` au fichier de routes du projet (ou remplacer ce fichier si le projet est neuf et adapté).
5. Vérifier que `resources/views/app.blade.php` contient `@viteReactRefresh`, `@vite(...)` et `@inertia`.
6. Lancer :

```bash
npm run dev
```

Puis ouvrir `/clinic/dashboard`.

## Important — état du prototype

Les écrans et interactions de démonstration sont implémentés côté frontend. Les données affichées sont fictives et les ajouts/modifications sont conservés dans l'état React local uniquement. Ce livrable ne constitue pas encore un système médical de production.

À connecter côté Laravel :
- Modèles, migrations, contrôleurs, Form Requests, Resources et Policies.
- Authentification, rôles et permissions.
- API métier et persistance PostgreSQL.
- Redis pour cache, files de jobs, verrous et traitements asynchrones.
- Laravel Reverb pour les files d'attente et notifications temps réel.
- Stockage privé, audit médical et génération PDF.
- Fournisseurs SMS, email, paiement et vidéo.
- QR Codes sécurisés avec jetons opaques révocables.

## Sécurité et conformité

Ne jamais utiliser de données de santé réelles dans cette démonstration. Le QR Code ne doit contenir aucune donnée médicale. Avant mise en production, faire valider les workflows, les droits d'accès, la sécurité, les exigences réglementaires ivoiriennes et les procédures médicales par les responsables compétents.

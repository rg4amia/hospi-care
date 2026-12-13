# Requirements

## Contexte
- `docs/README.md` décrit une plateforme clinique modulaire couvrant tout le parcours patient.
- Le starter réel est déjà en place avec Laravel 13, Inertia React, TypeScript, une page d’accueil, un dashboard et les écrans settings/auth.

## Objectif produit
Construire une plateforme de gestion clinique capable de couvrir, par domaines métier, l’administration, les patients, la carte patient, les rendez-vous, l’admission, la file d’attente, les consultations, les examens, les ordonnances, la facturation, les notifications et le reporting.

## MVP prioritaire
1. Authentification et autorisation.
2. Isolation des données par établissement.
3. Gestion des patients et dossier patient.
4. Rendez-vous de base.
5. Admission et ticket d’attente.
6. Consultation simple.
7. Journal d’activité sur les actions sensibles.

## Contraintes techniques
- Backend Laravel 13 / PHP 8.3.
- Frontend React 19 / Inertia / TypeScript.
- Reprendre l’architecture existante plutôt que créer un second socle parallèle.
- Utiliser les routes nommées et Wayfinder côté frontend quand un appel typé est pertinent.
- Garder les modules séparés par domaine métier.

## Exigences fonctionnelles
### Socle technique
- Authentifier les utilisateurs.
- Protéger les écrans et les écritures sensibles par policies, gates et validation.
- Tracer les opérations à risque.
- Protéger les documents et les données sensibles.

### Administration
- Gérer les établissements, sites, services, spécialités, salles, horaires et équipements.
- Gérer les utilisateurs, rôles et permissions.
- Isoler les données par établissement.

### Patients
- Créer un dossier patient unique.
- Rechercher rapidement un patient.
- Détecter et traiter les doublons.
- Conserver l’historique administratif et médical.

### Rendez-vous
- Consulter les disponibilités.
- Réserver, confirmer, annuler et reprogrammer.
- Gérer les rendez-vous physiques et à distance.
- Empêcher les doubles réservations.

### Admission et file d’attente
- Créer des tickets d’arrivée et de rendez-vous.
- Orienter le patient vers le bon service.
- Gérer les statuts de file et l’urgence.

### Consultations
- Afficher le dossier patient pendant la consultation.
- Saisir l’anamnèse, les signes cliniques, le diagnostic et le traitement.
- Protéger les notes médicales.

### Examens, ordonnances, facturation, notifications, reporting
- Préparer les modules d’extension sans les coupler au socle.
- Garder les écrans et workflows indépendants par domaine.

## Exigences non fonctionnelles
- Sécurité renforcée et validation stricte côté serveur.
- UI rapide, lisible et adaptée aux rôles métiers.
- Tests ciblés sur les comportements critiques.
- Build frontend et vérifications TypeScript avant clôture.

## Hors périmètre immédiat
- Dispositifs biomédicaux propriétaires.
- IA autonome de diagnostic.
- Paiement électronique local avant validation de la passerelle.
- Interopérabilité externe avancée sans cahier d’intégration dédié.

## Critères de succès
- Le socle existant reste fonctionnel.
- Les modules P0 sont clairement cadrés.
- Les routes, tests et build frontend sont traçables.
- `tasks.md` reflète ce qui a réellement été vérifié.

# Cahier des charges fonctionnel

## 1. Besoin métier

Le système doit centraliser l'ensemble du parcours patient, de la première prise de contact jusqu'au suivi et à l'archivage.

## 2. Exigences fonctionnelles par module

### Administration générale

- gérer établissements, sites, services, spécialités et salles ;
- gérer horaires, jours fériés, bureaux et équipements ;
- gérer utilisateurs, rôles et permissions ;
- isoler strictement les données par établissement.

### Patients

- créer un dossier patient unique ;
- rechercher rapidement un patient ;
- détecter les doublons ;
- fusionner les dossiers avec validation ;
- conserver l'historique médical et administratif.

### Carte patient QR

- générer une carte numérique et imprimable ;
- stocker un jeton sécurisé dans le QR code ;
- permettre la révocation et le renouvellement ;
- afficher uniquement les données autorisées au scan.

### Rendez-vous

- consulter spécialités et médecins ;
- réserver, confirmer, annuler et reprogrammer ;
- gérer rendez-vous physique et à distance ;
- éviter les doubles réservations par contraintes transactionnelles.

### Admission et ticketing

- créer un ticket de rendez-vous ;
- créer un ticket d'attente à l'arrivée ;
- orienter le patient vers le bon service ;
- gérer l'urgence avec priorité immédiate.

### Consultations

- afficher le dossier patient ;
- saisir anamnèse, signes cliniques, diagnostic et traitement ;
- consulter l'historique complet ;
- protéger les notes médicales contre les modifications non autorisées.

### Laboratoire et imagerie

- créer des demandes d'examen ;
- suivre la réalisation et la validation ;
- transmettre les résultats au médecin ;
- historiser les valeurs de référence.

### Ordonnances et pharmacie

- créer des prescriptions numériques ;
- générer un PDF ;
- vérifier allergies et interactions ;
- suivre la délivrance en pharmacie.

### Facturation

- gérer devis, factures, paiements, remboursements et impayés ;
- produire reçus et journaux de caisse ;
- préparer l'intégration de moyens de paiement locaux.

### Notifications

- envoyer SMS, email, notifications internes et WhatsApp via API officielle ;
- notifier les rendez-vous, résultats, rappels et paiements.

### Statistiques

- fournir des tableaux de bord par profil ;
- filtrer par période et établissement ;
- afficher des indicateurs fiables et actualisés.

## 3. Exigences non fonctionnelles

- sécurité renforcée ;
- journalisation des accès ;
- chiffrement des communications ;
- respect des rôles et du périmètre d'accès ;
- performance avec cache et files de traitement ;
- code testable et documenté ;
- UI responsive et professionnelle.

## 4. Contraintes techniques

- backend Laravel 13 / PHP 8.3 ;
- API versionnée `/api/v1` ;
- frontend React 19 + Inertia + TypeScript ;
- PostgreSQL ;
- Redis ;
- Docker pour le développement.

## 5. Règles métier majeures

- aucune donnée médicale sensible ne doit être exposée sans autorisation ;
- aucun flux IA ne doit poser un diagnostic autonome ;
- tout changement de statut doit être traçable ;
- les doublons patients doivent être gérés avec prudence et audit.

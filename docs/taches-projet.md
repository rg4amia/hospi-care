# Tâches du projet

Ce document centralise les tâches connues du projet à partir de la documentation existante. Il s'agit d'un inventaire de travail, distinct du backlog MVP priorisé.

## 1. Socle technique et sécurité

### Objectif
Mettre en place une base technique stable, sécurisée et compatible avec les contraintes du produit.

### Tâches détaillées
- [ ] Définir l'architecture Laravel 13 / PHP 8.3 / React 19 / Inertia / TypeScript.
- [ ] Organiser le backend par domaines métiers pour éviter un code monolithique.
- [ ] Configurer l'API versionnée sous `/api/v1`.
- [ ] Mettre en place Sanctum pour l'authentification des utilisateurs.
- [ ] Définir les rôles, permissions et politiques d'accès avec Policies, Gates et Spatie Permission.
- [ ] Activer la journalisation des actions sensibles avec Activitylog ou un mécanisme équivalent.
- [ ] Configurer Redis pour le cache, les sessions, les queues et les verrous distribués.
- [ ] Encadrer les écritures sensibles avec des transactions PostgreSQL.
- [ ] Imposer HTTPS pour les accès applicatifs.
- [ ] Protéger les documents privés, les dossiers patients et les informations sensibles par contrôle d'accès.

### Livrables attendus
- architecture technique validée ;
- socle d'authentification opérationnel ;
- règles d'autorisation testées ;
- journal d'activité disponible ;
- environnement prêt pour les flux critiques.

## 2. Administration générale

### Objectif
Permettre la configuration des structures, des équipes et des paramètres de fonctionnement.

### Tâches détaillées
- [ ] Gérer les établissements, sites, services, spécialités et salles.
- [ ] Gérer les horaires d'ouverture, jours fériés, bureaux et équipements.
- [ ] Gérer les utilisateurs, rôles et permissions.
- [ ] Isoler strictement les données par établissement.
- [ ] Prévoir les écrans d'administration nécessaires à la maintenance des référentiels.

### Livrables attendus
- référentiels administratifs maintenables ;
- séparation des données par établissement ;
- écrans de configuration pour les profils autorisés.

## 3. Patients et dossier médical

### Objectif
Créer et maintenir un dossier patient fiable, unique et exploitable tout au long du parcours de soin.

### Tâches détaillées
- [ ] Créer un dossier patient unique à la première prise en charge.
- [ ] Rechercher rapidement un patient par identité ou identifiants métier.
- [ ] Détecter les doublons avant la création ou la mise à jour.
- [ ] Fusionner les dossiers avec validation et traçabilité.
- [ ] Conserver l'historique médical et administratif.
- [ ] Afficher l'identité, les contacts, les antécédents, les allergies, les rendez-vous, les consultations et les documents.
- [ ] Prévoir une vue dossier patient consolidée pour les métiers autorisés.

### Livrables attendus
- dossier patient unifié ;
- recherche rapide ;
- gestion des doublons ;
- historique consultable ;
- fiche patient complète.

## 4. Carte patient et QR code

### Objectif
Permettre une identification rapide et sécurisée du patient.

### Tâches détaillées
- [ ] Générer une carte numérique et imprimable.
- [ ] Stocker un jeton sécurisé dans le QR code.
- [ ] Permettre la révocation et le renouvellement du jeton.
- [ ] Limiter les données visibles au scan aux informations autorisées.
- [ ] Prévoir le contrôle d'accès spécifique au scan de carte.

### Livrables attendus
- carte patient générable ;
- QR code sécurisé ;
- mécanisme de révocation ;
- affichage des données limité.

## 5. Rendez-vous

### Objectif
Gérer le cycle de vie des rendez-vous et la consultation de l'agenda.

### Tâches détaillées
- [ ] Consulter les spécialités et les médecins disponibles.
- [ ] Réserver un rendez-vous.
- [ ] Confirmer un rendez-vous.
- [ ] Annuler un rendez-vous.
- [ ] Reprogrammer un rendez-vous.
- [ ] Gérer les rendez-vous physiques et à distance.
- [ ] Empêcher les doubles réservations par contrainte métier.
- [ ] Proposer un agenda avec filtres par médecin, spécialité et service.
- [ ] Prévoir les statuts de rendez-vous nécessaires au suivi opérationnel.

### Livrables attendus
- agenda fonctionnel ;
- réservation et modification de rendez-vous ;
- contrôle des conflits de planning ;
- parcours patient et praticien cohérents.

## 6. Admission et file d'attente

### Objectif
Gérer l'accueil du patient, son orientation et son passage dans la file.

### Tâches détaillées
- [ ] Créer un ticket de rendez-vous.
- [ ] Créer un ticket d'attente à l'arrivée.
- [ ] Orienter le patient vers le bon service.
- [ ] Gérer l'urgence avec priorité immédiate.
- [ ] Afficher les tickets en attente, appelés et en consultation.
- [ ] Permettre le transfert de service.
- [ ] Prévoir un affichage temps réel pour le suivi des files.
- [ ] Définir le comportement des statuts de tickets et des appels.

### Livrables attendus
- écran d'admission ;
- ticketing d'accueil ;
- file d'attente visible ;
- transmission des patients entre services.

## 7. Consultations

### Objectif
Permettre la saisie clinique et la conservation du contenu médical d'une consultation.

### Tâches détaillées
- [ ] Afficher le dossier patient pendant la consultation.
- [ ] Saisir l'anamnèse, les signes cliniques, le diagnostic et le traitement.
- [ ] Consulter l'historique complet du patient.
- [ ] Protéger les notes médicales contre les modifications non autorisées.
- [ ] Prévoir l'écran de consultation médecin avec résumé, motif, signes cliniques, diagnostic, prescription et examens demandés.
- [ ] Définir les droits d'accès aux notes médicales et aux consultations passées.

### Livrables attendus
- formulaire de consultation ;
- historique médical consultable ;
- notes médicales protégées ;
- parcours médecin complet.

## 8. Examens, laboratoire et imagerie

### Objectif
Suivre les demandes d'examen jusqu'au retour des résultats.

### Tâches détaillées
- [ ] Créer des demandes d'examen.
- [ ] Suivre la réalisation et la validation des examens.
- [ ] Transmettre les résultats au médecin.
- [ ] Historiser les valeurs de référence.
- [ ] Prévoir la consultation des résultats par les métiers autorisés.

### Livrables attendus
- demande d'examen structurée ;
- suivi de statut ;
- résultats rattachés au dossier patient ;
- historique des valeurs de référence.

## 9. Ordonnances et pharmacie

### Objectif
Produire et suivre les prescriptions et leur délivrance.

### Tâches détaillées
- [ ] Créer des prescriptions numériques.
- [ ] Générer un PDF d'ordonnance.
- [ ] Vérifier les allergies et interactions.
- [ ] Suivre la délivrance en pharmacie.
- [ ] Prévoir l'espace pharmacie et stock.
- [ ] Prévoir l'accès aux prescriptions antérieures.

### Livrables attendus
- ordonnance numérique ;
- PDF imprimable ;
- contrôle allergies / interactions ;
- liaison prescription-pharmacie.

## 10. Facturation et caisse

### Objectif
Gérer les opérations financières liées aux soins et aux encaissements.

### Tâches détaillées
- [ ] Gérer les devis, factures, paiements, remboursements et impayés.
- [ ] Produire les reçus et journaux de caisse.
- [ ] Préparer l'intégration des moyens de paiement locaux.
- [ ] Prévoir le panier de facturation et l'état des paiements.
- [ ] Définir les états de facturation et de règlement.

### Livrables attendus
- cycle de facturation complet ;
- reçus et journal de caisse ;
- suivi des paiements ;
- base prête pour les intégrations de paiement.

## 11. Notifications

### Objectif
Informer les utilisateurs et les patients des événements importants.

### Tâches détaillées
- [ ] Envoyer des SMS.
- [ ] Envoyer des emails.
- [ ] Envoyer des notifications internes.
- [ ] Prévoir WhatsApp via API officielle.
- [ ] Notifier les rendez-vous, résultats, rappels et paiements.
- [ ] Définir les templates et les règles d'envoi par événement.

### Livrables attendus
- canaux de notification disponibles ;
- modèles de messages ;
- événements notifiés automatiquement.

## 12. Tableaux de bord et reporting

### Objectif
Offrir une visibilité de pilotage fiable selon le rôle et le périmètre.

### Tâches détaillées
- [ ] Fournir des tableaux de bord par profil.
- [ ] Filtrer les indicateurs par période et établissement.
- [ ] Afficher des indicateurs fiables et actualisés.
- [ ] Prévoir les cartes KPI, les graphiques d'activité et les alertes récapitulatives.
- [ ] Définir les indicateurs clés à exposer aux différents métiers.

### Livrables attendus
- tableaux de bord par profil ;
- filtres période / établissement ;
- KPIs et graphiques ;
- alertes de synthèse.

## 13. Qualité, tests et déploiement

### Objectif
Sécuriser la livraison et l'évolution du produit.

### Tâches détaillées
- [ ] Écrire des tests unitaires pour les services et règles métier.
- [ ] Écrire des tests d'intégration pour les workflows.
- [ ] Écrire des tests API pour les endpoints versionnés.
- [ ] Couvrir les permissions et l'isolation par établissement.
- [ ] Couvrir les écrans Inertia par des tests d'interface.
- [ ] Vérifier les parcours critiques en non-régression.
- [ ] Lancer les vérifications TypeScript et frontend.
- [ ] Vérifier les routes après toute modification de routing.
- [ ] Préparer les environnements développement, recette et production.
- [ ] Exécuter les migrations avant déploiement.
- [ ] Compiler le frontend.
- [ ] Surveiller les queues, le scheduler et les journaux.
- [ ] Définir les contrôles de mise en production.

### Livrables attendus
- suite de tests ciblée ;
- contrôles frontend et routing ;
- procédure de déploiement ;
- suivi d'exploitation.

## 14. Hors périmètre immédiat

### Éléments exclus à ce stade
- [ ] Intégrer des dispositifs biomédicaux propriétaires.
- [ ] Ajouter une IA autonome de diagnostic.
- [ ] Activer un paiement électronique local avant validation des passerelles.
- [ ] Développer une interopérabilité externe avancée sans cahier d'intégration dédié.

## Sources

- `docs/presentation-generale.md`
- `docs/cahier-des-charges-fonctionnel.md`
- `docs/architecture.md`
- `docs/maquettes.md`
- `docs/strategie-tests.md`
- `docs/plan-deploiement.md`

# Tâches du projet

Ce document centralise les tâches connues du projet à partir de la documentation existante et de l’état réel du code.

## Légende
- [x] livré
- [~] partiellement livré
- [ ] à faire

## 1. Socle technique et sécurité

### Objectif
Mettre en place une base technique stable, sécurisée et compatible avec les contraintes du produit.

### État d’avancement
- [~] Définir l'architecture Laravel / React / Inertia / TypeScript.
- [~] Organiser le backend par domaines métiers pour éviter un code monolithique.
- [x] Configurer l'API versionnée sous `/api/v1`.
- [x] Mettre en place Sanctum pour l'authentification des utilisateurs.
- [x] Définir les rôles, permissions et politiques d'accès avec Policies et Spatie Permission.
- [x] Activer la journalisation des actions sensibles avec Activitylog ou un mécanisme équivalent.
- [ ] Configurer Redis pour le cache, les sessions, les queues et les verrous distribués.
- [ ] Encadrer les écritures sensibles avec des transactions PostgreSQL.
- [ ] Imposer HTTPS pour les accès applicatifs.
- [x] Protéger les documents privés, les dossiers patients et les informations sensibles par contrôle d'accès.

### Livrables attendus
- architecture technique validée ;
- socle d'authentification opérationnel ;
- règles d'autorisation testées ;
- journal d'activité disponible ;
- environnement prêt pour les flux critiques.

## 2. Administration générale

### Objectif
Permettre la configuration des structures, des équipes et des paramètres de fonctionnement.

### État d’avancement
- [x] Gérer les établissements, sites, services, spécialités et salles.
- [ ] Gérer les horaires d'ouverture, jours fériés, bureaux et équipements.
- [x] Gérer les utilisateurs, rôles et permissions.
- [x] Isoler strictement les données par établissement.
- [~] Prévoir les écrans d'administration nécessaires à la maintenance des référentiels.

### Livrables attendus
- référentiels administratifs maintenables ;
- séparation des données par établissement ;
- écrans de configuration pour les profils autorisés.

## 3. Patients et dossier médical

### Objectif
Créer et maintenir un dossier patient fiable, unique et exploitable tout au long du parcours de soin.

### État d’avancement
- [x] Créer un dossier patient unique à la première prise en charge.
- [x] Rechercher rapidement un patient par identité ou identifiants métier.
- [ ] Détecter les doublons avant la création ou la mise à jour.
- [ ] Fusionner les dossiers avec validation et traçabilité.
- [x] Conserver l'historique médical et administratif.
- [x] Afficher l'identité, les contacts, les rendez-vous, les consultations et les documents.
- [~] Prévoir une vue dossier patient consolidée pour les métiers autorisés.

### Livrables attendus
- dossier patient unifié ;
- recherche rapide ;
- gestion des doublons ;
- historique consultable ;
- fiche patient complète.

## 4. Carte patient et QR code

### Objectif
Permettre une identification rapide et sécurisée du patient.

### État d’avancement
- [x] Générer une carte numérique et imprimable.
- [x] Stocker un jeton sécurisé dans le QR code.
- [x] Permettre la révocation et le renouvellement du jeton.
- [x] Limiter les données visibles au scan aux informations autorisées.
- [x] Prévoir le contrôle d'accès spécifique au scan de carte.

### Livrables attendus
- carte patient générable ;
- QR code sécurisé ;
- mécanisme de révocation ;
- affichage des données limité.

## 5. Rendez-vous

### Objectif
Gérer le cycle de vie des rendez-vous et la consultation de l'agenda.

### État d’avancement
- [x] Consulter les spécialités et les médecins disponibles.
- [x] Réserver un rendez-vous.
- [x] Confirmer un rendez-vous.
- [x] Annuler un rendez-vous.
- [x] Reprogrammer un rendez-vous.
- [x] Gérer les rendez-vous physiques et à distance.
- [x] Empêcher les doubles réservations par contrainte métier.
- [x] Proposer un agenda avec filtres par médecin, spécialité et service.
- [x] Prévoir les statuts de rendez-vous nécessaires au suivi opérationnel.

### Livrables attendus
- agenda fonctionnel ;
- réservation et modification de rendez-vous ;
- contrôle des conflits de planning ;
- parcours patient et praticien cohérents.

## 6. Admission et file d'attente

### Objectif
Gérer l'accueil du patient, son orientation et son passage dans la file.

### État d’avancement
- [x] Créer un ticket de rendez-vous.
- [x] Créer un ticket d'attente à l'arrivée.
- [x] Orienter le patient vers le bon service.
- [x] Gérer l'urgence avec priorité immédiate.
- [x] Afficher les tickets en attente, appelés et en consultation.
- [x] Permettre le transfert de service.
- [ ] Prévoir un affichage temps réel pour le suivi des files.
- [x] Définir le comportement des statuts de tickets et des appels.

### Livrables attendus
- écran d'admission ;
- ticketing d'accueil ;
- file d'attente visible ;
- transmission des patients entre services.

## 7. Consultations

### Objectif
Permettre la saisie clinique et la conservation du contenu médical d'une consultation.

### État d’avancement
- [x] Afficher le dossier patient pendant la consultation.
- [x] Saisir l'anamnèse, les signes cliniques, le diagnostic et le traitement.
- [x] Consulter l'historique complet du patient.
- [x] Protéger les notes médicales contre les modifications non autorisées.
- [x] Prévoir l'écran de consultation médecin avec résumé, motif, signes cliniques, diagnostic, prescription et examens demandés.
- [x] Définir les droits d'accès aux notes médicales et aux consultations passées.

### Livrables attendus
- formulaire de consultation ;
- historique médical consultable ;
- notes médicales protégées ;
- parcours médecin complet.

## 8. Examens, laboratoire et imagerie

### Objectif
Suivre les demandes d'examen jusqu'au retour des résultats.

### État d’avancement
- [x] Créer des demandes d'examen.
- [x] Suivre la réalisation et la validation des examens.
- [x] Transmettre les résultats au médecin.
- [ ] Historiser les valeurs de référence.
- [~] Prévoir la consultation des résultats par les métiers autorisés.

### Livrables attendus
- demande d'examen structurée ;
- suivi de statut ;
- résultats rattachés au dossier patient ;
- historique des valeurs de référence.

## 9. Ordonnances et pharmacie

### Objectif
Produire et suivre les prescriptions et leur délivrance.

### État d’avancement
- [x] Créer des prescriptions numériques.
- [ ] Générer un PDF d'ordonnance.
- [ ] Vérifier les allergies et interactions.
- [x] Suivre la délivrance en pharmacie.
- [x] Prévoir l'espace pharmacie et stock.
- [~] Prévoir l'accès aux prescriptions antérieures.

### Livrables attendus
- ordonnance numérique ;
- PDF imprimable ;
- contrôle allergies / interactions ;
- liaison prescription-pharmacie.

## 10. Facturation et caisse

### Objectif
Gérer les opérations financières liées aux soins et aux encaissements.

### État d’avancement
- [x] Gérer les devis, factures, paiements, remboursements et impayés.
- [ ] Produire les reçus et journaux de caisse.
- [ ] Préparer l'intégration des moyens de paiement locaux.
- [x] Prévoir le panier de facturation et l'état des paiements.
- [x] Définir les états de facturation et de règlement.

### Livrables attendus
- cycle de facturation complet ;
- reçus et journal de caisse ;
- suivi des paiements ;
- base prête pour les intégrations de paiement.

## 11. Notifications

### Objectif
Informer les utilisateurs et les patients des événements importants.

### État d’avancement
- [x] Envoyer des SMS.
- [x] Envoyer des emails.
- [x] Envoyer des notifications internes.
- [ ] Prévoir WhatsApp via API officielle.
- [x] Notifier les rendez-vous, résultats, rappels et paiements.
- [~] Définir les templates et les règles d'envoi par événement.

### Livrables attendus
- canaux de notification disponibles ;
- modèles de messages ;
- événements notifiés automatiquement.

## 12. Tableaux de bord et reporting

### Objectif
Offrir une visibilité de pilotage fiable selon le rôle et le périmètre.

### État d’avancement
- [x] Fournir des tableaux de bord par profil.
- [x] Filtrer les indicateurs par période et établissement.
- [x] Afficher des indicateurs fiables et actualisés.
- [x] Prévoir les cartes KPI, les graphiques d'activité et les alertes récapitulatives.
- [x] Définir les indicateurs clés à exposer aux différents métiers.

### Livrables attendus
- tableaux de bord par profil ;
- filtres période / établissement ;
- KPIs et graphiques ;
- alertes de synthèse.

## 13. Qualité, tests et déploiement

### Objectif
Sécuriser la livraison et l'évolution du produit.

### État d’avancement
- [x] Écrire des tests unitaires pour les services et règles métier.
- [x] Écrire des tests d'intégration pour les workflows.
- [x] Écrire des tests API pour les endpoints versionnés.
- [x] Couvrir les permissions et l'isolation par établissement.
- [~] Couvrir les écrans Inertia par des tests d'interface.
- [x] Vérifier les parcours critiques en non-régression.
- [x] Lancer les vérifications TypeScript et frontend.
- [x] Vérifier les routes après toute modification de routing.
- [x] Préparer les environnements développement, recette et production.
- [ ] Exécuter les migrations avant déploiement.
- [x] Compiler le frontend.
- [ ] Surveiller les queues, le scheduler et les journaux.
- [x] Définir les contrôles de mise en production.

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

## 15. Checklist de sprint pour les éléments restants

### Cette semaine

| Fait | Fonctionnalité | Étapes courtes | Livrables attendus | Critères de validation |
|---|---|---|---|---|
| [ ] | **15.1 Socle technique et sécurité** — Redis, transactions PostgreSQL, HTTPS | 1. Vérifier les besoins réels de cache, sessions, queues et verrous par flux.<br>2. Encadrer les écritures critiques par transactions dans les services métier concernés.<br>3. Faire appliquer HTTPS au niveau de l’environnement d’exécution et des URLs générées. | - configuration Redis documentée et utilisée par les composants ciblés ;<br>- opérations critiques entourées de transactions ;<br>- application servie en HTTPS de bout en bout. | - les jobs, sessions et caches pointent vers Redis sans régression visible ;<br>- un workflow critique passe dans une transaction unique ;<br>- aucune URL applicative publique n’est servie en HTTP. |
| [ ] | **15.3 Patients et dossier médical** — détection des doublons, fusion de dossiers, vue consolidée | 1. Définir la règle de détection des doublons sur les identifiants métier.<br>2. Ajouter l’écran ou l’action de fusion avec traçabilité.<br>3. Compléter la vue dossier patient consolidée. | - alerte de doublon à la saisie ou à la mise à jour ;<br>- action de fusion tracée ;<br>- dossier patient consolidé accessible aux métiers autorisés. | - deux patients similaires sont signalés avant création finale ;<br>- la fusion conserve l’historique et l’identité de référence ;<br>- la fiche consolidée affiche bien les blocs attendus. |
| [ ] | **15.4 Admission et file d’attente** — affichage temps réel | 1. Choisir le mécanisme de rafraîchissement ou d’écoute temps réel.<br>2. Brancher la file d’attente sur ce mécanisme.<br>3. Tester les changements de statut et les appels. | - file d’attente mise à jour sans rechargement manuel ;<br>- statuts visibles en quasi temps réel ;<br>- comportement stable lors des changements de ticket. | - un ticket créé ou appelé apparaît immédiatement côté affichage ;<br>- la vue ne nécessite pas de refresh manuel pour rester à jour ;<br>- les statuts visibles correspondent à l’état serveur. |
| [ ] | **15.9 Qualité, tests et déploiement** — tests Inertia, migrations avant déploiement, surveillance des queues/scheduler/journaux | 1. Compléter les tests d’interface sur les écrans Inertia prioritaires.<br>2. Formaliser les migrations et l’ordre d’exécution avant déploiement.<br>3. Définir les points de contrôle d’exploitation. | - couverture UI minimale sur les écrans critiques ;<br>- procédure de déploiement avec migrations ;<br>- guide de surveillance d’exploitation. | - les écrans critiques sont testés sur les parcours principaux ;<br>- un déploiement suit un ordre reproductible ;<br>- les files, le scheduler et les journaux sont contrôlables en production. |

### Ce mois-ci

| Fait | Fonctionnalité | Étapes courtes | Livrables attendus | Critères de validation |
|---|---|---|---|---|
| [ ] | **15.2 Administration générale** — horaires d’ouverture, jours fériés, bureaux, équipements | 1. Lister les référentiels manquants et leurs champs.<br>2. Ajouter les modèles, ressources et écrans d’administration nécessaires.<br>3. Brancher les règles d’accès sur les profils autorisés. | - écrans de maintenance des référentiels administratifs ;<br>- données de structure administrables par rôle ;<br>- contraintes d’accès cohérentes. | - un administrateur peut créer, modifier et lister chaque référentiel ;<br>- un utilisateur non autorisé ne voit pas les écrans ni les actions sensibles ;<br>- les données restent filtrées par établissement. |
| [ ] | **15.5 Examens, laboratoire et imagerie** — historique des valeurs de référence, consultation complète des résultats | 1. Définir la structure de stockage des valeurs de référence.<br>2. Ajouter leur historisation sur chaque résultat validé.<br>3. Finaliser la vue de consultation des résultats pour les rôles autorisés. | - historique exploitable des références et résultats ;<br>- consultation métier des résultats ;<br>- liaison claire avec le dossier patient. | - une valeur de référence antérieure reste consultable ;<br>- les résultats sont rattachés au bon patient et au bon examen ;<br>- un utilisateur autorisé peut consulter le détail complet. |
| [ ] | **15.6 Ordonnances et pharmacie** — PDF d’ordonnance, allergies/interactions, historique des prescriptions | 1. Définir le gabarit PDF de l’ordonnance.<br>2. Ajouter les contrôles allergies et interactions avant validation.<br>3. Exposer l’historique des prescriptions antérieures. | - ordonnance imprimable en PDF ;<br>- alertes de sécurité sur la prescription ;<br>- historique consultable des prescriptions. | - une prescription génère un PDF fidèle ;<br>- une allergie connue bloque ou alerte avant validation ;<br>- l’utilisateur retrouve les prescriptions passées du patient. |
| [ ] | **15.7 Facturation et caisse** — reçus, journaux de caisse, moyens de paiement locaux | 1. Formaliser les formats de reçu et de journal de caisse.<br>2. Ajouter les sorties imprimables ou exportables.<br>3. Préparer l’intégration des paiements locaux sans la rendre obligatoire. | - reçu généré à l’encaissement ;<br>- journal de caisse consultable ;<br>- base prête pour les intégrations de paiement. | - chaque paiement produit une trace de caisse cohérente ;<br>- les reçus correspondent au montant réglé ;<br>- l’ajout d’un moyen de paiement n’altère pas le cycle existant. |

### Plus tard

| Fait | Fonctionnalité | Étapes courtes | Livrables attendus | Critères de validation |
|---|---|---|---|---|
| [ ] | **15.8 Notifications** — WhatsApp, templates, règles d’envoi | 1. Lister les événements qui déclenchent une notification.<br>2. Centraliser les modèles de message par canal.<br>3. Ajouter WhatsApp uniquement si l’API officielle est validée. | - catalogue de templates ;<br>- règles d’envoi par événement ;<br>- extension possible vers WhatsApp. | - un événement déclenche le bon canal et le bon texte ;<br>- les templates sont réutilisables par contexte ;<br>- aucun envoi n’est fait sans règle explicite. |

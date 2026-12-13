# Plan de déploiement

## Environnements

- développement local avec Docker ;
- recette / préproduction ;
- production.

## Prérequis

- variables d'environnement configurées ;
- base PostgreSQL disponible ;
- Redis disponible ;
- stockage privé configuré ;
- clés d'application et de chiffrement prêtes.

## Séquence

1. installer les dépendances PHP et JS ;
2. exécuter les migrations ;
3. vérifier les routes et les permissions ;
4. compiler le frontend ;
5. lancer les tests ;
6. déployer ;
7. exécuter les tâches de queue et scheduler ;
8. surveiller les journaux et la file d'erreurs.

## Contrôles avant mise en production

- tests réussis ;
- routes attendues présentes ;
- build frontend valide ;
- pas d'erreur TypeScript ;
- documents sensibles non exposés publiquement.

# Mémoire Shilo du projet

Faits durables appris par Shilo (modifiable à la main). Lu au début de chaque conversation.
- Les commandes Laravel (`php artisan route:list`, `php artisan test`) sont bloquées ici par une incompatibilité de plateforme : les dépendances exigent PHP >= 8.4.1 et le runtime disponible est PHP 8.2.28. (2026-12-12)
- Dans ce projet, `php84` est disponible et permet d’exécuter Artisan/tests malgré le PHP système 8.2.28 ; `php artisan` échoue sinon à cause de `vendor/composer/platform_check.php`. (2026-12-13)

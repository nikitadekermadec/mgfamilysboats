# Setup production

## Objectif
Cette note décrit une base de déploiement simple et propre pour MG FAMILY'S BOATS sur un hébergement PHP classique avec Apache et MySQL.

## Pré-requis serveur
- PHP 8.1 ou plus
- Apache avec `mod_rewrite`
- MySQL 8+
- Composer 2
- Extensions PHP activées : `pdo_mysql`, `json`, `mbstring`, `openssl`
- HTTPS actif sur le domaine public

## Déploiement recommandé
1. Déployer le code source sans le dossier `vendor/` local.
2. Copier `.env.example` vers `.env` puis renseigner toutes les variables de production.
3. Installer les dépendances avec :

```bash
composer install --no-dev --prefer-dist --optimize-autoloader
```

4. Importer le schéma initial ou appliquer les migrations nécessaires.
5. Vérifier que le document root du vhost pointe vers `public/`.
6. Vérifier les droits d'écriture sur :
   - `storage/logs`
   - `storage/cache`
   - `storage/sessions`
   - `public/uploads/boats`
   - `public/uploads/tmp`

## Variables d'environnement importantes
- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL=https://votre-domaine`
- `MAIL_*` ou `SMTP_*` avec les bons identifiants SMTP
- `ADMIN_EMAIL` ou `MAIL_ADMIN_ADDRESS`
- `SECURITY_PASSWORD_PEPPER` avec une valeur longue et secrète
- `SESSION_SECURE_COOKIE=true`
- `SESSION_SAMESITE=Lax`

## Sécurité production
- Activer HTTPS partout, en particulier sur les pages d'authentification et les formulaires.
- Ne jamais versionner `.env`.
- Utiliser un mot de passe SMTP dédié.
- Régénérer les mots de passe admin par défaut avant ouverture publique.
- Limiter les permissions d'écriture au strict nécessaire.
- Désactiver l'affichage des erreurs en production via `APP_DEBUG=false`.

## Dépendances
- `composer.lock` doit être commité.
- Pour mettre à jour une dépendance, faire `composer update <package>` en local, tester, puis commiter `composer.json` et `composer.lock`.
- Ne pas lancer `composer update` directement sur le serveur de production hors maintenance planifiée.

## Vérifications après déploiement
- La page d'accueil charge correctement.
- La connexion admin fonctionne en HTTPS.
- Les formulaires contact et réservation envoient bien les emails.
- Les dossiers `storage/` reçoivent bien les fichiers nécessaires.
- Les pages légales et de confidentialité sont accessibles.

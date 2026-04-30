# MG FAMILY'S BOATS

Application PHP 8 / MySQL pour la location de bateaux sans permis à Marie-Galante.

## Prérequis
- PHP 8.1+
- MySQL 8+
- Apache (mod_rewrite)
- Composer

## Installation rapide
1. Copier `.env.example` vers `.env` et adapter les variables.
2. Créer la base MySQL puis importer `database/schema.sql`.
3. Installer les dépendances : `composer install`.
4. Pointer le VirtualHost Apache vers le dossier `public/`.

## Structure
- `app/` : code applicatif (MVC + services + repositories)
- `config/` : configuration
- `routes/` : définitions des routes front/admin
- `public/` : point d'entrée web et assets publics
- `database/` : schéma SQL initial
- `storage/` : logs, sessions, cache

## Compte admin initial
Créer un admin via SQL en générant un hash avec `password_hash()`.

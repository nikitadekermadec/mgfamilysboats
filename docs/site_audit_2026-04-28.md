# Audit site - 2026-04-28

## Contexte

Audit realise sur le depot PHP de `MG FAMILY'S BOATS` le 2026-04-28.

Perimetre verifie :
- architecture applicative
- parcours front (reservation, contact, pages legales)
- back-office
- SMTP / emails
- RGPD / legal / donnees personnelles
- stabilite d'exploitation
- readiness go-live

Limites de l'audit :
- pas de suite de tests automatisee presente
- pas de `vendor/` dans le workspace audite
- verification fonctionnelle complete non possible sans base locale stable et dependances installees
- audit base sur lecture du code, logs et structure du projet

## Verdict

Statut recommande : **NO-GO en production tant que les P0 ne sont pas corriges**.

Le site a une bonne base MVP :
- moteur de reservation coherent
- separation front / admin propre
- historique de statuts
- journalisation des emails
- pages front assez avancees visuellement

Mais plusieurs points bloquants restent ouverts :
- emails non fiables et comportement incoherent en cas d'echec SMTP / dependances manquantes
- compte admin par defaut injecte dans le schema
- pages RGPD / mentions legales encore placeholders
- collecte de donnees sans information / consentement explicite sur les formulaires
- appels tiers externes (Google Fonts / jsDelivr) non cadres cote RGPD
- securite admin encore insuffisante pour un vrai go-live

## Findings prioritaires

### P0 - Bloquants go-live

1. **Le workflow email peut echouer apres commit DB et afficher un faux echec utilisateur**
   - Preuve :
     - `app/Services/ReservationService.php:94-111`
     - `app/Services/ContactService.php:17-39`
     - `app/Services/EmailService.php:17-55`
     - `storage/logs/app.log` contient `Class "PHPMailer\PHPMailer\PHPMailer" not found`
   - Impact :
     - une reservation peut etre creee et bloquer une disponibilite
     - un message de contact peut etre enregistre
     - un changement de statut admin peut etre applique
     - ... tout en affichant une erreur a l'utilisateur si PHPMailer n'est pas charge
     - risque fort de doublons, confusion client et support
   - Cause :
     - `new PHPMailer(true)` est en dehors du `try`
     - le service n'attrape pas `Throwable`
     - les envois sont lances apres commit, mais le resultat n'est pas gere metier
   - Action :
     - deplacer l'instanciation dans le `try`
     - catcher `Throwable`
     - distinguer clairement "operation metier reussie" et "notification email echouee"
     - prevoir retries / re-emission manuelle

2. **Un compte admin par defaut est insere par le schema**
   - Preuve :
     - `database/schema.sql:253-257`
   - Impact :
     - risque de laisser un compte initial connu en recette ou production
     - surface d'attaque inutile
   - Action :
     - supprimer l'insert automatique du schema
     - creer un script de bootstrap admin one-shot
     - imposer creation manuelle du premier compte avec mot de passe fort

3. **Les pages legales et RGPD ne sont pas finalisees**
   - Preuve :
     - `app/Views/front/pages/legal.php:10-20`
     - `app/Views/front/pages/privacy.php:10-20`
     - `config/front.php:161-169`
   - Impact :
     - site juridiquement incomplet
     - collecte de donnees personnelles sans politique publiee exploitable
   - Action :
     - rediger les mentions legales reelles
     - rediger la politique de confidentialite complete
     - ajouter les durees de conservation, finalites, base legale, destinataires, droits et contact DSR

4. **Les formulaires collectent des donnees personnelles sans bloc d'information RGPD ni consentement trace**
   - Preuve :
     - `app/Views/front/reservations/create.php:79-217`
     - `app/Views/front/contact/index.php:90-121`
   - Impact :
     - non-conformite RGPD probable
     - pas de preuve d'information ou d'acceptation selon l'usage
   - Action :
     - ajouter un texte d'information court sous chaque formulaire
     - ajouter une case obligatoire si necessaire (CGV / politique / traitement)
     - stocker les consentements quand ils sont requis

5. **Le site charge des ressources tierces externes non maitrisees**
   - Preuve :
     - `app/Views/front/partials/header.php:20-24`
   - Impact :
     - appels a Google Fonts et jsDelivr
     - sujet RGPD / transfert de donnees / information des visiteurs
     - dependance reseau externe pour l'affichage
   - Action :
     - auto-heberger fonts, Bootstrap et Bootstrap Icons
     - documenter les tiers restants dans la politique de confidentialite
     - ajouter consentement si un futur tracking non essentiel est active

### P1 - Risques forts

6. **Le back-office n'applique pas le durcissement de login attendu**
   - Preuve :
     - `config/security.php:5-8`
     - `app/Services/AuthService.php:16-40`
     - `app/Core/Session.php:9-16`
   - Impact :
     - pas de limitation des tentatives malgre une config prevue
     - pas de verrouillage temporaire
     - pas de regeneration d'ID de session apres login
     - pas de parametres explicites `secure`, `httponly`, `samesite`
   - Action :
     - activer rate limit / lockout
     - appeler `session_regenerate_id(true)` apres authentification
     - definir les cookie params de session cote serveur
     - verifier HTTPS force en production

7. **Le back-office n'expose ni les messages de contact ni les logs email**
   - Preuve :
     - tables presentes dans `database/schema.sql:153-218`
     - menu admin limite dans `app/Views/admin/partials/sidebar.php:3-10`
     - pas de controller / route / vue pour `contact_messages` ou `email_logs`
   - Impact :
     - pas de boite de reception interne
     - pas de suivi des emails echoues
     - risque de perdre des leads ou reservations
   - Action :
     - ajouter modules admin "Messages" et "Emails"
     - filtrage `new / processed / archived`
     - re-emission manuelle d'un email en echec

8. **Le back-office bateau ne permet pas de gerer tout le contenu visible sur le site**
   - Preuve :
     - schema bateau contient `engine_power`, `price_half_day`, `price_full_day`, `is_featured` dans `database/schema.sql:27-45`
     - schema images present dans `database/schema.sql:47-60`
     - formulaire bateau incomplet `app/Views/admin/boats/create.php:3-17`
     - traitement incomplet `app/Controllers/Admin/BoatController.php:37-64` et `101-125`
   - Impact :
     - impossible d'administrer les tarifs, visuels, mise en avant, puissance moteur
     - risque de contenu incoherent ou non maintenable
   - Action :
     - completer CRUD bateau
     - ajouter gestion des images
     - ajouter alt texts, image cover, tri, suppression

9. **Le projet n'est pas reproductible de facon fiable**
   - Preuve :
     - `composer.json` present
     - pas de `composer.lock`
     - pas de `vendor/` dans le workspace audite
     - logs d'erreur sur PHPMailer dans `storage/logs/app.log`
   - Impact :
     - environnement non deterministe
     - risque de panne simple au deploiement
   - Action :
     - lancer `composer install`
     - versionner `composer.lock`
     - documenter le setup exact preprod / prod

10. **Aucune vraie chaine de test / CI n'est en place**
    - Preuve :
      - aucune config `phpunit`
      - pas de `.github/workflows`
      - seulement une checklist manuelle `docs/booking_regression_checklist.md`
    - Impact :
      - forte dette de stabilite
      - regressions difficiles a detecter avant sprint de livraison
    - Action :
      - ajouter smoke tests PHP
      - ajouter tests metier reservation
      - ajouter pipeline lint + tests + verif de schema

### P2 - A traiter pour une version complete et stable

11. **Le SEO technique est minimal**
    - Preuve :
      - meta description simple dans `app/Views/front/partials/header.php:18-25`
      - pas de `robots.txt`, `sitemap.xml`, `canonical`, Open Graph, Twitter cards
    - Impact :
      - indexation et partage social sous-optimaux
    - Action :
      - ajouter metadata SEO
      - generer sitemap et robots
      - ajouter favicon et manifest si necessaire

12. **L'UX de validation formulaire est encore sommaire**
    - Preuve :
      - `form_errors` sont flashes mais pas rendues dans les vues front
      - messages generiques dans les controllers
    - Impact :
      - correction moins claire pour l'utilisateur
    - Action :
      - afficher les erreurs champ par champ
      - garder un resume global

13. **Certaines listes admin filtrent en PHP au lieu d'interroger proprement la base**
    - Preuve :
      - `app/Controllers/Admin/ClientController.php:40-51`
      - `app/Controllers/Admin/DashboardController.php`
    - Impact :
      - acceptable au debut
      - peu scalable des que le volume augmente
    - Action :
      - ajouter requetes ciblees, pagination, filtres

## RGPD - checklist detaillee

### Ce qui manque dans le code / site

- mentions legales completes
- politique de confidentialite complete
- information courte au moment de la collecte
- base legale explicite par formulaire
- durees de conservation documentees
- processus d'exercice des droits (acces, rectification, suppression, opposition)
- boite de contact dediee RGPD
- trace de consentement si consentement requis
- politique cookies si tracking futur
- registre des traitements (hors code)
- revue des sous-traitants :
  - hebergeur
  - fournisseur SMTP
  - CDN / fonts tiers

### Donnees personnelles traitees aujourd'hui

- reservation :
  - prenom
  - nom
  - email
  - telephone
  - pays
  - demandes particulieres
- contact :
  - nom complet
  - email
  - telephone
  - sujet
  - message
- back-office :
  - comptes admins
  - historiques de reservation
  - logs emails

### Recommandations RGPD concretes

1. Ajouter sous chaque formulaire un texte du type :
   - finalite du traitement
   - duree de conservation
   - destinataires
   - lien vers la politique
2. Ajouter dans la politique :
   - responsable de traitement
   - base legale
   - droits
   - modalites de suppression
   - contact RGPD
3. Auto-heberger les polices / librairies front pour reduire le scope tiers.
4. Definir une retention explicite :
   - messages contact : ex. 12 a 24 mois
   - clients / reservations : selon obligations commerciales et comptables
   - logs applicatifs : duree courte et acces restreint
5. Documenter les reponses aux demandes DSR :
   - export des donnees
   - anonymisation / suppression
   - rectification

## SMTP / emails - etat et backlog

### Etat actuel

- PHPMailer prevu dans `composer.json`
- table `email_logs` presente
- notifications codees pour :
  - demande de reservation client
  - confirmation / refus / annulation reservation
  - notification contact admin

### Gaps

- pas de garantie de livraison
- pas de retry
- pas d'interface admin de supervision
- pas d'alerte admin sur nouvelle reservation web
- pas d'accuse de reception pour le formulaire de contact
- pas de template email branding / HTML texte propre
- pas de test SMTP outille

### Taches recommandees

1. Corriger le service email et son exception handling.
2. Ajouter une notification admin a chaque nouvelle reservation.
3. Ajouter un accuse de reception client pour le contact.
4. Ajouter un ecran admin `Emails`.
5. Ajouter un bouton "renvoyer" pour les emails failed.
6. Ajouter une commande / cron de retry.
7. Ajouter un test "envoyer un email de verification SMTP" depuis l'admin.

## Produit / contenu / back-office

### Deja bien pose

- home, listing bateaux, fiche bateau, reservation, contact, about
- dashboard admin
- gestion des reservations
- gestion des disponibilites journee
- parametres societes de base

### Manques fonctionnels principaux

- gestion complete des images bateau
- gestion des tarifs bateau dans l'admin
- gestion des messages de contact
- gestion des logs email
- export clients / reservations
- filtres, recherche, pagination admin
- CGV / politique d'annulation / infos operationnelles (caution, meteo, briefing, conditions)

## Exploitation / prod readiness

### Observations d'environnement sur le workspace audite

- `APP_DEBUG=true` dans l'environnement audite
- `SECURITY_PASSWORD_PEPPER` vide
- logs DB montrent plusieurs incidents de connexion locale
- `vendor/` absent dans le workspace audite

### A verrouiller avant mise en ligne

1. prod avec `APP_DEBUG=false`
2. HTTPS force
3. sauvegardes SQL
4. restauration testee
5. rotation / retention des logs
6. compte admin fort unique
7. dependances installees et lockees
8. check SMTP passe
9. jeu de donnees prod propre

## Proposition d'organisation de sprint

### Sprint 0 - Blocants go-live (2 a 4 jours)

- corriger `EmailService`
- fiabiliser le parcours reservation / contact / changement de statut
- supprimer le compte admin par defaut du schema
- finaliser mentions legales + politique de confidentialite
- ajouter texte RGPD sur formulaires
- auto-heberger fonts / Bootstrap ou arbitrer explicitement le tiers
- activer hardening login / session
- figer les dependances (`composer.lock`)

### Sprint 1 - Stabilite operationnelle (3 a 5 jours)

- module admin messages de contact
- module admin logs email
- notification admin sur nouvelle reservation
- accuse de reception contact
- tests smoke + tests reservation critiques
- verifications manuelles avec la checklist existante

### Sprint 2 - Completeness produit (3 a 5 jours)

- gestion images bateau
- gestion prix / moteur / mise en avant
- filtres et pagination admin
- CGV / annulation / FAQ operationnelle
- export client / reservation

### Sprint 3 - Finition et acquisition (2 a 4 jours)

- SEO technique
- Open Graph / partage social
- robots / sitemap
- favicon / manifest
- analytics conforme si necessaire
- recette finale mobile / desktop / formulaire / admin

## Definition of done recommande pour le go-live

Le site peut etre considere "stable et complet" quand :

- tous les P0 sont fermes
- tous les parcours critiques ont ete testes
- SMTP est valide en vrai
- une reservation cree :
  - la ligne DB
  - la disponibilite coherente
  - la notification admin
  - l'accuse client
- le back-office permet de traiter reservations + contacts + emails
- les pages legales et RGPD sont reelles, pas placeholders
- le premier admin n'est pas seed automatiquement
- le site ne depend plus de ressources tiers non cadrees

## Priorite immediate

Si je devais choisir les 5 toutes premieres taches pour ton prochain sprint :

1. Corriger `EmailService` + flux reservation/contact/statuts.
2. Supprimer le compte admin seed et durcir l'auth admin.
3. Finaliser RGPD / mentions legales / information formulaires.
4. Ajouter supervision admin des contacts et des emails.
5. Completer l'admin bateau (prix + images + contenu public).

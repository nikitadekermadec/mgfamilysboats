# Booking Regression Checklist

Checklist de validation manuelle pour le moteur de réservation durci.

Objectif :
- vérifier les invariants métier après les commits de sécurisation
- distinguer une vraie régression métier d'un problème d'environnement local
- exécuter une passe de validation courte avant un bugfix sprint

## 1. Pré-test Reset Checklist

À faire avant de lancer les scénarios ci-dessous :

1. Vérifier que MySQL local pointe bien sur la base `mg_family_boats`.
2. Vérifier que les migrations de sécurité ont bien été appliquées si le test cible un schéma durci :
   `database/migrations/002_booking_safety.sql`
3. Réinitialiser les données de démonstration locales si besoin :
   `database/seeds/reset_demo.sql`
   `database/seeds/demo_data.sql`
4. Vérifier que l'application utilise un dataset propre :
   une seule disponibilité par `boat_id + date`
   aucune donnée legacy multi-slot encore active dans les tests
5. Vérifier que MAMP / MySQL est démarré et que l'application se connecte bien à la base locale.
6. Garder `storage/logs/app.log` ouvert pendant les tests pour distinguer :
   erreur métier attendue
   erreur générique liée à l'environnement

## 2. Front Booking Flow

### 2.1 Créer une réservation valide

Étapes :
1. Ouvrir `/reservation`.
2. Choisir un bateau actif avec une date `available`.
3. Saisir un `participants_count` valide, entre `1` et `boat.capacity`.
4. Soumettre le formulaire avec un client valide.

Résultat attendu :
- redirection vers `/reservation/success`
- création d'une réservation `pending`
- disponibilité associée passée à `reserved`
- création d'une ligne d'historique `pending`

### 2.2 Tenter de réserver un jour déjà réservé ou indisponible

Étapes :
1. Reprendre la même disponibilité après une réservation `pending` ou `confirmed`.
2. Rejouer une soumission sur une date `blocked` ou déjà `reserved`.

Résultat attendu :
- pas de nouvelle réservation active créée
- message métier propre du type :
  `Ce créneau n'est plus disponible.`
- aucune incohérence de stock

### 2.3 Tenter une réservation avec `participants_count = 0`

Étapes :
1. Forcer le champ à `0`.
2. Soumettre le formulaire.

Résultat attendu :
- refus métier
- aucune réservation créée
- aucune disponibilité modifiée

### 2.4 Tenter une réservation au-dessus de la capacité

Étapes :
1. Choisir un bateau de capacité connue.
2. Soumettre un `participants_count` supérieur à cette capacité.

Résultat attendu :
- refus métier explicite
- aucune réservation créée
- aucun blocage de disponibilité

### 2.5 Vérifier que les champs cachés front ne sont pas fiables

Étapes :
1. Dans les DevTools, modifier manuellement les champs postés liés au snapshot si présents :
   `boat_id`
   `slot_date`
   `start_time`
   `end_time`
2. Conserver un `availability_id` valide.
3. Soumettre.

Résultat attendu :
- la réservation doit être créée uniquement à partir de `availability_id`
- les snapshots stockés doivent correspondre à la disponibilité en base
- les valeurs trafiquées côté client ne doivent pas être prises en compte

### 2.6 Vérifier erreur métier propre vs erreur générique

Étapes :
1. Déclencher une erreur métier attendue :
   créneau non disponible
   participants invalides
2. Observer le message utilisateur.
3. Si un message générique apparaît, consulter `storage/logs/app.log`.

Résultat attendu :
- erreur métier : message clair et précis
- erreur générique : uniquement pour un problème technique non métier

## 3. Admin Reservation Lifecycle

### 3.1 Pending -> Confirmed

Étapes :
1. Ouvrir une réservation `pending` dans l'admin.
2. Cliquer sur `Confirmer`.

Résultat attendu :
- réservation passée à `confirmed`
- disponibilité conservée en `reserved`
- `confirmed_at` renseigné
- historique ajouté

### 3.2 Pending -> Rejected

Étapes :
1. Ouvrir une réservation `pending`.
2. Cliquer sur `Refuser`.

Résultat attendu :
- réservation passée à `rejected`
- disponibilité repassée à `available`
- historique ajouté

### 3.3 Pending -> Cancelled

Étapes :
1. Ouvrir une réservation `pending`.
2. Cliquer sur `Annuler`.

Résultat attendu :
- réservation passée à `cancelled`
- disponibilité repassée à `available`
- `cancelled_at` renseigné
- historique ajouté

### 3.4 Confirmed -> Completed

Étapes :
1. Ouvrir une réservation `confirmed`.
2. Cliquer sur `Clôturer`.

Résultat attendu :
- réservation passée à `completed`
- disponibilité reste `reserved`
- aucune action arrière ensuite
- historique ajouté

### 3.5 Confirmed -> Cancelled

Étapes :
1. Ouvrir une réservation `confirmed`.
2. Cliquer sur `Annuler`.

Résultat attendu :
- réservation passée à `cancelled`
- disponibilité repassée à `available`
- `cancelled_at` renseigné
- historique ajouté

### 3.6 Vérifier que les actions invalides ne sont pas affichées

Résultat attendu :
- `pending` affiche :
  `Confirmer`, `Refuser`, `Annuler`
- `confirmed` affiche :
  `Clôturer`, `Annuler`
- `rejected` n'affiche aucun bouton d'action
- `cancelled` n'affiche aucun bouton d'action
- `completed` n'affiche aucun bouton d'action

### 3.7 Vérifier les transitions terminales

Étapes :
1. Tenter d'appeler manuellement une route admin invalide sur une réservation terminale.
2. Exemple :
   `completed -> confirmed`
   `rejected -> confirmed`
   `cancelled -> confirmed`

Résultat attendu :
- refus métier
- message :
  `Transition de statut non autorisée.`
- aucune modification de stock

## 4. Availability / Admin Stock Rules

### 4.1 Créer une disponibilité journée valide

Étapes :
1. Aller dans l'admin des disponibilités.
2. Choisir un bateau, une date libre, un statut manuel valide.
3. Créer la disponibilité.

Résultat attendu :
- une seule ligne créée
- `start_time = 09:00:00`
- `end_time = 16:00:00`
- `slot_type = full_day`

### 4.2 Refuser un doublon `boat_id + date`

Étapes :
1. Recréer une disponibilité sur le même bateau et la même date.

Résultat attendu :
- refus métier
- message du type :
  `Une disponibilité existe déjà pour ce bateau à cette date.`
- aucune deuxième ligne créée

### 4.3 Vérifier le comportement fixe 09:00 -> 16:00

Étapes :
1. Si le formulaire envoie encore des heures, tenter des valeurs différentes côté navigateur.
2. Créer ou mettre à jour une disponibilité autorisée.

Résultat attendu :
- la base conserve toujours `09:00:00` et `16:00:00`
- aucune logique morning / afternoon / custom n'est recréée

### 4.4 Vérifier que l'admin ne peut pas définir `reserved` manuellement

Étapes :
1. Vérifier la liste des statuts proposés dans l'UI admin.
2. Si besoin, forcer manuellement la valeur `reserved` dans la requête.

Résultat attendu :
- `reserved` n'est pas proposé comme statut manuel normal
- une tentative forcée est refusée ou normalisée côté service

### 4.5 Vérifier qu'une disponibilité occupée ne peut pas être modifiée ou supprimée

Étapes :
1. Ouvrir une disponibilité liée à une réservation active :
   `pending`
   `confirmed`
   `completed`
2. Tenter de la modifier ou de la supprimer depuis l'admin.

Résultat attendu :
- refus métier
- aucun changement de stock
- aucune suppression

## 5. Data Consistency Checks

### 5.1 Vérifier que chaque disponibilité `reserved` est adossée à une réservation active

Requête :

```sql
SELECT a.id, a.boat_id, a.date
FROM availabilities a
LEFT JOIN reservations r
  ON r.availability_id = a.id
 AND r.status IN ('pending', 'confirmed', 'completed')
WHERE a.status = 'reserved'
  AND r.id IS NULL;
```

Résultat attendu :
- zéro ligne

### 5.2 Vérifier que les réservations `rejected` et `cancelled` libèrent la disponibilité

Requête :

```sql
SELECT r.id, r.reference, r.status, a.status AS availability_status
FROM reservations r
INNER JOIN availabilities a ON a.id = r.availability_id
WHERE r.status IN ('rejected', 'cancelled');
```

Résultat attendu :
- `availability_status = 'available'` pour toutes les lignes retournées

### 5.3 Vérifier que les réservations `completed` restent historiquement cohérentes

Requête :

```sql
SELECT r.id, r.reference, r.status, a.status AS availability_status
FROM reservations r
INNER JOIN availabilities a ON a.id = r.availability_id
WHERE r.status = 'completed';
```

Résultat attendu :
- la réservation reste `completed`
- la disponibilité reste `reserved`
- aucune tentative de réouverture automatique

### 5.4 Vérifier l'absence de doublons `boat_id + date`

Requête :

```sql
SELECT boat_id, date, COUNT(*) AS total
FROM availabilities
GROUP BY boat_id, date
HAVING COUNT(*) > 1;
```

Résultat attendu :
- zéro ligne

### 5.5 Vérifier l'absence de plusieurs réservations actives sur la même disponibilité

Requête :

```sql
SELECT availability_id, COUNT(*) AS total
FROM reservations
WHERE status IN ('pending', 'confirmed', 'completed')
GROUP BY availability_id
HAVING COUNT(*) > 1;
```

Résultat attendu :
- zéro ligne

## 6. Known Environment Issues

Ces points peuvent provoquer des erreurs visibles sans remettre en cause la logique métier.

### 6.1 Problème mail / PHPMailer

Symptôme déjà observé localement :
- une réservation est bien créée
- la disponibilité est bien réservée
- mais le front affiche un message générique d'erreur

Cause probable :
- dépendance mail non chargée ou autoload incomplet
- exemple observé dans `storage/logs/app.log` :
  `Class "PHPMailer\PHPMailer\PHPMailer" not found`

Impact :
- ce n'est pas forcément une régression métier
- c'est un problème d'environnement ou de dépendance

### 6.2 SMTP non configuré ou boîte locale indisponible

Symptôme :
- actions métier correctes
- erreurs sur l'envoi d'email
- logs de transport SMTP en échec

Impact :
- ne pas confondre échec email et échec de réservation

### 6.3 Jeu de données local sale ou ancien seed legacy

Symptôme :
- doublons `boat_id + date`
- vieux statuts `unavailable`
- anciens sous-créneaux morning / afternoon encore présents

Impact :
- peut invalider les tests, les migrations et l'analyse des résultats

Action recommandée :
- rejouer le reset local
- recharger un dataset propre aligné avec le modèle final

## 7. Fin de Passe

La passe de régression est considérée comme bonne si :
- les scénarios front valides créent bien une réservation `pending`
- les scénarios invalides échouent avec un message métier propre
- les transitions admin suivent strictement les transitions autorisées
- le stock suit correctement les statuts de réservation
- aucune requête de cohérence SQL ne retourne d'anomalie
- les éventuelles erreurs restantes sont clairement identifiées comme environnementales

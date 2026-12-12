# Périodes RH, services faits et bilans

Oasis assure le suivi administratif et financier des interventions jusqu'à la transmission des services faits aux
services des ressources humaines, ainsi que la production des bilans d'activité du service.

## Périodes RH et envoi des services faits

Les périodes RH découpent l'année en intervalles de paie (généralement mensuels). Elles sont paramétrées et pilotées
par les administrateurs dans **Administration › Planification & RH › Périodes RH**.

Chaque période RH comporte :

* une **date de début** et une **date de fin** ;
* une **date butoir** de saisie (au-delà de laquelle les interventions au forfait ne peuvent plus être créées ou
  modifiées en heures) ;
* un état **Envoyée** (avec date et auteur de l'envoi).

### Rappels automatiques avant clôture

Quatre jours avant la date butoir d'une période RH, Oasis envoie automatiquement deux types de rappels par courriel aux
gestionnaires :

* un **rappel d'envoi RH** signalant l'échéance imminente ;
* un **rappel de validation des interventions des renforts** invitant à valider ou annuler les heures saisies par les
  renforts avant le verrouillage.

### Effets de l'envoi d'une période RH

Lorsqu'un administrateur marque une période comme **Envoyée** :

1. Tous les événements non encore verrouillés antérieurs ou égaux à la date de fin de période (et disposant d'un
   intervenant) sont **rattachés et verrouillés** sur cette période.
2. Les événements nécessitant une validation gestionnaire (notamment les interventions de renforts) qui n'ont pas été
   validés sont **automatiquement annulés**.
3. Les événements verrouillés ne peuvent plus être modifiés ni supprimés, ce qui fige l'état transmis en paie.

En cas d'erreur nécessitant une correction a posteriori, un administrateur peut **déverrouiller** la période (en la
repassant en non envoyée).

### Calcul des montants

Les montants présentés dans les services faits et le bilan financier sont calculés à partir :

* des **taux horaires** définis par catégorie d'événement (avec historique de validité par dates de début et de fin) ;
* du **coefficient de charges** paramétré dans l'application (également historisé par période de validité afin que les
  calculs passés restent justes en cas d'évolution du taux).

## Consultation des bilans et suivis

L'entrée **Bilans** est accessible depuis le menu utilisateur (en haut à droite) pour les gestionnaires et les
administrateurs.

![Écran des bilans et suivis d'activité](images/bilans-activite.png)

### Suivis accessibles aux gestionnaires et administrateurs

* **Suivi d'activité — Bénéficiaires** : récapitulatif des événements et volumes horaires par bénéficiaire, filtrable
  par période, type d'événement, campus, profil et typologie de handicap, avec export tableur.
* **Suivi d'activité — Intervenants** : récapitulatif des événements et volumes horaires par intervenant, filtrable par
  période, type d'événement et campus, avec export tableur.

### Bilans réservés aux administrateurs

* **Services faits (RH)** : consultation par période RH envoyée de l'état complet des heures (événements +
  interventions au forfait), taux horaires et montants chargés, avec **export CSV et édition PDF** destinés au service
  paie.
* **Bilan financier d'aide humaine** : synthèse financière consolidée par intervenant et par période RH sur un
  intervalle
  de dates (filtrable par profil bénéficiaire), exportable au format **CSV**.
* **Bilan d'activité du service** : génération **asynchrone** d'un fichier **CSV** consolidant les bénéficiaires et
  leurs aménagements/activités sur une période donnée, filtrable par gestionnaires, profils, composantes et formations.
  Une colonne **Boursier** (*oui* / *non*) y est incluse lorsque l'établissement a activé la visibilité du témoin
  boursier pour le rôle du demandeur (`BOURSIER_ROLE`, cf.
  [Connecteurs](../backend/connecteurs.md#données-récupérées)). Les bilans générés sont conservés dans une liste
  téléchargeable (et supprimables par leur demandeur).

## Récapitulatif des exports disponibles

| Export / Bilan                                                               | Accès                    | Formats        | Remarques                                                                       |
|------------------------------------------------------------------------------|--------------------------|----------------|---------------------------------------------------------------------------------|
| **Services faits RH** (par période)                                          | Administrateur           | CSV, PDF       | Disponible une fois la période RH envoyée                                       |
| **Services faits personnels**                                                | Intervenant, Renfort     | Écran (détail) | Onglets *En cours* et *Historique*                                              |
| **Bilan financier d'aide humaine**                                           | Administrateur           | CSV            | Filtrable par période et profil bénéficiaire                                    |
| **Bilan d'activité du service**                                              | Administrateur           | CSV            | Génération asynchrone, filtres multicritères                                    |
| **Suivi d'activité bénéficiaires / intervenants**                            | Gestionnaire, Admin      | Tableau / CSV  | Filtrable par période, campus, type, profil                                     |
| **Exports des listes** (bénéficiaires, aménagements, demandes, intervenants) | Selon droits de la liste | CSV            | Respecte les filtres actifs et (pour bénéficiaires) les colonnes personnalisées |

---

[← 4. Intervenants, planning et espaces personnels](intervenants-et-planning.md) · [Sommaire](README.md#sommaire) · [6. Administration et référentiels →](administration.md)

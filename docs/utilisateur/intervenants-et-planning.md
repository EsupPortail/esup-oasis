# Intervenants, planning et espaces personnels

Oasis permet de gérer l'équipe des intervenants (prise de notes, tutorat, secrétariat d'examen, interprétariat,
renforts étudiants, etc.), de planifier leurs interventions auprès des bénéficiaires et d'offrir aux étudiants et
intervenants un espace de suivi personnalisé.

## Gestion des intervenants

Accessible aux planificateurs via **Intervenants** :

* **Liste filtrable** : recherche par nom, campus, compétences, catégories d'événements ou statut (actif / archivé),
  avec export tableur.
* **Création d'un intervenant** : recherche de l'utilisateur dans l'annuaire et création de sa fiche. Un courriel de
  bienvenue lui est envoyé automatiquement et ses éventuelles données de scolarité sont récupérées.
* **Fiche intervenant** (volet latéral) composée de 5 onglets :
    1. **Informations** : coordonnées institutionnelles et personnelles.
    2. **Campus** : sites sur lesquels l'intervenant peut intervenir.
    3. **Catégories** : types d'événements que l'intervenant est habilité à assurer (l'attribution de la catégorie
       *Renfort* associée à un bureau/service confère le rôle *Renfort*).
    4. **Compétences** : compétences spécifiques (langues, LSF, disciplines, outils, etc.).
    5. **Validité** : dates de début et de fin d'intervention (un intervenant dont la date de fin est dépassée est
       considéré comme **archivé**).
* **Recherche d'intervenant disponible** : depuis la planification d'un événement, un outil de recherche permet
  d'identifier les intervenants compatibles (campus, catégorie, compétences) et disponibles sur le créneau.

## Planning des interventions

Accessible via **Planning › Planning des interventions** :

* **Modes d'affichage** :
    * **Vue calendrier** : Mois, Semaine, 5 jours ou Jour, avec réglage de la densité d'affichage et indicateur visuel
      de
      progression de l'affectation des intervenants.
    * **Vue liste** : tableau paginé des événements sur la période sélectionnée.
* **Panneau latéral de filtres** : mini-calendrier de navigation, filtres favoris (planificateurs), statut
  d'affectation (affecté / non affecté), événements annulés, campus, catégories d'événements, gestionnaire,
  bénéficiaire ou intervenant.

![Planning des interventions en vue calendrier](images/planning-calendrier.png)

### Créer ou modifier un événement

La fenêtre d'événement est organisée en trois onglets :

1. **Informations** : libellé, catégorie d'événement, date et horaires, campus et salle, temps de préparation et temps
   supplémentaire éventuels, participants (**bénéficiaires**, **intervenant** principal, **suppléants** et
   **enseignants**).
2. **Aménagements d'examens** : sélection des équipements nécessaires (ordinateur, logiciel spécifique, etc.).
3. **Paiement** : aperçu des informations de tarification (catégorie, taux horaire, durée prise en compte, coût).

![Modale de création et édition d'un événement](images/evenement-modale.png)

Règles métier importantes :

* **Non-chevauchement** : un même intervenant ne peut pas être affecté à deux événements simultanés.
* **Duplication et récurrence** : un événement existant peut être dupliqué sur plusieurs dates (création en série de
  créneaux récurrents).
* **Annulation** : un événement peut être annulé (conservé dans l'historique mais exclu de la mise en paiement).
* **Verrouillage RH** : dès qu'un événement est inclus dans une période RH envoyée, il n'est plus modifiable ni
  supprimable (sauf déverrouillage de la période par un administrateur).

### Événements sans bénéficiaire

Une alerte sur le tableau de bord (et un écran dédié) signale les événements planifiés qui ne comportent aucun
bénéficiaire afin de les corriger ou les annuler avant la clôture de la période RH.

## Interventions au forfait

Certaines interventions ne correspondent pas à des créneaux horaires fixes sur le planning (par exemple la **prise de
notes** transmise au forfait). Elles se gèrent depuis **Planning › Interventions au forfait** :

* Association d'un intervenant, d'une période RH, d'une catégorie d'événement de type *forfait*, d'un volume d'heures et
  d'un ou plusieurs bénéficiaires.
* **Saisie unitaire** ou **saisie en masse** pour enregistrer rapidement plusieurs lignes sur une même période.
* **Date butoir** : la saisie et la modification du volume d'heures ne sont possibles que tant que la période RH n'est
  pas envoyée et que sa date butoir n'est pas dépassée (seule la liste des bénéficiaires reste ajustable ensuite).

![Gestion des interventions au forfait](images/interventions-forfait.png)

## Interventions des renforts

Les étudiants en rôle **Renfort** saisissent leurs propres heures d'appui au service depuis **Planning › Vos
interventions (renfort)**.

Ces interventions appartiennent à une catégorie soumise à validation :

* Les gestionnaires et administrateurs disposent de l'écran **Planning › Validation des interventions des renforts**
  (également signalé dans le centre de notifications) pour les valider ou les annuler.
* **Attention à la clôture RH** : toute intervention de renfort non validée au moment de l'envoi de la période RH est
  **automatiquement annulée** et n'est pas transmise en paie. Un courriel de rappel est envoyé aux gestionnaires 4 jours
  avant la date butoir.

## Espaces personnels (Bénéficiaire et Intervenant)

### Mon profil

Accessible depuis le menu utilisateur (*Mon profil*) pour les bénéficiaires, intervenants et renforts :

* **Pour vous contacter** : mise à jour du téléphone et de l'adresse électronique personnelle.
* **Votre contact au service** *(bénéficiaire)* : coordonnées du gestionnaire référent.
* **Campus et compétences** *(intervenant)* : consultation/ajustement des campus et compétences.
* **Préférences de notification** : choix des courriels de rappel souhaités (récapitulatif hebdomadaire des
  interventions à venir, rappel la veille, l'avant-veille ou notification immédiate).
* **Synchronisation des événements** *(si configurée par l'établissement)* : accès au service externe de
  synchronisation d'agenda (lien vers le service et mode d'emploi dédié).

### Services faits côté intervenant

Depuis le menu **Services faits**, chaque intervenant (et renfort) consulte :

* l'onglet **En cours** : liste des événements et interventions au forfait rattachés à la période RH active ;
* l'onglet **Historique** : ensemble des relevés de services faits déjà transmis à la RH, avec montant brut indicatif
  et détail ligne par ligne.

![Consultation des services faits côté intervenant](images/intervenant-services-faits.png)

---

[← 3. Bénéficiaires, aménagements et décisions d'établissement](beneficiaires-et-amenagements.md) · [Sommaire](README.md#sommaire) · [5. Périodes RH, services faits et bilans →](rh-et-bilans.md)

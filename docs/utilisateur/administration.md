# Administration et référentiels

L'écran **Administration** est réservé aux utilisateurs disposant du rôle **Administrateur** (accessible depuis le menu
utilisateur en haut à droite). Il regroupe la gestion des comptes, des référentiels métier, des campagnes, des
périodes RH et des paramètres de l'application, organisés en 6 rubriques.

![Page d'administration](images/administration-accueil.png)

## 1. Utilisateurs

* **Utilisateurs** : gestion des comptes disposant de rôles d'équipe (administrateurs, destinataires techniques,
  gestionnaires, renforts) et de leur rattachement aux bureaux/services.
* **Bureaux / Services** : liste des bureaux ou antennes du service d'accompagnement auxquels sont rattachés les
  gestionnaires et renforts.
* **Référents** : association des **référents de composante** aux composantes (UFR, instituts, écoles) dont ils peuvent
  consulter les aménagements.

## 2. Demandes

*(Rubrique affichée uniquement lorsque le module de demandes est activé.)*

* **Campagnes de demandes** : gestion des types de demandes actifs (options *accompagnement optionnel* et *visibilité
  limitée*) et création/planification des campagnes (dates d'ouverture et de fermeture, année cible, date d'archivage
  automatique des dossiers non finalisés, commission associée et date de commission). Un onglet *Toutes les campagnes*
  permet de consulter l'ensemble des campagnes passées et à venir.
  > La création de nouveaux types de demandes et la modification de la structure des questions se font côté base de
  > données ; voir [Questionnaires des demandes](../backend/questionnaires.md).
* **Commissions** : création des commissions d'instruction et gestion de leurs membres, avec attribution fine des droits
  par membre (*valider la conformité* et/ou *attribuer un profil*).
* **Chartes** : rédaction et gestion des chartes associées aux profils bénéficiaires (que les étudiants doivent valider
  avant finalisation de leur demande).
* **Référentiels sportifs** :
    * *Disciplines sportives* ;
    * *Sportifs de haut niveau* (import/gestion de la liste des numéros PSQS permettant la validation automatique du
      profil) ;
    * *Clubs sportifs* (témoins *centre de formation* et *professionnel*).
* **Référentiels artistiques** :
    * *Disciplines artistiques* ;
    * *Établissements d'enseignement artistique*.

## 3. Bénéficiaires

* **Profils** : gestion des profils bénéficiaires (handicap permanent, incapacité temporaire, sportif de haut/bon
  niveau, artiste, etc.) et de leurs options :
    * *Avec typologie* : active la saisie des typologies de handicap sur le dossier ;
    * *Avis médical requis pour éditer la décision d'établissement* (pour les profils handicap) : rend obligatoire la
      saisie de la date d'avis du médecin avant édition ou envoi en signature de la décision (cf.
      [Décision d'aménagements](../backend/decision.md)) ;
    * *Chartes associées* au profil.
* **Typologies de handicap** : référentiel des typologies proposées sur les dossiers bénéficiaires et dans les
  questionnaires.
* **Aménagements** : gestion des catégories et des types d'aménagements. Chaque type porte des témoins indiquant son
  rattachement aux domaines (*pédagogique*, *examens*, *aide humaine*) ainsi que le témoin **Décision** précisant s'il
  doit apparaître sur la décision d'établissement.
* **Aménagements : Suivi de mise en place** : référentiel des statuts de suivi (ex. *En cours*, *Mis en place*, etc.).
* **Tags** : gestion des catégories de tags et des étiquettes utilisables sur les fiches bénéficiaires.

## 4. Intervenants

* **Compétences** : référentiel des compétences associables aux intervenants (utilisé pour le filtrage et la recherche
  d'intervenants lors de la planification).

## 5. Planification & RH

* **Catégories d'événements** : gestion des types d'événements (libellé, couleur calendrier, visibilité par défaut,
  soumis à validation gestionnaire, type *forfait*) et de leurs **taux horaires** datés (dates de début et de fin de
  validité).
* **Campus** : liste des sites/campus utilisés pour les intervenants et la planification.
* **Équipements** : référentiel des équipements d'examens associables aux événements.
* **Périodes RH** : création et gestion des périodes RH (bornes, date butoir, envoi/verrouillage et déverrouillage —
  cf. [Périodes RH, services faits et bilans](rh-et-bilans.md)).

## 6. Paramètres de l'application

* **Paramètres** : gestion des paramètres technico-fonctionnels historisés (expéditeur des courriels, nom du service,
  fréquences de rappels et de mise à jour des inscriptions, coefficient de charges, signataires et image de signature
  des décisions, etc.). Chaque valeur est datée : il est recommandé de clore la valeur précédente avec une date de fin
  plutôt que de l'écraser afin de préserver l'historique. Pour le détail de chaque clé, voir
  [Paramétrage technico-fonctionnel](../backend/parametrage.md).
* **Menus** : personnalisation des libellés affichés dans la barre de navigation principale (avec aperçu en direct),
  pour adapter la terminologie aux usages de l'établissement.
* **Signature électronique** *(affiché uniquement si un parapheur électronique est configuré)* : consultation du
  parapheur actif, de la fréquence de suivi automatique et paramétrage des **circuits de signature par composante**
  (cf. [Connecteurs — Signature électronique](../backend/connecteurs.md#signature-électronique)).

---

[← 5. Périodes RH, services faits et bilans](rh-et-bilans.md) · [Sommaire](README.md#sommaire)

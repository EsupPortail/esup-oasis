# Rôles et habilitations

L'accès aux écrans et aux actions dans Oasis est déterminé par le ou les rôles associés à chaque compte utilisateur. Un
même utilisateur peut cumuler plusieurs rôles (par exemple être à la fois bénéficiaire et intervenant, ou gestionnaire
et
membre de commission).

Les rôles sont calculés automatiquement à partir des affectations de l'utilisateur (administration, rattachement à un
service, commission, composante, dossier bénéficiaire, fiche intervenant) et recalculés périodiquement par le serveur.

## Présentation des rôles

### Équipe du service d'accompagnement

* **Administrateur (`ROLE_ADMIN`)** : dispose de l'ensemble des droits d'un gestionnaire, auxquels s'ajoutent
  l'administration des référentiels, la gestion des utilisateurs et des rôles, la création et la clôture des périodes
  RH, l'édition/envoi des décisions d'établissement, l'accès aux bilans administratifs (services faits, bilan financier,
  bilan d'activité) et la configuration des paramètres applicatifs.
    * Une option **Destinataire technique (`ROLE_ADMIN_TECHNIQUE`)** peut être activée sur un compte administrateur afin
      qu'il reçoive les courriels d'erreurs techniques et les rapports de traitements planifiés.
* **Gestionnaire / Chargé·e d'accompagnement (`ROLE_GESTIONNAIRE`)** : assure le suivi complet des demandes et des
  bénéficiaires (profils, typologies de handicap, avis santé/ESE, entretiens, aménagements, tags, pièces jointes),
  valide les décisions d'établissement avant édition, planifie les interventions, valide les interventions des renforts
  et consulte les suivis d'activité.
* **Renfort (`ROLE_RENFORT`)** : étudiant recruté en appui du service (intervenant actif sur la catégorie *Renfort* et
  rattaché à un service). Il participe à la planification des événements, à la saisie des interventions au forfait, à la
  gestion des aménagements du domaine **Aides humaines** et à la pré-instruction des demandes qui ne sont pas marquées
  en **visibilité limitée**. Il n'a pas accès aux profils bénéficiaires, aux données sensibles, aux bilans ni
  à l'administration.

> Administrateurs, gestionnaires et renforts partagent le périmètre de **Planificateur (`ROLE_PLANIFICATEUR`)** pour la
> gestion quotidienne du planning et des intervenants.

### Acteurs de l'établissement

* **Membre de commission (`ROLE_MEMBRE_COMMISSION`)** : accède uniquement aux demandes rattachées aux campagnes de sa
  ou ses commissions. Selon les droits attribués dans la commission, il peut :
    * consulter les dossiers et passer une demande en attente de commission ;
    * **valider la conformité** d'une demande (*Conforme* / *Non conforme*) ;
    * **attribuer un profil** ou **refuser** une demande.
* **Référent·e composante (`ROLE_REFERENT_COMPOSANTE`)** : rattaché à une ou plusieurs composantes, il consulte en
  lecture seule la liste des étudiants inscrits dans ses composantes et leurs aménagements.

### Étudiants et intervenants

* **Demandeur (`ROLE_DEMANDEUR`)** : tout étudiant authentifié lorsque le module de demandes est activé. Il peut
  déposer une demande sur les campagnes ouvertes, compléter son dossier si besoin, suivre son avancement et valider ses
  chartes.
* **Bénéficiaire (`ROLE_BENEFICIAIRE`)** : étudiant disposant d'au moins un profil bénéficiaire. Il accède à son
  planning d'interventions, à ses préférences de notification et à la synchronisation d'agenda (si activée).
* **Intervenant (`ROLE_INTERVENANT`)** : personne assurant des interventions (prise de notes, tutorat, secrétariat
  d'examen, etc.). Elle consulte son planning, ses interventions au forfait, son profil (campus, compétences,
  notifications) et ses relevés de services faits.

## Matrice synthétique des droits

| Fonctionnalité                                            | Admin         | Gestionnaire                 | Renfort                    | Membre commission                         | Référent composante       | Intervenant                        | Bénéficiaire           | Demandeur |
|-----------------------------------------------------------|---------------|------------------------------|----------------------------|-------------------------------------------|---------------------------|------------------------------------|------------------------|-----------|
| **Demandes** : déposer et suivre ses propres demandes     | —             | —                            | —                          | —                                         | —                         | —                                  | Oui*                   | Oui*      |
| **Demandes** : instruire (conformité)                     | Oui           | Oui                          | Hors visibilité limitée    | Selon droits commission                   | —                         | —                                  | —                      | —         |
| **Demandes** : attribuer profil / valider / refuser       | Oui           | Oui                          | Non                        | Attribuer profil / Refuser (selon droits) | —                         | —                                  | —                      | —         |
| **Bénéficiaires** : liste et fiche complète               | Oui           | Oui                          | Non                        | Demandes de sa commission                 | —                         | Bénéficiaires de ses interventions | Son propre dossier     | —         |
| **Aménagements** : consultation et gestion                | Tous domaines | Tous domaines                | Aides humaines uniquement  | —                                         | Lecture (ses composantes) | —                                  | —                      | —         |
| **Décision d'établissement** : validation                 | Oui           | Oui                          | Non                        | —                                         | —                         | —                                  | —                      | —         |
| **Décision d'établissement** : édition / envoi            | Oui           | Non (sauf circuit parapheur) | Non                        | —                                         | —                         | —                                  | —                      | —         |
| **Intervenants** : gestion des fiches                     | Oui           | Oui                          | Oui                        | —                                         | —                         | Son profil                         | —                      | —         |
| **Planning** : créer / modifier / affecter des événements | Oui           | Oui                          | Oui                        | —                                         | —                         | Lecture (son planning)             | Lecture (son planning) | —         |
| **Interventions au forfait** : saisie                     | Oui           | Oui                          | Oui                        | —                                         | —                         | Lecture (ses forfaits)             | —                      | —         |
| **Interventions renfort** : saisie / validation           | Validation    | Validation                   | Saisie (ses interventions) | —                                         | —                         | —                                  | —                      | —         |
| **Services faits** : consultation / export                | Tous (RH)     | —                            | Ses services faits         | —                                         | —                         | Ses services faits                 | —                      | —         |
| **Suivi d'activité** (bénéficiaires / intervenants)       | Oui           | Oui                          | Non                        | —                                         | —                         | —                                  | —                      | —         |
| **Bilans** (financier, activité CSV)                      | Oui           | —                            | Non                        | —                                         | —                         | —                                  | —                      | —         |
| **Administration et périodes RH**                         | Oui           | Non                          | Non                        | —                                         | —                         | —                                  | —                      | —         |

*\* Lorsque le module de demandes est activé (`REACT_APP_GERER_DEMANDES`).*

## Menus affichés par rôle

Les intitulés du menu principal sont personnalisables par l'administrateur (cf.
[Administration — Menus](administration.md#6-paramètres-de-lapplication)). Par défaut, la barre de navigation présente :

* **Administrateur / Gestionnaire** : *Demandeurs* (si activé), *Bénéficiaires* (sous-menu : *Bénéficiaires*,
  *Aménagements par bénéf.*, *Aménagements*), *Intervenants*, *Planning* (sous-menu : *Planning des interventions*,
  *Interventions au forfait*, *Validation des interventions des renforts*). Accès à *Bilans* et *Administration* (Admin
  uniquement) depuis le menu utilisateur.
* **Renfort** : *Demandeurs* (si activé), *Bénéficiaires* (accès direct aux aménagements), *Intervenants*, *Planning*
  (sous-menu : *Planning des interventions*, *Interventions au forfait*, *Vos interventions (renfort)*).
* **Membre de commission** : *Demandes*.
* **Référent·e composante** : *Aménagements*.
* **Intervenant** : *Planning*, *Services faits* (et *Mon profil* dans le menu utilisateur).
* **Bénéficiaire** : *Planning*, *Demandes* (si activé, et *Mon profil* dans le menu utilisateur).
* **Demandeur** : *Demandes*.

## Changement d'identité (impersonation)

En environnement de test ou de pré-production (fonctionnalité désactivée en production), un administrateur peut prendre
temporairement l'identité d'un autre utilisateur afin de vérifier ce qu'il voit à l'écran. Un bouton **Récupérer mon
identité** apparaît alors dans le menu utilisateur pour revenir à sa session initiale.

---

[← Accueil](README.md) · [Sommaire](README.md#sommaire) · [2. Gestion des demandes d'accompagnement →](demandes.md)

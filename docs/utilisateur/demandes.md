# Gestion des demandes d'accompagnement

Le module de demandes permet aux étudiants de déposer en ligne leur demande de statut et/ou d'accompagnement, puis aux
équipes (gestionnaires, renforts et membres de commission) de l'instruire jusqu'à la création automatique du dossier
bénéficiaire.

> Ce module est optionnel : il peut être masqué si votre établissement ne gère pas les demandes dans Oasis (cf.
> `REACT_APP_GERER_DEMANDES` dans la [configuration frontend](../frontend/variables.md)).
> La structure des questionnaires est paramétrée côté serveur
> (cf. [Questionnaires des demandes](../backend/questionnaires.md)).

## Parcours côté étudiant (demandeur)

### Déposer une demande

Depuis la page **Demandes** :

1. L'étudiant consulte la présentation du service (et le lien éventuel vers le site du service) ainsi que ses demandes
   en cours ou passées.
2. En cliquant sur **Déposer une nouvelle demande**, il choisit parmi les **campagnes actuellement ouvertes**
   (par exemple : demande handicap, sportif de haut ou bon niveau, artiste confirmé, etc.).
3. Il complète un **questionnaire multi-étapes** adapté au type de demande :
    * Les réponses à certaines questions sont **conservées d'une campagne à l'autre** pour éviter les ressaisies lors
      d'un renouvellement.
    * Des questions conditionnelles peuvent apparaître selon les réponses choisies (par exemple si l'étudiant souhaite
      bénéficier d'un accompagnement ou uniquement d'un statut).
    * Les questions de type pièce justificative permettent le **téléversement de plusieurs fichiers** (analysés par
      antivirus avant enregistrement).
    * Un bouton **Besoin d'aide** permet de contacter directement le service par courriel.
4. À la dernière étape, la validation du questionnaire dépose la demande (passage à l'état *Réceptionnée*) et
   déclenche un courriel de confirmation.

![Questionnaire de demande côté étudiant](images/demande-etudiant-saisie.png)

### Suivre sa demande et valider les chartes

Depuis le détail d'une demande, l'étudiant visualise une **barre d'avancement** indiquant l'étape actuelle :

* Si la demande est marquée **Non conforme**, l'étudiant reçoit un courriel précisant le motif et peut **revenir
  modifier ses réponses ou pièces justificatives** avant de la soumettre de nouveau.
* Si le profil attribué requiert la signature d'une ou plusieurs **chartes** (état *Attente validation charte*),
  l'étudiant les consulte et les valide directement depuis l'écran d'avancement.

## Instruction côté service et commissions

### Vue globale des demandeurs / demandes

Accessible via **Demandeurs** (planificateurs) ou **Demandes** (membres de commission) :

* Tableau paginé et filtrable (par campagne, type de demande, état, nom/prénom, gestionnaire, etc.) avec possibilité
  d'enregistrer des **filtres favoris**.
* Un gestionnaire ou un renfort peut **créer une demande pour le compte d'un étudiant** si celui-ci n'est pas en mesure
  de la saisir lui-même.
* Une **visite guidée** interactive peut être lancée depuis l'écran (si activée dans la configuration).
* **Confidentialité (visibilité limitée)** : les types de demandes marqués en *visibilité limitée* (données médicales
  sensibles liées au handicap, par exemple) ne sont visibles que par les administrateurs et gestionnaires ; les renforts
  n'y ont pas accès.

### Dossier d'instruction d'une demande

L'ouverture d'une demande affiche :

* Une **barre d'avancement fixe** (*Saisie* → *Conformité* → *Profil* → *Charte(s)* → *Accompagnement*) regroupant les
  actions disponibles selon l'état courant et les droits de l'utilisateur, ainsi que les motifs éventuels de
  non-conformité ou de mise en attente de commission.
* Des **onglets détaillés** :
    * **Identité** : informations de l'étudiant et commentaire interne sur la demande.
    * **Étapes du questionnaire** : un onglet par étape, avec un bouton **Éditer le questionnaire** pour les
      utilisateurs
      autorisés.
    * **Pièces justificatives** : ensemble des fichiers déposés.
    * **Historique des actions** : journal chronologique de tous les changements d'état, de leurs auteurs et
      commentaires.

![Dossier d'instruction d'une demande](images/demande-instruction.png)

## Cycle de vie d'une demande

```mermaid
stateDiagram-v2
    [*] --> EN_COURS: Création de la demande
    EN_COURS --> RECEPTIONNEE: Dépôt par l'étudiant
    RECEPTIONNEE --> PROFIL_VALIDE: Auto si n° PSQS valide (SHN)
    RECEPTIONNEE --> NON_CONFORME: Dossier incomplet
    NON_CONFORME --> RECEPTIONNEE: Redépôt après correction
    RECEPTIONNEE --> CONFORME: Dossier conforme
    CONFORME --> PROFIL_VALIDE: Auto si profil unique sans commission
    CONFORME --> ATTENTE_COMMISSION: Passage en commission
    CONFORME --> PROFIL_VALIDE: Attribution de profil
    ATTENTE_COMMISSION --> PROFIL_VALIDE: Attribution de profil
    CONFORME --> REFUSEE: Refus
    ATTENTE_COMMISSION --> REFUSEE: Refus
    PROFIL_VALIDE --> ATTENTE_VALIDATION_CHARTE: Auto si chartes associées au profil
    ATTENTE_VALIDATION_CHARTE --> ATTENTE_VALIDATION_ACCOMPAGNEMENT: Toutes les chartes validées
    PROFIL_VALIDE --> ATTENTE_VALIDATION_ACCOMPAGNEMENT: Auto si accompagnement demandé
    PROFIL_VALIDE --> VALIDEE: Auto si accompagnement optionnel non demandé
    ATTENTE_VALIDATION_ACCOMPAGNEMENT --> VALIDEE: Validation finale (gestionnaire)
    EN_COURS --> REFUSEE: Auto après date d'archivage campagne
    NON_CONFORME --> REFUSEE: Auto après date d'archivage campagne
    VALIDEE --> [*]: Création automatique du bénéficiaire
    REFUSEE --> [*]
```

### Détail des états, acteurs et courriels automatiques

| État                                  | Signification                                      | Qui peut déclencher l'étape suivante                                              | Automatismes et courriels                                                                                                                                                                                        |
|---------------------------------------|----------------------------------------------------|-----------------------------------------------------------------------------------|------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| **En cours**                          | Brouillon en cours de saisie par l'étudiant        | Demandeur, gestionnaire, renfort                                                  | Passe automatiquement à *Refusée* après la date d'archivage de la campagne si non déposée                                                                                                                        |
| **Réceptionnée**                      | Demande déposée                                    | Gestionnaire, renfort (hors visibilité limitée), membre commission (*conformité*) | Courriel de confirmation de réception. Si un n° PSQS de sportif de haut niveau valide est saisi, passage automatique à *Profil validé*                                                                           |
| **Non conforme**                      | Dossier incomplet ou pièce manquante               | Demandeur (redépôt), gestionnaire, renfort                                        | Courriel informant l'étudiant des compléments attendus. Passage auto à *Refusée* après date d'archivage                                                                                                          |
| **Conforme**                          | Dossier complet, prêt pour décision sur le profil  | Gestionnaire, membre commission (*attribution profil*)                            | Si le type de demande ne porte qu'un profil et aucune commission, passage automatique à *Profil validé*                                                                                                          |
| **Attente commission**                | Dossier inscrit à l'ordre du jour d'une commission | Gestionnaire, membre commission (*attribution profil*)                            | —                                                                                                                                                                                                                |
| **Profil validé**                     | Profil bénéficiaire attribué (état transitoire)    | Traitement automatique                                                            | Branche automatiquement vers *Attente validation charte*, *Attente validation accompagnement* ou *Validée*                                                                                                       |
| **Attente validation charte**         | L'étudiant doit valider une ou plusieurs chartes   | Demandeur                                                                         | Courriel invitant à valider les chartes. Dès validation de toutes les chartes, passage auto à *Attente validation accompagnement*                                                                                |
| **Attente validation accompagnement** | En attente de prise de contact / entretien         | Gestionnaire / Administrateur                                                     | Courriel invitant l'étudiant à prendre contact avec le service                                                                                                                                                   |
| **Validée**                           | Demande aboutie                                    | État final                                                                        | **Création automatique du dossier bénéficiaire** (profil, typologies de handicap, dates de validité selon l'année cible, report des coordonnées personnelles et du contact d'urgence) + courriel de confirmation |
| **Refusée**                           | Demande rejetée ou archivée sans suite             | État final                                                                        | Courriel de notification de refus                                                                                                                                                                                |

Pour personnaliser les modèles de courriels associés aux demandes, consultez la documentation
[Emails](../backend/emails.md).

---

[← 1. Rôles et habilitations](roles-et-habilitations.md) · [Sommaire](README.md#sommaire) · [3. Bénéficiaires, aménagements et décisions d'établissement →](beneficiaires-et-amenagements.md)

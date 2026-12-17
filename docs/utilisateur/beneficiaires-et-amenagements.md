# Bénéficiaires, aménagements et décisions d'établissement

Ce module constitue le cœur du suivi quotidien des étudiants accompagnés : gestion du dossier individuel, mise en place
des aménagements, suivi des avis médicaux et des entretiens, et production de la décision d'établissement.

## Liste globale des bénéficiaires

Accessible aux gestionnaires et administrateurs via **Bénéficiaires › Bénéficiaires** :

* **Filtres avancés** : nom/prénom, profil bénéficiaire, date ou période de validité du profil, gestionnaire référent,
  accompagnement souhaité ou non, composante, formation, tags, état de l'avis santé/ESE, état de la décision
  d'établissement. Les filtres sélectionnés sont conservés en session durant la navigation.
* **Personnalisation des colonnes** : il est possible d'afficher, masquer et réordonner les colonnes du tableau, y
  compris les éventuelles **données de scolarité complémentaires** configurées par l'établissement.
* **Export tableur** : export au format CSV des résultats filtrés, reprenant les colonnes sélectionnées.
* **Création manuelle** : un bouton permet de créer directement un bénéficiaire (en recherchant l'étudiant dans
  l'annuaire) sans passer par le module de demandes.

![Liste des bénéficiaires](images/beneficiaires-liste.png)

## Fiche individuelle d'un bénéficiaire

L'en-tête de la fiche affiche l'identité de l'étudiant, son gestionnaire référent et ses **tags** (étiquettes
catégorisées permettant d'organiser et filtrer les dossiers). Le dossier est structuré en plusieurs onglets :

![Fiche individuelle d'un bénéficiaire](images/beneficiaire-fiche.png)

### 1. Identité

* **Coordonnées et informations personnelles** : coordonnées institutionnelles issues du SI de scolarité, coordonnées
  personnelles (téléphone, e-mail personnel) et contact d'urgence.
* **Scolarité** : régime d'inscription, **témoin boursier** (*Oui* / *Non*, affiché uniquement si activé par
  l'établissement pour le rôle de l'utilisateur via `BOURSIER_ROLE`) et inscriptions universitaires synchronisées
  automatiquement avec le SI de scolarité (avec le **niveau d'études** à côté de chaque formation en cours ou historisée
  lorsqu'il est fourni). En cas d'**inscriptions multiples**, l'inscription principale est mise en évidence. Des données
  de scolarité complémentaires peuvent également être affichées selon le paramétrage de l'établissement.
* **Suivi par le service** : gestionnaire référent, numéro d'anonymat (8 chiffres) et gestion des **profils** attribués
  (un étudiant peut cumuler plusieurs profils datés, avec pour les profils handicap les **typologies de handicap**
  associées) ainsi que les chartes validées.

### 2. Demandes

Historique de toutes les demandes d'accompagnement déposées par l'étudiant (affiché uniquement si le module de demandes
est activé).

### 3. Aménagements (pédagogiques, examens, aides humaines)

Les aménagements sont répartis en trois onglets correspondant aux domaines configurés :

* **Aménagements pédagogiques**
* **Aménagements d'examens**
* **Aides humaines** *(seul domaine accessible aux renforts)*

Pour chaque aménagement ajouté au dossier, le gestionnaire renseigne :

* le **type d'aménagement** (classé par catégorie) ;
* la **période d'application** : semestre 1, semestre 2 et/ou dates de début et de fin ;
* l'**état de suivi de mise en place** (référentiel paramétrable) ;
* un **commentaire** libre.

### 4. Décision d'établissement

Cet onglet (dont l'intitulé peut être personnalisé par l'établissement) regroupe les aménagements ayant vocation à
figurer sur la décision officielle de l'année universitaire en cours, et pilote sa génération et son envoi (voir la
section dédiée ci-dessous).

### 5. Avis santé / ESE

Permet d'enregistrer les avis médicaux ou avis de l'équipe de suivi éducatif (libellé, dates de début et de fin,
commentaire et fichier joint).

L'état de l'avis santé du bénéficiaire est calculé automatiquement chaque jour :

* **En cours** : au moins un avis actif avec justificatif déposé ;
* **En attente** : avis déclaré sans fichier joint ;
* **Aucun** : aucun avis en cours de validité.

### 6. Synthèses d'entretiens

Historique des entretiens réalisés avec l'étudiant : date, gestionnaire, commentaire de synthèse et compte-rendu PDF ou
pièce jointe associée.

### 7. Documents

Espace de stockage des pièces jointes rattachées au dossier bénéficiaire. Les décisions d'établissement éditées ou
signées y sont automatiquement archivées.

## Vues transverses des aménagements

Accessibles via **Bénéficiaires › Aménagements par bénéf.** ou **Aménagements** :

* **Vue « Par bénéficiaire »** (gestionnaires, administrateurs, référents composante) : affiche les étudiants et
  l'ensemble de leurs aménagements regroupés.
* **Vue « Par aménagement »** (gestionnaires, administrateurs, renforts) : affiche une ligne par aménagement mis en
  place. Les renforts ne voient que le domaine *Aides humaines*.
* **Filtres et export** : filtrage par domaine, catégorie, type d'aménagement, suivi de mise en place, composante,
  formation, tags, gestionnaire, nom ou état d'avis santé, avec export tableur.
* **Référents de composante** : accèdent directement à cette vue restreinte aux étudiants inscrits dans leur(s)
  composante(s), en lecture seule.

![Vue transverse des aménagements](images/amenagements-vue-globale.png)

## Décision d'établissement

La décision d'établissement est un document PDF généré par année universitaire listant les aménagements accordés à
l'étudiant. Sont inclus les aménagements dont le type porte le témoin **Décision** (ce qui permet d'inclure, selon les
choix de l'établissement, les aménagements d'examens mais aussi certains aménagements pédagogiques ou aides humaines).

### Date de l'avis médical et observations

Avant validation ou édition, le gestionnaire peut saisir directement sur la décision :

* des **observations particulières** (imprimées après la liste des aménagements) ;
* la **date de l'avis du médecin** (une suggestion grisée reprend le début de l'avis santé en cours pour faciliter la
  vérification). Si au moins un profil handicap actif du bénéficiaire active l'option *Avis médical requis*, cette date
  est **obligatoire** avant toute édition ou envoi en signature.

> Pour les détails de personnalisation du gabarit et de cette option,
> voir [Décision d'aménagements](../backend/decision.md).

![Onglet Décision d'établissement](images/beneficiaire-decision.png)

### Cycle de vie (édition classique ou signature électronique)

Deux modes d'émission coexistent selon que l'établissement a configuré un **parapheur électronique** pour la composante
de l'étudiant ou non :

```mermaid
stateDiagram-v2
    [*] --> ATTENTE_VALIDATION_CAS: Aménagement ou avis actif
    ATTENTE_VALIDATION_CAS --> VALIDE: Validation par le gestionnaire
    VALIDE --> EDITION_DEMANDEE: Demande d'édition par l'admin (sans parapheur)
    EDITION_DEMANDEE --> EDITE: Génération PDF, archivage et envoi par mail
    VALIDE --> EN_SIGNATURE: Envoi au parapheur électronique
    EN_SIGNATURE --> EDITE: Document signé (récupération auto ou manuelle)
    EN_SIGNATURE --> REFUSEE: Document refusé ou expiré dans le parapheur
    REFUSEE --> ATTENTE_VALIDATION_CAS: Reprise par le gestionnaire
    EDITE --> ATTENTE_VALIDATION_CAS: Modification d'un aménagement ou avis
    VALIDE --> ATTENTE_VALIDATION_CAS: Modification d'un aménagement ou avis
```

* **Mode classique (sans parapheur)** :
    1. Le gestionnaire vérifie les aménagements, renseigne si besoin la date d'avis médical et les observations, puis
       **valide la décision** (*Validée*).
    2. L'administrateur déclenche l'**édition / envoi** (*Édition demandée*) : le PDF est généré en arrière-plan,
       archivé dans l'onglet *Documents* du bénéficiaire et envoyé par courriel à l'étudiant (ainsi qu'aux éventuels
       destinataires en copie configurés).
* **Mode signature électronique (avec parapheur configuré)** :
    1. Lorsqu'un circuit de signature est associé à la composante de l'étudiant, la décision est déposée dans le
       parapheur électronique (état *En signature*).
    2. **Verrouillage du dossier** : tant que la décision est *En signature* (ou *Refusée*), les aménagements inclus
       dans
       la décision et les avis santé ne peuvent plus être modifiés afin de garantir la cohérence avec le document en
       cours
       de signature.
    3. Le suivi de l'état de signature (`En signature`, `Signée`, `Refusée`, `Expirée`, `Erreur`, `Remplacée`) est
       actualisé automatiquement à intervalle régulier et peut être vérifié à la demande via un bouton dédié.
    4. Une fois le document **signé**, le PDF signé est archivé dans les documents du bénéficiaire et transmis à
       l'étudiant (par Oasis ou par le parapheur selon la configuration). En cas de **refus**, le gestionnaire reprend
       la
       décision pour la repasser en *Attente de validation* et déverrouiller les modifications.

Toute modification ultérieure d'un aménagement inclus dans la décision ou d'un avis santé repasse automatiquement la
décision à l'état *Attente de validation* afin qu'une nouvelle version puisse être émise.

---

[← 2. Gestion des demandes d'accompagnement](demandes.md) · [Sommaire](README.md#sommaire) · [4. Intervenants, planning et espaces personnels →](intervenants-et-planning.md)

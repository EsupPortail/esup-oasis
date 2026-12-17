# Oasis — Documentation utilisateur

**Oasis** (**O**util pour l'**A**ccompagnement et le **S**uivi **I**ndividualisé des étudiants à besoins **S**
pécifiques)
est une application web permettant aux établissements d'enseignement supérieur de gérer l'accompagnement personnalisé
des étudiants à besoins spécifiques (en situation de handicap ou d'incapacité temporaire, sportifs de haut ou bon
niveau, artistes confirmés, engagés, salariés, etc.).

> **Remarque sur la personnalisation** : certains intitulés affichés dans l'interface (nom du service, libellé de la
> « Décision d'établissement », entrées du menu principal) ainsi que certaines fonctionnalités optionnelles (module de
> demandes en ligne, signature électronique par parapheur, synchronisation d'agenda, mode sombre) dépendent du
> paramétrage retenu par votre établissement. Pour la configuration technique, reportez-vous aux documentations
> [frontend](../frontend/README.md) et [backend](../backend/README.md).

## Sommaire

* [1. Rôles et habilitations](roles-et-habilitations.md)
* [2. Gestion des demandes d'accompagnement](demandes.md)
* [3. Bénéficiaires, aménagements et décisions d'établissement](beneficiaires-et-amenagements.md)
* [4. Intervenants, planning et espaces personnels](intervenants-et-planning.md)
* [5. Périodes RH, services faits et bilans](rh-et-bilans.md)
* [6. Administration et référentiels](administration.md)

## Vue d'ensemble du processus

Oasis couvre l'ensemble du cycle de vie de l'accompagnement, de la demande initiale de l'étudiant jusqu'au suivi
d'activité et à la mise en paiement des intervenants :

```mermaid
flowchart LR
    A["Demande d'accompagnement (optionnel)"] --> B["Instruction et attribution de profil"]
    B --> C["Dossier bénéficiaire et aménagements"]
    C --> D["Décision d'établissement (PDF / signature)"]
    C --> E["Planification des interventions et forfaits"]
    E --> F["Validation et clôture des périodes RH"]
    F --> G["Services faits et bilans d'activité"]
```

Les établissements qui n'utilisent pas le module de demandes en ligne peuvent créer directement leurs bénéficiaires et
gérer leurs aménagements, décisions et interventions.

## Prise en main de l'interface

### Connexion

L'accès à Oasis s'effectue depuis la page de connexion à l'aide des identifiants institutionnels de l'établissement
(authentification unique CAS / OIDC). La page d'accueil affiche, selon le paramétrage, un lien d'information sur
l'authentification et le contact du service d'accompagnement.

### Navigation et tableau de bord

Après connexion, l'utilisateur arrive sur son tableau de bord adapté à son rôle :

* **Administrateurs, gestionnaires et renforts** : vue synthétique de l'activité du service (demandes par état,
  planification du jour/de la semaine/du mois, événements non affectés ou sans bénéficiaire, avis santé en attente,
  décisions à valider ou à éditer). Les renforts visualisent également leurs trois derniers relevés de services faits.
* **Intervenants** : statistiques personnelles d'interventions et trois derniers relevés de services faits.
* **Bénéficiaires** : accès direct à leur planning d'interventions.
* **Demandeurs** : accès direct à leurs demandes d'accompagnement.
* **Membres de commission** : accès direct à la liste des demandes à instruire.
* **Référents de composante** : accès direct à la liste des aménagements de leur(s) composante(s).

![Tableau de bord gestionnaire](images/tableau-de-bord-gestionnaire.png)

La barre de navigation supérieure regroupe :

* les **menus métier** correspondant au rôle de l'utilisateur
  (cf. [Rôles et habilitations](roles-et-habilitations.md)) ;
* une **recherche rapide** (pour les planificateurs) permettant de retrouver instantanément un demandeur, un
  bénéficiaire ou un intervenant par nom, prénom ou adresse électronique ;
* un **centre de notifications** (badge avec compteur) donnant un accès direct aux actions en attente (événements non
  affectés, interventions renforts à valider, profils à compléter, avis santé attendus, décisions à valider ou à
  éditer) ;
* les réglages d'**accessibilité**, de **thème** (si activé) et le **menu utilisateur** (*Mon profil*, *Bilans*,
  *Administration*, *Déconnexion*).

### Accessibilité et thème

Oasis intègre un menu **Accessibilité** accessible en permanence dans l'en-tête pour tous les utilisateurs, avec
enregistrement automatique des préférences :

* **Contraste élevé** ;
* **Polices adaptées à la dyslexie** (Lexend, Arial, OpenDyslexic) ;
* **Police agrandie**.

![Menu accessibilité](images/menu-accessibilite.png)

Si l'établissement a activé le mode sombre, un sélecteur de thème permet de choisir entre **Mode clair**, **Mode
sombre** et **Identique au système**. Un lien d'évitement *Aller au contenu principal* est également présent en début de
page pour la navigation au clavier.

### Pied de page

Le pied de page donne accès à la page d'information **RGPD**, aux **mentions légales et crédits** ainsi qu'aux **numéros
de version** de l'application.

---

[Sommaire](#sommaire) · [1. Rôles et habilitations →](roles-et-habilitations.md)

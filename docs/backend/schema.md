```mermaid
classDiagram
    direction BT
    class amenagement {
        integer type_id
        boolean semestre1
        boolean semestre2
        date debut
        date fin
        text commentaire
        integer suivi_id
        integer id
    }
    class amenagement_beneficiaire {
        integer amenagement_id
        integer beneficiaire_id
    }
    class application_cliente {
        varchar(255) identifiant
        text description
        varchar(255) api_key
        integer id
    }
    class avis_ese {
        integer fichier_id
        integer utilisateur_id
        date debut
        date fin
        text commentaire
        varchar(255) libelle
        integer id
    }
    class beneficiaire {
        integer profil_id
        integer utilisateur_id
        integer gestionnaire_id
        date debut
        date fin
        boolean avec_accompagnement
        integer demande_id
        integer id
    }
    class beneficiaire_tag {
        integer beneficiaire_id
        integer tag_id
    }
    class beneficiaire_typologie_handicap {
        integer beneficiaire_id
        integer typologie_handicap_id
    }
    class bilan {
        integer fichier_id
        integer demandeur_id
        timestamp(0) date_demande
        timestamp(0) date_generation
        date debut
        date fin
        json parametres
        integer id
    }
    class campagne_demande {
        integer type_demande_id
        integer commission_id
        date debut
        date fin
        varchar(255) libelle
        date date_commission
        integer annee_cible
        date date_archivage
        integer id
    }
    class campus {
        varchar(255) libelle
        boolean actif
        integer id
    }
    class categorie_amenagement {
        varchar(255) libelle
        boolean actif
        integer id
    }
    class categorie_tag {
        varchar(255) libelle
        boolean actif
        integer id
    }
    class charte {
        text contenu
        varchar(255) libelle
        integer id
    }
    class charte_demandeur {
        integer demande_id
        integer charte_id
        timestamp(0) date_validation
        text contenu
        varchar(255) libelle
        integer id
    }
    class charte_profil_beneficiaire {
        integer charte_id
        integer profil_beneficiaire_id
    }
    class club_sportif {
        varchar(255) libelle
        boolean centre_formation
        boolean professionnel
        boolean actif
        integer id
    }
    class commission {
        varchar(255) libelle
        boolean actif
        integer id
    }
    class competence {
        varchar(255) libelle
        boolean actif
        integer id
    }
    class composante {
        varchar(255) libelle
        varchar(10) code_externe
        integer id
    }
    class composante_utilisateur {
        integer composante_id
        integer utilisateur_id
    }
    class decision_amenagement_examens {
        integer beneficiaire_id
        date debut
        date fin
        date date_modification
        varchar(255) etat
        integer fichier_id
        integer id
    }
    class demande {
        integer campagne_id
        integer demandeur_id
        integer etat_id
        timestamp(0) date_depot
        integer profil_attribue_id
        text commentaire
        integer id
    }
    class discipline_artistique {
        varchar(255) libelle
        boolean actif
        integer id
    }
    class discipline_sportive {
        varchar(255) libelle
        boolean actif
        integer id
    }
    class doctrine_migration_versions {
        timestamp(0) executed_at
        integer execution_time
        varchar(191) version
    }
    class entretien {
        integer fichier_id
        text commentaire
        date date
        integer utilisateur_id
        integer gestionnaire_id
        integer id
    }
    class etablissement_enseignement_artistique {
        varchar(255) libelle
        boolean actif
        integer id
    }
    class etape_demande {
        varchar(255) libelle
        integer ordre
        boolean si_demande_accompagnement
        integer id
    }
    class etape_demande_type_demande {
        integer etape_demande_id
        integer type_demande_id
    }
    class etat_demande {
        varchar(255) libelle
        boolean actif
        integer id
    }
    class evenement {
        integer type_id
        integer campus_id
        integer intervenant_id
        integer periode_prise_en_compte_rh_id
        integer utilisateur_creation_id
        integer utilisateur_modification_id
        varchar(255) libelle
        varchar(255) salle
        timestamp(0) debut
        timestamp(0) fin
        integer temps_preparation
        integer temps_supplementaire
        timestamp(0) date_annulation
        timestamp(0) date_validation
        date date_creation
        date date_modification
        integer id
    }
    class evenement_beneficiaire {
        integer evenement_id
        integer beneficiaire_id
    }
    class evenement_intervenant {
        integer evenement_id
        integer intervenant_id
    }
    class evenement_type_equipement {
        integer evenement_id
        integer type_equipement_id
    }
    class evenement_utilisateur {
        integer evenement_id
        integer utilisateur_id
    }
    class fichier {
        integer proprietaire_id
        json metadata
        varchar(255) nom
        varchar(255) type_mime
        integer id
    }
    class formation {
        integer composante_id
        varchar(255) libelle
        varchar(10) code_externe
        varchar(255) niveau
        varchar(255) discipline
        varchar(255) diplome
        integer id
    }
    class inscription {
        integer etudiant_id
        integer formation_id
        date debut
        date fin
        integer id
    }
    class intervenant {
        integer utilisateur_id
        date debut
        date fin
        integer id
    }
    class intervenant_campus {
        integer intervenant_id
        integer campus_id
    }
    class intervenant_competence {
        integer intervenant_id
        integer competence_id
    }
    class intervenant_type_evenement {
        integer intervenant_id
        integer type_evenement_id
    }
    class intervention_forfait {
        integer intervenant_id
        integer periode_id
        integer type_id
        numeric(5, 1) heures
        integer utilisateur_creation_id
        integer utilisateur_modification_id
        date date_creation
        date date_modification
        integer id
    }
    class intervention_forfait_beneficiaire {
        integer intervention_forfait_id
        integer beneficiaire_id
    }
    class membre_commission {
        integer commission_id
        integer utilisateur_id
        json roles
        integer id
    }
    class messenger_messages {
        text body
        text headers
        varchar(190) queue_name
        timestamp(0) created_at
        timestamp(0) available_at
        timestamp(0) delivered_at
        bigint id
    }
    class modification_etat_demande {
        integer demande_id
        integer etat_id
        integer etat_precedent_id
        integer utilisateur_id
        integer profil_id
        text commentaire
        timestamp(0) date_modification
        integer id
    }
    class option_reponse {
        integer question_id
        varchar(255) libelle
        integer id
    }
    class option_reponse_question {
        integer option_reponse_id
        integer question_id
    }
    class parametre {
        varchar(255) cle
        boolean fichier
        integer id
    }
    class parametre_ui {
        integer utilisateur_id
        varchar(255) cle
        text valeur
        integer id
    }
    class periode_rh {
        integer utilisateur_envoi_id
        date debut
        date fin
        date butoir
        date date_envoi
        integer id
    }
    class piece_jointe_beneficiaire {
        integer fichier_id
        integer utilisateur_creation_id
        integer beneficiaire_id
        varchar(255) libelle
        date date_depot
        integer id
    }
    class profil_beneficiaire {
        varchar(255) libelle
        boolean actif
        boolean avec_typologie
        integer id
    }
    class question {
        varchar(255) libelle
        text aide
        varchar(255) type_reponse
        boolean obligatoire
        boolean reponse_conservable
        boolean choix_multiple
        varchar(255) table_options
        varchar(255) champ_cible
        integer id
    }
    class question_etape_demande {
        integer etape_id
        integer question_id
        integer ordre
        integer id
    }
    class reponse {
        integer question_id
        integer repondant_id
        integer campagne_id
        text commentaire
        timestamp(0) date_modification
        integer id
    }
    class reponse_categorie_amenagement {
        integer reponse_id
        integer categorie_amenagement_id
    }
    class reponse_club_sportif {
        integer reponse_id
        integer club_sportif_id
    }
    class reponse_discipline_artistique {
        integer reponse_id
        integer discipline_artistique_id
    }
    class reponse_discipline_sportive {
        integer reponse_id
        integer discipline_sportive_id
    }
    class reponse_etablissement_enseignement_artistique {
        integer reponse_id
        integer etablissement_enseignement_artistique_id
    }
    class reponse_fichier {
        integer reponse_id
        integer fichier_id
    }
    class reponse_option_reponse {
        integer reponse_id
        integer option_reponse_id
    }
    class reponse_type_amenagement {
        integer reponse_id
        integer type_amenagement_id
    }
    class reponse_type_engagement {
        integer reponse_id
        integer type_engagement_id
    }
    class reponse_typologie_handicap {
        integer reponse_id
        integer typologie_handicap_id
    }
    class service {
        varchar(255) libelle
        boolean actif
        integer id
    }
    class sportif_haut_niveau {
        varchar(255) identifiant_externe
        varchar(255) nom
        varchar(255) prenom
        integer annee_naissance
        integer id
    }
    class tag {
        integer categorie_id
        varchar(255) libelle
        boolean actif
        integer id
    }
    class taux_horaire {
        integer type_evenement_id
        numeric(5, 2) montant
        date debut
        date fin
        integer id
    }
    class type_amenagement {
        varchar(255) libelle
        boolean actif
        boolean pedagogique
        boolean examens
        boolean aide_humaine
        integer categorie_id
        text libelle_long
        integer id
    }
    class type_demande {
        varchar(255) libelle
        boolean actif
        boolean visibilite_limitee
        boolean accompagnement_optionnel
        integer id
    }
    class type_demande_profil_beneficiaire {
        integer type_demande_id
        integer profil_beneficiaire_id
    }
    class type_engagement {
        varchar(255) libelle
        boolean actif
        integer id
    }
    class type_equipement {
        varchar(255) libelle
        boolean actif
        integer id
    }
    class type_evenement {
        varchar(255) libelle
        boolean actif
        varchar(255) couleur
        boolean visible_par_defaut
        boolean avec_validation
        boolean forfait
        integer id
    }
    class type_suivi_amenagement {
        varchar(255) libelle
        boolean actif
        integer id
    }
    class typologie_handicap {
        varchar(255) libelle
        boolean actif
        integer id
    }
    class utilisateur {
        varchar(180) uid
        varchar(255) email
        varchar(255) nom
        varchar(255) prenom
        boolean admin
        integer numero_etudiant
        varchar(255) email_perso
        varchar(20) tel_perso
        boolean abonne_immediat
        boolean abonne_veille
        boolean abonne_avant_veille
        boolean abonne_recap_hebdo
        boolean destinataire_technique
        varchar(1) genre
        date date_naissance
        text contact_urgence
        boolean boursier
        varchar(255) statut_etudiant
        integer numero_anonyme
        jsonb roles
        varchar(20) etat_avis_ese
        boolean gestionnaire
        integer id
    }
    class utilisateur_service {
        integer utilisateur_id
        integer service_id
    }
    class valeur_parametre {
        integer parametre_id
        varchar(255) valeur
        date debut
        date fin
        integer fichier_id
        integer id
    }

    amenagement --> type_amenagement: type_id:id
    amenagement --> type_suivi_amenagement: suivi_id:id
    amenagement_beneficiaire --> amenagement: amenagement_id:id
    amenagement_beneficiaire --> beneficiaire: beneficiaire_id:id
    avis_ese --> fichier: fichier_id:id
    avis_ese --> utilisateur: utilisateur_id:id
    beneficiaire --> demande: demande_id:id
    beneficiaire --> profil_beneficiaire: profil_id:id
    beneficiaire --> utilisateur: utilisateur_id:id
    beneficiaire --> utilisateur: gestionnaire_id:id
    beneficiaire_tag --> beneficiaire: beneficiaire_id:id
    beneficiaire_tag --> tag: tag_id:id
    beneficiaire_typologie_handicap --> beneficiaire: beneficiaire_id:id
    beneficiaire_typologie_handicap --> typologie_handicap: typologie_handicap_id:id
    bilan --> fichier: fichier_id:id
    bilan --> utilisateur: demandeur_id:id
    campagne_demande --> commission: commission_id:id
    campagne_demande --> type_demande: type_demande_id:id
    charte_demandeur --> charte: charte_id:id
    charte_demandeur --> demande: demande_id:id
    charte_profil_beneficiaire --> charte: charte_id:id
    charte_profil_beneficiaire --> profil_beneficiaire: profil_beneficiaire_id:id
    composante_utilisateur --> composante: composante_id:id
    composante_utilisateur --> utilisateur: utilisateur_id:id
    decision_amenagement_examens --> beneficiaire: beneficiaire_id:id
    decision_amenagement_examens --> fichier: fichier_id:id
    decision_amenagement_examens --> utilisateur: beneficiaire_id:id
    demande --> campagne_demande: campagne_id:id
    demande --> etat_demande: etat_id:id
    demande --> profil_beneficiaire: profil_attribue_id:id
    demande --> utilisateur: demandeur_id:id
    entretien --> fichier: fichier_id:id
    entretien --> utilisateur: gestionnaire_id:id
    entretien --> utilisateur: utilisateur_id:id
    etape_demande_type_demande --> etape_demande: etape_demande_id:id
    etape_demande_type_demande --> type_demande: type_demande_id:id
    evenement --> campus: campus_id:id
    evenement --> intervenant: intervenant_id:id
    evenement --> periode_rh: periode_prise_en_compte_rh_id:id
    evenement --> type_evenement: type_id:id
    evenement --> utilisateur: utilisateur_modification_id:id
    evenement --> utilisateur: utilisateur_creation_id:id
    evenement_beneficiaire --> beneficiaire: beneficiaire_id:id
    evenement_beneficiaire --> evenement: evenement_id:id
    evenement_intervenant --> evenement: evenement_id:id
    evenement_intervenant --> intervenant: intervenant_id:id
    evenement_type_equipement --> evenement: evenement_id:id
    evenement_type_equipement --> type_equipement: type_equipement_id:id
    evenement_utilisateur --> evenement: evenement_id:id
    evenement_utilisateur --> utilisateur: utilisateur_id:id
    fichier --> utilisateur: proprietaire_id:id
    formation --> composante: composante_id:id
    inscription --> formation: formation_id:id
    inscription --> utilisateur: etudiant_id:id
    intervenant --> utilisateur: utilisateur_id:id
    intervenant_campus --> campus: campus_id:id
    intervenant_campus --> intervenant: intervenant_id:id
    intervenant_competence --> competence: competence_id:id
    intervenant_competence --> intervenant: intervenant_id:id
    intervenant_type_evenement --> intervenant: intervenant_id:id
    intervenant_type_evenement --> type_evenement: type_evenement_id:id
    intervention_forfait --> intervenant: intervenant_id:id
    intervention_forfait --> periode_rh: periode_id:id
    intervention_forfait --> type_evenement: type_id:id
    intervention_forfait --> utilisateur: utilisateur_creation_id:id
    intervention_forfait --> utilisateur: utilisateur_modification_id:id
    intervention_forfait_beneficiaire --> beneficiaire: beneficiaire_id:id
    intervention_forfait_beneficiaire --> intervention_forfait: intervention_forfait_id:id
    membre_commission --> commission: commission_id:id
    membre_commission --> utilisateur: utilisateur_id:id
    modification_etat_demande --> demande: demande_id:id
    modification_etat_demande --> etat_demande: etat_id:id
    modification_etat_demande --> etat_demande: etat_precedent_id:id
    modification_etat_demande --> profil_beneficiaire: profil_id:id
    modification_etat_demande --> utilisateur: utilisateur_id:id
    option_reponse --> question: question_id:id
    option_reponse_question --> option_reponse: option_reponse_id:id
    option_reponse_question --> question: question_id:id
    parametre_ui --> utilisateur: utilisateur_id:id
    periode_rh --> utilisateur: utilisateur_envoi_id:id
    piece_jointe_beneficiaire --> beneficiaire: beneficiaire_id:id
    piece_jointe_beneficiaire --> fichier: fichier_id:id
    piece_jointe_beneficiaire --> utilisateur: beneficiaire_id:id
    piece_jointe_beneficiaire --> utilisateur: utilisateur_creation_id:id
    question_etape_demande --> etape_demande: etape_id:id
    question_etape_demande --> question: question_id:id
    reponse --> campagne_demande: campagne_id:id
    reponse --> question: question_id:id
    reponse --> utilisateur: repondant_id:id
    reponse_categorie_amenagement --> categorie_amenagement: categorie_amenagement_id:id
    reponse_categorie_amenagement --> reponse: reponse_id:id
    reponse_club_sportif --> club_sportif: club_sportif_id:id
    reponse_club_sportif --> reponse: reponse_id:id
    reponse_discipline_artistique --> discipline_artistique: discipline_artistique_id:id
    reponse_discipline_artistique --> reponse: reponse_id:id
    reponse_discipline_sportive --> discipline_sportive: discipline_sportive_id:id
    reponse_discipline_sportive --> reponse: reponse_id:id
    reponse_etablissement_enseignement_artistique --> etablissement_enseignement_artistique: etablissement_enseignement_artistique_id:id
    reponse_etablissement_enseignement_artistique --> reponse: reponse_id:id
    reponse_fichier --> fichier: fichier_id:id
    reponse_fichier --> reponse: reponse_id:id
    reponse_option_reponse --> option_reponse: option_reponse_id:id
    reponse_option_reponse --> reponse: reponse_id:id
    reponse_type_amenagement --> reponse: reponse_id:id
    reponse_type_amenagement --> type_amenagement: type_amenagement_id:id
    reponse_type_engagement --> reponse: reponse_id:id
    reponse_type_engagement --> type_engagement: type_engagement_id:id
    reponse_typologie_handicap --> reponse: reponse_id:id
    reponse_typologie_handicap --> typologie_handicap: typologie_handicap_id:id
    tag --> categorie_tag: categorie_id:id
    taux_horaire --> type_evenement: type_evenement_id:id
    type_amenagement --> categorie_amenagement: categorie_id:id
    type_demande_profil_beneficiaire --> profil_beneficiaire: profil_beneficiaire_id:id
    type_demande_profil_beneficiaire --> type_demande: type_demande_id:id
    utilisateur_service --> service: service_id:id
    utilisateur_service --> utilisateur: utilisateur_id:id
    valeur_parametre --> fichier: fichier_id:id
    valeur_parametre --> parametre: parametre_id:id
```
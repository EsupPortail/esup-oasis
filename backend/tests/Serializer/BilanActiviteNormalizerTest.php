<?php

/*
 * Copyright (c) 2026. Esup - Université de Bordeaux.
 *
 * This file is part of the Esup-Oasis project (https://github.com/EsupPortail/esup-oasis).
 *  For full copyright and license information please view the LICENSE file distributed with the source code.
 */

namespace App\Tests\Serializer;

use App\ApiResource\BeneficiaireProfil;
use App\ApiResource\ProfilBeneficiaire;
use App\ApiResource\Utilisateur;
use App\MessageHandler\BilanActivite;
use App\MessageHandler\UtilisateurBilanActivite;
use App\Serializer\BilanActiviteNormalizer;
use DateTime;
use PHPUnit\Framework\TestCase;

class BilanActiviteNormalizerTest extends TestCase
{
    public function testBoursierColumnIsAbsentByDefault(): void
    {
        [$codes, $libelles, $ligne] = new BilanActiviteNormalizer()->normalize($this->bilan(avecBoursier: false), 'customcsv');

        self::assertNotContains('boursier', $codes);
        self::assertSame('composante', $codes[5]);
        self::assertSame('composante', $libelles[5]);
        // sans inscription, la composante est vide
        self::assertNull($ligne[5]);
    }

    public function testBoursierColumnSitsBetweenSexeAndComposante(): void
    {
        [$codes, $libelles, $ligne] = new BilanActiviteNormalizer()->normalize($this->bilan(avecBoursier: true), 'customcsv');

        self::assertSame(['sexe', 'boursier', 'composante'], array_slice($codes, 4, 3));
        self::assertSame(['sexe', 'Boursier', 'composante'], array_slice($libelles, 4, 3));
        self::assertSame(['F', 'oui', null], array_slice($ligne, 4, 3));

        // une seule colonne de plus, aux en-têtes comme aux lignes
        [$codesSans, , $ligneSans] = new BilanActiviteNormalizer()->normalize($this->bilan(avecBoursier: false), 'customcsv');
        self::assertCount(count($codesSans) + 1, $codes);
        self::assertCount(count($ligneSans) + 1, $ligne);
    }

    public function testNonBoursierIsNon(): void
    {
        [, , $ligne] = new BilanActiviteNormalizer()->normalize($this->bilan(avecBoursier: true, boursier: false), 'customcsv');

        self::assertSame('non', $ligne[5]);
    }

    public function testUnknownBoursierIsNonLikeTheApi(): void
    {
        [, , $ligne] = new BilanActiviteNormalizer()->normalize($this->bilan(avecBoursier: true, boursier: null), 'customcsv');

        self::assertSame('non', $ligne[5]);
    }

    private function bilan(bool $avecBoursier, ?bool $boursier = true): BilanActivite
    {
        $gestionnaire = new Utilisateur();
        $gestionnaire->nom = 'Gestionnaire';
        $gestionnaire->prenom = 'Test';

        $profil = new BeneficiaireProfil();
        $profil->profil = new ProfilBeneficiaire();
        $profil->profil->id = 1;
        $profil->profil->libelle = 'Handicap permanent';
        $profil->typologies = [];

        $beneficiaire = new UtilisateurBilanActivite();
        $beneficiaire->numero = 12345678;
        $beneficiaire->anneeNaissance = 2005;
        $beneficiaire->sexe = 'F';
        $beneficiaire->derniereInscription = null;
        $beneficiaire->regimeInscription = 'Formation initiale';
        $beneficiaire->boursier = $boursier;
        $beneficiaire->profils = [$profil];
        $beneficiaire->gestionnaire = $gestionnaire;
        $beneficiaire->nbEntretiens = 0;

        $bilan = new BilanActivite();
        $bilan->debut = new DateTime('2026-09-01');
        $bilan->fin = new DateTime('2027-08-31');
        $bilan->avecBoursier = $avecBoursier;
        $bilan->beneficiaires = [$beneficiaire];

        return $bilan;
    }
}

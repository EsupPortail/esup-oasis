<?php

/*
 * Copyright (c) 2026. Esup - Université de Bordeaux.
 *
 * This file is part of the Esup-Oasis project (https://github.com/EsupPortail/esup-oasis).
 *  For full copyright and license information please view the LICENSE file distributed with the source code.
 */

namespace App\Tests;

use App\Entity\Bilan;
use App\Entity\Utilisateur;
use App\Message\BilanActiviteDemandeMessage;
use App\MessageHandler\BilanActiviteDemandeMessageHandler;
use App\Service\FileStorage\NuxeoStorageProvider;
use DateTime;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\File\File;

class BilanActiviteDemandeMessageHandlerTest extends ApiTestCaseCustom
{
    protected function tearDown(): void
    {
        unset($_ENV['BOURSIER_ROLE'], $_ENV['NUXEO_API_URL']);
        parent::tearDown();
    }

    public function testBilanHasBoursierColumnWhenDemandeurHasBoursierRole(): void
    {
        self::assertContains('Boursier', $this->libellesDuBilan('ROLE_GESTIONNAIRE'));
    }

    public function testBilanHasNoBoursierColumnWithoutBoursierRole(): void
    {
        self::assertNotContains('Boursier', $this->libellesDuBilan(''));
    }

    public function testBilanHasNoBoursierColumnWhenDemandeurIsBelowBoursierRole(): void
    {
        self::assertNotContains('Boursier', $this->libellesDuBilan('ROLE_ADMIN'));
    }

    // génère le bilan demandé par le gestionnaire et renvoie sa ligne de libellés
    private function libellesDuBilan(string $roleBoursier): array
    {
        $_ENV['BOURSIER_ROLE'] = $roleBoursier;
        // Nuxeo hors ligne : le fichier part sur le disque
        $_ENV['NUXEO_API_URL'] = '';
        self::bootKernel();
        $container = self::getContainer();
        /** @var EntityManagerInterface $em */
        $em = $container->get('doctrine')->getManager();

        $bilan = new Bilan()
            ->setDemandeur($em->getRepository(Utilisateur::class)->findOneBy(['uid' => 'gestionnaire']))
            ->setDateDemande(new DateTime())
            ->setDebut(new DateTime('2000-01-01'))
            ->setFin(new DateTime('2100-12-31'))
            ->setParametres([]);
        $em->persist($bilan);
        $em->flush();

        $container->get(BilanActiviteDemandeMessageHandler::class)(new BilanActiviteDemandeMessage($bilan->getId()));

        $em->refresh($bilan);
        $fichier = $bilan->getFichier();
        self::assertNotNull($fichier);
        $stockage = $container->get(NuxeoStorageProvider::class);
        $contenu = $stockage->get($fichier->getMetadata());
        $csv = $contenu instanceof File ? $contenu->getContent() : $contenu;

        $stockage->delete($fichier->getMetadata());
        $em->remove($fichier);
        $em->remove($bilan);
        $em->flush();

        $lignes = preg_split('/\R/', ltrim($csv, "\u{FEFF}"));

        return str_getcsv($lignes[1], ';', escape: '');
    }
}

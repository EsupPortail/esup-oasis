<?php

namespace App\Tests;

use App\Entity\AvisEse;
use App\Entity\Fichier;
use App\Entity\Utilisateur;
use DateTime;
use DateTimeImmutable;

class AvisEseTest extends ApiTestCaseCustom
{
    public function testDashboardAndBeneficiaryListAgreeOnPendingAvis(): void
    {
        $client = $this->createClientWithCredentials('admin');
        $client->disableReboot();
        $em = static::getContainer()->get('doctrine')->getManager();
        $beneficiaire = $em->getRepository(Utilisateur::class)->findOneBy(['uid' => 'beneficiaire']);
        $today = new DateTimeImmutable('today');
        $iri = '/utilisateurs/beneficiaire';

        $assertEtat = static function (string $etat) use ($client, $today, $iri): void {
            $query = [
                'filtreBeneficiaire' => ['date' => $today->format('Y-m-d')],
                'beneficiaires.avecAccompagnement' => 'true',
            ];
            $client->request('GET', '/beneficiaires?' . http_build_query($query + ['etatAvisEse' => $etat]));
            self::assertResponseIsSuccessful();
            $statuses = array_column($client->getResponse()->toArray()['hydra:member'], 'etatAvisEse', '@id');
            self::assertSame($etat, $statuses[$iri] ?? null);

            $client->request('GET', '/beneficiaires?' . http_build_query($query + [
                'etatAvisEse' => AvisEse::ETAT_EN_ATTENTE,
            ]));
            self::assertResponseIsSuccessful();
            $pending = $client->getResponse()->toArray();
            self::assertSame(
                $etat === AvisEse::ETAT_EN_ATTENTE,
                in_array($iri, array_column($pending['hydra:member'], '@id'), true),
            );

            $client->request('GET', '/statistiques');
            self::assertResponseIsSuccessful();
            self::assertSame($pending['hydra:totalItems'], $client->getResponse()->toArray()['nbAvisEseEnAttente']);
        };

        $avisIds = [];
        $etatInitial = $beneficiaire->getEtatAvisEse();
        try {
            // Simule un état précalculé qui n'a pas encore été actualisé.
            $beneficiaire->setEtatAvisEse(AvisEse::ETAT_EN_COURS);
            $avisSansFichier = (new AvisEse())
                ->setUtilisateur($beneficiaire)
                ->setLibelle('Avis ESE sans fichier')
                ->setDebut($today->modify('-1 day'));
            $em->persist($avisSansFichier);
            $em->flush();
            $avisIds[] = $avisSansFichier->getId();
            $assertEtat(AvisEse::ETAT_EN_ATTENTE);

            $beneficiaire = $em->getRepository(Utilisateur::class)->findOneBy(['uid' => 'beneficiaire']);
            $fichier = (new Fichier())
                ->setNom('avis-ese.pdf')
                ->setTypeMime('application/pdf')
                ->setProprietaire($beneficiaire);
            $avis = (new AvisEse())
                ->setUtilisateur($beneficiaire)
                ->setLibelle('Avis ESE avec fichier')
                ->setDebut($today->modify('+1 day'))
                ->setFichier($fichier);
            $em->persist($avis);
            $em->flush();
            $avisId = $avis->getId();
            $avisIds[] = $avisId;
            $assertEtat(AvisEse::ETAT_EN_ATTENTE);

            $avis = $em->find(AvisEse::class, $avisId);
            $avis->setDebut($today->modify('-1 day'));
            $em->flush();
            $assertEtat(AvisEse::ETAT_EN_COURS);

            $avis = $em->find(AvisEse::class, $avisId);
            $avis->setFin($today);
            $em->flush();
            $assertEtat(AvisEse::ETAT_EN_ATTENTE);
        } finally {
            $em->getRepository(Utilisateur::class)->findOneBy(['uid' => 'beneficiaire'])->setEtatAvisEse($etatInitial);
            foreach ($avisIds as $id) {
                $avis = $em->find(AvisEse::class, $id);
                if ($avis !== null) {
                    $em->remove($avis);
                }
            }
            $em->flush();
        }
    }

    public function testAdminCanListAvisEse(): void
    {
        $client = $this->createClientWithCredentials('admin');
        $client->request('GET', '/utilisateurs/beneficiaire/avis_ese');

        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('content-type', 'application/ld+json');

        $this->assertJsonContains([
            '@context' => '/contexts/AvisEse',
            '@type' => 'hydra:Collection',
            '@id' => '/utilisateurs/beneficiaire/avis_ese',
        ]);
    }

    public function testAdminCanCreateAvisEse(): void
    {
        $client = $this->createClientWithCredentials('admin');
        $client->request('POST', '/utilisateurs/beneficiaire/avis_ese', [
            'json' => [
                'libelle' => 'Nouvel avis ESE',
                'commentaire' => 'Commentaire de test',
                'debut' => new DateTime()->format('Y-m-d'),
            ],
        ]);

        $this->assertResponseStatusCodeSame(201);
        $this->assertJsonContains([
            'libelle' => 'Nouvel avis ESE',
            'commentaire' => 'Commentaire de test',
        ]);
    }

    public function testGestionnaireCanCreateAvisEseForTheirBeneficiaire(): void
    {
        // gestionnaire manages beneficiaire1 (@beneficiaire)
        $client = $this->createClientWithCredentials('gestionnaire');
        $client->request('POST', '/utilisateurs/beneficiaire/avis_ese', [
            'json' => [
                'libelle' => 'Avis par gestionnaire',
                'debut' => new DateTime()->format('Y-m-d'),
            ],
        ]);

        $this->assertResponseStatusCodeSame(201);
    }

    public function testBeneficiaireCannotCreateOwnAvisEse(): void
    {
        $client = $this->createClientWithCredentials('beneficiaire');
        $client->request('POST', '/utilisateurs/beneficiaire/avis_ese', [
            'json' => [
                'libelle' => 'Mon propre avis',
                'debut' => new DateTime()->format('Y-m-d'),
            ],
        ]);

        // Expect 403 if security is correctly implemented,
        // but currently it might be 201 or 500 (due to the bug I found)
        $this->assertResponseStatusCodeSame(403);
    }

    public function testNonGestionnaireCannotReadAvisEse(): void
    {
        $client = $this->createClientWithCredentials('beneficiaire');
        $client->request('GET', '/utilisateurs/beneficiaire/avis_ese');
        $this->assertResponseStatusCodeSame(403);

        $client->request('GET', '/utilisateurs/beneficiaire2/avis_ese/1');
        $this->assertResponseStatusCodeSame(403);
    }

    public function testAdminCanUpdateAvisEse(): void
    {
        $container = static::getContainer();
        $em = $container->get('doctrine')->getManager();

        $user = $em->getRepository(Utilisateur::class)->findOneBy(['uid' => 'beneficiaire2']);

        $client = $this->createClientWithCredentials('admin');
        $client->request('PATCH', '/utilisateurs/beneficiaire2/avis_ese/1', [
            'headers' => ['Content-Type' => 'application/merge-patch+json'],
            'json' => [
                'libelle' => 'Modifié',
            ],
        ]);

        $this->assertResponseIsSuccessful();
        $this->assertJsonContains([
            'libelle' => 'Modifié',
        ]);
    }

    public function testAdminCanDeleteAvisEse(): void
    {
        $container = static::getContainer();
        $em = $container->get('doctrine')->getManager();

        $user = $em->getRepository(Utilisateur::class)->findOneBy(['uid' => 'beneficiaire2']);

        $client = $this->createClientWithCredentials('admin');
        $client->request('DELETE', '/utilisateurs/beneficiaire2/avis_ese/1');

        $this->assertResponseStatusCodeSame(204);

        $em->clear();
        $deletedAvis = $em->getRepository(AvisEse::class)->find(1);
        $this->assertNull($deletedAvis);
    }
}

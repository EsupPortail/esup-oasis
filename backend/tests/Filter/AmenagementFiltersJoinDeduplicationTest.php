<?php

/*
 * Copyright (c) 2026. Esup - Université de Bordeaux.
 *
 * This file is part of the Esup-Oasis project (https://github.com/EsupPortail/esup-oasis).
 *  For full copyright and license information please view the LICENSE file distributed with the source code.
 *
 *  @author Manuel Rossard <manuel.rossard@u-bordeaux.fr>
 *
 */

namespace App\Tests\Filter;

use ApiPlatform\Doctrine\Orm\Filter\OrderFilter;
use ApiPlatform\Doctrine\Orm\State\Options;
use ApiPlatform\Doctrine\Orm\Util\QueryNameGenerator;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\IriConverterInterface;
use App\Entity\Amenagement;
use App\Filter\AmenagementBeneficiaireActifFilter;
use App\Filter\CaseInsensitiveSearchFilter;
use App\Filter\NestedFieldSearchFilter;
use App\Filter\PreloadAssociationsFilter;
use App\Filter\QueryBuilderJoinHelper;
use App\Tests\ApiTestCaseCustom;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Query\Expr\Join;
use Doctrine\Persistence\ManagerRegistry;

class AmenagementFiltersJoinDeduplicationTest extends ApiTestCaseCustom
{
    public function testAmenagementCollectionFiltersDeduplicateBeneficiairesJoins(): void
    {
        self::bootKernel();
        $container = self::getContainer();

        /** @var EntityManagerInterface $em */
        $em = $container->get(EntityManagerInterface::class);
        /** @var ManagerRegistry $managerRegistry */
        $managerRegistry = $container->get(ManagerRegistry::class);
        /** @var IriConverterInterface $iriConverter */
        $iriConverter = $container->get(IriConverterInterface::class);

        $qb = $em->createQueryBuilder()
            ->select('o')
            ->from(Amenagement::class, 'o');
        $qng = new QueryNameGenerator();

        $operation = new GetCollection(
            uriTemplate: '/amenagements',
            class: \App\ApiResource\Amenagement::class,
            stateOptions: new Options(entityClass: Amenagement::class),
        );

        // 1. AmenagementBeneficiaireActifFilter
        /** @var AmenagementBeneficiaireActifFilter $actifFilter */
        $actifFilter = $container->get(AmenagementBeneficiaireActifFilter::class);
        $actifFilter->apply($qb, $qng, Amenagement::class, $operation, [
            'filters' => [AmenagementBeneficiaireActifFilter::PROPERTY => true],
        ]);

        // 2. CaseInsensitiveSearchFilter (nom)
        $nomFilter = new CaseInsensitiveSearchFilter($managerRegistry, $iriConverter, properties: [
            'nom' => ['type' => 'string', 'mapping' => 'beneficiaires.utilisateur.nom', 'desc' => 'Nom'],
        ]);
        $nomFilter->apply($qb, $qng, Amenagement::class, $operation, [
            'filters' => ['nom' => 'b'],
        ]);

        // 3. API Platform OrderFilter (order[beneficiaires.utilisateur.nom]=asc)
        $orderFilter = new OrderFilter($managerRegistry, 'order', properties: ['beneficiaires.utilisateur.nom' => null]);
        $orderFilter->apply($qb, $qng, Amenagement::class, $operation, [
            'filters' => ['order' => ['beneficiaires.utilisateur.nom' => 'asc']],
        ]);

        // 4. NestedFieldSearchFilter (gestionnaire[] avec 2 valeurs)
        $gestionnaireFilter = new NestedFieldSearchFilter($managerRegistry, $iriConverter, properties: [
            'gestionnaire' => ['type' => 'string', 'mapping' => 'beneficiaires.gestionnaire', 'desc' => 'Gestionnaire'],
        ]);
        $gestionnaireFilter->apply($qb, $qng, Amenagement::class, $operation, [
            'filters' => [
                'gestionnaire' => ['/utilisateurs/gestionnaire', '/utilisateurs/admin'],
            ],
        ]);

        // 5. PreloadAssociationsFilter avec reuseJoin => true
        $preloadFilter = new PreloadAssociationsFilter($managerRegistry);
        $preloadFilter->apply($qb, $qng, Amenagement::class, $operation, [
            'filters' => [
                PreloadAssociationsFilter::PROPERTY => [
                    'beneficiaires' => ['sourceEntity' => 'root', 'relationName' => 'beneficiaires', 'reuseJoin' => true],
                    'beneficiaireUtilisateur' => [
                        'sourceEntity' => 'beneficiaires',
                        'relationName' => 'utilisateur',
                        'reuseJoin' => true,
                    ],
                    'intervenant' => [
                        'sourceEntity' => 'beneficiaireUtilisateur',
                        'relationName' => 'intervenant',
                        'reuseJoin' => true,
                    ],
                ],
            ],
        ]);

        /** @var Join[] $joins */
        $joins = $qb->getDQLPart('join')['o'] ?? [];
        $joinTargets = array_map(static fn(Join $j) => $j->getJoin(), $joins);

        $beneficiairesJoins = array_filter($joinTargets, static fn(string $t) => $t === 'o.beneficiaires');
        $utilisateurJoins = array_filter($joinTargets, static fn(string $t) => str_ends_with($t, '.utilisateur'));
        $gestionnaireJoins = array_filter($joinTargets, static fn(string $t) => str_ends_with($t, '.gestionnaire'));
        $intervenantJoins = array_filter($joinTargets, static fn(string $t) => str_ends_with($t, '.intervenant'));

        $this->assertCount(1, $beneficiairesJoins, 'o.beneficiaires doit être joint une seule fois');
        $this->assertCount(1, $utilisateurJoins, 'beneficiaires.utilisateur doit être joint une seule fois');
        $this->assertCount(1, $gestionnaireJoins, 'beneficiaires.gestionnaire doit être joint une seule fois même avec 2 valeurs');
        $this->assertCount(1, $intervenantJoins, 'utilisateur.intervenant doit être joint une seule fois');
    }

    public function testGetAmenagementsWithCombinedFiltersSucceeds(): void
    {
        $client = $this->createClientWithCredentials('gestionnaire');
        $client->request(
            'GET',
            '/amenagements?gestionnaire[]=/utilisateurs/gestionnaire&itemsPerPage=25&nom=b&order[beneficiaires.utilisateur.nom]=asc&page=1&type.aideHumaine=true',
        );

        $this->assertResponseIsSuccessful();
        $this->assertResponseHeaderSame('content-type', 'application/ld+json');
        $this->assertJsonContains([
            '@context' => '/contexts/Amenagement',
            '@type' => 'hydra:Collection',
        ]);
    }

    public function testQueryBuilderJoinHelperAddSelectOnce(): void
    {
        self::bootKernel();
        /** @var EntityManagerInterface $em */
        $em = self::getContainer()->get(EntityManagerInterface::class);
        $qb = $em->createQueryBuilder()->select('o')->from(Amenagement::class, 'o');

        QueryBuilderJoinHelper::addSelectOnce($qb, 'o');
        QueryBuilderJoinHelper::addSelectOnce($qb, 'b_a1');
        QueryBuilderJoinHelper::addSelectOnce($qb, 'b_a1');

        $selected = [];
        foreach ($qb->getDQLPart('select') as $select) {
            array_push($selected, ...$select->getParts());
        }

        $this->assertSame(['o', 'b_a1'], $selected);
    }
}

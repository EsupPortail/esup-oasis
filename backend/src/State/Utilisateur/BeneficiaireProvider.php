<?php

/*
 * Copyright (c) 2024-2026. Esup - Université de Bordeaux.
 *
 * This file is part of the Esup-Oasis project (https://github.com/EsupPortail/esup-oasis).
 *  For full copyright and license information please view the LICENSE file distributed with the source code.
 *
 *  @author Manuel Rossard <manuel.rossard@u-bordeaux.fr>
 *
 */

namespace App\State\Utilisateur;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Filter\BeneficiaireFilter;
use App\Filter\EtatDecisionAmenagementFilter;
use App\Repository\UtilisateurRepository;
use DateTimeImmutable;
use Symfony\Component\Clock\ClockAwareTrait;

readonly class BeneficiaireProvider implements ProviderInterface
{
    use ClockAwareTrait;

    public function __construct(
        private UtilisateurProvider $utilisateurProvider,
        private UtilisateurRepository $utilisateurRepository,
    ) {}

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): object|array|null
    {
        $requestedFilters = $context['filters'][BeneficiaireFilter::PROPERTY] ?? [];

        if (
            !array_key_exists('date', $requestedFilters)
            && !array_key_exists('avant', $requestedFilters)
            && !array_key_exists('apres', $requestedFilters)
        ) {
            $requestedFilters['date'] = $this->now();
        }
        $context['filters'][BeneficiaireFilter::PROPERTY] = $requestedFilters;

        /**
         * On veut toujours les inscriptions, les tags, les profils...on les charge dès la première requête
         */
        $associations = [
            'beneficiaires' => [
                'sourceEntity' => 'root',
                'relationName' => 'beneficiaires',
                'joinType' => 'INNER',
            ],
            'tags_beneficiaires' => [
                'sourceEntity' => 'beneficiaires',
                'relationName' => 'tags',
            ],
            'categorie_tag' => [
                'sourceEntity' => 'tags_beneficiaires',
                'relationName' => 'categorie',
            ],
            'profilBeneficiaire' => [
                'sourceEntity' => 'beneficiaires',
                'relationName' => 'profil',
                'joinType' => 'INNER',
            ],
            'decisionsAmenagementExamens' => [
                'sourceEntity' => 'root',
                'relationName' => 'decisionsAmenagementExamens',
                'joinType' => $context['filters'][EtatDecisionAmenagementFilter::PROPERTY] ?? false ? 'INNER' : 'LEFT',
            ],
            'inscriptions' => [
                'sourceEntity' => 'root',
                'relationName' => 'inscriptions',
                'joinType' => 'INNER',
            ],
            'formation' => [
                'sourceEntity' => 'inscriptions',
                'relationName' => 'formation',
                'joinType' => 'INNER',
            ],
            'composante' => [
                'sourceEntity' => 'formation',
                'relationName' => 'composante',
                'joinType' => 'INNER',
            ],
            'services' => [
                'sourceEntity' => 'root',
                'relationName' => 'services',
            ],
            'intervenant' => [
                'sourceEntity' => 'root',
                'relationName' => 'intervenant',
            ],
        ];

        $paginator = $this->utilisateurProvider->provide($operation, $uriVariables, $context);

        $userIds = [];
        foreach ($paginator as $resource) {
            $userIds[] = $resource->uid;
        }

        if ($userIds !== []) {
            $this->utilisateurRepository->preload($userIds, $associations);
            $this->utilisateurRepository->preload($userIds, [
                'avisEse' => [
                    'sourceEntity' => 'root',
                    'relationName' => 'avisEse',
                ],
                'fichierAvisEse' => [
                    'sourceEntity' => 'avisEse',
                    'relationName' => 'fichier',
                ],
            ]);
        }

        return $paginator;
    }
}

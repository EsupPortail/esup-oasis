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

namespace App\Filter;

use ApiPlatform\Doctrine\Orm\Filter\AbstractFilter;
use ApiPlatform\Doctrine\Orm\Util\QueryNameGeneratorInterface;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\OpenApi\Model\Parameter;
use App\Entity\AvisEse;
use App\Repository\Query\EtatAvisEseQuery;
use Doctrine\ORM\QueryBuilder;
use Symfony\Component\Clock\ClockAwareTrait;
use Symfony\Component\TypeInfo\TypeIdentifier;

class EtatAvisEseUtilisateurFilter extends AbstractFilter
{
    use ClockAwareTrait;

    public const string PROPERTY = 'etatAvisEse';

    public static function etatValide(mixed $value): ?string
    {
        return match ($value) {
            AvisEse::ETAT_EN_COURS, AvisEse::ETAT_EN_ATTENTE, AvisEse::ETAT_AUCUN => $value,
            default => null,
        };
    }

    protected function filterProperty(
        string $property,
        $value,
        QueryBuilder $queryBuilder,
        QueryNameGeneratorInterface $queryNameGenerator,
        string $resourceClass,
        ?Operation $operation = null,
        array $context = [],
    ): void {
        $etat = self::etatValide($value);
        if ($property !== self::PROPERTY || $etat === null) {
            return;
        }

        EtatAvisEseQuery::apply(
            $queryBuilder,
            $queryNameGenerator,
            $queryBuilder->getRootAliases()[0],
            $etat,
            $this->now(),
        );
    }

    public function getDescription(string $resourceClass): array
    {
        return [
            self::PROPERTY => [
                'property' => self::PROPERTY,
                'type' => TypeIdentifier::STRING->value,
                'required' => false,
                'openapi' => new Parameter(name: self::PROPERTY, in: 'query', description: 'Etat avis ESE'),
            ],
        ];
    }
}

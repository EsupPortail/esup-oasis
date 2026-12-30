<?php

namespace App\Filter;

use ApiPlatform\Doctrine\Orm\Filter\AbstractFilter;
use ApiPlatform\Doctrine\Orm\Util\QueryNameGeneratorInterface;
use ApiPlatform\Metadata\Operation;
use Doctrine\ORM\QueryBuilder;
use Symfony\Component\TypeInfo\TypeIdentifier;

class AccompagnementBeneficiaireFilter extends AbstractFilter
{
    private const string PROPERTY = 'beneficiaires.avecAccompagnement';

    protected function filterProperty(
        string $property,
        mixed $value,
        QueryBuilder $queryBuilder,
        QueryNameGeneratorInterface $queryNameGenerator,
        string $resourceClass,
        ?Operation $operation = null,
        array $context = [],
    ): void {
        if ($property !== self::PROPERTY) {
            return;
        }

        $avecAccompagnement = match ($value) {
            true, 'true', '1', 1 => true,
            false, 'false', '0', 0 => false,
            default => null,
        };
        if ($avecAccompagnement === null) {
            return;
        }

        $alias = QueryBuilderJoinHelper::addJoinOnce(
            $queryBuilder,
            $queryNameGenerator,
            $queryBuilder->getRootAliases()[0],
            'beneficiaires',
        );
        $param = $queryNameGenerator->generateParameterName('avecAccompagnement');
        $queryBuilder
            ->andWhere("$alias.avecAccompagnement = :$param")
            ->setParameter($param, $avecAccompagnement);
    }

    public function getDescription(string $resourceClass): array
    {
        return [
            self::PROPERTY => [
                'property' => self::PROPERTY,
                'type' => TypeIdentifier::BOOL->value,
                'required' => false,
            ],
        ];
    }
}

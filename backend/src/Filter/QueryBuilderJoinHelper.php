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

declare(strict_types=1);

namespace App\Filter;

use ApiPlatform\Doctrine\Orm\Util\QueryNameGeneratorInterface;
use Doctrine\ORM\Query\Expr\Join;
use Doctrine\ORM\Query\Expr\Select;
use Doctrine\ORM\QueryBuilder;

final class QueryBuilderJoinHelper
{
    public static function getExistingJoin(QueryBuilder $queryBuilder, string $parentAlias, string $association): ?Join
    {
        $target = sprintf('%s.%s', $parentAlias, $association);

        foreach ($queryBuilder->getDQLPart('join') as $joins) {
            foreach ($joins as $join) {
                if ($join instanceof Join && $join->getJoin() === $target) {
                    return $join;
                }
            }
        }

        return null;
    }

    public static function addJoinOnce(
        QueryBuilder $queryBuilder,
        QueryNameGeneratorInterface $queryNameGenerator,
        string $parentAlias,
        string $association,
        string $joinType = Join::INNER_JOIN,
        ?string $conditionType = null,
        ?string $condition = null,
    ): string {
        $existingJoin = self::getExistingJoin($queryBuilder, $parentAlias, $association);
        if (null !== $existingJoin) {
            return $existingJoin->getAlias();
        }

        $alias = $queryNameGenerator->generateJoinAlias($association);
        $joinExpr = sprintf('%s.%s', $parentAlias, $association);

        if (Join::LEFT_JOIN === $joinType) {
            $queryBuilder->leftJoin($joinExpr, $alias, $conditionType, $condition);
        } else {
            $queryBuilder->innerJoin($joinExpr, $alias, $conditionType, $condition);
        }

        return $alias;
    }

    public static function addSelectOnce(QueryBuilder $queryBuilder, string $alias): void
    {
        foreach ($queryBuilder->getDQLPart('select') as $select) {
            if ($select instanceof Select && in_array($alias, $select->getParts(), true)) {
                return;
            }
        }

        $queryBuilder->addSelect($alias);
    }
}

<?php

namespace App\Repository\Query;

use ApiPlatform\Doctrine\Orm\Util\QueryNameGeneratorInterface;
use App\Entity\AvisEse;
use DateTimeImmutable;
use DateTimeInterface;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Query\Expr\Join;
use Doctrine\ORM\QueryBuilder;

final class EtatAvisEseQuery
{
    public static function apply(
        QueryBuilder $query,
        QueryNameGeneratorInterface $names,
        string $utilisateurAlias,
        string $etat,
        DateTimeInterface $date,
    ): void {
        $association = "$utilisateurAlias.avisEse";
        if ($etat === AvisEse::ETAT_AUCUN) {
            $avis = $names->generateJoinAlias('avis');
            $query->leftJoin($association, $avis)->andWhere("$avis.id IS NULL");
            return;
        }

        $actif = $names->generateJoinAlias('avisActif');
        $jour = $names->generateParameterName('jourAvis');
        $condition = "IDENTITY($actif.fichier) IS NOT NULL AND $actif.debut <= :$jour"
            . " AND ($actif.fin > :$jour OR $actif.fin IS NULL)";
        $query->setParameter($jour, DateTimeImmutable::createFromInterface($date), Types::DATE_IMMUTABLE);

        if ($etat === AvisEse::ETAT_EN_COURS) {
            $query->innerJoin($association, $actif, Join::WITH, $condition);
            return;
        }

        $avis = $names->generateJoinAlias('avis');
        $query->innerJoin($association, $avis)
            ->leftJoin($association, $actif, Join::WITH, $condition)
            ->andWhere("$actif.id IS NULL");
    }
}

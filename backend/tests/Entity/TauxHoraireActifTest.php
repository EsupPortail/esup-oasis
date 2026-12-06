<?php

/*
 * Copyright (c) 2026. Esup - Université de Bordeaux.
 *
 * This file is part of the Esup-Oasis project (https://github.com/EsupPortail/esup-oasis).
 *  For full copyright and license information please view the LICENSE file distributed with the source code.
 *
 */

declare(strict_types=1);

namespace App\Tests\Entity;

use App\Entity\TauxHoraire;
use App\Entity\TypeEvenement;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Clock\MockClock;

final class TauxHoraireActifTest extends TestCase
{
    private function taux(string $start, ?string $end, string $now = '2026-12-04 12:00:00'): TauxHoraire
    {
        $taux = new TauxHoraire();
        $taux->setDebut(new DateTimeImmutable($start));
        $taux->setFin($end === null ? null : new DateTimeImmutable($end));
        $taux->setMontant('15.00');
        $taux->setClock(new MockClock(new DateTimeImmutable($now)));

        return $taux;
    }

    public function testEstActifThroughLastDay(): void
    {
        static::assertTrue($this->taux('2026-01-01', '2026-11-30', '2026-11-30 14:30:00')->estActif());
    }

    public function testEstInactifDayAfterEnd(): void
    {
        static::assertFalse($this->taux('2026-01-01', '2026-11-30', '2026-12-01 00:00:01')->estActif());
    }

    public function testEstActifPourDateWithTimeOnLastDayOfConsecutiveRates(): void
    {
        $type = new TypeEvenement();
        $taux1 = $this->taux('2026-01-01', '2026-11-30');
        $taux2 = $this->taux('2026-12-01', null);
        $type->addTauxHoraire($taux1);
        $type->addTauxHoraire($taux2);

        static::assertSame($taux1, $type->getTauxHoraireActifPourDate(new DateTimeImmutable('2026-11-30 14:30:00')));
        static::assertSame($taux2, $type->getTauxHoraireActifPourDate(new DateTimeImmutable('2026-12-01 08:00:00')));
        static::assertNull($type->getTauxHoraireActifPourDate(new DateTimeImmutable('2025-12-31 23:59:59')));
        static::assertNull($type->getTauxHoraireActifPourDate(null));
    }
}

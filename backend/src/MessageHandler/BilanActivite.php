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

namespace App\MessageHandler;

use DateTimeInterface;

class BilanActivite
{
    public DateTimeInterface $debut;
    public DateTimeInterface $fin;

    // colonne « Boursier », selon BOURSIER_ROLE et le demandeur du bilan
    public bool $avecBoursier = false;

    /**
     * @var array<UtilisateurBilanActivite>
     */
    public array $beneficiaires;
}

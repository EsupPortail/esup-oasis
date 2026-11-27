<?php

/*
 * Copyright (c) 2026. Esup - Université de Bordeaux.
 *
 * This file is part of the Esup-Oasis project (https://github.com/EsupPortail/esup-oasis).
 *  For full copyright and license information please view the LICENSE file distributed with the source code.
 */

namespace App\Security\Voter;

use App\ApiResource\Utilisateur;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/**
 * Le témoin boursier d'un étudiant n'est visible qu'à partir du rôle choisi par l'établissement (BOURSIER_ROLE).
 */
final class VoirBoursierVoter extends Voter
{
    public function __construct(
        private readonly Security $security,
        // rôle minimum, par exemple ROLE_GESTIONNAIRE ; vide : personne, hors l'étudiant lui-même
        #[Autowire('%env(default::BOURSIER_ROLE)%')]
        private readonly ?string $roleRequis = null,
    ) {}

    protected function supports(string $attribute, mixed $subject): bool
    {
        return Utilisateur::VOIR_BOURSIER === $attribute;
    }

    protected function voteOnAttribute(
        string $attribute,
        mixed $subject,
        TokenInterface $token,
        ?Vote $vote = null,
    ): bool {
        $role = trim((string) $this->roleRequis);

        return '' !== $role && $this->security->isGranted($role);
    }
}

<?php

/*
 * Copyright (c) 2026. Esup - Université de Bordeaux.
 *
 * This file is part of the Esup-Oasis project (https://github.com/EsupPortail/esup-oasis).
 *  For full copyright and license information please view the LICENSE file distributed with the source code.
 */

namespace App\Tests\Security;

use App\ApiResource\Utilisateur;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Security\Core\User\InMemoryUser;

class VoirBoursierVoterTest extends KernelTestCase
{
    private const array GESTIONNAIRE = ['ROLE_GESTIONNAIRE'];
    private const array RENFORT = ['ROLE_RENFORT'];
    private const array ADMIN = ['ROLE_ADMIN'];

    protected function tearDown(): void
    {
        unset($_ENV['BOURSIER_ROLE']);
        parent::tearDown();
    }

    public function testNobodySeesBoursierByDefault(): void
    {
        self::assertFalse($this->peutVoir(null, self::ADMIN));
        self::assertFalse($this->peutVoir('', self::GESTIONNAIRE));
    }

    public function testGestionnaireSeesBoursierWhenRoleIsGestionnaire(): void
    {
        self::assertTrue($this->peutVoir('ROLE_GESTIONNAIRE', self::GESTIONNAIRE));
        // l'administrateur hérite du rôle de gestionnaire
        self::assertTrue($this->peutVoir('ROLE_GESTIONNAIRE', self::ADMIN));
        self::assertFalse($this->peutVoir('ROLE_GESTIONNAIRE', self::RENFORT));
    }

    public function testRenfortSeesBoursierOnlyWhenRoleIsPlanificateur(): void
    {
        self::assertTrue($this->peutVoir('ROLE_PLANIFICATEUR', self::RENFORT));
        self::assertTrue($this->peutVoir('ROLE_PLANIFICATEUR', self::GESTIONNAIRE));
    }

    public function testGestionnaireDoesNotSeeBoursierWhenRoleIsAdmin(): void
    {
        self::assertTrue($this->peutVoir('ROLE_ADMIN', self::ADMIN));
        self::assertFalse($this->peutVoir('ROLE_ADMIN', self::GESTIONNAIRE));
    }

    public function testEveryoneSeesBoursierWhenRoleIsUser(): void
    {
        self::assertTrue($this->peutVoir('ROLE_USER', ['ROLE_INTERVENANT']));
        self::assertTrue($this->peutVoir('ROLE_USER', self::RENFORT));
    }

    // vérifié pour un utilisateur donné, sans session, comme le fait le worker pour le bilan d'activité
    private function peutVoir(?string $roleRequis, array $roles): bool
    {
        if (null === $roleRequis) {
            unset($_ENV['BOURSIER_ROLE']);
        } else {
            $_ENV['BOURSIER_ROLE'] = $roleRequis;
        }
        self::ensureKernelShutdown();
        self::bootKernel();

        return self::getContainer()->get(Security::class)->isGrantedForUser(
            new InMemoryUser('utilisateur', null, $roles),
            Utilisateur::VOIR_BOURSIER,
        );
    }
}

<?php

namespace App\Tests\Unit\Entity;

use App\Entity\User;
use App\Entity\Session;
use App\Entity\Review;
use App\Entity\Coach;
use PHPUnit\Framework\TestCase;

/**
 * Tests unitaires pour l'entité User
 * 
 * TESTS ESSENTIELS (2 tests) :
 * - testGetFullName() : Logique métier pure (concaténation)
 * - testRoles() : Règle métier critique (ROLE_USER obligatoire)
 */
class UserTest extends TestCase
{
    public function testGetFullName(): void
    {
        $user = new User();
        $user->setFirstName('Jean');
        $user->setLastName('Dupont');
        
        $this->assertEquals('Jean Dupont', $user->getFullName());
    }

    public function testRoles(): void
    {
        $user = new User();
        
        $roles = $user->getRoles();
        $this->assertContains('ROLE_USER', $roles);
        
        $user->setRoles(['ROLE_ADMIN']);
        $roles = $user->getRoles();
        $this->assertContains('ROLE_USER', $roles);
        $this->assertContains('ROLE_ADMIN', $roles);
    }
}

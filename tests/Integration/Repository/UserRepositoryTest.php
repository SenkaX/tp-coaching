<?php

namespace App\Tests\Integration\Repository;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

/**
 * Tests d'intégration pour UserRepository
 * 
 * TESTS ESSENTIELS (2 tests) :
 * - testSaveUser() : persist() + flush() fonctionnent
 * - testFindUserByEmail() : Critique pour le login
 */
class UserRepositoryTest extends KernelTestCase
{
    private ?EntityManagerInterface $entityManager;
    private ?UserRepository $repository;

    protected function setUp(): void
    {
        $kernel = self::bootKernel();

        $this->entityManager = $kernel->getContainer()
            ->get('doctrine')
            ->getManager();
        
        $this->repository = $this->entityManager->getRepository(User::class);

        // Nettoyage de la base de données
        $this->entityManager->createQuery('DELETE FROM App\Entity\Review')->execute();
        $this->entityManager->createQuery('DELETE FROM App\Entity\Session')->execute();
        $this->entityManager->createQuery('DELETE FROM App\Entity\Coach')->execute();
        $this->entityManager->createQuery('DELETE FROM App\Entity\User')->execute();
    }

    public function testSaveUser(): void
    {
        $user = new User();
        $user->setEmail('test@example.com');
        $user->setFirstName('Test');
        $user->setLastName('User');
        $user->setPassword('hashed_password');

        $this->entityManager->persist($user);
        $this->entityManager->flush();

        $this->assertNotNull($user->getId());

        $savedUser = $this->repository->find($user->getId());
        $this->assertNotNull($savedUser);
        $this->assertEquals('test@example.com', $savedUser->getEmail());
        $this->assertEquals('Test User', $savedUser->getFullName());
    }

    public function testFindUserByEmail(): void
    {
        $user = new User();
        $user->setEmail('unique@example.com');
        $user->setFirstName('John');
        $user->setLastName('Doe');
        $user->setPassword('password');

        $this->entityManager->persist($user);
        $this->entityManager->flush();

        $foundUser = $this->repository->findOneBy(['email' => 'unique@example.com']);

        $this->assertNotNull($foundUser);
        $this->assertEquals('John', $foundUser->getFirstName());
        $this->assertEquals('Doe', $foundUser->getLastName());
    }

    protected function tearDown(): void
    {
        parent::tearDown();

        $this->entityManager->close();
        $this->entityManager = null;
    }
}

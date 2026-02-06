<?php

namespace App\Tests\Integration\Repository;

use App\Entity\Coach;
use App\Entity\User;
use App\Repository\CoachRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

/**
 * Tests d'intégration pour CoachRepository
 * 
 * TEST ESSENTIEL (1 test) :
 * - testCreateCoachWithUser() : Relation OneToOne User<->Coach
 */
class CoachRepositoryTest extends KernelTestCase
{
    private ?EntityManagerInterface $entityManager;
    private ?CoachRepository $repository;

    protected function setUp(): void
    {
        $kernel = self::bootKernel();

        $this->entityManager = $kernel->getContainer()
            ->get('doctrine')
            ->getManager();
        
        $this->repository = $this->entityManager->getRepository(Coach::class);

        // Nettoyage de la base de données
        $this->entityManager->createQuery('DELETE FROM App\Entity\Review')->execute();
        $this->entityManager->createQuery('DELETE FROM App\Entity\Session')->execute();
        $this->entityManager->createQuery('DELETE FROM App\Entity\Coach')->execute();
        $this->entityManager->createQuery('DELETE FROM App\Entity\User')->execute();
    }

    public function testCreateCoachWithUser(): void
    {
        $user = new User();
        $user->setEmail('coach@example.com');
        $user->setFirstName('Coach');
        $user->setLastName('Test');
        $user->setPassword('password');
        $user->setRoles(['ROLE_COACH']);

        $this->entityManager->persist($user);

        $coach = new Coach();
        $coach->setFirstName('Coach');
        $coach->setLastName('Test');
        $coach->setBio('Expert coach');
        $coach->setSpecialties('Fitness');
        $coach->setExperienceYears(5);
        $coach->setUser($user);

        $this->entityManager->persist($coach);
        $this->entityManager->flush();

        $this->assertNotNull($coach->getId());
        $savedCoach = $this->repository->find($coach->getId());
        $this->assertNotNull($savedCoach);
        $this->assertEquals('Coach Test', $savedCoach->getFullName());
        $this->assertNotNull($savedCoach->getUser());
        $this->assertEquals('coach@example.com', $savedCoach->getUser()->getEmail());
    }

    protected function tearDown(): void
    {
        parent::tearDown();

        $this->entityManager->close();
        $this->entityManager = null;
    }
}

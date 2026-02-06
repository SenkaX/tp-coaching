<?php

namespace App\Tests\E2E;

use App\Entity\User;
use App\Entity\Coach;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/**
 * Tests End-to-End (E2E) pour les parcours utilisateur complets
 */
class UserJourneyTest extends WebTestCase
{
    private function cleanDatabase(): void
    {
        $container = static::getContainer();
        $entityManager = $container->get('doctrine')->getManager();
        
        $entityManager->createQuery('DELETE FROM App\Entity\Review')->execute();
        $entityManager->createQuery('DELETE FROM App\Entity\Session')->execute();
        $entityManager->createQuery('DELETE FROM App\Entity\Coach')->execute();
        $entityManager->createQuery('DELETE FROM App\Entity\User')->execute();
    }

    /**
     * Test du parcours complet : connexion -> consultation coachs -> consultation profil
     */
    public function testCompleteUserJourney(): void
    {
        $client = static::createClient();
        $container = static::getContainer();
        $entityManager = $container->get('doctrine')->getManager();
        $passwordHasher = $container->get(UserPasswordHasherInterface::class);
        
        $this->cleanDatabase();
        
        // Création d'un utilisateur de test
        $user = new User();
        $user->setEmail('testuser@example.com');
        $user->setFirstName('Test');
        $user->setLastName('User');
        $user->setPassword($passwordHasher->hashPassword($user, 'password123'));
        $user->setRoles(['ROLE_USER']);
        $entityManager->persist($user);
        
        // Création d'un coach pour consultation
        $coachUser = new User();
        $coachUser->setEmail('coach.journey@example.com');
        $coachUser->setFirstName('Expert');
        $coachUser->setLastName('Coach');
        $coachUser->setPassword($passwordHasher->hashPassword($coachUser, 'password123'));
        $coachUser->setRoles(['ROLE_COACH']);
        $entityManager->persist($coachUser);
        
        $coach = new Coach();
        $coach->setFirstName('Expert');
        $coach->setLastName('Coach');
        $coach->setBio('Coach expert en musculation');
        $coach->setSpecialties('Musculation, CrossFit');
        $coach->setExperienceYears(10);
        $coach->setUser($coachUser);
        $entityManager->persist($coach);
        $entityManager->flush();
        
        $client->loginUser($user);
        
        $crawler = $client->request('GET', '/'); 
        $this->assertResponseIsSuccessful();
        
        $crawler = $client->request('GET', '/coach/');
        $this->assertResponseIsSuccessful();
        
        $crawler = $client->request('GET', '/coach/' . $coach->getId());
        $this->assertResponseIsSuccessful();
        
        $crawler = $client->request('GET', '/user/profile');
        $this->assertResponseIsSuccessful();
    }
}

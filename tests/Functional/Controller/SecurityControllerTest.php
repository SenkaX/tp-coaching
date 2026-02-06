<?php

namespace App\Tests\Functional\Controller;

use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/**
 * Tests fonctionnels pour le système d'authentification
 * 
 * TESTS ESSENTIELS (3 tests) :
 * - testLoginWithValidCredentials() : Login réussi
 * - testLoginWithInvalidCredentials() : Login échoué
 * - testBannedUserCannotAccess() : Sécurité ROLE_BANNED
 */
class SecurityControllerTest extends WebTestCase
{
    private function createUser(string $email, string $password, array $roles = ['ROLE_USER']): User
    {
        $container = static::getContainer();
        $entityManager = $container->get('doctrine')->getManager();
        $passwordHasher = $container->get(UserPasswordHasherInterface::class);

        $user = new User();
        $user->setEmail($email);
        $user->setFirstName('Test');
        $user->setLastName('User');
        $user->setPassword($passwordHasher->hashPassword($user, $password));
        $user->setRoles($roles);

        $entityManager->persist($user);
        $entityManager->flush();

        return $user;
    }

    private function cleanDatabase(): void
    {
        $container = static::getContainer();
        $entityManager = $container->get('doctrine')->getManager();
        
        $entityManager->createQuery('DELETE FROM App\Entity\Review')->execute();
        $entityManager->createQuery('DELETE FROM App\Entity\Session')->execute();
        $entityManager->createQuery('DELETE FROM App\Entity\Coach')->execute();
        $entityManager->createQuery('DELETE FROM App\Entity\User')->execute();
    }



    public function testLoginWithValidCredentials(): void
    {
        $client = static::createClient();
        $this->cleanDatabase();
        
        $this->createUser('test@example.com', 'password123');
        
        $crawler = $client->request('GET', '/login');
        
        $form = $crawler->selectButton('Se connecter')->form([
            '_username' => 'test@example.com',
            '_password' => 'password123',
        ]);
        
        $client->submit($form);
        
        $this->assertResponseRedirects('/');
    }

    public function testLoginWithInvalidCredentials(): void
    {
        $client = static::createClient();
        
        $crawler = $client->request('GET', '/login');
        
        $form = $crawler->selectButton('Se connecter')->form([
            '_username' => 'wrong@example.com',
            '_password' => 'wrongpassword',
        ]);
        
        $client->submit($form);
        
        $this->assertResponseRedirects('/login');
    }

    public function testBannedUserCannotAccess(): void
    {
        $client = static::createClient();
        $this->cleanDatabase();
        
        $user = $this->createUser('banned@example.com', 'password123', ['ROLE_BANNED']);
        
        $client->loginUser($user);
        
        $client->request('GET', '/');
        
        $this->assertResponseStatusCodeSame(403);
    }
}

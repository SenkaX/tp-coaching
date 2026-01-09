<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Entity\Coach;
use App\Entity\Programme;
use App\Entity\Session;
use App\Entity\Review;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private UserPasswordHasherInterface $hasher;

    public function __construct(UserPasswordHasherInterface $hasher)
    {
        $this->hasher = $hasher;
    }

    public function load(ObjectManager $manager): void
    {
        // Création des utilisateurs avec les 3 rôles
        
        // 1. ADMIN
        $admin = new User();
        $admin->setEmail('admin@tpcoaching.com');
        $admin->setPassword($this->hasher->hashPassword($admin, 'admin123'));
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setFirstName('Admin');
        $admin->setLastName('Principal');
        $manager->persist($admin);

        // 2. UTILISATEURS NORMAUX
        $users = [];
        $firstNames = ['Marie', 'Pierre', 'Sophie', 'Thomas', 'Julie', 'Lucas', 'Emma', 'Nicolas'];
        $lastNames = ['Dupont', 'Martin', 'Bernard', 'Dubois', 'Laurent', 'Simon', 'Michel', 'Lefebvre'];

        for ($i = 0; $i < 8; $i++) {
            $user = new User();
            $user->setEmail(strtolower($firstNames[$i]) . '@example.com');
            $user->setPassword($this->hasher->hashPassword($user, 'password'));
            $user->setRoles(['ROLE_USER']);
            $user->setFirstName($firstNames[$i]);
            $user->setLastName($lastNames[$i]);
            $manager->persist($user);
            $users[] = $user;
        }

        // 3. UTILISATEUR BANNI
        $banned = new User();
        $banned->setEmail('banned@example.com');
        $banned->setPassword($this->hasher->hashPassword($banned, 'password'));
        $banned->setRoles(['ROLE_BANNED']);
        $banned->setFirstName('User');
        $banned->setLastName('Banned');
        $manager->persist($banned);

        // Création des COACHS (lié à des Users)
        $coaches = [];
        $coachData = [
            [
                'firstName' => 'Jean',
                'lastName' => 'Dupuis',
                'bio' => 'Coach sportif spécialisé en musculation et perte de poids avec 10 ans d\'expérience. Ancien athlète olympique.',
                'specialties' => 'Musculation, Perte de poids, Nutrition',
                'experience' => 10,
                'email' => 'jean.dupuis@tpcoaching.com'
            ],
            [
                'firstName' => 'Sarah',
                'lastName' => 'Moreau',
                'bio' => 'Experte en yoga et bien-être. Certifiée en méditation et gestion du stress.',
                'specialties' => 'Yoga, Méditation, Bien-être',
                'experience' => 7,
                'email' => 'sarah.moreau@tpcoaching.com'
            ],
            [
                'firstName' => 'Marc',
                'lastName' => 'Leroy',
                'bio' => 'Coach en développement personnel et coaching de vie. Spécialisé dans la confiance en soi.',
                'specialties' => 'Développement personnel, Motivation, Confiance',
                'experience' => 12,
                'email' => 'marc.leroy@tpcoaching.com'
            ],
            [
                'firstName' => 'Amélie',
                'lastName' => 'Garnier',
                'bio' => 'Nutritionniste et coach santé. Spécialisée dans les programmes de remise en forme.',
                'specialties' => 'Nutrition, Santé, Fitness',
                'experience' => 8,
                'email' => 'amelie.garnier@tpcoaching.com'
            ]
        ];

        foreach ($coachData as $data) {
            // Créer un User pour le coach
            $userCoach = new User();
            $userCoach->setEmail($data['email']);
            $userCoach->setPassword($this->hasher->hashPassword($userCoach, 'coach123'));
            $userCoach->setRoles(['ROLE_COACH', 'ROLE_USER']);
            $userCoach->setFirstName($data['firstName']);
            $userCoach->setLastName($data['lastName']);
            $manager->persist($userCoach);

            // Créer le profil Coach
            $coach = new Coach();
            $coach->setFirstName($data['firstName']);
            $coach->setLastName($data['lastName']);
            $coach->setBio($data['bio']);
            $coach->setSpecialties($data['specialties']);
            $coach->setExperienceYears($data['experience']);
            $coach->setUser($userCoach);
            $manager->persist($coach);
            $coaches[] = $coach;
        }

        // Création des PROGRAMMES
        $programmes = [];
        $programmeData = [
            [
                'name' => 'Programme Musculation Débutant',
                'description' => 'Programme complet pour débuter la musculation. Inclut des exercices de base, conseils nutritionnels et suivi personnalisé.',
                'weeks' => 8,
                'difficulty' => 'Débutant',
                'price' => '149.99'
            ],
            [
                'name' => 'Transformation Complète 12 semaines',
                'description' => 'Programme intensif de transformation physique incluant musculation, cardio, et plan nutritionnel détaillé.',
                'weeks' => 12,
                'difficulty' => 'Intermédiaire',
                'price' => '299.99'
            ],
            [
                'name' => 'Yoga & Méditation - Sérénité',
                'description' => 'Apprenez les fondamentaux du yoga et de la méditation pour réduire le stress et améliorer votre bien-être.',
                'weeks' => 6,
                'difficulty' => 'Débutant',
                'price' => '129.99'
            ],
            [
                'name' => 'Perte de Poids Efficace',
                'description' => 'Programme combinant exercices cardio, renforcement musculaire et coaching nutritionnel pour une perte de poids durable.',
                'weeks' => 10,
                'difficulty' => 'Tous niveaux',
                'price' => '199.99'
            ],
            [
                'name' => 'Coaching Vie Professionnelle',
                'description' => 'Développez votre potentiel professionnel, gagnez en confiance et atteignez vos objectifs de carrière.',
                'weeks' => 8,
                'difficulty' => 'Tous niveaux',
                'price' => '349.99'
            ],
            [
                'name' => 'Fitness Avancé - Performance',
                'description' => 'Pour les athlètes confirmés cherchant à repousser leurs limites. Programme haute intensité.',
                'weeks' => 16,
                'difficulty' => 'Avancé',
                'price' => '449.99'
            ]
        ];

        foreach ($programmeData as $data) {
            $programme = new Programme();
            $programme->setName($data['name']);
            $programme->setDescription($data['description']);
            $programme->setDurationWeeks($data['weeks']);
            $programme->setDifficulty($data['difficulty']);
            $programme->setPrice($data['price']);
            $manager->persist($programme);
            $programmes[] = $programme;
        }

        // Création des SESSIONS
        $statuses = ['planned', 'completed', 'cancelled'];
        $now = new \DateTime();

        for ($i = 0; $i < 20; $i++) {
            $session = new Session();
            
            // Date aléatoire (passée, présente ou future)
            $daysOffset = rand(-30, 30);
            $scheduledDate = (clone $now)->modify("$daysOffset days")->setTime(rand(8, 18), 0);
            
            $session->setScheduledAt($scheduledDate);
            $session->setDuration(rand(30, 120)); // 30 à 120 minutes
            
            // Status basé sur la date
            if ($daysOffset < 0) {
                $session->setStatus(rand(0, 10) > 2 ? 'completed' : 'cancelled');
            } else {
                $session->setStatus('planned');
            }
            
            $session->setNotes($session->getStatus() === 'completed' ? 'Séance productive. Objectifs atteints.' : null);
            $session->setCoach($coaches[array_rand($coaches)]);
            $session->setProgramme($programmes[array_rand($programmes)]);
            $session->setUser($users[array_rand($users)]);
            
            $manager->persist($session);
        }

        // Création des REVIEWS
        $comments = [
            'Excellent coach ! Très à l\'écoute et motivant.',
            'Programme adapté à mes besoins. Résultats visibles rapidement.',
            'Je recommande vivement, très professionnel.',
            'Bon suivi mais un peu cher pour ce que c\'est.',
            'Transformation incroyable en quelques semaines !',
            'Coach sympa mais manque parfois de ponctualité.',
            'Parfait pour les débutants, explications claires.',
            'Très satisfait du programme, je continue !',
        ];

        foreach ($coaches as $coach) {
            // Chaque coach reçoit entre 2 et 5 avis
            $nbReviews = rand(2, 5);
            for ($i = 0; $i < $nbReviews; $i++) {
                $review = new Review();
                $review->setRating(rand(3, 5)); // Notes entre 3 et 5 étoiles
                $review->setComment($comments[array_rand($comments)]);
                $review->setUser($users[array_rand($users)]);
                $review->setCoach($coach);
                $manager->persist($review);
            }
        }

        $manager->flush();
    }
}

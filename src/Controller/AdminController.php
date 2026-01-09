<?php

namespace App\Controller;

use App\Repository\CoachRepository;
use App\Repository\ProgrammeRepository;
use App\Repository\SessionRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin')]
#[IsGranted('ROLE_ADMIN')]
class AdminController extends AbstractController
{
    #[Route('/dashboard', name: 'admin_dashboard')]
    public function dashboard(
        UserRepository $userRepo,
        CoachRepository $coachRepo,
        ProgrammeRepository $programmeRepo,
        SessionRepository $sessionRepo
    ): Response
    {
        $stats = [
            'users' => count($userRepo->findAll()),
            'coaches' => count($coachRepo->findAll()),
            'programmes' => count($programmeRepo->findAll()),
            'sessions' => count($sessionRepo->findAll()),
        ];

        return $this->render('admin/dashboard.html.twig', [
            'stats' => $stats,
        ]);
    }
}

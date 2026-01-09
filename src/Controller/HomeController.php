<?php

namespace App\Controller;

use App\Repository\CoachRepository;
use App\Repository\ProgrammeRepository;
use App\Repository\ReviewRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(
        CoachRepository $coachRepo,
        ProgrammeRepository $programmeRepo,
        ReviewRepository $reviewRepo
    ): Response
    {
        $coaches = $coachRepo->findTopRated(3);
        $programmes = $programmeRepo->findBy([], ['createdAt' => 'DESC'], 6);
        $reviews = $reviewRepo->findRecentReviews(5);

        return $this->render('home/index.html.twig', [
            'coaches' => $coaches,
            'programmes' => $programmes,
            'reviews' => $reviews,
        ]);
    }
}

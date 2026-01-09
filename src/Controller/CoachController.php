<?php

namespace App\Controller;

use App\Entity\Coach;
use App\Entity\Review;
use App\Form\CoachType;
use App\Form\ReviewType;
use App\Repository\CoachRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/coach')]
class CoachController extends AbstractController
{
    #[Route('/', name: 'coach_index', methods: ['GET'])]
    public function index(CoachRepository $coachRepository): Response
    {
        return $this->render('coach/index.html.twig', [
            'coaches' => $coachRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'coach_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $coach = new Coach();
        $form = $this->createForm(CoachType::class, $coach);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($coach);
            $entityManager->flush();

            $this->addFlash('success', 'Coach créé avec succès !');

            return $this->redirectToRoute('coach_index');
        }

        return $this->render('coach/new.html.twig', [
            'coach' => $coach,
            'form' => $form,
        ]);
    }

    #[Route('/dashboard', name: 'coach_dashboard')]
    #[IsGranted('ROLE_COACH')]
    public function dashboard(): Response
    {
        $user = $this->getUser();
        $coach = $user->getCoach();

        if (!$coach) {
            $this->addFlash('error', 'Vous n\'avez pas de profil coach.');
            return $this->redirectToRoute('app_home');
        }

        return $this->render('coach/dashboard.html.twig', [
            'coach' => $coach,
        ]);
    }

    #[Route('/edit-profile', name: 'coach_edit_profile', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_COACH')]
    public function editProfile(Request $request, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        $coach = $user->getCoach();

        if (!$coach) {
            $this->addFlash('error', 'Vous n\'avez pas de profil coach.');
            return $this->redirectToRoute('app_home');
        }

        $form = $this->createForm(CoachType::class, $coach);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Votre profil a été mis à jour avec succès !');

            return $this->redirectToRoute('coach_dashboard');
        }

        return $this->render('coach/edit_profile.html.twig', [
            'coach' => $coach,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'coach_show', methods: ['GET', 'POST'])]
    public function show(Request $request, Coach $coach, EntityManagerInterface $entityManager): Response
    {
        $review = null;
        $reviewForm = null;
        
        // Si l'utilisateur est connecté, créer le formulaire d'avis
        if ($this->getUser()) {
            $review = new Review();
            $review->setCoach($coach);
            $review->setUser($this->getUser());
            
            $reviewForm = $this->createForm(ReviewType::class, $review);
            $reviewForm->handleRequest($request);
            
            if ($reviewForm->isSubmitted() && $reviewForm->isValid()) {
                $entityManager->persist($review);
                $entityManager->flush();
                
                $this->addFlash('success', 'Votre avis a été publié avec succès !');
                
                return $this->redirectToRoute('coach_show', ['id' => $coach->getId()]);
            }
        }
        
        return $this->render('coach/show.html.twig', [
            'coach' => $coach,
            'reviewForm' => $reviewForm?->createView(),
        ]);
    }

    #[Route('/{id}/edit', name: 'coach_edit', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function edit(Request $request, Coach $coach, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(CoachType::class, $coach);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Coach modifié avec succès !');

            return $this->redirectToRoute('coach_index');
        }

        return $this->render('coach/edit.html.twig', [
            'coach' => $coach,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'coach_delete', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(Request $request, Coach $coach, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$coach->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($coach);
            $entityManager->flush();

            $this->addFlash('success', 'Coach supprimé avec succès !');
        }

        return $this->redirectToRoute('coach_index');
    }
}

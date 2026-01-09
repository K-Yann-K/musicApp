<?php

namespace App\Controller;

use App\Entity\DemandeDeban;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\DemandeDebanRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class AdminDebanController extends AbstractController
{
    #[Route('/admin/deban', name: 'admin_deban')]
    #[IsGranted('ROLE_ADMIN')]
    public function index(DemandeDebanRepository $repo): Response
    {
        return $this->render('admin/deban.html.twig', [
            'demandes' => $repo->findBy(['status' => DemandeDeban::STATUS_PENDING], ['createdAt' => 'DESC']),
        ]);
    }

    #[Route('/admin/deban/{id}/accept', name: 'admin_deban_accept', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function accept(DemandeDeban $demande, EntityManagerInterface $em): Response
    {
        $user = $demande->getUser();

        // Retire le ban : on met ROLE_USER (et on laisse Symfony ajouter ROLE_USER dans getRoles)
        $user->setRoles(['ROLE_USER']);
        $demande->setStatus(DemandeDeban::STATUS_ACCEPTED);

        $em->flush();

        return $this->redirectToRoute('admin_deban');
    }

    #[Route('/admin/deban/{id}/reject', name: 'admin_deban_reject', methods: ['POST'])]
    #[IsGranted('ROLE_ADMIN')]
    public function reject(DemandeDeban $demande, EntityManagerInterface $em): Response
    {
        $demande->setStatus(DemandeDeban::STATUS_REJECTED);
        $em->flush();

        return $this->redirectToRoute('admin_deban');
    }
}

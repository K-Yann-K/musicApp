<?php

namespace App\Controller;

use App\Entity\DemandeDeban;
use App\Repository\DemandeDebanRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class DebanController extends AbstractController
{
    #[Route('/deban', name: 'app_deban', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_BANNED')]
    public function index(
        Request $request,
        EntityManagerInterface $em,
        DemandeDebanRepository $repo
    ): Response {
        /** @var \App\Entity\User $user */
        $user = $this->getUser();

        $pending = $repo->findOneBy([
            'owner' => $user,
            'status' => DemandeDeban::STATUS_PENDING,
        ]);

        if ($pending) {
            return $this->render('deban/pending.html.twig');
        }

        if ($request->isMethod('POST')) {
            $answer = trim((string) $request->request->get('answer', ''));

            if ($answer === '') {
                $this->addFlash('error', 'Réponse obligatoire.');
                return $this->redirectToRoute('app_deban');
            }

            $demande = new DemandeDeban();
            $demande->setOwner($user);
            $demande->setEmail($user->getEmail() ?? 'unknown');
            $demande->setResponse($answer);
            $demande->setStatus(DemandeDeban::STATUS_PENDING);
            $demande->setCreatedAt(new \DateTimeImmutable());

            $em->persist($demande);
            $em->flush();

            return $this->render('deban/response.html.twig', [
                'answer' => $answer,
            ]);
        }

        return $this->render('deban/form.html.twig');
    }
}

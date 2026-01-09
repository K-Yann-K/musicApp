<?php

namespace App\Controller;

use App\Entity\Album;
use App\Form\AlbumType;
use App\Repository\AlbumRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use App\Entity\Commentaire;
use App\Form\CommentaireType;



#[Route('/album')]
final class AlbumController extends AbstractController
{
    #[Route(name: 'app_album_index', methods: ['GET'])]
    public function index(AlbumRepository $albumRepository): Response
    {
        return $this->render('album/index.html.twig', [
            'albums' => $albumRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_album_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_USER')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        /** @var \App\Entity\User $user */
        $user = $this->getUser();

        if (!$user || $user->getArtiste() === null) {
            throw $this->createAccessDeniedException("Vous devez avoir un profil artiste pour créer un album.");
        }

        $album = new Album();
        $album->setArtiste($user->getArtiste()); // ✅ ownership forcé

        $form = $this->createForm(AlbumType::class, $album);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($album);
            $entityManager->flush();

            return $this->redirectToRoute('app_album_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('album/new.html.twig', [
            'album' => $album,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_album_show', methods: ['GET', 'POST'])]
    public function show(
        Album $album,
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        $comment = new Commentaire();
        $form = null;

        if ($this->getUser()) {
            $comment->setAlbum($album);
            $comment->setOwner($this->getUser());
            $comment->setCreatedAt(new \DateTimeImmutable());

            $form = $this->createForm(CommentaireType::class, $comment);
            $form->handleRequest($request);

            if ($form->isSubmitted() && $form->isValid()) {
                $entityManager->persist($comment);
                $entityManager->flush();

                return $this->redirectToRoute('app_album_show', ['id' => $album->getId()]);
            }
        }

        return $this->render('album/show.html.twig', [
            'album' => $album,
            'comment_form' => $form,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_album_edit', methods: ['GET', 'POST'])]
    #[IsGranted('ALBUM_EDIT', 'album')]
    public function edit(Request $request, Album $album, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(AlbumType::class, $album);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_album_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('album/edit.html.twig', [
            'album' => $album,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_album_delete', methods: ['POST'])]
    #[IsGranted('ALBUM_DELETE', 'album')]
    public function delete(Request $request, Album $album, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$album->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($album);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_album_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/commentaire/{id}/delete', name: 'app_commentaire_delete', methods: ['POST'])]
    #[IsGranted('COMMENT_DELETE', 'commentaire')]
    public function deleteCommentaire(
        Commentaire $commentaire,
        EntityManagerInterface $entityManager
    ): Response {
        $albumId = $commentaire->getAlbum()->getId();

        $entityManager->remove($commentaire);
        $entityManager->flush();

        return $this->redirectToRoute('app_album_show', ['id' => $albumId]);
    }

}

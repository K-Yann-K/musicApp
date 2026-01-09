<?php

namespace App\Security\Voter;

use App\Entity\Album;
use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;
use Symfony\Bundle\SecurityBundle\Security;


final class AlbumVoter extends Voter
{
    public const EDIT = 'ALBUM_EDIT';
    public const DELETE = 'ALBUM_DELETE';

    public function __construct(private Security $security) {}

    protected function supports(string $attribute, mixed $subject): bool
    {
        return in_array($attribute, [self::EDIT, self::DELETE], true)
            && $subject instanceof Album;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();
        if (!$user instanceof User) {
            return false;
        }

        /** @var Album $album */
        $album = $subject;

        // ADMIN : peut seulement supprimer
        if ($attribute === self::DELETE) {
            return $this->security->isGranted('ROLE_ADMIN');
        }

        // EDIT : uniquement owner de l'artiste lié à l'album
        if ($attribute === self::EDIT) {
            $artiste = $album->getArtiste();
            if (!$artiste) {
                return false;
            }
            return $artiste->getOwner() === $user;
        }

        return false;
    }
}
<?php

namespace App\Security\Voter;

use App\Entity\Playlist;
use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

final class PlaylistVoter extends Voter
{
    public const VIEW = 'PLAYLIST_VIEW';
    public const EDIT = 'PLAYLIST_EDIT';
    public const DELETE = 'PLAYLIST_DELETE';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return in_array($attribute, [self::VIEW, self::EDIT, self::DELETE], true)
            && $subject instanceof Playlist;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $roles = $token->getRoleNames();
        $isAdmin = in_array('ROLE_ADMIN', $roles, true);

        /** @var Playlist $playlist */
        $playlist = $subject;

        // ADMIN : tout autorisé
        if ($isAdmin) {
            return true;
        }

        $user = $token->getUser();

        // VIEW : public ou owner
        if ($attribute === self::VIEW) {
            if ($playlist->isPublic()) {
                return true;
            }
            return $user instanceof User && $playlist->getOwner() === $user;
        }

        // EDIT / DELETE : owner uniquement
        if (in_array($attribute, [self::EDIT, self::DELETE], true)) {
            return $user instanceof User && $playlist->getOwner() === $user;
        }

        return false;
    }
}

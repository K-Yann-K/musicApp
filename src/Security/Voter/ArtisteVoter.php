<?php

namespace App\Security\Voter;

use App\Entity\Artiste;
use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

final class ArtisteVoter extends Voter
{
    public const EDIT = 'ARTISTE_EDIT';
    public const DELETE = 'ARTISTE_DELETE';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return in_array($attribute, [self::EDIT, self::DELETE], true)
            && $subject instanceof Artiste;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();

        if (!$user instanceof User) {
            return false;
        }

        // ADMIN = tout autorisé (sans service Security)
        if (in_array('ROLE_ADMIN', $user->getRoles(), true)) {
            return true;
        }

        /** @var Artiste $artiste */
        $artiste = $subject;

        // Owner seulement
        return $artiste->getOwner() === $user;
    }
}

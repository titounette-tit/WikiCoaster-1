<?php

namespace App\Security\Voter;

use App\Entity\Coaster;
use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\AccessDecisionManagerInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/**
 * @extends Voter<string, Coaster>
 */
final class CoasterVoter extends Voter
{
    public const EDIT = 'COASTER_EDIT';
    public const VIEW = 'COASTER_VIEW';

    public function __construct(
        private readonly AccessDecisionManagerInterface $accessDecisionManager,
    ) {
    }

    /**
     * Le voter est-il concerné par la demande ? (action + sujet)
     */
    protected function supports(string $attribute, mixed $subject): bool
    {
        return in_array($attribute, [self::EDIT, self::VIEW], true)
            && $subject instanceof Coaster;
    }

    /**
     * Logique métier : l'accès est-il accordé ?
     *
     * @param Coaster $subject
     */
    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        // Tout le monde (même un visiteur non identifié) peut voir un coaster publié
        if ($attribute === self::VIEW && $subject->isPublished()) {
            return true;
        }

        $user = $token->getUser();

        // Visiteur non identifié : aucun autre droit
        if (!$user instanceof User) {
            $vote?->addReason('Vous devez être connecté.');

            return false;
        }

        // Un administrateur a tous les droits
        if ($this->accessDecisionManager->decide($token, ['ROLE_ADMIN'])) {
            return true;
        }

        // Sinon, seul l'auteur de la fiche peut la modifier / voir si elle n'est pas publiée
        return match ($attribute) {
            self::EDIT, self::VIEW => $subject->getAuthor() === $user,
            default => false,
        };
    }
}

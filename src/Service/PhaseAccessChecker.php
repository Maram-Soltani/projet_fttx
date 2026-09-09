<?php

namespace App\Service;

use App\Entity\Projet;

/**
 * Vérifie qu'un ingénieur ne peut passer à la saisie d'une phase que si
 * la phase précédente est déjà complétée. Ordre : Étude → (Validation,
 * gérée par le chef de projet) → Prérequis → Déploiement → Réception →
 * Production.
 */
class PhaseAccessChecker
{
    /**
     * @return array{unlocked: bool, message: string}
     */
    public function check(Projet $projet, string $phase): array
    {
        return match ($phase) {
            'ETUDE' => ['unlocked' => true, 'message' => ''],

            'PREREQUIS' => $this->result(
                null !== $projet->getValidationProjet()
                    && 'VALIDE' === $projet->getValidationProjet()->getStatut(),
                "Le projet doit d'abord être validé par le chef de projet (phase 3 · Validation)."
            ),

            'DEPLOIEMENT' => $this->result(
                null !== $projet->getPrerequisProjet(),
                "Vous devez d'abord compléter les Prérequis (phase 4)."
            ),

            'RECEPTION' => $this->result(
                null !== $projet->getDeploiementProjet(),
                "Vous devez d'abord compléter le Déploiement (phase 5)."
            ),

            'PRODUCTION' => $this->result(
                null !== $projet->getReceptionProjet(),
                "Vous devez d'abord compléter la Réception des travaux (phase 6)."
            ),

            default => ['unlocked' => true, 'message' => ''],
        };
    }

    public function isUnlocked(Projet $projet, string $phase): bool
    {
        return $this->check($projet, $phase)['unlocked'];
    }

    /**
     * Pratique pour le template : renvoie l'état des 5 phases d'un coup.
     *
     * @return array<string, array{unlocked: bool, message: string}>
     */
    public function unlockedMap(Projet $projet): array
    {
        return [
            'ETUDE' => $this->check($projet, 'ETUDE'),
            'PREREQUIS' => $this->check($projet, 'PREREQUIS'),
            'DEPLOIEMENT' => $this->check($projet, 'DEPLOIEMENT'),
            'RECEPTION' => $this->check($projet, 'RECEPTION'),
            'PRODUCTION' => $this->check($projet, 'PRODUCTION'),
        ];
    }

    private function result(bool $unlocked, string $messageIfLocked): array
    {
        return ['unlocked' => $unlocked, 'message' => $unlocked ? '' : $messageIfLocked];
    }
}

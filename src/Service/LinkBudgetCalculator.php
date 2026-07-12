<?php
// src/Service/LinkBudgetCalculator.php

namespace App\Service;

class LinkBudgetCalculator
{
    private const ATTENUATION_CONNECTEUR = 0.5; // dB par connecteur
    private const ATTENUATION_EPISSURE = 0.1;   // dB par épissure

    public function calculerAttenuationTotale(
        float $longueurKm,
        float $affaiblissementLineique,
        int $nombreConnecteurs,
        int $nombreEpissures,
        ?float $attenuationConnecteur = null,
        ?float $attenuationEpissure = null
    ): float {
        $attConnecteur = $attenuationConnecteur ?? self::ATTENUATION_CONNECTEUR;
        $attEpissure = $attenuationEpissure ?? self::ATTENUATION_EPISSURE;

        return ($longueurKm * $affaiblissementLineique)
            + ($nombreConnecteurs * $attConnecteur)
            + ($nombreEpissures * $attEpissure);
    }

    public function calculerPuissanceRecue(float $puissanceEmise, float $attenuationTotale): float
    {
        return $puissanceEmise - $attenuationTotale;
    }

    public function calculerMargeDisponible(float $puissanceRecue, float $sensibiliteRecepteur): float
    {
        return $puissanceRecue - $sensibiliteRecepteur;
    }

    public function calculerDistanceMax(
        float $puissanceEmise,
        float $sensibiliteRecepteur,
        float $affaiblissementLineique,
        int $nombreConnecteurs,
        int $nombreEpissures,
        float $margeSecurite = 0.0,
        ?float $attenuationConnecteur = null,
        ?float $attenuationEpissure = null
    ): float {
        $attConnecteur = $attenuationConnecteur ?? self::ATTENUATION_CONNECTEUR;
        $attEpissure = $attenuationEpissure ?? self::ATTENUATION_EPISSURE;

        $budgetDisponible = $puissanceEmise - $sensibiliteRecepteur - $margeSecurite;
        $pertesFixes = ($nombreConnecteurs * $attConnecteur) + ($nombreEpissures * $attEpissure);

        return ($budgetDisponible - $pertesFixes) / $affaiblissementLineique;
    }

    public function calculer(array $params): array
    {
        $attenuationTotale = $this->calculerAttenuationTotale(
            $params['longueurKm'],
            $params['affaiblissementLineique'],
            $params['nombreConnecteurs'],
            $params['nombreEpissures'],
            $params['attenuationConnecteur'] ?? null,
            $params['attenuationEpissure'] ?? null
        );

        $puissanceRecue = $this->calculerPuissanceRecue($params['puissanceEmise'], $attenuationTotale);
        $margeDisponible = $this->calculerMargeDisponible($puissanceRecue, $params['sensibiliteRecepteur']);
        $distanceMax = $this->calculerDistanceMax(
            $params['puissanceEmise'],
            $params['sensibiliteRecepteur'],
            $params['affaiblissementLineique'],
            $params['nombreConnecteurs'],
            $params['nombreEpissures'],
            $params['margeSecurite'] ?? 0.0,
            $params['attenuationConnecteur'] ?? null,
            $params['attenuationEpissure'] ?? null
        );

        return [
            'attenuationTotale' => round($attenuationTotale, 2),
            'puissanceRecue' => round($puissanceRecue, 2),
            'margeDisponible' => round($margeDisponible, 2),
            'distanceMaxTheorique' => round($distanceMax, 2),
        ];
    }
}

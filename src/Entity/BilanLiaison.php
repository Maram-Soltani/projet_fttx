<?php

namespace App\Entity;

use App\Repository\BilanLiaisonRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BilanLiaisonRepository::class)]
class BilanLiaison
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?float $puissanceEmise = null;

    #[ORM\Column]
    private ?float $sensibiliteRecepteur = null;

    #[ORM\Column]
    private ?float $longueurLiaison = null;

    #[ORM\Column]
    private ?float $affaiblissementLineique = null;

    #[ORM\Column]
    private ?int $nombreConnecteurs = null;

    #[ORM\Column]
    private ?int $nombreEpissures = null;

    #[ORM\Column(nullable: true)]
    private ?float $margeSecurite = null;

    #[ORM\Column]
    private ?float $attenuationTotale = null;

    #[ORM\Column]
    private ?float $puissanceRecue = null;

    #[ORM\Column]
    private ?float $margeDisponible = null;

    #[ORM\Column]
    private ?float $distanceMaxTheorique = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $dateCalcul = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Projet $projet = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPuissanceEmise(): ?float
    {
        return $this->puissanceEmise;
    }

    public function setPuissanceEmise(float $puissanceEmise): static
    {
        $this->puissanceEmise = $puissanceEmise;

        return $this;
    }

    public function getSensibiliteRecepteur(): ?float
    {
        return $this->sensibiliteRecepteur;
    }

    public function setSensibiliteRecepteur(float $sensibiliteRecepteur): static
    {
        $this->sensibiliteRecepteur = $sensibiliteRecepteur;

        return $this;
    }

    public function getLongueurLiaison(): ?float
    {
        return $this->longueurLiaison;
    }

    public function setLongueurLiaison(float $longueurLiaison): static
    {
        $this->longueurLiaison = $longueurLiaison;

        return $this;
    }

    public function getAffaiblissementLineique(): ?float
    {
        return $this->affaiblissementLineique;
    }

    public function setAffaiblissementLineique(float $affaiblissementLineique): static
    {
        $this->affaiblissementLineique = $affaiblissementLineique;

        return $this;
    }

    public function getNombreConnecteurs(): ?int
    {
        return $this->nombreConnecteurs;
    }

    public function setNombreConnecteurs(int $nombreConnecteurs): static
    {
        $this->nombreConnecteurs = $nombreConnecteurs;

        return $this;
    }

    public function getNombreEpissures(): ?int
    {
        return $this->nombreEpissures;
    }

    public function setNombreEpissures(int $nombreEpissures): static
    {
        $this->nombreEpissures = $nombreEpissures;

        return $this;
    }

    public function getMargeSecurite(): ?float
    {
        return $this->margeSecurite;
    }

    public function setMargeSecurite(?float $margeSecurite): static
    {
        $this->margeSecurite = $margeSecurite;

        return $this;
    }

    public function getAttenuationTotale(): ?float
    {
        return $this->attenuationTotale;
    }

    public function setAttenuationTotale(float $attenuationTotale): static
    {
        $this->attenuationTotale = $attenuationTotale;

        return $this;
    }

    public function getPuissanceRecue(): ?float
    {
        return $this->puissanceRecue;
    }

    public function setPuissanceRecue(float $puissanceRecue): static
    {
        $this->puissanceRecue = $puissanceRecue;

        return $this;
    }

    public function getMargeDisponible(): ?float
    {
        return $this->margeDisponible;
    }

    public function setMargeDisponible(float $margeDisponible): static
    {
        $this->margeDisponible = $margeDisponible;

        return $this;
    }

    public function getDistanceMaxTheorique(): ?float
    {
        return $this->distanceMaxTheorique;
    }

    public function setDistanceMaxTheorique(float $distanceMaxTheorique): static
    {
        $this->distanceMaxTheorique = $distanceMaxTheorique;

        return $this;
    }

    public function getDateCalcul(): ?\DateTimeImmutable
    {
        return $this->dateCalcul;
    }

    public function setDateCalcul(\DateTimeImmutable $dateCalcul): static
    {
        $this->dateCalcul = $dateCalcul;

        return $this;
    }

    public function getProjet(): ?Projet
    {
        return $this->projet;
    }

    public function setProjet(?Projet $projet): static
    {
        $this->projet = $projet;

        return $this;
    }
}

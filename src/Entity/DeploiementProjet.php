<?php

namespace App\Entity;

use App\Repository\DeploiementProjetRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: DeploiementProjetRepository::class)]
class DeploiementProjet
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne(inversedBy: 'deploiementProjet', targetEntity: Projet::class)]
    #[ORM\JoinColumn(nullable: false, unique: true)]
    private ?Projet $projet = null;

    #[ORM\Column(length: 150, nullable: true)]
    #[Assert\NotBlank(message: "L'entreprise chargée du déploiement est obligatoire.")]
    private ?string $entrepriseDeploiement = null;

    #[ORM\Column(length: 150, nullable: true)]
    #[Assert\NotBlank(message: 'La référence du marché de déploiement est obligatoire.')]
    private ?string $marcheDeploiement = null;

    #[ORM\Column(nullable: true)]
    #[Assert\NotNull(message: 'La date de début des travaux est obligatoire.')]
    private ?\DateTimeImmutable $dateDebut = null;

    #[ORM\Column(nullable: true)]
    #[Assert\NotNull(message: 'La date de fin des travaux est obligatoire.')]
    #[Assert\GreaterThanOrEqual(
        propertyPath: 'dateDebut',
        message: 'La date de fin doit être postérieure ou égale à la date de début.'
    )]
    private ?\DateTimeImmutable $dateFin = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProjet(): ?Projet
    {
        return $this->projet;
    }

    public function setProjet(Projet $projet): static
    {
        $this->projet = $projet;

        return $this;
    }

    public function getEntrepriseDeploiement(): ?string
    {
        return $this->entrepriseDeploiement;
    }

    public function setEntrepriseDeploiement(?string $entrepriseDeploiement): static
    {
        $this->entrepriseDeploiement = $entrepriseDeploiement;

        return $this;
    }

    public function getMarcheDeploiement(): ?string
    {
        return $this->marcheDeploiement;
    }

    public function setMarcheDeploiement(?string $marcheDeploiement): static
    {
        $this->marcheDeploiement = $marcheDeploiement;

        return $this;
    }

    public function getDateDebut(): ?\DateTimeImmutable
    {
        return $this->dateDebut;
    }

    public function setDateDebut(?\DateTimeImmutable $dateDebut): static
    {
        $this->dateDebut = $dateDebut;

        return $this;
    }

    public function getDateFin(): ?\DateTimeImmutable
    {
        return $this->dateFin;
    }

    public function setDateFin(?\DateTimeImmutable $dateFin): static
    {
        $this->dateFin = $dateFin;

        return $this;
    }
}

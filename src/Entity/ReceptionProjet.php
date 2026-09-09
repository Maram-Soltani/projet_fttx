<?php

namespace App\Entity;

use App\Repository\ReceptionProjetRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ReceptionProjetRepository::class)]
class ReceptionProjet
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne(inversedBy: 'receptionProjet', targetEntity: Projet::class)]
    #[ORM\JoinColumn(nullable: false, unique: true)]
    private ?Projet $projet = null;

    #[ORM\Column(nullable: true)]
    #[Assert\NotNull(message: 'La date de réception est obligatoire.')]
    private ?\DateTimeImmutable $dateReception = null;

    #[ORM\Column(length: 20, nullable: true)]
    #[Assert\NotBlank(message: 'Le statut de réception est obligatoire.')]
    private ?string $statutReception = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $observations = null;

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

    public function getDateReception(): ?\DateTimeImmutable
    {
        return $this->dateReception;
    }

    public function setDateReception(?\DateTimeImmutable $dateReception): static
    {
        $this->dateReception = $dateReception;

        return $this;
    }

    public function getStatutReception(): ?string
    {
        return $this->statutReception;
    }

    public function setStatutReception(?string $statutReception): static
    {
        $this->statutReception = $statutReception;

        return $this;
    }

    public function getObservations(): ?string
    {
        return $this->observations;
    }

    public function setObservations(?string $observations): static
    {
        $this->observations = $observations;

        return $this;
    }
}

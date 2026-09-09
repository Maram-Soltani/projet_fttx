<?php

namespace App\Entity;

use App\Repository\ProductionMensuelleRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ProductionMensuelleRepository::class)]
#[ORM\UniqueConstraint(name: 'uniq_projet_mois', columns: ['projet_id', 'mois'])]
class ProductionMensuelle
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'productionsMensuelles', targetEntity: Projet::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?Projet $projet = null;

    #[ORM\Column(type: 'date')]
    #[Assert\NotNull(message: 'Le mois est obligatoire.')]
    private ?\DateTimeInterface $mois = null;

    #[ORM\Column]
    #[Assert\PositiveOrZero(message: 'Le nombre de clients raccordés doit être positif ou nul.')]
    private int $nombreClientsF0 = 0;

    public function getId(): ?int
    {
        return $this->id;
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

    public function getMois(): ?\DateTimeInterface
    {
        return $this->mois;
    }

    public function setMois(\DateTimeInterface $mois): static
    {
        $this->mois = $mois;

        return $this;
    }

    public function getNombreClientsF0(): int
    {
        return $this->nombreClientsF0;
    }

    public function setNombreClientsF0(int $nombreClientsF0): static
    {
        $this->nombreClientsF0 = $nombreClientsF0;

        return $this;
    }
}

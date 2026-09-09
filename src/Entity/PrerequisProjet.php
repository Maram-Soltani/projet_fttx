<?php

namespace App\Entity;

use App\Repository\PrerequisProjetRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PrerequisProjetRepository::class)]
class PrerequisProjet
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne(inversedBy: 'prerequisProjet', targetEntity: Projet::class)]
    #[ORM\JoinColumn(nullable: false, unique: true)]
    private ?Projet $projet = null;

    #[ORM\Column(length: 150, nullable: true)]
    #[Assert\NotBlank(message: "Le nom de l'entreprise est obligatoire.")]
    #[Assert\Length(max: 150)]
    private ?string $nomEntreprise = null;

    #[ORM\Column(length: 150, nullable: true)]
    #[Assert\NotBlank(message: 'La référence du marché est obligatoire.')]
    #[Assert\Length(max: 150)]
    private ?string $marche = null;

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

    public function getNomEntreprise(): ?string
    {
        return $this->nomEntreprise;
    }

    public function setNomEntreprise(?string $nomEntreprise): static
    {
        $this->nomEntreprise = $nomEntreprise;

        return $this;
    }

    public function getMarche(): ?string
    {
        return $this->marche;
    }

    public function setMarche(?string $marche): static
    {
        $this->marche = $marche;

        return $this;
    }
}

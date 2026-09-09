<?php

namespace App\Entity;

use App\Repository\EtudeProjetRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: EtudeProjetRepository::class)]
class EtudeProjet
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\OneToOne(inversedBy: 'etudeProjet', targetEntity: Projet::class)]
    #[ORM\JoinColumn(nullable: false, unique: true)]
    private ?Projet $projet = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\NotBlank(message: 'Le potentiel technique est obligatoire.')]
    private ?string $potentielTechnique = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\NotBlank(message: 'Le potentiel commercial est obligatoire.')]
    private ?string $potentielCommercial = null;

    #[ORM\Column(nullable: true)]
    #[Assert\NotNull(message: 'Le nombre de ménages est obligatoire.')]
    #[Assert\PositiveOrZero(message: 'Le nombre de ménages doit être positif ou nul.')]
    private ?int $nombreMenages = null;

    #[ORM\Column(name: 'liste_clients_a_migrer', type: Types::TEXT, nullable: true)]
    #[Assert\NotBlank(message: 'La liste des clients à migrer est obligatoire.')]
    private ?string $listeClientsAMigrer = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 12, scale: 3, nullable: true)]
    #[Assert\NotBlank(message: 'Le coût du génie civil est obligatoire.')]
    #[Assert\PositiveOrZero(message: 'Le coût du génie civil doit être positif ou nul.')]
    private ?string $coutGC = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 12, scale: 3, nullable: true)]
    #[Assert\NotBlank(message: 'Le coût de prestation est obligatoire.')]
    #[Assert\PositiveOrZero(message: 'Le coût de prestation doit être positif ou nul.')]
    private ?string $coutPrestation = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 12, scale: 3, nullable: true)]
    #[Assert\NotBlank(message: 'Le coût du matériel est obligatoire.')]
    #[Assert\PositiveOrZero(message: 'Le coût du matériel doit être positif ou nul.')]
    private ?string $coutMateriel = null;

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

    public function getPotentielTechnique(): ?string
    {
        return $this->potentielTechnique;
    }

    public function setPotentielTechnique(?string $potentielTechnique): static
    {
        $this->potentielTechnique = $potentielTechnique;

        return $this;
    }

    public function getPotentielCommercial(): ?string
    {
        return $this->potentielCommercial;
    }

    public function setPotentielCommercial(?string $potentielCommercial): static
    {
        $this->potentielCommercial = $potentielCommercial;

        return $this;
    }

    public function getNombreMenages(): ?int
    {
        return $this->nombreMenages;
    }

    public function setNombreMenages(?int $nombreMenages): static
    {
        $this->nombreMenages = $nombreMenages;

        return $this;
    }

    public function getListeClientsAMigrer(): ?string
    {
        return $this->listeClientsAMigrer;
    }

    public function setListeClientsAMigrer(?string $listeClientsAMigrer): static
    {
        $this->listeClientsAMigrer = $listeClientsAMigrer;

        return $this;
    }

    public function getCoutGC(): ?string
    {
        return $this->coutGC;
    }

    public function setCoutGC(?string $coutGC): static
    {
        $this->coutGC = $coutGC;

        return $this;
    }

    public function getCoutPrestation(): ?string
    {
        return $this->coutPrestation;
    }

    public function setCoutPrestation(?string $coutPrestation): static
    {
        $this->coutPrestation = $coutPrestation;

        return $this;
    }

    public function getCoutMateriel(): ?string
    {
        return $this->coutMateriel;
    }

    public function setCoutMateriel(?string $coutMateriel): static
    {
        $this->coutMateriel = $coutMateriel;

        return $this;
    }
}

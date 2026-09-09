<?php

namespace App\Entity;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;
use App\Repository\ProjetRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProjetRepository::class)]
class Projet
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(name: 'nom_projet', length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 50)]
    private ?string $reference = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $dateCreation = null;

    #[ORM\Column(length: 30)]
    private ?string $statut = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $localisation = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(name: 'nom_client', length: 150, nullable: true)]
    private ?string $nomClient = null;

    #[ORM\ManyToOne(inversedBy: 'projets')]
    #[ORM\JoinColumn(nullable: true)]
    private ?Region $region = null;

    #[ORM\Column(length: 20)]
    private ?string $phaseActuelle = 'IDEE';

    #[ORM\OneToMany(mappedBy: 'projet', targetEntity: BilanLiaison::class)]
    private Collection $bilanLiaisons;

    #[ORM\ManyToOne(inversedBy: 'projets')]
    #[ORM\JoinColumn(name: 'created_by', nullable: false)]
    private ?Utilisateur $createdBy = null;

    #[ORM\OneToOne(mappedBy: 'projet', targetEntity: EtudeProjet::class, cascade: ['persist', 'remove'])]
    private ?EtudeProjet $etudeProjet = null;

    #[ORM\OneToOne(mappedBy: 'projet', targetEntity: ValidationProjet::class, cascade: ['persist', 'remove'])]
    private ?ValidationProjet $validationProjet = null;

    #[ORM\OneToOne(mappedBy: 'projet', targetEntity: PrerequisProjet::class, cascade: ['persist', 'remove'])]
    private ?PrerequisProjet $prerequisProjet = null;

    #[ORM\OneToOne(mappedBy: 'projet', targetEntity: DeploiementProjet::class, cascade: ['persist', 'remove'])]
    private ?DeploiementProjet $deploiementProjet = null;

    #[ORM\OneToOne(mappedBy: 'projet', targetEntity: ReceptionProjet::class, cascade: ['persist', 'remove'])]
    private ?ReceptionProjet $receptionProjet = null;

    /**
     * @var Collection<int, ProductionMensuelle>
     */
    #[ORM\OneToMany(mappedBy: 'projet', targetEntity: ProductionMensuelle::class, cascade: ['persist', 'remove'])]
    private Collection $productionsMensuelles;

    public function __construct()
    {
        $this->bilanLiaisons = new ArrayCollection();
        $this->productionsMensuelles = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getReference(): ?string
    {
        return $this->reference;
    }

    public function setReference(string $reference): static
    {
        $this->reference = $reference;

        return $this;
    }

    public function getDateCreation(): ?\DateTimeImmutable
    {
        return $this->dateCreation;
    }

    public function setDateCreation(\DateTimeImmutable $dateCreation): static
    {
        $this->dateCreation = $dateCreation;

        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getLocalisation(): ?string
    {
        return $this->localisation;
    }

    public function setLocalisation(?string $localisation): static
    {
        $this->localisation = $localisation;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getNomClient(): ?string
    {
        return $this->nomClient;
    }

    public function setNomClient(?string $nomClient): static
    {
        $this->nomClient = $nomClient;

        return $this;
    }

    public function getRegion(): ?Region
    {
        return $this->region;
    }

    public function setRegion(?Region $region): static
    {
        $this->region = $region;

        return $this;
    }

    public function getPhaseActuelle(): ?string
    {
        return $this->phaseActuelle;
    }

    public function setPhaseActuelle(string $phaseActuelle): static
    {
        $this->phaseActuelle = $phaseActuelle;

        return $this;
    }

    public function getCreatedBy(): ?Utilisateur
    {
        return $this->createdBy;
    }

    public function setCreatedBy(?Utilisateur $createdBy): static
    {
        $this->createdBy = $createdBy;

        return $this;
    }

    /**
     * @return Collection<int, BilanLiaison>
     */
    public function getBilanLiaisons(): Collection
    {
        return $this->bilanLiaisons;
    }

    public function addBilanLiaison(BilanLiaison $bilanLiaison): static
    {
        if (!$this->bilanLiaisons->contains($bilanLiaison)) {
            $this->bilanLiaisons->add($bilanLiaison);
            $bilanLiaison->setProjet($this);
        }

        return $this;
    }

    public function removeBilanLiaison(BilanLiaison $bilanLiaison): static
    {
        if ($this->bilanLiaisons->removeElement($bilanLiaison)) {
            if ($bilanLiaison->getProjet() === $this) {
                $bilanLiaison->setProjet(null);
            }
        }

        return $this;
    }

    public function getEtudeProjet(): ?EtudeProjet
    {
        return $this->etudeProjet;
    }

    public function setEtudeProjet(EtudeProjet $etudeProjet): static
    {
        if ($etudeProjet->getProjet() !== $this) {
            $etudeProjet->setProjet($this);
        }
        $this->etudeProjet = $etudeProjet;

        return $this;
    }

    public function getValidationProjet(): ?ValidationProjet
    {
        return $this->validationProjet;
    }

    public function setValidationProjet(ValidationProjet $validationProjet): static
    {
        if ($validationProjet->getProjet() !== $this) {
            $validationProjet->setProjet($this);
        }
        $this->validationProjet = $validationProjet;

        return $this;
    }

    public function getPrerequisProjet(): ?PrerequisProjet
    {
        return $this->prerequisProjet;
    }

    public function setPrerequisProjet(PrerequisProjet $prerequisProjet): static
    {
        if ($prerequisProjet->getProjet() !== $this) {
            $prerequisProjet->setProjet($this);
        }
        $this->prerequisProjet = $prerequisProjet;

        return $this;
    }

    public function getDeploiementProjet(): ?DeploiementProjet
    {
        return $this->deploiementProjet;
    }

    public function setDeploiementProjet(DeploiementProjet $deploiementProjet): static
    {
        if ($deploiementProjet->getProjet() !== $this) {
            $deploiementProjet->setProjet($this);
        }
        $this->deploiementProjet = $deploiementProjet;

        return $this;
    }

    public function getReceptionProjet(): ?ReceptionProjet
    {
        return $this->receptionProjet;
    }

    public function setReceptionProjet(ReceptionProjet $receptionProjet): static
    {
        if ($receptionProjet->getProjet() !== $this) {
            $receptionProjet->setProjet($this);
        }
        $this->receptionProjet = $receptionProjet;

        return $this;
    }

    /**
     * @return Collection<int, ProductionMensuelle>
     */
    public function getProductionsMensuelles(): Collection
    {
        return $this->productionsMensuelles;
    }

    public function addProductionsMensuelle(ProductionMensuelle $production): static
    {
        if (!$this->productionsMensuelles->contains($production)) {
            $this->productionsMensuelles->add($production);
            $production->setProjet($this);
        }

        return $this;
    }

    public function removeProductionsMensuelle(ProductionMensuelle $production): static
    {
        if ($this->productionsMensuelles->removeElement($production)) {
            if ($production->getProjet() === $this) {
                $production->setProjet(null);
            }
        }

        return $this;
    }
}

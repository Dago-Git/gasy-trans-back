<?php

namespace App\Entity;

use App\Repository\VoitureRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: VoitureRepository::class)]
class Voiture
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Le matricule est obligatoire.")]
    private ?string $matriculeVoiture = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Le nom du chauffeur est obligatoire.")]
    private ?string $nomChauffeur = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "La ligne est obligatoire.")]
    private ?string $ligne = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: "Le nombre de place est obligatoire.")]
    #[Assert\Positive(message: "Le nombre de place doit être positif.")]
    private ?int $nombrePlace = null;

    #[ORM\OneToMany(mappedBy: 'voiture', targetEntity: Place::class, orphanRemoval: true)]
    private Collection $places;

    public function __construct()
    {
        $this->places = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMatriculeVoiture(): ?string
    {
        return $this->matriculeVoiture;
    }

    public function setMatriculeVoiture(string $matriculeVoiture): static
    {
        $this->matriculeVoiture = $matriculeVoiture;

        return $this;
    }

    public function getNomChauffeur(): ?string
    {
        return $this->nomChauffeur;
    }

    public function setNomChauffeur(string $nomChauffeur): static
    {
        $this->nomChauffeur = $nomChauffeur;

        return $this;
    }

    public function getLigne(): ?string
    {
        return $this->ligne;
    }

    public function setLigne(string $ligne): static
    {
        $this->ligne = $ligne;

        return $this;
    }

    public function getNombrePlace(): ?int
    {
        return $this->nombrePlace;
    }

    public function setNombrePlace(int $nombrePlace): static
    {
        $this->nombrePlace = $nombrePlace;

        return $this;
    }

    /**
     * @return Collection<int, Place>
     */
    public function getPlaces(): Collection
    {
        return $this->places;
    }

    public function addPlace(Place $place): static
    {
        if (!$this->places->contains($place)) {
            $this->places->add($place);
            $place->setVoiture($this);
        }

        return $this;
    }

    public function removePlace(Place $place): static
    {
        if ($this->places->removeElement($place)) {
            // set the owning side to null (unless already changed)
            if ($place->getVoiture() === $this) {
                $place->setVoiture(null);
            }
        }

        return $this;
    }
}

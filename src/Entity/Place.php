<?php

namespace App\Entity;

use App\Repository\PlaceRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: PlaceRepository::class)]
class Place
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: "La voiture est obligatoire.")]
    private ?Voiture $voiture = null;

    #[ORM\Column]
    #[Assert\NotNull(message: "Le numéro de place est obligatoire.")]
    #[Assert\Positive(message: "Le numéro de place doit être positif.")]
    private ?int $numeroPlace = null;

    #[ORM\Column(length: 20)]
    #[Assert\Choice(choices: ['active', 'maintenance'], message: "Statut invalide.")]
    private ?string $statusPlace = 'active';

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getVoiture(): ?Voiture
    {
        return $this->voiture;
    }

    public function setVoiture(?Voiture $voiture): static
    {
        $this->voiture = $voiture;

        return $this;
    }

    public function getNumeroPlace(): ?int
    {
        return $this->numeroPlace;
    }

    public function setNumeroPlace(int $numeroPlace): static
    {
        $this->numeroPlace = $numeroPlace;

        return $this;
    }

    public function getStatusPlace(): ?string
    {
        return $this->statusPlace;
    }

    public function setStatusPlace(string $statusPlace): static
    {
        $this->statusPlace = $statusPlace;

        return $this;
    }
}

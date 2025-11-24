<?php

namespace App\Entity;

use App\Repository\ReservationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ReservationRepository::class)]
class Reservation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $client = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Voyage $voyage = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $dateReservation = null;

    #[ORM\Column]
    #[Assert\Positive(message: "Le nombre de places doit être au moins 1.")]
    private ?int $nombrePlaces = null;

    #[ORM\Column(length: 20)]
    #[Assert\Choice(choices: ['en_attente', 'confirme', 'annule'], message: "Statut invalide.")]
    private ?string $statut = 'en_attente';

    #[ORM\Column]
    private ?float $prixTotal = null;

    #[ORM\OneToMany(mappedBy: 'reservation', targetEntity: ReservationPlace::class, cascade: ['persist', 'remove'])]
    private Collection $reservationPlaces;

    public function __construct()
    {
        $this->dateReservation = new \DateTimeImmutable();
        $this->reservationPlaces = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getClient(): ?User
    {
        return $this->client;
    }

    public function setClient(?User $client): static
    {
        $this->client = $client;

        return $this;
    }

    public function getVoyage(): ?Voyage
    {
        return $this->voyage;
    }

    public function setVoyage(?Voyage $voyage): static
    {
        $this->voyage = $voyage;

        return $this;
    }

    public function getDateReservation(): ?\DateTimeImmutable
    {
        return $this->dateReservation;
    }

    public function setDateReservation(\DateTimeImmutable $dateReservation): static
    {
        $this->dateReservation = $dateReservation;

        return $this;
    }

    public function getNombrePlaces(): ?int
    {
        return $this->nombrePlaces;
    }

    public function setNombrePlaces(int $nombrePlaces): static
    {
        $this->nombrePlaces = $nombrePlaces;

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

    public function getPrixTotal(): ?float
    {
        return $this->prixTotal;
    }

    public function setPrixTotal(float $prixTotal): static
    {
        $this->prixTotal = $prixTotal;

        return $this;
    }

    /**
     * @return Collection<int, ReservationPlace>
     */
    public function getReservationPlaces(): Collection
    {
        return $this->reservationPlaces;
    }

    public function addReservationPlace(ReservationPlace $reservationPlace): static
    {
        if (!$this->reservationPlaces->contains($reservationPlace)) {
            $this->reservationPlaces->add($reservationPlace);
            $reservationPlace->setReservation($this);
        }

        return $this;
    }

    public function removeReservationPlace(ReservationPlace $reservationPlace): static
    {
        if ($this->reservationPlaces->removeElement($reservationPlace)) {
            if ($reservationPlace->getReservation() === $this) {
                $reservationPlace->setReservation(null);
            }
        }

        return $this;
    }
}

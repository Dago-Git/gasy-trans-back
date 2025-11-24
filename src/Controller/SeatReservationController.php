<?php

namespace App\Controller;

use App\Entity\ReservationPlace;
use App\Repository\ReservationPlaceRepository;
use App\Repository\VoyageRepository;
use App\Repository\PlaceRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/voyages/{voyageId}/seats')]
class SeatReservationController extends AbstractController
{
    #[Route('/reserve', name: 'api_voyage_seats_reserve', methods: ['POST'])]
    public function reserveSeats(
        int $voyageId,
        Request $request,
        EntityManagerInterface $entityManager,
        VoyageRepository $voyageRepository,
        PlaceRepository $placeRepository,
        UserRepository $userRepository,
        ReservationPlaceRepository $reservationPlaceRepository
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['placeIds']) || !isset($data['clientId'])) {
            return $this->json([
                'success' => false,
                'message' => 'placeIds et clientId sont requis.'
            ], Response::HTTP_BAD_REQUEST);
        }

        $voyage = $voyageRepository->find($voyageId);
        $client = $userRepository->find($data['clientId']);

        if (!$voyage || !$client) {
            return $this->json([
                'success' => false,
                'message' => 'Voyage ou Client introuvable.'
            ], Response::HTTP_BAD_REQUEST);
        }

        $placeIds = $data['placeIds'];
        $reservedSeats = [];

        foreach ($placeIds as $placeId) {
            $place = $placeRepository->find($placeId);
            
            if (!$place) {
                continue;
            }

            // Check if seat belongs to this voyage's car
            if ($place->getVoiture()->getId() !== $voyage->getVoiture()->getId()) {
                continue;
            }

            // Check if already reserved for this voyage
            $existing = $reservationPlaceRepository->findOneBy([
                'voyage' => $voyage,
                'place' => $place
            ]);

            if ($existing && $existing->getStatut() === 'reserve') {
                continue; // Skip already reserved seats
            }

            // Create or update reservation
            if ($existing) {
                $existing->setStatut('reserve');
                $existing->setClient($client);
                $existing->setDateReservation(new \DateTimeImmutable());
                $reservationPlace = $existing;
            } else {
                $reservationPlace = new ReservationPlace();
                $reservationPlace->setVoyage($voyage);
                $reservationPlace->setPlace($place);
                $reservationPlace->setStatut('reserve');
                $reservationPlace->setClient($client);
                $reservationPlace->setDateReservation(new \DateTimeImmutable());
                $entityManager->persist($reservationPlace);
            }

            $reservedSeats[] = [
                'placeId' => $place->getId(),
                'numeroPlace' => $place->getNumeroPlace()
            ];
        }

        $entityManager->flush();

        return $this->json([
            'success' => true,
            'message' => 'Places réservées avec succès.',
            'data' => $reservedSeats
        ], Response::HTTP_CREATED);
    }

    #[Route('/{placeId}/toggle', name: 'api_voyage_seat_toggle', methods: ['POST'])]
    public function toggleSeat(
        int $voyageId,
        int $placeId,
        Request $request,
        EntityManagerInterface $entityManager,
        VoyageRepository $voyageRepository,
        PlaceRepository $placeRepository,
        UserRepository $userRepository,
        ReservationPlaceRepository $reservationPlaceRepository
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);
        
        $voyage = $voyageRepository->find($voyageId);
        $place = $placeRepository->find($placeId);

        if (!$voyage || !$place) {
            return $this->json([
                'success' => false,
                'message' => 'Voyage ou Place introuvable.'
            ], Response::HTTP_BAD_REQUEST);
        }

        // Find existing reservation
        $reservationPlace = $reservationPlaceRepository->findOneBy([
            'voyage' => $voyage,
            'place' => $place
        ]);

        if ($reservationPlace && $reservationPlace->getStatut() === 'reserve') {
            // Unreserve
            $reservationPlace->setStatut('disponible');
            $reservationPlace->setClient(null);
            $reservationPlace->setDateReservation(null);
            $newStatus = 'disponible';
        } else {
            // Reserve
            if (!isset($data['clientId'])) {
                return $this->json([
                    'success' => false,
                    'message' => 'clientId est requis pour réserver.'
                ], Response::HTTP_BAD_REQUEST);
            }

            $client = $userRepository->find($data['clientId']);
            if (!$client) {
                return $this->json([
                    'success' => false,
                    'message' => 'Client introuvable.'
                ], Response::HTTP_BAD_REQUEST);
            }

            if ($reservationPlace) {
                $reservationPlace->setStatut('reserve');
                $reservationPlace->setClient($client);
                $reservationPlace->setDateReservation(new \DateTimeImmutable());
            } else {
                $reservationPlace = new ReservationPlace();
                $reservationPlace->setVoyage($voyage);
                $reservationPlace->setPlace($place);
                $reservationPlace->setStatut('reserve');
                $reservationPlace->setClient($client);
                $reservationPlace->setDateReservation(new \DateTimeImmutable());
                $entityManager->persist($reservationPlace);
            }
            $newStatus = 'reserve';
        }

        $entityManager->flush();

        return $this->json([
            'success' => true,
            'message' => 'Statut de la place modifié.',
            'data' => [
                'placeId' => $place->getId(),
                'numeroPlace' => $place->getNumeroPlace(),
                'statut' => $newStatus
            ]
        ]);
    }

    #[Route('/available', name: 'api_voyage_seats_available', methods: ['GET'])]
    public function getAvailableSeats(
        int $voyageId,
        VoyageRepository $voyageRepository,
        ReservationPlaceRepository $reservationPlaceRepository
    ): JsonResponse {
        $voyage = $voyageRepository->find($voyageId);

        if (!$voyage) {
            return $this->json([
                'success' => false,
                'message' => 'Voyage introuvable.'
            ], Response::HTTP_NOT_FOUND);
        }

        $voiture = $voyage->getVoiture();
        $allPlaces = $voiture->getPlaces();
        
        $reservedPlaces = $reservationPlaceRepository->findBy([
            'voyage' => $voyage,
            'statut' => 'reserve'
        ]);

        $reservedIds = array_map(fn($rp) => $rp->getPlace()->getId(), $reservedPlaces);

        $availableSeats = [];
        foreach ($allPlaces as $place) {
            if (!in_array($place->getId(), $reservedIds) && $place->getStatusPlace() === 'active') {
                $availableSeats[] = [
                    'id' => $place->getId(),
                    'numeroPlace' => $place->getNumeroPlace()
                ];
            }
        }

        return $this->json([
            'success' => true,
            'data' => $availableSeats
        ]);
    }
}

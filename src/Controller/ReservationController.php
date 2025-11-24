<?php

namespace App\Controller;

use App\Entity\Reservation;
use App\Repository\ReservationRepository;
use App\Repository\VoyageRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/reservations')]
class ReservationController extends AbstractController
{
    #[Route('', name: 'api_reservations_index', methods: ['GET'])]
    public function index(ReservationRepository $reservationRepository): JsonResponse
    {
        $reservations = $reservationRepository->findAll();

        $data = [];
        foreach ($reservations as $reservation) {
            $data[] = [
                'id' => $reservation->getId(),
                'dateReservation' => $reservation->getDateReservation()->format('Y-m-d H:i:s'),
                'nombrePlaces' => $reservation->getNombrePlaces(),
                'statut' => $reservation->getStatut(),
                'prixTotal' => $reservation->getPrixTotal(),
                'client' => [
                    'id' => $reservation->getClient()->getId(),
                    'name' => $reservation->getClient()->getName(),
                    'email' => $reservation->getClient()->getEmail(),
                ],
                'voyage' => [
                    'id' => $reservation->getVoyage()->getId(),
                    'villeDepart' => $reservation->getVoyage()->getVilleDepart()->getNomVille(),
                    'villeArrive' => $reservation->getVoyage()->getVilleArrive()->getNomVille(),
                    'dateDepart' => $reservation->getVoyage()->getDateDepart()->format('Y-m-d'),
                ],
            ];
        }

        return $this->json([
            'success' => true,
            'data' => $data
        ]);
    }

    #[Route('/{id}', name: 'api_reservations_show', methods: ['GET'])]
    public function show(Reservation $reservation): JsonResponse
    {
        return $this->json([
            'success' => true,
            'data' => [
                'id' => $reservation->getId(),
                'dateReservation' => $reservation->getDateReservation()->format('Y-m-d H:i:s'),
                'nombrePlaces' => $reservation->getNombrePlaces(),
                'statut' => $reservation->getStatut(),
                'prixTotal' => $reservation->getPrixTotal(),
                'client' => [
                    'id' => $reservation->getClient()->getId(),
                    'name' => $reservation->getClient()->getName(),
                ],
                'voyage' => [
                    'id' => $reservation->getVoyage()->getId(),
                    'dateDepart' => $reservation->getVoyage()->getDateDepart()->format('Y-m-d'),
                ],
            ]
        ]);
    }

    #[Route('', name: 'api_reservations_create', methods: ['POST'])]
    public function create(
        Request $request,
        EntityManagerInterface $entityManager,
        VoyageRepository $voyageRepository,
        UserRepository $userRepository
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['voyageId']) || !isset($data['clientId']) || !isset($data['nombrePlaces'])) {
            return $this->json([
                'success' => false,
                'message' => 'Voyage, Client et Nombre de places sont requis.'
            ], Response::HTTP_BAD_REQUEST);
        }

        $voyage = $voyageRepository->find($data['voyageId']);
        $client = $userRepository->find($data['clientId']);
        $nombrePlaces = (int) $data['nombrePlaces'];

        if (!$voyage || !$client) {
            return $this->json([
                'success' => false,
                'message' => 'Voyage ou Client introuvable.'
            ], Response::HTTP_BAD_REQUEST);
        }

        if ($voyage->getPlacesRestantes() < $nombrePlaces) {
            return $this->json([
                'success' => false,
                'message' => 'Pas assez de places disponibles.'
            ], Response::HTTP_BAD_REQUEST);
        }

        // Calculate price (simplified: assuming we can get a price, or passed in request. 
        // Ideally we fetch Tarif based on Voyage route + Categorie, but Voyage doesn't have Categorie directly linked yet, 
        // or we assume Voyage uses a specific car category. For now, let's accept price or calculate dummy.)
        // To keep it robust, let's require 'prixTotal' or calculate it if we had the logic ready.
        // For this iteration, I'll require prixTotal from frontend or set a default.
        $prixTotal = isset($data['prixTotal']) ? (float) $data['prixTotal'] : 0.0;

        $reservation = new Reservation();
        $reservation->setVoyage($voyage);
        $reservation->setClient($client);
        $reservation->setNombrePlaces($nombrePlaces);
        $reservation->setPrixTotal($prixTotal);
        $reservation->setStatut('confirme'); // Auto confirm for now

        // Update Voyage places
        $voyage->setPlacesRestantes($voyage->getPlacesRestantes() - $nombrePlaces);

        $entityManager->persist($reservation);
        // Voyage is automatically updated by Doctrine identity map, but explicit persist is good practice if new
        $entityManager->flush();

        return $this->json([
            'success' => true,
            'message' => 'Réservation effectuée avec succès.',
            'data' => [
                'id' => $reservation->getId(),
                'placesRestantesVoyage' => $voyage->getPlacesRestantes()
            ]
        ], Response::HTTP_CREATED);
    }

    #[Route('/{id}/cancel', name: 'api_reservations_cancel', methods: ['POST'])]
    public function cancel(Reservation $reservation, EntityManagerInterface $entityManager): JsonResponse
    {
        if ($reservation->getStatut() === 'annule') {
            return $this->json([
                'success' => false,
                'message' => 'Réservation déjà annulée.'
            ], Response::HTTP_BAD_REQUEST);
        }

        $reservation->setStatut('annule');
        
        // Restore places
        $voyage = $reservation->getVoyage();
        $voyage->setPlacesRestantes($voyage->getPlacesRestantes() + $reservation->getNombrePlaces());

        $entityManager->flush();

        return $this->json([
            'success' => true,
            'message' => 'Réservation annulée avec succès.'
        ]);
    }
}

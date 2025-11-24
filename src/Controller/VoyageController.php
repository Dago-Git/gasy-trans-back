<?php

namespace App\Controller;

use App\Entity\Voyage;
use App\Repository\VoyageRepository;
use App\Repository\VilleRepository;
use App\Repository\VoitureRepository;
use App\Repository\ReservationPlaceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/voyages')]
class VoyageController extends AbstractController
{
    #[Route('', name: 'api_voyages_index', methods: ['GET'])]
    public function index(VoyageRepository $voyageRepository): JsonResponse
    {
        $voyages = $voyageRepository->findAll();

        $data = [];
        foreach ($voyages as $voyage) {
            $data[] = [
                'id' => $voyage->getId(),
                'dateDepart' => $voyage->getDateDepart()->format('Y-m-d'),
                'heureDepart' => $voyage->getHeureDepart()->format('H:i:s'),
                'statut' => $voyage->getStatut(),
                'placesRestantes' => $voyage->getPlacesRestantes(),
                'voiture' => [
                    'id' => $voyage->getVoiture()->getId(),
                    'matricule' => $voyage->getVoiture()->getMatriculeVoiture(),
                    'nombrePlace' => $voyage->getVoiture()->getNombrePlace(),
                ],
                'villeDepart' => [
                    'id' => $voyage->getVilleDepart()->getId(),
                    'nom' => $voyage->getVilleDepart()->getNomVille(),
                ],
                'villeArrive' => [
                    'id' => $voyage->getVilleArrive()->getId(),
                    'nom' => $voyage->getVilleArrive()->getNomVille(),
                ],
            ];
        }

        return $this->json([
            'success' => true,
            'data' => $data
        ]);
    }

    #[Route('/{id}', name: 'api_voyages_show', methods: ['GET'])]
    public function show(Voyage $voyage): JsonResponse
    {
        return $this->json([
            'success' => true,
            'data' => [
                'id' => $voyage->getId(),
                'dateDepart' => $voyage->getDateDepart()->format('Y-m-d'),
                'heureDepart' => $voyage->getHeureDepart()->format('H:i:s'),
                'statut' => $voyage->getStatut(),
                'placesRestantes' => $voyage->getPlacesRestantes(),
                'voiture' => [
                    'id' => $voyage->getVoiture()->getId(),
                    'matricule' => $voyage->getVoiture()->getMatriculeVoiture(),
                ],
                'villeDepart' => [
                    'id' => $voyage->getVilleDepart()->getId(),
                    'nom' => $voyage->getVilleDepart()->getNomVille(),
                ],
                'villeArrive' => [
                    'id' => $voyage->getVilleArrive()->getId(),
                    'nom' => $voyage->getVilleArrive()->getNomVille(),
                ],
            ]
        ]);
    }

    #[Route('/{id}/seats', name: 'api_voyages_seats', methods: ['GET'])]
    public function getSeats(Voyage $voyage, ReservationPlaceRepository $reservationPlaceRepository): JsonResponse
    {
        $voiture = $voyage->getVoiture();
        $places = $voiture->getPlaces();
        
        // Get all seat reservations for this voyage
        $seatReservations = $reservationPlaceRepository->findBy(['voyage' => $voyage]);
        
        // Map seat status
        $seatStatusMap = [];
        foreach ($seatReservations as $reservation) {
            $placeId = $reservation->getPlace()->getId();
            $seatStatusMap[$placeId] = [
                'statut' => $reservation->getStatut(),
                'client' => $reservation->getClient() ? [
                    'id' => $reservation->getClient()->getId(),
                    'name' => $reservation->getClient()->getName()
                ] : null
            ];
        }
        
        // Organize seats by rows
        $seatsData = [];
        foreach ($places as $place) {
            $placeId = $place->getId();
            $numeroPlace = $place->getNumeroPlace();
            
            // Default status from place (for maintenance)
            $statut = $place->getStatusPlace() === 'maintenance' ? 'maintenance' : 'disponible';
            $client = null;
            
            // Override with reservation status if exists
            if (isset($seatStatusMap[$placeId])) {
                $statut = $seatStatusMap[$placeId]['statut'];
                $client = $seatStatusMap[$placeId]['client'];
            }
            
            $seatsData[] = [
                'id' => $placeId,
                'numeroPlace' => $numeroPlace,
                'statut' => $statut,
                'client' => $client
            ];
        }
        
        // Sort by numero place
        usort($seatsData, function($a, $b) {
            return $a['numeroPlace'] - $b['numeroPlace'];
        });
        
        return $this->json([
            'success' => true,
            'data' => [
                'voyage' => [
                    'id' => $voyage->getId(),
                    'dateDepart' => $voyage->getDateDepart()->format('Y-m-d'),
                    'heureDepart' => $voyage->getHeureDepart()->format('H:i:s'),
                    'villeDepart' => $voyage->getVilleDepart()->getNomVille(),
                    'villeArrive' => $voyage->getVilleArrive()->getNomVille(),
                ],
                'voiture' => [
                    'id' => $voiture->getId(),
                    'matricule' => $voiture->getMatriculeVoiture(),
                    'nombrePlace' => $voiture->getNombrePlace(),
                ],
                'seats' => $seatsData
            ]
        ]);
    }

    #[Route('', name: 'api_voyages_create', methods: ['POST'])]
    public function create(
        Request $request,
        EntityManagerInterface $entityManager,
        VilleRepository $villeRepository,
        VoitureRepository $voitureRepository
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['dateDepart']) || !isset($data['heureDepart']) || !isset($data['voitureId']) || !isset($data['villeDepartId']) || !isset($data['villeArriveId'])) {
            return $this->json([
                'success' => false,
                'message' => 'Tous les champs sont requis.'
            ], Response::HTTP_BAD_REQUEST);
        }

        $voiture = $voitureRepository->find($data['voitureId']);
        $villeDepart = $villeRepository->find($data['villeDepartId']);
        $villeArrive = $villeRepository->find($data['villeArriveId']);

        if (!$voiture || !$villeDepart || !$villeArrive) {
            return $this->json([
                'success' => false,
                'message' => 'Voiture ou Ville introuvable.'
            ], Response::HTTP_BAD_REQUEST);
        }

        $voyage = new Voyage();
        $voyage->setDateDepart(new \DateTime($data['dateDepart']));
        $voyage->setHeureDepart(new \DateTime($data['heureDepart']));
        $voyage->setVoiture($voiture);
        $voyage->setVilleDepart($villeDepart);
        $voyage->setVilleArrive($villeArrive);
        
        // Initialize placesRestantes with voiture's capacity
        $voyage->setPlacesRestantes($voiture->getNombrePlace());
        $voyage->setStatut('prevu');

        $entityManager->persist($voyage);
        $entityManager->flush();

        return $this->json([
            'success' => true,
            'message' => 'Voyage créé avec succès.',
            'data' => [
                'id' => $voyage->getId(),
                'placesRestantes' => $voyage->getPlacesRestantes(),
            ]
        ], Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'api_voyages_update', methods: ['PUT'])]
    public function update(
        Request $request,
        Voyage $voyage,
        EntityManagerInterface $entityManager,
        VilleRepository $villeRepository,
        VoitureRepository $voitureRepository
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (isset($data['dateDepart'])) {
            $voyage->setDateDepart(new \DateTime($data['dateDepart']));
        }
        if (isset($data['heureDepart'])) {
            $voyage->setHeureDepart(new \DateTime($data['heureDepart']));
        }
        if (isset($data['statut'])) {
            $voyage->setStatut($data['statut']);
        }
        if (isset($data['voitureId'])) {
            $voiture = $voitureRepository->find($data['voitureId']);
            if ($voiture) {
                $voyage->setVoiture($voiture);
                // Optionally update places if not already booked, but this is complex logic.
                // For now, we assume admin handles capacity manually if car changes.
            }
        }
        if (isset($data['villeDepartId'])) {
            $villeDepart = $villeRepository->find($data['villeDepartId']);
            if ($villeDepart) $voyage->setVilleDepart($villeDepart);
        }
        if (isset($data['villeArriveId'])) {
            $villeArrive = $villeRepository->find($data['villeArriveId']);
            if ($villeArrive) $voyage->setVilleArrive($villeArrive);
        }

        $entityManager->flush();

        return $this->json([
            'success' => true,
            'message' => 'Voyage mis à jour avec succès.'
        ]);
    }

    #[Route('/{id}', name: 'api_voyages_delete', methods: ['DELETE'])]
    public function delete(Voyage $voyage, EntityManagerInterface $entityManager): JsonResponse
    {
        $entityManager->remove($voyage);
        $entityManager->flush();

        return $this->json([
            'success' => true,
            'message' => 'Voyage supprimé avec succès.'
        ]);
    }
}

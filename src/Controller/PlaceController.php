<?php

namespace App\Controller;

use App\Entity\Place;
use App\Repository\PlaceRepository;
use App\Repository\VoitureRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/places')]
class PlaceController extends AbstractController
{
    #[Route('', name: 'api_places_index', methods: ['GET'])]
    public function index(PlaceRepository $placeRepository): JsonResponse
    {
        $places = $placeRepository->findAll();

        $data = [];
        foreach ($places as $place) {
            $data[] = [
                'id' => $place->getId(),
                'numeroPlace' => $place->getNumeroPlace(),
                'statusPlace' => $place->getStatusPlace(),
                'voiture' => [
                    'id' => $place->getVoiture()->getId(),
                    'matricule' => $place->getVoiture()->getMatriculeVoiture(),
                ],
            ];
        }

        return $this->json([
            'success' => true,
            'data' => $data
        ]);
    }

    #[Route('/{id}', name: 'api_places_show', methods: ['GET'])]
    public function show(Place $place): JsonResponse
    {
        return $this->json([
            'success' => true,
            'data' => [
                'id' => $place->getId(),
                'numeroPlace' => $place->getNumeroPlace(),
                'statusPlace' => $place->getStatusPlace(),
                'voiture' => [
                    'id' => $place->getVoiture()->getId(),
                    'matricule' => $place->getVoiture()->getMatriculeVoiture(),
                ],
            ]
        ]);
    }

    #[Route('', name: 'api_places_create', methods: ['POST'])]
    public function create(
        Request $request,
        EntityManagerInterface $entityManager,
        VoitureRepository $voitureRepository
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['numeroPlace']) || !isset($data['voitureId'])) {
            return $this->json([
                'success' => false,
                'message' => 'Numéro de place et Voiture sont requis.'
            ], Response::HTTP_BAD_REQUEST);
        }

        $voiture = $voitureRepository->find($data['voitureId']);
        if (!$voiture) {
            return $this->json([
                'success' => false,
                'message' => 'Voiture introuvable.'
            ], Response::HTTP_BAD_REQUEST);
        }

        $place = new Place();
        $place->setNumeroPlace($data['numeroPlace']);
        $place->setVoiture($voiture);
        
        if (isset($data['statusPlace'])) {
            $place->setStatusPlace($data['statusPlace']);
        }

        $entityManager->persist($place);
        $entityManager->flush();

        return $this->json([
            'success' => true,
            'message' => 'Place créée avec succès.',
            'data' => [
                'id' => $place->getId(),
            ]
        ], Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'api_places_update', methods: ['PUT'])]
    public function update(
        Request $request,
        Place $place,
        EntityManagerInterface $entityManager,
        VoitureRepository $voitureRepository
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (isset($data['numeroPlace'])) {
            $place->setNumeroPlace($data['numeroPlace']);
        }
        if (isset($data['statusPlace'])) {
            $place->setStatusPlace($data['statusPlace']);
        }
        if (isset($data['voitureId'])) {
            $voiture = $voitureRepository->find($data['voitureId']);
            if ($voiture) $place->setVoiture($voiture);
        }

        $entityManager->flush();

        return $this->json([
            'success' => true,
            'message' => 'Place mise à jour avec succès.'
        ]);
    }

    #[Route('/{id}', name: 'api_places_delete', methods: ['DELETE'])]
    public function delete(Place $place, EntityManagerInterface $entityManager): JsonResponse
    {
        $entityManager->remove($place);
        $entityManager->flush();

        return $this->json([
            'success' => true,
            'message' => 'Place supprimée avec succès.'
        ]);
    }
}

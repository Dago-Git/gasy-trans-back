<?php

namespace App\Controller;

use App\Entity\Voiture;
use App\Repository\VoitureRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/voitures')]
class VoitureController extends AbstractController
{
    #[Route('', name: 'api_voitures_index', methods: ['GET'])]
    public function index(VoitureRepository $voitureRepository): JsonResponse
    {
        $voitures = $voitureRepository->findAll();

        $data = [];
        foreach ($voitures as $voiture) {
            $data[] = [
                'id' => $voiture->getId(),
                'matriculeVoiture' => $voiture->getMatriculeVoiture(),
                'nomChauffeur' => $voiture->getNomChauffeur(),
                'ligne' => $voiture->getLigne(),
                'nombrePlace' => $voiture->getNombrePlace(),
            ];
        }

        return $this->json([
            'success' => true,
            'data' => $data
        ]);
    }

    #[Route('/{id}', name: 'api_voitures_show', methods: ['GET'])]
    public function show(Voiture $voiture): JsonResponse
    {
        return $this->json([
            'success' => true,
            'data' => [
                'id' => $voiture->getId(),
                'matriculeVoiture' => $voiture->getMatriculeVoiture(),
                'nomChauffeur' => $voiture->getNomChauffeur(),
                'ligne' => $voiture->getLigne(),
                'nombrePlace' => $voiture->getNombrePlace(),
            ]
        ]);
    }

    #[Route('/{id}/places', name: 'api_voitures_places', methods: ['GET'])]
    public function getPlaces(Voiture $voiture): JsonResponse
    {
        $places = $voiture->getPlaces();
        $data = [];

        foreach ($places as $place) {
            $data[] = [
                'id' => $place->getId(),
                'numeroPlace' => $place->getNumeroPlace(),
                'statusPlace' => $place->getStatusPlace(),
            ];
        }

        return $this->json([
            'success' => true,
            'data' => $data
        ]);
    }

    #[Route('', name: 'api_voitures_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['matriculeVoiture']) || !isset($data['nomChauffeur']) || !isset($data['ligne']) || !isset($data['nombrePlace'])) {
            return $this->json([
                'success' => false,
                'message' => 'Tous les champs sont requis.'
            ], Response::HTTP_BAD_REQUEST);
        }

        $voiture = new Voiture();
        $voiture->setMatriculeVoiture($data['matriculeVoiture']);
        $voiture->setNomChauffeur($data['nomChauffeur']);
        $voiture->setLigne($data['ligne']);
        $voiture->setNombrePlace($data['nombrePlace']);

        $entityManager->persist($voiture);
        $entityManager->flush();

        return $this->json([
            'success' => true,
            'message' => 'Voiture créée avec succès.',
            'data' => [
                'id' => $voiture->getId(),
                'matriculeVoiture' => $voiture->getMatriculeVoiture(),
                'nomChauffeur' => $voiture->getNomChauffeur(),
                'ligne' => $voiture->getLigne(),
                'nombrePlace' => $voiture->getNombrePlace(),
            ]
        ], Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'api_voitures_update', methods: ['PUT'])]
    public function update(Request $request, Voiture $voiture, EntityManagerInterface $entityManager): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (isset($data['matriculeVoiture'])) {
            $voiture->setMatriculeVoiture($data['matriculeVoiture']);
        }
        if (isset($data['nomChauffeur'])) {
            $voiture->setNomChauffeur($data['nomChauffeur']);
        }
        if (isset($data['ligne'])) {
            $voiture->setLigne($data['ligne']);
        }
        if (isset($data['nombrePlace'])) {
            $voiture->setNombrePlace($data['nombrePlace']);
        }

        $entityManager->flush();

        return $this->json([
            'success' => true,
            'message' => 'Voiture mise à jour avec succès.',
            'data' => [
                'id' => $voiture->getId(),
                'matriculeVoiture' => $voiture->getMatriculeVoiture(),
                'nomChauffeur' => $voiture->getNomChauffeur(),
                'ligne' => $voiture->getLigne(),
                'nombrePlace' => $voiture->getNombrePlace(),
            ]
        ]);
    }

    #[Route('/{id}', name: 'api_voitures_delete', methods: ['DELETE'])]
    public function delete(Voiture $voiture, EntityManagerInterface $entityManager): JsonResponse
    {
        $entityManager->remove($voiture);
        $entityManager->flush();

        return $this->json([
            'success' => true,
            'message' => 'Voiture supprimée avec succès.'
        ]);
    }
}

<?php

namespace App\Controller;

use App\Entity\Tarif;
use App\Repository\TarifRepository;
use App\Repository\VilleRepository;
use App\Repository\CategorieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/tarifs')]
class TarifController extends AbstractController
{
    #[Route('', name: 'api_tarifs_index', methods: ['GET'])]
    public function index(TarifRepository $tarifRepository): JsonResponse
    {
        $tarifs = $tarifRepository->findAll();

        $data = [];
        foreach ($tarifs as $tarif) {
            $data[] = [
                'id' => $tarif->getId(),
                'prix' => $tarif->getPrix(),
                'villeDepart' => [
                    'id' => $tarif->getVilleDepart()->getId(),
                    'nom' => $tarif->getVilleDepart()->getNomVille(),
                ],
                'villeArrive' => [
                    'id' => $tarif->getVilleArrive()->getId(),
                    'nom' => $tarif->getVilleArrive()->getNomVille(),
                ],
                'categorie' => [
                    'id' => $tarif->getCategorie()->getId(),
                    'nom' => $tarif->getCategorie()->getNom(),
                ],
            ];
        }

        return $this->json([
            'success' => true,
            'data' => $data
        ]);
    }

    #[Route('/{id}', name: 'api_tarifs_show', methods: ['GET'])]
    public function show(Tarif $tarif): JsonResponse
    {
        return $this->json([
            'success' => true,
            'data' => [
                'id' => $tarif->getId(),
                'prix' => $tarif->getPrix(),
                'villeDepart' => [
                    'id' => $tarif->getVilleDepart()->getId(),
                    'nom' => $tarif->getVilleDepart()->getNomVille(),
                ],
                'villeArrive' => [
                    'id' => $tarif->getVilleArrive()->getId(),
                    'nom' => $tarif->getVilleArrive()->getNomVille(),
                ],
                'categorie' => [
                    'id' => $tarif->getCategorie()->getId(),
                    'nom' => $tarif->getCategorie()->getNom(),
                ],
            ]
        ]);
    }

    #[Route('', name: 'api_tarifs_create', methods: ['POST'])]
    public function create(
        Request $request,
        EntityManagerInterface $entityManager,
        VilleRepository $villeRepository,
        CategorieRepository $categorieRepository
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['prix']) || !isset($data['villeDepartId']) || !isset($data['villeArriveId']) || !isset($data['categorieId'])) {
            return $this->json([
                'success' => false,
                'message' => 'Tous les champs sont requis (prix, villeDepartId, villeArriveId, categorieId).'
            ], Response::HTTP_BAD_REQUEST);
        }

        $villeDepart = $villeRepository->find($data['villeDepartId']);
        $villeArrive = $villeRepository->find($data['villeArriveId']);
        $categorie = $categorieRepository->find($data['categorieId']);

        if (!$villeDepart || !$villeArrive || !$categorie) {
            return $this->json([
                'success' => false,
                'message' => 'Ville ou Catégorie introuvable.'
            ], Response::HTTP_BAD_REQUEST);
        }

        $tarif = new Tarif();
        $tarif->setPrix($data['prix']);
        $tarif->setVilleDepart($villeDepart);
        $tarif->setVilleArrive($villeArrive);
        $tarif->setCategorie($categorie);

        $entityManager->persist($tarif);
        $entityManager->flush();

        return $this->json([
            'success' => true,
            'message' => 'Tarif créé avec succès.',
            'data' => [
                'id' => $tarif->getId(),
            ]
        ], Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'api_tarifs_update', methods: ['PUT'])]
    public function update(
        Request $request,
        Tarif $tarif,
        EntityManagerInterface $entityManager,
        VilleRepository $villeRepository,
        CategorieRepository $categorieRepository
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (isset($data['prix'])) {
            $tarif->setPrix($data['prix']);
        }
        if (isset($data['villeDepartId'])) {
            $villeDepart = $villeRepository->find($data['villeDepartId']);
            if ($villeDepart) $tarif->setVilleDepart($villeDepart);
        }
        if (isset($data['villeArriveId'])) {
            $villeArrive = $villeRepository->find($data['villeArriveId']);
            if ($villeArrive) $tarif->setVilleArrive($villeArrive);
        }
        if (isset($data['categorieId'])) {
            $categorie = $categorieRepository->find($data['categorieId']);
            if ($categorie) $tarif->setCategorie($categorie);
        }

        $entityManager->flush();

        return $this->json([
            'success' => true,
            'message' => 'Tarif mis à jour avec succès.'
        ]);
    }

    #[Route('/{id}', name: 'api_tarifs_delete', methods: ['DELETE'])]
    public function delete(Tarif $tarif, EntityManagerInterface $entityManager): JsonResponse
    {
        $entityManager->remove($tarif);
        $entityManager->flush();

        return $this->json([
            'success' => true,
            'message' => 'Tarif supprimé avec succès.'
        ]);
    }
}

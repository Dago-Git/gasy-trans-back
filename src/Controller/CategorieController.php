<?php

namespace App\Controller;

use App\Entity\Categorie;
use App\Repository\CategorieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/categories')]
class CategorieController extends AbstractController
{
    #[Route('', name: 'api_categories_index', methods: ['GET'])]
    public function index(CategorieRepository $categorieRepository): JsonResponse
    {
        $categories = $categorieRepository->findAll();

        $data = [];
        foreach ($categories as $categorie) {
            $data[] = [
                'id' => $categorie->getId(),
                'nom' => $categorie->getNom(),
            ];
        }

        return $this->json([
            'success' => true,
            'data' => $data
        ]);
    }

    #[Route('/{id}', name: 'api_categories_show', methods: ['GET'])]
    public function show(Categorie $categorie): JsonResponse
    {
        return $this->json([
            'success' => true,
            'data' => [
                'id' => $categorie->getId(),
                'nom' => $categorie->getNom(),
            ]
        ]);
    }

    #[Route('', name: 'api_categories_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['nom'])) {
            return $this->json([
                'success' => false,
                'message' => 'Le nom est requis.'
            ], Response::HTTP_BAD_REQUEST);
        }

        $categorie = new Categorie();
        $categorie->setNom($data['nom']);

        $entityManager->persist($categorie);
        $entityManager->flush();

        return $this->json([
            'success' => true,
            'message' => 'Catégorie créée avec succès.',
            'data' => [
                'id' => $categorie->getId(),
                'nom' => $categorie->getNom(),
            ]
        ], Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'api_categories_update', methods: ['PUT'])]
    public function update(Request $request, Categorie $categorie, EntityManagerInterface $entityManager): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (isset($data['nom'])) {
            $categorie->setNom($data['nom']);
        }

        $entityManager->flush();

        return $this->json([
            'success' => true,
            'message' => 'Catégorie mise à jour avec succès.',
            'data' => [
                'id' => $categorie->getId(),
                'nom' => $categorie->getNom(),
            ]
        ]);
    }

    #[Route('/{id}', name: 'api_categories_delete', methods: ['DELETE'])]
    public function delete(Categorie $categorie, EntityManagerInterface $entityManager): JsonResponse
    {
        $entityManager->remove($categorie);
        $entityManager->flush();

        return $this->json([
            'success' => true,
            'message' => 'Catégorie supprimée avec succès.'
        ]);
    }
}

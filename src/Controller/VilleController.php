<?php

namespace App\Controller;

use App\Entity\Ville;
use App\Repository\VilleRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/villes')]
class VilleController extends AbstractController
{
    #[Route('', name: 'api_villes_index', methods: ['GET'])]
    public function index(VilleRepository $villeRepository): JsonResponse
    {
        $villes = $villeRepository->findAll();

        $data = [];
        foreach ($villes as $ville) {
            $data[] = [
                'id' => $ville->getId(),
                'nomVille' => $ville->getNomVille(),
                'codePostal' => $ville->getCodePostal(),
            ];
        }

        return $this->json([
            'success' => true,
            'data' => $data
        ]);
    }

    #[Route('/{id}', name: 'api_villes_show', methods: ['GET'])]
    public function show(Ville $ville): JsonResponse
    {
        return $this->json([
            'success' => true,
            'data' => [
                'id' => $ville->getId(),
                'nomVille' => $ville->getNomVille(),
                'codePostal' => $ville->getCodePostal(),
            ]
        ]);
    }

    #[Route('', name: 'api_villes_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $entityManager): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['nomVille']) || !isset($data['codePostal'])) {
            return $this->json([
                'success' => false,
                'message' => 'Nom de la ville et code postal sont requis.'
            ], Response::HTTP_BAD_REQUEST);
        }

        $ville = new Ville();
        $ville->setNomVille($data['nomVille']);
        $ville->setCodePostal($data['codePostal']);

        $entityManager->persist($ville);
        $entityManager->flush();

        return $this->json([
            'success' => true,
            'message' => 'Ville créée avec succès.',
            'data' => [
                'id' => $ville->getId(),
                'nomVille' => $ville->getNomVille(),
                'codePostal' => $ville->getCodePostal(),
            ]
        ], Response::HTTP_CREATED);
    }

    #[Route('/{id}', name: 'api_villes_update', methods: ['PUT'])]
    public function update(Request $request, Ville $ville, EntityManagerInterface $entityManager): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (isset($data['nomVille'])) {
            $ville->setNomVille($data['nomVille']);
        }
        if (isset($data['codePostal'])) {
            $ville->setCodePostal($data['codePostal']);
        }

        $entityManager->flush();

        return $this->json([
            'success' => true,
            'message' => 'Ville mise à jour avec succès.',
            'data' => [
                'id' => $ville->getId(),
                'nomVille' => $ville->getNomVille(),
                'codePostal' => $ville->getCodePostal(),
            ]
        ]);
    }

    #[Route('/{id}', name: 'api_villes_delete', methods: ['DELETE'])]
    public function delete(Ville $ville, EntityManagerInterface $entityManager): JsonResponse
    {
        $entityManager->remove($ville);
        $entityManager->flush();

        return $this->json([
            'success' => true,
            'message' => 'Ville supprimée avec succès.'
        ]);
    }
}

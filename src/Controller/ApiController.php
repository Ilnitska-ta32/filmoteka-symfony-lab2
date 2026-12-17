<?php

namespace App\Controller;

use App\Repository\FilmRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api')]
class ApiController extends AbstractController
{
    #[Route('/films', name: 'api_films', methods: ['GET'])]
    public function films(FilmRepository $repository): JsonResponse
    {
        $items = $repository->findBy([], ['year' => 'DESC', 'title' => 'ASC']);
        return $this->json(array_map(fn($film) => $this->filmData($film), $items));
    }

    #[Route('/films/{id}', name: 'api_film_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function film(int $id, FilmRepository $repository): JsonResponse
    {
        $film = $repository->find($id);
        if (!$film) {
            return $this->json(['error' => 'Фільм не знайдено'], 404);
        }
        return $this->json($this->filmData($film));
    }

    private function filmData($film): array
    {
        return [
            'id' => $film->getId(),
            'title' => $film->getTitle(),
            'director' => $film->getDirector(),
            'year' => $film->getYear(),
            'genre' => $film->getGenre()?->getName(),
            'description' => $film->getDescription(),
            'rating' => $film->getRating(),
            'posterUrl' => $film->getPosterUrl(),
            'available' => $film->isAvailable(),
        ];
    }
}

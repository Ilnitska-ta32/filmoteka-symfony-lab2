<?php

namespace App\Controller;

use App\Repository\FilmRepository;
use App\Repository\GenreRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SiteController extends AbstractController
{
    #[Route('/', name: 'app_home', methods: ['GET'])]
    public function index(FilmRepository $films, GenreRepository $genres): Response
    {
        return $this->render('site/index.html.twig', [
            'films' => $films->findBy([], ['year' => 'DESC', 'title' => 'ASC']),
            'genres' => $genres->findBy([], ['name' => 'ASC']),
        ]);
    }

    #[Route('/film/{id}', name: 'app_film_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(int $id, FilmRepository $films): Response
    {
        $film = $films->find($id);
        if (!$film) {
            throw $this->createNotFoundException('Фільм не знайдено');
        }

        return $this->render('site/show.html.twig', ['film' => $film]);
    }

    #[Route('/genre/{id}', name: 'app_genre_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function genre(int $id, GenreRepository $genres): Response
    {
        $genre = $genres->find($id);
        if (!$genre) {
            throw $this->createNotFoundException('Жанр не знайдено');
        }

        return $this->render('site/genre.html.twig', ['genre' => $genre]);
    }
}

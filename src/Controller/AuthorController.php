<?php

namespace App\Controller;

use App\Entity\Author;
use App\Repository\AuthorRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AuthorController extends AbstractController
{
    // Exercice 1 : afficher un auteur par nom depuis la base de données
    #[Route('/author/{name}', name: 'show_author')]
    public function showAuthor(AuthorRepository $authorRepository, string $name): Response
    {
        // Récupère l'auteur depuis la base par son nom
        $author = $authorRepository->findOneBy(['username' => $name]);

        if (!$author) {
            throw $this->createNotFoundException('Auteur non trouvé');
        }

        return $this->render('author/show.html.twig', [
            'author' => $author,
        ]);
    }

    // Exercice 2 : afficher tous les auteurs depuis la base de données
    #[Route('/authors', name: 'list_authors')]
    public function listAuthors(AuthorRepository $authorRepository): Response
    {
        // Récupère tous les auteurs
        $authors = $authorRepository->findAll();

        return $this->render('author/list.html.twig', [
            'authors' => $authors,
        ]);
    }
}

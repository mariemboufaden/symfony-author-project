<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AuthorController extends AbstractController
{

    #[Route('/author/{name}', name: 'app_author')]
    public function showAuthor(string $name):Response
    {
        return $this->render('author/show.html.twig' , [
            'name' => $name
        ]
        );
     }
    private array $authors = [
        ['id' => 1, 'picture' => '/images/Victor-Hugo.jpg', 'username' => 'Victor Hugo', 'email' => 'victor.hugo@gmail.com', 'nb_books' => 100],
        ['id' => 2, 'picture' => '/images/william-shakespeare.jpg', 'username' => 'William Shakespeare', 'email' => 'william.shakespeare@gmail.com', 'nb_books' => 200],
        ['id' => 3, 'picture' => '/images/Taha_Hussein.jpg', 'username' => 'Taha Hussein', 'email' => 'taha.hussein@gmail.com', 'nb_books' => 300],
    ];

    #[Route('/authors', name: 'list_author')]
    public function listAuthors():Response
    {
        $authors = $this->authors;
        if (empty($authors)) {
            return $this->render('author/list.html.twig', ['authors' => null]);
        }

        $totalAuthors = count($authors);

        $totalBooks = array_sum(array_column($authors, 'nb_books'));

        return $this->render('author/list.html.twig', [
            'authors' => $authors,
            'totalAuthors' => $totalAuthors,
            'totalBooks' => $totalBooks
        ]);
    }

    #[Route('/author/details/{id}', name: 'author_details')]
    public function authorDetails(int $id): Response
    {
        $author = array_filter($this->authors, fn($a) => $a['id'] === $id);
        $author = $author ? array_shift($author) : null;

        if (!$author) {
            throw $this->createNotFoundException("Auteur non trouvé !");
        }

        return $this->render('author/showAuthor.html.twig', [
            'author' => $author
        ]);
    }
}
    


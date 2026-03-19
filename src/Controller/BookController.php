<?php

namespace App\Controller;

use App\Repository\BookRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class BookController extends AbstractController
{
    #[Route('/books', name: 'app_book')]
    public function index(BookRepository $bookRepository): JsonResponse
    {
       $books = $bookRepository->findBooksWithAverageRating();

        $books = array_map(function ($book) {
            $book['average_rating'] = $book['average_rating'] !== null
                ? (float) $book['average_rating']
                : null;

            return $book;
        }, $books);

        return $this->json($books);
    }
}

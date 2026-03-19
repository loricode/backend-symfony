<?php

namespace App\Controller;

use App\Entity\Review;
use App\Repository\BookRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class ReviewController extends AbstractController
{
    #[Route('/reviews', name: 'create_review', methods: ['POST'])]
    public function index(
        Request $request,
        BookRepository $bookRepository,
        EntityManagerInterface $em
    ): JsonResponse
    {

       $data = json_decode($request->getContent(), true);

       $errors = [];

        if (!isset($data['book_id'])) {
            $errors['book_id'] = 'book_id es requerido';
        } else {
            $book = $bookRepository->find($data['book_id']);
            if (!$book) {
                $errors['book_id'] = 'El libro no existe';
            }
        }

        if (!isset($data['rating'])) {
            $errors['rating'] = 'rating es requerido';
        } elseif (!is_int($data['rating']) || $data['rating'] < 1 || $data['rating'] > 5) {
            $errors['rating'] = 'rating debe ser un entero entre 1 y 5';
        }

        if (empty(trim($data['comment'] ?? ''))) {
            $errors['comment'] = 'comment no puede estar vacío';
        }

        if (!empty($errors)) {
            return $this->json([
                'errors' => $errors
            ], 400);
        }

        $review = new Review();
        $review->setBook($book);
        $review->setRating($data['rating']);
        $review->setComment($data['comment']);

        $em->persist($review);
        $em->flush();

        return $this->json([
            'id' => $review->getId(),
            'created_at' => $review->getCreatedAt()->format('Y-m-d H:i:s')
        ], 201);
    }
}

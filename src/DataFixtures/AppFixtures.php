<?php

namespace App\DataFixtures;

use App\Entity\Book;
use App\Entity\Review;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // $product = new Product();
        // $manager->persist($product);
        // Books
        $book1 = (new Book())
            ->setTitle('El Arte de Programar')
            ->setAuthor('Donald Knuth')
            ->setPublishedYear(1968);

        $book2 = (new Book())
            ->setTitle('Clean Code')
            ->setAuthor('Robert C. Martin')
            ->setPublishedYear(2008);

        $book3 = (new Book())
            ->setTitle('Refactoring')
            ->setAuthor('Martin Fowler')
            ->setPublishedYear(1999);

        $manager->persist($book1);
        $manager->persist($book2);
        $manager->persist($book3);

        $reviews = [
            // Book 1
            [$book1, 5, 'Excelente libro, muy técnico'],
            [$book1, 4, 'Muy completo pero complejo'],

            // Book 2
            [$book2, 5, 'Lectura obligatoria para developers'],
            [$book2, 3, 'Bueno pero algo repetitivo'],

            // Book 3
            [$book3, 4, 'Muy útil para mejorar código'],
            [$book3, 2, 'Esperaba más ejemplos prácticos'],
        ];

        foreach ($reviews as [$book, $rating, $comment]) {
            $review = (new Review())
                ->setBook($book)
                ->setRating($rating)
                ->setComment($comment);

            $manager->persist($review);
        }


        $manager->flush();
    }
}

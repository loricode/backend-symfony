<?php

namespace App\Repository;

use App\Entity\Book;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class BookRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Book::class);
    }

    public function findBooksWithAverageRating(): array
    {
        return $this->createQueryBuilder('b')
            ->leftJoin('b.reviews', 'r')
            ->select('b.title, b.author, b.publishedYear AS published_year, AVG(r.rating) AS average_rating')
            ->groupBy('b.id')
            ->getQuery()
            ->getArrayResult();
    }
}
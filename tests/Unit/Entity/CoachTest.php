<?php

namespace App\Tests\Unit\Entity;

use App\Entity\Coach;
use App\Entity\User;
use App\Entity\Session;
use App\Entity\Review;
use PHPUnit\Framework\TestCase;

/**
 * Tests unitaires pour l'entité Coach
 */
class CoachTest extends TestCase
{

    public function testGetAverageRatingWithNoReviews(): void
    {
        $coach = new Coach();
        
        $this->assertEquals(0, $coach->getAverageRating());
    }

    public function testGetAverageRatingWithMultipleReviews(): void
    {
        $coach = new Coach();
        
        $review1 = $this->createMock(Review::class);
        $review1->method('getRating')->willReturn(5);
        
        $review2 = $this->createMock(Review::class);
        $review2->method('getRating')->willReturn(4);
        
        $review3 = $this->createMock(Review::class);
        $review3->method('getRating')->willReturn(3);
        
        $coach->addReview($review1);
        $coach->addReview($review2);
        $coach->addReview($review3);
        

        $this->assertEquals(4.0, $coach->getAverageRating());
    }

   
    public function testGetAverageRatingRounding(): void
    {
        $coach = new Coach();
        
        $review1 = $this->createMock(Review::class);
        $review1->method('getRating')->willReturn(5);
        
        $review2 = $this->createMock(Review::class);
        $review2->method('getRating')->willReturn(3);
        
        $coach->addReview($review1);
        $coach->addReview($review2);
        
        $this->assertEquals(4.0, $coach->getAverageRating());
    }
}

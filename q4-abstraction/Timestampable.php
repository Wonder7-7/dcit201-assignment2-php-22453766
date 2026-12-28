<?php
declare(strict_types=1);
// Name: Steve Donkor Hark, Student ID: 22453766, Question 4

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
}
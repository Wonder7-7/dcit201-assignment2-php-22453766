<?php
declare(strict_types=1);
// Name: Steve Donkor Hark, Student ID: 22453766, Question 3

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}
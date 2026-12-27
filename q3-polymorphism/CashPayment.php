<?php
declare(strict_types=1);
//Name: Steve Donkor Hark, Student ID: 22453766, Question 3
require_once __DIR__ . '/PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string
   {
     return 'Cash';
   }

    public function getFee(float $amount): float
   {
    return 0;
   }
}
<?php
declare(strict_types=1);

// Name: Klenam Amegah
// Student ID: 22443822
// Question: Q3 - Polymorphism

require_once 'PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}

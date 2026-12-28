<?php
declare(strict_types=1);

// Name: Klenam Amegah
// Student ID: 22443822
// Question: Q4 - Abstraction

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
}

<?php
declare(strict_types=1);

// Name: Klenam Amegah
// Student ID: 22443822
// Question: Q4 - Abstraction

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}

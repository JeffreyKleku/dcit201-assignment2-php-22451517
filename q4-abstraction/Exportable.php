<?php
// Name: Kleku Jeffrey | Student ID: 22451517 | Question 4
declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}

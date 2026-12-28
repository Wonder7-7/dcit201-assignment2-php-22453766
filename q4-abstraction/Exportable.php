<?php
declare(strict_types=1);
// Name: Steve Donkor Hark, Student ID: 22453766, Question 4

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}
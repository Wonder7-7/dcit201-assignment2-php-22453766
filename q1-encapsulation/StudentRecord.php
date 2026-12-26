<?php
declare(strict_types=1);

//Name: Steve Donkor Hark, Student ID: 22453766, Question 1

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string         $name
    )
    {
        if (!preg_match('/^\d{8}$/', $studentId)) {
            throw new InvalidArgumentException("Student ID must be 8 digits");
        }
        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            throw new InvalidArgumentException("Student name can't be empty");
        }
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }
    public function addScore(string $courseCode, float $score): bool
    {
        if (!preg_match('/^[A-Z]{4} \d{3}$/', $courseCode)) {
            return false;
        }

        if ($score < 0 || $score > 100) {
            return false;
        }

        if (isset($this->scores[$courseCode])) {
            return false;
        }

        $this->scores[$courseCode] = $score;

        return true;
    }
}
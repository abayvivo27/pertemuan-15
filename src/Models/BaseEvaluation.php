<?php
declare(strict_types=1);

namespace PboPertemuan15\Models;

use PboPertemuan15\Contracts\AssessableInterface;

abstract class BaseEvaluation implements AssessableInterface
{
    protected string $title;
    protected string $notes;
    protected float $score;

    public function __construct(string $title, float $score, string $notes = '')
    {
        $this->title = $title;
        $this->setScore($score);
        $this->notes = $notes;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getScore(): float
    {
        return $this->score;
    }

    public function getNotes(): string
    {
        return $this->notes;
    }

    public function setScore(float $score): void
    {
        if ($score < 0 || $score > 100) {
            throw new \InvalidArgumentException('Skor harus berada pada rentang 0 - 100.');
        }
        $this->score = $score;
    }
}

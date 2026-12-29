<?php
declare(strict_types=1);

namespace PboPertemuan15\Models;

final class TeachingScenario extends BaseEvaluation
{
    private string $targetLevel;
    private array $learningSteps;

    public function __construct(
        string $title,
        string $targetLevel,
        array $learningSteps,
        float $score = 90.0,
        string $notes = ''
    ) {
        parent::__construct($title, $score, $notes);
        $this->targetLevel = $targetLevel;
        $this->learningSteps = $learningSteps;
    }

    public function toSummaryArray(): array
    {
        return [
            'jenis' => 'Strategi Mengajarkan OOP',
            'judul' => $this->title,
            'jenjang' => $this->targetLevel,
            'tahapan' => $this->learningSteps,
            'skor' => $this->score,
            'catatan' => $this->notes,
        ];
    }
}

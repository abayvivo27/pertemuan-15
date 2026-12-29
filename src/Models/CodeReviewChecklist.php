<?php
declare(strict_types=1);

namespace PboPertemuan15\Models;

final class CodeReviewChecklist extends BaseEvaluation
{
    private string $targetRepository;
    private array $checklist;

    public function __construct(
        string $title,
        string $targetRepository,
        array $checklist,
        string $notes = ''
    ) {
        $score = $this->calculateChecklistScore($checklist);
        parent::__construct($title, $score, $notes);
        $this->targetRepository = $targetRepository;
        $this->checklist = $checklist;
    }

    private function calculateChecklistScore(array $checklist): float
    {
        if ($checklist === []) {
            return 0.0;
        }
        $checked = count(array_filter($checklist, static fn(bool $v): bool => $v === true));
        return round(($checked / count($checklist)) * 100, 2);
    }

    public function toSummaryArray(): array
    {
        return [
            'jenis' => 'Code Review Kelompok Lain',
            'judul' => $this->title,
            'repo_target' => $this->targetRepository,
            'skor_checklist' => $this->score,
            'detail_checklist' => $this->checklist,
            'catatan' => $this->notes,
        ];
    }
}

<?php
declare(strict_types=1);

namespace PboPertemuan15\Models;

final class ProjectPresentation extends BaseEvaluation
{
    private string $repositoryUrl;
    private array $improvementPlan;

    public function __construct(
        string $title,
        float $score,
        string $repositoryUrl,
        array $improvementPlan = [],
        string $notes = ''
    ) {
        parent::__construct($title, $score, $notes);
        $this->repositoryUrl = $repositoryUrl;
        $this->improvementPlan = $improvementPlan;
    }

    public function toSummaryArray(): array
    {
        return [
            'jenis' => 'Presentasi & Demo Proyek',
            'judul' => $this->title,
            'skor' => $this->score,
            'repo' => $this->repositoryUrl,
            'rencana_perbaikan_uas' => $this->improvementPlan,
            'catatan' => $this->notes,
        ];
    }
}

<?php
declare(strict_types=1);

namespace PboPertemuan15\Models;

final class PeerAssessment extends BaseEvaluation
{
    private string $reviewerNim;
    private string $reflection;

    public function __construct(
        string $title,
        string $reviewerNim,
        float $score,
        string $reflection,
        string $notes = ''
    ) {
        parent::__construct($title, $score, $notes);
        $this->reviewerNim = $reviewerNim;
        $this->reflection = $reflection;
    }

    public function toSummaryArray(): array
    {
        return [
            'jenis' => 'Peer Assessment & Refleksi Individu',
            'judul' => $this->title,
            'nim_penilai' => $this->reviewerNim,
            'skor' => $this->score,
            'refleksi' => $this->reflection,
            'catatan' => $this->notes,
        ];
    }
}

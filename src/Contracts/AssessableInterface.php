<?php
declare(strict_types=1);

namespace PboPertemuan15\Contracts;

interface AssessableInterface
{
    public function getTitle(): string;
    public function getScore(): float;
    public function toSummaryArray(): array;
}

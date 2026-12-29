<?php
declare(strict_types=1);

namespace PboPertemuan15\Services;

use PboPertemuan15\Contracts\AssessableInterface;

final class EvaluationRepository
{
    /** @var AssessableInterface[] */
    private array $items = [];

    public function add(AssessableInterface $item): void
    {
        $this->items[] = $item;
    }

    /** @return AssessableInterface[] */
    public function all(): array
    {
        return $this->items;
    }

    public function averageScore(): float
    {
        if ($this->items === []) {
            return 0.0;
        }
        $total = array_reduce(
            $this->items,
            static fn(float $carry, AssessableInterface $item): float => $carry + $item->getScore(),
            0.0
        );
        return round($total / count($this->items), 2);
    }
}

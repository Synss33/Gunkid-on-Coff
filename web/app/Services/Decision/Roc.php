<?php

namespace App\Services\Decision;

use InvalidArgumentException;

class Roc
{
    /**
     * @param  array<int, string>  $priority
     * @return array<string, float>
     */
    public function weights(array $priority): array
    {
        $expected = ['C1', 'C2', 'C3', 'C4', 'C5'];
        if (count($priority) !== 5 || array_values(array_unique($priority)) !== $priority || array_diff($priority, $expected) !== [] || array_diff($expected, $priority) !== []) {
            throw new InvalidArgumentException('Prioritas harus berisi C1 sampai C5 tepat satu kali.');
        }

        $weights = [];
        foreach ($priority as $index => $criterion) {
            $position = $index + 1;
            $weights[$criterion] = array_sum(array_map(fn (int $rank): float => 1 / $rank, range($position, 5))) / 5;
        }

        return $weights;
    }
}

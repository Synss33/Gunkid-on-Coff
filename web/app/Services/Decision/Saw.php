<?php

namespace App\Services\Decision;

use InvalidArgumentException;

class Saw
{
    /**
     * @param  array<int, array{slug: string, values: array<string, float|int>}>  $alternatives
     * @param  array<string, float>  $weights
     * @return array<int, array<string, mixed>>
     */
    public function rank(array $alternatives, array $weights): array
    {
        $criteria = ['C1', 'C2', 'C3', 'C4', 'C5'];
        if ($alternatives === []) {
            return [];
        }
        if (array_diff($criteria, array_keys($weights)) !== [] || abs(array_sum($weights) - 1.0) > 0.0000001) {
            throw new InvalidArgumentException('Bobot harus mencakup C1 sampai C5 dan berjumlah satu.');
        }

        $comparators = [];
        foreach ($criteria as $criterion) {
            $values = array_map(fn (array $alternative): float => (float) $alternative['values'][$criterion], $alternatives);
            $comparators[$criterion] = $criterion === 'C1' ? min($values) : max($values);
            if ($comparators[$criterion] <= 0) {
                throw new InvalidArgumentException('Nilai kriteria harus positif.');
            }
        }

        $results = array_map(function (array $alternative) use ($criteria, $comparators, $weights): array {
            $normalization = [];
            $contributions = [];
            foreach ($criteria as $criterion) {
                $value = (float) $alternative['values'][$criterion];
                $normalization[$criterion] = $criterion === 'C1' ? $comparators[$criterion] / $value : $value / $comparators[$criterion];
                $contributions[$criterion] = $normalization[$criterion] * $weights[$criterion];
            }

            return [...$alternative, 'normalization' => $normalization, 'contributions' => $contributions, 'score' => array_sum($contributions)];
        }, $alternatives);

        usort($results, fn (array $left, array $right): int => $right['score'] <=> $left['score'] ?: $left['slug'] <=> $right['slug']);
        $previousScore = null;
        $rank = 0;
        foreach ($results as $index => &$result) {
            if ($previousScore === null || abs($result['score'] - $previousScore) > 0.0000000001) {
                $rank = $index + 1;
            }
            $result['rank'] = $rank;
            $previousScore = $result['score'];
        }

        return $results;
    }
}

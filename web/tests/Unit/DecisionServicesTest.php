<?php

namespace Tests\Unit;

use App\Services\Decision\Haversine;
use App\Services\Decision\Roc;
use App\Services\Decision\Saw;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class DecisionServicesTest extends TestCase
{
    public function test_roc_calculates_p1_and_p2_weights(): void
    {
        $roc = new Roc;
        $p1 = $roc->weights(['C1', 'C2', 'C3', 'C4', 'C5']);
        $p2 = $roc->weights(['C4', 'C3', 'C5', 'C2', 'C1']);

        $this->assertEqualsWithDelta(137 / 300, $p1['C1'], 0.0000001);
        $this->assertEqualsWithDelta(137 / 300, $p2['C4'], 0.0000001);
        $this->assertEqualsWithDelta(1.0, array_sum($p1), 0.0000001);
    }

    public function test_roc_rejects_duplicate_or_missing_criteria(): void
    {
        $this->expectException(InvalidArgumentException::class);
        (new Roc)->weights(['C1', 'C1', 'C2', 'C3', 'C4']);
    }

    public function test_saw_matches_manual_s1_result(): void
    {
        $weights = (new Roc)->weights(['C1', 'C2', 'C3', 'C4', 'C5']);
        $results = (new Saw)->rank([
            ['slug' => 'a', 'values' => ['C1' => 20000, 'C2' => 3, 'C3' => 4, 'C4' => 4, 'C5' => 4.5]],
            ['slug' => 'b', 'values' => ['C1' => 15000, 'C2' => 5, 'C3' => 4, 'C4' => 3, 'C5' => 4.5]],
        ], $weights);

        $this->assertSame('b', $results[0]['slug']);
        $this->assertEqualsWithDelta(0.7831666667, $results[1]['score'], 0.0000001);
        $this->assertEqualsWithDelta(0.9775, $results[0]['score'], 0.0000001);
    }

    public function test_saw_returns_empty_for_no_candidates_and_handles_ties(): void
    {
        $weights = (new Roc)->weights(['C1', 'C2', 'C3', 'C4', 'C5']);
        $this->assertSame([], (new Saw)->rank([], $weights));
        $results = (new Saw)->rank([
            ['slug' => 'b', 'values' => ['C1' => 10000, 'C2' => 5, 'C3' => 5, 'C4' => 5, 'C5' => 5]],
            ['slug' => 'a', 'values' => ['C1' => 10000, 'C2' => 5, 'C3' => 5, 'C4' => 5, 'C5' => 5]],
        ], $weights);
        $this->assertSame([1, 1], array_column($results, 'rank'));
        $this->assertSame(['a', 'b'], array_column($results, 'slug'));
    }

    public function test_haversine_calculates_distance_and_rejects_invalid_coordinates(): void
    {
        $distance = (new Haversine)->distanceKm(-7.9670000, 110.6000000, -7.9580068, 110.6000000);
        $this->assertEqualsWithDelta(1.0, $distance, 0.01);

        $this->expectException(InvalidArgumentException::class);
        (new Haversine)->distanceKm(91, 110, -7, 110);
    }
}

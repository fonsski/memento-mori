<?php

namespace Tests\Unit;

use App\Repositories\CoefficientRepository;
use App\Services\CalculationService;
use App\Services\CountryLifespanService;
use App\Services\RecommendationEngine;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RecommendationEngineTest extends TestCase
{
    private RecommendationEngine $engine;
    private CalculationService $service;

    protected function setUp(): void
    {
        parent::setUp();
        // Force the fallback (static) lifespan dataset so results are deterministic
        // regardless of network availability in the test environment.
        Http::fake(fn() => Http::response('', 500));
        $repo = new CoefficientRepository();
        $this->service = new CalculationService($repo, new CountryLifespanService($repo));
        $this->engine = new RecommendationEngine($this->service);
    }

    /**
     * Test recommendations are generated for poor lifestyle
     */
    public function test_recommendations_generated_for_poor_lifestyle(): void
    {
        $data = [
            'age' => 35,
            'gender' => 'male',
            'country' => 'RUS',
            'smoking' => '20_plus_cigarettes',
            'alcohol' => 'heavy_weekly',
            'activity' => 'sedentary',
            'occupation' => 'hazardous',
            'sleep' => 5,
            'height' => 180,
            'weight' => 110,
            'hypertension' => 'uncontrolled',
            'diabetes' => 'no',
            'diet' => 'unhealthy',
            'heredity' => 'no_issues',
            'marital' => 'single',
            'stress' => 'high',
            'education' => 'primary',
            'financial' => 'poor',
            'social' => 'isolated'
        ];

        $results = $this->service->calculate($data);
        $recommendations = $this->engine->generateRecommendations($data, $results['modifiers']);

        // Should generate at least 3 recommendations
        $this->assertGreaterThanOrEqual(3, count($recommendations));

        // Each recommendation should have required fields
        foreach ($recommendations as $rec) {
            $this->assertArrayHasKey('action', $rec);
            $this->assertArrayHasKey('potential_gain', $rec);
            $this->assertArrayHasKey('description', $rec);
            $this->assertArrayHasKey('icon', $rec);
            
            // Potential gain should be positive
            $this->assertGreaterThan(0, $rec['potential_gain']);
        }

        // Recommendations should be sorted by potential gain (descending)
        for ($i = 0; $i < count($recommendations) - 1; $i++) {
            $this->assertGreaterThanOrEqual(
                $recommendations[$i + 1]['potential_gain'],
                $recommendations[$i]['potential_gain']
            );
        }
    }

    /**
     * Test no recommendations for excellent lifestyle
     */
    public function test_minimal_recommendations_for_excellent_lifestyle(): void
    {
        $data = [
            'age' => 35,
            'gender' => 'male',
            'country' => 'RUS',
            'smoking' => 'non_smoker',
            'alcohol' => 'non_drinker',
            'activity' => 'regular',
            'occupation' => 'office',
            'sleep' => 7,
            'height' => 175,
            'weight' => 75,
            'hypertension' => 'no',
            'diabetes' => 'no',
            'diet' => 'healthy',
            'heredity' => 'no_issues',
            'marital' => 'married',
            'stress' => 'low',
            'education' => 'higher',
            'financial' => 'middle',
            'social' => 'high'
        ];

        $results = $this->service->calculate($data);
        $recommendations = $this->engine->generateRecommendations($data, $results['modifiers']);

        // Should generate few or no recommendations
        $this->assertLessThanOrEqual(2, count($recommendations));
    }

    /**
     * Test scenario calculation - quit smoking
     */
    public function test_scenario_quit_smoking(): void
    {
        $data = [
            'age' => 35,
            'gender' => 'male',
            'country' => 'RUS',
            'smoking' => '20_plus_cigarettes',
            'alcohol' => 'non_drinker',
            'activity' => 'moderate',
            'occupation' => 'office',
            'sleep' => 7,
            'height' => 175,
            'weight' => 75,
            'hypertension' => 'no',
            'diabetes' => 'no',
            'diet' => 'healthy',
            'heredity' => 'no_issues',
            'marital' => 'married',
            'stress' => 'low',
            'education' => 'higher',
            'financial' => 'middle',
            'social' => 'moderate'
        ];

        $original_results = $this->service->calculate($data);
        
        $scenario = $this->engine->calculateScenario($data, 'quit_smoking');

        // Scenario should show positive gain
        $this->assertGreaterThan(0, $scenario['gain']);
        
        // New remaining should be higher than original
        $this->assertGreaterThan(
            $original_results['remaining_years'],
            $scenario['new_remaining']
        );

        // Gain should be approximately the difference
        $expected_gain = $scenario['new_remaining'] - $original_results['remaining_years'];
        $this->assertAlmostEquals($scenario['gain'], $expected_gain, 0.5);
    }

    /**
     * Test scenario calculation - start exercise
     */
    public function test_scenario_start_exercise(): void
    {
        $data = [
            'age' => 35,
            'gender' => 'male',
            'country' => 'RUS',
            'smoking' => 'non_smoker',
            'alcohol' => 'non_drinker',
            'activity' => 'sedentary',
            'occupation' => 'office',
            'sleep' => 7,
            'height' => 175,
            'weight' => 75,
            'hypertension' => 'no',
            'diabetes' => 'no',
            'diet' => 'healthy',
            'heredity' => 'no_issues',
            'marital' => 'married',
            'stress' => 'low',
            'education' => 'higher',
            'financial' => 'middle',
            'social' => 'moderate'
        ];

        $original_results = $this->service->calculate($data);
        
        $scenario = $this->engine->calculateScenario($data, 'start_exercise');

        // Scenario should show positive gain
        $this->assertGreaterThan(0, $scenario['gain']);
        
        // New lifespan should be higher
        $this->assertGreaterThan(
            $original_results['adjusted_lifespan'],
            $scenario['adjusted_lifespan']
        );
    }

    /**
     * Test scenario calculation - normalize weight
     */
    public function test_scenario_lose_weight(): void
    {
        $data = [
            'age' => 35,
            'gender' => 'male',
            'country' => 'RUS',
            'smoking' => 'non_smoker',
            'alcohol' => 'non_drinker',
            'activity' => 'light',
            'occupation' => 'office',
            'sleep' => 7,
            'height' => 175,
            'weight' => 110, // Overweight BMI = 35.9 (obese class 1)
            'hypertension' => 'no',
            'diabetes' => 'no',
            'diet' => 'healthy',
            'heredity' => 'no_issues',
            'marital' => 'married',
            'stress' => 'low',
            'education' => 'higher',
            'financial' => 'middle',
            'social' => 'moderate'
        ];

        $original_results = $this->service->calculate($data);
        
        $scenario = $this->engine->calculateScenario($data, 'lose_weight');

        // Scenario should show positive gain
        $this->assertGreaterThan(0, $scenario['gain']);
    }

    /**
     * Helper: Assert with tolerance
     */
    private function assertAlmostEquals(float $expected, float $actual, float $tolerance = 0.1): void
    {
        $this->assertThat(
            abs($expected - $actual) <= $tolerance,
            $this->isTrue(),
            "Expected $expected but got $actual (tolerance: $tolerance)"
        );
    }
}

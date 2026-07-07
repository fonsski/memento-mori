<?php

namespace Tests\Unit;

use App\Repositories\CoefficientRepository;
use App\Services\CalculationService;
use App\Services\CountryLifespanService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CalculationServiceTest extends TestCase
{
    private CalculationService $service;
    private CoefficientRepository $repo;

    protected function setUp(): void
    {
        parent::setUp();
        // Force the fallback (static) lifespan dataset so results are deterministic
        // regardless of network availability in the test environment.
        Http::fake(fn() => Http::response('', 500));
        $this->repo = new CoefficientRepository();
        $this->service = new CalculationService($this->repo, new CountryLifespanService($this->repo));
    }

    /**
     * Test basic calculation with ideal health profile
     */
    public function test_calculate_ideal_profile(): void
    {
        $data = [
            'age' => 35,
            'gender' => 'male',
            'country' => 'RUS',
            'smoking' => 'non_smoker',
            'alcohol' => 'non_drinker',
            'activity' => 'regular',
            'occupation' => 'office',
            'sleep' => 8,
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

        $result = $this->service->calculate($data);

        // Base lifespan for male in Russia is around 67 years
        $this->assertGreaterThanOrEqual(65, $result['base_lifespan']);
        $this->assertLessThanOrEqual(70, $result['base_lifespan']);

        // Adjusted lifespan should be higher than base for ideal profile
        $this->assertGreaterThan($result['base_lifespan'], $result['adjusted_lifespan']);

        // Risk index should be > 110 (low risk)
        $this->assertGreaterThan(110, $result['risk_index']);
        $this->assertEquals('low', $result['risk_level']);

        // Remaining years = adjusted - age
        $expected_remaining = $result['adjusted_lifespan'] - 35;
        $this->assertAlmostEquals($expected_remaining, $result['remaining_years'], 0.1);
    }

    /**
     * Test calculation with poor health profile
     */
    public function test_calculate_poor_profile(): void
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
            'weight' => 110, // BMI 33.95 - obese class 1
            'hypertension' => 'uncontrolled',
            'diabetes' => 'uncontrolled',
            'diet' => 'unhealthy',
            'heredity' => 'both_parents',
            'marital' => 'single',
            'stress' => 'high',
            'education' => 'primary',
            'financial' => 'poor',
            'social' => 'isolated'
        ];

        $result = $this->service->calculate($data);

        // Adjusted lifespan should be much lower than base for poor profile
        $this->assertLessThan($result['base_lifespan'], $result['adjusted_lifespan']);

        // Risk index should be < 90 (high risk)
        $this->assertLessThan(90, $result['risk_index']);
        $this->assertEquals('high', $result['risk_level']);

        // Remaining years should be non-negative (can be 0 for very bad profile)
        $this->assertGreaterThanOrEqual(0, $result['remaining_years']);
        $this->assertLessThan(30, $result['remaining_years']);
    }

    /**
     * Test BMI calculation
     */
    public function test_bmi_calculation(): void
    {
        $data = [
            'age' => 30,
            'gender' => 'male',
            'country' => 'RUS',
            'smoking' => 'non_smoker',
            'alcohol' => 'non_drinker',
            'activity' => 'light',
            'occupation' => 'office',
            'sleep' => 7,
            'height' => 180,
            'weight' => 80, // BMI = 80 / (1.8^2) = 24.69 - normal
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

        $result = $this->service->calculate($data);

        // BMI modifier should be present
        $this->assertArrayHasKey('bmi', $result['modifiers']);

        // For normal BMI, modifier should be 0 or very small
        $bmi_modifier = $result['modifiers']['bmi']['value'];
        $this->assertGreaterThanOrEqual(-0.1, $bmi_modifier);
        $this->assertLessThanOrEqual(0.05, $bmi_modifier);
    }

    /**
     * Test multiple countries have different base lifespans
     */
    public function test_different_countries(): void
    {
        $base_data = [
            'age' => 40,
            'gender' => 'male',
            'smoking' => 'non_smoker',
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

        $result_russia = $this->service->calculate(array_merge($base_data, ['country' => 'RUS']));
        $result_japan = $this->service->calculate(array_merge($base_data, ['country' => 'JPN']));

        // Different countries should have different base lifespans
        $this->assertNotEquals($result_russia['base_lifespan'], $result_japan['base_lifespan']);
    }

    /**
     * Test gender difference
     */
    public function test_gender_difference(): void
    {
        $base_data = [
            'age' => 40,
            'country' => 'RUS',
            'smoking' => 'non_smoker',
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

        $result_male = $this->service->calculate(array_merge($base_data, ['gender' => 'male']));
        $result_female = $this->service->calculate(array_merge($base_data, ['gender' => 'female']));

        // Women should have higher base lifespan
        $this->assertGreaterThan($result_male['base_lifespan'], $result_female['base_lifespan']);
    }

    /**
     * Assert with tolerance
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

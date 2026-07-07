<?php

namespace App\Http\Controllers;

use App\Services\CalculationService;
use App\Services\CountryLifespanService;
use App\Services\RecommendationEngine;
use Illuminate\Http\Request;

class CalculatorController extends Controller
{
    protected CalculationService $calculationService;
    protected RecommendationEngine $recommendationEngine;
    protected CountryLifespanService $countryLifespanService;

    public function __construct(
        CalculationService $calculationService,
        RecommendationEngine $recommendationEngine,
        CountryLifespanService $countryLifespanService
    ) {
        $this->calculationService = $calculationService;
        $this->recommendationEngine = $recommendationEngine;
        $this->countryLifespanService = $countryLifespanService;
    }

    /**
     * Показать форму шага 1
     */
    public function step1()
    {
        $data = session('calculator_data', []);
        return view('calculator.step1', [
            'data' => $data,
            'countries' => $this->countryLifespanService->getSupportedCountries()
        ]);
    }

    /**
     * Сохранить шаг 1
     */
    public function storeStep1(Request $request)
    {
        $validated = $request->validate([
            'age' => 'required|integer|min:18|max:120',
            'gender' => 'required|in:male,female',
            'country' => ['required', 'string', function ($attribute, $value, $fail) {
                if (!$this->countryLifespanService->isSupported($value)) {
                    $fail('Выберите одну из доступных стран.');
                }
            }]
        ]);

        $data = session('calculator_data', []);
        $data = array_merge($data, $validated);
        session(['calculator_data' => $data]);

        return redirect()->route('calculator.step2');
    }

    /**
     * Показать форму шага 2
     */
    public function step2()
    {
        $data = session('calculator_data', []);
        return view('calculator.step2', ['data' => $data]);
    }

    /**
     * Сохранить шаг 2
     */
    public function storeStep2(Request $request)
    {
        $validated = $request->validate([
            'smoking' => 'required|in:non_smoker,former_smoker,1_to_5_cigarettes,5_to_10_cigarettes,10_to_20_cigarettes,20_plus_cigarettes',
            'alcohol' => 'required|in:non_drinker,rare,moderate_monthly,moderate_weekly,heavy_weekly',
            'activity' => 'required|in:sedentary,light,moderate,regular',
            'occupation' => 'required|in:office,physical,heavy_industry,hazardous,night_shifts',
            'sleep' => 'required|integer|min:3|max:12',
            'diet' => 'required|in:unhealthy,mixed,healthy'
        ]);

        $data = session('calculator_data', []);
        $data = array_merge($data, $validated);
        session(['calculator_data' => $data]);

        return redirect()->route('calculator.step3');
    }

    /**
     * Показать форму шага 3
     */
    public function step3()
    {
        $data = session('calculator_data', []);
        return view('calculator.step3', ['data' => $data]);
    }

    /**
     * Сохранить шаг 3
     */
    public function storeStep3(Request $request)
    {
        $validated = $request->validate([
            'height' => 'required|numeric|min:130|max:230',
            'weight' => 'required|numeric|min:30|max:300',
            'hypertension' => 'required|in:no,controlled,uncontrolled',
            'diabetes' => 'required|in:no,controlled,uncontrolled',
            'heredity' => 'required|in:no_issues,one_parent,both_parents'
        ]);

        $data = session('calculator_data', []);
        $data = array_merge($data, $validated);
        session(['calculator_data' => $data]);

        return redirect()->route('calculator.step4');
    }

    /**
     * Показать форму шага 4
     */
    public function step4()
    {
        $data = session('calculator_data', []);
        return view('calculator.step4', ['data' => $data]);
    }

    /**
     * Сохранить шаг 4 и рассчитать результаты
     */
    public function storeStep4(Request $request)
    {
        $validated = $request->validate([
            'marital' => 'required|in:single,married,divorced',
            'stress' => 'required|in:low,moderate,high',
            'education' => 'required|in:primary,secondary,higher,advanced',
            'financial' => 'required|in:poor,lower_middle,middle,upper_middle,high',
            'social' => 'required|in:isolated,low,moderate,high'
        ]);

        $data = session('calculator_data', []);
        $data = array_merge($data, $validated);

        // Рассчитать результаты
        $results = $this->calculationService->calculate($data);
        $recommendations = $this->recommendationEngine->generateRecommendations($data, $results['modifiers']);

        session(['calculator_data' => $data]);
        session(['calculator_results' => $results]);
        session(['recommendations' => $recommendations]);

        return redirect()->route('calculator.result');
    }

    /**
     * Показать результаты
     */
    public function result()
    {
        $results = session('calculator_results');
        $recommendations = session('recommendations');
        $data = session('calculator_data');

        if (!$results) {
            return redirect()->route('calculator.step1');
        }

        // Get country comparison
        $countryComparison = $this->calculationService->getCountryComparison(
            $data['country'] ?? 'RUS',
            $data['gender'] ?? 'male'
        );

        return view('calculator.result', [
            'results' => $results,
            'recommendations' => $recommendations,
            'data' => $data,
            'countryComparison' => $countryComparison
        ]);
    }

    /**
     * Рассчитать сценарий AJAX
     */
    public function scenario(Request $request)
    {
        $validated = $request->validate([
            'scenario' => 'required|in:quit_smoking,reduce_alcohol,start_exercise,improve_diet,normalize_sleep,lose_weight,reduce_stress'
        ]);

        $data = session('calculator_data');
        $results = session('calculator_results');

        if (!$data || !$results) {
            return response()->json(['error' => 'No calculation data'], 400);
        }

        $scenario = $this->recommendationEngine->calculateScenario($data, $validated['scenario']);
        $scenario['original_remaining'] = $results['remaining_years'];

        return response()->json($scenario);
    }

    /**
     * Экспортировать результаты в JSON
     */
    public function export()
    {
        $results = session('calculator_results');
        $recommendations = session('recommendations');
        $data = session('calculator_data');

        if (!$results) {
            return redirect()->route('calculator.step1');
        }

        // Calculate BMI
        $bmi = null;
        if (isset($data['height']) && isset($data['weight'])) {
            $h = (float)$data['height'] / 100;
            $bmi = round((float)$data['weight'] / ($h * $h), 1);
        }

        $exportData = [
            'timestamp' => now()->toIso8601String(),
            'user_data' => [
                'age' => $data['age'] ?? null,
                'gender' => $data['gender'] ?? null,
                'country' => $data['country'] ?? null,
                'bmi' => $bmi
            ],
            'calculation_results' => [
                'base_lifespan' => $results['base_lifespan'],
                'adjusted_lifespan' => $results['adjusted_lifespan'],
                'remaining_years' => $results['remaining_years'],
                'risk_index' => $results['risk_index'],
                'risk_level' => $results['risk_level']
            ],
            'modifiers' => $results['modifiers'],
            'recommendations' => array_map(function($rec) {
                return [
                    'action' => $rec['action'] ?? null,
                    'description' => $rec['description'] ?? null,
                    'potential_gain' => $rec['potential_gain'] ?? 0
                ];
            }, $recommendations ?? []),
            'disclaimer' => 'This is a statistical estimate based on scientific research, not a medical prediction.'
        ];

        return response()->streamDownload(function() use ($exportData) {
            echo json_encode($exportData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }, 'memento-mori-results-' . now()->format('Y-m-d-His') . '.json');
    }

    /**
     * Сброс калькулятора
     */
    public function reset()
    {
        session()->forget(['calculator_data', 'calculator_results', 'recommendations']);
        return redirect()->route('welcome');
    }
}

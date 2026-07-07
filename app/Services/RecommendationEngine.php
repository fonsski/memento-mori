<?php

namespace App\Services;

class RecommendationEngine
{
    private CalculationService $calculationService;

    public function __construct(CalculationService $calculationService)
    {
        $this->calculationService = $calculationService;
    }

    /**
     * Генерировать рекомендации на основе данных пользователя
     */
    public function generateRecommendations(array $baseData, array $modifiers): array
    {
        $recommendations = [];

        // Анализировать негативные факторы и предлагать улучшения
        foreach ($modifiers as $factor => $modifier) {
            // Если модификатор отрицательный, предложить улучшение
            if ($modifier['value'] < 0) {
                $recommendation = $this->getImprovement($factor, $baseData, $modifier);
                if ($recommendation) {
                    $recommendations[] = $recommendation;
                }
            }
        }

        // Сортировать по потенциальному выигрышу (в годах)
        usort($recommendations, fn($a, $b) => $b['potential_gain'] <=> $a['potential_gain']);

        return array_slice($recommendations, 0, 5); // Вернуть топ 5 рекомендаций
    }

    /**
     * Получить рекомендацию по улучшению фактора
     */
    private function getImprovement(string $factor, array $baseData, array $modifier): ?array
    {
        return match($factor) {
            'smoking' => $this->improveSmoking($baseData, $modifier),
            'activity' => $this->improveActivity($baseData, $modifier),
            'diet' => $this->improveDiet($baseData, $modifier),
            'sleep' => $this->improveSleep($baseData, $modifier),
            'bmi' => $this->improveBMI($baseData, $modifier),
            'stress' => $this->improveStress($baseData, $modifier),
            'alcohol' => $this->improveAlcohol($baseData, $modifier),
            default => null
        };
    }

    private function improveSmoking(array $data, array $modifier): ?array
    {
        $potential = abs($modifier['impact']); // Потенциальный выигрыш
        
        return [
            'factor' => 'Курение',
            'action' => 'Бросить курить',
            'potential_gain' => round($potential, 1),
            'description' => 'Отказ от курения значительно увеличит продолжительность вашей жизни. '
                . 'Уже в первый год риск инфаркта снижается на 50%.',
            'timeline' => 'начать сейчас',
            'icon' => '🚭'
        ];
    }

    private function improveActivity(array $data, array $modifier): ?array
    {
        $potential = abs($modifier['impact']);
        
        return [
            'factor' => 'Физическая активность',
            'action' => 'Начать регулярные занятия спортом',
            'potential_gain' => round($potential, 1),
            'description' => 'Физическая активность снижает риск сердечных заболеваний, '
                . 'улучшает психическое здоровье и повышает качество жизни.',
            'timeline' => '3-4 раза в неделю',
            'icon' => '🏃‍♂️'
        ];
    }

    private function improveDiet(array $data, array $modifier): ?array
    {
        $potential = abs($modifier['impact']);
        
        return [
            'factor' => 'Питание',
            'action' => 'Перейти на здоровое питание',
            'potential_gain' => round($potential, 1),
            'description' => 'Средиземноморская диета (PREDIMED) показала снижение смертности на 30%. '
                . 'Добавьте больше овощей, фруктов и рыбы.',
            'timeline' => 'постепенно внедрять',
            'icon' => '🥗'
        ];
    }

    private function improveSleep(array $data, array $modifier): ?array
    {
        $potential = abs($modifier['impact']);
        
        return [
            'factor' => 'Сон',
            'action' => 'Нормализовать количество сна',
            'potential_gain' => round($potential, 1),
            'description' => 'Оптимальное количество сна 7-8 часов в сутки. '
                . 'Недостаток или избыток сна увеличивает риск смертности.',
            'timeline' => 'установить регулярный режим',
            'icon' => '😴'
        ];
    }

    private function improveBMI(array $data, array $modifier): ?array
    {
        $currentBMI = $this->calculateBMI((float)$data['height'], (float)$data['weight']);
        $potential = abs($modifier['impact']);
        
        if ($currentBMI > 25) {
            $action = 'Снизить вес';
            $description = 'Нормализация веса значительно снизит риск диабета, '
                . 'гипертонии и сердечных заболеваний.';
        } else {
            $action = 'Увеличить вес (если недостаточный)';
            $description = 'Низкий вес также связан с повышенной смертностью. '
                . 'Необходимо набрать здоровый вес.';
        }
        
        return [
            'factor' => 'Вес',
            'action' => $action,
            'potential_gain' => round($potential, 1),
            'description' => $description,
            'timeline' => 'постепенно',
            'icon' => '⚖️'
        ];
    }

    private function improveStress(array $data, array $modifier): ?array
    {
        $potential = abs($modifier['impact']);
        
        return [
            'factor' => 'Стресс',
            'action' => 'Снизить уровень стресса',
            'potential_gain' => round($potential, 1),
            'description' => 'Хронический стресс увеличивает риск сердечных заболеваний и ранней смерти. '
                . 'Медитация, йога, и психотерапия помогают.',
            'timeline' => 'начать практикувать медитацию',
            'icon' => '🧘'
        ];
    }

    private function improveAlcohol(array $data, array $modifier): ?array
    {
        $potential = abs($modifier['impact']);
        
        return [
            'factor' => 'Алкоголь',
            'action' => 'Уменьшить потребление алкоголя',
            'potential_gain' => round($potential, 1),
            'description' => 'Чрезмерное потребление алкоголя повышает риск цирроза печени, '
                . 'рака и сердечных заболеваний.',
            'timeline' => 'постепенно снизить',
            'icon' => '🚫🍷'
        ];
    }

    private function calculateBMI(float $height, float $weight): float
    {
        $heightInMeters = $height / 100;
        return $weight / ($heightInMeters * $heightInMeters);
    }

    /**
     * Рассчитать сценарий "Что будет если"
     */
    public function calculateScenario(array $baseData, string $scenario): array
    {
        $modifiedData = $baseData;

        // Применить изменение сценария
        match($scenario) {
            'quit_smoking' => $modifiedData['smoking'] = 'non_smoker',
            'reduce_alcohol' => $modifiedData['alcohol'] = 'rare',
            'start_exercise' => $modifiedData['activity'] = 'regular',
            'improve_diet' => $modifiedData['diet'] = 'healthy',
            'normalize_sleep' => $modifiedData['sleep'] = 7,
            'lose_weight' => $modifiedData['weight'] = $this->getTargetWeight($baseData),
            'reduce_stress' => $modifiedData['stress'] = 'low',
            default => null
        };

        // Рассчитать текущие и новые результаты, чтобы получить реальный прирост
        $currentResults = $this->calculationService->calculate($baseData);
        $newResults = $this->calculationService->calculate($modifiedData);

        return [
            'scenario' => $scenario,
            'original_remaining' => $currentResults['remaining_years'],
            'new_remaining' => $newResults['remaining_years'],
            'gain' => round($newResults['remaining_years'] - $currentResults['remaining_years'], 1),
            'adjusted_lifespan' => $newResults['adjusted_lifespan']
        ];
    }

    private function getTargetWeight(array $data): float
    {
        $height = (float)$data['height'];
        $targetBMI = 24; // Верхняя граница нормального BMI
        $heightInMeters = $height / 100;
        return round($targetBMI * $heightInMeters * $heightInMeters, 1);
    }
}

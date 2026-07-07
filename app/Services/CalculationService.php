<?php

namespace App\Services;

use App\Repositories\CoefficientRepository;

class CalculationService
{
    private CoefficientRepository $repo;
    private CountryLifespanService $countryLifespan;

    public function __construct(CoefficientRepository $repo, CountryLifespanService $countryLifespan)
    {
        $this->repo = $repo;
        $this->countryLifespan = $countryLifespan;
    }

    /**
     * Главный расчет ожидаемой продолжительности жизни
     */
    public function calculate(array $data): array
    {
        // Получить базовую ПЖ
        $country = $data['country'] ?? 'RUS';
        $gender = $data['gender'] ?? 'male';

        $baseLE = $this->countryLifespan->getLifespan($country, $gender)['value'] ?? 0;

        // Рассчитать модификаторы
        $modifiers = $this->calculateModifiers($data);

        // Применить модификаторы (мультипликативное правило)
        $rawLE = $baseLE;
        foreach ($modifiers as $modifier) {
            $rawLE *= (1 + $modifier['value']);
        }

        // Смягчить компаундирование: вместо жёсткого обрезания на фиксированном
        // значении используем плавный "мягкий пол", который не даёт разным
        // неблагоприятным профилям схлопываться в один и тот же результат.
        $adjustedLE = $this->applySoftFloor($rawLE, $baseLE);

        // Расчет оставшихся лет
        $age = (int)$data['age'];
        $remainingYears = max($adjustedLE - $age, 0);

        // Рассчитать индекс риска
        $riskIndex = $this->calculateRiskIndex($adjustedLE, $baseLE);

        return [
            'base_lifespan' => $baseLE,
            'adjusted_lifespan' => round($adjustedLE, 1),
            'remaining_years' => round($remainingYears, 1),
            'age' => $age,
            'risk_index' => $riskIndex,
            'modifiers' => $modifiers,
            'risk_level' => $this->determineRiskLevel($riskIndex)
        ];
    }

    /**
     * Рассчитать все модификаторы
     */
    private function calculateModifiers(array $data): array
    {
        $modifiers = [];

        // Курение
        if (isset($data['smoking'])) {
            $modifier = $this->repo->get('smoking', $data['smoking'], ['modifier' => 0]);
            $modifiers['smoking'] = [
                'name' => 'Курение',
                'value' => $modifier['modifier'] ?? 0,
                'description' => $modifier['description'] ?? '',
                'impact' => $modifier['years_impact'] ?? 0
            ];
        }

        // Алкоголь
        if (isset($data['alcohol'])) {
            $modifier = $this->repo->get('alcohol', $data['alcohol'], ['modifier' => 0]);
            $modifiers['alcohol'] = [
                'name' => 'Алкоголь',
                'value' => $modifier['modifier'] ?? 0,
                'description' => $modifier['description'] ?? '',
                'impact' => $modifier['years_impact'] ?? 0
            ];
        }

        // Физическая активность
        if (isset($data['activity'])) {
            $modifier = $this->repo->get('activity', $data['activity'], ['modifier' => 0]);
            $modifiers['activity'] = [
                'name' => 'Физическая активность',
                'value' => $modifier['modifier'] ?? 0,
                'description' => $modifier['description'] ?? '',
                'impact' => $modifier['years_impact'] ?? 0
            ];
        }

        // Род деятельности
        if (isset($data['occupation'])) {
            $modifier = $this->repo->get('occupation', $data['occupation'], ['modifier' => 0]);
            $modifiers['occupation'] = [
                'name' => 'Род деятельности',
                'value' => $modifier['modifier'] ?? 0,
                'description' => $modifier['description'] ?? '',
                'impact' => $modifier['years_impact'] ?? 0
            ];
        }

        // Сон
        if (isset($data['sleep'])) {
            $modifier = $this->getSleepModifier((int)$data['sleep']);
            $modifiers['sleep'] = [
                'name' => 'Количество сна',
                'value' => $modifier['modifier'] ?? 0,
                'description' => $modifier['description'] ?? '',
                'impact' => $modifier['years_impact'] ?? 0
            ];
        }

        // BMI
        if (isset($data['height'], $data['weight'])) {
            $bmi = $this->calculateBMI((float)$data['height'], (float)$data['weight']);
            $modifier = $this->getBMIModifier($bmi);
            $modifiers['bmi'] = [
                'name' => 'BMI (' . round($bmi, 1) . ')',
                'value' => $modifier['modifier'] ?? 0,
                'description' => $modifier['description'] ?? '',
                'impact' => $modifier['years_impact'] ?? 0
            ];
        }

        // Гипертония
        if (isset($data['hypertension'])) {
            $modifier = $this->getModifier('hypertension', $data['hypertension']);
            $modifiers['hypertension'] = [
                'name' => 'Гипертония',
                'value' => $modifier['modifier'] ?? 0,
                'description' => $modifier['description'] ?? '',
                'impact' => $modifier['years_impact'] ?? 0
            ];
        }

        // Диабет
        if (isset($data['diabetes'])) {
            $modifier = $this->getModifier('diabetes', $data['diabetes']);
            $modifiers['diabetes'] = [
                'name' => 'Диабет',
                'value' => $modifier['modifier'] ?? 0,
                'description' => $modifier['description'] ?? '',
                'impact' => $modifier['years_impact'] ?? 0
            ];
        }

        // Питание
        if (isset($data['diet'])) {
            $modifier = $this->getModifier('diet', $data['diet']);
            $modifiers['diet'] = [
                'name' => 'Питание',
                'value' => $modifier['modifier'] ?? 0,
                'description' => $modifier['description'] ?? '',
                'impact' => $modifier['years_impact'] ?? 0
            ];
        }

        // Наследственность
        if (isset($data['heredity'])) {
            $modifier = $this->getModifier('heredity', $data['heredity']);
            $modifiers['heredity'] = [
                'name' => 'Наследственность',
                'value' => $modifier['modifier'] ?? 0,
                'description' => $modifier['description'] ?? '',
                'impact' => $modifier['years_impact'] ?? 0
            ];
        }

        // Семейное положение
        if (isset($data['marital'])) {
            $modifier = $this->getModifier('marital', $data['marital']);
            $modifiers['marital'] = [
                'name' => 'Семейное положение',
                'value' => $modifier['modifier'] ?? 0,
                'description' => $modifier['description'] ?? '',
                'impact' => $modifier['years_impact'] ?? 0
            ];
        }

        // Стресс
        if (isset($data['stress'])) {
            $modifier = $this->getModifier('stress', $data['stress']);
            $modifiers['stress'] = [
                'name' => 'Уровень стресса',
                'value' => $modifier['modifier'] ?? 0,
                'description' => $modifier['description'] ?? '',
                'impact' => $modifier['years_impact'] ?? 0
            ];
        }

        // Образование
        if (isset($data['education'])) {
            $modifier = $this->getModifier('education', $data['education']);
            $modifiers['education'] = [
                'name' => 'Образование',
                'value' => $modifier['modifier'] ?? 0,
                'description' => $modifier['description'] ?? '',
                'impact' => $modifier['years_impact'] ?? 0
            ];
        }

        // Финансовое положение
        if (isset($data['financial'])) {
            $modifier = $this->getModifier('financial', $data['financial']);
            $modifiers['financial'] = [
                'name' => 'Финансовое положение',
                'value' => $modifier['modifier'] ?? 0,
                'description' => $modifier['description'] ?? '',
                'impact' => $modifier['years_impact'] ?? 0
            ];
        }

        // Социальная активность
        if (isset($data['social'])) {
            $modifier = $this->getModifier('social', $data['social']);
            $modifiers['social'] = [
                'name' => 'Социальная активность',
                'value' => $modifier['modifier'] ?? 0,
                'description' => $modifier['description'] ?? '',
                'impact' => $modifier['years_impact'] ?? 0
            ];
        }

        return $modifiers;
    }

    /**
     * Получить модификатор по фактору и значению
     */
    private function getModifier(string $factor, string $key): array
    {
        return $this->repo->get($factor, $key, ['modifier' => 0]);
    }

    /**
     * Получить модификатор для сна (J-shaped curve)
     */
    private function getSleepModifier(int $hours): array
    {
        $key = match($hours) {
            5 => '_5_hours',
            6 => '_6_hours',
            7 => '_7_hours',
            8 => '_8_hours',
            9 => '_9_hours',
            default => ($hours < 5 ? '_5_hours' : '_10_plus_hours')
        };

        return $this->repo->get('sleep', $key, ['modifier' => 0]);
    }

    /**
     * Смягчить накопленный эффект модификаторов вблизи и ниже порога.
     *
     * Ниже $floor (половина базовой ПЖ) значения экспоненциально
     * приближаются к асимптоте $floor - $scale, а не обрезаются в одну
     * фиксированную точку — так разные по тяжести профили остаются
     * различимыми, а результат не уходит в абсурдные величины.
     */
    private function applySoftFloor(float $rawLE, float $baseLE): float
    {
        $floor = $baseLE * 0.5;
        $scale = 15;

        if ($rawLE >= $floor) {
            return $rawLE;
        }

        $deficit = $floor - $rawLE;
        return $floor - $scale * (1 - exp(-$deficit / $scale));
    }

    /**
     * Рассчитать BMI
     */
    private function calculateBMI(float $height, float $weight): float
    {
        $heightInMeters = $height / 100;
        return $weight / ($heightInMeters * $heightInMeters);
    }

    /**
     * Получить модификатор для BMI
     */
    private function getBMIModifier(float $bmi): array
    {
        $key = match(true) {
            $bmi < 18.5 => 'underweight',
            $bmi < 25 => 'normal',
            $bmi < 30 => 'overweight',
            $bmi < 35 => 'obese_class_1',
            $bmi < 40 => 'obese_class_2',
            default => 'obese_class_3'
        };

        return $this->repo->get('bmi', $key, ['modifier' => 0]);
    }

    /**
     * Рассчитать индекс риска
     */
    private function calculateRiskIndex(float $adjustedLE, float $baseLE): float
    {
        return round(($adjustedLE / $baseLE) * 100, 1);
    }

    /**
     * Определить уровень риска
     */
    private function determineRiskLevel(float $riskIndex): string
    {
        if ($riskIndex >= 110) {
            return 'low';
        } elseif ($riskIndex >= 90) {
            return 'medium';
        } else {
            return 'high';
        }
    }

    /**
     * Получить статистику по сравнению стран
     */
    public function getCountryComparison(string $country, string $gender): array
    {
        return $this->countryLifespan->getComparison($country, $gender);
    }
}


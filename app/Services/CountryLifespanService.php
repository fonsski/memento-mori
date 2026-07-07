<?php

namespace App\Services;

use App\Repositories\CoefficientRepository;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class CountryLifespanService
{
    private const CACHE_TTL_DAYS = 30;
    private const REQUEST_TIMEOUT = 3;
    private const WORLD_BANK_INDICATORS = [
        'male' => 'SP.DYN.LE00.MA.IN',
        'female' => 'SP.DYN.LE00.FE.IN',
    ];

    private CoefficientRepository $repo;

    public function __construct(CoefficientRepository $repo)
    {
        $this->repo = $repo;
    }

    /**
     * Список поддерживаемых стран: код => отображаемое имя
     */
    public function getSupportedCountries(): array
    {
        $countries = $this->repo->load('countries');

        return array_map(fn($country) => $country['name'], $countries);
    }

    public function isSupported(string $countryCode): bool
    {
        return array_key_exists($countryCode, $this->repo->load('countries'));
    }

    /**
     * Получить ожидаемую продолжительность жизни при рождении для страны и пола.
     * Пытается получить актуальные данные из World Bank Open Data (с кэшированием),
     * при недоступности сети — использует статический резервный набор данных.
     */
    public function getLifespan(string $countryCode, string $gender): array
    {
        $cacheKey = $this->cacheKey($countryCode, $gender);

        return Cache::remember($cacheKey, now()->addDays(self::CACHE_TTL_DAYS), function () use ($countryCode, $gender) {
            return $this->fetchOneFromWorldBank($countryCode, $gender) ?? $this->fallback($countryCode, $gender);
        });
    }

    /**
     * Сравнение ожидаемой продолжительности жизни по всем поддерживаемым странам.
     *
     * Все ещё не закэшированные страны запрашиваются одним параллельным пулом
     * запросов, а не последовательно — иначе страница ждала бы N таймаутов подряд.
     */
    public function getComparison(string $currentCountry, string $gender): array
    {
        $countries = $this->repo->load('countries');
        $this->warmCache(array_keys($countries), $gender);

        $comparison = [];
        $userLE = $this->getLifespan($currentCountry, $gender)['value'] ?? 0;

        foreach ($countries as $code => $country) {
            $le = $this->getLifespan($code, $gender)['value'] ?? 0;
            $difference = $userLE - $le;

            $comparison[$code] = [
                'name' => $country['name'],
                'lifespan' => $le,
                'difference' => round($difference, 1),
                'status' => $difference > 0 ? 'better' : ($difference < 0 ? 'worse' : 'equal'),
            ];
        }

        uasort($comparison, fn($a, $b) => $b['lifespan'] <=> $a['lifespan']);

        return $comparison;
    }

    /**
     * Заранее прогреть кэш для списка стран одним параллельным пулом запросов,
     * чтобы не ждать таймаут World Bank API по очереди для каждой страны.
     */
    private function warmCache(array $countryCodes, string $gender): void
    {
        $indicator = self::WORLD_BANK_INDICATORS[$gender] ?? null;
        $missing = array_filter($countryCodes, fn($code) => !Cache::has($this->cacheKey($code, $gender)));

        if (empty($missing) || !$indicator) {
            return;
        }

        try {
            $responses = Http::pool(fn (Pool $pool) => array_map(
                fn($code) => $pool->as($code)
                    ->timeout(self::REQUEST_TIMEOUT)
                    ->get("https://api.worldbank.org/v2/country/{$code}/indicator/{$indicator}", [
                        'format' => 'json',
                        'per_page' => 20,
                    ]),
                $missing
            ));
        } catch (Throwable $e) {
            Log::warning('World Bank API pool request failed: ' . $e->getMessage());
            $responses = [];
        }

        foreach ($missing as $code) {
            $value = $this->parseWorldBankResponse($responses[$code] ?? null) ?? $this->fallback($code, $gender);
            Cache::put($this->cacheKey($code, $gender), $value, now()->addDays(self::CACHE_TTL_DAYS));
        }
    }

    private function fetchOneFromWorldBank(string $countryCode, string $gender): ?array
    {
        $indicator = self::WORLD_BANK_INDICATORS[$gender] ?? null;
        if (!$indicator) {
            return null;
        }

        try {
            $response = Http::timeout(self::REQUEST_TIMEOUT)->get(
                "https://api.worldbank.org/v2/country/{$countryCode}/indicator/{$indicator}",
                ['format' => 'json', 'per_page' => 20]
            );

            return $this->parseWorldBankResponse($response);
        } catch (Throwable $e) {
            Log::warning("World Bank API unavailable for {$countryCode}/{$gender}: " . $e->getMessage());
            return null;
        }
    }

    private function parseWorldBankResponse(mixed $response): ?array
    {
        if (!$response instanceof Response) {
            return null;
        }

        try {
            if (!$response->successful()) {
                return null;
            }

            $records = $response->json()[1] ?? [];
            foreach ($records as $record) {
                if (isset($record['value']) && $record['value'] !== null) {
                    return [
                        'value' => round((float)$record['value'], 1),
                        'year' => (int)$record['date'],
                        'source' => 'World Bank Open Data',
                    ];
                }
            }
        } catch (Throwable $e) {
            return null;
        }

        return null;
    }

    private function fallback(string $countryCode, string $gender): array
    {
        $countries = $this->repo->load('countries');
        $data = $countries[$countryCode][$gender] ?? null;

        if (!$data) {
            return ['value' => 0, 'year' => null, 'source' => 'нет данных'];
        }

        return $data;
    }

    private function cacheKey(string $countryCode, string $gender): string
    {
        return "life_expectancy.{$countryCode}.{$gender}";
    }
}

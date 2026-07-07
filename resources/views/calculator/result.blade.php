@extends('layouts.app')

@section('title', 'Результаты расчета')

@section('styles')
<style>
    .result-page {
        max-width: 800px;
        margin: var(--spacing-2xl) auto;
    }

    .result-hero {
        background-color: var(--color-dark-gray);
        border: 1px solid var(--color-gray);
        padding: var(--spacing-3xl) var(--spacing-2xl);
        text-align: center;
        margin-bottom: var(--spacing-2xl);
    }

    .result-number {
        font-family: var(--font-mono);
        font-size: 72px;
        font-weight: 700;
        margin-bottom: var(--spacing-md);
    }

    .result-label {
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        opacity: 0.8;
    }

    .result-lifespan {
        font-size: 18px;
        margin-top: var(--spacing-lg);
        padding-top: var(--spacing-lg);
        border-top: 1px solid var(--color-gray);
    }

    .risk-level {
        display: inline-block;
        padding: var(--spacing-md) var(--spacing-lg);
        margin-top: var(--spacing-lg);
        border: 1px solid var(--color-gray);
    }

    .risk-index {
        font-family: var(--font-mono);
        font-size: 24px;
        font-weight: 700;
    }

    .section {
        background-color: var(--color-dark-gray);
        border: 1px solid var(--color-gray);
        padding: var(--spacing-xl);
        margin-bottom: var(--spacing-xl);
    }

    .section h4 {
        margin-bottom: var(--spacing-lg);
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .modifier-item {
        padding: var(--spacing-md);
        background-color: var(--color-gray);
        margin-bottom: var(--spacing-md);
        border-left: 4px solid var(--color-gray);
    }

    .modifier-item.positive {
        border-left-color: var(--color-green);
    }

    .modifier-item.negative {
        border-left-color: var(--color-red);
    }

    .modifier-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: var(--spacing-sm);
    }

    .modifier-name {
        font-weight: 600;
    }

    .modifier-impact {
        font-family: var(--font-mono);
        font-weight: 700;
    }

    .modifier-impact.positive {
        color: var(--color-green);
    }

    .modifier-impact.negative {
        color: var(--color-red);
    }

    .modifier-description {
        font-size: 12px;
        opacity: 0.8;
    }

    .recommendation-item {
        background-color: var(--color-gray);
        padding: var(--spacing-lg);
        margin-bottom: var(--spacing-lg);
        border-left: 4px solid var(--color-green);
    }

    .recommendation-icon {
        font-size: 24px;
        margin-right: var(--spacing-md);
        display: inline-block;
    }

    .recommendation-content {
        display: inline-block;
        width: calc(100% - 50px);
        vertical-align: top;
    }

    .recommendation-gain {
        font-family: var(--font-mono);
        font-weight: 700;
        color: var(--color-green);
        font-size: 16px;
        margin-bottom: var(--spacing-sm);
    }

    .recommendation-action {
        font-weight: 600;
        margin-bottom: var(--spacing-sm);
    }

    .recommendation-description {
        font-size: 13px;
        opacity: 0.8;
    }

    .actions {
        display: flex;
        gap: var(--spacing-lg);
        justify-content: center;
        margin-top: var(--spacing-2xl);
    }

    .actions a, .actions button {
        flex: 1;
        max-width: 200px;
    }

    @media (max-width: 768px) {
        .result-number {
            font-size: 48px;
        }

        .actions {
            flex-wrap: wrap;
        }

        .actions a, .actions button {
            max-width: 100%;
        }
    }
</style>
@endsection

@section('content')
<div class="result-page">
    @php
        $heroAge = (int)($data['age'] ?? 0);
        $heroAdjustedLe = (float)($results['adjusted_lifespan'] ?? 0);
        $isOverdue = $heroAge > $heroAdjustedLe;
        $overdueYears = round($heroAge - $heroAdjustedLe, 1);
    @endphp

    <!-- Hero Result -->
    <div class="result-hero">
        @if($isOverdue)
            <div class="result-number" style="color: var(--color-red);">0</div>
            <div class="result-label">лет осталось по статистике</div>
            <p style="font-size: 13px; color: var(--color-light-gray); max-width: 480px; margin: var(--spacing-md) auto 0;">
                ⚠ Ваш текущий возраст ({{ $heroAge }}) уже превышает статистическую ожидаемую продолжительность жизни
                при нынешних факторах риска на {{ $overdueYears }} {{ $overdueYears == 1 ? 'год' : 'лет' }}.
                Это не предсказание смерти, а сигнал очень высокого риска — модель показывает,
                что часть факторов ниже уносит больше лет, чем даёт запас базовая ПЖ.
                Посмотрите сценарии и рекомендации ниже — они показывают, как это можно изменить.
            </p>
        @else
            <div class="result-number">{{ $results['remaining_years'] }}</div>
            <div class="result-label">лет осталось по статистике</div>
        @endif

        <div class="result-lifespan">
            Ожидаемая продолжительность жизни при текущих факторах риска: <strong>{{ $results['adjusted_lifespan'] }}</strong> лет
        </div>

        <div class="risk-level">
            <div style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: var(--spacing-sm);">Индекс риска</div>
            <div class="risk-index">{{ $results['risk_index'] }}%</div>
            <div style="font-size: 12px; margin-top: var(--spacing-sm); text-transform: uppercase;">
                @if($results['risk_level'] === 'low')
                    ✓ Низкий риск
                @elseif($results['risk_level'] === 'medium')
                    ⚠ Средний риск
                @else
                    ⚠ Высокий риск
                @endif
            </div>
        </div>
    </div>

    <!-- Life Timeline Visualization -->
    <div class="section" style="margin: var(--spacing-xl) 0;">
        <h4>Ваша жизненная шкала</h4>
        <p style="margin-bottom: var(--spacing-lg); color: var(--color-light-gray); font-size: 13px;">
            Визуализация прожитого времени и предполагаемого оставшегося периода
        </p>
        
        @php
            $age = (int)($data['age'] ?? 0);
            $adjusted_le = (float)($results['adjusted_lifespan'] ?? 0);
            $isOverdue = $age > $adjusted_le;
            $lived_percentage = min(($age / max($adjusted_le, $age, 1)) * 100, 100);
            $remaining_percentage = max(100 - $lived_percentage, 0);
            // При превышении статистического ожидания рисуем маркер там, где эта
            // граница проходит внутри уже прожитого периода, а не обрезаем её молча.
            $expectancyMarkerPercentage = $isOverdue ? min(($adjusted_le / max($age, 1)) * 100, 100) : null;
        @endphp

        <div style="background: var(--color-gray); height: 40px; border-radius: 0; overflow: hidden; margin-bottom: var(--spacing-md); position: relative;">
            <div style="
                display: flex;
                height: 100%;
                background: linear-gradient(to right, var(--color-dark-gray), var(--color-black));
            ">
                <!-- Lived portion -->
                <div style="
                    width: {{ $lived_percentage }}%;
                    background: var(--color-dark-gray);
                    border-right: 2px solid var(--color-light-gray);
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: var(--color-white);
                    font-size: 11px;
                    font-weight: 600;
                    transition: width 0.3s ease;
                ">
                    @if($lived_percentage > 15)
                        {{ round($lived_percentage) }}%
                    @endif
                </div>

                <!-- Remaining portion -->
                <div style="
                    flex: 1;
                    background: var(--color-gray);
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: var(--color-light-gray);
                    font-size: 11px;
                    font-weight: 600;
                ">
                    @if($remaining_percentage > 15)
                        {{ round($remaining_percentage) }}%
                    @endif
                </div>
            </div>

            @if($isOverdue)
                <!-- Marker showing where the statistical life expectancy falls within the already-lived period -->
                <div style="position: absolute; top: 0; bottom: 0; left: {{ $expectancyMarkerPercentage }}%; width: 2px; background: var(--color-red);" title="Статистическая ОПЖ при текущих факторах риска"></div>
            @endif
        </div>

        <div style="display: flex; justify-content: space-between; font-size: 12px; margin-bottom: var(--spacing-lg);">
            <div>
                <div style="color: var(--color-light-gray);">Прожито</div>
                <div style="font-weight: 600;">{{ $age }} лет</div>
            </div>
            <div style="text-align: center;">
                <div style="color: var(--color-light-gray);">Стат. ожидание{{ $isOverdue ? ' (риск)' : '' }}</div>
                <div style="font-weight: 600; {{ $isOverdue ? 'color: var(--color-red);' : '' }}">
                    {{ number_format($adjusted_le, 1, ',', ' ') }} лет
                    @if($isOverdue)
                        <div style="font-size: 11px; font-weight: 400;">превышено на {{ number_format($age - $adjusted_le, 1, ',', ' ') }}</div>
                    @endif
                </div>
            </div>
            <div style="text-align: right;">
                <div style="color: var(--color-light-gray);">Осталось</div>
                <div style="font-weight: 600;">{{ $results['remaining_years'] }} лет</div>
            </div>
        </div>

        <p style="font-size: 12px; color: var(--color-light-gray); margin: 0;">
            💡 Это статистическая оценка на основе научных данных о факторах риска. 
            Улучшение образа жизни может увеличить ожидаемую продолжительность.
        </p>
    </div>

    <!-- Факторы влияния -->
    @if($results['modifiers'])
    <div class="section">
        <h4>Факторы, повлиявшие на результат</h4>
        
        @php
            $positives = array_filter($results['modifiers'], fn($m) => $m['value'] > 0);
            $negatives = array_filter($results['modifiers'], fn($m) => $m['value'] < 0);
        @endphp

        @foreach(array_slice($negatives, 0, 5) as $factor => $modifier)
        <div class="modifier-item negative">
            <div class="modifier-header">
                <span class="modifier-name">{{ $modifier['name'] }}</span>
                <span class="modifier-impact negative">{{ $modifier['impact'] < 0 ? '' : '+' }}{{ round($modifier['impact'], 1) }} лет</span>
            </div>
            <div class="modifier-description">{{ $modifier['description'] }}</div>
        </div>
        @endforeach

        @foreach(array_slice($positives, 0, 3) as $factor => $modifier)
        <div class="modifier-item positive">
            <div class="modifier-header">
                <span class="modifier-name">{{ $modifier['name'] }}</span>
                <span class="modifier-impact positive">+{{ round($modifier['impact'], 1) }} лет</span>
            </div>
            <div class="modifier-description">{{ $modifier['description'] }}</div>
        </div>
        @endforeach
    </div>
    @endif

    <!-- Рекомендации -->
    @if($recommendations)
    <div class="section">
        <h4>Персонализированные рекомендации</h4>
        
        @foreach($recommendations as $rec)
        <div class="recommendation-item">
            <span class="recommendation-icon">{{ $rec['icon'] }}</span>
            <div class="recommendation-content">
                <div class="recommendation-gain">
                    +{{ $rec['potential_gain'] }} {{ $rec['potential_gain'] == 1 ? 'год' : 'года' }}
                </div>
                <div class="recommendation-action">{{ $rec['action'] }}</div>
                <div class="recommendation-description">{{ $rec['description'] }}</div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    <!-- Сценарии "что если" -->
    <div class="section">
        <h4>Сценарии "Что будет если"</h4>
        <div style="display:flex; gap: var(--spacing-md); flex-wrap:wrap;">
            @php
                $d = $data ?? [];
                $height = isset($d['height']) ? (float)$d['height'] : null;
                $weight = isset($d['weight']) ? (float)$d['weight'] : null;
                $bmi = ($height && $weight) ? ($weight / (($height/100)*($height/100))) : null;
            @endphp

            @if(isset($d['smoking']) && !in_array($d['smoking'], ['non_smoker','former_smoker']))
                <button class="btn" data-scenario="quit_smoking">Бросить курить</button>
            @endif

            @if(isset($d['alcohol']) && $d['alcohol'] !== 'non_drinker')
                <button class="btn" data-scenario="reduce_alcohol">Уменьшить алкоголь</button>
            @endif

            @if(isset($d['activity']) && $d['activity'] !== 'regular')
                <button class="btn" data-scenario="start_exercise">Начать заниматься спортом</button>
            @endif

            @if(isset($d['diet']) && $d['diet'] !== 'healthy')
                <button class="btn" data-scenario="improve_diet">Улучшить питание</button>
            @endif

            @if(isset($d['sleep']) && ($d['sleep'] < 7 || $d['sleep'] > 9))
                <button class="btn" data-scenario="normalize_sleep">Нормализовать сон</button>
            @endif

            @if($bmi && $bmi > 25)
                <button class="btn" data-scenario="lose_weight">Нормализовать вес</button>
            @endif

            @if(isset($d['stress']) && in_array($d['stress'], ['moderate','high']))
                <button class="btn" data-scenario="reduce_stress">Снизить стресс</button>
            @endif
        </div>
    </div>

    <!-- Country Comparison -->
    @if(isset($countryComparison))
    <div class="section" style="margin-top: var(--spacing-xl);">
        <h2>Сравнение по странам</h2>
        <p>Ожидаемая продолжительность жизни для {{ $data['gender'] === 'male' ? 'мужчин' : 'женщин' }}:</p>

        <table style="width: 100%; margin: var(--spacing-lg) 0; border-collapse: collapse;">
            <thead>
                <tr style="border-bottom: 2px solid var(--color-light-gray);">
                    <th style="text-align: left; padding: var(--spacing-md);">Страна</th>
                    <th style="text-align: center; padding: var(--spacing-md);">Лет</th>
                    <th style="text-align: center; padding: var(--spacing-md);">Разница</th>
                </tr>
            </thead>
            <tbody>
                @foreach($countryComparison as $key => $comp)
                <tr style="border-bottom: 1px solid var(--color-gray);">
                    <td style="padding: var(--spacing-md);">
                        <strong>{{ $comp['name'] }}</strong>
                        @if($key === ($data['country'] ?? null))
                            <span style="color: var(--color-green); margin-left: var(--spacing-sm);">✓ Ваша страна</span>
                        @endif
                    </td>
                    <td style="text-align: center; padding: var(--spacing-md);">
                        <strong>{{ number_format($comp['lifespan'], 1, ',', ' ') }}</strong>
                    </td>
                    <td style="text-align: center; padding: var(--spacing-md);">
                        @if($comp['difference'] > 0)
                            <span style="color: var(--color-green);">+{{ number_format($comp['difference'], 1, ',', ' ') }}</span>
                        @elseif($comp['difference'] < 0)
                            <span style="color: var(--color-red);">{{ number_format($comp['difference'], 1, ',', ' ') }}</span>
                        @else
                            <span>—</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- Действия -->
    <div class="actions">
        <a href="{{ route('calculator.export') }}" class="btn" download>⬇ Экспортировать результаты</a>
        <a href="{{ route('calculator.reset') }}" class="btn">Начать заново</a>
        <a href="{{ route('welcome') }}" class="btn">На главную</a>
    </div>
</div>

<script>
    console.log('Results loaded successfully');
    // buttons with data-scenario are handled by /js/scenarios.js
</script>
@endsection

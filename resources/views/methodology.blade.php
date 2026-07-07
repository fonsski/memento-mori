@extends('layouts.app')

@section('title', 'Методология')

@section('styles')
<style>
    .methodology-page {
        max-width: 900px;
        margin: var(--spacing-2xl) auto;
    }

    .section-title {
        margin-top: var(--spacing-2xl);
        margin-bottom: var(--spacing-lg);
        border-bottom: 1px solid var(--color-gray);
        padding-bottom: var(--spacing-md);
    }

    .methodology-card {
        background-color: var(--color-dark-gray);
        border: 1px solid var(--color-gray);
        padding: var(--spacing-xl);
        margin-bottom: var(--spacing-xl);
    }

    .formula {
        background-color: var(--color-gray);
        padding: var(--spacing-lg);
        border-left: 4px solid var(--color-orange);
        margin: var(--spacing-lg) 0;
        font-family: var(--font-mono);
        font-size: 13px;
        line-height: 1.6;
    }

    .coefficient-table {
        width: 100%;
        border-collapse: collapse;
        margin: var(--spacing-lg) 0;
    }

    .coefficient-table th,
    .coefficient-table td {
        padding: var(--spacing-md);
        text-align: left;
        border-bottom: 1px solid var(--color-gray);
    }

    .coefficient-table th {
        background-color: var(--color-gray);
        font-weight: 700;
    }

    .coefficient-table td.positive {
        color: var(--color-green);
    }

    .coefficient-table td.negative {
        color: var(--color-red);
    }

    .step-list {
        list-style: decimal;
        padding-left: var(--spacing-xl);
    }

    .step-list li {
        margin-bottom: var(--spacing-md);
    }
</style>
@endsection

@section('content')
<div class="methodology-page">
    <h1>Методология расчёта</h1>

    <div class="methodology-card">
        <h2 class="section-title">1. Базовая ожидаемая продолжительность жизни</h2>
        <p>
            Начальной точкой является официальная статистика ожидаемой продолжительности жизни при рождении
            для вашей страны и пола. Данные автоматически запрашиваются из открытого API
            <strong>World Bank Open Data</strong> (показатель SP.DYN.LE00.MA.IN / SP.DYN.LE00.FE.IN) и кэшируются на 30 дней.
            Если API временно недоступен, используется резервный набор данных с указанием года и источника.
        </p>
        <p>
            Например, текущие значения для России:
        </p>
        <ul>
            <li><strong>Мужчины:</strong> 67.3 года</li>
            <li><strong>Женщины:</strong> 76.8 года</li>
        </ul>
        <p style="font-size: 12px; opacity: 0.8;">
            Источник: Росстат / World Bank Open Data. Поддерживается несколько стран, список постепенно расширяется.
        </p>
    </div>

    <div class="methodology-card">
        <h2 class="section-title">2. Применение коэффициентов (модификаторов)</h2>
        <p>
            К базовой ПЖ применяются 15 модификаторов, которые увеличивают или уменьшают ожидаемую продолжительность жизни 
            на основе 15 факторов риска:
        </p>
        <table class="coefficient-table">
            <tr>
                <th>Фактор</th>
                <th>Минимум</th>
                <th>Максимум</th>
                <th>Влияние</th>
            </tr>
            <tr>
                <td>Курение</td>
                <td class="negative">-0.65</td>
                <td class="positive">0</td>
                <td>до -10.5 лет</td>
            </tr>
            <tr>
                <td>Алкоголь</td>
                <td class="negative">-0.12</td>
                <td class="positive">+0.02</td>
                <td>до -3.5 лет</td>
            </tr>
            <tr>
                <td>Физическая активность</td>
                <td class="negative">-0.12</td>
                <td class="positive">+0.10</td>
                <td>до +2.5 лет</td>
            </tr>
            <tr>
                <td>Род деятельности</td>
                <td class="negative">-0.15</td>
                <td class="positive">+0.02</td>
                <td>до -3.5 лет</td>
            </tr>
            <tr>
                <td>Сон (J-curve)</td>
                <td class="negative">-0.25</td>
                <td class="positive">0</td>
                <td>до ±5 лет</td>
            </tr>
            <tr>
                <td>BMI</td>
                <td class="negative">-0.25</td>
                <td class="positive">0</td>
                <td>до -7 лет</td>
            </tr>
            <tr>
                <td>Гипертония</td>
                <td class="negative">-0.15</td>
                <td class="positive">0</td>
                <td>до -4.5 лет</td>
            </tr>
            <tr>
                <td>Диабет</td>
                <td class="negative">-0.12</td>
                <td class="positive">0</td>
                <td>до -4 лет</td>
            </tr>
            <tr>
                <td>Питание</td>
                <td class="negative">-0.08</td>
                <td class="positive">+0.06</td>
                <td>до +1.5 лет</td>
            </tr>
            <tr>
                <td>Наследственность</td>
                <td class="negative">-0.12</td>
                <td class="positive">0</td>
                <td>до -3.5 лет</td>
            </tr>
            <tr>
                <td>Семейное положение</td>
                <td class="negative">-0.05</td>
                <td class="positive">+0.03</td>
                <td>до ±1 года</td>
            </tr>
            <tr>
                <td>Стресс</td>
                <td class="negative">-0.08</td>
                <td class="positive">0</td>
                <td>до -2 лет</td>
            </tr>
            <tr>
                <td>Образование</td>
                <td class="negative">-0.02</td>
                <td class="positive">+0.04</td>
                <td>до +1 года</td>
            </tr>
            <tr>
                <td>Финансовое положение</td>
                <td class="negative">-0.08</td>
                <td class="positive">+0.08</td>
                <td>до ±2 лет</td>
            </tr>
            <tr>
                <td>Социальная активность</td>
                <td class="negative">-0.04</td>
                <td class="positive">+0.03</td>
                <td>до +0.8 года</td>
            </tr>
        </table>
    </div>

    <div class="methodology-card">
        <h2 class="section-title">3. Мультипликативная формула</h2>
        <p>
            Коэффициенты применяются мультипликативно (перемножением), а не аддитивно (суммированием):
        </p>
        <div class="formula">
LE_final = LE_base × (1 + m_smoking) × (1 + m_alcohol) × (1 + m_activity) × ...
        </div>
        <p>
            <strong>Почему мультипликативно?</strong>
        </p>
        <ul>
            <li>Более реалистично: факторы взаимодействуют между собой</li>
            <li>Избегает абсурдных результатов (например, -500% жизни)</li>
            <li>Отражает научные модели кумулятивного ущерба организму</li>
        </ul>
    </div>

    <div class="methodology-card">
        <h2 class="section-title">4. Расчёт оставшихся лет</h2>
        <div class="formula">
Remaining_years = LE_final - Current_age
        </div>
        <p>
            Оставшиеся годы рассчитываются путём вычитания текущего возраста из финальной ожидаемой продолжительности жизни.
        </p>
    </div>

    <div class="methodology-card">
        <h2 class="section-title">5. Индекс риска</h2>
        <div class="formula">
Risk_index = (LE_final / LE_base) × 100 %
        </div>
        <p>
            Индекс показывает, насколько ваша ЖЖ отличается от базовой:
        </p>
        <ul>
            <li><strong>≥110%</strong> → Низкий риск (дополнительные факторы благоприятны)</li>
            <li><strong>90–110%</strong> → Средний риск (примерно как среднестатистический человек)</li>
            <li><strong>&lt;90%</strong> → Высокий риск (факторы риска перевешивают)</li>
        </ul>
    </div>

    <div class="methodology-card">
        <h2 class="section-title">6. Персонализированные рекомендации</h2>
        <p>
            Система анализирует ваши данные и предлагает топ-5 действий, которые могут увеличить вашу ожидаемую продолжительность жизни.
        </p>
        <p>
            Рекомендации приоритизируются по потенциальному выигрышу в годах (наибольший прирост первым).
        </p>
    </div>

    <div class="methodology-card">
        <h2 class="section-title">7. Сценарии «Что будет если»</h2>
        <p>
            После получения результата пользователь может испытать различные сценарии изменения факторов:
        </p>
        <ol class="step-list">
            <li><strong>Бросить курить</strong> — переставить курение на «никогда не курил»</li>
            <li><strong>Уменьшить алкоголь</strong> — переставить на «редко»</li>
            <li><strong>Начать спорт</strong> — переставить активность на «регулярно»</li>
            <li><strong>Улучшить питание</strong> — переставить на «здоровое»</li>
            <li><strong>Нормализовать сон</strong> — установить 7 часов</li>
            <li><strong>Нормализовать вес</strong> — вычислить целевой BMI=24</li>
            <li><strong>Снизить стресс</strong> — переставить на «низкий»</li>
        </ol>
        <p>
            Система пересчитывает результаты для каждого сценария и показывает потенциальный прирост лет жизни.
        </p>
    </div>

    <div class="methodology-card">
        <h2 class="section-title">Ограничения и допущения</h2>
        <ul>
            <li><strong>Популяционные данные:</strong> Результаты основаны на средних значениях. Индивидуальные результаты могут варьироваться.</li>
            <li><strong>Взаимодействия факторов не моделируются:</strong> Система не учитывает синергию между факторами (например, курение + малоподвижность имеют больший вред).</li>
            <li><strong>Генетика упрощена:</strong> Мы используем косвенный показатель (возраст смерти родителей), а не генетическое тестирование.</li>
            <li><strong>Случайные события не учитываются:</strong> Несчастные случаи, катастрофы, войны — невозможно спрогнозировать.</li>
            <li><strong>Прогресс медицины:</strong> Коэффициенты основаны на текущих данных и могут измениться с развитием медицины.</li>
        </ul>
    </div>

    <div class="methodology-card">
        <h2 class="section-title">Источники данных</h2>
        <p>
            Полный список научных источников доступен в разделе <a href="{{ route('sources') }}">«Научные источники»</a>.
        </p>
        <p>
            Ключевые источники: Lancet Global Burden of Disease Study, CDC, WHO, Framingham Heart Study, национальная статистика.
        </p>
    </div>
</div>
@endsection

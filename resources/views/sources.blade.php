@extends('layouts.app')

@section('title', 'Научные источники')

@section('styles')
<style>
    .sources-page {
        max-width: 900px;
        margin: var(--spacing-2xl) auto;
    }

    .source-category {
        background-color: var(--color-dark-gray);
        border: 1px solid var(--color-gray);
        padding: var(--spacing-xl);
        margin-bottom: var(--spacing-xl);
    }

    .source-category h3 {
        margin-top: 0;
        margin-bottom: var(--spacing-lg);
        color: var(--color-light);
        border-bottom: 1px solid var(--color-gray);
        padding-bottom: var(--spacing-md);
    }

    .source-list {
        list-style: none;
        padding: 0;
    }

    .source-item {
        padding: var(--spacing-md) 0;
        border-bottom: 1px solid var(--color-gray);
    }

    .source-item:last-child {
        border-bottom: none;
    }

    .source-title {
        font-weight: bold;
        display: block;
        margin-bottom: var(--spacing-sm);
    }

    .source-authors {
        font-size: 12px;
        color: var(--color-light-gray);
        display: block;
        margin-bottom: var(--spacing-sm);
    }

    .source-link {
        font-size: 12px;
        color: var(--color-orange);
        text-decoration: none;
    }

    .source-link:hover {
        text-decoration: underline;
    }

    .impact-factor {
        display: inline-block;
        background-color: var(--color-gray);
        padding: 2px 6px;
        border-radius: 2px;
        font-size: 11px;
        margin-left: var(--spacing-md);
    }
</style>
@endsection

@section('content')
<div class="sources-page">
    <h1>Научные источники</h1>
    <p style="color: var(--color-light-gray); margin-bottom: var(--spacing-xl);">
        Все коэффициенты в этом приложении основаны на peer-reviewed исследованиях.
        Ниже представлены основные источники данных.
    </p>

    <!-- Smoking -->
    <div class="source-category">
        <h3>Курение</h3>
        <ul class="source-list">
            <li class="source-item">
                <span class="source-title">Global Burden of Disease Study 2019</span>
                <span class="source-authors">The Lancet, 2020</span>
                <span class="impact-factor">IF: 82.5</span>
                <a href="https://pubmed.ncbi.nlm.nih.gov/32259479/" target="_blank" class="source-link">
                    DOI: 10.1016/S0140-6736(20)30752-2
                </a>
            </li>
            <li class="source-item">
                <span class="source-title">Smoking and Health: American Cancer Society</span>
                <span class="source-authors">American Cancer Society, 2023</span>
                <a href="https://www.cancer.org/" target="_blank" class="source-link">
                    www.cancer.org
                </a>
            </li>
            <li class="source-item">
                <span class="source-title">Life expectancy reduction from smoking</span>
                <span class="source-authors">CDC, National Center for Chronic Disease Prevention</span>
                <a href="https://www.cdc.gov/tobacco/" target="_blank" class="source-link">
                    CDC Tobacco
                </a>
            </li>
        </ul>
    </div>

    <!-- Alcohol -->
    <div class="source-category">
        <h3>Алкоголь</h3>
        <ul class="source-list">
            <li class="source-item">
                <span class="source-title">Alcohol consumption and risk of cardiovascular disease: A systematic review and meta-analysis</span>
                <span class="source-authors">The Lancet, 2018</span>
                <span class="impact-factor">IF: 82.5</span>
                <a href="https://pubmed.ncbi.nlm.nih.gov/29326322/" target="_blank" class="source-link">
                    DOI: 10.1016/S0140-6736(18)30134-X
                </a>
            </li>
            <li class="source-item">
                <span class="source-title">The risks of alcohol consumption</span>
                <span class="source-authors">WHO Global Status Report on Alcohol, 2018</span>
                <a href="https://www.who.int/" target="_blank" class="source-link">
                    WHO Official
                </a>
            </li>
        </ul>
    </div>

    <!-- Physical Activity -->
    <div class="source-category">
        <h3>Физическая активность</h3>
        <ul class="source-list">
            <li class="source-item">
                <span class="source-title">Physical activity and mortality: a 20-year study</span>
                <span class="source-authors">New England Journal of Medicine, 2019</span>
                <span class="impact-factor">IF: 92.6</span>
                <a href="https://pubmed.ncbi.nlm.nih.gov/30700701/" target="_blank" class="source-link">
                    PMID: 30700701
                </a>
            </li>
            <li class="source-item">
                <span class="source-title">WHO Guidelines on Physical Activity</span>
                <span class="source-authors">World Health Organization, 2020</span>
                <a href="https://www.who.int/publications/guidelines" target="_blank" class="source-link">
                    WHO Publications
                </a>
            </li>
        </ul>
    </div>

    <!-- BMI and Weight -->
    <div class="source-category">
        <h3>Индекс массы тела (BMI)</h3>
        <ul class="source-list">
            <li class="source-item">
                <span class="source-title">Body Mass Index and Mortality: A meta-analysis</span>
                <span class="source-authors">The Lancet, 2016</span>
                <span class="impact-factor">IF: 82.5</span>
                <a href="https://pubmed.ncbi.nlm.nih.gov/27061677/" target="_blank" class="source-link">
                    DOI: 10.1016/S0140-6736(16)30175-1
                </a>
            </li>
        </ul>
    </div>

    <!-- Sleep -->
    <div class="source-category">
        <h3>Сон</h3>
        <ul class="source-list">
            <li class="source-item">
                <span class="source-title">Sleep duration and mortality: a systematic review and meta-analysis</span>
                <span class="source-authors">Journal of Sleep Research, 2016</span>
                <a href="https://pubmed.ncbi.nlm.nih.gov/26989003/" target="_blank" class="source-link">
                    DOI: 10.1111/jsr.12396
                </a>
            </li>
        </ul>
    </div>

    <!-- Hypertension -->
    <div class="source-category">
        <h3>Гипертония</h3>
        <ul class="source-list">
            <li class="source-item">
                <span class="source-title">2019 ESH/ESC Guidelines for Blood Pressure Management</span>
                <span class="source-authors">European Heart Journal, 2019</span>
                <span class="impact-factor">IF: 39.3</span>
                <a href="https://pubmed.ncbi.nlm.nih.gov/31009926/" target="_blank" class="source-link">
                    DOI: 10.1093/eurheartj/ehz455
                </a>
            </li>
        </ul>
    </div>

    <!-- Diabetes -->
    <div class="source-category">
        <h3>Диабет</h3>
        <ul class="source-list">
            <li class="source-item">
                <span class="source-title">Excess mortality associated with diabetes in the United States</span>
                <span class="source-authors">Diabetes Care, 2015</span>
                <a href="https://pubmed.ncbi.nlm.nih.gov/25804868/" target="_blank" class="source-link">
                    DOI: 10.2337/dc14-1289
                </a>
            </li>
        </ul>
    </div>

    <!-- Diet -->
    <div class="source-category">
        <h3>Питание</h3>
        <ul class="source-list">
            <li class="source-item">
                <span class="source-title">PREDIMED Study: Mediterranean diet and cardiovascular disease prevention</span>
                <span class="source-authors">New England Journal of Medicine, 2013</span>
                <span class="impact-factor">IF: 92.6</span>
                <a href="https://pubmed.ncbi.nlm.nih.gov/23432189/" target="_blank" class="source-link">
                    PMID: 23432189
                </a>
            </li>
        </ul>
    </div>

    <!-- National and international statistics -->
    <div class="source-category">
        <h3>Статистика по странам</h3>
        <ul class="source-list">
            <li class="source-item">
                <span class="source-title">World Bank Open Data - Life expectancy at birth</span>
                <span class="source-authors">Индикаторы SP.DYN.LE00.MA.IN / SP.DYN.LE00.FE.IN, используются для автоматического обновления базовой ПЖ по странам</span>
                <a href="https://data.worldbank.org/indicator/SP.DYN.LE00.IN" target="_blank" class="source-link">
                    data.worldbank.org
                </a>
            </li>
            <li class="source-item">
                <span class="source-title">Росстат - Демографическая статистика</span>
                <span class="source-authors">Федеральная служба государственной статистики</span>
                <a href="https://rosstat.gov.ru/" target="_blank" class="source-link">
                    rosstat.gov.ru
                </a>
            </li>
        </ul>
    </div>
</div>
@endsection

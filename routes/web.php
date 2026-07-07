<?php

use App\Http\Controllers\CalculatorController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Calculator routes
Route::get('/calculator/step/1', [CalculatorController::class, 'step1'])->name('calculator.step1');
Route::post('/calculator/step/1', [CalculatorController::class, 'storeStep1'])->name('calculator.store-step1');

Route::get('/calculator/step/2', [CalculatorController::class, 'step2'])->name('calculator.step2');
Route::post('/calculator/step/2', [CalculatorController::class, 'storeStep2'])->name('calculator.store-step2');

Route::get('/calculator/step/3', [CalculatorController::class, 'step3'])->name('calculator.step3');
Route::post('/calculator/step/3', [CalculatorController::class, 'storeStep3'])->name('calculator.store-step3');

Route::get('/calculator/step/4', [CalculatorController::class, 'step4'])->name('calculator.step4');
Route::post('/calculator/step/4', [CalculatorController::class, 'storeStep4'])->name('calculator.store-step4');

Route::get('/calculator/result', [CalculatorController::class, 'result'])->name('calculator.result');
Route::post('/calculator/scenario', [CalculatorController::class, 'scenario'])->name('calculator.scenario');
Route::get('/calculator/export', [CalculatorController::class, 'export'])->name('calculator.export');
Route::get('/calculator/reset', [CalculatorController::class, 'reset'])->name('calculator.reset');
Route::get('/about', function(){ return view('about'); })->name('about');
Route::get('/sources', function(){ return view('sources'); })->name('sources');
// Information pages
Route::get('/faq', function(){ return view('faq'); })->name('faq');
Route::get('/methodology', function(){ return view('methodology'); })->name('methodology');

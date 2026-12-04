
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VocabularyController;
use App\Http\Controllers\ExerciseController;
use App\Models\Vocabulary;
use App\Http\Controllers\StrokePracticeController;
use App\Http\Controllers\GrammarController;

Route::get('/', function () {
    return view('dashboard', [
        'vocabularyCount' => Vocabulary::query()
            ->where('source_level', 1)
            ->where('syllabus_version', 'HSK3.0-2025')
            ->count(),
    ]);
})->name('dashboard');

// Vocabulario
Route::get('/vocabulario', [
    VocabularyController::class,
    'index',
])->name('vocabulary.index');

Route::get('/vocabulario/{vocabulary}', [
    VocabularyController::class,
    'show',
])->name('vocabulary.show');

// Gramática
Route::get('/gramatica', [
    GrammarController::class,
    'index',
])->name('grammar.index');

Route::get('/gramatica/{grammarPoint:slug}', [
    GrammarController::class,
    'show',
])->name('grammar.show');

// Menú de ejercicios
Route::get('/ejercicios', [
    ExerciseController::class,
    'index',
])->name('exercises.index');

// Iniciar una práctica
Route::post('/ejercicios/iniciar', [
    ExerciseController::class,
    'start',
])->name('exercises.start');

// Preguntas y respuestas
Route::get('/ejercicios/practicar', [
    ExerciseController::class,
    'practice',
])->name('exercises.practice');

Route::post('/ejercicios/responder', [
    ExerciseController::class,
    'answer',
])->name('exercises.answer');

Route::post('/ejercicios/siguiente', [
    ExerciseController::class,
    'next',
])->name('exercises.next');

// Resultados
Route::get('/ejercicios/resultados', [
    ExerciseController::class,
    'result',
])->name('exercises.result');

// Compatibilidad con la ruta anterior
Route::get('/ejercicios/vocabulario', [
    ExerciseController::class,
    'vocabulary',
])->name('exercises.vocabulary');

Route::get('/escritura', [StrokePracticeController::class, 'index'])
    ->name('strokes.index');

    use App\Http\Controllers\GrammarExerciseController;

Route::prefix('ejercicios/gramatica')
    ->name('grammar-exercises.')
    ->controller(GrammarExerciseController::class)
    ->group(function () {

        Route::get('/', 'index')->name('index');

        Route::post('/iniciar', 'start')->name('start');

        Route::get('/practicar', 'practice')->name('practice');

        Route::post('/responder', 'answer')->name('answer');

        Route::post('/siguiente', 'next')->name('next');

        Route::get('/resultados', 'result')->name('result');
    });
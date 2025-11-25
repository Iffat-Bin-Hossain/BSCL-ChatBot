<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\FAQController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Chat API Routes
Route::prefix('chat')->group(function () {
    Route::post('/start-session', [ChatController::class, 'startSession']);
    Route::post('/start', [ChatController::class, 'sendMessage']); // For combined start and send
    Route::post('/send', [ChatController::class, 'sendMessage']);
    Route::post('/send-message', [ChatController::class, 'sendMessage']); // Keep backward compatibility
    Route::post('/end-session', [ChatController::class, 'endSession']);
    Route::get('/history/{session_id}', [ChatController::class, 'getChatHistory']);
    Route::get('/sessions', [ChatController::class, 'getSessions']);
});

// Debug routes
Route::get('/debug/config', [ChatController::class, 'debugConfig']);
Route::post('/debug/question', [ChatController::class, 'debugQuestion']);
Route::post('/debug/gemini', [ChatController::class, 'debugGemini']);

// FAQ API Routes
Route::prefix('faqs')->group(function () {
    Route::get('/', [FAQController::class, 'index']);
    Route::post('/', [FAQController::class, 'store']);
    Route::get('/categories', [FAQController::class, 'getCategories']);
    Route::get('/category/{category}', [FAQController::class, 'getByCategory']);
    Route::get('/{faq}', [FAQController::class, 'show']);
    Route::put('/{faq}', [FAQController::class, 'update']);
    Route::delete('/{faq}', [FAQController::class, 'destroy']);
});

// CORS preflight
Route::options('{any}', function () {
    return response()->json(['status' => 'ok'], 200);
})->where('any', '.*');

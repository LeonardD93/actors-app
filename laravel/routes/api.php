<?php
use App\Http\Controllers\SubmissionController;
use Illuminate\Support\Facades\Route;

Route::get('/actors/prompt-validation', [SubmissionController::class, 'promptValidation']);
Route::get('/submissions',  [SubmissionController::class, 'index']);
Route::post('/submissions',     [SubmissionController::class, 'store'])->name('submissions.store');
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SubmissionController;


Route::get('/',            [SubmissionController::class, 'createForm'])->name('submissions.create');
Route::get('/submissions', [SubmissionController::class, 'index'])->name('submissions.index');
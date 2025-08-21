<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KnowledgeController;

Route::get('/', [KnowledgeController::class, 'index']);

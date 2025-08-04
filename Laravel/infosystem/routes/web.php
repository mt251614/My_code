<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

// 頁面進入點：顯示儀表板
Route::get('/', [DashboardController::class, 'index']);

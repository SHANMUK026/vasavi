<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\JobController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:api')->group(function () {
    // Auth routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh', [AuthController::class, 'refresh']);
    Route::get('/user-profile', [AuthController::class, 'userProfile']);

    // Category routes
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/{category}', [CategoryController::class, 'show']);

    // Expense routes
    Route::apiResource('expenses', ExpenseController::class);
    Route::get('/expenses-statistics', [ExpenseController::class, 'statistics']);

    // Export routes
    Route::get('/export/expenses/csv', [ExportController::class, 'exportExpensesCSV']);
    Route::get('/export/expenses/pdf', [ExportController::class, 'exportExpensesPDF']);
    Route::get('/export/expenses/excel', [ExportController::class, 'exportExpensesExcel']);

    // Job routes
    Route::post('/jobs/generate-report', [JobController::class, 'generateExpenseReport']);
    Route::post('/jobs/export-expenses', [JobController::class, 'exportExpenses']);

    // Admin routes
    Route::middleware('admin')->group(function () {
        // Category management
        Route::post('/categories', [CategoryController::class, 'store']);
        Route::put('/categories/{category}', [CategoryController::class, 'update']);
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy']);

        // User management
        Route::get('/admin/users', [AdminController::class, 'users']);
        Route::put('/admin/users/{user}/status', [AdminController::class, 'updateUserStatus']);
        Route::put('/admin/users/{user}/role', [AdminController::class, 'updateUserRole']);

        // Expense management
        Route::get('/admin/expenses', [AdminController::class, 'allExpenses']);
        Route::get('/admin/top-spenders', [AdminController::class, 'topSpenders']);
        Route::get('/admin/dashboard-stats', [AdminController::class, 'dashboardStats']);

        // Admin exports
        Route::get('/admin/export/users/csv', [ExportController::class, 'exportUsersCSV']);

        // Admin job routes
        Route::post('/admin/jobs/generate-bulk-reports', [JobController::class, 'generateBulkReports']);
        Route::post('/admin/jobs/export-all-expenses', [JobController::class, 'exportAllUsersExpenses']);
    });
});

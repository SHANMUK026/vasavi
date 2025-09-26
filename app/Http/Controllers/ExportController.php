<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ExportController extends Controller
{
    /**
     * Export expenses to CSV
     */
    public function exportExpensesCSV(Request $request)
    {
        $query = Expense::with(['category', 'user']);

        // If not admin, only show user's expenses
        if (!Auth::user()->isAdmin()) {
            $query->where('user_id', Auth::id());
        } else {
            // Admin can filter by user
            if ($request->has('user_id') && $request->user_id) {
                $query->where('user_id', $request->user_id);
            }
        }

        // Filter by date range
        if ($request->has('start_date') && $request->start_date) {
            $query->where('expense_date', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date) {
            $query->where('expense_date', '<=', $request->end_date);
        }

        $expenses = $query->orderBy('expense_date', 'desc')->get();

        $filename = 'expenses_' . Carbon::now()->format('Y_m_d_H_i_s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($expenses) {
            $file = fopen('php://output', 'w');
            
            // Add CSV headers
            fputcsv($file, ['ID', 'User', 'Category', 'Amount', 'Date', 'Description', 'Created At']);

            // Add data rows
            foreach ($expenses as $expense) {
                fputcsv($file, [
                    $expense->id,
                    $expense->user->name,
                    $expense->category->name,
                    $expense->amount,
                    $expense->expense_date->format('Y-m-d'),
                    $expense->description,
                    $expense->created_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export expenses to PDF
     */
    public function exportExpensesPDF(Request $request)
    {
        $query = Expense::with(['category', 'user']);

        // If not admin, only show user's expenses
        if (!Auth::user()->isAdmin()) {
            $query->where('user_id', Auth::id());
        } else {
            // Admin can filter by user
            if ($request->has('user_id') && $request->user_id) {
                $query->where('user_id', $request->user_id);
            }
        }

        // Filter by date range
        if ($request->has('start_date') && $request->start_date) {
            $query->where('expense_date', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date) {
            $query->where('expense_date', '<=', $request->end_date);
        }

        $expenses = $query->orderBy('expense_date', 'desc')->get();
        $totalAmount = $expenses->sum('amount');

        $pdf = Pdf::loadView('exports.expenses-pdf', [
            'expenses' => $expenses,
            'totalAmount' => $totalAmount,
            'isAdmin' => Auth::user()->isAdmin(),
            'dateRange' => [
                'start' => $request->start_date,
                'end' => $request->end_date
            ]
        ]);

        $filename = 'expenses_' . Carbon::now()->format('Y_m_d_H_i_s') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Export expenses to Excel
     */
    public function exportExpensesExcel(Request $request)
    {
        $query = Expense::with(['category', 'user']);

        // If not admin, only show user's expenses
        if (!Auth::user()->isAdmin()) {
            $query->where('user_id', Auth::id());
        } else {
            // Admin can filter by user
            if ($request->has('user_id') && $request->user_id) {
                $query->where('user_id', $request->user_id);
            }
        }

        // Filter by date range
        if ($request->has('start_date') && $request->start_date) {
            $query->where('expense_date', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date) {
            $query->where('expense_date', '<=', $request->end_date);
        }

        $expenses = $query->orderBy('expense_date', 'desc')->get();

        $filename = 'expenses_' . Carbon::now()->format('Y_m_d_H_i_s') . '.xlsx';

        return Excel::download(new \App\Exports\ExpensesExport($expenses), $filename);
    }

    /**
     * Export users to CSV (Admin only)
     */
    public function exportUsersCSV(Request $request)
    {
        if (!Auth::user()->isAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $query = User::query();

        // Filter by role
        if ($request->has('role') && $request->role) {
            $query->where('role', $request->role);
        }

        // Filter by status
        if ($request->has('is_active') && $request->is_active !== '') {
            $query->where('is_active', $request->is_active);
        }

        $users = $query->orderBy('created_at', 'desc')->get();

        $filename = 'users_' . Carbon::now()->format('Y_m_d_H_i_s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($users) {
            $file = fopen('php://output', 'w');
            
            // Add CSV headers
            fputcsv($file, ['ID', 'Name', 'Email', 'Role', 'Status', 'Created At']);

            // Add data rows
            foreach ($users as $user) {
                fputcsv($file, [
                    $user->id,
                    $user->name,
                    $user->email,
                    $user->role,
                    $user->is_active ? 'Active' : 'Inactive',
                    $user->created_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}

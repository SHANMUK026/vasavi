<?php

namespace App\Http\Controllers;

use App\Jobs\SendExpenseReportJob;
use App\Jobs\ProcessExpenseExportJob;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class JobController extends Controller
{
    /**
     * Dispatch expense report job
     */
    public function generateExpenseReport(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user = Auth::user();
        
        // Dispatch the job
        SendExpenseReportJob::dispatch($user, $request->start_date, $request->end_date);

        return response()->json([
            'message' => 'Expense report generation job has been queued successfully',
            'user_id' => $user->id,
            'period' => [
                'start_date' => $request->start_date,
                'end_date' => $request->end_date
            ]
        ]);
    }

    /**
     * Dispatch expense export job
     */
    public function exportExpenses(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'export_type' => 'required|in:csv,json',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user = Auth::user();
        
        // Dispatch the job
        ProcessExpenseExportJob::dispatch(
            $user->id,
            $request->export_type,
            $request->start_date,
            $request->end_date
        );

        return response()->json([
            'message' => 'Expense export job has been queued successfully',
            'user_id' => $user->id,
            'export_type' => $request->export_type,
            'period' => [
                'start_date' => $request->start_date,
                'end_date' => $request->end_date
            ]
        ]);
    }

    /**
     * Dispatch bulk expense report for all users (Admin only)
     */
    public function generateBulkReports(Request $request)
    {
        // Check if user is admin
        if (!Auth::user()->isAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $users = User::where('is_active', true)->get();
        $dispatchedJobs = 0;

        foreach ($users as $user) {
            SendExpenseReportJob::dispatch($user, $request->start_date, $request->end_date);
            $dispatchedJobs++;
        }

        return response()->json([
            'message' => "Bulk expense report generation jobs have been queued successfully",
            'jobs_dispatched' => $dispatchedJobs,
            'users_count' => $users->count(),
            'period' => [
                'start_date' => $request->start_date,
                'end_date' => $request->end_date
            ]
        ]);
    }

    /**
     * Dispatch bulk export for all users (Admin only)
     */
    public function exportAllUsersExpenses(Request $request)
    {
        // Check if user is admin
        if (!Auth::user()->isAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'export_type' => 'required|in:csv,json',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $users = User::where('is_active', true)->get();
        $dispatchedJobs = 0;

        foreach ($users as $user) {
            ProcessExpenseExportJob::dispatch(
                $user->id,
                $request->export_type,
                $request->start_date,
                $request->end_date
            );
            $dispatchedJobs++;
        }

        return response()->json([
            'message' => "Bulk expense export jobs have been queued successfully",
            'jobs_dispatched' => $dispatchedJobs,
            'users_count' => $users->count(),
            'export_type' => $request->export_type,
            'period' => [
                'start_date' => $request->start_date,
                'end_date' => $request->end_date
            ]
        ]);
    }
}

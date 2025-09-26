<?php

namespace App\Jobs;

use App\Models\User;
use App\Models\Expense;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendExpenseReportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $startDate;
    protected $endDate;

    /**
     * Create a new job instance.
     */
    public function __construct(User $user, $startDate = null, $endDate = null)
    {
        $this->user = $user;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            // Get user's expenses for the specified period
            $query = Expense::with('category')->where('user_id', $this->user->id);

            if ($this->startDate) {
                $query->where('expense_date', '>=', $this->startDate);
            }

            if ($this->endDate) {
                $query->where('expense_date', '<=', $this->endDate);
            }

            $expenses = $query->orderBy('expense_date', 'desc')->get();
            $totalAmount = $expenses->sum('amount');

            // Generate report data
            $reportData = [
                'user' => $this->user,
                'expenses' => $expenses,
                'totalAmount' => $totalAmount,
                'expenseCount' => $expenses->count(),
                'averageExpense' => $expenses->count() > 0 ? $totalAmount / $expenses->count() : 0,
                'startDate' => $this->startDate,
                'endDate' => $this->endDate,
            ];

            // Log the report generation
            Log::info('Expense report generated for user: ' . $this->user->email, [
                'user_id' => $this->user->id,
                'total_expenses' => $totalAmount,
                'expense_count' => $expenses->count(),
                'period' => [
                    'start' => $this->startDate,
                    'end' => $this->endDate
                ]
            ]);

            // In a real application, you would send an email here
            // For demo purposes, we'll just log the report
            Log::info('Expense Report for ' . $this->user->name, $reportData);

        } catch (\Exception $e) {
            Log::error('Failed to generate expense report for user: ' . $this->user->email, [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('SendExpenseReportJob failed for user: ' . $this->user->email, [
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString()
        ]);
    }
}

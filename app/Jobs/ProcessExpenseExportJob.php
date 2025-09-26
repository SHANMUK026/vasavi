<?php

namespace App\Jobs;

use App\Models\User;
use App\Models\Expense;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ProcessExpenseExportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $exportType;
    protected $startDate;
    protected $endDate;
    protected $userId;

    /**
     * Create a new job instance.
     */
    public function __construct($userId, $exportType = 'csv', $startDate = null, $endDate = null)
    {
        $this->userId = $userId;
        $this->exportType = $exportType;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $user = User::find($this->userId);
            if (!$user) {
                throw new \Exception('User not found');
            }

            // Get expenses for the specified period
            $query = Expense::with(['category', 'user'])->where('user_id', $this->userId);

            if ($this->startDate) {
                $query->where('expense_date', '>=', $this->startDate);
            }

            if ($this->endDate) {
                $query->where('expense_date', '<=', $this->endDate);
            }

            $expenses = $query->orderBy('expense_date', 'desc')->get();

            // Generate filename
            $timestamp = Carbon::now()->format('Y_m_d_H_i_s');
            $filename = "expense_export_{$user->id}_{$timestamp}.{$this->exportType}";

            // Process based on export type
            switch ($this->exportType) {
                case 'csv':
                    $this->generateCSV($expenses, $filename);
                    break;
                case 'json':
                    $this->generateJSON($expenses, $filename);
                    break;
                default:
                    throw new \Exception('Unsupported export type');
            }

            // Log the successful export
            Log::info('Expense export completed', [
                'user_id' => $this->userId,
                'export_type' => $this->exportType,
                'filename' => $filename,
                'expense_count' => $expenses->count(),
                'total_amount' => $expenses->sum('amount')
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to process expense export', [
                'user_id' => $this->userId,
                'export_type' => $this->exportType,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            throw $e;
        }
    }

    /**
     * Generate CSV export
     */
    protected function generateCSV($expenses, $filename)
    {
        $csvData = [];
        $csvData[] = ['ID', 'Category', 'Amount', 'Date', 'Description', 'Created At'];

        foreach ($expenses as $expense) {
            $csvData[] = [
                $expense->id,
                $expense->category->name,
                $expense->amount,
                $expense->expense_date->format('Y-m-d'),
                $expense->description,
                $expense->created_at->format('Y-m-d H:i:s')
            ];
        }

        $csvContent = '';
        foreach ($csvData as $row) {
            $csvContent .= implode(',', array_map(function($field) {
                return '"' . str_replace('"', '""', $field) . '"';
            }, $row)) . "\n";
        }

        Storage::disk('local')->put("exports/{$filename}", $csvContent);
    }

    /**
     * Generate JSON export
     */
    protected function generateJSON($expenses, $filename)
    {
        $exportData = [
            'user' => [
                'id' => $expenses->first()->user->id,
                'name' => $expenses->first()->user->name,
                'email' => $expenses->first()->user->email,
            ],
            'export_info' => [
                'generated_at' => Carbon::now()->toISOString(),
                'start_date' => $this->startDate,
                'end_date' => $this->endDate,
                'total_expenses' => $expenses->count(),
                'total_amount' => $expenses->sum('amount'),
            ],
            'expenses' => $expenses->map(function($expense) {
                return [
                    'id' => $expense->id,
                    'category' => $expense->category->name,
                    'amount' => $expense->amount,
                    'date' => $expense->expense_date->format('Y-m-d'),
                    'description' => $expense->description,
                    'created_at' => $expense->created_at->toISOString(),
                ];
            })
        ];

        Storage::disk('local')->put("exports/{$filename}", json_encode($exportData, JSON_PRETTY_PRINT));
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('ProcessExpenseExportJob failed', [
            'user_id' => $this->userId,
            'export_type' => $this->exportType,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString()
        ]);
    }
}

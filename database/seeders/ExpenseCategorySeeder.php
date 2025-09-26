<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ExpenseCategory;

class ExpenseCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Food & Dining',
                'description' => 'Restaurants, groceries, and food-related expenses',
                'color' => '#FF6B6B'
            ],
            [
                'name' => 'Transportation',
                'description' => 'Gas, public transport, rideshare, and vehicle maintenance',
                'color' => '#4ECDC4'
            ],
            [
                'name' => 'Shopping',
                'description' => 'Clothing, electronics, and general shopping',
                'color' => '#45B7D1'
            ],
            [
                'name' => 'Entertainment',
                'description' => 'Movies, games, subscriptions, and leisure activities',
                'color' => '#96CEB4'
            ],
            [
                'name' => 'Bills & Utilities',
                'description' => 'Electricity, water, internet, phone bills',
                'color' => '#FFEAA7'
            ],
            [
                'name' => 'Healthcare',
                'description' => 'Medical expenses, pharmacy, and health-related costs',
                'color' => '#DDA0DD'
            ],
            [
                'name' => 'Education',
                'description' => 'Books, courses, and educational expenses',
                'color' => '#98D8C8'
            ],
            [
                'name' => 'Travel',
                'description' => 'Vacation, hotels, flights, and travel expenses',
                'color' => '#F7DC6F'
            ],
            [
                'name' => 'Other',
                'description' => 'Miscellaneous expenses',
                'color' => '#BB8FCE'
            ]
        ];

        foreach ($categories as $category) {
            ExpenseCategory::create($category);
        }
    }
}

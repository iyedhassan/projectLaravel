<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Contest;     // Import the Contest Model
use Carbon\Carbon;          // Import Carbon for reliable date math

class ContestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // --- 1. Past Contest (e.g., Codeforces Div. 2) ---
        Contest::create([
            'title' => 'Codeforces Round #123 (Past)',
            'platform' => 'Codeforces',
            'link' => 'https://codeforces.com/contest/123',
            'start_time' => Carbon::now()->subDays(5)->subHours(2), // 5 days and 2 hours ago
            'duration_minutes' => 120, // 2 hours
            'is_upcoming' => false,
            // 💡 NEW FIELDS
            'type' => 'Div. 2',
            'rating_change' => 'Rated for Div. 2 (1400-1599)',
        ]);

        // --- 2. Upcoming Contest (e.g., LeetCode Weekly) ---
        Contest::create([
            'title' => 'LeetCode Weekly Contest 400',
            'platform' => 'LeetCode',
            'link' => 'https://leetcode.com/contest/weekly-400',
            'start_time' => Carbon::now()->addHours(24)->setMinute(0), // Tomorrow at the top of the hour
            'duration_minutes' => 90, // 1 hour 30 minutes
            'is_upcoming' => true,
            // 💡 NEW FIELDS
            'type' => 'Weekly',
            'rating_change' => 'Rated for all users',
        ]);

        // --- 3. Future Contest (e.g., AtCoder Beginner Contest) ---
        Contest::create([
            'title' => 'AtCoder Beginner Contest 336',
            'platform' => 'AtCoder',
            'link' => 'https://atcoder.jp/contests/abc336',
            'start_time' => Carbon::now()->addMonths(2)->setHour(21)->setMinute(0), // Scheduled in 2 months
            'duration_minutes' => 100, // 1 hour 40 minutes
            'is_upcoming' => true,
            // 💡 NEW FIELDS
            'type' => 'ABC',
            'rating_change' => 'Rated for all users',
        ]);
    }
}

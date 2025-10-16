<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\Quiz;
use App\Models\Mcq;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // -----------------------------
        // USERS TABLE
        // -----------------------------
        if (DB::table('users')->count() === 0) {
            User::insert([
                [
                    'name' => 'Kuldip Gosai',
                    'email' => 'kuldip@test.com',
                    'password' => Hash::make('password123'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Alice Smith',
                    'email' => 'alice@example.com',
                    'password' => Hash::make('alice123'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Bob Johnson',
                    'email' => 'bob@example.com',
                    'password' => Hash::make('bob123'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        // -----------------------------
        // CATEGORIES TABLE
        // -----------------------------
        if (DB::table('categories')->count() === 0) {
            Category::insert([
                ['name' => 'Science', 'created_at' => now(), 'updated_at' => now()],
                ['name' => 'Math', 'created_at' => now(), 'updated_at' => now()],
                ['name' => 'History', 'created_at' => now(), 'updated_at' => now()],
            ]);
        }

        // -----------------------------
        // QUIZZES TABLE
        // -----------------------------
        if (DB::table('quizzes')->count() === 0) {
            Quiz::insert([
                [
                    'name' => 'Basic Science Quiz',
                    'category_id' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'name' => 'Math Fundamentals',
                    'category_id' => 2,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        // -----------------------------
        // MCQS TABLE
        // -----------------------------
        if (DB::table('mcqs')->count() === 0) {
            Mcq::insert([
                [
                    'quiz_id' => 1,
                    'question' => 'What is H2O?',
                    'option1' => 'Water',
                    'option2' => 'Oxygen',
                    'option3' => 'Hydrogen',
                    'option4' => 'Helium',
                    'answer' => 'Water',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'quiz_id' => 2,
                    'question' => 'What is 2+2?',
                    'option1' => '3',
                    'option2' => '4',
                    'option3' => '5',
                    'option4' => '22',
                    'answer' => '4',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        $this->command->info('All tables seeded safely!');
    }
}

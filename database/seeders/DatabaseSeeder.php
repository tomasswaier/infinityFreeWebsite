<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Fills the database with random demo data. Every user has the password "password".
     */
    public function run(): void
    {
        $now = now();
        $faker = fake();

        $userIds = [];
        foreach (['admin', 'supervisor', 'supervisor', 'user', 'user', 'user', 'user', 'user'] as $i => $role) {
            $userIds[] = DB::table('users')->insertGetId([
                'name' => $role . '_' . $faker->unique()->userName(),
                'password' => Hash::make('password'),
                'description' => $faker->sentence(),
                'authorization' => $role,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $schoolIds = [];
        foreach (range(1, 3) as $i) {
            $schoolIds[] = DB::table('schools')->insertGetId([
                'name' => $faker->unique()->company() . ' School',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
        foreach ([1, 2] as $supervisorIndex) {
            DB::table('school_supervisors')->insert([
                'user_id' => $userIds[$supervisorIndex],
                'school_id' => $schoolIds[$supervisorIndex - 1],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        foreach ($schoolIds as $schoolId) {
            $tagIds = [];
            foreach (range(1, 5) as $i) {
                $tagIds[] = DB::table('tags')->insertGetId([
                    'name' => $faker->unique()->word(),
                    'school_id' => $schoolId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $subjectIds = [];
            foreach (range(1, 6) as $i) {
                $subjectId = DB::table('subjects')->insertGetId([
                    'rating' => $faker->numberBetween(0, 5),
                    'name' => ucfirst($faker->unique()->words(2, true)),
                    'info' => json_encode(collect([
                        'language', 'description', 'content', 'procedure', 'prior_knowledge', 'lectures',
                        'exercises', 'grading', 'time_expenditure', 'tips', 'highlights', 'criticism',
                    ])->mapWithKeys(fn($key) => [$key => $faker->paragraph()])->all()),
                    'tldr' => $faker->sentence(12),
                    'school_id' => $schoolId,
                    'views' => $faker->numberBetween(0, 500),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                $subjectIds[] = $subjectId;

                foreach ($faker->randomElements($tagIds, 2) as $tagId) {
                    DB::table('subject_tags')->insert([
                        'tag_id' => $tagId,
                        'subject_id' => $subjectId,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
                foreach ($faker->randomElements($userIds, 3) as $userId) {
                    DB::table('subject_ratings')->insert([
                        'user_id' => $userId,
                        'subject_id' => $subjectId,
                        'rating' => $faker->numberBetween(1, 5),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }

            foreach (range(1, 3) as $i) {
                $testId = DB::table('tests')->insertGetId([
                    'test_name' => ucfirst($faker->words(3, true)) . ' exam',
                    'test_author' => $faker->name(),
                    'number_of_submits' => $faker->numberBetween(0, 200),
                    'school_id' => $schoolId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                foreach ($faker->randomElements($subjectIds, 2) as $subjectId) {
                    DB::table('test_subjects')->insert([
                        'test_id' => $testId,
                        'subject_id' => $subjectId,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }

                foreach (range(1, 6) as $q) {
                    $questionId = DB::table('questions')->insertGetId([
                        'question_text' => rtrim($faker->sentence(8), '.') . '?',
                        'explanation_text' => $faker->sentence(14),
                        'tests_id' => $testId,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                    $this->addOption($questionId, $q % 2 === 0, $now);
                }
            }
        }
    }

    // alternates between the two simplest option types the test page renders
    private function addOption(int $questionId, bool $writeIn, $now): void
    {
        $faker = fake();
        if ($writeIn) {
            $type = 'write_in';
            $data = ['correct_answer' => $faker->word()];
        } else {
            $type = 'multiple_choice';
            $data = [
                'column_names' => ['True', 'False'],
                'row_array' => array_map(
                    fn() => ['row_name' => $faker->sentence(5), 'correct_answer' => $faker->numberBetween(0, 1)],
                    range(1, 3)
                ),
            ];
        }
        DB::table('options')->insert([
            'questions_id' => $questionId,
            'data' => json_encode($data),
            'preceding_text' => $faker->sentence(6),
            'option_type' => $type,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}

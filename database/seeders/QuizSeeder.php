<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Organ;

class QuizSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Jantung (Heart) Quiz
        $heart = Organ::where('slug', 'heart')->first();

        if ($heart && !$heart->quiz) {
            $heartQuizId = DB::table('quizzes')->insertGetId([
                'organ_id' => $heart->id,
                'title' => 'Kuis Anatomi Jantung',
                'description' => 'Uji pengetahuan Anda tentang struktur dan fungsi jantung.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('questions')->insert([
                [
                    'quiz_id' => $heartQuizId,
                    'question' => 'Berapa banyak ruang yang dimiliki jantung manusia?',
                    'options' => json_encode(['2 Ruang', '3 Ruang', '4 Ruang', '6 Ruang']),
                    'correct_answer' => 2, // Index 2 -> 4 Ruang
                    'explanation' => 'Jantung manusia memiliki 4 ruang: atrium kanan, atrium kiri, ventrikel kanan, dan ventrikel kiri.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'quiz_id' => $heartQuizId,
                    'question' => 'Pembuluh darah mana yang membawa darah kaya oksigen dari paru-paru ke jantung?',
                    'options' => json_encode(['Arteri Pulmonalis', 'Vena Cava', 'Aorta', 'Vena Pulmonalis']),
                    'correct_answer' => 3, // Index 3 -> Vena Pulmonalis
                    'explanation' => 'Vena pulmonalis adalah satu-satunya vena yang membawa darah kaya oksigen.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'quiz_id' => $heartQuizId,
                    'question' => 'Katup apa yang memisahkan atrium kiri dan ventrikel kiri?',
                    'options' => json_encode(['Katup Trikuspid', 'Katup Mitral', 'Katup Aorta', 'Katup Pulmonal']),
                    'correct_answer' => 1, // Index 1 -> Katup Mitral
                    'explanation' => 'Katup mitral (bikuspid) terletak di antara atrium kiri dan ventrikel kiri.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            ]);
            
            $this->command->info('Created quiz for Heart.');
        } else {
            $this->command->info('Quiz for Heart already exists or organ not found.');
        }

        // 2. Tengkorak (Skull) Quiz
        $skull = Organ::where('slug', 'skull')->first();

        if ($skull && !$skull->quiz) {
            $skullQuizId = DB::table('quizzes')->insertGetId([
                'organ_id' => $skull->id,
                'title' => 'Kuis Anatomi Tengkorak',
                'description' => 'Seberapa baik Anda mengenal tulang-tulang kepala?',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('questions')->insert([
                [
                    'quiz_id' => $skullQuizId,
                    'question' => 'Tulang mana yang membentuk rahang bawah?',
                    'options' => json_encode(['Maxilla', 'Mandibula', 'Zygomatic', 'Frontal']),
                    'correct_answer' => 1, // Mandibula
                    'explanation' => 'Mandibula adalah satu-satunya tulang tengkorak yang dapat bergerak dan membentuk rahang bawah.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'quiz_id' => $skullQuizId,
                    'question' => 'Tulang dahi dikenal sebagai?',
                    'options' => json_encode(['Tulang Parietal', 'Tulang Oksipital', 'Tulang Frontal', 'Tulang Temporal']),
                    'correct_answer' => 2, // Frontal
                    'explanation' => 'Tulang frontal membentuk dahi dan bagian atas rongga mata.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            ]);
            
            $this->command->info('Created quiz for Skull.');
        } else {
            $this->command->info('Quiz for Skull already exists or organ not found.');
        }
    }
}

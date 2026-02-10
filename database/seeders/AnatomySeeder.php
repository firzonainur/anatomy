<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AnatomySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Skeletal System
        $skeletal = DB::table('anatomy_systems')->insertGetId([
            'name' => 'Sistem Rangka',
            'slug' => 'skeletal-system',
            'description' => 'Kerangka tubuh manusia yang memberikan struktur dan perlindungan.',
            'icon' => 'skull',
            'order' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('organs')->insert([
            [
                'system_id' => $skeletal,
                'name' => 'Tengkorak (Skull)',
                'slug' => 'skull',
                'description' => 'Struktur tulang yang membentuk kepala dan melindungi otak.',
                'model_path' => 'models/skull.glb',
                'is_premium' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'system_id' => $skeletal,
                'name' => 'Tulang Belakang',
                'slug' => 'spine',
                'description' => 'Kolom tulang belakang yang melindungi sumsum tulang belakang.',
                'model_path' => 'models/spine.glb',
                'is_premium' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'system_id' => $skeletal,
                'name' => 'Tulang Rusuk',
                'slug' => 'ribs',
                'description' => 'Tulang melengkung yang melindungi jantung dan paru-paru.',
                'model_path' => 'models/ribs.glb',
                'is_premium' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        // 2. Nervous System
        $nervous = DB::table('anatomy_systems')->insertGetId([
            'name' => 'Sistem Saraf',
            'slug' => 'nervous-system',
            'description' => 'Network kompleks saraf dan sel yang membawa pesan ke dan dari otak.',
            'icon' => 'activity',
            'order' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('organs')->insert([
            [
                'system_id' => $nervous,
                'name' => 'Otak Besar (Cerebrum)',
                'slug' => 'cerebrum',
                'description' => 'Bagian terbesar dari otak, bertanggung jawab atas gerakan sukarela dan pemikiran kompleks.',
                'model_path' => 'models/brain.glb',
                'is_premium' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'system_id' => $nervous,
                'name' => 'Sumsum Tulang Belakang',
                'slug' => 'spinal-cord',
                'description' => 'Saluran saraf yang menghubungkan otak dengan seluruh tubuh.',
                'model_path' => 'models/spinal-cord.glb',
                'is_premium' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        // 3. Cardiovascular System
        $cardio = DB::table('anatomy_systems')->insertGetId([
            'name' => 'Sistem Kardiovaskular',
            'slug' => 'cardiovascular-system',
            'description' => 'Sistem peredaran darah yang mengangkut nutrisi dan oksigen ke seluruh tubuh.',
            'icon' => 'heart-pulse',
            'order' => 3,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('organs')->insert([
            [
                'system_id' => $cardio,
                'name' => 'Jantung',
                'slug' => 'heart',
                'description' => 'Organ otot yang memompa darah melalui pembuluh darah sistem peredaran darah.',
                'model_path' => 'models/heart.glb',
                'is_premium' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'system_id' => $cardio,
                'name' => 'Arteri Aorta',
                'slug' => 'aorta',
                'description' => 'Pembuluh darah terbesar yang membawa darah beroksigen dari jantung.',
                'model_path' => 'models/aorta.glb',
                'is_premium' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        // 4. Respiratory System
        $respiratory = DB::table('anatomy_systems')->insertGetId([
            'name' => 'Sistem Pernapasan',
            'slug' => 'respiratory-system',
            'description' => 'Sistem organ yang memfasilitasi pertukaran gas antara udara dan darah.',
            'icon' => 'wind',
            'order' => 4,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('organs')->insert([
            [
                'system_id' => $respiratory,
                'name' => 'Paru-paru',
                'slug' => 'lungs',
                'description' => 'Organ pernapasan utama yang melakukan pertukaran oksigen dan karbon dioksida.',
                'model_path' => 'models/lungs.glb',
                'is_premium' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'system_id' => $respiratory,
                'name' => 'Trakea',
                'slug' => 'trachea',
                'description' => 'Saluran udara yang menghubungkan laring dengan bronki di paru-paru.',
                'model_path' => 'models/trachea.glb',
                'is_premium' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'system_id' => $respiratory,
                'name' => 'Diafragma',
                'slug' => 'diaphragm',
                'description' => 'Otot berbentuk kubah yang berperan penting dalam proses bernapas.',
                'model_path' => 'models/diaphragm.glb',
                'is_premium' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        // 5. Digestive System
        $digestive = DB::table('anatomy_systems')->insertGetId([
            'name' => 'Sistem Pencernaan',
            'slug' => 'digestive-system',
            'description' => 'Sistem organ yang memproses makanan menjadi nutrisi yang dapat diserap tubuh.',
            'icon' => 'coffee',
            'order' => 5,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('organs')->insert([
            [
                'system_id' => $digestive,
                'name' => 'Lambung',
                'slug' => 'stomach',
                'description' => 'Organ berotot yang mencerna makanan dengan enzim dan asam.',
                'model_path' => 'models/stomach.glb',
                'is_premium' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'system_id' => $digestive,
                'name' => 'Usus Halus',
                'slug' => 'small-intestine',
                'description' => 'Organ utama untuk penyerapan nutrisi dari makanan yang dicerna.',
                'model_path' => 'models/small-intestine.glb',
                'is_premium' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'system_id' => $digestive,
                'name' => 'Hati',
                'slug' => 'liver',
                'description' => 'Organ terbesar di dalam tubuh yang memproduksi empedu dan memetabolisme nutrisi.',
                'model_path' => 'models/liver.glb',
                'is_premium' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'system_id' => $digestive,
                'name' => 'Pankreas',
                'slug' => 'pancreas',
                'description' => 'Kelenjar yang memproduksi enzim pencernaan dan hormon insulin.',
                'model_path' => 'models/pancreas.glb',
                'is_premium' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        // 6. Muscular System
        $muscular = DB::table('anatomy_systems')->insertGetId([
            'name' => 'Sistem Otot',
            'slug' => 'muscular-system',
            'description' => 'Sistem jaringan otot yang memungkinkan gerakan tubuh.',
            'icon' => 'dumbbell',
            'order' => 6,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('organs')->insert([
            [
                'system_id' => $muscular,
                'name' => 'Otot Bisep',
                'slug' => 'biceps',
                'description' => 'Otot lengan atas yang membantu mengangkat dan memutar lengan bawah.',
                'model_path' => 'models/biceps.glb',
                'is_premium' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'system_id' => $muscular,
                'name' => 'Otot Trisep',
                'slug' => 'triceps',
                'description' => 'Otot di bagian belakang lengan atas yang meluruskan lengan.',
                'model_path' => 'models/triceps.glb',
                'is_premium' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        // 7. Urinary System
        $urinary = DB::table('anatomy_systems')->insertGetId([
            'name' => 'Sistem Urinaria',
            'slug' => 'urinary-system',
            'description' => 'Sistem organ yang memproduksi, menyimpan, dan mengeluarkan urin.',
            'icon' => 'droplet',
            'order' => 7,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('organs')->insert([
            [
                'system_id' => $urinary,
                'name' => 'Ginjal',
                'slug' => 'kidneys',
                'description' => 'Organ yang menyaring limbah dari darah dan memproduksi urin.',
                'model_path' => 'models/kidneys.glb',
                'is_premium' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'system_id' => $urinary,
                'name' => 'Kandung Kemih',
                'slug' => 'bladder',
                'description' => 'Organ berongga yang menyimpan urin sebelum dikeluarkan.',
                'model_path' => 'models/bladder.glb',
                'is_premium' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        // 8. Integumentary System
        $integumentary = DB::table('anatomy_systems')->insertGetId([
            'name' => 'Sistem Integumen',
            'slug' => 'integumentary-system',
            'description' => 'Sistem organ yang mencakup kulit, rambut, dan kuku sebagai pelindung tubuh.',
            'icon' => 'shield',
            'order' => 8,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('organs')->insert([
            [
                'system_id' => $integumentary,
                'name' => 'Kulit',
                'slug' => 'skin',
                'description' => 'Organ terbesar yang melindungi tubuh dari infeksi dan mengatur suhu.',
                'model_path' => 'models/skin.glb',
                'is_premium' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}

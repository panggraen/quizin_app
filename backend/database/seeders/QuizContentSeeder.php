<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuizContentSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $now = now();

            // =========================================
            // 1. KATEGORI
            // =========================================

            $categories = [
                ['name' => 'Science', 'slug' => 'science', 'sort_order' => 1],
                ['name' => 'History', 'slug' => 'history', 'sort_order' => 2],
                ['name' => 'Mathematics', 'slug' => 'mathematics', 'sort_order' => 3],
            ];

            foreach ($categories as $category) {
                DB::table('categories')->updateOrInsert(
                    ['slug' => $category['slug']],
                    [
                        ...$category,
                        'is_active' => true,
                        'updated_at' => $now,
                        'created_at' => $now,
                    ]
                );
            }

            $scienceId = DB::table('categories')
                ->where('slug', 'science')
                ->value('id');

            // =========================================
            // 2. MATA PELAJARAN
            // =========================================

            $subjects = [
                ['name' => 'Biologi', 'slug' => 'biologi', 'sort_order' => 1],
                ['name' => 'Fisika', 'slug' => 'fisika', 'sort_order' => 2],
                ['name' => 'Kimia', 'slug' => 'kimia', 'sort_order' => 3],
            ];

            foreach ($subjects as $subject) {
                DB::table('subjects')->updateOrInsert(
                    [
                        'category_id' => $scienceId,
                        'slug' => $subject['slug'],
                    ],
                    [
                        ...$subject,
                        'category_id' => $scienceId,
                        'is_active' => true,
                        'updated_at' => $now,
                        'created_at' => $now,
                    ]
                );
            }

            $biologyId = DB::table('subjects')
                ->where('category_id', $scienceId)
                ->where('slug', 'biologi')
                ->value('id');

            // =========================================
            // 3. MATERI
            // =========================================

            DB::table('materials')->updateOrInsert(
                [
                    'subject_id' => $biologyId,
                    'slug' => 'pengenalan-sel',
                ],
                [
                    'title' => 'Pengenalan Sel',
                    'summary' => 'Mengenal sel sebagai unit dasar kehidupan.',
                    'content' => "Sel adalah unit struktural dan fungsional terkecil penyusun makhluk hidup.\n\nSecara umum, sel memiliki membran sel, sitoplasma, dan materi genetik.\n\nSel prokariotik tidak memiliki inti bermembran, sedangkan sel eukariotik memiliki inti bermembran.",
                    'sort_order' => 1,
                    'is_published' => true,
                    'published_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );

            $materialId = DB::table('materials')
                ->where('subject_id', $biologyId)
                ->where('slug', 'pengenalan-sel')
                ->value('id');

            // =========================================
            // 4. BANK SOAL ASLI DARI FLUTTER
            // =========================================

            $modules = [
                1 => [
                    'title' => 'Pengenalan Sel',
                    'description' => 'Mempelajari pengertian, struktur, dan organel sel.',
                    'questions' => [
                        [
                            'question' => 'Apa yang dimaksud dengan sel?',
                            'options' => [
                                'Unit terkecil penyusun makhluk hidup',
                                'Organ terbesar dalam tubuh makhluk hidup',
                                'Kumpulan organ yang memiliki fungsi sama',
                                'Bagian tubuh yang hanya dimiliki tumbuhan',
                            ],
                            'correct' => 0,
                            'reasons' => [
                                'Benar. Sel merupakan unit struktural dan fungsional terkecil penyusun makhluk hidup. Sel dapat menjalankan berbagai proses kehidupan.',
                                'Salah. Sel bukan organ terbesar. Organ tersusun atas beberapa jaringan yang bekerja sama menjalankan fungsi tertentu.',
                                'Salah. Kumpulan organ yang bekerja sama membentuk sistem organ, bukan sel.',
                                'Salah. Sel dimiliki oleh semua makhluk hidup, baik hewan, tumbuhan, maupun organisme lainnya.',
                            ],
                        ],
                        [
                            'question' => 'Siapa ilmuwan yang pertama kali mengamati dan memberi nama sel pada tahun 1665?',
                            'options' => [
                                'Robert Brown',
                                'Robert Hooke',
                                'Matthias Schleiden',
                                'Theodor Schwann',
                            ],
                            'correct' => 1,
                            'reasons' => [
                                'Salah. Robert Brown dikenal karena menemukan inti sel pada tahun 1831.',
                                'Benar. Robert Hooke mengamati irisan gabus menggunakan mikroskop pada tahun 1665 dan memperkenalkan istilah cell atau sel.',
                                'Salah. Matthias Schleiden menyatakan bahwa tumbuhan tersusun atas sel.',
                                'Salah. Theodor Schwann menyatakan bahwa hewan tersusun atas sel.',
                            ],
                        ],
                        [
                            'question' => 'Apa fungsi utama membran sel?',
                            'options' => [
                                'Menghasilkan energi untuk sel',
                                'Mengatur keluar masuknya zat',
                                'Menyimpan informasi genetik',
                                'Membentuk protein',
                            ],
                            'correct' => 1,
                            'reasons' => [
                                'Salah. Mitokondria merupakan organel yang berperan penting dalam menghasilkan energi melalui respirasi sel.',
                                'Benar. Membran sel membatasi dan melindungi isi sel serta mengatur zat yang masuk dan keluar dari sel.',
                                'Salah. Informasi genetik terutama tersimpan dalam DNA yang terdapat di inti sel pada sel eukariotik.',
                                'Salah. Protein dibuat oleh ribosom, bukan membran sel.',
                            ],
                        ],
                        [
                            'question' => 'Organel yang berfungsi sebagai pusat pengendali aktivitas sel dan menyimpan DNA pada sel eukariotik adalah?',
                            'options' => [
                                'Ribosom',
                                'Mitokondria',
                                'Inti sel (nukleus)',
                                'Lisosom',
                            ],
                            'correct' => 2,
                            'reasons' => [
                                'Salah. Ribosom berfungsi sebagai tempat sintesis atau pembuatan protein.',
                                'Salah. Mitokondria berperan dalam respirasi sel untuk menghasilkan energi.',
                                'Benar. Inti sel atau nukleus mengandung sebagian besar DNA dan berperan mengatur aktivitas sel.',
                                'Salah. Lisosom berfungsi mencerna zat dan menguraikan komponen sel yang sudah tidak diperlukan.',
                            ],
                        ],
                        [
                            'question' => 'Organel yang menjadi tempat utama berlangsungnya respirasi sel untuk menghasilkan energi adalah?',
                            'options' => [
                                'Kloroplas',
                                'Vakuola',
                                'Badan Golgi',
                                'Mitokondria',
                            ],
                            'correct' => 3,
                            'reasons' => [
                                'Salah. Kloroplas merupakan tempat berlangsungnya fotosintesis pada sel tumbuhan dan organisme fotosintetik tertentu.',
                                'Salah. Vakuola berfungsi menyimpan air, zat makanan, pigmen, dan berbagai zat lainnya.',
                                'Salah. Badan Golgi berfungsi memodifikasi, mengemas, dan mendistribusikan protein serta lipid.',
                                'Benar. Mitokondria merupakan tempat utama respirasi aerob yang menghasilkan ATP sebagai sumber energi bagi aktivitas sel.',
                            ],
                        ],
                    ],
                ],

                2 => [
                    'title' => 'Fotosintesis: Mudah',
                    'description' => 'Mempelajari dasar proses fotosintesis pada tumbuhan.',
                    'questions' => [
                        [
                            'question' => 'Tumbuhan hijau bisa membuat makanannya sendiri. Makhluk hidup seperti ini disebut?',
                            'options' => [
                                'Heterotrof',
                                'Autotrof',
                                'Parasit',
                                'Pengurai',
                            ],
                            'correct' => 1,
                            'reasons' => [
                                'Salah. Heterotrof adalah makhluk hidup yang tidak bisa membuat makanan sendiri dan harus makan makhluk lain, seperti hewan dan manusia. Tumbuhan hijau justru bisa membuat makanan sendiri.',
                                'Benar. Autotrof adalah makhluk hidup yang membuat makanannya sendiri. Tumbuhan hijau melakukannya lewat fotosintesis, memakai cahaya matahari, air, dan karbon dioksida.',
                                'Salah. Parasit hidup menumpang pada makhluk lain dan mengambil makanan dari inangnya. Tumbuhan hijau biasa tidak hidup dengan cara itu.',
                                'Salah. Pengurai, seperti jamur dan bakteri, mendapat makanan dengan menguraikan sisa makhluk hidup yang sudah mati. Mereka tidak melakukan fotosintesis.',
                            ],
                        ],
                        [
                            'question' => 'Bagian tumbuhan yang paling banyak melakukan fotosintesis adalah?',
                            'options' => [
                                'Akar',
                                'Daun',
                                'Batang',
                                'Bunga',
                            ],
                            'correct' => 1,
                            'reasons' => [
                                'Salah. Akar berada di dalam tanah dan tidak terkena cahaya matahari. Tugas akar adalah menyerap air dan mineral, bukan fotosintesis.',
                                'Benar. Daun berwarna hijau karena banyak mengandung klorofil, lebar sehingga mudah menangkap cahaya, dan punya stomata untuk keluar masuknya gas. Karena itu daun disebut tempat utama fotosintesis.',
                                'Salah. Batang berfungsi menopang tumbuhan dan mengangkut air serta zat makanan. Pada beberapa tumbuhan batang muda memang hijau, tetapi fotosintesis utama tetap terjadi di daun.',
                                'Salah. Bunga berfungsi untuk perkembangbiakan, misalnya membentuk buah dan biji. Bunga bukan tempat utama fotosintesis.',
                            ],
                        ],
                        [
                            'question' => 'Gas apa yang dilepaskan tumbuhan ke udara saat fotosintesis?',
                            'options' => [
                                'Karbon dioksida',
                                'Nitrogen',
                                'Oksigen',
                                'Uap bensin',
                            ],
                            'correct' => 2,
                            'reasons' => [
                                'Salah. Karbon dioksida justru diserap tumbuhan dari udara sebagai bahan baku fotosintesis, bukan dilepaskan.',
                                'Salah. Nitrogen bukan hasil fotosintesis. Tumbuhan tidak melepaskan nitrogen saat membuat makanan.',
                                'Benar. Oksigen adalah gas buangan dari fotosintesis. Gas ini dilepas ke udara dan dipakai manusia serta hewan untuk bernapas. Itulah sebabnya tumbuhan penting bagi kehidupan.',
                                'Salah. Uap bensin berasal dari bahan bakar kendaraan, bukan dari tumbuhan, dan tidak dihasilkan fotosintesis.',
                            ],
                        ],
                        [
                            'question' => 'Fotosintesis paling aktif berlangsung pada waktu?',
                            'options' => [
                                'Siang hari saat ada cahaya',
                                'Tengah malam',
                                'Hanya ketika hujan',
                                'Ketika tanah kering',
                            ],
                            'correct' => 0,
                            'reasons' => [
                                'Benar. Fotosintesis membutuhkan cahaya matahari sebagai sumber energi. Karena cahaya paling banyak tersedia di siang hari, fotosintesis paling aktif pada saat itu.',
                                'Salah. Pada malam hari tidak ada cahaya matahari, sehingga fotosintesis hampir berhenti. Tanpa energi cahaya, tumbuhan tidak bisa membuat glukosa.',
                                'Salah. Hujan menambah air, tetapi saat hujan langit biasanya mendung sehingga cahaya berkurang. Yang menentukan fotosintesis adalah adanya cahaya, bukan hujan.',
                                'Salah. Tanah yang kering berarti tumbuhan kekurangan air, salah satu bahan baku fotosintesis. Kondisi ini justru menghambat fotosintesis.',
                            ],
                        ],
                        [
                            'question' => 'Bahan baku fotosintesis yang diserap tumbuhan dari tanah lewat akar adalah?',
                            'options' => [
                                'Air',
                                'Oksigen',
                                'Glukosa',
                                'Cahaya',
                            ],
                            'correct' => 0,
                            'reasons' => [
                                'Benar. Akar menyerap air dari tanah, lalu air diangkut ke daun. Di daun, air dipakai bersama karbon dioksida dan cahaya untuk membuat glukosa.',
                                'Salah. Oksigen adalah hasil fotosintesis yang dilepas ke udara, bukan bahan baku yang diserap akar dari tanah.',
                                'Salah. Glukosa adalah hasil fotosintesis, yaitu makanan yang dibuat tumbuhan sendiri. Tumbuhan tidak menyerapnya dari tanah.',
                                'Salah. Cahaya berasal dari matahari dan ditangkap oleh daun, bukan diserap akar dari tanah.',
                            ],
                        ],
                    ],
                ],

                3 => [
                    'title' => 'Fotosintesis: Sedang',
                    'description' => 'Mempelajari struktur daun dan proses pengangkutan hasil fotosintesis.',
                    'questions' => [
                        [
                            'question' => 'Pori-pori kecil di permukaan daun tempat keluar masuknya gas disebut?',
                            'options' => [
                                'Xilem',
                                'Stomata',
                                'Floem',
                                'Kutikula',
                            ],
                            'correct' => 1,
                            'reasons' => [
                                'Salah. Xilem adalah pembuluh yang mengangkut air dan mineral dari akar ke daun. Xilem bukan pori-pori di permukaan daun.',
                                'Benar. Stomata adalah pori kecil di epidermis daun yang bisa membuka dan menutup. Lewat stomata, karbon dioksida masuk dan oksigen serta uap air keluar.',
                                'Salah. Floem adalah pembuluh yang mengangkut hasil fotosintesis ke seluruh bagian tumbuhan, bukan tempat keluar masuknya gas.',
                                'Salah. Kutikula adalah lapisan lilin tipis di permukaan daun yang mengurangi penguapan. Lapisan ini justru menutupi permukaan, bukan pori untuk gas.',
                            ],
                        ],
                        [
                            'question' => 'Pembuluh yang mengangkut air dari akar ke daun adalah?',
                            'options' => [
                                'Floem',
                                'Stomata',
                                'Xilem',
                                'Epidermis',
                            ],
                            'correct' => 2,
                            'reasons' => [
                                'Salah. Floem mengangkut hasil fotosintesis (glukosa) dari daun ke bagian lain, arahnya berbeda dengan pengangkutan air dari akar.',
                                'Salah. Stomata adalah pori di daun untuk pertukaran gas, bukan pembuluh pengangkut.',
                                'Benar. Xilem adalah pembuluh kayu yang mengangkut air dan mineral dari akar naik ke batang dan daun. Air ini kemudian dipakai sebagai bahan baku fotosintesis.',
                                'Salah. Epidermis adalah lapisan paling luar yang melindungi jaringan di dalamnya. Epidermis bukan pembuluh pengangkut.',
                            ],
                        ],
                        [
                            'question' => 'Pembuluh yang mengangkut hasil fotosintesis ke seluruh tubuh tumbuhan adalah?',
                            'options' => [
                                'Xilem',
                                'Floem',
                                'Kambium',
                                'Empulur',
                            ],
                            'correct' => 1,
                            'reasons' => [
                                'Salah. Xilem mengangkut air dan mineral dari akar ke atas, bukan mengangkut hasil fotosintesis.',
                                'Benar. Floem adalah pembuluh tapis yang membawa glukosa hasil fotosintesis dari daun ke akar, batang, buah, dan bagian lain yang membutuhkan.',
                                'Salah. Kambium adalah jaringan yang membelah untuk membuat batang bertambah besar. Kambium bukan pembuluh pengangkut.',
                                'Salah. Empulur adalah jaringan di bagian tengah batang yang berfungsi menyimpan cadangan makanan, bukan mengangkutnya.',
                            ],
                        ],
                        [
                            'question' => 'Glukosa hasil fotosintesis yang tidak langsung dipakai akan disimpan dalam bentuk?',
                            'options' => [
                                'Amilum',
                                'Protein',
                                'Klorofil',
                                'Oksigen',
                            ],
                            'correct' => 0,
                            'reasons' => [
                                'Benar. Kelebihan glukosa diubah menjadi amilum (pati) dan disimpan, misalnya di akar, batang, umbi, atau biji, sebagai cadangan makanan.',
                                'Salah. Protein dibuat tumbuhan dengan tambahan unsur seperti nitrogen. Protein bukan bentuk simpanan utama glukosa.',
                                'Salah. Klorofil adalah pigmen penangkap cahaya, bukan cadangan makanan.',
                                'Salah. Oksigen adalah gas buangan fotosintesis yang dilepas ke udara, bukan zat yang disimpan sebagai cadangan makanan.',
                            ],
                        ],
                        [
                            'question' => 'Daun tumbuhan berwarna hijau karena mengandung?',
                            'options' => [
                                'Karotenoid',
                                'Klorofil',
                                'Antosianin',
                                'Xantofil',
                            ],
                            'correct' => 1,
                            'reasons' => [
                                'Salah. Karotenoid adalah pigmen kuning sampai oranye, seperti pada wortel. Pigmen ini tidak membuat daun tampak hijau.',
                                'Benar. Klorofil menyerap cahaya merah dan biru dan memantulkan cahaya hijau, sehingga daun tampak hijau. Klorofil juga pigmen utama yang dipakai dalam fotosintesis.',
                                'Salah. Antosianin adalah pigmen merah, ungu, atau biru, misalnya pada daun bayam merah atau kol ungu.',
                                'Salah. Xantofil adalah pigmen kuning yang terlihat jelas ketika klorofil berkurang, misalnya saat daun menguning.',
                            ],
                        ],
                    ],
                ],
            ];

            // =========================================
            // 5. SIMPAN MODUL, SOAL, DAN PILIHAN
            // =========================================

            $labels = ['A', 'B', 'C', 'D'];

            foreach ($modules as $moduleNumber => $moduleData) {

                DB::table('quiz_modules')->updateOrInsert(
                    [
                        'subject_id' => $biologyId,
                        'module_number' => $moduleNumber,
                    ],
                    [
                        'material_id' => $materialId,
                        'title' => $moduleData['title'],
                        'description' => $moduleData['description'],
                        'is_published' => true,
                        'published_at' => $now,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]
                );

                $moduleId = DB::table('quiz_modules')
                    ->where('subject_id', $biologyId)
                    ->where('module_number', $moduleNumber)
                    ->value('id');

                foreach ($moduleData['questions'] as $index => $questionData) {

                    $correctIndex = $questionData['correct'];
                    $correctLabel = $labels[$correctIndex];

                    $reasons = [];

                    foreach ($labels as $optionIndex => $label) {
                        $reasons[$label] = $questionData['reasons'][$optionIndex];
                    }

                    $explanation = json_encode([
                        'summary' => $questionData['reasons'][$correctIndex],
                        'reasons' => $reasons,
                    ], JSON_UNESCAPED_UNICODE);

                    DB::table('questions')->updateOrInsert(
                        [
                            'quiz_module_id' => $moduleId,
                            'sort_order' => $index + 1,
                        ],
                        [
                            'question_text' => $questionData['question'],
                            'explanation' => $explanation,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]
                    );

                    $questionId = DB::table('questions')
                        ->where('quiz_module_id', $moduleId)
                        ->where('sort_order', $index + 1)
                        ->value('id');

                    foreach ($questionData['options'] as $optionIndex => $optionText) {
                        $label = $labels[$optionIndex];

                        DB::table('question_options')->updateOrInsert(
                            [
                                'question_id' => $questionId,
                                'option_label' => $label,
                            ],
                            [
                                'option_text' => $optionText,
                                'is_correct' => $label === $correctLabel,
                                'created_at' => $now,
                                'updated_at' => $now,
                            ]
                        );
                    }
                }
            }

            echo "QuizContentSeeder berhasil dijalankan.\n";
            echo "3 modul, 15 soal, dan 60 pilihan jawaban telah diproses.\n";
        });
    }
}

<?php

namespace Database\Seeders;

/**
 * Soal Sumatif Akhir Semester Ganjil - Bahasa Inggris Kelas IX-F.
 * Sumber : BING_9F.docx
 * Kunci  : KUNCI_JAWABAN_BING_9F.docx (semua kunci sudah diperiksa dan cocok dengan isi soal)
 *
 * Jalankan: php artisan db:seed --class=BahasaInggris9FSoalSeeder
 */
class BahasaInggris9FSoalSeeder extends BaseSoalSeeder
{
    private const MAPEL = 'Bahasa Inggris';       // sesuai mapel.nama di database
    private const GURU  = '199806062025212126';   // users.username (role guru, aktif)

    public function run(): void
    {
        $this->simpan(self::MAPEL, array_merge(
            $this->pilihanGanda(),
            $this->pilihanGandaKompleks(),
            $this->benarSalah()
        ), self::GURU);
    }

    private function pilihanGanda(): array
    {
        // Teks bacaan yang dipakai bersama (soal 1-3, 8-10, 15-17) disimpan sebagai stimulus.
        $komodo = "Komodo Dragons\n\nKomodo dragons are the largest lizards in the world. They live on several Indonesian islands, such as Komodo, Rinca, and Flores. They have strong legs, sharp claws, and long tails. Their bodies are covered with rough scales.\n\nKomodo dragons are carnivores. They eat deer, wild pigs, and other animals. They have a strong sense of smell that helps them find food. These animals are protected because their population is limited.";

        $yogya = "My Holiday in Yogyakarta\n\nLast holiday, my family and I went to Yogyakarta. We left home early in the morning by car. After arriving, we visited Borobudur Temple. The temple was very beautiful and historical.\n\nIn the afternoon, we went to Malioboro Street. We bought some souvenirs and tried traditional food. Before going home, we took some pictures together. It was an unforgettable holiday.";

        $singa = "The Lion and the Mouse\n\nOne day, a lion was sleeping in the forest. A little mouse accidentally ran across his body. The lion woke up and caught the mouse.\n\nThe mouse begged the lion to let him go. He promised to help the lion someday. The lion laughed but finally released him.\n\nA few days later, the lion was trapped in a hunter's net. The mouse heard his roar and came to help. He bit the net until the lion was free.\n\nThe lion thanked the mouse. He realized that even a small animal could help someone big.";

        return [
            // 1-3: Komodo Dragons
            $this->pg('What is the text mainly about?', [
                'Indonesian islands',
                'Komodo dragons',
                'Wild pigs',
                'Dangerous animals',
            ], 'B', $komodo),

            $this->pg('Where do Komodo dragons live?', [
                'Java and Sumatra',
                'Bali and Lombok',
                'Komodo, Rinca, and Flores',
                'Kalimantan and Sulawesi',
            ], 'C', $komodo),

            $this->pg('What do Komodo dragons eat?', [
                'Grass and leaves',
                'Fruits and vegetables',
                'Fish and rice',
                'Deer and wild pigs',
            ], 'D', $komodo),

            // 4
            $this->pg('What is the social function of a report text?', [
                'To entertain readers with an imaginary story',
                'To describe something in general based on facts',
                'To tell past experiences',
                'To persuade readers to buy something',
            ], 'B'),

            // 5
            $this->pg('Which of the following is the generic structure of a report text?', [
                'Orientation - Events - Reorientation',
                'Orientation - Complication - Resolution',
                'General Classification - Description',
                'Goal - Materials - Steps',
            ], 'C'),

            // 6
            $this->pg('Which sentence uses the simple present tense?', [
                'The elephant lived in the forest.',
                'The elephant is sleeping now.',
                'The elephant has visited the zoo.',
                'The elephant eats plants and fruits.',
            ], 'D'),

            // 7
            $this->pg('Which of the following animals is classified as a mammal?', [
                'Shark',
                'Dolphin',
                'Crocodile',
                'Snake',
            ], 'B'),

            // 8-10: My Holiday in Yogyakarta
            $this->pg('When did the writer go to Yogyakarta?', [
                'Last weekend',
                'Last holiday',
                'Yesterday morning',
                'Two years ago',
            ], 'B', $yogya),

            $this->pg('What did the writer do in the afternoon?', [
                'Visited Borobudur Temple',
                'Went swimming',
                'Visited Malioboro Street',
                'Went to the airport',
            ], 'C', $yogya),

            $this->pg('How did the writer feel about the holiday?', [
                'Disappointed',
                'Bored',
                'Angry',
                'Happy',
            ], 'D', $yogya),

            // 11
            $this->pg('What is the main purpose of a recount text?', [
                'To retell past experiences or events',
                'To describe animals in general',
                'To explain how something works',
                'To entertain readers with imaginary characters',
            ], 'A'),

            // 12
            $this->pg('Which of the following is the correct generic structure of a recount text?', [
                'General Classification - Description',
                'Orientation - Events - Reorientation',
                'Orientation - Complication - Resolution',
                'Identification - Description',
            ], 'B'),

            // 13
            $this->pg('Which time expression is commonly used in recount text?', [
                'Every day',
                'Usually',
                'Last Sunday',
                'Tomorrow',
            ], 'C'),

            // 14
            $this->pg('Choose the correct V2 from V1 "go".', [
                'Goes',
                'Going',
                'Gone',
                'Went',
            ], 'D'),

            // 15-17: The Lion and the Mouse
            $this->pg('What happened to the lion a few days later?', [
                'He caught a mouse.',
                "He was trapped in a hunter's net.",
                'He found a new forest.',
                'He fought another lion.',
            ], 'B', $singa),

            $this->pg('How did the mouse help the lion?', [
                'He called other animals.',
                'He pushed the lion away.',
                'He bit the net until it broke.',
                'He brought some food.',
            ], 'C', $singa),

            $this->pg('What is the moral value of the story?', [
                'Never trust small animals.',
                'Strength is everything.',
                'Helping others is useless.',
                'Kindness and help can come from anyone.',
            ], 'D', $singa),

            // 18
            $this->pg('What is the social function of narrative text?', [
                'To entertain readers through a story',
                'To report scientific facts',
                'To describe a particular place',
                "To retell the writer's real experience",
            ], 'A'),

            // 19
            $this->pg('Which of the following is the generic structure of a narrative text?', [
                'Orientation - Events - Reorientation',
                'General Classification - Description',
                'Orientation - Complication - Resolution',
                'Goal - Materials - Steps',
            ], 'C'),

            // 20
            $this->pg('Which sentence indicates a complication in a narrative text?', [
                'Once upon a time, there lived a princess.',
                'Suddenly, a giant appeared and attacked the village.',
                'The princess lived happily with her family.',
                'The village was beautiful and peaceful.',
            ], 'B'),
        ];
    }

    private function pilihanGandaKompleks(): array
    {
        return [
            // 21 -> A, C
            $this->kompleks('Which TWO statements are correct based on the text?', [
                'Dolphins are marine mammals.',
                'Dolphins breathe through their gills.',
                'Dolphins use sounds to communicate.',
                'Dolphins mainly eat grass and leaves.',
            ], 'AC', "Dolphins\n\nDolphins are intelligent marine mammals. They live in oceans and some rivers around the world. They breathe air through a blowhole on top of their heads. Dolphins use sounds and whistles to communicate with one another. They usually eat fish and squid."),

            // 22 -> B, C
            $this->kompleks('Which TWO statements are correct?', [
                'All volcanoes are permanently inactive.',
                'Volcanoes can release lava and ash.',
                "Volcanoes are openings in the Earth's surface.",
                'Volcanoes cannot affect the surrounding environment.',
            ], 'BC', "Volcanoes\n\nA volcano is an opening in the Earth's surface. It allows hot lava, ash, and gases to escape from beneath the Earth. Some volcanoes are active, while others are dormant or extinct. Volcanoes can create new landforms and make the surrounding soil fertile."),

            // 23 -> A, C
            $this->kompleks('Which TWO statements are correct?', [
                'The students went camping last Saturday.',
                'They arrived at the campsite at night.',
                'They sang songs around a campfire.',
                'They left the campsite without cleaning it.',
            ], 'AC', "A School Camping Trip\n\nLast Saturday, our school organized a camping trip in the mountains. We arrived at the campsite at 9 a.m. First, we built our tents together. In the afternoon, we played outdoor games and collected firewood. At night, we sat around a campfire and sang songs. The next morning, we cleaned the campsite before returning home."),

            // 24 -> A, C
            $this->kompleks('Which TWO statements are correct?', [
                'The writer cooked fried rice yesterday.',
                'The writer prepared a chocolate cake.',
                'The writer added too much salt.',
                'The writer was disappointed and refused to cook again.',
            ], 'AC', "My First Cooking Experience\n\nYesterday, I tried to make fried rice for my family. First, I prepared rice, eggs, vegetables, and spices. Then, I heated some oil in a pan and fried the ingredients. Unfortunately, I added too much salt. My mother tasted the fried rice and helped me improve the flavor. Although it was not perfect, I felt proud of myself."),

            // 25 -> A, D (opsi C salah: harimau melihat bayangannya sendiri, bukan harimau lain)
            $this->kompleks('Which TWO statements are correct?', [
                'The deer was chased by a hungry tiger.',
                'The deer defeated the tiger using physical strength.',
                'The tiger saw another tiger in the well.',
                'The deer used his cleverness to escape.',
            ], 'AD', "The Clever Deer\n\nOnce upon a time, a clever deer lived in a forest. One day, a hungry tiger wanted to eat him. The deer quickly thought of a plan. He told the tiger that a stronger tiger lived in a nearby well. The tiger looked into the well and saw his own reflection. Thinking it was another tiger, he jumped into the well. The deer escaped safely."),
        ];
    }

    private function benarSalah(): array
    {
        // Kunci: B = Benar, S = Salah (urutan Pernyataan 1, 2, 3)
        // Di file kunci nomor "2" tertulis dua kali; baris ke-3 (B, S, B) cocok dengan soal 3.
        return [
            // 1 -> BSB
            $this->bs(
                "Elephants\n\nElephants are the largest animals in the world. They have large ears, long trunks, and strong legs. Elephants use their trunks to breathe, smell, drink water, and pick up food. They are herbivores, which means they eat plants such as grass, leaves, and fruits. Elephants usually live in groups led by an adult female.",
                [
                    'Elephants are the largest land animals in the world.',
                    'Elephants use their trunks only for walking.',
                    'Elephants eat plants, leaves, and fruits.',
                ],
                'BSB'
            ),

            // 2 -> BSB
            $this->bs(
                "Rainforests\n\nRainforests are forests that receive a lot of rainfall throughout the year. They are home to many kinds of plants and animals. Rainforests help maintain the balance of the Earth's climate by absorbing carbon dioxide and producing oxygen. However, deforestation threatens these important ecosystems.",
                [
                    'Rainforests receive a lot of rainfall.',
                    'Rainforests are home to only one kind of animal.',
                    'Deforestation is a threat to rainforests.',
                ],
                'BSB'
            ),

            // 3 -> BSB
            $this->bs(
                "Visiting My Grandmother\n\nLast Sunday, I visited my grandmother in the village. I went there with my parents by motorcycle. When we arrived, my grandmother welcomed us warmly. She prepared delicious traditional food for lunch. After eating, I helped her water the flowers in the garden. In the afternoon, we returned home happily.",
                [
                    'The writer visited the grandmother last Sunday.',
                    'The writer went to the village alone by bus.',
                    'The writer helped the grandmother water the flowers.',
                ],
                'BSB'
            ),

            // 4 -> BSB
            $this->bs(
                "A Football Match\n\nYesterday, my classmates and I watched a football match at the school field. Our school team played against another school. The match started at 3 p.m. Both teams played very well. In the second half, our team scored two goals. Finally, our school won the match. We celebrated the victory together.",
                [
                    'The football match took place yesterday.',
                    'The match started at 5 p.m.',
                    "The writer's school team won the match.",
                ],
                'BSB'
            ),

            // 5 -> BBS
            $this->bs(
                "The Golden Egg\n\nOnce upon a time, a farmer had a goose that laid one golden egg every day. The farmer became rich by selling the eggs. However, he became greedy and wanted to get all the gold at once. He thought there was a lot of gold inside the goose. So, he killed the goose and opened its body. Unfortunately, he found no gold inside. He lost the goose and its golden eggs forever.",
                [
                    'The goose laid one golden egg every day.',
                    'The farmer killed the goose because he wanted to get more gold.',
                    'The farmer found a lot of gold inside the goose.',
                ],
                'BBS'
            ),
        ];
    }

    /* ---------- Helper (menghasilkan format yang dibaca BaseSoalSeeder::simpan) ---------- */

    /** Pilihan ganda: 4 opsi (A-D), tepat 1 kunci, poin 1. */
    private function pg(string $pertanyaan, array $opsi, string $kunci, ?string $stimulus = null): array
    {
        return $this->soal('pg', $stimulus, $pertanyaan, 1, $this->opsi($opsi, [strtoupper($kunci)], [4]));
    }

    /** PG kompleks: 4-5 opsi, minimal 2 kunci (mis. 'AB'), poin 2. */
    private function kompleks(string $pertanyaan, array $opsi, string $kunci, ?string $stimulus = null): array
    {
        $daftar = str_split(strtoupper($kunci));
        if (count($daftar) < 2) {
            throw new \InvalidArgumentException("PG kompleks minimal 2 kunci: {$pertanyaan}");
        }

        return $this->soal('pg_kompleks', $stimulus, $pertanyaan, 2, $this->opsi($opsi, $daftar, [4, 5]));
    }

    /** Benar/Salah: $kunci 'BSB' = P1 Benar, P2 Salah, P3 Benar. Poin 3. */
    private function bs(string $stimulus, array $pernyataan, string $kunci): array
    {
        $kunci = str_split(strtoupper($kunci));
        if (count($kunci) !== count($pernyataan) || count($pernyataan) !== 3) {
            throw new \InvalidArgumentException("Benar/Salah harus 3 pernyataan dan 3 kunci: {$stimulus}");
        }

        $opsi = [];
        foreach (array_values($pernyataan) as $i => $teks) {
            if (! in_array($kunci[$i], ['B', 'S'], true)) {
                throw new \InvalidArgumentException("Kunci B/S tidak valid: {$stimulus}");
            }
            $opsi[] = ['P' . ($i + 1), $teks, $kunci[$i] === 'B'];
        }

        return $this->soal('benar_salah', $stimulus, 'Tentukan Benar atau Salah untuk setiap pernyataan.', 3, $opsi);
    }

    private function soal(string $tipe, ?string $stimulus, string $pertanyaan, int $poin, array $opsi): array
    {
        return compact('tipe', 'stimulus', 'pertanyaan', 'poin', 'opsi');
    }

    /** @return array<int, array{0:string,1:string,2:bool}> */
    private function opsi(array $teks, array $kunci, array $jumlahBoleh): array
    {
        if (! in_array(count($teks), $jumlahBoleh, true)) {
            throw new \InvalidArgumentException('Jumlah opsi tidak sesuai: ' . ($teks[0] ?? ''));
        }

        $kode = array_slice(['A', 'B', 'C', 'D', 'E'], 0, count($teks));
        foreach ($kunci as $k) {
            if (! in_array($k, $kode, true)) {
                throw new \InvalidArgumentException("Kunci {$k} tidak ada di opsi: " . ($teks[0] ?? ''));
            }
        }

        $hasil = [];
        foreach (array_values($teks) as $i => $t) {
            $hasil[] = [$kode[$i], $t, in_array($kode[$i], $kunci, true)];
        }

        return $hasil;
    }
}
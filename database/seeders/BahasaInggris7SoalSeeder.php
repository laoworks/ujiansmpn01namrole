<?php

namespace Database\Seeders;

/**
 * Soal Sumatif Akhir Semester Ganjil - Bahasa Inggris Kelas VII.
 * Sumber : SOAL_BAHASA_INGGRIS__KELAS_7.docx
 * Kunci  : KUNCI_JAWABAN_BING_KELAS_7.docx (semua kunci sudah diperiksa dan cocok dengan isi soal)
 *
 * CATATAN GAMBAR: soal pg nomor 14 dan 19 memakai gambar. Seeder ini hanya menyimpan teks;
 * gambarnya (BING7_soal14_orange_juice.png dan BING7_soal19_grandmother.png) perlu diunggah
 * lewat aplikasi (kolom gambar pada soal).
 *
 * Jalankan: php artisan db:seed --class=BahasaInggris7SoalSeeder
 */
class BahasaInggris7SoalSeeder extends BaseSoalSeeder
{
    private const MAPEL = 'Bahasa Inggris';       // sesuai mapel.nama di database
    private const GURU  = '199407252019032004';   // users.username (role guru, aktif)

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
        return [
            // 1
            $this->pg("Dina meets her teacher in the morning. What should Dina say?", [
                "Good night, Ma'am.",
                "Good morning, Ma'am.",
                "Goodbye, Ma'am.",
                "See you tomorrow, Ma'am.",
            ], 'B'),

            // 2
            $this->pg("Which sentence is the best response?", [
                "I am fine, thank you.",
                "Good afternoon.",
                "My name is Sinta.",
                "See you later.",
            ], 'C', "\"Hello, my name is Riko. What is your name?\""),

            // 3
            $this->pg("The number 35 is written as ....", [
                "thirteen-five",
                "thirty-five",
                "fifty-three",
                "three-fifty",
            ], 'B'),

            // 4
            $this->pg("Today is Tuesday. What day is tomorrow?", [
                "Monday",
                "Wednesday",
                "Thursday",
                "Friday",
            ], 'B'),

            // 5
            $this->pg("Independence Day of Indonesia is on the seventeenth of ....", [
                "August",
                "April",
                "June",
                "December",
            ], 'A'),

            // 6
            $this->pg("Choose the correct sentence.", [
                "I is a student.",
                "She am happy.",
                "He is my brother.",
                "They is at school.",
            ], 'C'),

            // 7
            $this->pg("Complete the sentence: \"My mother ____ a teacher.\"", [
                "am",
                "are",
                "is",
                "be",
            ], 'C'),

            // 8
            $this->pg("Which question word asks about a person's place?", [
                "Who",
                "Where",
                "When",
                "Why",
            ], 'B'),

            // 9
            $this->pg("Which question is suitable?", [
                "Where do you study?",
                "Who is your friend?",
                "When do you get up?",
                "Why are you happy?",
            ], 'C', "The answer is \"At seven o'clock.\""),

            // 10
            $this->pg("Choose the correct negative sentence about plural subjects.", [
                "The boys doesn't play football.",
                "The boys don't play football.",
                "The boys isn't play football.",
                "The boys not plays football.",
            ], 'B'),

            // 11
            $this->pg("Which question is grammatically correct?", [
                "Do the students bring books?",
                "Does the students bring books?",
                "Are the students brings books?",
                "Do the students brings books?",
            ], 'A'),

            // 12
            $this->pg("The sentence \"I don't like coffee\" means ....", [
                "Saya suka kopi.",
                "Saya tidak suka kopi.",
                "Saya minum kopi.",
                "Saya membeli kopi.",
            ], 'B'),

            // 13
            $this->pg("Which sentence is correct?", [
                "Rani like noodles.",
                "Rani doesn't likes fried rice.",
                "Rani likes fried rice.",
                "Rani don't like fried rice.",
            ], 'C', "Rani likes fried rice, but she does not like noodles."),

            // 14. GAMBAR: soal ini memakai gambar (segelas jus jeruk), file BING7_soal14_orange_juice.png. Unggah lewat aplikasi. Di sumber, gambar menempel di opsi A.
            $this->pg("What is the name of the drink in the picture?", [
                "Milk",
                "Tea",
                "Orange Juice",
                "Coffee",
            ], 'C'),

            // 15
            $this->pg("Which item is food?", [
                "Milk",
                "Tea",
                "Water",
                "Fried rice",
            ], 'D', "A student wants to order a meal."),

            // 16
            $this->pg("Which sentence uses the simple present tense correctly?", [
                "They goes to school every day.",
                "They go to school every day.",
                "They going to school every day.",
                "They is go to school every day.",
            ], 'B'),

            // 17
            $this->pg("Complete the sentence: \"My father ____ coffee every morning.\"", [
                "Drink",
                "Drinks",
                "Drinking",
                "Drank",
            ], 'B'),

            // 18
            $this->pg("Look at the sentence: \"I meet Sinta every day. I greet ____.\"", [
                "She",
                "Her",
                "Hers",
                "He",
            ], 'B'),

            // 19. GAMBAR: soal ini memakai gambar (tokoh nenek, tertulis "Grandmother"), file BING7_soal19_grandmother.png. Unggah lewat aplikasi. Kalimat tanya tidak ada di sumber, hanya "Look at the picture below!".
            $this->pg("Look at the picture below!", [
                "Uncle",
                "Grandfather",
                "Grandmother",
                "Brother",
            ], 'C'),

            // 20
            $this->pg("Complete the sentence: \"Andi has a sister. ____ name is Lala.\"", [
                "His",
                "Her",
                "Their",
                "Our",
            ], 'B'),

        ];
    }

    private function pilihanGandaKompleks(): array
    {
        return [
            // K1 (soal 21) -> AC
            $this->kompleks("Based on the dialogue, which TWO statements are TRUE about Rina and Budi's conversation?", [
                "Rina says \"Good morning.\"",
                "Budi introduces himself as Andi.",
                "They meet in the morning.",
                "Rina says \"Good night.\"",
            ], 'AC', "Rina: Good morning. My name is Rina. What is your name?\nBudi: Good morning, Rina. I am Budi. Nice to meet you.\nRina: Nice to meet you too."),

            // K2 (soal 22) -> AC
            $this->kompleks("Based on the school schedule, which TWO statements correctly match the subjects with their days?", [
                "English is on Monday.",
                "Science is on Thursday.",
                "Sports is on Friday.",
                "Mathematics is on Wednesday.",
            ], 'AC', "Monday: English\nTuesday: Mathematics\nWednesday: Science\nThursday: Art\nFriday: Sports"),

            // K3 (soal 23) -> AC. TEBAKAN: kalimat tanya di sumber terpotong ("Read the menu and the student's likes"); disusun mengikuti pola soal kompleks lain.
            $this->kompleks("Based on the menu and Tono's statement, which TWO statements are TRUE?", [
                "Fried rice is on the menu.",
                "Tono likes chicken soup.",
                "Milk is a drink.",
                "Tono doesn't like fried rice.",
            ], 'AC', "Menu: fried rice, chicken soup, bread, milk, orange juice.\nTono says: \"I like fried rice and milk. I don't like chicken soup.\""),

            // K4 (soal 24) -> AC
            $this->kompleks("Based on the text, which TWO statements correctly describe Maya's daily activities and condition?", [
                "Maya gets up at five o'clock.",
                "Maya go to school at six thirty.",
                "Maya is happy at school.",
                "Maya study English yesterday.",
            ], 'AC', "Maya is a student. She gets up at five o'clock. She goes to school at six thirty. She is happy at school. Every day, she studies English."),

            // K5 (soal 25) -> AC
            $this->kompleks("Based on Andi's self-introduction, which TWO statements are TRUE?", [
                "Andi is twelve years old.",
                "Andi is an eighth-grade student.",
                "Andi's hobby is playing football.",
                "Andi lives in Ambon.",
            ], 'AC', "Hello, everyone!\nMy name is Andi Pratama. I am twelve years old. I am a seventh-grade student at SMP Negeri 01 Namrole. I live in Namrole. My hobby is playing football. I have one brother and one sister. Nice to meet you!"),

        ];
    }

    private function benarSalah(): array
    {
        // Kunci: B = Benar, S = Salah (urutan Pernyataan 1, 2, 3)
        // Di file kunci nomor "2" tertulis dua kali; baris ke-3 (B, S, B) cocok dengan soal 3 (Lina).
        // BS1: nama penutur "Alya" di sumber diganti "Rani" (kalimatnya memperkenalkan Rani).
        return [
            // BS1 -> BSB
            $this->bs(
                "On Monday morning, Rani meets her new classmate, Dika, at school. They introduce themselves and talk about their personal information.\n\nRani: Good morning! My name is Rani. What is your name?\nDika: Good morning, Rani. My name is Dika. I am twelve years old. What about you?\nRani: I am thirteen years old. Nice to meet you, Dika.\nDika: Nice to meet you too, Rani.",
                [
                    "Rani introduces herself to Dika.",
                    "Dika is thirteen years old.",
                    "They meet on Monday morning.",
                ],
                'BSB'
            ),

            // BS2 -> BSS
            $this->bs(
                "Students at SMP Negeri 01 Namrole have several activities in March. On Monday, 10 March, they have a class meeting. On Wednesday, 12 March, they go on a school trip. Their English test is scheduled for Friday, 14 March. The students prepare their books and school equipment before joining these activities.",
                [
                    "The class meeting is on 10 March.",
                    "The school trip is on Friday, 14 March.",
                    "The English test is on Wednesday, 12 March.",
                ],
                'BSS'
            ),

            // BS3 -> BSB
            $this->bs(
                "Lina brings her lunch box to school every day. Today, her lunch box contains rice, fried chicken, vegetables, and an apple. She also brings a bottle of water. Lina likes eating apples and fried chicken because they are delicious. However, she doesn't like spicy food. During lunchtime, Lina eats her lunch with her friends in the classroom.",
                [
                    "Lina brings a bottle of water to school.",
                    "Lina doesn't like fried chicken.",
                    "Lina likes eating apples.",
                ],
                'BSB'
            ),

            // BS4 -> BSB
            $this->bs(
                "Bima is a seventh-grade student. He lives near his school with his family. Every morning, he gets up at five o'clock and takes a bath. After having breakfast, he walks to school with his friends at half past six. He studies different subjects at school, including English and Mathematics. After school, he usually plays football with his friends. In the evening, he studies his lessons and prepares his books for the next day.",
                [
                    "Bima gets up at five o'clock.",
                    "Bima goes to school by bus.",
                    "Bima plays football after school.",
                ],
                'BSB'
            ),

            // BS5 -> BSB
            $this->bs(
                "My name is Sari. I am thirteen years old. I live with my parents and my younger brother, Edo. My father's name is Mr. Hasan, and he is a teacher. My mother's name is Mrs. Lina, and she works as a nurse at a hospital. Edo is eleven years old. He likes playing football, while I like reading books. I love my family very much. Every evening, I help my brother with his homework, and my parents always support us.",
                [
                    "Edo is Sari's younger brother.",
                    "Sari's mother works as a teacher.",
                    "Sari helps her brother with his homework.",
                ],
                'BSB'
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
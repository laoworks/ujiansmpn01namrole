<?php

namespace Database\Seeders;

/**
 * Soal Sumatif Akhir Semester Ganjil - Bahasa Inggris Kelas VIII.
 * Sumber : SOAL_BAHASA_INGGRIS_KELAS_VIII.docx
 * Kunci  : KUNCI_JAWABAN_BAHASA_INGGRIS_KELAS_8.docx (semua kunci sudah diperiksa dan cocok dengan isi soal)
 *
 * Jalankan: php artisan db:seed --class=BahasaInggris8SoalSeeder
 */
class BahasaInggris8SoalSeeder extends BaseSoalSeeder
{
    private const MAPEL = 'Bahasa Inggris';       // sesuai mapel.nama di database
    private const GURU  = '199105102023212049';   // users.username (role guru, aktif)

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
            $this->pg("The correct verb to complete the blank sentence above is .... (Simple Past Tense)", [
                "Cook",
                "Cooks",
                "Cooked",
                "Cooking",
            ], 'C', "My mother and I ______ traditional cake in the kitchen last Sunday."),

            // 2
            $this->pg("The correct verb to complete the blank sentence above is .... (Simple Past Tense)", [
                "Go",
                "Goes",
                "Gone",
                "Went",
            ], 'D', "Last holiday, Fidel and his family ______ to Ambon by ferry."),

            // 3
            $this->pg("The correct answer to complete the blank sentence above is .... (Simple Past Tense)", [
                "Do",
                "Does",
                "Did",
                "Were",
            ], 'C', "Riski: \"______ you visit your grandmother two days ago?\"\nNabila: \"Yes, I did. She was very happy.\""),

            // 4
            $this->pg("Which form of to be correctly completes the sentence to describe the students yesterday?", [
                "Is",
                "Are",
                "Was",
                "Were",
            ], 'D', "The students joined a storytelling competition yesterday. They ______ nervous before the competition, but they became confident later."),

            // 5
            $this->pg("What is the main idea of the text?", [
                "An Independence Day celebration in the village",
                "A traditional cooking competition",
                "A family holiday at the beach",
                "A school examination",
            ], 'A', "Last week, my family and I attended an Independence Day celebration in our village. Many people joined the event. Children played traditional games, adults watched the competitions, and the headman gave a speech. Everyone enjoyed the celebration."),

            // 6
            $this->pg("Where did Rina watch the competitions?", [
                "At the school library",
                "At the village field",
                "At the hospital",
                "At the market",
            ], 'B', "Yesterday, Rina joined an Independence Day celebration. She went to the village field with her friends. They watched many competitions, such as sack races and cracker-eating contests."),

            // 7
            $this->pg("How did Maya feel after singing?", [
                "Angry",
                "Sad",
                "Happy",
                "Afraid",
            ], 'C', "Maya joined a singing competition during the Independence Day celebration. At first, she felt nervous. However, after singing, the audience clapped loudly. Maya smiled and felt very happy."),

            // 8
            $this->pg("What is the social function of the text?", [
                "To explain how to make food",
                "To give instructions",
                "To describe a place",
                "To retell past experiences",
            ], 'D', "Yesterday, I attended an Independence Day celebration in my village. I watched a flag ceremony and several traditional competitions. I also met my old friends. It was an unforgettable day for me."),

            // 9
            $this->pg("When did the students join Independence Day parade?", [
                "On August 17th",
                "On August 18th",
                "On August 19th",
                "On August 20th",
            ], 'A', "On August 17th, my classmates and I joined an Independence Day parade. We walked around the village while carrying Indonesian flags. Some students wore traditional clothes, while others played musical instruments. Our teachers took photographs of the event. After the parade, we returned to school and cleaned the school yard together. It was a wonderful experience because we learned to appreciate our culture and work together."),

            // 10
            $this->pg("Which sentence contains TWO action verbs in the past tense?", [
                "We walk around the village and carry Indonesian flags.",
                "We walked around the village and carried Indonesian flags.",
                "We are walking around the village and carrying flags.",
                "We will walk around the village and carry flags.",
            ], 'B'),

            // 11
            $this->pg("Which part of the text represents the orientation?", [
                "At the end of the celebration, our teacher reminded us to appreciate our independence and respect one another.",
                "Last August 17th, my classmates and I celebrated Independence Day at SMP Negeri 01 Namrole.",
                "I felt happy because the event taught us the importance of teamwork.",
                "We participated in several traditional competitions.",
            ], 'B', "Last August 17th, my classmates and I celebrated Independence Day at SMP Negeri 01 Namrole. We arrived at school early in the morning and joined the flag ceremony. After that, we participated in several traditional competitions. Some students won prizes, while others simply enjoyed the activities. At the end of the celebration, our teacher reminded us to appreciate our independence and respect one another. I felt happy because the event taught us the importance of teamwork."),

            // 12
            $this->pg("Which part of the text represents the reorientation?", [
                "Last August 17th, my classmates and I celebrated Independence Day at SMP Negeri 01 Namrole.",
                "We arrived at school early in the morning and joined the flag ceremony.",
                "After that, we participated in several traditional competitions.",
                "I felt happy because the event taught us the importance of teamwork.",
            ], 'D', "Last August 17th, my classmates and I celebrated Independence Day at SMP Negeri 01 Namrole. We arrived at school early in the morning and joined the flag ceremony. After that, we participated in several traditional competitions. Some students won prizes, while others simply enjoyed the activities. At the end of the celebration, our teacher reminded us to appreciate our independence and respect one another. I felt happy because the event taught us the importance of teamwork."),

            // 13
            $this->pg("What time did the students arrive at school?", [
                "At 6 a.m.",
                "At 7 a.m.",
                "At 8 a.m.",
                "At 9 a.m.",
            ], 'B', "Last August 17th, my classmates and I celebrated Independence Day at school. We arrived at 7 a.m. and joined the flag ceremony in the school yard. After the ceremony, our teachers opened several traditional games. I joined the sack race with three friends. I fell once, but I stood up and continued running. My team did not win, yet we laughed together and enjoyed the day."),

            // 14
            $this->pg("Who is the receiver of the greeting card above?", [
                "Fajar",
                "Riko",
                "English teacher",
                "Student",
            ], 'A', "Dear Fajar,\n\nCongratulations on winning the English speech contest! Your hard work has paid off. Keep learning and inspiring others.\n\nFrom, Riko."),

            // 15
            $this->pg("Who is the sender of the greeting card above?", [
                "Fajar",
                "Riko",
                "English teacher",
                "Student",
            ], 'B', "Dear Fajar,\n\nCongratulations on winning the English speech contest! Your hard work has paid off. Keep learning and inspiring others.\n\nFrom, Riko."),

            // 16
            $this->pg("What is the main purpose of the greeting card sent by Riko to Fajar?", [
                "To invite Fajar to a party",
                "To congratulate Fajar",
                "To ask Fajar for help",
                "To apologize to Fajar",
            ], 'B', "Dear Fajar,\n\nCongratulations on winning the English speech contest! Your hard work has paid off. Keep learning and inspiring others.\n\nFrom, Riko."),

            // 17
            $this->pg("Which expression is the most appropriate for Dewi to write to her sick friend?", [
                "Happy graduation!",
                "Get well soon!",
                "Happy New Year!",
                "Welcome to our school!",
            ], 'B', "Dewi's friend is sick and cannot come to school. Dewi wants to send a short card to show care and hope for recovery."),

            // 18
            $this->pg("Who are the main characters in the story?", [
                "A rabbit and turtle",
                "A farmer and Turtle",
                "A lion and turtle",
                "A bird and rabbit",
            ], 'A', "The Rabbit and the Turtle\n\nOne day, a rabbit laughed at a turtle because the turtle walked very slowly. The turtle challenged the rabbit to a race. The rabbit ran very fast and soon left the turtle behind. Feeling confident, the rabbit stopped under a tree and fell asleep. Meanwhile, the turtle continued walking slowly. Finally, the turtle reached the finish line first."),

            // 19
            $this->pg("What can we learn from the story?", [
                "We should keep everything",
                "We should never work",
                "We should help other people",
                "We should be greedy",
            ], 'C', "The Golden Apple\n\nOnce upon a time, a poor farmer lived in a small village. One morning, he found a golden apple under his tree. He picked it up and took it home. His wife was very surprised. They decided to sell the apple and use the money to help poor people in their village."),

            // 20
            $this->pg("Which sentence belongs to the orientation?", [
                "A hungry dog walked around a village looking for food.",
                "The dog barked at his reflection.",
                "The dog lost his meat in the river.",
                "The dog went home sadly.",
            ], 'A', "The Greedy Dog\n\nOne day, a hungry dog walked around a village looking for food. After searching for a long time, he found a large piece of meat near a market. He was very happy and immediately took the meat in his mouth.\n\nOn his way home, he crossed a wooden bridge over a river. When he looked down, he saw his reflection in the water. He thought it was another dog carrying a bigger piece of meat. Because he wanted to get more food, he opened his mouth and barked at the reflection. Unfortunately, his own meat fell into the river and disappeared.\n\nThe dog went home sadly because he lost the only food he had. He learned that greed could make him lose what he already had."),

        ];
    }

    private function pilihanGandaKompleks(): array
    {
        return [
            // K1 (soal 21) -> AC
            $this->kompleks("Choose TWO statements that are correct based on the text.", [
                "Class VIII A cleaned the garden last Friday.",
                "Their teacher praise the class.",
                "They planted two flowers.",
                "They collect the wet trash.",
            ], 'AC', "Last Friday, Class VIII A cleaned the school garden. They collected dry leaves and planted two flowers. Their teacher praised the class."),

            // K2 (soal 22) -> CD
            $this->kompleks("Choose TWO statements that are correct based on the text.", [
                "They left home at seven a.m.",
                "They returned after midnight.",
                "They visited a waterfall.",
                "Nanda took photos.",
            ], 'CD', "Last Sunday, Nanda and her family visited a waterfall. They left home at six a.m. and arrived one hour later. Nanda took photos, while her brother played near the picnic area. They returned before dark."),

            // K3 (soal 23) -> AC
            $this->kompleks("Choose TWO statements that are correct based on the text.", [
                "The old woman was carrying a heavy basket.",
                "Maya refused to help the woman.",
                "Maya was going home from school.",
                "The woman gave Maya a book.",
            ], 'AC', "Maya was walking home from school when she saw an old woman carrying a heavy basket. The woman looked tired. Maya offered to help her carry the basket. They walked together to the woman's house. The old woman thanked Maya and gave her a small cake. Maya smiled and continued her journey home."),

            // K4 (soal 24) -> AD
            $this->kompleks("Choose TWO statements that are correct based on the greeting card above!", [
                "Rara is the receiver.",
                "Mila is the receiver.",
                "The card invites Rara to dinner.",
                "The card congratulates Rara.",
            ], 'AD', "To: Rara.\nCongratulations on your new achievement! You worked hard for this moment. Keep reaching for your dreams.\nFrom: Your friend, Mila."),

            // K5 (soal 25) -> BD
            $this->kompleks("Choose TWO words that best describe Lina's character.", [
                "Greedy",
                "Brave",
                "Cruel",
                "Kind",
            ], 'BD', "The Brave Little Girl\n\nOnce upon a time, a little girl named Lina lived in a village near a forest. One morning, her mother asked her to take a basket of food to her grandmother. Lina walked through the forest carefully. Suddenly, she heard a loud noise from behind a big tree. She saw a small deer trapped between some branches. The deer looked frightened and could not move. Lina wanted to help it, so she slowly moved the branches away. After a few minutes, the deer was free. It ran into the forest and disappeared. Lina continued her journey and arrived at her grandmother's house safely. Her grandmother was proud of her kindness and courage."),

        ];
    }

    private function benarSalah(): array
    {
        // Kunci: B = Benar (True), S = Salah (False)
        // Di file kunci nomor "2" tertulis dua kali; baris ke-3 (T, T, F) cocok dengan soal 3 (kartu ucapan Rina-Sinta).
        // BS3: stimulus di dokumen sumber berupa GAMBAR kartu ucapan; teksnya disalin dari gambar.
        return [
            // BS1 -> BSB
            $this->bs(
                "Last Sunday, Andi and his family visited a beach near their town. They left home at seven o'clock in the morning. Andi's father drove the car, while his mother prepared some food and drinks. When they arrived, the weather was sunny and the sea looked beautiful. Andi and his younger sister played with the sand and collected small shells. After that, they swam near the shore with their father. At lunchtime, the family sat under a big tree and ate their meals. Before going home, they took some pictures together. Andi felt very happy because he enjoyed the holiday with his family.",
                [
                    "Andi and his family visited the beach last Sunday.",
                    "Andi and his family leave home at six o'clock in the morning.",
                    "The words visited, drove, and played are examples of past verbs.",
                ],
                'BSB'
            ),

            // BS2 -> BBS
            $this->bs(
                "Two weeks ago, Sinta visited her grandmother in a village. She went there with her parents and younger brother. They traveled by car and arrived at her grandmother's house in the afternoon. Her grandmother welcomed them warmly and prepared delicious traditional food. After eating, Sinta helped her grandmother water the flowers in the garden. Her younger brother played with their cousin, while her parents talked with their grandmother. In the evening, the family sat together and listened to their grandmother's stories about her childhood. The next morning, Sinta and her family helped clean the yard before returning home. Sinta felt happy because she could spend time with her family.",
                [
                    "Sinta visited her grandmother two weeks ago.",
                    "Sinta helped her grandmother water the flowers in the garden.",
                    "Sinta and her family returned home on the same afternoon they arrived.",
                ],
                'BBS'
            ),

            // BS3 -> BBS
            $this->bs(
                "CONGRATULATIONS!\n\nDear Sinta,\n\nCongratulations on winning the English Speech Competition! Your hard work and confidence brought you this wonderful achievement. Rina is very proud of you. Keep learning and doing your best. She hopes you will achieve more success in the future.\n\nYour friend,\nRina",
                [
                    "Rina is the sender of the greeting card.",
                    "Sinta is the recipient of the greeting card.",
                    "The card contains an apology because Sinta failed in the competition.",
                ],
                'BBS'
            ),

            // BS4 -> BSB
            $this->bs(
                "Long ago, there was a magical river in a small village. The water could make sick people healthy. One day, a selfish man wanted to take all the water for himself. He built a large wall around the river. However, the river suddenly dried up. The man regretted his selfish action. After he removed the wall, the water returned.",
                [
                    "The man removed the wall and the water returned.",
                    "The man wanted to share the water with everyone.",
                    "The river had magical water.",
                ],
                'BSB'
            ),

            // BS5 -> SBB
            $this->bs(
                "Once upon a time, there lived a kind princess in a beautiful kingdom. One morning, she walked through the village and saw an old woman carrying a heavy basket of vegetables. The old woman looked tired and had difficulty walking. The princess came closer and offered to help her. She carried the basket and walked with the old woman to the market. On the way, they talked happily. When they arrived at the market, the old woman thanked the princess for her kindness. The princess smiled and said that helping others was important. The old woman felt very grateful. When the princess returned to the castle, she told her parents about the experience. Her parents were proud of her because she showed kindness to others. From that day, the princess continued to help people in her kingdom.",
                [
                    "The princess ignored the old woman and continued walking to the castle.",
                    "The princess helped the old woman carry a heavy basket of vegetables.",
                    "The princess accompanied the old woman to the market.",
                ],
                'SBB'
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
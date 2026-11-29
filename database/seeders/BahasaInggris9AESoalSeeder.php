<?php

namespace Database\Seeders;

/**
 * Soal Sumatif Akhir Semester Ganjil - Bahasa Inggris Kelas IX (A-E).
 * Sumber : SOAL_BAHASA_INGGRIS_KELAS_9_A-E.docx
 * Kunci  : KUNCI_JAWABAN_BAHASA_INGGRIS_KELAS_9_A-E.docx (dikoreksi di nomor 9, lihat komentar)
 *
 * Jalankan: php artisan db:seed --class=BahasaInggris9AESoalSeeder
 */
class BahasaInggris9AESoalSeeder extends BaseSoalSeeder
{
    private const MAPEL = 'Bahasa Inggris';       // sesuai mapel.nama di database
    private const GURU  = '198310032022212004';   // users.username (role guru, aktif)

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
        // Teks bacaan yang dipakai bersama disimpan sebagai stimulus.
        $maleo = "Its name is Macrocephalon Maleo, usually known as the Maleo bird or Maleo Senkawor. The Maleo bird is endemic to Sulawesi Island. However, they can also be found in Maluku.\n\nMaleo birds are dominated by black colour with yellow to brown eyes, an orange beak, and white on the under side feathers. Male and female birds are similar in colour. It's just that female birds are smaller and darker.\n\nMaleo do not incubate their eggs. They bury the eggs in the sand that has a geothermal natural heat. One of the reasons why they do so is probably because the size of the eggs is much larger than the size of their body. One Maleo egg is estimated to be the same size as 5 chicken eggs. Due to the size of the egg, a female sometimes passes out when laying the egg.\n\nThe Maleo belongs to the protected birds, but the populations are endangered due to the continuous loss of habitat. Illegal logging and the opening of new land for settlement are the main causes. In addition, they are also threatened by poaching done by local people, natural predators such as lizard and snakes, floods or forest and bush fires.";

        $komodo = "The Komodo Dragon, the largest lizard globally, is an ancient species of reptile with ancestors that lived over 100 million years ago. These colossal lizards have stumpy, curved legs and excellent camouflaging abilities due to their clay-coloured, scaly skin. Their huge, muscular tails are also fascinating. Komodo dragons are solitary animals, preferring to hunt and live alone.\n\nWhile most lizards are omnivores, Komodo dragons are carnivorous. They use their tongue to detect the smell of their prey up to 1.6 kilometers away. Their diet includes various types of meat, such as deer, wild pigs, snakes, wild buffalo or even fish stranded on the shore. Typically, adult dragons ambush their prey. Once the prey passes by, the dragons attack with their long, strong claws and short, sharp teeth. If the attacked animal tries to escape, the dragons will follow them with ease. The deadly bacteria contained in the Komodo dragons' saliva will quickly kill the animal.\n\nThe life of young Komodo dragons is challenging. After hatching from their eggs, they must quickly climb up the nearest tree, as adult dragons view the hatchlings as easy meals and may eat them. Since the adults are too big and heavy to climb trees, the young dragons are safe. Until four years old and reaching four feet in length, the young dragons will stay in trees and consume grasshoppers, geckos, eggs and beetles. After that, they can begin living on the ground.";

        $zoo = "A wonderful experience at the zoo\n\nLast Sunday, my family and I visited the Ragunan Zoo in Jakarta. We had planned this trip for several weeks because my younger brother really wanted to see wild animals. We left home at 7 a.m. and arrived at the zoo around 9 a.m.\n\nWhen we entered the zoo, we bought the tickets and received a map from the information counter. First, we visited the elephant area. I was surprised to see how big the elephants were. One of them was using its trunk to pick up some grass and put it into its mouth. My brother was very excited and took several pictures.\n\nAfter that, we went to the bird section. There were many colorful birds, such as parrots, peacocks and flamingos. I was especially interested in the parrots because some of them could imitate human voices. Suddenly, one parrot said something that sounded like \"Hello!\" Everyone around it laughed.\n\nAt lunchtime, we sat under a big tree and enjoyed the food we had brought from home. While eating, we discussed the animals we had seen. My father reminded us not to throw rubbish everywhere because we had to keep the zoo clean.\n\nIn the afternoon, we visited the tiger and lion areas. Unfortunately, we could not see the tiger clearly because it was sleeping behind a large rock. However, we were lucky to see a lion walking around its enclosure. It looked strong and powerful. Before going home, we visited the souvenir shop and bought some animal keychains. My younger brother bought an elephant keychain, while I chose a tiger keychain.\n\nWe arrived home at around 6 p.m. Although we felt tired, we were very happy. It was not only an enjoyable trip but also an educational experience. I learned that wild animals need proper care and protection. I hope I can visit the zoo again someday.";

        $forest = "My Adventure in the forest\n\nLast Sunday, my friends and I visited a forest near our village. We went there early in the morning with our science teacher. It was part of our school environmental program. Before entering the forest, our teacher reminded us to stay together, avoid touching unknown plants, and keep the environment clean. We were very excited because it was our first experience exploring a forest.\n\nAs we walked along the forest trail, we saw many tall trees, beautiful flowers and colorful butterflies. We also heard birds singing in the trees. After walking for about thirty minutes, we found a small river with clear water. Some of my friends wanted to swim, but our teacher did not allow them because the water was quite deep. Suddenly, we saw a small monkey jumping from one tree to another. Everyone was excited, and some students wanted to give it food. However, our teacher explained that feeding wild animals could change their natural behavior. Before leaving, we collected some plastic rubbish along the walking trail.\n\nWe returned home at around 3 p.m. Although we were tired, we felt very happy because we had learned many interesting things about nature. I realized that forests were important for humans, animals and plants. They provided homes for wildlife, produced oxygen and helped maintain the balance of the environment. The trip was an unforgettable experience, and I promised myself to take better care of nature.";

        return [
            // 1
            $this->pg("\"The Maleo bird is endemic to Sulawesi Island.\" The word \"endemic\" is closest in meaning to ....", [
                "Indigenous",
                "Imported",
                "Furious",
                "Scarce",
            ], 'A', $maleo),

            // 2
            $this->pg("Why do female Maleo sometimes pass out when laying the egg?", [
                "The size of the eggs is too big for them",
                "The number of the eggs is too many",
                "They have a fight with the males",
                "They can't stand the heat",
            ], 'A', $maleo),

            // 3
            $this->pg("Which of the following paragraphs tells the physical description of the birds?", [
                "1st",
                "2nd",
                "3rd",
                "4th",
            ], 'B', $maleo),

            // 4
            $this->pg("By reading the text we know that the number of Maleo birds is ....", [
                "adding",
                "climbing",
                "declining",
                "increasing",
            ], 'C', $maleo),

            // 5
            $this->pg("Which of the following facts does NOT belong to the cause of the declining number of Maleo?", [
                "Bush fires",
                "Poaching",
                "Reforestation",
                "Illegal logging",
            ], 'C', $maleo),

            // 6
            $this->pg("What is a unique feature of Komodo Dragons that contributes to their hunting success?", [
                "Sharp vision",
                "Excellent hearing",
                "Long, strong claws",
                "Exceptional speed",
            ], 'C', $komodo),

            // 7
            $this->pg("Why do young Komodo dragons climb trees after hatching?", [
                "To avoid predators",
                "To find food sources",
                "To reach sunlight",
                "To escape flooding",
            ], 'A', $komodo),

            // 8
            $this->pg("How do Komodo dragons detect the smell of their prey from a considerable distance?", [
                "Through their keen sense of smell",
                "Using their long, forked tongue",
                "Utilising their advanced hearing abilities",
                "Through visual observation",
            ], 'B', $komodo),

            // 9. KOREKSI: file kunci = A (Territorial behaviour); teks hanya menyebut Komodo dragons "preferring to hunt and live alone", jadi C
            $this->pg("What is the primary reason for Komodo dragons being solitary animals?", [
                "Territorial behaviour",
                "Difficulty in social interactions",
                "Preference for independence",
                "Lack of suitable habitats for groups",
            ], 'C', $komodo),

            // 10
            $this->pg("What role does the deadly bacteria in Komodo dragons' saliva play during a hunt?", [
                "It numbs the prey",
                "It paralyzes the prey",
                "It aids in digestion",
                "It quickly kills the prey",
            ], 'D', $komodo),

            // 11
            $this->pg("Why did the writer's family decide to visit the zoo?", [
                "The writer's younger brother wanted to see wild animals",
                "They wanted to buy some animal souvenirs",
                "They wanted to spend their holiday at home",
                "They wanted to meet their relatives in Jakarta",
            ], 'A', $zoo),

            // 12
            $this->pg("What can we infer about the writer's younger brother from the story?", [
                "He was afraid of large animals",
                "He was interested in animals and enjoyed the trip",
                "He did not like taking pictures",
                "He preferred staying at home rather than traveling",
            ], 'B', $zoo),

            // 13
            $this->pg("Why did the writer's father remind the family not to throw rubbish everywhere?", [
                "Because the zoo workers would punish visitors",
                "Because rubbish could make the animals more active",
                "Because keeping the environment clean was everyone's responsibility",
                "Because they wanted to leave the zoo immediately",
            ], 'C', $zoo),

            // 14
            $this->pg("What would most likely happen if visitors continued throwing rubbish in the zoo?", [
                "The animals might be disturbed or harmed by the rubbish",
                "The zoo would become more attractive",
                "The animals would have more food to eat",
                "The zoo would need fewer workers",
            ], 'A', $zoo),

            // 15
            $this->pg("Which activity shows that the writer was interested in learning about animals?", [
                "Buying an animal keychain",
                "Taking pictures of the elephants only",
                "Observing different animals and learning about their behavior",
                "Eating lunch under a big tree",
            ], 'C', $zoo),

            // 16
            $this->pg("Why did the students visit the forest?", [
                "To hunt wild animals",
                "To learn about the environment",
                "To collect wood for their school",
                "To build a new road",
            ], 'B', $forest),

            // 17
            $this->pg("What can we infer about the teacher from the first paragraph?", [
                "She did not trust her students",
                "She cared about the students' safety and the environment",
                "She wanted the students to explore the forest alone",
                "She was afraid of entering the forest",
            ], 'B', $forest),

            // 18
            $this->pg("Why did the teacher prohibit the students from swimming in the river?", [
                "The water was polluted",
                "There were no fish in the river",
                "The students did not bring swimming clothes",
                "The river was too deep",
            ], 'D', $forest),

            // 19
            $this->pg("What does the students' action of collecting plastic rubbish show?", [
                "They wanted to earn money",
                "They were afraid of the teacher",
                "They had environmental awareness",
                "They wanted to finish the trip quickly",
            ], 'C', $forest),

            // 20
            $this->pg("Which of the following would be the most appropriate behavior when meeting a wild animal?", [
                "Observing it from a safe distance without disturbing it.",
                "Trying to catch it",
                "Giving it some food",
                "Making loud noises to attract it",
            ], 'A', $forest),

        ];
    }

    private function pilihanGandaKompleks(): array
    {
        return [
            // K1 (soal 21) -> AC
            $this->kompleks("Based on the situation above, choose TWO grammatically correct sentences!", [
                "Dina's bag is bigger than Rani's bag.",
                "Rani's bag is expensive than Dina's bag.",
                "Rani's bag is more expensive than Dina's bag.",
                "Dina's bag is more big than Rani's bag.",
            ], 'AC', "Dina and Rani are talking about their school bags. Dina's bag is bigger than Rani's bag. However, Rani's bag is more expensive because it is made of better material."),

            // K2 (soal 22) -> AB
            $this->kompleks("Based on the table, choose TWO correct statements!", [
                "A giraffe is taller than an elephant.",
                "An elephant is heavier than a giraffe.",
                "An elephant is faster than a giraffe.",
                "A giraffe is shorter than an elephant.",
            ], 'AB', "A science teacher asks students to compare two animals. The students collect information about elephants and giraffes. They write the information in the following table.\n\nCHARACTERISTIC | ELEPHANT | GIRAFFE\nHeight | 3 meters | 5 meters\nWeight | 5,000 kg | 1,200 kg\nSpeed | 40 km/h | 60 km/h"),

            // K3 (soal 23) -> BC
            $this->kompleks("Based on the information above, choose TWO correct sentences!", [
                "Andi's score is the highest of all students.",
                "Citra has the highest score among the three students.",
                "Budi's score is higher than Andi's score.",
                "Budi's score is lower than Andi's score.",
            ], 'BC', "Three students participated in an English examination at school. Their teacher announced the results. Andi got 75, Budi got 85 and Citra got 95. Citra received the highest score, while Andi received the lowest score."),

            // K4 (soal 24) -> AD
            $this->kompleks("Based on the information, choose TWO correct statements!", [
                "City A has better air quality than City B.",
                "City C has the best air quality among the three cities.",
                "City B has worse air quality than City C.",
                "City A has the best air quality among the three cities.",
            ], 'AD', "A group of students conducts a simple environmental observation in three cities. They collect information about air quality. The results are presented below.\n\nCITY | AIR QUALITY INDEX\nCity A | 40\nCity B | 75\nCity C | 110"),

            // K5 (soal 25) -> AB
            $this->kompleks("Based on the information, choose TWO correct statements!", [
                "Test B is more difficult than Test C.",
                "Test A is the easiest test among the three.",
                "Test C is more difficult than Test B.",
                "Test B is easier than Test A.",
            ], 'AB', "Three teachers give different English tests to their students. After the examination, they calculate the percentage of students who pass each test.\n\nTEST | PERCENTAGE OF STUDENTS WHO PASS\nTest A | 90 %\nTest B | 60 %\nTest C | 75 %"),

        ];
    }

    private function benarSalah(): array
    {
        // Kunci: B = Benar, S = Salah (urutan Pernyataan 1, 2, 3)
        // Di file kunci nomor "2" tertulis dua kali; baris ke-3 (S, B, B) cocok dengan soal 3.
        return [
            // BS1 -> BSB
            $this->bs(
                "The Sumatran elephant is one of the largest land animals in Indonesia. It lives on the island of Sumatra, especially in forests. It has large ears, a long trunk and strong legs. Sumatran elephants eat grass, leaves, fruits and tree bark. Unfortunately, their population is decreasing because of habitat destruction and illegal hunting.",
                [
                    "The Sumatran elephant lives on the island of Sumatra.",
                    "Sumatran elephants eat meat as their main food.",
                    "Habitat destruction is one of the threats to Sumatran elephants.",
                ],
                'BSB'
            ),

            // BS2 -> BBS
            $this->bs(
                "Last Sunday, my classmates and I visited the local zoo. I was excited to see many animals, especially elephants and colorful birds. However, I felt uncomfortable when I saw a tiger walking repeatedly inside a small cage. My teacher explained that wild animals need enough space to live naturally. After the visit, I realized that protecting animals means more than simply keeping them alive; they also need suitable habitats.",
                [
                    "The writer's experience at the zoo changed his or her understanding of animal protection.",
                    "The visit helped the writer understand the importance of providing suitable habitats for wild animals.",
                    "The writer believed that keeping wild animals in small cages was the best way to protect them.",
                ],
                'BBS'
            ),

            // BS3 -> SBB
            $this->bs(
                "A butterfly is a beautiful insect with two pairs of colorful wings. It has six legs, two antennae and a small body. Butterflies usually live in gardens, forests and fields. They drink nectar from flowers using a long tube called a proboscis. Butterflies play an important role in nature because they help pollinate flowers.",
                [
                    "Butterflies get their food mainly by eating small insects.",
                    "A butterfly has six legs and two antennae.",
                    "Butterflies help pollinate flowers.",
                ],
                'SBB'
            ),

            // BS4 -> BSB
            $this->bs(
                "Last holiday, my family and I went to Liang beach. We left home at seven in the morning by car. When we arrived, the weather was sunny and the water looked beautiful. My brother and I played in the sand while my parents prepared our lunch. Before going home, we took some pictures together. It was a wonderful holiday for my family.",
                [
                    "The writer went to Liang Beach with his or her family.",
                    "The family arrived at the beach in the evening.",
                    "The writer and the family took pictures before going home.",
                ],
                'BSB'
            ),

            // BS5 -> SBB
            $this->bs(
                "Last Sunday, I visited my grandmother in the village. I went there with my mother by car. When we arrived, my grandmother welcomed us happily and prepared delicious food. After lunch, I helped her water the flowers in the garden. In the afternoon, we talked about my school activities. I was very happy to spend time with her.",
                [
                    "The writer visited his or her grandmother on Saturday.",
                    "The writer went to the village with his or her mother.",
                    "The writer helped the grandmother water the flowers.",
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
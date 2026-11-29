<?php

namespace Database\Seeders;

/**
 * Soal Sumatif Akhir Semester Ganjil 2026/2027
 * Mapel : Pendidikan Agama Islam & Budi Pekerti (mapel.nama persis di database)
 * Kelas : VII  (tabel `soal` tidak punya kolom kelas; kelas dipakai saat membuat ujian)
 * Guru  : NIP 198203142010012025
 *
 * Susunan: 20 PG (poin 1) + 5 PG kompleks (poin 2) + 5 Benar/Salah (poin 3).
 *
 * Jalankan: php artisan db:seed --class=PaiKelas7SoalSeeder
 * Aman dijalankan berulang (duplikat dicek lewat mapel_id + pertanyaan + stimulus).
 */
class PaiKelas7SoalSeeder extends BaseSoalSeeder
{
    private const MAPEL = 'Pendidikan Agama Islam & Budi Pekerti';
    private const GURU  = '198203142010012025';

    public function run(): void
    {
        $soal = [

            // =====================================================
            // A. PILIHAN GANDA (poin 1) - 20 soal
            // =====================================================

            // PG 1
            $this->pg(
                'Berdasarkan ilustrasi tersebut, tindakan yang paling tepat sebagai penerapan kandungan Q.S. Al-Baqarah ayat 285 adalah ....',
                [
                    'A' => 'Meyakini Allah SWT, malaikat, kitab-kitab, dan rasul-rasul-Nya serta melaksanakan perintah-Nya dalam kehidupan sehari-hari.',
                    'B' => 'Meyakini Allah SWT hanya ketika memperoleh kebahagiaan dan keberhasilan.',
                    'C' => "Mempercayai sebagian isi Al-Qur'an dan mengabaikan ajaran yang dianggap sulit.",
                    'D' => 'Menganggap keimanan cukup diucapkan tanpa perlu dibuktikan melalui perbuatan.',
                ],
                'A',
                'Pada pembelajaran PAI, guru meminta Siti membaca Q.S. Al-Baqarah ayat 285 dengan tartil. Setelah membaca ayat tersebut, guru meminta mereka menjelaskan kandungan ayat tentang keimanan. Siti kemudian menjelaskan bahwa seorang muslim harus meyakini Allah SWT, malaikat, kitab-kitab, dan rasul-rasul-Nya serta menerapkan keimanan tersebut dalam kehidupan sehari-hari.'
            ),

            // PG 2
            $this->pg(
                'Berdasarkan ilustrasi tersebut, hukum bacaan tajwid pada lafaz مِنْ رَسُولِهِ adalah ....',
                [
                    'A' => 'Izhar halqi, karena nun sukun bertemu huruf ra.',
                    'B' => 'Idgham bilaghunnah, karena nun sukun bertemu huruf ra.',
                    'C' => 'Ikhfa haqiqi, karena nun sukun bertemu huruf ra.',
                    'D' => 'Iqlab, karena nun sukun bertemu huruf ra.',
                ],
                'B',
                'Pada saat pembelajaran PAI, guru meminta Ahmad membaca Q.S. Al-Baqarah ayat 285 di depan kelas. Ketika membaca ayat tersebut, Ahmad menemukan lafaz مِنْ رَسُولِهِ. Ia harus menentukan hukum tajwid yang tepat agar dapat membaca ayat sesuai kaidah tajwid.'
            ),

            // PG 3
            $this->pg(
                'Berdasarkan pernyataan tersebut, pernyataan yang benar mengenai hakikat iman kepada Allah SWT dan dalil naqli adalah ....',
                [
                    'A' => '1, 2, dan 3.',
                    'B' => '1, 2, dan 4.',
                    'C' => '1, 3, dan 4.',
                    'D' => '2, 3, dan 4.',
                ],
                'B',
                "Perhatikan pernyataan berikut!\n"
                . "1. Iman kepada Allah SWT berarti meyakini sepenuh hati bahwa Allah SWT benar-benar ada dan Maha Esa.\n"
                . "2. Q.S. Al-Ikhlas ayat 1 menjelaskan bahwa Allah SWT adalah Tuhan Yang Maha Esa.\n"
                . "3. Iman kepada Allah SWT berarti meyakini bahwa Allah SWT memiliki sekutu dalam menciptakan alam semesta.\n"
                . "4. Dalil naqli merupakan dasar keyakinan yang bersumber dari Al-Qur'an dan hadis."
            ),

            // PG 4
            $this->pg(
                'Berdasarkan pernyataan tersebut, pernyataan yang benar mengenai pengertian iman dan keyakinan kepada Allah SWT adalah ....',
                [
                    'A' => '1 dan 2',
                    'B' => '1 dan 3',
                    'C' => '2 dan 4',
                    'D' => '3 dan 4',
                ],
                'A',
                "Perhatikan pernyataan berikut!\n"
                . "1. Iman secara bahasa berarti percaya atau membenarkan.\n"
                . "2. Iman secara istilah adalah meyakini dalam hati, mengucapkan dengan lisan, dan membuktikan melalui perbuatan.\n"
                . "3. Iman hanya cukup diyakini dalam hati tanpa perlu diwujudkan melalui ucapan dan perbuatan.\n"
                . "4. Orang yang beriman tidak perlu menunjukkan perilaku baik dalam kehidupan sehari-hari."
            ),

            // PG 5
            $this->pg(
                'Berdasarkan ilustrasi tersebut, perilaku yang menunjukkan penerapan sikap ikhlas adalah ....',
                [
                    'A' => 'Membantu orang lain agar mendapatkan pujian dari guru.',
                    'B' => 'Memperlihatkan amal kebaikan agar dikenal sebagai siswa dermawan.',
                    'C' => 'Melakukan amal kebaikan semata-mata karena Allah SWT tanpa mengharapkan pujian.',
                    'D' => 'Menceritakan semua bantuan yang diberikan agar mendapatkan penghargaan.',
                ],
                'C',
                'Pada kegiatan bakti sosial di sekolah, Ahmad membantu teman-temannya mengumpulkan bantuan untuk masyarakat yang membutuhkan. Ia melakukan kegiatan tersebut dengan niat membantu sesama karena Allah SWT tanpa mengharapkan pujian. Sementara itu, salah seorang temannya sengaja memperlihatkan sedekahnya agar mendapatkan perhatian dan pujian dari guru.'
            ),

            // PG 6
            $this->pg(
                'Berdasarkan ilustrasi tersebut, tindakan yang sebaiknya dilakukan Rina untuk menjaga keikhlasan adalah ....',
                [
                    'A' => 'Berhenti membantu teman agar tidak mendapatkan pujian dari orang lain.',
                    'B' => 'Tetap membantu teman, tetapi selalu mengunggah kegiatannya agar semakin dikenal.',
                    'C' => 'Meluruskan niat membantu karena Allah SWT dan tidak menjadikan pujian sebagai tujuan utama.',
                    'D' => 'Membantu teman hanya ketika ada orang lain yang melihat perbuatannya.',
                ],
                'C',
                'Rina merupakan siswi SMP yang aktif membantu teman-temannya memahami pelajaran. Suatu hari, Rina mengunggah kegiatan tersebut ke media sosial. Banyak teman memberikan pujian dan mengatakan bahwa Rina adalah anak yang baik. Setelah itu, Rina mulai merasa ingin terus membantu hanya agar mendapatkan banyak pujian dan pengikut.'
            ),

            // PG 7
            $this->pg(
                'Berdasarkan ilustrasi tersebut, arti dari bacaan sujud sahwi tersebut adalah ....',
                [
                    'A' => 'Mahasuci Allah Yang Maha Pengasih dan Maha Penyayang.',
                    'B' => 'Mahasuci Allah yang tidak tidur dan tidak lupa.',
                    'C' => 'Segala puji bagi Allah, Tuhan seluruh alam.',
                    'D' => 'Allah Maha Besar dan segala puji bagi-Nya.',
                ],
                'B',
                'Pada saat pembelajaran PAI, guru meminta siswa menghafalkan bacaan sujud sahwi. Guru kemudian menjelaskan bahwa sujud sahwi dilakukan ketika seseorang mengalami lupa atau keraguan dalam pelaksanaan salat. Salah satu bacaan yang umum diajarkan ketika sujud sahwi adalah Subhāna man lā yanāmu wa lā yashū.'
            ),

            // PG 8
            $this->pg(
                'Pernyataan yang benar mengenai sujud syukur dan sujud tilawah ditunjukkan oleh nomor ....',
                [
                    'A' => '1 dan 2',
                    'B' => '1 dan 3',
                    'C' => '2 dan 4',
                    'D' => '3 dan 4',
                ],
                'A',
                "Perhatikan pernyataan berikut!\n"
                . "1. Sujud syukur dilakukan sebagai bentuk rasa terima kasih kepada Allah SWT atas nikmat atau kabar gembira yang diperoleh.\n"
                . "2. Sujud tilawah dilakukan ketika membaca atau mendengar ayat sajdah dalam Al-Qur’an.\n"
                . "3. Bacaan yang umum diajarkan untuk sujud syukur adalah Subhāna rabbiyal-a‘lā wa biḥamdih.\n"
                . "4. Sujud tilawah dilakukan sebagai bentuk permohonan ampun karena lupa dalam melaksanakan salat."
            ),

            // PG 9
            $this->pg(
                'Pernyataan yang benar mengenai sejarah transisi pemerintahan dan profil Muawiyah bin Abu Sufyan ditunjukkan oleh nomor ....',
                [
                    'A' => '1, 2, dan 3',
                    'B' => '1 dan 4',
                    'C' => '2, 3, dan 4',
                    'D' => '1, 2, 3, dan 4',
                ],
                'A',
                "Perhatikan pernyataan berikut!\n"
                . "1. Muawiyah bin Abu Sufyan merupakan pendiri Dinasti Umayyah.\n"
                . "2. Muawiyah bin Abu Sufyan memindahkan pusat pemerintahan Islam ke Damaskus.\n"
                . "3. Peralihan pemerintahan kepada Muawiyah terjadi setelah Hasan bin Ali menyerahkan kekhalifahan demi menjaga persatuan umat Islam.\n"
                . "4. Muawiyah bin Abu Sufyan merupakan khalifah pertama dari Dinasti Abbasiyah."
            ),

            // PG 10
            $this->pg(
                'Pernyataan yang benar mengenai peran ulama dalam perluasan wilayah dan dakwah Islam ditunjukkan oleh nomor ....',
                [
                    'A' => '1, 2, dan 3',
                    'B' => '1, 2, dan 4',
                    'C' => '1, 3, dan 4',
                    'D' => '2, 3, dan 4',
                ],
                'B',
                "Perhatikan pernyataan berikut!\n"
                . "1. Ulama berperan mengajarkan ajaran Islam kepada masyarakat di wilayah yang baru mengenal Islam.\n"
                . "2. Ulama membantu menyebarkan nilai-nilai Islam melalui pendidikan, pengajaran Al-Qur'an, dan pembinaan akhlak.\n"
                . "3. Ulama hanya bertugas mendampingi pasukan perang dan tidak memiliki peran dalam pendidikan masyarakat.\n"
                . "4. Ulama berperan membimbing masyarakat agar memahami dan mengamalkan ajaran Islam dalam kehidupan sehari-hari."
            ),

            // PG 11
            $this->pg(
                'Berdasarkan kandungan Q.S. Al-Baqarah ayat 285 dan hadis tentang iman, perilaku yang mencerminkan penerapan nilai-nilai keimanan ditunjukkan oleh nomor ....',
                [
                    'A' => '1 dan 2',
                    'B' => '1 dan 3',
                    'C' => '2 dan 4',
                    'D' => '3 dan 4',
                ],
                'A',
                "Perhatikan pernyataan berikut!\n"
                . "1. Ahmad selalu berkata jujur karena meyakini bahwa Allah SWT Maha Mengetahui segala perbuatannya.\n"
                . "2. Siti tetap melaksanakan salat meskipun tidak ada guru atau orang tua yang mengawasinya.\n"
                . "3. Rudi sengaja berbohong kepada temannya karena merasa tidak ada orang yang mengetahui perbuatannya.\n"
                . "4. Hasan hanya berbuat baik ketika mendapatkan pujian dari orang lain."
            ),

            // PG 12
            $this->pg(
                'Berdasarkan ilustrasi tersebut, tindakan Andi yang paling tepat untuk meneguhkan iman adalah ....',
                [
                    'A' => 'Mengikuti ajakan teman agar tetap diterima dalam kelompok pergaulan.',
                    'B' => 'Memperkuat ibadah, mempelajari Al-Qur\'an, dan memilih lingkungan pertemanan yang baik.',
                    'C' => 'Melaksanakan ibadah hanya ketika mendapatkan teguran dari orang tua.',
                    'D' => 'Menghindari kegiatan keagamaan karena merasa sudah cukup memahami ajaran Islam.',
                ],
                'B',
                'Andi merasa imannya terkadang melemah karena sering terpengaruh ajakan teman untuk meninggalkan salat dan melakukan perbuatan yang kurang baik. Setelah mengikuti pembelajaran PAI, Andi memahami bahwa iman harus senantiasa dijaga dan diperkuat. Ia kemudian berusaha memperbaiki kebiasaannya dengan membaca Al-Qur\'an, melaksanakan salat tepat waktu, mempelajari ajaran agama, dan memilih teman yang mengajaknya berbuat baik.'
            ),

            // PG 13
            $this->pg(
                'Berdasarkan ilustrasi tersebut, perilaku Fatimah yang mencerminkan sikap ikhlas adalah ....',
                [
                    'A' => 'Berhenti bekerja karena merasa tidak dihargai oleh teman-temannya.',
                    'B' => 'Menceritakan seluruh kebaikannya agar mendapatkan pengakuan dari orang lain.',
                    'C' => 'Tetap bekerja dengan sungguh-sungguh meskipun tidak mendapatkan pujian dari teman-temannya.',
                    'D' => 'Melaksanakan tugas hanya ketika guru sedang mengawasi kegiatan tersebut.',
                ],
                'C',
                'Fatimah terpilih menjadi ketua kelompok dalam kegiatan membersihkan lingkungan sekolah. Ia membagi tugas kepada teman-temannya dan ikut bekerja membersihkan kelas. Namun, beberapa temannya tidak memberikan pujian atas kerja kerasnya. Meskipun demikian, Fatimah tetap melaksanakan tugas dengan sungguh-sungguh karena ingin mendapatkan rida Allah SWT, bukan pujian dari orang lain.'
            ),

            // PG 14 (soal bergambar: gambar ditambahkan manual)
            $this->pg(
                'Gambar di bawah ini menunjukkan tiga jenis sujud di luar rukun salat. Manakah pernyataan yang paling tepat tentang gambar tersebut?',
                [
                    'A' => "Sujud syukur dilakukan ketika melaksanakan salat, sujud sahwi ketika membaca Al-Qur'an, dan sujud tilawah ketika memperoleh nikmat.",
                    'B' => 'Sujud syukur dilakukan ketika membaca ayat sajdah, sujud sahwi ketika mendapat kabar gembira, dan sujud tilawah ketika lupa rakaat salat.',
                    'C' => 'Sujud syukur dilakukan ketika lupa dalam salat, sujud sahwi ketika memperoleh nikmat, dan sujud tilawah ketika mendapatkan musibah.',
                    'D' => 'Sujud syukur dilakukan ketika memperoleh nikmat, sujud sahwi karena lupa atau ragu dalam salat, dan sujud tilawah ketika membaca atau mendengar ayat sajdah.',
                ],
                'D',
                'Perhatikan gambar ilustrasi berikut!' // TODO: tambahkan gambar tiga jenis sujud secara manual
            ),

            // PG 15
            $this->pg(
                'Berdasarkan ilustrasi tersebut, faktor utama yang mendorong perkembangan ilmu pengetahuan pada masa Dinasti Umayyah adalah ....',
                [
                    'A' => 'Penghentian kegiatan penerjemahan dan pengembangan ilmu pengetahuan.',
                    'B' => 'Pembatasan kegiatan pendidikan hanya untuk keluarga khalifah.',
                    'C' => 'Larangan mempelajari ilmu pengetahuan selain ilmu agama.',
                    'D' => 'Adanya perhatian khalifah terhadap pendidikan, peran ulama, dan berkembangnya pusat-pusat pembelajaran.',
                ],
                'D',
                'Pada masa pemerintahan Dinasti Umayyah, perkembangan ilmu pengetahuan mengalami kemajuan. Para khalifah memberikan perhatian terhadap kegiatan pendidikan, pembangunan masjid, dan pengembangan pusat-pusat pembelajaran. Selain itu, para ulama mulai mengembangkan berbagai bidang ilmu, seperti ilmu Al-Qur\'an, hadis, bahasa Arab, kedokteran, dan ilmu pengetahuan lainnya.'
            ),

            // PG 16  (KUNCI DIKOREKSI: kunci asli D -> B)
            $this->pg(
                'Berdasarkan ilustrasi tersebut, makna yang dapat dipahami dari potongan hadis tersebut adalah ....',
                [
                    'A' => 'Iman hanya dapat dibuktikan melalui kekayaan dan kedudukan seseorang.',
                    'B' => 'Mengucapkan kalimat tauhid merupakan salah satu bentuk cabang iman.',
                    'C' => 'Iman cukup dilakukan dengan membaca hadis tanpa mengamalkannya.',
                    'D' => 'Menghafalkan hadis tidak memiliki hubungan dengan pemahaman ajaran iman.',
                ],
                'B',
                "Pada pembelajaran PAI, guru meminta peserta didik membaca hadis tentang cabang-cabang iman secara bergantian. Setelah membaca, mereka diminta menyalin teks hadis beserta artinya dan menghafalkan potongan hadis berikut:\n"
                . "مَنْ قَالَ لَا إِلٰهَ إِلَّا اللّٰهُ\n"
                . "Artinya: “Barang siapa mengucapkan tidak ada Tuhan selain Allah.”\n"
                . "Guru kemudian menjelaskan bahwa kalimat tersebut merupakan salah satu cabang iman yang sangat penting."
            ),

            // PG 17
            $this->pg(
                'Pernyataan yang benar mengenai cara memperkuat keimanan ditunjukkan oleh nomor ....',
                [
                    'A' => '2, 3, dan 4',
                    'B' => '1, 3, dan 4',
                    'C' => '1, 2, dan 4',
                    'D' => '1, 2, dan 3',
                ],
                'C',
                "Perhatikan pernyataan berikut!\n"
                . "1. Membiasakan salat lima waktu dengan tepat waktu dapat memperkuat keimanan.\n"
                . "2. Membaca, memahami, dan menghafalkan hadis tentang iman dapat menambah pengetahuan agama.\n"
                . "3. Bergaul dengan teman yang mengajak melakukan perbuatan buruk dapat memperkuat keimanan.\n"
                . "4. Membiasakan membaca Al-Qur'an, berzikir, dan melakukan amal saleh merupakan cara menjaga keimanan."
            ),

            // PG 18 (soal bergambar: gambar ditambahkan manual)
            $this->pg(
                'Berdasarkan ilustrasi tersebut, sikap yang paling tepat menunjukkan penerapan makna ikhlas adalah ....',
                [
                    'A' => 'Riko menceritakan semua kebaikannya agar mendapatkan pujian dari orang lain.',
                    'B' => 'Riko berhenti berbuat baik karena tidak mendapatkan pujian dari teman-temannya.',
                    'C' => 'Riko tetap membantu temannya meskipun tidak ada orang yang melihat karena mengharapkan rida Allah SWT.',
                    'D' => 'Riko hanya membantu orang lain ketika ada orang yang melihat perbuatannya.',
                ],
                'C',
                "Perhatikan gambar di bawah ini!\n"  // TODO: tambahkan gambar ilustrasi ikhlas secara manual
                . "Riko melakukan kegiatan membantu sesama. Ia menyadari bahwa berbuat baik seharusnya dilakukan karena Allah SWT, bukan untuk mendapatkan pujian."
            ),

            // PG 19 (soal bergambar: gambar ditambahkan manual)
            $this->pg(
                'Pernyataan yang tepat mengenai perbedaan sebab pelaksanaan kedua sujud tersebut adalah ....',
                [
                    'A' => 'Sujud syukur dilakukan setelah selesai salat, sedangkan sujud tilawah dilakukan karena mendengar hadis.',
                    'B' => 'Sujud syukur dilakukan karena merasa khawatir, sedangkan sujud tilawah dilakukan karena mendapatkan hadiah.',
                    'C' => 'Sujud syukur dilakukan karena lupa dalam salat, sedangkan sujud tilawah dilakukan karena memperoleh kabar gembira.',
                    'D' => 'Sujud syukur dilakukan karena memperoleh nikmat, sedangkan sujud tilawah dilakukan karena membaca atau mendengar ayat sajdah.',
                ],
                'D',
                'Perhatikan gambar di bawah ini!' // TODO: tambahkan gambar sujud syukur secara manual
            ),

            // PG 20
            $this->pg(
                'Berdasarkan ilustrasi tersebut, pernyataan yang tepat mengenai peristiwa Amul Jama\'ah dan Muawiyah bin Abu Sufyan adalah ....',
                [
                    'A' => 'Hasan bin Ali menyerahkan kekhalifahan kepada Muawiyah dengan tujuan melanjutkan peperangan dan memperluas perpecahan umat Islam.',
                    'B' => 'Muawiyah bin Abu Sufyan merupakan pendiri Dinasti Abbasiyah yang menjadikan Baghdad sebagai pusat pemerintahan.',
                    'C' => 'Amul Jama\'ah merupakan peristiwa perebutan kekuasaan antara Muawiyah dan Abu Bakar untuk mendirikan Dinasti Abbasiyah.',
                    'D' => 'Amul Jama\'ah merupakan peristiwa persatuan umat Islam setelah Hasan bin Ali menyerahkan kekhalifahan kepada Muawiyah, yang kemudian mendirikan Dinasti Umayyah.',
                ],
                'D',
                'Setelah wafatnya Khalifah Ali bin Abi Thalib, umat Islam mengalami perselisihan mengenai kepemimpinan. Hasan bin Ali kemudian mengambil keputusan untuk menyerahkan kekhalifahan kepada Muawiyah bin Abu Sufyan pada tahun 41 H. Keputusan tersebut bertujuan mengakhiri konflik dan menyatukan kembali umat Islam. Peristiwa ini dikenal dengan nama Amul Jama\'ah. Muawiyah kemudian menjadi pendiri Dinasti Umayyah yang berpusat di Damaskus.'
            ),

            // =====================================================
            // B. PILIHAN GANDA KOMPLEKS (poin 2) - 5 soal
            // =====================================================

            // Kompleks 1: A, B
            $this->kompleks(
                'Berdasarkan ilustrasi tersebut, pilihlah DUA pernyataan yang benar tentang dampak positif keimanan dan contoh penerapannya dalam kehidupan siswa!',
                [
                    'A' => 'Siswa yang beriman kepada Allah SWT akan membiasakan diri berkata jujur dan tidak menyontek ketika mengerjakan ujian meskipun tidak diawasi guru.',
                    'B' => 'Siswa yang beriman kepada malaikat dan hari akhir akan merasa bertanggung jawab atas perbuatannya sehingga selalu menjaga perilaku dan menghormati teman di sekolah.',
                    'C' => 'Siswa yang beriman hanya perlu meyakini rukun iman dalam hati tanpa harus menunjukkan perilaku baik dalam kehidupan sehari-hari.',
                    'D' => 'Siswa yang memiliki keimanan boleh mengabaikan tugas sekolah dan melanggar aturan karena iman tidak berhubungan dengan tanggung jawab.',
                ],
                ['A', 'B'],
                "Dalam pembelajaran PAI di SMP N 01 Namrole, guru menjelaskan kandungan Q.S. Al-Baqarah ayat 285 dan hadis tentang rukun iman. Guru mengingatkan bahwa iman tidak hanya diyakini dalam hati, tetapi harus dibuktikan melalui perilaku sehari-hari. Setelah memahami materi tersebut, para siswa berusaha menjadi pribadi yang jujur, disiplin, bertanggung jawab, dan saling menghormati."
            ),

            // Kompleks 2: A, C
            $this->kompleks(
                'Berdasarkan pernyataan tersebut, manakah tindakan yang tepat untuk memperkuat dan menjaga keimanan?',
                [
                    'A' => 'Membuat rencana kegiatan selama satu minggu berupa salat tepat waktu, membaca Al-Qur’an, bersedekah, dan membantu orang tua.',
                    'B' => 'Melaksanakan ibadah hanya ketika diperhatikan dan mendapatkan pujian dari orang lain.',
                    'C' => 'Membiasakan membaca Al-Qur’an, melaksanakan salat lima waktu, dan berzikir kepada Allah Swt. setiap hari.',
                    'D' => 'Mengutamakan bermain dan hiburan daripada beribadah karena menjaga keimanan tidak harus dilakukan setiap hari.',
                ],
                ['A', 'C'],
                'Keimanan seorang muslim perlu dijaga dan diperkuat melalui kebiasaan positif dalam kehidupan sehari-hari. Oleh karena itu, setiap muslim perlu memahami amalan yang dapat meningkatkan keimanan serta membuat rencana kegiatan untuk menjaga keimanannya.'
            ),

            // Kompleks 3: C, D
            $this->kompleks(
                'Berdasarkan ilustrasi tersebut, manakah pernyataan yang menunjukkan perilaku ikhlas dan rencana aksi nyata yang tepat?',
                [
                    'A' => 'Menuliskan kegiatan kebaikan dalam lembar refleksi hanya untuk menunjukkan kepada teman bahwa dirinya paling rajin berbuat baik.',
                    'B' => 'Membantu teman dan orang tua hanya apabila mendapatkan hadiah atau pujian atas perbuatan tersebut.',
                    'C' => 'Membantu orang tua membersihkan rumah dan membiasakan diri mengisi lembar refleksi harian tentang ketulusan berbuat baik.',
                    'D' => 'Membantu teman yang kesulitan belajar tanpa mengharapkan imbalan atau pujian dari orang lain.',
                ],
                ['C', 'D'],
                'Pada hari Senin, Aisyah berusaha membiasakan diri berperilaku ikhlas dalam kehidupan sehari-hari. Di sekolah, ia membantu teman yang kesulitan memahami pelajaran tanpa mengharapkan imbalan. Di rumah, ia membantu orang tua membersihkan rumah tanpa harus diperintah. Setiap malam, Aisyah menuliskan pengalaman kebaikan yang telah dilakukannya dan mengevaluasi apakah perbuatannya sudah dilakukan dengan tulus karena Allah Swt.'
            ),

            // Kompleks 4: C, D
            $this->kompleks(
                'Berdasarkan ilustrasi tersebut, manakah tindakan Ahmad yang tepat ketika mempraktikkan ketiga macam sujud tersebut?',
                [
                    'A' => 'Mempraktikkan sujud syukur dengan melakukan dua kali sujud seperti sujud dalam salat dan meninggalkan bacaan sujud.',
                    'B' => 'Mempraktikkan sujud tilawah dengan mengganti gerakan sujud menggunakan gerakan rukuk karena keduanya memiliki tata cara yang sama.',
                    'C' => 'Mempraktikkan sujud syukur dengan melakukan satu kali sujud sebagai ungkapan rasa terima kasih kepada Allah Swt. atas nikmat atau kabar gembira.',
                    'D' => 'Mempraktikkan sujud sahwi dengan melakukan dua kali sujud, disertai membaca bacaan sujud sahwi sesuai tuntunan.',
                ],
                ['C', 'D'],
                'Pada kegiatan praktik pembelajaran PAI di kelas, guru meminta Ahmad memperagakan tata cara sujud sahwi, sujud syukur, dan sujud tilawah. Ahmad mendapatkan kesempatan untuk mempraktikkan ketiga macam sujud tersebut di depan kelas. Ia harus memperhatikan urutan gerakan, bacaan, serta ketentuan pelaksanaannya agar sesuai dengan ajaran Islam.'
            ),

            // Kompleks 5: B, D
            $this->kompleks(
                'Berdasarkan ilustrasi tersebut, manakah tindakan yang tepat untuk menerapkan nilai moral dari sejarah ulama masa Dinasti Umayyah?',
                [
                    'A' => 'Menggunakan ilmu pengetahuan untuk menyombongkan diri dan merendahkan teman yang kurang memahami pelajaran.',
                    'B' => 'Membiasakan diri rajin belajar, mencari ilmu pengetahuan, dan mengamalkan ilmu untuk membantu orang lain.',
                    'C' => 'Menghindari kegiatan belajar dan dakwah karena menganggap mencari ilmu bukan hal penting dalam kehidupan.',
                    'D' => 'Meneladani ketekunan ulama dalam berdakwah dengan bersikap sabar, ikhlas, dan tidak mudah menyerah ketika menghadapi kesulitan.',
                ],
                ['B', 'D'],
                "Dalam pembelajaran sejarah Islam, guru menjelaskan bahwa pada masa Dinasti Umayyah banyak ulama yang berperan dalam mengembangkan ilmu pengetahuan dan menyebarkan ajaran Islam. Para ulama menunjukkan semangat dalam menuntut ilmu, ketekunan dalam berdakwah, serta keikhlasan dalam mengajarkan ilmu kepada masyarakat. Setelah mempelajari kisah tersebut, siswa diminta menerapkan nilai-nilai keteladanan ulama dalam kehidupan sehari-hari."
            ),

            // =====================================================
            // C. BENAR / SALAH (poin 3) - 5 soal
            //    [teks pernyataan, true = Benar | false = Salah]
            // =====================================================

            // BS 1: P1 S, P2 B, P3 B  (KUNCI DIKOREKSI: kunci asli A,C -> B,C)
            $this->bs(
                "Pada pembelajaran PAI, guru meminta peserta didik membaca, menyalin, dan menghafalkan Q.S. Al-Baqarah ayat 285. Ketika kegiatan berlangsung, guru menemukan beberapa peserta didik masih kurang tepat dalam membaca harakat, belum memperhatikan hukum tajwid, dan kurang lancar dalam menghafalkan ayat. Guru kemudian menjelaskan bahwa membaca Al-Qur'an harus sesuai dengan kaidah tajwid dan makharijul huruf agar bacaannya benar.",
                [
                    ['Membaca Q.S. Al-Baqarah ayat 285 tidak perlu memperhatikan hukum tajwid selama ayat dapat dibaca sampai selesai.', false],
                    ["Ketepatan harakat dan makharijul huruf perlu diperhatikan agar bacaan Q.S. Al-Baqarah ayat 285 sesuai dengan kaidah membaca Al-Qur'an.", true],
                    ['Menghafalkan Q.S. Al-Baqarah ayat 285 perlu dilakukan secara berulang-ulang agar bacaan menjadi lancar dan benar.', true],
                ]
            ),

            // BS 2: P1 S, P2 B, P3 B
            $this->bs(
                'Pada pembelajaran PAI, guru menjelaskan materi tentang keesaan Allah Swt. dengan menunjukkan dalil naqli dari Q.S. Al-Ikhlas ayat 1–2. Guru menerangkan bahwa Allah Swt. adalah Tuhan Yang Maha Esa, tidak memiliki sekutu, dan menjadi tempat bergantung seluruh makhluk. Setelah mendengarkan penjelasan tersebut, peserta didik diminta memahami makna keimanan kepada Allah Swt. melalui beberapa pernyataan.',
                [
                    ['Meyakini keesaan Allah Swt. berarti manusia boleh menyembah selain Allah Swt. karena setiap makhluk memiliki Tuhan masing-masing.', false],
                    ['Q.S. Al-Ikhlas ayat 1 menjelaskan bahwa Allah Swt. adalah Tuhan Yang Maha Esa dan tidak memiliki sekutu.', true],
                    ['Beriman kepada Allah Swt. berarti meyakini bahwa Allah adalah tempat bergantung dan tempat memohon pertolongan bagi seluruh makhluk.', true],
                ]
            ),

            // BS 3: P1 B, P2 S, P3 B
            $this->bs(
                'Pada hari Jumat, guru PAI meminta Andi melaksanakan kegiatan membersihkan lingkungan sekolah. Andi membantu membersihkan kelas dengan sungguh-sungguh tanpa mengharapkan imbalan atau pujian. Sementara itu, Budi membantu membersihkan kelas hanya ketika guru memperhatikannya agar dianggap sebagai siswa rajin. Adapun Rina selalu menceritakan kebaikan yang dilakukannya kepada teman-temannya agar mendapatkan pujian.',
                [
                    ['Perilaku Andi merupakan contoh ikhlas karena melakukan kebaikan dengan tulus tanpa mengharapkan pujian atau imbalan dari orang lain.', true],
                    ['Perilaku Budi termasuk ikhlas karena melakukan pekerjaan ketika dilihat guru agar mendapatkan penilaian yang baik.', false],
                    ["Perilaku Rina termasuk sum'ah karena menceritakan kebaikan yang dilakukannya kepada orang lain dengan tujuan mendapatkan pujian.", true],
                ]
            ),

            // BS 4: P1 B, P2 S, P3 B  (KUNCI DIKOREKSI: kunci asli A,B -> A,C)
            $this->bs(
                'Ketika melaksanakan salat Zuhur berjamaah, Ahmad lupa melakukan tasyahud awal dan langsung berdiri menuju rakaat ketiga. Setelah menyelesaikan salat, ia menyadari kekeliruannya dan melakukan sujud sahwi. Dalam pembelajaran PAI, guru meminta peserta didik memahami penyebab sujud sahwi serta mengenali bacaan yang dibaca ketika melaksanakannya.',
                [
                    ['Ahmad melakukan sujud sahwi karena lupa melaksanakan tasyahud awal dalam salat.', true],
                    ['Sujud sahwi dilakukan ketika seseorang sengaja meninggalkan salah satu gerakan salat karena tidak ingin melaksanakannya.', false],
                    ['Salah satu bacaan sujud sahwi adalah Subhaana man laa yanaamu wa laa yashuu.', true],
                ]
            ),

            // BS 5: P1 B, P2 B, P3 S
            $this->bs(
                "Dalam kegiatan diskusi kelompok, guru PAI meminta peserta didik mempelajari peristiwa Amul Jama’ah yang terjadi pada tahun 41 H. Guru menjelaskan bahwa Hasan bin Ali menyerahkan kekhalifahan kepada Muawiyah bin Abu Sufyan demi menjaga persatuan umat Islam dan menghindari perpecahan. Setelah mempelajari peristiwa tersebut, peserta didik diminta menerapkan nilai-nilai keteladanan dalam kehidupan di sekolah.",
                [
                    ['Meneladani peristiwa Amul Jama’ah dapat dilakukan dengan mengutamakan persatuan kelas daripada mempertahankan ego pribadi ketika terjadi perbedaan pendapat.', true],
                    ['Meneladani Muawiyah bin Abu Sufyan dapat dilakukan dengan berusaha menjaga ketertiban, membangun kerja sama, dan menghindari perselisihan di lingkungan sekolah.', true],
                    ['Sikap Hasan bin Ali dapat diteladani dengan menghindari musyawarah dan memaksakan kehendak sendiri agar mendapatkan kekuasaan.', false],
                ]
            ),
        ];

        $this->simpan(self::MAPEL, $soal, self::GURU);
    }
}
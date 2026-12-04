<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        $daftarBuku = [
            ['Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005, '9789793062792', 'Novel tentang perjuangan pendidikan dan persahabatan.', [4, 8, 13]],
            ['Bumi', 'Tere Liye', 'Gramedia Pustaka Utama', 2014, '9786020332956', 'Petualangan fantasi seorang remaja dalam dunia paralel.', [2, 5, 20]],
            ['Bulan', 'Tere Liye', 'Gramedia Pustaka Utama', 2015, '9786020332949', 'Kelanjutan petualangan dalam dunia fantasi.', [2, 5, 20]],
            ['Matahari', 'Tere Liye', 'Gramedia Pustaka Utama', 2016, null, 'Petualangan dan persahabatan menghadapi misteri.', [2, 5]],
            ['Negeri 5 Menara', 'Ahmad Fuadi', 'Gramedia Pustaka Utama', 2009, '9789792248616', 'Kisah persahabatan dan perjuangan meraih cita-cita.', [4, 13, 19]],
            ['Ranah 3 Warna', 'Ahmad Fuadi', 'Gramedia Pustaka Utama', 2011, '9789792256322', 'Perjalanan hidup dan perjuangan pendidikan.', [4, 13]],
            ['Rantau 1 Muara', 'Ahmad Fuadi', 'Gramedia Pustaka Utama', 2013, '9789792290013', 'Kisah perjalanan mencari tujuan hidup.', [4, 8]],
            ['Dilan 1990', 'Pidi Baiq', 'Pastel Books', 2014, '9786027870413', 'Kisah romansa remaja berlatar Bandung.', [8, 4]],
            ['Dilan 1991', 'Pidi Baiq', 'Pastel Books', 2015, '9786027870420', 'Kelanjutan kisah hubungan Dilan dan Milea.', [8, 4]],
            ['Ancika', 'Pidi Baiq', 'Pastel Books', 2021, '9786026714122', 'Kisah kehidupan dan hubungan anak muda.', [8, 4]],
            ['Pulang', 'Tere Liye', 'Republika', 2015, '9786020822129', 'Kisah perjalanan hidup, keluarga, dan petualangan.', [2, 4]],
            ['Pergi', 'Tere Liye', 'Republika', 2018, '9786025734138', 'Petualangan dan pencarian jati diri.', [2, 4]],
            ['Hujan', 'Tere Liye', 'Gramedia Pustaka Utama', 2016, '9786020324784', 'Kisah persahabatan, kehilangan, dan masa depan.', [8, 4, 10]],
            ['Rindu', 'Tere Liye', 'Republika', 2014, '9786028997905', 'Perjalanan panjang dengan berbagai kisah kehidupan.', [4, 8, 14]],
            ['Tentang Kamu', 'Tere Liye', 'Republika', 2016, '9786020822341', 'Misteri kehidupan seorang perempuan dan masa lalunya.', [7, 4]],
            ['Aroma Karsa', 'Dee Lestari', 'Bentang Pustaka', 2018, '9786022914638', 'Petualangan misteri yang berkaitan dengan aroma.', [2, 5, 7]],
            ['Supernova: Ksatria, Puteri, dan Bintang Jatuh', 'Dee Lestari', 'Bentang Pustaka', 2001, '9786028811499', 'Novel fiksi ilmiah dan kehidupan manusia.', [10, 5, 4]],
            ['Perahu Kertas', 'Dee Lestari', 'Bentang Pustaka', 2009, '9789791227661', 'Kisah cinta dan pencarian impian.', [8, 4]],
            ['Rectoverso', 'Dee Lestari', 'Goodfaith', 2008, '9789792547197', 'Kumpulan cerita pendek tentang hubungan manusia.', [8, 4]],
            ['Filosofi Kopi', 'Dee Lestari', 'Bentang Pustaka', 2006, '9789791227029', 'Kumpulan cerita tentang kehidupan dan makna sederhana.', [4, 17]],

            ['Harry Potter dan Batu Bertuah', 'J.K. Rowling', 'Gramedia Pustaka Utama', 2000, '9789796558512', 'Petualangan seorang anak di sekolah sihir.', [2, 5, 20]],
            ['Harry Potter dan Kamar Rahasia', 'J.K. Rowling', 'Gramedia Pustaka Utama', 2000, '9789796558529', 'Misteri yang terjadi di sekolah sihir.', [2, 5, 7]],
            ['Harry Potter dan Tawanan Azkaban', 'J.K. Rowling', 'Gramedia Pustaka Utama', 2001, '9789796558536', 'Petualangan dan misteri masa lalu.', [2, 5, 7]],
            ['The Hobbit', 'J.R.R. Tolkien', 'Gramedia Pustaka Utama', 2013, '9786020331874', 'Petualangan seorang hobbit dalam dunia fantasi.', [2, 5]],
            ['The Lord of the Rings', 'J.R.R. Tolkien', 'Gramedia Pustaka Utama', 2015, '9786020331881', 'Perjalanan epik dalam dunia fantasi.', [2, 5]],
            ['Sherlock Holmes: A Study in Scarlet', 'Arthur Conan Doyle', 'Gramedia Pustaka Utama', 2017, '9786020381238', 'Kisah detektif dalam memecahkan kasus misterius.', [7, 11]],
            ['Sherlock Holmes: The Hound of the Baskervilles', 'Arthur Conan Doyle', 'Gramedia Pustaka Utama', 2017, '9786020381245', 'Misteri keluarga Baskerville yang menegangkan.', [7, 9, 11]],
            ['And Then There Were None', 'Agatha Christie', 'Gramedia Pustaka Utama', 2018, '9786020620254', 'Misteri sekelompok orang di sebuah pulau.', [7, 9, 11]],
            ['Murder on the Orient Express', 'Agatha Christie', 'Gramedia Pustaka Utama', 2017, '9786020381252', 'Penyelidikan kasus misteri dalam perjalanan kereta.', [7, 11]],
            ['The Silent Patient', 'Alex Michaelides', 'Celadon Books', 2019, '9781250301697', 'Novel thriller psikologis penuh misteri.', [7, 9, 16]],

            ['Atomic Habits', 'James Clear', 'Avery', 2018, '9780735211292', 'Panduan membangun kebiasaan baik secara bertahap.', [19, 16]],
            ['The Psychology of Money', 'Morgan Housel', 'Harriman House', 2020, '9780857197689', 'Pelajaran psikologi dalam pengambilan keputusan keuangan.', [16, 19]],
            ['Filosofi Teras', 'Henry Manampiring', 'Kompas', 2018, '9786024125189', 'Pengenalan filsafat Stoik untuk kehidupan modern.', [17, 19]],
            ['Sebuah Seni untuk Bersikap Bodo Amat', 'Mark Manson', 'Gramedia', 2018, '9786024526986', 'Pandangan tentang prioritas dan kehidupan.', [19, 17]],
            ['Berani Tidak Disukai', 'Ichiro Kishimi', 'Gramedia', 2019, '9786020633214', 'Pembahasan psikologi dan kebebasan menentukan hidup.', [16, 19]],
            ['Mindset', 'Carol S. Dweck', 'Penerbit Baca', 2017, '9786026486358', 'Pembahasan pola pikir dalam proses belajar.', [16, 19, 15]],
            ['Deep Work', 'Cal Newport', 'Grand Central Publishing', 2016, '9781455586691', 'Strategi meningkatkan fokus dan produktivitas.', [19, 18]],
            ['The 7 Habits of Highly Effective People', 'Stephen R. Covey', 'Free Press', 1989, '9780743269513', 'Prinsip pengembangan diri dan efektivitas.', [19, 15]],
            ['How to Win Friends and Influence People', 'Dale Carnegie', 'Simon & Schuster', 1936, '9780671027032', 'Panduan komunikasi dan hubungan sosial.', [19, 16]],
            ['Think and Grow Rich', 'Napoleon Hill', 'The Ralston Society', 1937, '9781585424337', 'Prinsip tujuan dan pengembangan kesuksesan.', [19, 17]],

            ['Sapiens', 'Yuval Noah Harari', 'Harper', 2011, '9780062316097', 'Sejarah perkembangan manusia dari masa ke masa.', [14, 17]],
            ['Homo Deus', 'Yuval Noah Harari', 'Harper', 2015, '9780062464316', 'Pandangan mengenai masa depan manusia.', [14, 10, 17]],
            ['Laut Bercerita', 'Leila S. Chudori', 'Kepustakaan Populer Gramedia', 2017, '9786024246945', 'Novel sejarah tentang persahabatan dan perjuangan.', [4, 14]],
            ['Bumi Manusia', 'Pramoedya Ananta Toer', 'Hasta Mitra', 1980, '9789799731234', 'Kisah kehidupan pada masa kolonial.', [4, 14]],
            ['Anak Semua Bangsa', 'Pramoedya Ananta Toer', 'Hasta Mitra', 1981, '9789799731241', 'Kelanjutan kisah perjuangan pada masa kolonial.', [4, 14]],
            ['Jejak Langkah', 'Pramoedya Ananta Toer', 'Hasta Mitra', 1985, '9789799731258', 'Kisah perjuangan dan perubahan sosial.', [4, 14]],
            ['Rumah Kaca', 'Pramoedya Ananta Toer', 'Hasta Mitra', 1988, '9789799731265', 'Novel sejarah tentang kekuasaan dan masyarakat.', [4, 14]],
            ['Pangeran Diponegoro', 'Peter Carey', 'Kepustakaan Populer Gramedia', 2014, '9789799108915', 'Biografi dan sejarah perjuangan Pangeran Diponegoro.', [13, 14]],
            ['Soekarno: Biografi Singkat', 'Taufik Adi Susilo', 'Garasi', 2008, '9789792548132', 'Riwayat hidup dan perjalanan seorang tokoh nasional.', [13, 14]],
            ['Habibie: Kecil Tapi Otak Semua', 'A. Makmur Makka', 'Mizan', 2013, '9789794338077', 'Kisah perjalanan hidup dan pemikiran B.J. Habibie.', [13, 18]],

            ['Clean Code', 'Robert C. Martin', 'Prentice Hall', 2008, '9780132350884', 'Prinsip penulisan kode program yang mudah dipahami.', [18, 15]],
            ['The Pragmatic Programmer', 'David Thomas', 'Addison-Wesley', 1999, '9780201616224', 'Panduan praktik pengembangan perangkat lunak.', [18, 15]],
            ['Introduction to Algorithms', 'Thomas H. Cormen', 'MIT Press', 2009, '9780262033848', 'Dasar algoritma dan analisis komputasi.', [18, 15]],
            ['Computer Networking', 'James F. Kurose', 'Pearson', 2017, '9780133594140', 'Pembahasan konsep jaringan komputer.', [18, 15]],
            ['Database System Concepts', 'Abraham Silberschatz', 'McGraw-Hill', 2019, '9780078022159', 'Konsep dan pengelolaan sistem basis data.', [18, 15]],
            ['Artificial Intelligence: A Modern Approach', 'Stuart Russell', 'Pearson', 2020, '9780134610993', 'Pengantar kecerdasan buatan dan penerapannya.', [18, 15]],
            ['Python Crash Course', 'Eric Matthes', 'No Starch Press', 2019, '9781593279288', 'Pembelajaran pemrograman Python untuk pemula.', [18, 15]],
            ['Learning PHP, MySQL & JavaScript', 'Robin Nixon', 'O’Reilly Media', 2018, '9781491978917', 'Panduan pengembangan aplikasi web.', [18, 15]],
            ['The Design of Everyday Things', 'Don Norman', 'Basic Books', 2013, '9780465050659', 'Prinsip desain produk yang mudah digunakan.', [18, 15]],
            ["Don't Make Me Think", 'Steve Krug', 'New Riders', 2014, '9780321965516', 'Dasar desain pengalaman pengguna pada website.', [18, 15]],

            ['Matematika Dasar', 'Budi Suryadi', 'Erlangga', 2020, '9786024340019', 'Materi dasar matematika untuk pembelajaran.', [15]],
            ['Fisika untuk SMA', 'Marthen Kanginan', 'Erlangga', 2019, '9786024340026', 'Pembahasan konsep fisika untuk pelajar.', [15]],
            ['Biologi Umum', 'Neil A. Campbell', 'Pearson', 2018, '9780134093413', 'Pengantar ilmu biologi dan kehidupan.', [15]],
            ['Kimia Dasar', 'Raymond Chang', 'McGraw-Hill', 2016, '9780078021510', 'Konsep dasar ilmu kimia.', [15]],
            ['Pengantar Ilmu Komunikasi', 'Deddy Mulyana', 'Remaja Rosdakarya', 2017, '9789795149936', 'Konsep komunikasi dalam kehidupan masyarakat.', [15]],
            ['Metodologi Penelitian', 'Sugiyono', 'Alfabeta', 2019, '9786022895206', 'Panduan metode dan teknik penelitian.', [15]],
            ['Pengantar Sosiologi', 'Soerjono Soekanto', 'Rajawali Pers', 2015, '9789794210096', 'Pembahasan dasar ilmu sosiologi.', [15, 17]],
            ['Dasar-Dasar Manajemen', 'T. Hani Handoko', 'BPFE', 2015, '9789795031493', 'Konsep pengelolaan organisasi dan manajemen.', [15, 19]],
            ['Ekonomi Mikro', 'Sadono Sukirno', 'Rajawali Pers', 2016, '9789797697360', 'Pengantar teori ekonomi mikro.', [15]],
            ['Pengantar Akuntansi', 'Warren Reeve', 'Salemba Empat', 2018, '9789790618011', 'Dasar pencatatan dan pelaporan akuntansi.', [15]],

            ['The Little Prince', 'Antoine de Saint-Exupery', 'Reynal & Hitchcock', 1943, '9780156012195', 'Cerita klasik tentang persahabatan dan kehidupan.', [20, 4, 17]],
            ['Charlie and the Chocolate Factory', 'Roald Dahl', 'Penguin Books', 1964, '9780142410318', 'Petualangan anak di pabrik cokelat ajaib.', [20, 2, 5]],
            ['Matilda', 'Roald Dahl', 'Jonathan Cape', 1988, '9780142410370', 'Kisah anak cerdas yang gemar membaca.', [20, 2]],
            ['The Very Hungry Caterpillar', 'Eric Carle', 'World Publishing Company', 1969, '9780399226908', 'Cerita bergambar tentang perjalanan seekor ulat.', [20]],
            ['Diary of a Wimpy Kid', 'Jeff Kinney', 'Amulet Books', 2007, '9780810993136', 'Cerita humor kehidupan seorang pelajar.', [20, 3]],
            ['Wonder', 'R.J. Palacio', 'Knopf', 2012, '9780375869020', 'Kisah anak tentang persahabatan dan penerimaan.', [20, 4]],
            ['Charlotte’s Web', 'E.B. White', 'Harper & Brothers', 1952, '9780064400558', 'Cerita persahabatan antara hewan di peternakan.', [20, 4]],
            ['The Jungle Book', 'Rudyard Kipling', 'Macmillan', 1894, '9780141325293', 'Petualangan seorang anak di hutan.', [20, 2]],
            ['Alice’s Adventures in Wonderland', 'Lewis Carroll', 'Macmillan', 1865, '9780141321073', 'Petualangan Alice dalam dunia penuh keajaiban.', [20, 5, 2]],
            ['Peter Pan', 'J.M. Barrie', 'Hodder & Stoughton', 1911, '9780141322570', 'Petualangan anak-anak di Negeri Neverland.', [20, 2, 5]],

            ['Dracula', 'Bram Stoker', 'Archibald Constable', 1897, '9780141439846', 'Novel klasik tentang legenda vampir.', [6, 9]],
            ['Frankenstein', 'Mary Shelley', 'Lackington', 1818, '9780141439471', 'Kisah klasik tentang eksperimen dan kehidupan.', [6, 10, 5]],
            ['The Shining', 'Stephen King', 'Doubleday', 1977, '9780307743657', 'Novel horor tentang sebuah hotel terpencil.', [6, 9]],
            ['It', 'Stephen King', 'Viking', 1986, '9781501142970', 'Kisah horor tentang misteri sebuah kota.', [6, 9]],
            ['The Hunger Games', 'Suzanne Collins', 'Scholastic Press', 2008, '9780439023481', 'Novel petualangan dalam dunia masa depan.', [2, 10, 9]],
            ['Divergent', 'Veronica Roth', 'Katherine Tegen Books', 2011, '9780062024039', 'Kisah fiksi ilmiah tentang masyarakat masa depan.', [10, 2, 8]],
            ['The Maze Runner', 'James Dashner', 'Delacorte Press', 2009, '9780385737951', 'Petualangan sekelompok remaja dalam labirin misterius.', [2, 10, 9]],
            ['The Fault in Our Stars', 'John Green', 'Dutton Books', 2012, '9780525478812', 'Kisah hubungan dan kehidupan dua remaja.', [8, 4]],
            ['Looking for Alaska', 'John Green', 'Dutton Books', 2005, '9780525475064', 'Kisah persahabatan dan pencarian makna hidup.', [4, 8]],
            ['Paper Towns', 'John Green', 'Dutton Books', 2008, '9780525478188', 'Petualangan mencari seseorang yang menghilang.', [2, 7, 8]],
        ];

        // ID genre bawaan seeder dipetakan ke nama genre.
        $daftarGenre = [
            1  => 'Action',
            2  => 'Adventure',
            3  => 'Comedy',
            4  => 'Drama',
            5  => 'Fantasy',
            6  => 'Horror',
            7  => 'Mystery',
            8  => 'Romance',
            9  => 'Thriller',
            10 => 'Science Fiction',
            11 => 'Crime',
            12 => 'Historical Fiction',
            13 => 'Biography',
            14 => 'History',
            15 => 'Education',
            16 => 'Psychology',
            17 => 'Philosophy',
            18 => 'Technology',
            19 => 'Self Development',
            20 => 'Children',
        ];

        if (!$db->tableExists('buku_kategori')) {
            echo "Gagal: tabel buku_kategori belum tersedia.\n";
            return;
        }

        // Ambil seluruh genre dari database.
        $genreDatabase = [];

        $semuaGenre = $db->table('kategori')->get()->getResultArray();

        foreach ($semuaGenre as $genre) {
            $genreDatabase[$genre['nama_kategori']] = (int) $genre['id'];
        }

        $jumlahBaru = 0;
        $jumlahDilewati = 0;

        $db->transBegin();

        try {
            foreach ($daftarBuku as $data) {
                [$judul, $penulis, $penerbit, $tahun, $isbn, $deskripsi, $genreIds] = $data;

                // Cek ISBN hanya jika ISBN tidak kosong.
                if ($isbn !== null && $isbn !== '') {
                    $sudahAda = $db->table('buku')
                        ->where('isbn', $isbn)
                        ->countAllResults();

                    if ($sudahAda > 0) {
                        $jumlahDilewati++;
                        continue;
                    }
                }

                // Ubah ID genre seeder menjadi ID database.
                $genreValid = [];

                foreach ($genreIds as $genreId) {
                    $namaGenre = $daftarGenre[$genreId] ?? null;

                    if ($namaGenre !== null && isset($genreDatabase[$namaGenre])) {
                        $genreValid[] = $genreDatabase[$namaGenre];
                    }
                }

                $genreValid = array_values(array_unique($genreValid));

                if (empty($genreValid)) {
                    throw new \RuntimeException(
                        "Genre tidak ditemukan untuk buku: {$judul}"
                    );
                }

                $stok = rand(5, 20);

                $db->table('buku')->insert([
                    'kategori_id'   => $genreValid[0],
                    'judul'         => $judul,
                    'penulis'       => $penulis,
                    'penerbit'      => $penerbit,
                    'tahun_terbit'  => $tahun,
                    'isbn'          => $isbn,
                    'stok_total'    => $stok,
                    'stok_tersedia' => $stok,
                    'deskripsi'     => $deskripsi,
                    'gambar'        => null,
                    'created_at'    => date('Y-m-d H:i:s'),
                ]);

                if ($db->affectedRows() < 1) {
                    throw new \RuntimeException(
                        "Gagal menyimpan buku: {$judul}"
                    );
                }

                $bukuId = $db->insertID();

                // Simpan relasi buku dengan semua genre.
                foreach ($genreValid as $genreId) {
                    $db->table('buku_kategori')->insert([
                        'buku_id'     => $bukuId,
                        'kategori_id' => $genreId,
                    ]);
                }

                $jumlahBaru++;
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaksi database gagal.');
            }

            $db->transCommit();

            echo "Seeder berhasil dijalankan.\n";
            echo "{$jumlahBaru} buku baru berhasil ditambahkan.\n";
            echo "{$jumlahDilewati} buku dilewati karena ISBN sudah tersedia.\n";

        } catch (\Throwable $e) {
            $db->transRollback();

            echo "Seeder gagal: " . $e->getMessage() . "\n";
        }
    }
}

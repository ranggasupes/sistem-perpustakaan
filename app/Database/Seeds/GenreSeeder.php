<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class GenreSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nama_kategori' => 'Action',
                'deskripsi' => 'Buku dengan cerita penuh aksi dan konflik.'
            ],
            [
                'nama_kategori' => 'Adventure',
                'deskripsi' => 'Buku dengan cerita petualangan dan perjalanan.'
            ],
            [
                'nama_kategori' => 'Comedy',
                'deskripsi' => 'Buku dengan cerita humor dan menghibur.'
            ],
            [
                'nama_kategori' => 'Drama',
                'deskripsi' => 'Buku dengan cerita kehidupan dan konflik emosional.'
            ],
            [
                'nama_kategori' => 'Fantasy',
                'deskripsi' => 'Buku dengan dunia imajinatif dan unsur fantasi.'
            ],
            [
                'nama_kategori' => 'Horror',
                'deskripsi' => 'Buku dengan cerita horor dan menegangkan.'
            ],
            [
                'nama_kategori' => 'Mystery',
                'deskripsi' => 'Buku dengan cerita misteri dan teka-teki.'
            ],
            [
                'nama_kategori' => 'Romance',
                'deskripsi' => 'Buku dengan cerita percintaan dan hubungan.'
            ],
            [
                'nama_kategori' => 'Thriller',
                'deskripsi' => 'Buku dengan cerita penuh ketegangan dan kejutan.'
            ],
            [
                'nama_kategori' => 'Science Fiction',
                'deskripsi' => 'Buku dengan tema sains dan teknologi futuristik.'
            ],
            [
                'nama_kategori' => 'Crime',
                'deskripsi' => 'Buku dengan cerita kejahatan dan investigasi.'
            ],
            [
                'nama_kategori' => 'Historical Fiction',
                'deskripsi' => 'Buku fiksi yang mengambil latar peristiwa sejarah.'
            ],
            [
                'nama_kategori' => 'Biography',
                'deskripsi' => 'Buku yang menceritakan perjalanan hidup seseorang.'
            ],
            [
                'nama_kategori' => 'History',
                'deskripsi' => 'Buku yang membahas peristiwa dan perkembangan sejarah.'
            ],
            [
                'nama_kategori' => 'Education',
                'deskripsi' => 'Buku untuk pembelajaran dan pengembangan pengetahuan.'
            ],
            [
                'nama_kategori' => 'Psychology',
                'deskripsi' => 'Buku yang membahas perilaku dan pikiran manusia.'
            ],
            [
                'nama_kategori' => 'Philosophy',
                'deskripsi' => 'Buku yang membahas pemikiran dan pertanyaan filosofis.'
            ],
            [
                'nama_kategori' => 'Technology',
                'deskripsi' => 'Buku yang membahas teknologi dan perkembangannya.'
            ],
            [
                'nama_kategori' => 'Self Development',
                'deskripsi' => 'Buku tentang pengembangan diri dan keterampilan pribadi.'
            ],
            [
                'nama_kategori' => 'Children',
                'deskripsi' => 'Buku bacaan yang ditujukan untuk anak-anak.'
            ],
        ];

        $kategoriBuilder = $this->db->table('kategori');

        foreach ($data as $genre) {
            $sudahAda = $kategoriBuilder
                ->where('nama_kategori', $genre['nama_kategori'])
                ->countAllResults();

            if ($sudahAda === 0) {
                $this->db->table('kategori')->insert($genre);
            }
        }

        echo "20 genre berhasil disiapkan.\n";
    }
}

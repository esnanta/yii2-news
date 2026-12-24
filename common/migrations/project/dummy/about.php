<?php

return [
    'about' => [
        'title' => 'Tentang Kami',
        'body' => <<<'HTML'
<h2>Profil Institusi</h2>
<p>Pusat Layanan Warga Arunika adalah institusi fiktif yang menggambarkan bagaimana sebuah pusat informasi publik dapat mendampingi warga. Contoh kegiatannya mencakup konsultasi berkas, kelas literasi, dan pertemuan komunitas.</p>
{profile}
<h2>Sejarah Singkat</h2>
<p>Dalam skenario ini, Arunika berawal dari meja informasi yang dikelola relawan. Ketika kunjungan meningkat, tim membentuk jadwal layanan, menyusun panduan tertulis, dan membuka ruang belajar bersama.</p>
<h2>Visi dan Misi</h2>
<p>Mewujudkan pelayanan publik yang profesional, transparan, dan inovatif.</p>
<ul>
<li>Menyediakan informasi yang jelas dan mudah diakses.</li>
<li>Mendampingi warga dalam memahami prosedur layanan.</li>
<li>Meninjau masukan masyarakat dan menguji perbaikan secara berkala.</li>
</ul>
<h2>Tugas dan Fungsi</h2>
<p>Tim merencanakan kegiatan, mengoordinasikan pelaksanaan, melayani kebutuhan informasi, mengelola dokumen publik, dan mengevaluasi hasil layanan.</p>
<h2>Kegiatan Institusi</h2>
<div class="row">
<div class="col-md-6">{workshop}<p>Kelas warga memperagakan cara menyiapkan berkas dan menggunakan layanan digital.</p></div>
<div class="col-md-6">{forum}<p>Forum warga menghimpun masukan tentang fasilitas dan akses informasi.</p></div>
</div>
<h2>Komitmen Pelayanan</h2>
<p>Tim bekerja dengan integritas, menjaga profesionalisme, dan mencatat tindak lanjut secara akuntabel agar warga dapat menilai hasil layanan.</p>
HTML,
        'images' => [
            '{profile}' => ['news-825x525.jpg', 'Ilustrasi suasana kegiatan institusi'],
            '{workshop}' => ['news-450x350-2.jpg', 'Bahan bacaan dan perangkat untuk kelas warga'],
            '{forum}' => ['news-350x223-4.jpg', 'Peserta berdiskusi di ruang pertemuan'],
        ],
    ],
    'Kami' => [
        'title' => 'Tentang Kami',
        'body' => <<<'HTML'
<h2>Profil Institusi</h2>
<p>Pusat Layanan Warga Arunika adalah institusi fiktif yang membantu warga memahami prosedur pelayanan, menemukan informasi publik, dan mempersiapkan dokumen untuk konsultasi.</p>
{profile}
<h2>Kegiatan Kami</h2>
<p>Tim menyelenggarakan kelas literasi, membuka meja konsultasi, dan mengadakan forum untuk menghimpun masukan tentang akses layanan. Hasil forum menjadi bahan evaluasi dan perbaikan layanan berikutnya.</p>
{forum}
HTML,
        'images' => [
            '{profile}' => ['news-825x525.jpg', 'Ilustrasi meja kerja layanan informasi'],
            '{forum}' => ['news-350x223-4.jpg', 'Ilustrasi diskusi forum warga'],
        ],
    ],
    'kontak' => [
        'title' => 'Kontak Kami',
        'body' => <<<'HTML'
<h2>Meja Informasi Arunika</h2>
<p>Hubungi meja informasi untuk pertanyaan mengenai jadwal konsultasi, persyaratan administrasi, atau kegiatan warga.</p>
<ul>
<li>Email contoh: <a href="mailto:layanan.arunika@example.org">layanan.arunika@example.org</a></li>
<li>Jam layanan contoh: Senin–Jumat, 08.00–16.00 WIB.</li>
</ul>
<p>Alamat email dan jadwal di atas merupakan contoh untuk profil institusi fiktif.</p>
HTML,
    ],
];

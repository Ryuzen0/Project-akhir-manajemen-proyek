<?php

return [
    'announcement' => [
        'is_active' => true,
        'badge' => 'Info Jamaah',
        'title' => 'Program donasi dan agenda masjid kini lebih mudah dipantau.',
        'text' => 'Admin dapat mengubah pengumuman ini dari panel pengaturan website untuk menginformasikan kajian khusus, donasi darurat, atau agenda besar lainnya.',
        'link_label' => 'Lihat halaman donasi',
        'link_url' => '/donasi',
    ],

    'whatsapp_number' => '0815-8232-202',
    'contact_person_name' => 'Rizky Kurniawan',
    'contact_email' => 'masjidalhijrah.rw052@gmail.com',

    'qris' => [
        'title' => 'Donasi cepat via QRIS',
        'note' => 'Unggah gambar QRIS resmi masjid dari panel admin agar jamaah dapat berdonasi lebih cepat dari HP.',
    ],

    'routine_schedules' => [
        [
            'title' => 'Sholat Jumat Berjamaah',
            'schedule' => 'Setiap Jumat • 12.00 - 13.00',
            'color' => '#1F7A63',
            'description' => 'Khutbah dan sholat Jumat berjamaah untuk seluruh jamaah sekitar masjid.',
        ],
        [
            'title' => 'Sholat 5 Waktu Berjamaah',
            'schedule' => 'Setiap hari • Menyesuaikan waktu adzan',
            'color' => '#1F7A63',
            'description' => 'Sholat berjamaah lima waktu sebagai agenda utama masjid setiap hari.',
        ],
        [
            'title' => "Tadarrus Al Qur'an Pagi (Bapak2)",
            'schedule' => 'Setiap hari • 05.00 - 05.30',
            'color' => '#d97706',
            'description' => 'Tadarus pagi bersama jamaah bapak-bapak setelah Subuh.',
        ],
        [
            'title' => "Tahsin Al Qur'an Ibu2",
            'schedule' => 'Setiap Selasa & Kamis • 10.00 - 11.30',
            'color' => '#d97706',
            'description' => 'Belajar tahsin dan memperbaiki bacaan Al-Qur\'an untuk jamaah ibu-ibu.',
        ],
        [
            'title' => 'Shubuh Berjamaah & Silaturahim',
            'schedule' => 'Setiap Sabtu • 06.00 - 07.00',
            'color' => '#1F7A63',
            'description' => 'Mempererat ukhuwah setelah sholat Subuh berjamaah setiap akhir pekan.',
        ],
        [
            'title' => 'Pembacaan Surat Yasin & Tahlil',
            'schedule' => 'Setiap Jumat • 20.00 - 21.00',
            'color' => '#d97706',
            'description' => 'Agenda rutin malam Jumat untuk jamaah dan warga sekitar.',
        ],
        [
            'title' => 'Kajian Muslimat',
            'schedule' => 'Setiap Sabtu • 16.00 - 17.30',
            'color' => '#d97706',
            'description' => 'Kajian khusus muslimat dengan materi keislaman praktis dan relevan.',
        ],
    ],

    'faq_items' => [
        [
            'question' => 'Bagaimana cara berdonasi lewat website?',
            'answer' => 'Pilih program donasi yang aktif, transfer ke rekening atau QRIS resmi masjid, lalu kirim konfirmasi melalui form donasi.',
        ],
        [
            'question' => 'Apakah donasi saya langsung masuk ke progress program?',
            'answer' => 'Progress program akan bertambah setelah admin memverifikasi transaksi donasi Anda di panel admin.',
        ],
        [
            'question' => 'Apakah saya bisa melihat status donasi yang sudah dikirim?',
            'answer' => 'Ya. Setelah mengirim konfirmasi, Anda akan mendapatkan kode transaksi yang bisa dipakai untuk mengecek status verifikasi donasi.',
        ],
        [
            'question' => 'Siapa yang mengunggah foto kegiatan?',
            'answer' => 'Foto dokumentasi kegiatan hanya bisa diunggah oleh admin masjid agar informasi publik tetap terjaga dan valid.',
        ],
        [
            'question' => 'Kenapa ada kegiatan yang statusnya tidak terlaksana?',
            'answer' => 'Status tersebut ditampilkan agar jamaah tetap mendapat informasi yang jujur dan terbaru dari admin mengenai perubahan pelaksanaan kegiatan.',
        ],
        [
            'question' => 'Bagaimana jika saya ingin bertanya langsung ke admin?',
            'answer' => 'Anda bisa memakai tombol WhatsApp pengurus atau halaman kontak untuk mengirim pertanyaan, masukan, maupun permintaan informasi tambahan.',
        ],
    ],
];

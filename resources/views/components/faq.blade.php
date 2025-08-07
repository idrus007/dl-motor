<div class="w-full max-w-7xl mx-auto h-full flex flex-col gap-8 items-center justify-center sm:mt-0 px-4 md:px-8 lg:px-16 py-16">
    <div class="mx-auto flex w-full max-w-xl flex-col items-center justify-center text-center">
        <h2 class="text-3xl font-semibold text-gray-700">Pertanyaan Yang Sering Diajukan</h2>
        <p class="pt-3 text-base md:text-lg text-gray-500">
            Temukan jawaban atas pertanyaan yang sering diajukan oleh pengguna.
        </p>
    </div>

    @php
        $faqList = [
            [
                'icon' => '<i class="fa-solid fa-motorcycle text-white text-2xl"></i>',
                'question' => 'Bagaimana cara memesan motor?',
                'answer' => 'Anda dapat memesan melalui website kami dengan memilih motor yang tersedia, mengisi formulir pemesanan, dan melengkapi dokumen yang diminta. Setelah itu, Anda tinggal menunggu konfirmasi dari pihak kami melalui WhatsApp atau email untuk melanjutkan ke tahap pembayaran atau pengambilan unit.'
            ],
            [
                'icon' => '<i class="fa-solid fa-id-card text-white text-2xl"></i>',
                'question' => 'Apa dokumen yang dibutuhkan?',
                'answer' => 'Anda diwajibkan mengunggah foto KTP dan SIM yang masih berlaku. Pastikan dokumen terlihat jelas dan sesuai dengan identitas Anda untuk menghindari penolakan dari sistem kami. Proses verifikasi akan berjalan lebih cepat jika data lengkap.'
            ],
            [
                'icon' => '<i class="fa-solid fa-wallet text-white text-2xl"></i>',
                'question' => 'Apa saja metode pembayaran yang tersedia?',
                'answer' => 'Kami menyediakan berbagai metode pembayaran untuk memudahkan Anda, termasuk transfer bank (BCA, Mandiri, BNI, BRI), e-wallet seperti OVO, DANA, dan GoPay, serta opsi pembayaran tunai saat pengambilan motor di lokasi kami.'
            ],
            [
                'icon' => '<i class="fa-solid fa-shield-halved text-white text-2xl"></i>',
                'question' => 'Apakah data saya aman?',
                'answer' => 'Keamanan data Anda adalah prioritas kami. Kami menggunakan enkripsi dan sistem keamanan berlapis untuk memastikan informasi pribadi Anda tidak disalahgunakan dan hanya digunakan untuk keperluan transaksi serta administrasi internal.'
            ],
            [
                'icon' => '<i class="fa-solid fa-clock text-white text-2xl"></i>',
                'question' => 'Berapa lama waktu sewa minimal?',
                'answer' => 'Waktu sewa minimal adalah 1 hari. Namun, Anda dapat memperpanjang masa sewa sesuai kebutuhan. Jika ingin menyewa dalam jangka panjang, hubungi admin kami untuk mendapatkan penawaran harga khusus.'
            ],
            [
                'icon' => '<i class="fa-solid fa-clock text-white text-2xl"></i>',
                'question' => 'Kapan saya bisa mengambil motor?',
                'answer' => 'Setelah proses verifikasi dokumen dan pembayaran selesai, Anda dapat mengambil motor sesuai tanggal yang Anda pilih pada saat pemesanan. Pastikan membawa identitas yang sesuai dengan data yang Anda kirimkan sebelumnya.'
            ],
            [
                'icon' => '<i class="fa-solid fa-phone text-white text-2xl"></i>',
                'question' => 'Bagaimana jika saya butuh bantuan?',
                'answer' => 'Kami menyediakan layanan pelanggan yang siap membantu melalui WhatsApp atau email. Anda juga bisa melihat halaman bantuan kami untuk solusi cepat atas pertanyaan umum terkait penyewaan motor.'
            ],
            [
                'icon' => '<i class="fa-solid fa-file-invoice text-white text-2xl"></i>',
                'question' => 'Apakah saya mendapatkan struk penyewaan?',
                'answer' => 'Ya, setiap penyewa akan menerima struk digital sebagai bukti transaksi. Struk ini akan menampilkan detail lengkap seperti nama penyewa, unit motor, durasi sewa, tanggal mulai dan selesai, metode pembayaran, serta total biaya.'
            ]
        ];
    @endphp

    <div class="w-full max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-10 mt-10 px-4">
        @foreach ($faqList as $faq)
            <div class="flex items-start gap-4">
                <div class="flex items-center justify-center w-14 h-14 bg-[#49BBBD] rounded-lg shadow-lg">
                    {!! $faq['icon'] !!}
                </div>
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-gray-700">{{ $faq['question'] }}</h3>
                    <p class="text-sm text-gray-500">{{ $faq['answer'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>
<div class="w-full max-w-7xl mx-auto h-full flex flex-col gap-8 items-center justify-center px-6 md:px-8 py-16">
    <div class="w-full flex flex-col gap-1 text-start">
        <h2 class="text-3xl font-semibold text-gray-700">Apa Kata Pelanggan Kami</h2>
        <p class="text-gray-500">Testimoni dari pelanggan yang telah menggunakan layanan kami.</p>
    </div>

    @php
        $testimonials = [
            [
                'name' => 'Rizky Maulana',
                'photo' => asset('images/testimoni/rizky.jpg'),
                'quote' => 'Pelayanan sangat ramah dan motor dalam kondisi prima. Proses penyewaan cepat dan mudah. Saya pasti akan sewa lagi!',
                'rating' => 5,
            ],
            [
                'name' => 'Indah Permatasari',
                'photo' => asset('images/testimoni/indah.jpg'),
                'quote' => 'Motor bersih, lengkap dengan helm dan jas hujan. Cocok buat kebutuhan wisata di Jakarta. Recommended banget!',
                'rating' => 4,
            ],
            [
                'name' => 'Budi Santoso',
                'photo' => asset('images/testimoni/budi.jpg'),
                'quote' => 'Harga terjangkau dan banyak pilihan motor baru. Admin fast response, sangat membantu saat pemesanan.',
                'rating' => 5,
            ],
            [
                'name' => 'Siti Aminah',
                'photo' => asset('images/testimoni/siti.jpg'),
                'quote' => 'Awalnya ragu, tapi ternyata sangat profesional. Dokumen mudah, motor dikirim ke lokasi saya. Sangat puas!',
                'rating' => 5,
            ],
            [
                'name' => 'Dewi Lestari',
                'photo' => asset('images/testimoni/dewi.jpg'),
                'quote' => 'Website-nya mudah dipakai, prosesnya cepat. Saya suka karena tidak perlu antri seperti rental biasa.',
                'rating' => 4,
            ],
            [
                'name' => 'Andi Pratama',
                'photo' => asset('images/testimoni/andi.jpg'),
                'quote' => 'Saya menyewa untuk keperluan kerja lapangan. Motornya irit dan perawatan terjaga. Terima kasih!',
                'rating' => 5,
            ],
        ];
    @endphp 

    <div class="grid gap-8 md:grid-cols-3">
        @foreach ($testimonials as $item)
            <div class="bg-white border border-gray-200 rounded-xl hover:transform hover:scale-105 hover:shadow-md transition-all duration-300 p-6 flex flex-col items-center text-start">               
                <div class="w-full flex items-center gap-4">
                    <i class="fa-solid fa-quote-right text-3xl text-gray-400"></i>
                    <div class="flex flex-col items-start text-start">
                        <h3 class="text-lg font-semibold text-gray-700">{{ $item['name'] }}</h3>
                        <div class="flex items-center justify-center gap-1 text-yellow-400">
                            @for ($i = 1; $i <= 5; $i++)
                            <i class="fa{{ $i <= $item['rating'] ? 's' : 'r' }} fa-star text-xs"></i>
                            @endfor
                        </div>
                    </div>
                </div>
                <p class="text-sm text-gray-600 font-light mt-4">{{ $item['quote'] }}</p>
            </div>
        @endforeach
    </div>
</div>
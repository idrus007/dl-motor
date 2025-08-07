<div class="w-full max-w-7xl mx-auto h-full flex flex-col gap-8 items-center justify-center sm:mt-0 px-4 md:px-8 lg:px-16 py-16">
    <div class="mx-auto flex w-full max-w-xl flex-col gap-1 items-center justify-center text-center">
        <h2 class="text-3xl font-semibold text-gray-700">Daftar Motor</h2>
        <p class="text-base md:text-lg text-gray-500">
            Kami menyediakan berbagai pilihan motor terbaru dengan harga sewa terjangkau.
        </p>
    </div>

    <div class="relative w-full flex items-center gap-4 justify-center">    
        <button
            id="prevBtn"
            class="flex items-center justify-center bg-white shadow-md p-3 rounded-full hover:scale-110 transition-transform duration-300 cursor-pointer"
            >
            <i class="fa-solid fa-arrow-left text-gray-700"></i>
        </button>  
        
        <div id="motorCarousel" class="overflow-x-auto scroll-smooth w-full">
            <div class="flex gap-4 w-max p-6">
                @for ($i = 1; $i <= 8; $i++)
                    <div class="bg-white border border-gray-200 rounded-xl overflow-hidden hover:-translate-y-3 hover:shadow-md transition-transform duration-300 min-w-[250px] sm:min-w-[220px]">
                        <div class="relative overflow-hidden h-40 p-4">
                            <img src="{{ asset('images/gambar-motor/aerox-kuning.png') }}" alt="Motor {{ $i }}" class="w-full h-full object-contain">
                        </div>
                        <div class="flex flex-col items-center text-center p-4">
                            <h3 class="text-lg font-semibold text-gray-800">Motor {{ $i }}</h3>
                            <p class="text-sm text-gray-600">Rp{{ 80000 + ($i * 1000) }} /hari</p>
                        </div>
                    </div>
                @endfor
            </div>
        </div>
                
        <button
            id="nextBtn"
            class="flex items-center justify-center bg-white shadow-md p-3 rounded-full hover:scale-110 transition-transform duration-300 cursor-pointer"
            >
            <i class="fa-solid fa-arrow-right text-gray-700"></i>
        </button>    
    </div>

    <div>
        <a href="{{ route('list-motor') }}" class="inline-block px-6 py-3 bg-[#49BBBD] text-white rounded-lg hover:bg-[#3ca9aa] transition shadow-lg text-sm font-medium">Lihat Semua Motor</a>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const carousel = document.getElementById('motorCarousel');
        const nextBtn = document.getElementById('nextBtn');
        const prevBtn = document.getElementById('prevBtn');

        nextBtn.addEventListener('click', () => {
            carousel.scrollBy({ left: 300, behavior: 'smooth' });
        });

        prevBtn.addEventListener('click', () => {
            carousel.scrollBy({ left: -300, behavior: 'smooth' });
        });
    });
</script>
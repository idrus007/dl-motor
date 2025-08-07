<div
    {{-- id="hero-section" --}}
    class="w-full h-full md:h-screen flex items-center mt-18 md:mt-0 px-4 md:px-8 lg:px-16
          "
>
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-10">        
        <div class="w-full md:w-1/2 text-left">
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-700 leading-tight mb-2">
                Solusi Transportasi Praktis            
            </h1>
            <p class="text-gray-500 text-base md:text-lg mb-6">
                Sewa motor dengan mudah, aman, dan terpercaya. Cocok untuk kebutuhan harian, liburan, atau perjalanan bisnis Anda.
            </p>
            <a
               class="inline-block px-6 py-3 bg-[#49BBBD] text-white rounded-lg hover:bg-[#3ca9aa] transition-all duration-300 shadow-lg hover:-translate-y-1">
                Lihat Selengkapnya
            </a>            
        </div>         
        <div class="w-full md:w-1/2">
            <img 
                src="{{ asset('images/gambar-motor/vario-silver.png') }}" 
                alt="Hero Image" 
                class="w-full h-auto object-cover"
            >
        </div>
    </div>
</div>

{{-- <script>
    window.addEventListener('DOMContentLoaded', () => {        
        const header = document.getElementById('main-header');
        requestAnimationFrame(() => {
            header.classList.remove('opacity-0', '-translate-y-5');
            header.classList.add('opacity-100', 'translate-y-0');
        });
        
        const hero = document.getElementById('hero-section');
        setTimeout(() => {
            hero.classList.remove('opacity-0', 'translate-y-8');
            hero.classList.add('opacity-100', 'translate-y-0');
        }, 100); 
    });
</script> --}}
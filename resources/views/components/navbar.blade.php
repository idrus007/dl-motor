<header
    {{-- id="main-header" --}}
    class="w-full fixed top-0 left-0 z-50 bg-white border-b border-gray-200 px-4 md:px-8 lg:px-16 py-4 
            transition-all duration-700 ease-out"
>
    <nav class="flex w-full max-w-7xl mx-auto items-center justify-between gap-4">    
        <a href="/" class="text-2xl font-extrabold text-[#49BBBD] hover:text-[#3ca9aa] transition duration-300">
            DL Motor
        </a>    

        <div class="hidden items-center gap-4 text-md md:flex text-gray-700">
            <a href="/" class="hover:text-[#49BBBD] transition">Beranda</a>
            <a href="{{ route('list-motor') }}" class="hover:text-[#49BBBD] transition">Daftar Motor</a>
            <a href="#tentang" class="hover:text-[#49BBBD] transition">Tentang Kami</a>
            <a href="#syarat-dan-ketentuan" class="hover:text-[#49BBBD] transition">Syarat dan Ketentuan</a>
        </div>    

        <div class="md:hidden">        
            <button>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </nav>
</header>

{{-- <script>
    window.addEventListener('DOMContentLoaded', () => {
        const header = document.getElementById('main-header');
        requestAnimationFrame(() => {
            header.classList.remove('opacity-0', '-translate-y-5');
            header.classList.add('opacity-100', 'translate-y-0');
        });
    });
</script> --}}

{{-- <header class="w-full fixed top-0 left-0 z-50 bg-white px-4 md:px-8 lg:px-16 py-4">
    <nav    
        class="flex w-full max-w-7xl mx-auto items-center justify-between gap-4"
    >    
        <a href="/" class="text-xl font-extrabold text-gray-600 hover:text-[#49BBBD] transition duration-300">
            Website Kami
        </a>    

        <div class="hidden items-center gap-4 text-md md:flex text-gray-500">
            <a href="#beranda" class="hover:text-[#49BBBD]">Beranda</a>
            <a href="#tentang" class="hover:text-[#49BBBD]">Tentang Kami</a>
            <a href="#daftar-motor" class="hover:text-[#49BBBD]">Daftar Motor</a>
            <a href="#syarat-dan-ketentuan" class="hover:text-[#49BBBD]">Syarat dan Ketentuan</a>
            <a href="#kontak" class="hover:text-[#49BBBD]">Kontak</a>
        </div>    

        <div class="md:hidden">        
            <button>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </nav>
</header>     --}}

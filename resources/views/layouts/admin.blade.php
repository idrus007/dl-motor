<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ config('app.name') }}@hasSection('title') | @yield('title')@endif</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 flex min-h-screen">
    <aside class="fixed top-0 left-0 h-full bg-[#49BBBD] w-60 p-4 text-gray-600 hidden md:flex flex-col justify-between">
        <div class="w-full flex flex-col gap-4">
            <a class="w-full text-gray-200 text-xl font-bold">    
                SugarOTORent
            </a>
            <nav class="flex flex-col gap-2 text-white/70">
                <a href="{{ route('dashboard') }}"
                   class="py-2 px-4 text-sm {{ request()->routeIs('dashboard') ? 'bg-[#3ca9aa] text-white rounded' : 'hover:bg-[#3ca9aa] rounded' }}">
                    <i class="fa-solid fa-house"></i>
                    <span class="ml-2 font-medium">Dashboard</span>
                </a>
                <a href="{{ route('motor.index') }}"
                   class="py-2 px-4 text-sm {{ request()->routeIs('motor.*') ? 'bg-[#3ca9aa] text-white rounded' : 'hover:bg-[#3ca9aa] rounded' }}">
                    <i class="fa-solid fa-motorcycle"></i>
                    <span class="ml-2 font-medium">Data Motor</span>
                </a>
                <a href="{{ route('sewa.index') }}"
                   class="py-2 px-4 text-sm {{ request()->routeIs('sewa.*') ? 'bg-[#3ca9aa] text-white rounded' : 'hover:bg-[#3ca9aa] rounded' }}">
                    <i class="fa-solid fa-credit-card"></i>
                    <span class="ml-2 font-medium">Data Sewa</span>
                </a>
            </nav>
        </div>
    </aside>
    <main class="flex-1 flex flex-col gap-4 ml-0 md:ml-60 p-4">        
        <header class="flex items-center justify-end">            
            @auth
            <div class="relative inline-block" id="popoverContainer">            
                <div id="popoverTrigger" class="flex items-center justify-center gap-2 cursor-pointer select-none">                    
                    <div class="flex flex-col items-start justify-center">
                        <p class="text-gray-600 font-medium text-sm">{{ auth()->user()->name }}</p>                        
                    </div>
    
                    <div class="text-gray-500">
                        <i class="fa-solid fa-chevron-down text-xs"></i>
                    </div>
                </div>
                        
                <div id="popoverContent"
                     class="absolute right-0 top-10 w-48 bg-white border border-gray-200 rounded-md shadow-lg p-4 hidden z-50 text-sm text-gray-700">                                
                    <a class="block hover:underline text-gray-600 mb-2">Edit Profile</a>
                    <a href="{{ route('logout') }}" class="block text-red-500 hover:underline text-sm">Logout</a>
                </div>
            </div>
            @endauth        
        </header>
        @yield('content')        
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const trigger = document.getElementById('popoverTrigger');
            const popover = document.getElementById('popoverContent');
            const container = document.getElementById('popoverContainer');
    
            trigger.addEventListener('click', function (e) {
                e.stopPropagation(); 
                popover.classList.toggle('hidden');
            });
    
            document.addEventListener('click', function (e) {
                if (!container.contains(e.target)) {
                    popover.classList.add('hidden');
                }
            });
        });
    </script>
</body>
</html>
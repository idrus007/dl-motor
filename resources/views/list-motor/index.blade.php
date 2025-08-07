@extends('layouts.app')

@section('title', 'List Motor')

@section('content')

@include('components.navbar')

<div class="w-full h-full flex flex-col gap-4 items-center px-4 md:px-8 lg:px-16 py-16 pt-20">
    <div class="w-full grid grid-cols-2 gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-600">List Motor</h2>
            <p class="text-gray-500 text-sm hidden md:block">Temukan motor yang sesuai dengan kebutuhan Anda.</p>
        </div>
    
        <form method="GET" action="{{ route('list-motor') }}" class="w-full flex items-center justify-end">
            <div class="relative w-full max-w-md">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                    <i class="fas fa-search"></i>
                </span>
                <input type="text" name="search" placeholder="Cari motor..." value="{{ request('search') }}"
                    class="w-full pl-10 border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-[#49BBBD]">
            </div>
        </form>
    </div>

    <div class="w-full grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4">                
        @foreach ($motors as $motor)
            <a href="{{ route('list-motor.show', $motor->id) }}" class="block">
                <div class="bg-white border border-gray-200 rounded-xl overflow-hidden hover:-translate-y-3 hover:shadow-md transition-transform duration-300">
                    <div class="relative overflow-hidden h-40 p-4">
                        <img src="{{ asset('storage/' . $motor->photo) }}" alt="{{ $motor->merk }} {{ $motor->model }}" class="w-full h-full object-contain">
                    </div>
                    <div class="flex flex-col items-center text-center p-4">
                        <h3 class="text-lg font-semibold text-gray-800">{{ $motor->merk }} {{ $motor->model }}</h3>
                        <p class="text-sm text-gray-600">Rp{{ number_format($motor->harga, 0, ',', '.') }} / hari</p>
                    </div>
                </div>
            </a>
        @endforeach
    </div>

    <div class="w-full flex items-center justify-between">
        <div class="text-sm text-gray-600">
            Menampilkan {{ $motors->count() }} dari {{ $motors->total() }} motor
        </div>
    
        <ul class="flex justify-center gap-3 text-gray-900">            
            <li>
                @if ($motors->onFirstPage())
                    <span
                        class="grid size-8 place-content-center rounded border border-gray-200 text-gray-300 cursor-not-allowed"
                        aria-label="Previous page">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                                clip-rule="evenodd" />
                        </svg>
                    </span>
                @else
                    <a href="{{ $motors->previousPageUrl() }}"
                        class="grid size-8 place-content-center rounded border border-gray-200 transition-colors hover:bg-gray-50"
                        aria-label="Previous page">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                                clip-rule="evenodd" />
                        </svg>
                    </a>
                @endif
            </li>
    
            <li class="text-sm/8 font-medium tracking-widest">
                {{ $motors->currentPage() }} / {{ $motors->lastPage() }}
            </li>
    
            <li>
                @if ($motors->hasMorePages())
                    <a href="{{ $motors->nextPageUrl() }}"
                        class="grid size-8 place-content-center rounded border border-gray-200 transition-colors hover:bg-gray-50"
                        aria-label="Next page">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                clip-rule="evenodd" />
                        </svg>
                    </a>
                @else
                    <span
                        class="grid size-8 place-content-center rounded border border-gray-200 text-gray-300 cursor-not-allowed"
                        aria-label="Next page">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                clip-rule="evenodd" />
                        </svg>
                    </span>
                @endif
            </li>
        </ul>
    </div>
</div>    

@include('components.footer')

@endsection
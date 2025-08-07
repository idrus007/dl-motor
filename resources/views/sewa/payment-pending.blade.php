@extends('layouts.app')

@section('title', 'Pembayaran Tertunda')

@section('content')

@include('components.navbar')

<div class="flex items-center justify-center h-screen py-16 pt-20 px-4">
    <div class="w-full max-w-xl bg-white p-6 rounded-xl border border-gray-200 shadow flex flex-col items-center">
        <h1 class="text-6xl text-yellow-400 mb-4"><i class="fa-solid fa-clock"></i></h1>
        <h2 class="text-2xl font-bold text-gray-800 text-center mb-4">Pembayaran Tertunda</h2>
        
        <p class="text-gray-700 text-center mb-2">Transaksi kamu sedang diproses. Silakan cek kembali nanti atau hubungi admin.</p> 
    
        <div class="text-center mt-4">
            <a href="{{ route('list-motor') }}"
               class="bg-[#49BBBD] text-white px-6 py-2 rounded-lg hover:bg-[#3ca9aa] text-sm font-medium">
                Kembali
            </a>
        </div>
    </div>
</div>

@include('components.footer')

@endsection
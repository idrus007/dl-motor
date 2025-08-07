@extends('layouts.app')

@section('title', 'Pembayaran Berhasil')

@section('content')

@include('components.navbar')

<div class="flex items-center justify-center h-screen py-16 pt-20 px-4">
    <div class="w-full max-w-xl bg-white p-6 rounded-xl border border-gray-200 shadow flex flex-col items-center">
        <h1 class="text-6xl text-[#49BBBD] mb-4"><i class="fa-solid fa-circle-check"></i></h1>
        <h2 class="text-2xl font-bold text-gray-800 text-center mb-4">Pembayaran Berhasil</h2>
        
        <p class="text-gray-700 text-center mb-2">Terima kasih telah melakukan sewa motor di website kami.</p>
        <p class="text-gray-700 text-center mb-2">Silakan ambil unit sesuai jadwal yang telah ditentukan.</p>   
            
        <div class="mb-4">
            <a 
               class="text-sm text-[#49BBBD] underline hover:text-[#3ca9aa] transition">
               Download Struk Pembayaran
            </a>
        </div>
    
        <div class="text-center">
            <a href="{{ route('list-motor') }}"
               class="bg-[#49BBBD] text-white px-6 py-2 rounded-lg hover:bg-[#3ca9aa] text-sm font-medium">
                Kembali
            </a>
        </div>
    </div>    
</div>

@include('components.footer')

@endsection
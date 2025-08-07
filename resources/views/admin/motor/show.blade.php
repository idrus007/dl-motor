@extends('layouts.admin')

@section('title', 'Detail Motor')

@section('content')
<div class="flex flex-col gap-4 bg-white p-4 border border-gray-200 rounded-xl">
    <h2 class="text-lg text-gray-800 font-semibold">{{ $motor->merk }} {{ $motor->model }}</h2>
    <div class="flex flex-col md:flex-row items-center gap-4">
        <div class="text-center">
            <img src="{{ asset('storage/' . $motor->photo) }}" alt="{{ $motor->merk }} {{ $motor->model }}"
                class="w-72 h-72 object-contain mx-auto rounded-lg">
        </div>

        <div class="flex-1 grid grid-cols-2 md:grid-cols-3 gap-4 md:gap-6">    
            <div>
                <h3 class="font-semibold text-gray-700 text-sm mb-1">Merk</h3>
                <p class="text-gray-900">{{ $motor->merk }}</p>
            </div>
    
            <div>
                <h3 class="font-semibold text-gray-700 text-sm mb-1">Model</h3>
                <p class="text-gray-900">{{ $motor->model }}</p>
            </div>
    
            <div>
                <h3 class="font-semibold text-gray-700 text-sm mb-1">Nomor Polisi</h3>
                <p class="text-gray-900">{{ $motor->no_polisi }}</p>
            </div>
    
            <div>
                <h3 class="font-semibold text-gray-700 text-sm mb-1">Kapasitas Mesin</h3>
                <p class="text-gray-900">{{ $motor->kapasitas_mesin }}cc</p>
            </div>
    
            <div>
                <h3 class="font-semibold text-gray-700 text-sm mb-1">Warna</h3>
                <p class="text-gray-900">{{ $motor->warna }}</p>
            </div>
    
            <div>
                <h3 class="font-semibold text-gray-700 text-sm mb-1">Tahun</h3>
                <p class="text-gray-900">{{ $motor->tahun }}</p>
            </div>
    
            <div>
                <h3 class="font-semibold text-gray-700 text-sm mb-1">Harga Sewa /Hari</h3>
                <p class="text-gray-900">Rp{{ number_format($motor->harga, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-end gap-2">
        <a href="{{ route('motor.index') }}"
            class="px-4 py-2 bg-gray-300 text-sm font-medium text-gray-800 rounded hover:bg-gray-400 transition">
            Kembali
        </a>
        <a href="{{ route('motor.edit', $motor->id) }}"
            class="px-4 py-2 bg-[#49BBBD] text-white rounded text-sm font-medium hover:bg-[#3ca9aa] transition cursor-pointer">
            Edit Motor
        </a>
    </div>
</div>
@endsection

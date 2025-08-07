@extends('layouts.admin')

@section('title', 'Data Sewa Motor')

@section('content')
<div class="w-full h-full flex flex-col gap-4">
    <div class="flex flex-col bg-white rounded-xl border border-gray-200">
        <div class="flex items-center justify-between gap-4 p-4">
            <h2 class="text-lg text-gray-800 font-semibold">List Data Sewa Motor</h2> 

            <div class="flex items-center gap-2">
                <form>
                    <div class="relative max-w-md">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" name="search" placeholder="Cari transaksi..." value="{{ request('search') }}"
                            class="w-full pl-10 border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-[#49BBBD]">
                    </div>
                </form>
                
                <a
                    class="inline-flex items-center bg-[#49BBBD] hover:bg-[#3ca9aa] text-white py-2 px-4 rounded text-sm font-medium shadow transition">
                    <i class="fa-solid fa-plus"></i>
                    <span class="ml-2">Tambah Sewa Motor</span>
                </a>                
            </div>
        </div>
    
        @if (session('success'))
        <div class="p-4 mx-4 bg-green-100 border border-green-400 text-green-700 text-sm rounded">
            {{ session('success') }}
        </div>
        @endif
    
        @if (session('error'))
            <div class="p-4 mx-4 bg-red-100 border border-red-400 text-red-700 text-sm rounded">
                {{ session('error') }}
            </div>
        @endif
    
        @if ($sewas->isEmpty())
        <div class="text-sm text-gray-600 px-4 pb-4">
            Tidak ada data sewa motor yang tersedia. Silakan tambahkan data sewa motor baru.
        </div>
        @else
        <div class="relative overflow-x-auto">
            <table class="w-full text-sm text-left rtl:text-right text-gray-500">
                <thead class="text-xs text-gray-500 uppercase border-b border-gray-200">
                <tr>                
                    <th class="px-6 py-3">No. Invoice</th>
                    <th class="px-6 py-3">Nama Customer</th>
                    <th class="px-6 py-3">Motor</th>
                    <th class="px-6 py-3">Durasi</th>
                    <th class="px-6 py-3">Total Harga</th>
                    <th class="px-6 py-3">Metode Pembayaran</th>         
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sewas as $sewa)
                <tr class="border-b border-gray-200 last:border-b-0">
                    <td class="px-6 py-3">
                        {{ $sewa->invoice }}
                    </td>

                    <td class="px-6 py-3">
                        {{ $sewa->nama_customer }}
                    </td>

                    <td class="px-6 py-3">
                        {{ $sewa->motor->model }}
                    </td>

                    <td class="px-6 py-3">
                        {{ $sewa->durasi }} Hari
                    </td>

                    <td class="px-6 py-3">
                        Rp{{ number_format($sewa->total_harga, 0, ',', '.') }}
                    </td>

                    <td class="px-6 py-3">
                        @if ($sewa->metode_pembayaran === 'cash')
                            <span class="inline-block px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">
                                Tunai
                            </span>
                        @elseif ($sewa->metode_pembayaran === 'transfer')
                            <span class="inline-block px-2 py-1 text-xs font-semibold text-blue-700 bg-blue-100 rounded-full">
                                Transfer
                            </span>
                        @else
                            <span class="inline-block px-2 py-1 text-xs font-semibold text-gray-700 bg-gray-100 rounded-full">
                                {{ ucfirst($sewa->metode_pembayaran) }}
                            </span>
                        @endif
                    </td>
                    
    
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-center gap-3">
                            <a
                            class="flex items-center text-xs font-semibold hover:underline cursor-pointer">
                                <i class="fa-solid fa-pen-to-square"></i>
                                <span class="ml-1">Edit</span>
                            </a>
                            <a
                            class="flex items-center text-xs font-semibold hover:underline cursor-pointer">
                                <i class="fa-solid fa-eye"></i>
                                <span class="ml-1">Lihat</span>
                            </a>
                            <form>                               
                                <button type="submit" class="flex items-center text-xs font-semibold hover:underline cursor-pointer">
                                    <i class="fa-solid fa-trash"></i>
                                    <span class="ml-1">Hapus</span>
                                </button>
                            </form>
                        </div>
                    </td>                
                </tr>
                @endforeach
            </tbody>
            </table>
        </div>
    </div>

        <div class="flex items-center justify-between">
            <div class="text-sm text-gray-600">
                Menampilkan {{ $sewas->count() }} dari {{ $sewas->total() }} sewa
            </div>
        
            <ul class="flex justify-center gap-3 text-gray-900">            
                <li>
                    @if ($sewas->onFirstPage())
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
                        <a href="{{ $sewas->previousPageUrl() }}"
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
                    {{ $sewas->currentPage() }} / {{ $sewas->lastPage() }}
                </li>
        
                <li>
                    @if ($sewas->hasMorePages())
                        <a href="{{ $sewas->nextPageUrl() }}"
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
    @endif
</div>
@endsection

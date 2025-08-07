
@extends('layouts.app')

@section('title', 'Pembayaran Sewa Motor')

@section('content')

@include('components.navbar')

<div class="flex items-center justify-center h-screen py-16 pt-20 px-4">
    <div class="w-full max-w-xl mx-auto mt-10 p-6 bg-white rounded-lg shadow">
        <h2 class="text-2xl font-bold mb-4 text-gray-700">Pembayaran Sewa Motor</h2>        
        <div class="flex items-center gap-4 mb-4">
            <div class="relative w-32 overflow-hidden rounded-lg">
                <img src="{{ asset('storage/' . $motor->photo) }}" alt="{{ $motor->merk }} {{ $motor->model }}" class="h-full w-full object-contain">
            </div>
            <div>
                <h3 class="text-lg font-semibold text-gray-700">{{ $motor->merk }} {{ $motor->model }}</h3>
                <p class="text-sm text-gray-600">Rp{{ number_format($motor->harga, 0, ',', '.') }} / hari</p>
                <p class="text-sm text-gray-600">Durasi Sewa {{ $durasi }} hari</p>            
            </div>
        </div>

        <div class="mb-4 flex flex-col gap-2">
            <h2 class="text-lg font-semibold text-gray-700">Data Penyewa</h2>
        
            <div class="flex justify-between items-center">
                <span class="text-sm text-gray-600">Nama Penyewa</span>
                <span class="text-base font-medium text-gray-700">{{ $nama_customer }}</span>
            </div>
        
            <div class="flex justify-between items-center">
                <span class="text-sm text-gray-600">No HP</span>
                <span class="text-base font-medium text-gray-700">{{ $no_hp }}</span>
            </div>

            <div class="flex items-baseline justify-between">
                <p class="text-sm text-gray-600">Total Bayar</p>
                <p class="text-base font-medium text-gray-700">
                    Rp{{ number_format($total_harga, 0, ',', '.') }}
                </p>
            </div>
        </div>               
    
        <button id="pay-button"
                class="w-full bg-[#49BBBD] text-white py-2 rounded-lg hover:bg-[#3ca9aa] transition-colors duration-300 font-medium">
            Bayar Sekarang
        </button>
    </div>
</div>    

<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('midtrans.clientKey') }}"></script>

<script>
    document.getElementById('pay-button').addEventListener('click', function () {
        snap.pay('{{ $snap_token }}', {
            onSuccess: function(result) {
                window.location.href = '/payment/success';
            },
            onPending: function(result) {
                window.location.href = '/payment/pending';
            },
            onError: function(result) {
                alert("Gagal memproses pembayaran.");
            },
            onClose: function() {
                alert("Kamu menutup popup pembayaran.");
            }
        });
    });
</script>

@include('components.footer')

@endsection
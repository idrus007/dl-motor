@extends('layouts.app')

@section('title', 'Detail Motor')

@section('content')

@include('components.navbar')

<div class="w-full flex flex-col md:flex-row-reverse gap-4 px-4 md:px-8 lg:px-16 py-16 pt-20">
    <div class="w-full md:w-1/3 flex flex-col gap-4">        
        <div class="flex flex-col gap-4 items-center bg-white border-0 md:border md:border-gray-200 rounded-xl p-4">
            <div class="w-full text-center">
                <img src="{{ asset('storage/' . $motor->photo) }}" alt="{{ $motor->merk }} {{ $motor->model }}"
                    class="w-full h-full object-contain rounded-lg">
            </div>

            <div class="w-full flex-1 flex flex-col gap-1">
                <h2 class="text-xl font-bold text-gray-800">
                    {{ $motor->merk }} {{ $motor->model }}
                </h2>
                
                <div class="mt-0">
                    <p class="text-sm text-gray-700">
                        <span class="text-gray-500 font-medium">Warna:</span>
                        <span class="ml-1">{{ $motor->warna }}</span>
                    </p>
                
                    <p class="text-sm text-gray-700">
                        <span class="text-gray-500 font-medium">Tahun:</span>
                        <span class="ml-1">{{ $motor->tahun }}</span>
                    </p>
                
                    <p class="text-sm text-gray-700">
                        <span class="text-gray-500 font-medium">Kapasitas Mesin:</span>
                        <span class="ml-1">{{ $motor->kapasitas_mesin }} cc</span>
                    </p>
                
                    <p class="text-sm text-gray-700">
                        <span class="text-gray-500 font-medium">Mulai dari</span>
                        <span class="font-semibold">Rp{{ number_format($motor->harga, 0, ',', '.') }}</span>
                        <span class="text-sm text-gray-500">/hari</span>
                    </p>
                </div>
            </div>
            
        </div>   

        <div class="flex flex-col gap-2 bg-white border-0 md:border md:border-gray-200 rounded-xl p-4">
            <h2 class="text-xl font-bold text-gray-800">Apa yang akan kamu dapatkan?</h2>
            <p class="text-gray-600 text-sm">
                Kamu akan mendapatkan berbagai keuntungan dan layanan terbaik saat menyewa motor ini
            </p>
            <ul class="list-disc list-inside text-gray-600 text-sm">
                <li>Pelayanan pelanggan 24/7</li>
                <li>Unit dilengkapi dengan helm dan jas hujan</li>
                <li>Unit dalam kondisi prima dan terawat</li>
                <li>Pengisian bahan bakar penuh saat pengambilan</li>
                <li>Perawatan rutin sebelum dan sesudah sewa</li>
                <li>Dokumentasi lengkap sebelum dan sesudah sewa</li>
                <li>Fasilitas bantuan darurat 24 jam</li>
                <li>Diskon khusus untuk penyewaan jangka panjang</li>
            </ul>                
        </div>
    </div>

    <div class="flex-1 flex flex-col h-fit gap-4 bg-white border border-gray-200 rounded-xl p-4">
        <h2 class="text-xl font-bold text-gray-600">Form Penyewaan</h2>        
        <form action="{{ route('list-motor.sewa.store', $motor->id) }}" method="POST" enctype="multipart/form-data">
            <div class="grid grid-cols-3 gap-4">
                @csrf
                <input type="hidden" name="motor_id" value="{{ $motor->id }}">

                <div class="col-span-3 sm:col-span-1 text-gray-800 text-sm font-medium">
                    <label class="block mb-1">Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai"
                        class="w-full border border-gray-200 rounded px-2 py-1 outline-none focus:border-[#49BBBD]">                    
                </div>

                <div class="col-span-3 sm:col-span-1 text-gray-800 text-sm font-medium">
                    <label class="block mb-1">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai"
                        class="w-full border border-gray-200 rounded px-2 py-1 outline-none focus:border-[#49BBBD]">                    
                </div>

                <div id="durasi-wrapper" class="hidden text-gray-800 text-sm font-medium">
                    <label class="block mb-1">Durasi</label>
                    <div id="durasi-display"
                        class="w-full border border-gray-200 rounded px-2 py-1 outline-none focus:border-[#49BBBD]">
                    </div>
                </div>
                
                <div id="total-wrapper" class="hidden col-span-3 text-gray-800 text-sm font-medium">
                    <label class="block mb-1">Total Harga</label>
                    <div id="total-harga-display"
                        class="w-full border border-gray-200 rounded px-2 py-1 outline-none focus:border-[#49BBBD]">
                    </div>
                </div> 

                <div class="col-span-3 grid grid-cols-2 gap-4">
                    <div class="col-span-3 sm:col-span-1 text-gray-800 text-sm font-medium">
                        <label class="block mb-1">Nama Lengkap</label>
                        <input type="text" name="nama_customer" placeholder="Masukkan nama lengkap sesuai KTP"
                            class="w-full border border-gray-200 rounded px-2 py-1 outline-none focus:border-[#49BBBD]">
                    </div>
                    <div class="col-span-3 sm:col-span-1 text-gray-800 text-sm font-medium">
                        <label class="block mb-1">No Whatsapp</label>
                        <input type="text" name="no_hp" placeholder="Masukkan nomor wa aktif"
                            class="w-full border border-gray-200 rounded px-2 py-1 outline-none focus:border-[#49BBBD]">
                    </div>                 
                </div>
                
                <div class="col-span-3 flex flex-col gap-4">
                    {{-- Upload KTP --}}
                    <div class="text-gray-800 text-sm font-medium">
                        <label class="block mb-1">Upload Photo KTP</label>
                        <div id="drop-area-ktp"
                            class="w-full border border-dashed border-gray-300 rounded px-4 py-6 text-center cursor-pointer relative group"
                            onclick="handleClick(event, 'ktp')"
                            ondrop="handleDrop(event, 'ktp')"
                            ondragover="handleDragOver(event)">
                            
                            <div id="upload-icon-ktp" class="flex flex-col items-center justify-center text-gray-400 py-6">
                                <i class="fa-solid fa-cloud-arrow-up text-4xl mb-2"></i>
                                <p class="text-sm">Klik atau seret gambar ke sini</p>
                            </div>
                
                            <div id="preview-wrapper-ktp" class="relative hidden">
                                <img id="preview-ktp" class="w-full h-64 object-contain mx-auto rounded" alt="Preview photo_ktp">
                                <button type="button"
                                        onclick="removeImage(event, 'ktp')"
                                        class="absolute -top-2 -right-2 bg-red-500 text-white rounded px-2 py-1 hover:bg-red-600 text-xs cursor-pointer">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                
                            <input id="photo-ktp" type="file" name="photo_ktp" accept="image/*" class="hidden" onchange="previewImage(event, 'ktp')">
                        </div>
                        @error('photo_ktp')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                
                    {{-- Upload SIM --}}
                    <div class="text-gray-800 text-sm font-medium">
                        <label class="block mb-1">Upload Photo SIM</label>
                        <div id="drop-area-sim"
                            class="w-full border border-dashed border-gray-300 rounded px-4 py-6 text-center cursor-pointer relative group"
                            onclick="handleClick(event, 'sim')"
                            ondrop="handleDrop(event, 'sim')"
                            ondragover="handleDragOver(event)">
                            
                            <div id="upload-icon-sim" class="flex flex-col items-center justify-center text-gray-400 py-6">
                                <i class="fa-solid fa-cloud-arrow-up text-4xl mb-2"></i>
                                <p class="text-sm">Klik atau seret gambar ke sini</p>
                            </div>
                
                            <div id="preview-wrapper-sim" class="relative hidden">
                                <img id="preview-sim" class="w-full h-64 object-contain mx-auto rounded" alt="Preview photo_sim">
                                <button type="button"
                                        onclick="removeImage(event, 'sim')"
                                        class="absolute -top-2 -right-2 bg-red-500 text-white rounded px-2 py-1 hover:bg-red-600 text-xs cursor-pointer">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>
                
                            <input id="photo-sim" type="file" name="photo_sim" accept="image/*" class="hidden" onchange="previewImage(event, 'sim')">
                        </div>
                        @error('photo_sim')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="col-span-3 text-gray-800 text-sm font-medium">
                        <label class="block mb-1">Metode Pembayaran</label>
                        <select id="metode-pembayaran" name="metode_pembayaran"
                            class="w-full border border-gray-200 rounded px-2 py-1 outline-none focus:border-[#49BBBD]">
                            <option value="" disabled selected>Pilih metode pembayaran</option>
                            <option value="transfer">Transfer Bank</option>
                            <option value="cash">Tunai</option>
                        </select>
                    </div>
                </div>
                
                <div class="col-span-3 text-gray-800 text-sm font-medium">
                    <p class="text-gray-500 text-xs mb-2">
                        Dengan menyewa motor ini, Anda setuju untuk mematuhi syarat dan ketentuan yang berlaku. Pastikan semua data yang Anda masukkan sudah benar sebelum melanjutkan.
                    </p>
                
                    <label class="flex items-center gap-2 mt-2">
                        <input type="checkbox" required class="accent-[#49BBBD]">
                        <span class="text-xs text-gray-700">Saya telah membaca dan menyetujui <a href="#" class="text-[#49BBBD]">syarat dan ketentuan</a>.</span>
                    </label>
                </div>
            </div>

            <div class="mt-4 flex items-center justify-end">
                <button type="submit" id="submit-button"
                    onclick="return confirm('Apakah Anda yakin ingin menyewa motor ini? Pastikan semua data sudah benar.')"
                class="px-4 py-2 bg-[#49BBBD] text-white rounded text-sm font-medium hover:bg-[#3ca9aa] transition cursor-pointer">
                    Sewa Motor
                </button>            
            </div>                
        </form>
    </div>
</div>    

@include('components.footer')

<script>
    const hargaPerHari = {{ $motor->harga }};
    const tanggalMulaiInput = document.querySelector('input[name="tanggal_mulai"]');
    const tanggalSelesaiInput = document.querySelector('input[name="tanggal_selesai"]');
    const durasiDisplay = document.getElementById('durasi-display');
    const totalHargaDisplay = document.getElementById('total-harga-display');
    const durasiWrapper = document.getElementById("durasi-wrapper");
    const totalWrapper = document.getElementById("total-wrapper");
    const metodePembayaranSelect = document.getElementById('metode-pembayaran');
    const submitButton = document.getElementById('submit-button');

    function handleClick(event, type) {
    if (
        event.target.tagName === 'BUTTON' ||
        event.target.closest('button') ||
        event.target.closest(`#preview-wrapper-${type}`)
    ) return;

    document.getElementById(`photo-${type}`).click();
    }

    function previewImage(event, type) {
        const input = event.target;
        const file = input.files[0];
        if (!file) return;

        const maxSize = 2 * 1024 * 1024; // 2MB
        if (file.size > maxSize) {
            alert("Ukuran file maksimal 2MB. Silakan pilih file yang lebih kecil.");
            input.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function (e) {
            document.getElementById(`preview-${type}`).src = e.target.result;
            document.getElementById(`preview-wrapper-${type}`).style.display = 'block';
            document.getElementById(`upload-icon-${type}`).style.display = 'none';
        };
        reader.readAsDataURL(file);
    }

    function removeImage(event, type) {
        event.stopPropagation();
        const input = document.getElementById(`photo-${type}`);
        input.value = '';
        document.getElementById(`preview-wrapper-${type}`).style.display = 'none';
        document.getElementById(`upload-icon-${type}`).style.display = 'block';
    }

    function handleDragOver(event) {
        event.preventDefault();
        event.dataTransfer.dropEffect = 'copy';
    }

    function handleDrop(event, type) {
        event.preventDefault();
        const files = event.dataTransfer.files;
        if (files.length > 0) {
            const file = files[0];

            if (file.size > 2 * 1024 * 1024) {
                alert("Ukuran file maksimal 2MB. Silakan pilih file yang lebih kecil.");
                return;
            }

            document.getElementById(`photo-${type}`).files = files;
            previewImage({ target: { files } }, type);
        }
    }

    function hitungDurasiDanHarga() {
        const tglMulai = new Date(tanggalMulaiInput.value);
        const tglSelesai = new Date(tanggalSelesaiInput.value);

        if (!isNaN(tglMulai) && !isNaN(tglSelesai) && tglSelesai >= tglMulai) {
            const durasi = Math.floor((tglSelesai - tglMulai) / (1000 * 60 * 60 * 24)) + 1;
            const total = durasi * hargaPerHari;

            durasiDisplay.textContent = durasi + " hari";
            totalHargaDisplay.textContent = "Rp" + total.toLocaleString("id-ID");

            durasiWrapper.classList.remove("hidden");
            totalWrapper.classList.remove("hidden");
        } else {
            durasiDisplay.textContent = "";
            totalHargaDisplay.textContent = "";

            durasiWrapper.classList.add("hidden");
            totalWrapper.classList.add("hidden");
        }
    }
    
    tanggalMulaiInput.addEventListener("change", hitungDurasiDanHarga);
    tanggalSelesaiInput.addEventListener("change", hitungDurasiDanHarga);

    metodePembayaranSelect.addEventListener('change', function () {
        const value = this.value;

        if (value === 'transfer') {
            submitButton.textContent = 'Lanjut ke Pembayaran';
        } else if (value === 'cash') {
            submitButton.textContent = 'Sewa Motor';
        } else {
            submitButton.textContent = 'Sewa Motor';
        }
    });
</script>

@endsection
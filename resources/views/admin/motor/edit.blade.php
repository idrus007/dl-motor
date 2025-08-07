@extends('layouts.admin')

@section('title', 'Edit Motor')

@section('content')
<div class="flex flex-col bg-white rounded-xl border border-gray-200 p-4 gap-4">
    <h2 class="text-lg text-gray-800 font-semibold">Edit {{ $motor->model }}</h2>
        <form action="{{ route('motor.update', $motor->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="flex w-full flex-col gap-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">                    
                    <div class="text-gray-800 text-sm font-medium">
                        <label class="block mb-1">Merk Motor</label>
                        <input type="text" name="merk" value="{{ old('merk', $motor->merk) }}"
                            class="w-full border border-gray-200 rounded px-2 py-1 outline-none focus:border-[#49BBBD]">
                        @error('merk')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="text-gray-800 text-sm font-medium">
                        <label class="block mb-1">Model Motor</label>
                        <input type="text" name="model" value="{{ old('model', $motor->model) }}"
                            class="w-full border border-gray-200 rounded px-2 py-1 outline-none focus:border-[#49BBBD]">
                        @error('model')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                   <div class="text-gray-800 text-sm font-medium">
                        <label class="block mb-1">Photo</label>
                        <div id="drop-area"
                            class="w-full border border-dashed border-gray-300 rounded px-4 py-6 text-center cursor-pointer relative group"
                            onclick="handleClick(event)"
                            ondrop="handleDrop(event)"
                            ondragover="handleDragOver(event)">

                            <div id="upload-icon" class="flex flex-col items-center justify-center text-gray-400 py-6 {{ $motor->photo ? 'hidden' : '' }}">
                                <i class="fa-solid fa-cloud-arrow-up text-4xl mb-2"></i>
                                <p class="text-sm">Klik atau seret gambar ke sini</p>
                            </div>

                            <div id="preview-wrapper" class="relative {{ $motor->photo ? '' : 'hidden' }}">
                                <img id="preview" class="w-28 h-28 object-contain mx-auto rounded"
                                    src="{{ asset('storage/' . $motor->photo) }}" alt="Preview Photo">
                                <button type="button"
                                    onclick="removeImage(event)"
                                    class="absolute -top-2 -right-2 bg-red-500 text-white rounded px-2 py-1 hover:bg-red-600 text-xs">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </div>

                            <input id="photo" type="file" name="photo" accept="image/*" class="hidden" onchange="previewImage(event)">
                        </div>
                        @error('photo')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="text-gray-800 text-sm font-medium">
                        <label class="block mb-1">Kapasitas Mesin</label>
                        <input type="text" name="kapasitas_mesin" value="{{ old('kapasitas_mesin', $motor->kapasitas_mesin) }}"
                            class="w-full border border-gray-200 rounded px-2 py-1 outline-none focus:border-[#49BBBD]">
                        @error('kapasitas_mesin')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="text-gray-800 text-sm font-medium">
                        <label class="block mb-1">No Polisi</label>
                        <input type="text" name="no_polisi" value="{{ old('no_polisi', $motor->no_polisi) }}"
                            class="w-full border border-gray-200 rounded px-2 py-1 outline-none focus:border-[#49BBBD]">
                        @error('no_polisi')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="text-gray-800 text-sm font-medium">
                        <label class="block mb-1">Warna</label>
                        <input type="text" name="warna" value="{{ old('warna', $motor->warna) }}"
                            class="w-full border border-gray-200 rounded px-2 py-1 outline-none focus:border-[#49BBBD]">
                        @error('warna')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="text-gray-800 text-sm font-medium">
                        <label class="block mb-1">Tahun</label>
                        <input type="number" name="tahun" value="{{ old('tahun', $motor->tahun) }}"
                            min="2000" max="{{ date('Y') }}"
                            class="w-full border border-gray-200 rounded px-2 py-1 outline-none focus:border-[#49BBBD]">
                        @error('tahun')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="text-gray-800 text-sm font-medium">
                        <label class="block mb-1">Harga Sewa /Hari</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500 text-sm">Rp</span>
                            <input type="number" name="harga" value="{{ old('harga', $motor->harga) }}"
                                class="w-full pl-10 border border-gray-200 rounded px-2 py-1 outline-none focus:border-[#49BBBD]">
                        </div>
                        @error('harga')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-2">
                <a href="{{ route('motor.index') }}"
                    class="px-4 py-2 bg-gray-300 text-sm font-medium text-gray-800 rounded hover:bg-gray-400">
                    Batal
                </a>
                <button type="submit"
                    class="px-4 py-2 bg-[#49BBBD] text-white rounded text-sm font-medium hover:bg-[#3ca9aa] cursor-pointer">
                    Simpan
                </button>
            </div>
        </form>
</div>

<script>
    function handleClick(event) {
        if (
            event.target.tagName === 'BUTTON' ||
            event.target.closest('button') ||
            event.target.closest('#preview-wrapper')
        ) return;

        document.getElementById('photo').click();
    }

    function previewImage(event) {
        const input = event.target;
        const file = input.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function (e) {
            document.getElementById('preview').src = e.target.result;
            document.getElementById('preview-wrapper').style.display = 'block';
            document.getElementById('upload-icon').style.display = 'none';
        };
        reader.readAsDataURL(file);
    }

    function removeImage(event) {
        event.stopPropagation();
        const input = document.getElementById('photo');
        input.value = '';
        document.getElementById('preview-wrapper').style.display = 'none';
        document.getElementById('preview').src = '';
        document.getElementById('upload-icon').style.display = 'flex';
    }

    function handleDragOver(event) {
        event.preventDefault();
        event.dataTransfer.dropEffect = 'copy';
    }

    function handleDrop(event) {
        event.preventDefault();
        const files = event.dataTransfer.files;
        if (files.length > 0) {
            document.getElementById('photo').files = files;
            previewImage({ target: { files } });
        }
    }
</script>
@endsection

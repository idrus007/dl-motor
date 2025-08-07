<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MotorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Motor::query();

        if ($request->has('search') && $request->search != '') {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('merk', 'like', "%{$search}%")
              ->orWhere('model', 'like', "%{$search}%")
              ->orWhere('no_polisi', 'like', "%{$search}%")
              ->orWhere('harga', 'like', "%{$search}%");
            });
        }

        $motors = $query->latest()->paginate(5)->withQueryString();

        return view('admin.motor.index', compact('motors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.motor.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'merk' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'kapasitas_mesin' => 'required|string|max:50',
            'no_polisi' => 'required|string|max:20|unique:motors,no_polisi',
            'warna' => 'required|string|max:50',
            'tahun' => 'required|digits:4|integer|min:2000|max:' . date('Y'),
            'harga' => 'required|numeric',
        ], [
            'merk.required' => 'Merk motor harus diisi.',
            'model.required' => 'Model motor harus diisi.',
            'photo.required' => 'Foto motor harus diunggah.',
            'kapasitas_mesin.required' => 'Kapasitas mesin harus diisi.',
            'no_polisi.required' => 'Nomor polisi harus diisi.',
            'no_polisi.unique' => 'Nomor polisi sudah terdaftar. Silakan gunakan nomor polisi lain.',
            'warna.required' => 'Warna motor harus diisi.',
            'tahun.required' => 'Tahun pembuatan harus diisi.',
            'harga.required' => 'Harga motor harus diisi.',
        ]);

        $thumbnailPath = $request->file('photo')->store('Photo_Motor', 'public');

        Motor::create([
            'merk' => $request->merk,
            'model' => $request->model,
            'photo' => $thumbnailPath,
            'kapasitas_mesin' => $request->kapasitas_mesin,
            'no_polisi' => $request->no_polisi,
            'warna' => $request->warna,
            'tahun' => $request->tahun,
            'harga' => $request->harga,
        ]);


        return redirect()->route('motor.index')->with('success',  $request->merk . ' ' . $request->model . ' '. 'berhasil ditambahkan.');        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $motor = Motor::findOrFail($id);

        return view('admin.motor.show', compact('motor'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $motor = Motor::findOrFail($id);

        return view('admin.motor.edit', compact('motor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $motor = Motor::findOrFail($id);

        $request->validate([
            'merk' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'kapasitas_mesin' => 'required|string|max:50',
            'no_polisi' => 'required|string|max:20|unique:motors,no_polisi,' . $motor->id,
            'warna' => 'required|string|max:50',
            'tahun' => 'required|digits:4|integer|min:2000|max:' . date('Y'),
            'harga' => 'required|numeric',
        ], [
            'merk.required' => 'Merk motor harus diisi.',
            'model.required' => 'Model motor harus diisi.',
            'photo.image' => 'Foto motor harus berupa gambar.',
            'kapasitas_mesin.required' => 'Kapasitas mesin harus diisi.',
            'no_polisi.required' => 'Nomor polisi harus diisi.',
            'no_polisi.unique' => 'Nomor polisi sudah terdaftar. Silakan gunakan nomor polisi lain.',
            'warna.required' => 'Warna motor harus diisi.',
            'tahun.required' => 'Tahun pembuatan harus diisi.',
            'harga.required' => 'Harga motor harus diisi.',
        ]);

        if ($request->hasFile('photo')) {            
            if ($motor->photo) {
                Storage::disk('public')->delete($motor->photo);
            }
            $thumbnailPath = $request->file('photo')->store('Photo_Motor', 'public');
            $motor->photo = $thumbnailPath;
        }

        $motor->update([
            'merk' => $request->merk,
            'model' => $request->model,
            'kapasitas_mesin' => $request->kapasitas_mesin,
            'no_polisi' => $request->no_polisi,
            'warna' => $request->warna,
            'tahun' => $request->tahun,
            'harga' => $request->harga,
        ]);

        return redirect()->route('motor.index')->with('success',  $request->merk . ' ' . $request->model . ' '. 'berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $motor = Motor::findOrFail($id);

        if ($motor->photo) {
            Storage::disk('public')->delete($motor->photo);
        }

        $motor->delete();

        return redirect()->route('motor.index')->with('success', $motor->merk . ' ' . $motor->model . ' '. 'berhasil dihapus.');
    }

    public function listMotorForUser(Request $request)
    {
        $query = Motor::query();

        if ($request->has('search') && $request->search != '') {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('merk', 'like', "%{$search}%")
              ->orWhere('model', 'like', "%{$search}%")
              ->orWhere('harga', 'like', "%{$search}%");
            });
        }

        $motors = $query->latest()->paginate(10)->withQueryString();        

        return view('list-motor.index', compact('motors'));
    }

    public function showMotorForUser(string $id)
    {
        $motor = Motor::findOrFail($id);

        return view('list-motor.show', compact('motor'));
    }
}

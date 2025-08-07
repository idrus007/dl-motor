<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use App\Models\Sewa;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class SewaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sewas = Sewa::with('motor')->latest()->paginate(10);
        return view('admin.sewa.index', compact('sewas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function userSewa($id)
    {
        $motor = Motor::get()->findOrFail($id);

        $sewas = Sewa::where('motor_id', $id)
            ->where('status', 'disewa')
            ->get(['tanggal_mulai', 'tanggal_selesai']);

        $tanggalSewa = [];

        foreach ($sewas as $sewa) {
            $period = CarbonPeriod::create($sewa->tanggal_mulai, $sewa->tanggal_selesai);
            foreach ($period as $date) {
                $tanggalSewa[] = $date->format('Y-m-d');
            }
        }

        return view('list-motor.show', compact('motor', 'tanggalSewa'));
    }

    public function userSewaStore(Request $request)
    {
        $validated = $request->validate([
            'motor_id' => 'required|exists:motors,id',
            'nama_customer' => 'required|string|max:255',
            'no_hp' => 'required|string|max:15',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date',
            'photo_ktp' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'photo_sim' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'metode_pembayaran' => 'required|string|in:cash,transfer',
        ]);

        $motor = Motor::findOrFail($validated['motor_id']);

        $validated['durasi'] = Carbon::parse($validated['tanggal_mulai'])
            ->diffInDays(Carbon::parse($validated['tanggal_selesai'])) + 1;

        $validated['total_harga'] = $motor->harga * $validated['durasi'];

        if ($request->hasFile('photo_ktp')) {
            $validated['photo_ktp'] = $request->file('photo_ktp')->store('Photo_KTP', 'public');
        }

        if ($request->hasFile('photo_sim')) {
            $validated['photo_sim'] = $request->file('photo_sim')->store('Photo_SIM', 'public');
        }

        // Simpan sewa
        $sewa = Sewa::create($validated);

        // Jika metode pembayarannya transfer → pakai Midtrans
        if ($validated['metode_pembayaran'] === 'transfer') {
            \Midtrans\Config::$serverKey = config('midtrans.serverKey');
            \Midtrans\Config::$isProduction = config('midtrans.isProduction', false);
            \Midtrans\Config::$isSanitized = true;
            \Midtrans\Config::$is3ds = true;

            $params = [
                'transaction_details' => [
                    'order_id' => 'ORDER-' . $sewa->id . '-' . time(),
                    'gross_amount' => (int) $sewa->total_harga,
                ],
                'customer_details' => [
                    'first_name' => $validated['nama_customer'],
                    'phone' => $validated['no_hp'],
                ],
            ];

            $snapToken = \Midtrans\Snap::getSnapToken($params);            

            $sewa->update(['snap_token' => $snapToken]);

            // Arahkan ke halaman pembayaran
            return redirect()->route('sewa.payment', ['id' => $sewa->id]);
        }

        // Jika cash → langsung sukses tanpa Midtrans
        return redirect()->route('sewa.success')->with('success', 'Sewa motor dengan pembayaran tunai berhasil. Silakan ambil motor di tempat.');
    }

    public function showPayment($id)
    {
        $sewa = Sewa::findOrFail($id);

        return view('sewa.payment', [
            'snap_token' => $sewa->snap_token,
            'no_hp' => $sewa->no_hp,
            'motor' => $sewa->motor,
            'motor_harga' => $sewa->motor->harga,
            'motor_photo' => $sewa->motor->photo,
            'nama_customer' => $sewa->nama_customer,
            'no_hp' => $sewa->no_hp,
            'durasi' => $sewa->durasi,
            'total_harga' => $sewa->total_harga,
        ]);
    }
}

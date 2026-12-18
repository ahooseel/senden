<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ShipmentController extends Controller
{
    public function dashboard()
    {
        $totalKiriman = Shipment::count();
        $kirimanAktif = Shipment::whereIn('status', ['menunggu', 'diantar'])->count();
        $kirimanSelesai = Shipment::where('status', 'selesai')->count();

        return view('shipments.dashboard', compact('totalKiriman', 'kirimanAktif', 'kirimanSelesai'));
    }

    public function index()
    {
        $shipments = Shipment::latest()->get();
        return view('shipments.index', compact('shipments'));
    }

    public function create()
    {
        return view('shipments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sender_name' => 'required|string|max:255',
            'sender_phone' => 'required|string|max:25',
            'receiver_name' => 'required|string|max:255',
            'receiver_phone' => 'required|string|max:25',
            'pickup_address' => 'required|string',
            'delivery_address' => 'required|string',
            'item_name' => 'required|string|max:255',
            'weight_kg' => 'required|numeric|min:0.1|max:1000',
            'shipping_fee' => 'required|integer|min:0',
            'status' => 'required|in:menunggu,diantar,selesai,dibatalkan',
            'notes' => 'nullable|string',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['tracking_code'] = 'SND-' . strtoupper(Str::random(6));

        Shipment::create($validated);

        return redirect()->route('shipments.index')
            ->with('success', 'Data pengiriman berhasil ditambahkan!');
    }

    public function show(Shipment $shipment)
    {
        return view('shipments.show', compact('shipment'));
    }

    public function edit(Shipment $shipment)
    {
        return view('shipments.edit', compact('shipment'));
    }

    public function update(Request $request, Shipment $shipment)
    {
        $validated = $request->validate([
            'sender_name' => 'required|string|max:255',
            'sender_phone' => 'required|string|max:25',
            'receiver_name' => 'required|string|max:255',
            'receiver_phone' => 'required|string|max:25',
            'pickup_address' => 'required|string',
            'delivery_address' => 'required|string',
            'item_name' => 'required|string|max:255',
            'weight_kg' => 'required|numeric|min:0.1|max:1000',
            'shipping_fee' => 'required|integer|min:0',
            'status' => 'required|in:menunggu,diantar,selesai,dibatalkan',
            'notes' => 'nullable|string',
        ]);

        $shipment->update($validated);

        return redirect()->route('shipments.index')
            ->with('success', 'Data pengiriman berhasil diperbarui!');
    }

    public function destroy(Shipment $shipment)
    {
        $shipment->delete();

        return redirect()->route('shipments.index')
            ->with('success', 'Data pengiriman berhasil dihapus!');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\User;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class TransaksiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /* =====================
     |  LIST DATA
     ===================== */
    public function index(Request $request)
    {
        $query = Transaksi::with(['user', 'service']);

        // Filter status (opsional)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter tanggal (opsional)
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_order', $request->tanggal);
        }

        $transaksis = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('transaksis.index', compact('transaksis'));
    }

    /* =====================
     |  FORM TAMBAH
     ===================== */
    public function create()
    {
        $users = User::where('role', 'customer')->get();
        $services = Service::orderBy('nama_service')->get();

        return view('transaksis.create', compact('users', 'services'));
    }

    /* =====================
     |  SIMPAN DATA
     ===================== */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'       => 'required|exists:users,id',
            'service_id'    => 'required|exists:services,id',
            'tanggal_order' => 'required|date',
            'total_harga'   => 'required|integer|min:0',
            'status'        => 'required|in:pending,selesai,batal',
        ]);

        Transaksi::create($validated);

        return redirect()
            ->route('transaksis.index')
            ->with('success', 'Transaksi berhasil ditambahkan.');
    }

    /* =====================
     |  DETAIL
     ===================== */
    public function show(Transaksi $transaksi)
    {
        $transaksi->load(['user', 'service']);

        return view('transaksis.show', compact('transaksi'));
    }

    /* =====================
     |  FORM EDIT
     ===================== */
    public function edit(Transaksi $transaksi)
    {
        $users = User::where('role', 'customer')->get();
        $services = Service::orderBy('nama_service')->get();

        return view('transaksis.edit', compact('transaksi', 'users', 'services'));
    }

    /* =====================
     |  UPDATE DATA
     ===================== */
    public function update(Request $request, Transaksi $transaksi)
    {
        $validated = $request->validate([
            'user_id'       => 'required|exists:users,id',
            'service_id'    => 'required|exists:services,id',
            'tanggal_order' => 'required|date',
            'total_harga'   => 'required|integer|min:0',
            'status'        => 'required|in:pending,selesai,batal',
        ]);

        $transaksi->update($validated);

        return redirect()
            ->route('transaksis.index')
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    /* =====================
     |  HAPUS DATA
     ===================== */
    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();

        return redirect()
            ->route('transaksis.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }

    /* =====================
     |  UPDATE STATUS SAJA
     ===================== */
    public function updateStatus(Request $request, Transaksi $transaksi)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,selesai,batal',
        ]);

        $transaksi->update($validated);

        return redirect()
            ->back()
            ->with('success', 'Status transaksi berhasil diperbarui.');
    }
    public function duplicate($id)
{
    $transaksi = Transaksi::findOrFail($id);

    // Duplicate data transaksi
    $newTransaksi = $transaksi->replicate();
    $newTransaksi->save();

    return redirect()->back()->with('success', 'Transaksi berhasil digandakan!');
}


}

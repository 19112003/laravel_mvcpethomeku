<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ServiceController extends Controller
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
        $query = Service::query();

        // Search nama layanan
        if ($request->filled('search')) {
            $query->where('nama_service', 'like', '%' . $request->search . '%');
        }

        $services = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('services.index', compact('services'));
    }

    /* =====================
     |  FORM TAMBAH
     ===================== */
    public function create()
    {
        return view('services.create');
    }

    /* =====================
     |  SIMPAN DATA
     ===================== */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_service' => 'required|string|max:255',
            'harga'        => 'required|integer|min:0',
            'deskripsi'    => 'nullable|string',
        ]);

        Service::create($validated);

        return redirect()
            ->route('services.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    /* =====================
     |  DETAIL
     ===================== */
    public function show(Service $service)
    {
        return view('services.show', compact('service'));
    }

    /* =====================
     |  FORM EDIT
     ===================== */
    public function edit(Service $service)
    {
        return view('services.edit', compact('service'));
    }

    /* =====================
     |  UPDATE DATA
     ===================== */
    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'nama_service' => 'required|string|max:255',
            'harga'        => 'required|integer|min:0',
            'deskripsi'    => 'nullable|string',
        ]);

        $service->update($validated);

        return redirect()
            ->route('services.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    /* =====================
     |  HAPUS DATA
     ===================== */
    public function destroy(Service $service)
    {
        $service->delete();

        return redirect()
            ->route('services.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }
}

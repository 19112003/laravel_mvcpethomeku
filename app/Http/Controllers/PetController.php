<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PetController extends Controller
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
    $query = Pet::with('user');

    // Search nama hewan
    if ($request->filled('search')) {
        $query->where('nama_pet', 'like', '%' . $request->search . '%');
    }

    // Filter jenis
    if ($request->filled('jenis')) {
        $query->where('jenis', $request->jenis);
    }

    // Filter pemilik
    if ($request->filled('user_id')) {
        $query->where('user_id', $request->user_id);
    }

    $pets = $query->latest()->paginate(10)->withQueryString();

    return view('pets.index', compact('pets'));
}


    /* =====================
     |  FORM TAMBAH
     ===================== */
    public function create()
    {
        $users = User::where('role', 'customer')->get();
        return view('pets.create', compact('users'));
    }

    /* =====================
     |  SIMPAN DATA
     ===================== */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'  => 'required|exists:users,id',
            'nama_pet' => 'required|string|max:255',
            'jenis'    => 'required|string|max:100',
            'ras'      => 'nullable|string|max:100',
            'umur'     => 'required|integer|min:0',
        ]);

        Pet::create($validated);

        return redirect()
            ->route('pets.index')
            ->with('success', 'Hewan peliharaan berhasil ditambahkan.');
    }

    /* =====================
     |  DETAIL
     ===================== */
    public function show(Pet $pet)
    {
        $pet->load('user');
        return view('pets.show', compact('pet'));
    }

    /* =====================
     |  FORM EDIT
     ===================== */
    public function edit(Pet $pet)
    {
        $users = User::where('role', 'customer')->get();
        return view('pets.edit', compact('pet', 'users'));
    }

    /* =====================
     |  UPDATE DATA
     ===================== */
    public function update(Request $request, Pet $pet)
    {
        $validated = $request->validate([
            'user_id'  => 'required|exists:users,id',
            'nama_pet' => 'required|string|max:255',
            'jenis'    => 'required|string|max:100',
            'ras'      => 'nullable|string|max:100',
            'umur'     => 'required|integer|min:0',
        ]);

        $pet->update($validated);

        return redirect()
            ->route('pets.index')
            ->with('success', 'Hewan peliharaan berhasil diperbarui.');
    }

    /* =====================
     |  HAPUS DATA
     ===================== */
    public function destroy(Pet $pet)
    {
        $pet->delete();

        return redirect()
            ->route('pets.index')
            ->with('success', 'Hewan peliharaan berhasil dihapus.');
    }
}

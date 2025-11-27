<?php

namespace App\Http\Controllers;

use App\Models\Kandidat;
use Illuminate\Http\Request;
use App\Http\Requests\StoreKandidatRequest;
use App\Http\Requests\UpdateKandidatRequest;

class KandidatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Query kandidat dengan eager loading skor untuk performa
        $query = Kandidat::with('skor');

        // Tambahkan search jika ada
        if ($request->has('search') && !empty($request->search)) {
            $query->where('nama', 'LIKE', '%' . $request->search . '%');
        }

        $item = $query->paginate(5);

        return view('pages.kandidat', compact('item'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.create_kandidat');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreKandidatRequest $request)
    {
        // Saya ambil hanya field kandidat yang diizinkan
        $kandidat = Kandidat::create([
            'nama'         => $request->nama,
            'jenisKelamin' => $request->jenisKelamin,
            'alamat'       => $request->alamat,
            'email'        => $request->email,
            'noHp'         => $request->noHp,
        ]);

        // Saya pastikan skor hanya dibuat jika ada input dan tidak kosong semua
        if ($request->filled('skor') && is_array($request->skor)) {
            $skorData = array_filter($request->skor, fn($value) => $value !== null && $value !== '');
            if (!empty($skorData)) {
                $kandidat->skor()->create($skorData);
            }
        }

        return redirect()
            ->route('kandidat.index')
            ->with('success', 'Kandidat berhasil ditambahkan.');
    }

    /**
     * Display the specified resource (Opsional: Detail Kandidat dengan Skor).
     */
    public function show(Kandidat $kandidat)
    {
        // Load skor untuk detail
        $kandidat->load('skor');

        return view('pages.show_kandidat', compact('kandidat'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kandidat $kandidat)
    {
        return view('pages.edit_kandidat', compact('kandidat'));
    }

    public function update(StoreKandidatRequest $request, Kandidat $kandidat)
    {
        $kandidat->update($request->validated());

        if ($request->has('skor')) {
            $kandidat->skor()->updateOrCreate([], $request->skor);
        }

        return redirect()
            ->route('kandidat.index')
            ->with('success', 'Kandidat berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            Kandidat::findOrFail($id)->delete();

            return redirect()->route('kandidat.index')->with('success', 'Kandidat berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus kandidat: ' . $e->getMessage());
        }
    }

    /**
     * Method tambahan: Tampilkan skor kandidat spesifik (untuk integrasi SPK).
     */
    public function showSkor($id)
    {
        $kandidat = Kandidat::with('skor')->findOrFail($id);

        return view('pages.skor_kandidat', compact('kandidat'));
    }
}

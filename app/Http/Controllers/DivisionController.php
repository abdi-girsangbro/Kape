<?php

namespace App\Http\Controllers;

use App\Models\Division;
use App\Models\User;
use Illuminate\Http\Request;

class DivisionController extends Controller
{
    /**
     * (Method ini tidak lagi digunakan jika Anda memakai modal, tapi tidak apa-apa jika tetap ada)
     * Menampilkan formulir untuk membuat divisi baru.
     */
    public function create()
    {
        $users = User::orderBy('name')->get();
        return view('divisions.create', compact('users'));
    }

    /**
     * Menyimpan divisi baru ke dalam database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:divisions,name',
            'head' => 'required|string|max:255',
            'description' => 'nullable|string',
            'color' => 'required|string|max:7',
        ]);

        Division::create($validated);

        return redirect()->route('divisions.index')->with('success', 'Divisi baru berhasil ditambahkan!');
    }

    /**
     * Memperbarui data divisi.
     */
    public function update(Request $request, Division $division)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:divisions,name,' . $division->id,
            'head' => 'required|string|max:255',
            'description' => 'nullable|string',
            'color' => 'required|string|max:7',
        ]);

        $division->update($validated);

        return redirect()->route('divisions.index')->with('success', 'Divisi berhasil diperbarui!');
    }

    /**
     * Menghapus data divisi.
     */
    public function destroy(Division $division)
    {
        if ($division->activities()->exists()) {
            return back()->with('error', 'Divisi tidak dapat dihapus karena masih memiliki kegiatan.');
        }

        $division->delete();

        return redirect()->route('divisions.index')->with('success', 'Divisi berhasil dihapus!');
    }
}
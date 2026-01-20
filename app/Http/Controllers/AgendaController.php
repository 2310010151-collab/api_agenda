<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    // GET: Ambil semua data agenda
    public function index()
    {
        // Mengambil data urut dari yang terbaru
        return Agenda::orderBy('created_at', 'desc')->get();
    }

    // POST: Simpan agenda baru
    public function store(Request $request)
    {
        // Validasi input agar sesuai kolom database
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'status' => 'nullable|string', // Bisa kosong, default 'pending'
        ]);

        // Jika status kosong, isi default 'pending'
        if (empty($validated['status'])) {
            $validated['status'] = 'pending';
        }

        // Simpan ke database
        $agenda = Agenda::create($validated);

        return response()->json([
            'message' => 'Agenda berhasil dibuat',
            'data' => $agenda
        ], 201);
    }

    // GET: Ambil detail 1 agenda
    public function show($id)
    {
        $agenda = Agenda::find($id);

        if (!$agenda) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        return $agenda;
    }

    // PUT: Update agenda
    public function update(Request $request, $id)
    {
        $agenda = Agenda::find($id);

        if (!$agenda) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'judul' => 'sometimes|string|max:255',
            'deskripsi' => 'sometimes|string',
            'status' => 'sometimes|string',
        ]);

        $agenda->update($validated);

        return response()->json([
            'message' => 'Agenda berhasil diupdate',
            'data' => $agenda
        ]);
    }

    // DELETE: Hapus agenda
    public function destroy($id)
    {
        $agenda = Agenda::find($id);

        if (!$agenda) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $agenda->delete();

        return response()->json(['message' => 'Agenda berhasil dihapus']);
    }
}
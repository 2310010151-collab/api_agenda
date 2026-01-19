<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function index() {
        return response()->json(Agenda::orderBy('created_at', 'desc')->get(), 200);
    }

    public function store(Request $request) {
        $agenda = Agenda::create([
            'judul' => $request->judul,
            'keterangan' => $request->keterangan
        ]);
        return response()->json($agenda, 201);
    }

    public function show($id) {
        $agenda = Agenda::find($id);
        return $agenda ? response()->json($agenda) : response()->json(['m' => 'Data tidak ditemukan'], 404);
    }

    public function update(Request $request, $id) {
        $agenda = Agenda::find($id);
        if($agenda) {
            $agenda->update($request->all());
            return response()->json($agenda);
        }
        return response()->json(['m' => 'Data tidak ditemukan'], 404);
    }

    public function destroy($id) {
        $agenda = Agenda::find($id);
        if($agenda) {
            $agenda->delete();
            return response()->json(["message" => "Data berhasil dihapus"]);
        }
        return response()->json(['m' => 'Data tidak ditemukan'], 404);
    }
}
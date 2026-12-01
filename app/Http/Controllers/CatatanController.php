<?php

namespace App\Http\Controllers;

use App\Models\Catatan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CatatanController extends Controller
{
    private function rules(): array
    {
        return [
            'judul'    => 'required|string|max:150',
            'isi'      => 'required|string',
            'tanggal'  => 'required|date_format:Y-m-d',
            'kategori' => 'required|in:Kuliah,Tugas,Pribadi,Lainnya',
        ];
    }
    private function notFound(): JsonResponse
    {
        return response()->json(['message' => 'Catatan tidak ditemukan'], 404);
    }
    public function index(): JsonResponse
    {
        $data = Catatan::orderByDesc('tanggal')->orderByDesc('id')->get();
        return response()->json([
            'message' => 'Berhasil mengambil data catatan',
            'data'    => $data,
        ], 200);
    }
    public function show(string $id): JsonResponse
    {
        $catatan = Catatan::find($id);
        if (!$catatan) {
            return $this->notFound();
        }
        return response()->json([
            'message' => 'Berhasil mengambil detail catatan',
            'data'    => $catatan,
        ], 200);
    }
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate($this->rules());
        $catatan = Catatan::create($validated);
        return response()->json([
            'message' => 'Catatan berhasil ditambahkan',
            'data'    => $catatan,
        ], 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $catatan = Catatan::find($id);
        if (!$catatan) {
            return $this->notFound();
        }
        $validated = $request->validate($this->rules());
        $catatan->update($validated);
        return response()->json([
            'message' => 'Catatan berhasil diperbarui',
            'data'    => $catatan,
        ], 200);
    }
    public function destroy(string $id): Response|JsonResponse
    {
        $catatan = Catatan::find($id);
        if (!$catatan) {
            return $this->notFound();
        }
        $catatan->delete();
        return response()->noContent(); 
    }
}

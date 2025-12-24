<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class JabatanController extends Controller
{
    public function index()
    {
        $data = Jabatan::all();
        return $this->successResponse('List Data Jabatan', $data);
    }

    public function store(Request $request)
    {
        // Validasi: tidak boleh kosong
        $validator = Validator::make($request->all(), [
            'jabatan' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->errors()->first());
        }

        $jabatan = Jabatan::create($request->all());
        return $this->successResponse('Jabatan berhasil dibuat', $jabatan, 201);
    }

    public function show($id)
    {
        $jabatan = Jabatan::find($id);
        if (!$jabatan) {
            return $this->errorResponse('Data tidak ditemukan', 404);
        }

        return $this->successResponse('Detail Jabatan', $jabatan);
    }

    public function update(Request $request, $id)
    {
        $jabatan = Jabatan::find($id);
        if (!$jabatan) {
            return $this->errorResponse('Data tidak ditemukan', 404);
        }

        $validator = Validator::make($request->all(), [
            'jabatan' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->errors()->first());
        }

        $jabatan->update($request->all());
        return $this->successResponse('Jabatan berhasil diupdate', $jabatan);
    }

    public function destroy($id)
    {
        $jabatan = Jabatan::find($id);
        if (!$jabatan) {
            return $this->errorResponse('Data tidak ditemukan', 404);
        }

        // Cek apakah jabatan sedang dipakai pegawai (Opsional, tapi best practice)
        if ($jabatan->pegawai()->exists()) {
            return $this->errorResponse('Gagal hapus: Jabatan masih digunakan oleh pegawai', 422);
        }

        $jabatan->delete();
        return $this->successResponse('Jabatan berhasil dihapus');
    }
}

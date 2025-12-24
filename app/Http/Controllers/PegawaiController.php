<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PegawaiController extends Controller
{

    public function index(Request $request)
    {
        // Query builder untuk filtering
        $query = Pegawai::with(['jabatan', 'skpd', 'unitKerja']); // Relasi 

        // Filtering
        if ($request->has('skpd_id')) {
            $query->where('skpd_id', $request->skpd_id);
        }
        if ($request->has('jabatan_id')) {
            $query->where('jabatan_id', $request->jabatan_id);
        }

        $pegawai = $query->get();

        return $this->successResponse('Data pegawai berhasil diambil', $pegawai);
    }

    public function store(Request $request)
    {
        // Validasi Data
        $validator = Validator::make($request->all(), [
            'nip' => 'required|unique:pegawai,nip',
            'nama_lengkap' => 'required',
            'jenis_kelamin' => 'required',
            'jabatan_id' => 'required|exists:jabatan,id',
            'skpd_id' => 'required|exists:skpd,id',
            'unit_kerja_id' => 'required|exists:unit_kerja,id',
            'nama_golongan' => 'required',
            'nama_pangkat' => 'required',
            'alamat_lengkap' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->errors()->first(), 422);
        }

        $pegawai = Pegawai::create($request->all());

        return $this->successResponse('Pegawai berhasil ditambahkan', $pegawai);
    }

    public function show($id)
    {
        $pegawai = Pegawai::with(['jabatan', 'skpd', 'unitKerja'])->find($id);

        if (!$pegawai) {
            return $this->errorResponse('Pegawai tidak ditemukan', 404);
        }

        return $this->successResponse('Detail pegawai', $pegawai);
    }

    public function update(Request $request, $id)
    {
        $pegawai = Pegawai::find($id);
        if (!$pegawai) {
            return $this->errorResponse('Pegawai tidak ditemukan', 404);
        }

        // Validasi update (nip unique kecuali punya sendiri)
        $validator = Validator::make($request->all(), [
            'nip' => 'required|unique:pegawai,nip,' . $id,
            'nama_lengkap' => 'required',
            'jabatan_id' => 'exists:jabatan,id',
            'skpd_id' => 'exists:skpd,id',
            'unit_kerja_id' => 'exists:unit_kerja,id',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->errors()->first(), 422);
        }

        $pegawai->update($request->all());

        return $this->successResponse('Pegawai berhasil diupdate', $pegawai);
    }

    public function destroy($id)
    {
        $pegawai = Pegawai::find($id);
        if (!$pegawai) {
            return $this->errorResponse('Pegawai tidak ditemukan', 404);
        }

        $pegawai->delete();
        return $this->successResponse('Pegawai berhasil dihapus');
    }
}

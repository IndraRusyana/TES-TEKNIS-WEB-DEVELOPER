<?php

namespace App\Http\Controllers;

use App\Models\UnitKerja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UnitKerjaController extends Controller
{
    public function index(Request $request)
    {
        // Menampilkan unit kerja beserta nama SKPD induknya
        $query = UnitKerja::with('skpd');

        // Fitur Filter by skpd_id (Opsional tapi berguna)
        if ($request->has('skpd_id')) {
            $query->where('skpd_id', $request->skpd_id);
        }

        $data = $query->get();
        return $this->successResponse('List Unit Kerja', $data);
    }

    public function store(Request $request)
    {
        // Validasi: unit_kerja & skpd_id wajib
        $validator = Validator::make($request->all(), [
            'unit_kerja' => 'required|string|max:255',
            'skpd_id' => 'required|exists:skpd,id', // Harus ada di tabel skpd
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->errors()->first());
        }

        $unit = UnitKerja::create($request->all());
        return $this->successResponse('Unit Kerja berhasil dibuat', $unit, 201);
    }

    public function show($id)
    {
        $unit = UnitKerja::with('skpd')->find($id);
        if (!$unit) {
            return $this->errorResponse('Data tidak ditemukan', 404);
        }

        return $this->successResponse('Detail Unit Kerja', $unit);
    }

    public function update(Request $request, $id)
    {
        $unit = UnitKerja::find($id);
        if (!$unit) {
            return $this->errorResponse('Data tidak ditemukan', 404);
        }

        $validator = Validator::make($request->all(), [
            'unit_kerja' => 'required|string|max:255',
            'skpd_id' => 'required|exists:skpd,id',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->errors()->first());
        }

        $unit->update($request->all());
        return $this->successResponse('Unit Kerja berhasil diupdate', $unit);
    }

    public function destroy($id)
    {
        $unit = UnitKerja::find($id);
        if (!$unit) {
            return $this->errorResponse('Data tidak ditemukan', 404);
        }

        $unit->delete();
        return $this->successResponse('Unit Kerja berhasil dihapus');
    }
}

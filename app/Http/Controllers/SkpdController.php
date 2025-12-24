<?php

namespace App\Http\Controllers;

use App\Models\Skpd;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SkpdController extends Controller
{
    public function index()
    {
        $data = Skpd::all();
        return $this->successResponse('List Data SKPD', $data);
    }

    public function store(Request $request)
    {
        // Validasi: tidak boleh kosong
        $validator = Validator::make($request->all(), [
            'skpd' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->errors()->first());
        }

        $skpd = Skpd::create($request->all());
        return $this->successResponse('SKPD berhasil dibuat', $skpd, 201);
    }

    public function show($id)
    {
        $skpd = Skpd::find($id);
        if (!$skpd) {
            return $this->errorResponse('Data tidak ditemukan', 404);
        }

        return $this->successResponse('Detail SKPD', $skpd);
    }

    public function update(Request $request, $id)
    {
        $skpd = Skpd::find($id);
        if (!$skpd) {
            return $this->errorResponse('Data tidak ditemukan', 404);
        }

        $validator = Validator::make($request->all(), [
            'skpd' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($validator->errors()->first());
        }

        $skpd->update($request->all());
        return $this->successResponse('SKPD berhasil diupdate', $skpd);
    }

    public function destroy($id)
    {
        $skpd = Skpd::find($id);
        if (!$skpd) {
            return $this->errorResponse('Data tidak ditemukan', 404);
        }

        $skpd->delete();
        return $this->successResponse('SKPD berhasil dihapus');
    }
}

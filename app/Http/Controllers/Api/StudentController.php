<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Validator;


class StudentController extends Controller
{
    public function index()
    {
        $data = Student::orderBy('nim', 'asc')->paginate(10);
        return response()->json([
            'status' => true,
            'message' => 'Data ditemukan',
            'data' => $data,
        ], 200);
    }

    public function show(string $id)
    {
        $data = Student::find($id);
        if ($data) {
            return response()->json([
                'status' => true,
                'message' => 'Data ditemukan',
                'data' => $data
            ], 200);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ]);
        }
    }

    public function store(Request $request)
    {
        $dataStudent = new Student;
        $rules = [
            'nim' => 'required',
            'nama' => 'required',
            'prodi' => 'required',
            'tangga_lahir' => 'date',
            'email' => 'email|nullable',
            'alamat' => 'nullable',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal simpan data',
                'data' => $validator->errors(),
            ]);
        }

        $dataStudent->nim = $request->nim;
        $dataStudent->nama = $request->nama;
        $dataStudent->prodi = $request->prodi;
        $dataStudent->tanggal_lahir = $request->tanggal_lahir;
        $dataStudent->email = $request->email;
        $dataStudent->alamat = $request->alamat;
        $dataStudent->save();

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil disimpan',
            'data' => $dataStudent,
        ], 200);
    }

    public function update(Request $request, string $id)
    {
        $dataStudent = Student::find($id);
        if (empty($dataStudent)) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        $rules = [
            'nim' => 'required',
            'nama' => 'required',
            'prodi' => 'required',
            'tangga_lahir' => 'date',
            'email' => 'email|nullable',
            'alamat' => 'nullable',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal update data',
                'data' => $validator->errors(),
            ]);
        }

        $dataStudent->nim = $request->nim;
        $dataStudent->nama = $request->nama;
        $dataStudent->prodi = $request->prodi;
        $dataStudent->tanggal_lahir = $request->tanggal_lahir;
        $dataStudent->email = $request->email;
        $dataStudent->alamat = $request->alamat;
        $dataStudent->save();

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil diperbaharui',
            'data' => $dataStudent,
        ], 200);
    }

    public function destroy(string $id)
    {
        $dataStudent = Student::find($id);
        if (empty($dataStudent)) {
            return response()->json([
                'status' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }
        $hapus = $dataStudent->delete();
        if ($hapus) {
            return response()->json([
                'status' => true,
                'message' => 'Sukses hapus data'
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'Gagal hapus data'
            ]);
        }
    }
}

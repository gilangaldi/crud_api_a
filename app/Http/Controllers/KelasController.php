<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;

class KelasController extends Controller
{
    public function create(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required',
            'guru_kelas' => 'required',
        ]);

        Kelas::create($request->all());

        return response('Data telah ditambahkan', 201);
    }

    public function read()
    {
        return Kelas::all();
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kelas' => 'required',
            'guru_kelas' => 'required',
        ]);

        $kelas = Kelas::findOrFail($id);

        $kelas->update([
            'nama_kelas' => $request->nama_kelas,
            'guru_kelas' => $request->guru_kelas,
        ]);

        return response('Data berhasil diperbarui');
    }

    public function delete($id)
    {
        Kelas::destroy($id);

        return response('Berhasil menghapus data');
    }
}
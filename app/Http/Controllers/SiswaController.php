<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;

class SiswaController extends Controller
{
    public function create(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required|unique:siswas',
            'alamat' => 'required',
        ]);

        Siswa::create($request->all());

        return response('Data telah ditambahkan', 201);
    }

    public function read()
    {
        return Siswa::all();
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required|unique:siswas,nim,' . $id,
            'alamat' => 'required',
        ]);

        $siswa = Siswa::findOrFail($id);

        $siswa->update([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'alamat' => $request->alamat,
        ]);

        return response('Data berhasil diperbarui');
    }

    public function delete($id)
    {
        Siswa::destroy($id);

        return response('Berhasil menghapus data');
    }
}
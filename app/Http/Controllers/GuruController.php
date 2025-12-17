<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guru;

class GuruController extends Controller
{
    public function create(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'mapel' => 'required',
        ]);

        Guru::create($request->all());

        return response('Data telah ditambahkan', 201);
    }

    public function read()
    {
        return Guru::all();
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'mapel' => 'required',
        ]);

        $guru = Guru::findOrFail($id);

        $guru->update([
            'nama' => $request->nama,
            'mapel' => $request->mapel,
        ]);

        return response('Data berhasil diperbarui');
    }

    public function delete($id)
    {
        Guru::destroy($id);

        return response('Berhasil menghapus data');
    }
}
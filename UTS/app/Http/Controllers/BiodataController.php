<?php

namespace App\Http\Controllers;

use App\Models\Biodata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BiodataController extends Controller
{
    public function index()
    {
        $biodatas = Biodata::all();
        return view('biodata.index', compact('biodatas'));
    }

    public function create()
    {
        return view('biodata.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto-biodata', 'public');
        }

        $data['user_id'] = Auth::id();
        Biodata::create($data);

        return redirect('/biodata')->with('success', 'Data berhasil disimpan');
    }

    public function edit(Biodata $biodata)
    {
        return view('biodata.edit', compact('biodata'));
    }

    public function update(Request $request, Biodata $biodata)
    {
        $data = $request->validate($this->aturan($biodata->id));

        if ($request->hasFile('foto')) {
            if ($biodata->foto) {
                Storage::disk('public')->delete($biodata->foto);
            }
            $data['foto'] = $request->file('foto')->store('foto-biodata', 'public');
        }

        $biodata->update($data);

        return redirect('/biodata')->with('success', 'Data berhasil diubah');
    }

    public function destroy(Biodata $biodata)
    {
        if ($biodata->foto) {
            Storage::disk('public')->delete($biodata->foto);
        }
        $biodata->delete();

        return redirect('/biodata')->with('success', 'Data berhasil dihapus');
    }

    private function aturan($id = null)
    {
        return [
            'nim'           => ['required', 'max:20', Rule::unique('biodatas', 'nim')->ignore($id)],
            'nama_lengkap'  => 'required|max:100',
            'program_studi' => 'required|in:Teknik_Komputer,Perhotelan,Akuntansi',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
            'no_hp'         => 'required|numeric|digits_between:10,15',
            'alamat'        => 'required',
            'foto'          => 'nullable|mimes:jpg,jpeg,png|max:2048',
        ];
    }
}
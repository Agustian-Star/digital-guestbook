<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminKunjunganController extends Controller
{

    // Menampilkan form untuk menambahkan kunjungan baru
    public function create()
    {
        return view('admin.create');
    }

    // Menyimpan kunjungan baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'nullable|string|max:255',
            'no_hp' => 'required|string|max:15',
            'instansi' => 'required|string|max:255',
            'gender' => 'required|string|in:Laki-laki,Wanita',
            'tujuan' => 'required|string',
            'rincian' => 'nullable|string',
            'tanggal' => 'required|date',
            'lokasi' => 'required|string',
            'jam' => 'required|date_format:H:i',
            'bertemu' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $kunjungan = new Kunjungan();
        $kunjungan->nama = $request->input('nama');
        $kunjungan->alamat = $request->input('alamat');
        $kunjungan->no_hp = $request->input('no_hp');
        $kunjungan->instansi = $request->input('instansi');
        $kunjungan->gender = $request->input('gender');
        $kunjungan->tujuan = $request->input('tujuan');
        $kunjungan->rincian = $request->input('rincian');
        $kunjungan->tanggal = $request->input('tanggal');
        $kunjungan->lokasi = $request->input('lokasi');
        $kunjungan->jam = $request->input('jam');
        $kunjungan->bertemu = $request->input('bertemu');

        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $filename = time() . '.' . $photo->getClientOriginalExtension();
            $photo->storeAs('public/photos', $filename);
            $kunjungan->photo = $filename;
        }

        $kunjungan->save();

        return redirect()->route('admin.dashboard')->with('success', 'Data berhasil ditambahkan!');
    }

    // Menampilkan form untuk mengedit kunjungan
    public function edit(Kunjungan $kunjungan)
    {
        return view('admin.edit', compact('kunjungan'));
    }

    public function update(Request $request, $id)
    {
        $kunjungan = Kunjungan::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'instansi' => 'required|string|max:255',
            'tujuan' => 'required|string',
            'gender' => 'required|string',
            'tanggal' => 'required|date',
            'lokasi' => 'required|string',
            'jam' => 'required|date_format:H:i',
            'bertemu' => 'required|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // Sesuaikan dengan kebutuhan
        ]);

        $kunjungan->nama = $request->nama;
        $kunjungan->instansi = $request->instansi;
        $kunjungan->tujuan = $request->tujuan;
        $kunjungan->gender = $request->gender;
        $kunjungan->tanggal = $request->tanggal;
        $kunjungan->lokasi = $request->lokasi;
        $kunjungan->jam = $request->jam;
        $kunjungan->bertemu = $request->bertemu;

        if ($request->hasFile('photo')) {
            // Hapus foto lama jika ada
            if ($kunjungan->photo && file_exists(storage_path('app/public/' . $kunjungan->photo))) {
                unlink(storage_path('app/public/' . $kunjungan->photo));
            }

            // Simpan foto baru
            $file = $request->file('photo');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public', $filename);
            $kunjungan->photo = $filename;
        }

        $kunjungan->save();

        return redirect()->route('admin.dashboard')->with('success', 'Data tamu berhasil diupdate.');
    }
    // Menghapus kunjungan dari database
    public function destroy(Kunjungan $kunjungan)
    {
        if ($kunjungan->photo) {
            Storage::disk('public')->delete($kunjungan->photo);
        }

        $kunjungan->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Data berhasil dihapus!');
    }
}

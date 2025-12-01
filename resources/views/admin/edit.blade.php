@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h1 class="mt-4">Edit Data Tamu</h1>
    <form action="{{ route('admin.update', $kunjungan->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="nama">Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama', $kunjungan->nama) }}" required>
        </div>

        <div class="form-group">
            <label for="instansi">Instansi</label>
            <input type="text" name="instansi" class="form-control" value="{{ old('instansi', $kunjungan->instansi) }}" required>
        </div>

        <div class="form-group">
            <label for="tujuan">Tujuan</label>
            <select name="tujuan" class="form-control" required>
                <option value="" disabled>Pilih Tujuan</option>
                <option value="Rapat" {{ old('tujuan', $kunjungan->tujuan) == 'Rapat' ? 'selected' : '' }}>Rapat</option>
                <option value="Koordinasi" {{ old('tujuan', $kunjungan->tujuan) == 'Koordinasi' ? 'selected' : '' }}>Koordinasi</option>
                <option value="Kunjungan" {{ old('tujuan', $kunjungan->tujuan) == 'Kunjungan' ? 'selected' : '' }}>Kunjungan</option>
                <option value="Konsultasi/Permintaan Informasi (PPID)" {{ old('tujuan', $kunjungan->tujuan) == 'Konsultasi/Permintaan Informasi (PPID)' ? 'selected' : '' }}>Konsultasi/Permintaan Informasi (PPID)</option>
                <option value="Lain-lain" {{ old('tujuan', $kunjungan->tujuan) == 'Lain-lain' ? 'selected' : '' }}>Lain-lain</option>
            </select>
        </div>

        <div class="form-group">
            <label for="gender">Jenis Kelamin</label>
            <select name="gender" class="form-control" required>
                <option value="" disabled>Pilih Jenis Kelamin</option>
                <option value="Laki-laki" {{ old('gender', $kunjungan->gender) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                <option value="Wanita" {{ old('gender', $kunjungan->gender) == 'Wanita' ? 'selected' : '' }}>Wanita</option>
            </select>
        </div>

        <div class="form-group">
            <label for="tanggal">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $kunjungan->tanggal) }}" required>
        </div>

        <div class="form-group">
            <label for="jam">Jam</label>
            <input type="time" name="jam" class="form-control" value="{{ old('jam', $kunjungan->jam) }}" required>
        </div>

        <div class="form-group">
            <label for="bertemu">Bertemu Dengan</label>
            <select name="bertemu" class="form-control" required>
                <option value="" disabled>Pilih Salah Satu</option>
                <option value="Kepala Balai" {{ old('bertemu', $kunjungan->bertemu) == 'Kepala Balai' ? 'selected' : '' }}>Kepala Balai</option>
                <option value="Kepala Sub Bagian Umum/Kepala Tim Kerja Manajerial" {{ old('bertemu', $kunjungan->bertemu) == 'Kepala Sub Bagian Umum/Kepala Tim Kerja Manajerial' ? 'selected' : '' }}>Kepala Sub Bagian Umum/Kepala Tim Kerja Manajerial</option>
                <option value="Kepala Tim Kerja Penyuluhan Perikanan" {{ old('bertemu', $kunjungan->bertemu) == 'Kepala Tim Kerja Penyuluhan Perikanan' ? 'selected' : '' }}>Kepala Tim Kerja Penyuluhan Perikanan</option>
                <option value="PPID" {{ old('bertemu', $kunjungan->bertemu) == 'PPID' ? 'selected' : '' }}>Layanan Informasi Publik/PPID</option>
                <option value="Penanggung Jawab Instalasi" {{ old('bertemu', $kunjungan->bertemu) == 'Penanggung Jawab Instalasi' ? 'selected' : '' }}>Penanggung Jawab Instalasi</option>
            </select>
        </div>

        <div class="form-group">
            <label for="photo">Foto</label>
            @if ($kunjungan->photo)
                <div>
                    <img src="{{ asset('storage/' . $kunjungan->photo) }}" alt="Foto" style="width: 150px; height: auto;">
                </div>
            @endif
            <input type="file" name="photo" class="form-control">
            <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengubah foto.</small>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>
@endsection

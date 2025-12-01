@extends('layouts.admin')

@section('content')
    <div class="container">
        <h2>Detail Tamu di {{ ucfirst($lokasi) }}</h2>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table mr-1"></i>
                Data Tamu di {{ ucfirst($lokasi) }}
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Instansi</th>
                                <th>Tujuan</th>
                                <th>Rincian Keperluan</th>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th>Bertemu</th>
                                <th>Foto</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kunjungans as $kunjungan)
                                <tr>
                                    <td>{{ $kunjungan->nama }}</td>
                                    <td>{{ $kunjungan->instansi }}</td>
                                    <td>{{ $kunjungan->tujuan }}</td>
                                    <td>{{ $kunjungan->rincian }}</td>
                                    <td
                                        style="min-width: 120px; max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        {{ $kunjungan->tanggal }}</td>
                                    <td>{{ $kunjungan->jam }}</td>
                                    <td>{{ $kunjungan->bertemu }}</td>
                                    <td>
                                        @if ($kunjungan->photo)
                                            <img src="{{ Storage::url($kunjungan->photo) }}" alt="{{ $kunjungan->nama }}"
                                                style="width:150px; height: auto;">
                                        @else
                                            Tidak Ada Foto
                                        @endif
                                    </td>
                                    <td>
                                        <form action="{{ route('admin.destroy', $kunjungan->id) }}" method="POST"
                                            class="delete-form" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-danger btn-sm delete-quote-btn"
                                                onclick="confirmDelete(this)">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete(button) {
            const form = button.closest('.delete-form');
            Swal.fire({
                title: "Apakah Anda yakin?",
                text: "Anda tidak akan dapat mengembalikannya!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Ya, hapus!",
                cancelButtonText: "Batal"
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                    Swal.fire({
                        title: "Terhapus!",
                        text: "Data Anda telah dihapus.",
                        icon: "success",
                        timer: 1500,
                        showConfirmButton: false
                    });
                }
            });
        }
    </script>
@endsection

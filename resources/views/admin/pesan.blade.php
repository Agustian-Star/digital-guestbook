@extends('layouts.admin')

@section('content')
    <div class="main-container">
        <header class="header">
            <h1 class="app-name">Pesan Admin</h1>
        </header>

        <div class="container">
            <h2>Daftar Pesan</h2>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>No</th> <!-- Mengubah ID menjadi No untuk nomor urut -->
                        <th>Nama Tamu</th>
                        <th>Pesan</th>
                        <th class="text-nowrap">Tanggal</th>
                        <th class="text-nowrap">Jam</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pesan as $index => $p)
                        <tr>
                            <td>{{ $index + 1 }}</td> <!-- Menampilkan nomor urut -->
                            <td>{{ $p->nama_tamu ?? 'Anonim' }}</td>
                            <td>{{ $p->pesan }}</td>
                            <td class="text-nowrap">{{ \Carbon\Carbon::parse($p->tanggal)->format('d-m-Y') }}</td>
                            <td class="text-nowrap">{{ \Carbon\Carbon::parse($p->jam)->format('H:i') }}</td>
                            <td>
                                @if (!$p->is_read)
                                    <span class="badge badge-warning">Belum Dibaca</span>
                                @else
                                    <span class="badge badge-success">Sudah Dibaca</span>
                                @endif
                            </td>
                            <td>
                                @if (!$p->is_read)
                                    <form action="{{ route('pesan.markAsRead', $p->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-primary btn-sm">Tandai Sudah Dibaca</button>
                                    </form>
                                @endif
                                <!-- Form Hapus dengan class delete-form -->
                                <form action="{{ route('pesan.delete', $p->id) }}" method="POST" class="delete-form" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete(this)">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">Tidak ada pesan untuk ditampilkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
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
                    // Mengirimkan form setelah konfirmasi
                    form.submit();
                }
            });
        }
    </script>
@endsection

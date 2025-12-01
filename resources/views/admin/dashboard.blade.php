@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        <!-- Menampilkan Notifikasi Sukses -->
        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <!-- Judul Halaman -->
        <h1 class="mt-4">Dashboard Admin KA'RITA</h1>
        <!-- Breadcrumb -->
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
            <li class="breadcrumb-item active">Overview</li>
        </ol>

        <!-- Pesan Selamat Datang -->
        <div class="alert alert-info" role="alert">
            Selamat datang di halaman dashboard, Admin KA'RITA!
        </div>

   <!-- Card untuk menampilkan jumlah kunjungan hari ini dan statistik -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <!-- Kartu Tamu Hari Ini -->
        <div class="card bg-primary text-white h-100">
            <div class="card-body">
                <div class="card-body-icon">
                    <i class="fas fa-fw fa-user"></i>
                </div>
                <div class="mr-5">{{ $kunjunganHariIni }} Total Tamu Hari Ini</div>
            </div>
            <a class="card-footer text-white clearfix small z-1" href="#">
                <span class="float-left"></span>
                <span class="float-right">
                    <i class="fas fa-angle-right"></i>
                </span>
            </a>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <!-- Kartu Tamu di Sempur -->
        <div class="card bg-info text-white h-100">
            <div class="card-body">
                <div class="card-body-icon">
                    <i class="fas fa-fw fa-map-marker-alt"></i>
                </div>
                <div class="mr-5">{{ $tamuSempur }} Tamu di Sempur</div>
            </div>
            <a class="card-footer clearfix small z-1" href="{{ route('tamu.show', 'sempur') }}" style="color: black;">
                <span class="float-left">Lihat Detail</span>
                <span class="float-right">
                    <i class="fas fa-angle-right"></i>
                </span>
            </a>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <!-- Kartu Tamu di Cibalagung -->
        <div class="card bg-warning text-white h-100">
            <div class="card-body">
                <div class="card-body-icon">
                    <i class="fas fa-fw fa-map-marker-alt"></i>
                </div>
                <div class="mr-5">{{ $tamuCibalagung }} Tamu di Cibalagung</div>
            </div>
            <a class="card-footer clearfix small z-1" href="{{ route('tamu.show', 'cibalagung') }}" style="color: black;">
                <span class="float-left">Lihat Detail</span>
                <span class="float-right">
                    <i class="fas fa-angle-right"></i>
                </span>
            </a>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <!-- Kartu Tamu di Cijeruk -->
        <div class="card bg-danger text-white h-100">
            <div class="card-body">
                <div class="card-body-icon">
                    <i class="fas fa-fw fa-map-marker-alt"></i>
                </div>
                <div class="mr-5">{{ $tamuCijeruk }} Tamu di Cijeruk</div>
            </div>
            <a class="card-footer clearfix small z-1" href="{{ route('tamu.show', 'cijeruk') }}" style="color: black;">
                <span class="float-left">Lihat Detail</span>
                <span class="float-right">
                    <i class="fas fa-angle-right"></i>
                </span>
            </a>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <!-- Kartu Tamu di Depok -->
        <div class="card bg-success text-white h-100">
            <div class="card-body">
                <div class="card-body-icon">
                    <i class="fas fa-fw fa-map-marker-alt"></i>
                </div>
                <div class="mr-5">{{ $tamuDepok }} Tamu di Depok</div>
            </div>
            <a class="card-footer clearfix small z-1" href="{{ route('tamu.show', 'depok') }}" style="color: black;">
                <span class="float-left">Lihat Detail</span>
                <span class="float-right">
                    <i class="fas fa-angle-right"></i>
                </span>
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-4 col-md-6 mb-4">
            <!-- Kartu Statistik Tamu Hari Ini -->
            <div class="card bg-success text-white h-100">
                <div class="card-body">
                    <div class="card-body-icon">
                        <i class="fas fa-fw fa-chart-line"></i>
                    </div>
                    <div class="mr-5">Statistik Tamu Hari Ini:</div>
                    <ul>
                        @foreach ($statistikHariIni as $bertemu => $total)
                            <li>{{ $bertemu }}: {{ $total }} Tamu</li>
                        @endforeach
                    </ul>
                </div>
                <a class="card-footer text-white clearfix small z-1" href="#">
                    <span class="float-left"></span>
                    <span class="float-right">
                        <i class="fas fa-angle-right"></i>
                    </span>
                </a>
            </div>
        </div>

        <div class="row">
            @foreach (['Sempur', 'Cibalagung', 'Cijeruk', 'Depok'] as $lokasi)
                <div class="col-xl-3 col-md-6 mt-4">
                    <div class="card bg-primary text-white h-100 mb-4">
                        <div class="card-body">
                            <div class="card-body-icon">
                                <i class="fas fa-fw fa-info-circle"></i>
                            </div>
                            <div class="mr-5">Statistik Tamu di {{ $lokasi }} Hari Ini:</div>
                            <ul>
                                @foreach ($statistikLokasiTujuanHariIni[$lokasi] ?? [] as $data)
                                    <li>{{ $data->tujuan }}: {{ $data->total }} Tamu</li>
                                @endforeach
                            </ul>
                        </div>
                        <a class="card-footer text-white clearfix small z-1" href="#">
                            <span class="float-left"></span>
                            <span class="float-right">
                                <i class="fas fa-angle-right"></i>
                            </span>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>


        <!-- Tombol Tambah Kunjungan Baru -->
        <div class="row mb-4">
            <div class="col-md-16">
                <a href="{{ route('admin.create') }}" class="btn btn-primary mb-3">
                    <i class="fas fa-plus-circle"></i> Tambah Tamu
                </a>
            </div>
        </div>

        <!-- Form Pencarian -->
        <form method="GET" action="{{ route('admin.dashboard') }}" class="mb-4">
            <div class="form-group">
                <input type="text" class="form-control" name="search" placeholder="Cari..."
                    value="{{ request()->input('search') }}">
            </div>
            <button type="submit" class="btn btn-primary">Cari</button>
        </form>

        <!-- Tabel Buku Tamu -->
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table mr-1"></i>
                Data KA'RITA (Keseluruhan)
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
                                <th
                                    style="min-width: 120px; max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                    Tanggal</th>
                                <th>Jam</th>
                                <th>Bertemu</th>
                                <th style="width: 150px;">Foto</th>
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
                                    <td style="width: 150px; text-align: center;">
                                        @if ($kunjungan->photo)
                                            <img src="{{ Storage::url($kunjungan->photo) }}"
                                                alt="{{ $kunjungan->name }}" style="width:150px; height: auto;">
                                        @else
                                            Tidak Ada Foto
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.edit', $kunjungan->id) }}"
                                            class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('admin.destroy', $kunjungan->id) }}" method="POST"
                                            class="delete-form" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-danger delete-quote-btn"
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

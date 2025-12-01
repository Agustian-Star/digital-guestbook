<?php $__env->startSection('content'); ?>
    <div class="container-fluid">
        <!-- Menampilkan Notifikasi Sukses -->
        <?php if(session('success')): ?>
            <div class="alert alert-success" role="alert">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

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
                <div class="mr-5"><?php echo e($kunjunganHariIni); ?> Total Tamu Hari Ini</div>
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
                <div class="mr-5"><?php echo e($tamuSempur); ?> Tamu di Sempur</div>
            </div>
            <a class="card-footer clearfix small z-1" href="<?php echo e(route('tamu.show', 'sempur')); ?>" style="color: black;">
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
                <div class="mr-5"><?php echo e($tamuCibalagung); ?> Tamu di Cibalagung</div>
            </div>
            <a class="card-footer clearfix small z-1" href="<?php echo e(route('tamu.show', 'cibalagung')); ?>" style="color: black;">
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
                <div class="mr-5"><?php echo e($tamuCijeruk); ?> Tamu di Cijeruk</div>
            </div>
            <a class="card-footer clearfix small z-1" href="<?php echo e(route('tamu.show', 'cijeruk')); ?>" style="color: black;">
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
                <div class="mr-5"><?php echo e($tamuDepok); ?> Tamu di Depok</div>
            </div>
            <a class="card-footer clearfix small z-1" href="<?php echo e(route('tamu.show', 'depok')); ?>" style="color: black;">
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
                        <?php $__currentLoopData = $statistikHariIni; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bertemu => $total): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($bertemu); ?>: <?php echo e($total); ?> Tamu</li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
            <?php $__currentLoopData = ['Sempur', 'Cibalagung', 'Cijeruk', 'Depok']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lokasi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-xl-3 col-md-6 mt-4">
                    <div class="card bg-primary text-white h-100 mb-4">
                        <div class="card-body">
                            <div class="card-body-icon">
                                <i class="fas fa-fw fa-info-circle"></i>
                            </div>
                            <div class="mr-5">Statistik Tamu di <?php echo e($lokasi); ?> Hari Ini:</div>
                            <ul>
                                <?php $__currentLoopData = $statistikLokasiTujuanHariIni[$lokasi] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($data->tujuan); ?>: <?php echo e($data->total); ?> Tamu</li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>


        <!-- Tombol Tambah Kunjungan Baru -->
        <div class="row mb-4">
            <div class="col-md-16">
                <a href="<?php echo e(route('admin.create')); ?>" class="btn btn-primary mb-3">
                    <i class="fas fa-plus-circle"></i> Tambah Tamu
                </a>
            </div>
        </div>

        <!-- Form Pencarian -->
        <form method="GET" action="<?php echo e(route('admin.dashboard')); ?>" class="mb-4">
            <div class="form-group">
                <input type="text" class="form-control" name="search" placeholder="Cari..."
                    value="<?php echo e(request()->input('search')); ?>">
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
                            <?php $__currentLoopData = $kunjungans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kunjungan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($kunjungan->nama); ?></td>
                                    <td><?php echo e($kunjungan->instansi); ?></td>
                                    <td><?php echo e($kunjungan->tujuan); ?></td>
                                    <td><?php echo e($kunjungan->rincian); ?></td>
                                    <td
                                        style="min-width: 120px; max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        <?php echo e($kunjungan->tanggal); ?></td>
                                    <td><?php echo e($kunjungan->jam); ?></td>
                                    <td><?php echo e($kunjungan->bertemu); ?></td>
                                    <td style="width: 150px; text-align: center;">
                                        <?php if($kunjungan->photo): ?>
                                            <img src="<?php echo e(Storage::url($kunjungan->photo)); ?>"
                                                alt="<?php echo e($kunjungan->name); ?>" style="width:150px; height: auto;">
                                        <?php else: ?>
                                            Tidak Ada Foto
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="<?php echo e(route('admin.edit', $kunjungan->id)); ?>"
                                            class="btn btn-warning btn-sm">Edit</a>
                                        <form action="<?php echo e(route('admin.destroy', $kunjungan->id)); ?>" method="POST"
                                            class="delete-form" style="display:inline;">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="button" class="btn btn-danger delete-quote-btn"
                                                onclick="confirmDelete(this)">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
    <?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\Sitamu\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>
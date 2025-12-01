<?php $__env->startSection('content'); ?>
    <div class="main-container">
        <header class="header">
            <h1 class="app-name">Pesan Admin</h1>
        </header>

        <div class="container">
            <h2>Daftar Pesan</h2>

            <?php if(session('success')): ?>
                <div class="alert alert-success">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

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
                    <?php $__empty_1 = true; $__currentLoopData = $pesan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($index + 1); ?></td> <!-- Menampilkan nomor urut -->
                            <td><?php echo e($p->nama_tamu ?? 'Anonim'); ?></td>
                            <td><?php echo e($p->pesan); ?></td>
                            <td class="text-nowrap"><?php echo e(\Carbon\Carbon::parse($p->tanggal)->format('d-m-Y')); ?></td>
                            <td class="text-nowrap"><?php echo e(\Carbon\Carbon::parse($p->jam)->format('H:i')); ?></td>
                            <td>
                                <?php if(!$p->is_read): ?>
                                    <span class="badge badge-warning">Belum Dibaca</span>
                                <?php else: ?>
                                    <span class="badge badge-success">Sudah Dibaca</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if(!$p->is_read): ?>
                                    <form action="<?php echo e(route('pesan.markAsRead', $p->id)); ?>" method="POST" style="display:inline;">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="btn btn-primary btn-sm">Tandai Sudah Dibaca</button>
                                    </form>
                                <?php endif; ?>
                                <!-- Form Hapus dengan class delete-form -->
                                <form action="<?php echo e(route('pesan.delete', $p->id)); ?>" method="POST" class="delete-form" style="display:inline;">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete(this)">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7">Tidak ada pesan untuk ditampilkan.</td>
                        </tr>
                    <?php endif; ?>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\Sitamu\resources\views\admin\pesan.blade.php ENDPATH**/ ?>
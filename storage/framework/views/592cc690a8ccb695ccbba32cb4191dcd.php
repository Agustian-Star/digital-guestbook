<?php $__env->startSection('content'); ?>
    <div class="container">
        <h2>Detail Tamu di <?php echo e(ucfirst($lokasi)); ?></h2>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table mr-1"></i>
                Data Tamu di <?php echo e(ucfirst($lokasi)); ?>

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
                                    <td>
                                        <?php if($kunjungan->photo): ?>
                                            <img src="<?php echo e(Storage::url($kunjungan->photo)); ?>" alt="<?php echo e($kunjungan->nama); ?>"
                                                style="width:150px; height: auto;">
                                        <?php else: ?>
                                            Tidak Ada Foto
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <form action="<?php echo e(route('admin.destroy', $kunjungan->id)); ?>" method="POST"
                                            class="delete-form" style="display:inline;">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="button" class="btn btn-danger btn-sm delete-quote-btn"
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

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\Sitamu\resources\views/tamu/detail.blade.php ENDPATH**/ ?>
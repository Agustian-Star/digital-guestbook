<?php $__env->startSection('content'); ?>
    <div class="container mt-4">
        <?php if(session('success')): ?>
            <div class="alert alert-success">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <h2>Tambah Quotes</h2>
        <form id="quoteForm" action="<?php echo e(route('quotes.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label for="content">Isi Quotes</label>
                <textarea name="content" id="content" class="form-control" placeholder="Masukkan quotes di sini" rows="3" required></textarea>
                <?php $__errorArgs = ['content'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="text-danger"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
            <button type="submit" class="btn btn-primary">Tambah Quotes</button>
        </form>

        <h2 class="mt-4">Daftar Quotes</h2>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Quotes</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $quotes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $quote): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($quote->content); ?></td>
                        <td class="text-center">
                            <form action="<?php echo e(route('quote.showOnDashboard', $quote->id)); ?>" method="POST" style="display: inline;">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="btn btn-success show-quote-btn">Tampilkan di Dashboard</button>
                            </form>

                            <!-- Form untuk menghapus quote -->
                            <form action="<?php echo e(route('quotes.destroy', $quote->id)); ?>" method="POST" class="delete-form" style="display: inline;">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="button" class="btn btn-danger delete-quote-btn" onclick="confirmDelete(this)">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>

    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Password yang benar
        const correctPassword = 'sempur123';

        function askForPassword() {
            Swal.fire({
                title: 'Masukkan Password',
                input: 'password',
                inputLabel: 'Password untuk mengakses halaman ini',
                inputPlaceholder: 'Masukkan password',
                showCancelButton: true,
                confirmButtonText: 'Akses',
                cancelButtonText: 'Batal',
                preConfirm: (password) => {
                    if (password !== correctPassword) {
                        Swal.showValidationMessage('Password salah!');
                        return false;
                    }
                }
            }).then((result) => {
                if (!result.isConfirmed) {
                    window.location.href = '<?php echo e(route('admin.dashboard')); ?>'; // Alihkan ke halaman dashboard admin
                }
            });
        }

        // Panggil fungsi saat halaman dimuat
        window.onload = askForPassword;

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
                    // Notifikasi untuk penghapusan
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

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\Sitamu\resources\views\admin\quotes.blade.php ENDPATH**/ ?>
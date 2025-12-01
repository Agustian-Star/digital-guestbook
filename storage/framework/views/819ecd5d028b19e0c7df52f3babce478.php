<?php $__env->startSection('content'); ?>
    <div class="container">
        <h2>Tambah Tamu</h2>

        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('admin.store')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control" id="nama" name="nama" required>
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <input type="text" class="form-control" id="alamat" name="alamat">
            </div>

            <div class="mb-3">
                <label for="no_hp" class="form-label">No. HP</label>
                <input type="text" class="form-control" id="no_hp" name="no_hp" required>
            </div>

            <div class="mb-3">
                <label for="instansi" class="form-label">Instansi</label>
                <input type="text" class="form-control" id="instansi" name="instansi" required>
            </div>

            <div class="mb-3">
                <label for="gender" class="form-label">Jenis Kelamin</label>
                <select class="form-control" id="gender" name="gender" required>
                    <option value="" disabled selected>Pilih Jenis Kelamin</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Wanita">Wanita</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="tujuan" class="form-label">Tujuan</label>
                <select class="form-control" id="tujuan" name="tujuan" required>
                    <option value="" disabled selected>Pilih Tujuan</option>
                    <option value="Rapat">Rapat</option>
                    <option value="Koordinasi">Koordinasi</option>
                    <option value="Kunjungan">Kunjungan</option>
                    <option value="Konsultasi/Permintaan Informasi (PPID)">Konsultasi/Permintaan Informasi (PPID)</option>
                    <option value="Lain-lain">Lain-lain</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="rincian" class="form-label">Rincian Keperluan</label>
                <textarea class="form-control" id="rincian" name="rincian"></textarea>
            </div>

            <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" class="form-control" id="tanggal" name="tanggal" required>
            </div>

            <div class="mb-3">
                <label for="lokasi" class="form-label">Lokasi</label>
                <select class="form-control" name="lokasi" id="lokasi" required>
                    <option value="" disabled selected>Pilih lokasi</option>
                    <option value="Sempur">Kantor Sempur</option>
                    <option value="Cibalagung">Instalasi Cibalagung</option>
                    <option value="Depok">Instalasi Depok</option>
                    <option value="Cijeruk">Instalasi Cijeruk</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="jam" class="form-label">Jam</label>
                <input type="time" class="form-control" id="jam" name="jam" required>
            </div>

            <div class="mb-3">
                <label for="bertemu" class="form-label">Bertemu Dengan</label>
                <select class="form-control" id="bertemu" name="bertemu" required>
                    <option value="" disabled selected>Pilih salah satu</option>
                    <option value="Kepala Sub Bagian Umum/Ketua Tim Kerja Manajerial">Kepala Sub
                        Bagian
                        Umum/Ketua Tim Kerja Manajerial</option>
                    <option value="Kepala Tim Kerja Penyuluhan Perikanan">Ketua Tim Kerja Penyuluhan
                        Perikanan</option>
                    <option value="PPID">Layanan Informasi Publik/PPID</option>
                    <option value="Penanggung Jawab Instalasi Cibalagung">Penanggung Jawab Instalasi
                        Cibalagung</option>
                    <option value="Penanggung Jawab Instalasi Cijeruk">Penanggung Jawab Instalasi
                        Cijeruk</option>
                    <option value="Penanggung Jawab Instalasi Depok">Penanggung Jawab Instalasi Depok
                    </option>
                </select>
            </div>

            <div class="mb-3">
                <label for="photo" class="form-label">Foto</label>
                <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\Sitamu\resources\views\admin\create.blade.php ENDPATH**/ ?>
<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <h1 class="mt-4">Edit Data Tamu</h1>
    <form action="<?php echo e(route('admin.update', $kunjungan->id)); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="form-group">
            <label for="nama">Nama</label>
            <input type="text" name="nama" class="form-control" value="<?php echo e(old('nama', $kunjungan->nama)); ?>" required>
        </div>

        <div class="form-group">
            <label for="instansi">Instansi</label>
            <input type="text" name="instansi" class="form-control" value="<?php echo e(old('instansi', $kunjungan->instansi)); ?>" required>
        </div>

        <div class="form-group">
            <label for="tujuan">Tujuan</label>
            <select name="tujuan" class="form-control" required>
                <option value="" disabled>Pilih Tujuan</option>
                <option value="Rapat" <?php echo e(old('tujuan', $kunjungan->tujuan) == 'Rapat' ? 'selected' : ''); ?>>Rapat</option>
                <option value="Koordinasi" <?php echo e(old('tujuan', $kunjungan->tujuan) == 'Koordinasi' ? 'selected' : ''); ?>>Koordinasi</option>
                <option value="Kunjungan" <?php echo e(old('tujuan', $kunjungan->tujuan) == 'Kunjungan' ? 'selected' : ''); ?>>Kunjungan</option>
                <option value="Konsultasi/Permintaan Informasi (PPID)" <?php echo e(old('tujuan', $kunjungan->tujuan) == 'Konsultasi/Permintaan Informasi (PPID)' ? 'selected' : ''); ?>>Konsultasi/Permintaan Informasi (PPID)</option>
                <option value="Lain-lain" <?php echo e(old('tujuan', $kunjungan->tujuan) == 'Lain-lain' ? 'selected' : ''); ?>>Lain-lain</option>
            </select>
        </div>

        <div class="form-group">
            <label for="gender">Jenis Kelamin</label>
            <select name="gender" class="form-control" required>
                <option value="" disabled>Pilih Jenis Kelamin</option>
                <option value="Laki-laki" <?php echo e(old('gender', $kunjungan->gender) == 'Laki-laki' ? 'selected' : ''); ?>>Laki-laki</option>
                <option value="Wanita" <?php echo e(old('gender', $kunjungan->gender) == 'Wanita' ? 'selected' : ''); ?>>Wanita</option>
            </select>
        </div>

        <div class="form-group">
            <label for="tanggal">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="<?php echo e(old('tanggal', $kunjungan->tanggal)); ?>" required>
        </div>

        <div class="form-group">
            <label for="jam">Jam</label>
            <input type="time" name="jam" class="form-control" value="<?php echo e(old('jam', $kunjungan->jam)); ?>" required>
        </div>

        <div class="form-group">
            <label for="bertemu">Bertemu Dengan</label>
            <select name="bertemu" class="form-control" required>
                <option value="" disabled>Pilih Salah Satu</option>
                <option value="Kepala Balai" <?php echo e(old('bertemu', $kunjungan->bertemu) == 'Kepala Balai' ? 'selected' : ''); ?>>Kepala Balai</option>
                <option value="Kepala Sub Bagian Umum/Kepala Tim Kerja Manajerial" <?php echo e(old('bertemu', $kunjungan->bertemu) == 'Kepala Sub Bagian Umum/Kepala Tim Kerja Manajerial' ? 'selected' : ''); ?>>Kepala Sub Bagian Umum/Kepala Tim Kerja Manajerial</option>
                <option value="Kepala Tim Kerja Penyuluhan Perikanan" <?php echo e(old('bertemu', $kunjungan->bertemu) == 'Kepala Tim Kerja Penyuluhan Perikanan' ? 'selected' : ''); ?>>Kepala Tim Kerja Penyuluhan Perikanan</option>
                <option value="PPID" <?php echo e(old('bertemu', $kunjungan->bertemu) == 'PPID' ? 'selected' : ''); ?>>Layanan Informasi Publik/PPID</option>
                <option value="Penanggung Jawab Instalasi" <?php echo e(old('bertemu', $kunjungan->bertemu) == 'Penanggung Jawab Instalasi' ? 'selected' : ''); ?>>Penanggung Jawab Instalasi</option>
            </select>
        </div>

        <div class="form-group">
            <label for="photo">Foto</label>
            <?php if($kunjungan->photo): ?>
                <div>
                    <img src="<?php echo e(asset('storage/' . $kunjungan->photo)); ?>" alt="Foto" style="width: 150px; height: auto;">
                </div>
            <?php endif; ?>
            <input type="file" name="photo" class="form-control">
            <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengubah foto.</small>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\Sitamu\resources\views\admin\edit.blade.php ENDPATH**/ ?>
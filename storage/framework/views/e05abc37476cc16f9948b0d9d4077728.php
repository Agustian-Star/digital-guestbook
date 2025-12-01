<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
    <link rel="icon" href="<?php echo e(asset('img/logo.png')); ?>" type="image/png">
    <title>KA'RITA</title>
</head>

<body>
    <div class="main-container">
        <header class="header">
            <div class="logo-container">
                <img src="<?php echo e(asset('img/logo.png')); ?>" alt="logo" class="logo">
            </div>
            <div class="selamat">
                <h2>Selamat Datang Di Ka'Rita</h2>
                <h2>Balai Riset Perikanan Budidaya Air Tawar dan Penyuluhan Perikanan</h2>
            </div>
            <h1 class="app-name">KA'RITA</h1>
        </header>
        <form id="logoutForm" action="<?php echo e(route('logout')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <button type="submit" class="logout-button">Logout</button>
        </form>
        <div class="container">
            <form id="kunjunganForm" action="<?php echo e(route('kunjungan.store')); ?>" method="POST"
                enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div class="form-container">
                    <div class="form-left">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="nama">Nama</label>
                                <input type="text" name="nama" id="nama" placeholder="Tulis nama anda">
                            </div>
                            <div class="form-group">
                                <label for="alamat">Alamat</label>
                                <input type="text" name="alamat" id="alamat" placeholder="Tulis alamat anda">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="no_hp">No Telepon</label>
                                <input type="text" name="no_hp" id="no_hp" placeholder="Tulis nomor anda">
                            </div>
                            <div class="form-group">
                                <label for="instansi">Instansi/Asal</label>
                                <input type="text" name="instansi" id="instansi" placeholder="Tulis instansi anda">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="gender">Jenis Kelamin</label>
                                <select name="gender" id="gender">
                                    <option value="" disabled selected>Pilih salah satu</option>
                                    <option value="Laki-laki">Laki-Laki</option>
                                    <option value="Wanita">Wanita</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="tujuan">Keperluan</label>
                                <select name="tujuan" id="tujuan">
                                    <option value="" disabled selected>Pilih keperluan</option>
                                    <option value="Rapat">Rapat</option>
                                    <option value="Koordinasi">Koordinasi</option>
                                    <option value="Kunjungan">Kunjungan</option>
                                    <option value="Konsultasi/Permintaan Informasi (PPID)">Konsultasi/Permintaan
                                        Informasi (PPID)</option>
                                    <option value="Lain-lain">Lain-lain</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="rincian">Rincian Keperluan</label>
                                <textarea name="rincian" id="rincian" placeholder="Tulis rincian keperluan anda"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="tanggal">Tanggal</label>
                                <input type="text" name="tanggal" id="tanggal" readonly>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="lokasi">Lokasi</label>
                                <select name="lokasi" id="lokasi">
                                    <option value="" disabled selected>Pilih lokasi</option>
                                    <option value="Sempur">Kantor Sempur</option>
                                    <option value="Cibalagung">Instalasi Cibalagung</option>
                                    <option value="Depok">Instalasi Depok</option>
                                    <option value="Cijeruk">Instalasi Cijeruk</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="jam">Jam Kedatangan</label>
                                <input type="time" name="jam" id="jam">
                            </div>
                            <div class="form-group">
                                <label for="bertemu">Bertemu Dengan</label>
                                <select name="bertemu" id="bertemu">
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
                        </div>
                        <div class="form-group">
                            <button type="submit">Kirim</button>
                        </div>
                        <div id="quoteContainer" class="quote-container">
                            <?php if($quotes->isNotEmpty()): ?>
                                <?php
                                    $activeQuote = $quotes->where('is_active', true)->first();
                                ?>

                                <?php if($activeQuote): ?>
                                    <!-- Menampilkan quotes yang aktif -->
                                    <blockquote>
                                        <p><?php echo e($activeQuote->content); ?></p>
                                    </blockquote>
                                <?php else: ?>
                                    <!-- Jika tidak ada quotes yang aktif, tampilkan yang terakhir -->
                                    <blockquote>
                                        <p><?php echo e($quotes->last()->content); ?></p>
                                    </blockquote>
                                <?php endif; ?>
                            <?php else: ?>
                                <!-- Jika tidak ada quotes sama sekali -->
                                <blockquote>
                                    <p>Tidak ada quotes untuk ditampilkan saat ini.</p>
                                </blockquote>
                            <?php endif; ?>
                        </div>

                    </div>

                    <div class="form-right">
                        <!-- Bagian Kamera -->
                        <div class="camera-section">
                            <label for="photo">Foto Diri:</label>
                            <div id="cameraContainer">
                                <div class="camera-wrapper">
                                    <video id="video" width="100%"></video>
                                    <button type="button" id="capture">Ambil Foto</button>
                                    <canvas id="canvas" class="hidden"></canvas>
                                </div>
                                <div id="photoPreview" class="hidden">
                                    <h3>Foto Preview:</h3>
                                    <img id="photoPreviewImg" src="" alt="">
                                </div>
                                <input type="hidden" name="photo" id="photo">
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="<?php echo e(asset('js/notif.js')); ?>"></script>
    <script src="<?php echo e(asset('js/kamera.js')); ?>"></script>
    <script src="<?php echo e(asset('js/pesan.js')); ?>"></script>
    <script src="<?php echo e(asset('js/tanggal.js')); ?>"></script>
</body>

</html>
<?php /**PATH C:\laragon\www\Sitamu\resources\views\user\dashboard.blade.php ENDPATH**/ ?>
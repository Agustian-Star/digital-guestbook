<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?php echo e(route('admin.dashboard')); ?>">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-book"></i> <!-- Ikon buku tamu -->
        </div>
        <div class="sidebar-brand-text mx-3">KA'RITA</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item">
        <a class="nav-link" href="<?php echo e(route('admin.dashboard')); ?>">
            <i class="fas fa-fw fa-user-shield"></i>
            <span>Dashboard</span>
        </a>
    </li>
    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Nav Item - Daftar Kunjungan -->
    <li class="nav-item">
        <a class="nav-link" href="<?php echo e(route('admin.pesan')); ?>">
            <i class="fas fa-fw fa-envelope"></i>
            <span>Pesan</span>
               <?php if($unreadCount > 0): ?>
                <span class="badge badge-danger"><?php echo e($unreadCount); ?></span>
            <?php endif; ?>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Nav Item - Daftar Kunjungan -->
    <li class="nav-item">
        <a class="nav-link" href="#" data-toggle="collapse" data-target="#collapseStatistics" aria-expanded="true"
            aria-controls="collapseStatistics">
            <i class="fas fa-fw fa-chart-bar"></i>
            <span>Statistik</span>
        </a>
        <div id="collapseStatistics" class="collapse" aria-labelledby="headingOne" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Pilihan Statistik:</h6>
                <a class="collapse-item" href="<?php echo e(route('statistics', ['lokasi' => 'sempur'])); ?>">Sempur</a>
                <a class="collapse-item" href="<?php echo e(route('statistics', ['lokasi' => 'cibalagung'])); ?>">Instalasi
                    Cibalagung</a>
                <a class="collapse-item" href="<?php echo e(route('statistics', ['lokasi' => 'cijeruk'])); ?>">Instalasi Cijeruk</a>
                <a class="collapse-item" href="<?php echo e(route('statistics', ['lokasi' => 'depok'])); ?>">Instalasi Depok</a>
            </div>
        </div>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Nav Item - Quotes -->
    <li class="nav-item">
        <a class="nav-link" href="<?php echo e(route('admin.quotes')); ?>">
            <i class="fas fa-fw fa-quote-right"></i>
            <span>Quotes</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Nav Item - Pengaturan -->
    <li class="nav-item">
        <a class="nav-link" href="#" data-toggle="collapse" data-target="#collapseDownloadOptions"
            aria-expanded="true" aria-controls="collapseDownloadOptions">
            <i class="fas fa-fw fa-download"></i>
            <span>Download</span>
        </a>
        <div id="collapseDownloadOptions" class="collapse">
            <form action="<?php echo e(url('/export-report')); ?>" method="GET" class="border rounded p-3 bg-dark">
                <div class="form-group">
                    <label for="report_type" class="text-white font-weight-bold">Tipe Data</label>
                    <select name="report_type" id="report_type" class="form-control form-control-sm">
                        <option value="monthly">Bulanan</option>
                        <option value="annual">Tahunan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="lokasi" class="text-white font-weight-bold">Kantor/Instalasi</label>
                    <select name="lokasi" id="lokasi" class="form-control form-control-sm">
                        <option value="keseluruhan">Keseluruhan</option>
                        <option value="sempur">Sempur</option>
                        <option value="cibalagung">Cibalagung</option>
                        <option value="cijeruk">Cijeruk</option>
                        <option value="depok">Depok</option>
                    </select>
                </div>


                <!-- Monthly Options -->
                <div id="monthlyOptions" class="report-options">
                    <div class="form-group">
                        <label for="month" class="text-white font-weight-bold">Bulan</label>
                        <select name="month" id="month" class="form-control form-control-sm">
                            <option value="1">Januari</option>
                            <option value="2">Februari</option>
                            <option value="3">Maret</option>
                            <option value="4">April</option>
                            <option value="5">Mei</option>
                            <option value="6">Juni</option>
                            <option value="7">Juli</option>
                            <option value="8">Agustus</option>
                            <option value="9">September</option>
                            <option value="10">Oktober</option>
                            <option value="11">November</option>
                            <option value="12">Desember</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="year" class="text-white font-weight-bold">Tahun</label>
                        <select name="year" id="year" class="form-control form-control-sm">
                            <option value="2024">2024</option>
                            <option value="2023">2023</option>
                            <option value="2022">2022</option>

                        </select>
                    </div>
                </div>

                <!-- Annual Options -->
                <div id="annualOptions" class="report-options" style="display: none;">
                    <div class="form-group">
                        <label for="annual_year" class="text-white font-weight-bold">Tahun</label>
                        <select name="annual_year" id="annual_year" class="form-control form-control-sm">
                            <option value="2024">2024</option>
                            <option value="2023">2023</option>
                            <option value="2022">2022</option>

                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-sm">Download</button>
            </form>
        </div>
    </li>

    <script>
        document.getElementById('report_type').addEventListener('change', function() {
            var monthlyOptions = document.getElementById('monthlyOptions');
            var annualOptions = document.getElementById('annualOptions');
            if (this.value === 'monthly') {
                monthlyOptions.style.display = 'block';
                annualOptions.style.display = 'none';
            } else {
                monthlyOptions.style.display = 'none';
                annualOptions.style.display = 'block';
            }
        });
    </script>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Nav Item - Logout -->
    <li class="nav-item">
        <a class="nav-link" href="#"
            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fas fa-fw fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
        <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
            <?php echo csrf_field(); ?>
        </form>
    </li>
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
<?php /**PATH C:\laragon\www\Sitamu\resources\views\partials\sidebar.blade.php ENDPATH**/ ?>
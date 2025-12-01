    <?php

    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\KunjunganController;
    use App\Http\Controllers\AdminKunjunganController;
    use App\Http\Controllers\AuthController;
    use App\Http\Controllers\ChartController;
    use App\Http\Controllers\QuoteController;
    use App\Http\Controllers\NotificationController;
    use App\Http\Controllers\TamuController;
    use App\Http\Controllers\Auth\ForgotPasswordController;
    use App\Http\Controllers\Auth\ResetPasswordController;
    use Maatwebsite\Excel\Facades\Excel;
    use App\Exports\ReportExport;
    use Illuminate\Support\Facades\Log;

    Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');


    Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/export-report', function () {
        $reportType = request()->input('report_type');
        $lokasi = request()->input('lokasi');
        $month = request()->input('month');
        $year = request()->input('year') ?? request()->input('annual_year');
        $bertemu = request()->input('bertemu');

        // Array nama bulan
        $bulanNames = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        if (!$reportType) {
            return redirect()->back()->withErrors('Tipe laporan tidak valid.');
        }

        if ($reportType === 'monthly') {
            if (!$month || !$year || !in_array($month, range(1, 12)) || !is_numeric($year)) {
                Log::error('Bulan atau tahun tidak valid.');
                return redirect()->back()->withErrors('Bulan dan tahun tidak valid.');
            }

            // Ambil nama bulan dari array
            $namaBulan = $bulanNames[$month];

            return Excel::download(new ReportExport($reportType, $month, $year, $lokasi, $bertemu), "Tamu di $lokasi bulan $namaBulan $year.xlsx");
        } elseif ($reportType === 'annual') {
            if (!$year || !is_numeric($year)) {
                Log::error('Tahun tidak valid.');
                return redirect()->back()->withErrors('Tahun tidak valid.');
            }
            return Excel::download(new ReportExport($reportType, null, $year, $lokasi, $bertemu), "Tamu di $lokasi tahun $year.xlsx");
        } else {
            Log::error('Tipe laporan tidak valid.');
            return redirect()->back()->withErrors('Tipe laporan tidak valid.');
        }
    });

    Route::get('/', function () {
        return view('user.login');
    });

    Route::post('/pesan/store', [NotificationController::class, 'store'])->name('pesan.store');
    Route::get('/admin/pesan', [NotificationController::class, 'index'])->name('admin.pesan');
    Route::post('/pesan/{id}/markAsRead', [NotificationController::class, 'markAsRead'])->name('pesan.markAsRead');
    Route::delete('/pesan/{id}/delete', [NotificationController::class, 'delete'])->name('pesan.delete');

    // routes/web.php
    Route::get('admin/quotes', [QuoteController::class, 'index'])->name('admin.quotes');
    Route::post('admin/quotes', [QuoteController::class, 'store'])->name('quotes.store');
    Route::post('/quotes/{id}/show', [QuoteController::class, 'showOnDashboard'])->name('quote.showOnDashboard');
    Route::delete('/quotes/{id}', [QuoteController::class, 'destroy'])->name('quotes.destroy');


    Route::get('/tamu-cibalagung', [KunjunganController::class, 'showCibalagung'])->name('tamu.cibalagung');
    Route::get('/tamu-depok', [KunjunganController::class, 'showDepok'])->name('tamu.depok');
    Route::get('/tamu-cijeruk', [KunjunganController::class, 'showCijeruk'])->name('tamu.cijeruk');


    Route::get('admin/edit/{kunjungan}', [AdminKunjunganController::class, 'edit'])->name('admin.edit');
    Route::get('admin/create', [AdminKunjunganController::class, 'create'])->name('admin.create');
    Route::post('admin/store', [AdminKunjunganController::class, 'store'])->name('admin.store');
    Route::put('admin/update/{kunjungan}', [AdminKunjunganController::class, 'update'])->name('admin.update');
    Route::delete('admin/destroy/{kunjungan}', [AdminKunjunganController::class, 'destroy'])->name('admin.destroy');


    Route::get('/statistik/{lokasi}', [ChartController::class, 'index'])->name('statistics');

    Route::get('/tamu/{lokasi}', [TamuController::class, 'show'])->name('tamu.show');


    Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');

    // Proses login
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Halaman dashboard user setelah login (hanya untuk user yang terautentikasi)

    Route::get('/sirita', [QuoteController::class, 'showQuotes'])
        ->name('user.dashboard')
        ->middleware('auth:web');

    // Halaman dashboard admin setelah login (hanya untuk admin yang terautentikasi)
    Route::get('/admin/dashboard', [KunjunganController::class, 'dashboard'])
        ->name('admin.dashboard')
        ->middleware('auth:admin');

    // Route untuk menangani pengiriman form kunjungan
    Route::post('/submit-kunjungan', [KunjunganController::class, 'store'])->name('kunjungan.store');

    // Route untuk halaman sukses setelah form dikirim
    Route::get('/berhasil', function () {
        return view('user.success');
    })->name('success');

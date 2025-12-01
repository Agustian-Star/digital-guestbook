<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kunjungan;
use App\Models\PesanAdmin;
use App\Services\SmsService;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class KunjunganController extends Controller
{
    protected $smsService;

    public function __construct(SmsService $smsService)
    {
        $this->smsService = $smsService;
    }
    public function dashboard(Request $request)
    {
        // Mengambil data kunjungan hari ini dan mendatang
        $kunjunganHariIni = Kunjungan::whereDate('tanggal', '>=', today())->count();

        // Statistik kunjungan berdasarkan tujuan hari ini dan mendatang
        $statistikHariIni = Kunjungan::whereDate('tanggal', '>=', today())
            ->groupBy('bertemu')
            ->selectRaw('bertemu, count(*) as total')
            ->pluck('total', 'bertemu')
            ->toArray();

        // Statistik kunjungan berdasarkan lokasi dan tujuan hari ini dan mendatang
        $statistikLokasiTujuanHariIni = Kunjungan::whereDate('tanggal', '>=', today())
            ->selectRaw('lokasi, tujuan, count(*) as total')
            ->groupBy('lokasi', 'tujuan')
            ->get()
            ->groupBy('lokasi');

        // Menghitung total tamu berdasarkan lokasi untuk hari ini dan mendatang
        $tamuSempur = Kunjungan::where('lokasi', 'Sempur')->whereDate('tanggal', '>=', today())->count();
        $tamuCibalagung = Kunjungan::where('lokasi', 'Cibalagung')->whereDate('tanggal', '>=', today())->count();
        $tamuCijeruk = Kunjungan::where('lokasi', 'Cijeruk')->whereDate('tanggal', '>=', today())->count();
        $tamuDepok = Kunjungan::where('lokasi', 'Depok')->whereDate('tanggal', '>=', today())->count();

        // Mengambil data kunjungan berdasarkan lokasi untuk hari ini dan mendatang
        $kunjungansSempur = Kunjungan::where('lokasi', 'Sempur')->whereDate('tanggal', '>=', today())->paginate(10);
        $kunjungansCibalagung = Kunjungan::where('lokasi', 'Cibalagung')->whereDate('tanggal', '>=', today())->paginate(10);
        $kunjungansCijeruk = Kunjungan::where('lokasi', 'Cijeruk')->whereDate('tanggal', '>=', today())->paginate(10);
        $kunjungansDepok = Kunjungan::where('lokasi', 'Depok')->whereDate('tanggal', '>=', today())->paginate(10);

        // Ambil semua kunjungan tanpa melihat lokasi tertentu
        $kunjungans = Kunjungan::whereDate('tanggal', '>=', today())->paginate(20);

        // Mengembalikan tampilan dengan data yang diperlukan
        return view('admin.dashboard', compact(
            'kunjunganHariIni',
            'tamuSempur',
            'tamuCibalagung',
            'tamuCijeruk',
            'tamuDepok',
            'statistikHariIni',
            'statistikLokasiTujuanHariIni',
            'kunjungans',  // Jangan lupa tambahkan ini
            'kunjungansSempur',
            'kunjungansCibalagung',
            'kunjungansCijeruk',
            'kunjungansDepok'
        ));
    }


    public function showCibalagung(Request $request)
    {
        // Mengambil data kunjungan di Cibalagung
        $kunjungansCibalagung = Kunjungan::where('lokasi', 'Cibalagung')->paginate(10);

        // Mengembalikan tampilan dengan data yang diperlukan
        return view('admin.kunjungan_cibalagung', compact('kunjungansCibalagung'));
    }

    public function showDepok(Request $request)
    {
        // Mengambil data kunjungan di Depok
        $kunjungansDepok = Kunjungan::where('lokasi', 'Depok')->paginate(10);

        // Mengembalikan tampilan dengan data yang diperlukan
        return view('admin.kunjungan_depok', compact('kunjungansDepok'));
    }

    public function showCijeruk(Request $request)
    {
        // Mengambil data kunjungan di Cijeruk
        $kunjungansCijeruk = Kunjungan::where('lokasi', 'Cijeruk')->paginate(10);

        // Mengembalikan tampilan dengan data yang diperlukan
        return view('admin.kunjungan_cijeruk', compact('kunjungansCijeruk'));
    }


    public function store(Request $request)
    {
        // Validasi input
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'nullable|string|max:255',
            'no_hp' => ['required', 'string', 'max:15', 'regex:/^[0-9]+$/'],
            'instansi' => 'required|string|max:255',
            'gender' => 'required|string',
            'tujuan' => 'required|string',
            'rincian' => 'nullable|string',
            'tanggal' => 'required|date_format:d-m-Y|after_or_equal:today',
            'lokasi' => 'required|string',
            'jam' => 'required|date_format:H:i',
            'bertemu' => 'required|string',
            'photo' => 'nullable|string',
        ]);

        // Proses penyimpanan foto jika ada
        if ($request->has('photo') && !empty($request->photo)) {
            $validatedData['photo'] = $this->savePhoto($request->photo);
        }

        // Simpan data kunjungan
        Kunjungan::create($validatedData);

        // Simpan pesan admin
        PesanAdmin::create([
            'nama_tamu' => $request->nama,
            'pesan' => 'Tamu ingin bertemu dengan ' . $request->bertemu,
            'tanggal' => Carbon::createFromFormat('d-m-Y', $request->tanggal)->format('Y-m-d'),
            'jam' => $request->jam,
            'is_read' => false,
        ]);

        // Kirim SMS jika perlu
        $this->sendSmsNotification($request->bertemu);

        return redirect()->route('success')->with('success', 'Data berhasil disimpan!');
    }

    // Fungsi untuk menyimpan foto
    protected function savePhoto($photoData)
    {
        list($type, $photoData) = explode(';', $photoData);
        list(, $photoData) = explode(',', $photoData);
        $photoData = base64_decode($photoData);
        $fileName = time() . '.png';
        $filePath = 'photos/' . $fileName;
        Storage::disk('public')->put($filePath, $photoData);

        return $filePath;
    }

    // Fungsi untuk mengirim notifikasi SMS
    protected function sendSmsNotification($bertemu)
    {
        $messages = [];

        switch ($bertemu) {
            case 'Kepala Balai':
                $messages[] = [
                    'destinations' => [['to' => '6282190704011']],
                    'from' => $this->smsService->getSender(),
                    'text' => 'Halo, sudah ada tamu di depan yang sudah menunggu.'
                ];
                break;

            case 'PPID':
                $messages[] = [
                    'destinations' => [['to' => '6282122291240']],
                    'from' => $this->smsService->getSender(),
                    'text' => 'Halo, sudah ada tamu di depan yang sudah menunggu.'
                ];
                break;
        }

        if (!empty($messages)) {
            // Kirim SMS
            $this->smsService->sendSms($messages);
        }
    }
}

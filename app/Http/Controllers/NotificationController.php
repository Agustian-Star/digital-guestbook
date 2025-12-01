<?php

namespace App\Http\Controllers;

use App\Models\PesanAdmin;
use App\Models\Kunjungan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class NotificationController extends Controller
{
    public function store(Request $request)
{

    $request->validate([
        'bertemu' => 'required|string',
    ]);


    PesanAdmin::create([

        'is_read' => false,
    ]);

    return redirect()->back()->with('success', 'Pesan telah dikirim ke admin.');
}

public function index()
{
    $pesan = PesanAdmin::all();

    $unreadCount = PesanAdmin::where('is_read', false)->count();

    // Kirim data ke view
    return view('admin.pesan', compact('pesan', 'unreadCount'));
}

    public function markAsRead($id)
    {
        $pesan = PesanAdmin::find($id);
        if ($pesan) {
            $pesan->is_read = true;
            $pesan->save();
            return redirect()->back()->with('success', 'Pesan berhasil ditandai sebagai sudah dibaca.');
        }

        return redirect()->back()->with('error', 'Pesan tidak ditemukan.');
    }

    public function delete($id)
    {
        $pesan = PesanAdmin::find($id);
        if ($pesan) {
            $pesan->delete();
            return redirect()->back()->with('success', 'Pesan berhasil dihapus.');
        }

        return redirect()->back()->with('error', 'Pesan tidak ditemukan.');
    }
}

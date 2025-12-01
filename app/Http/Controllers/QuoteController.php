<?php

// app/Http/Controllers/QuoteController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quote;

class QuoteController extends Controller
{
    public function index()
    {
        $quotes = Quote::all();
        return view('admin.quotes', compact('quotes'));
    }

    public function showQuotes()
    {
        $quotes = Quote::all(); // Retrieve all quotes from the database
        return view('user.dashboard', compact('quotes')); // Pass the quotes to the view
    }


    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required|string|max:255',
        ]);

        // Nonaktifkan semua quotes yang aktif saat ini
        Quote::where('is_active', true)->update(['is_active' => false]);

        // Tambahkan quotes baru
        $quote = new Quote();
        $quote->content = $request->input('content');
        $quote->is_active = true; // Set aktif langsung
        $quote->save();

        // Set success message di session
        return redirect()->back()->with('success', 'Quotes berhasil ditambahkan dan diaktifkan.');
    }


    public function showOnDashboard($id)
    {
        // Nonaktifkan semua quotes yang aktif
        Quote::where('is_active', true)->update(['is_active' => false]);

        // Aktifkan quotes yang dipilih
        $quote = Quote::findOrFail($id);
        $quote->is_active = true;
        $quote->save();

        return redirect()->back()->with('success', 'Quotes berhasil ditampilkan di dashboard.');
    }

    public function destroy($id)
{
    // Cari quote berdasarkan ID
    $quote = Quote::findOrFail($id);

    // Hapus quote
    $quote->delete();

    // Redirect dengan pesan sukses
    return redirect()->back()->with('success', 'Quotes berhasil dihapus.');
}

}

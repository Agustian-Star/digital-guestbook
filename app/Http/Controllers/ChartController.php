<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChartController extends Controller
{
    public function index(Request $request, $lokasi)
    {

        $month = $request->input('month', date('m'));


        $monthlyData = DB::table('kunjungans')
            ->select(DB::raw('MONTH(tanggal) as month'), DB::raw('COUNT(*) as count'))
            ->where('lokasi', $lokasi)
            ->groupBy(DB::raw('MONTH(tanggal)'))
            ->get();

        $data = $monthlyData->keyBy('month')->map(function ($item) {
            return $item->count;
        })->toArray();

        $data = array_replace(array_fill(1, 12, 0), $data);


        $dailyData = DB::table('kunjungans')
            ->select(DB::raw('DAYOFWEEK(tanggal) as day'), DB::raw('COUNT(*) as count'))
            ->whereYear('tanggal', date('Y'))
            ->where('lokasi', $lokasi)
            ->groupBy(DB::raw('DAYOFWEEK(tanggal)'))
            ->get();

        $daily = $dailyData->keyBy('day')->map(function ($item) {
            return $item->count;
        })->toArray();

        $daily = array_replace(array_fill(1, 7, 0), $daily);


        $meetings = DB::table('kunjungans')
            ->select('bertemu', DB::raw('COUNT(*) as count'))
            ->where('lokasi', $lokasi)
            ->groupBy('bertemu')
            ->get()
            ->keyBy('bertemu')
            ->map(function ($item) {
                return $item->count;
            })->toArray();


        $meetingsLabels = array_keys($meetings);


        $purposes = DB::table('kunjungans')
            ->select('tujuan', DB::raw('COUNT(*) as count'))
            ->where('lokasi', $lokasi)
            ->groupBy('tujuan')
            ->get()
            ->keyBy('tujuan')
            ->map(function ($item) {
                return $item->count;
            })->toArray();


        $purposesLabels = array_keys($purposes);


        $genders = DB::table('kunjungans')
            ->select('gender', DB::raw('COUNT(*) as count'))
            ->where('lokasi', $lokasi)
            ->groupBy('gender')
            ->get()
            ->keyBy('gender')
            ->map(function ($item) {
                return $item->count;
            })->toArray();


        $gendersLabels = array_keys($genders); 

        return view('admin.statistics', [
            'monthlyData' => $data,
            'selectedMonth' => $month,
            'weeklyData' => $daily,
            'meetingsData' => $meetings,
            'meetingsLabels' => $meetingsLabels,
            'purposesData' => $purposes,
            'purposesLabels' => $purposesLabels,
            'gendersData' => $genders,
            'gendersLabels' => $gendersLabels,
            'lokasi' => $lokasi,
        ]);
    }
}

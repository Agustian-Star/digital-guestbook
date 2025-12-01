<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Exports\MonthlyReportExport;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    public function downloadExcel()
    {
        $fileName = 'monthly_report.xlsx';
        return Excel::download(new MonthlyReportExport, $fileName);
    }
}

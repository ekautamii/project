<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Exports\CutiExport;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExportCutiController extends Controller
{
    //
    public function export()
    {
        return Excel::download(new CutiExport, 'data-cuti.xlsx');
    }
}

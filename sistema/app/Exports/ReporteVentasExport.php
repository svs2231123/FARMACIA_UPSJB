<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

// Convierte la tabla Blade en un archivo .xlsx
class ReporteVentasExport implements FromView, ShouldAutoSize
{
    public function __construct(private array $data)
    {
    }

    public function view(): View
    {
        return view('principal.reports.excel', $this->data);
    }
}

<?php

namespace App\Http\Controllers\Captura;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\Evidence;
use App\Models\InvestmentAlternative;
use App\Models\JournalEntry;

class DashboardController extends Controller
{
    // Panel principal con el resumen del sistema
    public function index()
    {
        return view('captura.dashboard', [
            'cuentas' => Account::count(),
            'partidas' => JournalEntry::count(),
            'alternativas' => InvestmentAlternative::count(),
            'evidencias' => Evidence::count(),
            'ultimas' => JournalEntry::latest('date')->take(5)->get(),
        ]);
    }
}
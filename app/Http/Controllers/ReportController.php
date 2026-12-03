<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Reservation::with(['customer', 'table']);

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('reservation_time', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }

        $reports = $query->orderBy('reservation_time', 'asc')->get();

        return view('reports.index', compact('reports'));
    }
}
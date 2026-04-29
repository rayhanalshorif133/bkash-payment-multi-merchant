<?php

namespace App\Http\Controllers;

use App\Models\ChargeLog;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ChargeLogController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = ChargeLog::query();

            // Apply Date Filters
            if (!empty($request->start_date)) {
                $query->whereDate('charge_date', '>=', $request->start_date);
            }

            if (!empty($request->end_date)) {
                $query->whereDate('charge_date', '<=', $request->end_date);
            }

            // Default sorting
            $query->orderBy('charge_date', 'desc');

            return DataTables::of($query)
                ->addIndexColumn() // Optional: if you prefer DT's built-in indexing
                ->make(true);
        }
        
        return view('charge-log');
    }
}
<?php

namespace App\Domains\Core\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        return view('core.dashboard');
    }

    public function budgetGapIndex()
    {
        $fiscalCode = request('fiscal_code', '2081/82');
        

        $rows = DB::table('programs as p')
            ->leftJoin('program_budgets as b', function ($join) use ($fiscalCode) {
                $join
                    ->on('b.program_id', '=', 'p.id')
                    ->where('b.fiscal_code', '=', $fiscalCode);
            })
            ->select([
                'p.id as program_id',
                'p.name_en',
                'p.name_ne',
                'b.fiscal_code',
                'b.allocated_budget',
                'b.revised_budget',
                'b.expenditure',
                DB::raw('COALESCE(b.revised_budget, b.allocated_budget) as effective_budget'),
                DB::raw('(COALESCE(b.revised_budget, b.allocated_budget) - COALESCE(b.expenditure,0)) as budget_gap'),
                DB::raw('CASE
                        WHEN COALESCE(b.revised_budget, b.allocated_budget) > 0
                        THEN ROUND((COALESCE(b.expenditure,0) / COALESCE(b.revised_budget, b.allocated_budget)) * 100, 2)
                        ELSE 0
                     END as utilization_percent'),
            ])
            ->orderByDesc('budget_gap')
            ->get();

        return view('core.dashboard', compact('rows', 'fiscalCode'));
    }
}
// budgetGapIndex

// 4) One real example (how it calculates)

// If:

// allocated_budget = 5000000.00

// revised_budget = 5500000.00

// expenditure = 4725000.00

// Then:

// effective_budget = 5500000.00

// budget_gap = 5500000 - 4725000 = 775000.00

// utilization = 4725000 / 5500000 * 100 = 85.91%
<?php

// namespace App\Domains\Core\Http\Controllers;
// use App\Http\Controllers\Controller;
// use App\Domains\Core\Models\Department;

// class DashboardController extends Controller
// {
//     /**
//      * Show the departments dashboard.
//      *
//      * @return \Illuminate\View\View
//      */
//     public function dashboard()
//     {
//         // Fetch all departments
//         $departments = Department::all();

//         // Pass departments to the dashboard view
//         return view('core.dashboard', compact('departments'));
//     }

//     public function show(Department $department)
// {
//     return view('core.department.show', compact('department'));
// }

// }

namespace App\Domains\Core\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Domains\Core\Models\Department;

class DashboardController extends Controller
{
    // Main dashboard
    public function dashboard()
    {
        $departments = Department::all();
        return view('core.dashboard', compact('departments'));
    }

    // AJAX: Get data for a specific department
    public function getDepartmentData($id)
    {
        $department = Department::with(['programs.sector.subSectors'])->findOrFail($id);

        $programs = $department->programs->pluck('name')->toArray();
        $counts = $department->programs->map(fn($p) => rand(10, 100))->toArray(); // dummy values

        return response()->json([
            'department' => $department,
            'programs' => $programs,
            'counts' => $counts
        ]);
    }
}


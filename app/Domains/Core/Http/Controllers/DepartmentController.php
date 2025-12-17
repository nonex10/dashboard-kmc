<?php

namespace App\Domains\Core\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Domains\Core\Models\Department;

class DepartmentController extends Controller
{
    /**
     * Display a listing of all departments
     */
    public function index()
    {
        // Full 16 departments
        $departments = [
            1  => ['name_en' => 'ADMINISTRATION DEPARTMENT', 'name_ne' => 'प्रशासन विभाग'],
            2  => ['name_en' => 'DEPARTMENT OF REVENUE', 'name_ne' => 'राजश्व विभाग'],
            3  => ['name_en' => 'DEPARTMENT OF PUBLIC WORK', 'name_ne' => 'सार्वजनिक निर्माण विभाग'],
            4  => ['name_en' => 'DEPARTMENT OF URBAN DEVELOPMENT', 'name_ne' => 'सहरी विकास विभाग'],
            5  => ['name_en' => 'DEPARTMENT OF LAW AND HUMAN RIGHTS', 'name_ne' => 'कानुन तथा मानव अधिकार विभाग'],
            6  => ['name_en' => 'DEPARTMENT OF SOCIAL DEVELOPMENT', 'name_ne' => 'सामाजिक विकास विभाग'],
            7  => ['name_en' => 'DEPARTMENT OF FINANCE', 'name_ne' => 'वित्त विभाग'],
            8  => ['name_en' => 'COOPERATIVE DEPARTMENT', 'name_ne' => 'सहकारी विभाग'],
            9  => ['name_en' => 'DEPARTMENT OF EDUCATION', 'name_ne' => 'शिक्षा विभाग'],
            10 => ['name_en' => 'ENVIRONMENT DEPARTMENT', 'name_ne' => 'वातावरण विभाग'],
            11 => ['name_en' => 'DEPARTMENT OF HEALTH', 'name_ne' => 'स्वास्थ्य विभाग'],
            12 => ['name_en' => 'DEPARTMENT OF INFORMATION TECHNOLOGY', 'name_ne' => 'सूचना प्रविधि विभाग'],
            13 => ['name_en' => 'DISASTER MANAGEMENT DEPARTMENT', 'name_ne' => 'विपद व्यवस्थापन विभाग'],
            14 => ['name_en' => 'DEPARTMENT OF HERITAGE AND TOURISM', 'name_ne' => 'सम्पदा तथा पर्यटन विभाग'],
            15 => ['name_en' => 'DEPARTMENT OF AGRICULTURE AND LIVESTOCK', 'name_ne' => 'कृषि तथा पशुपंक्षी विभाग'],
            16 => ['name_en' => 'PARK AND GREENERY PROMOTION PROJECT', 'name_ne' => 'पार्क तथा हरियाली प्रवर्द्धन परियोजना'],
        ];

        return view('core.department.index', compact('departments'));
    }

    /**
     * Display a specific department
     */
    public function show($id)
    {
        // Full 16 departments
        $departments = [
            1  => ['name_en' => 'ADMINISTRATION DEPARTMENT', 'name_ne' => 'प्रशासन विभाग'],
            2  => ['name_en' => 'DEPARTMENT OF REVENUE', 'name_ne' => 'राजश्व विभाग'],
            3  => ['name_en' => 'DEPARTMENT OF PUBLIC WORK', 'name_ne' => 'सार्वजनिक निर्माण विभाग'],
            4  => ['name_en' => 'DEPARTMENT OF URBAN DEVELOPMENT', 'name_ne' => 'सहरी विकास विभाग'],
            5  => ['name_en' => 'DEPARTMENT OF LAW AND HUMAN RIGHTS', 'name_ne' => 'कानुन तथा मानव अधिकार विभाग'],
            6  => ['name_en' => 'DEPARTMENT OF SOCIAL DEVELOPMENT', 'name_ne' => 'सामाजिक विकास विभाग'],
            7  => ['name_en' => 'DEPARTMENT OF FINANCE', 'name_ne' => 'वित्त विभाग'],
            8  => ['name_en' => 'COOPERATIVE DEPARTMENT', 'name_ne' => 'सहकारी विभाग'],
            9  => ['name_en' => 'DEPARTMENT OF EDUCATION', 'name_ne' => 'शिक्षा विभाग'],
            10 => ['name_en' => 'ENVIRONMENT DEPARTMENT', 'name_ne' => 'वातावरण विभाग'],
            11 => ['name_en' => 'DEPARTMENT OF HEALTH', 'name_ne' => 'स्वास्थ्य विभाग'],
            12 => ['name_en' => 'DEPARTMENT OF INFORMATION TECHNOLOGY', 'name_ne' => 'सूचना प्रविधि विभाग'],
            13 => ['name_en' => 'DISASTER MANAGEMENT DEPARTMENT', 'name_ne' => 'विपद व्यवस्थापन विभाग'],
            14 => ['name_en' => 'DEPARTMENT OF HERITAGE AND TOURISM', 'name_ne' => 'सम्पदा तथा पर्यटन विभाग'],
            15 => ['name_en' => 'DEPARTMENT OF AGRICULTURE AND LIVESTOCK', 'name_ne' => 'कृषि तथा पशुपंक्षी विभाग'],
            16 => ['name_en' => 'PARK AND GREENERY PROMOTION PROJECT', 'name_ne' => 'पार्क तथा हरियाली प्रवर्द्धन परियोजना'],
        ];

        // If invalid ID, show 404
        abort_if(!isset($departments[$id]), 404);

        $department = $departments[$id];

        // Dummy programs/sectors/sub-sectors
        $programs = [
            ['name' => 'Program A', 'sector' => 'Sector 1', 'subSectors' => ['Sub1', 'Sub2']],
            ['name' => 'Program B', 'sector' => 'Sector 2', 'subSectors' => ['Sub3']],
            ['name' => 'Program C', 'sector' => 'Sector 3', 'subSectors' => []],
        ];

        // Dummy chart data (replace with real data later)
        $chartData = [
            'labels' => ['Program A', 'Program B', 'Program C'],
            'values' => [rand(10,100), rand(10,100), rand(10,100)]
        ];

        return view('core.department.show', compact('department', 'programs', 'chartData'));
    }
}

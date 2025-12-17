<?php

namespace App\Domains\Core\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Domains\Core\Models\SubSector;
use App\Domains\Core\Http\Requests\SubSectorRequest;
use App\Domains\Core\Models\Sector;

class SubSectorController extends Controller
{
    protected string $model = SubSector::class;
    protected string $viewPath = 'core.sub_sector';

    public function index()
    {
        $subSectors = SubSector::get();
        $sectors = Sector::all(); // for dropdown
        $subSectors = SubSector::with('sector')->get(); // for table

        return view($this->viewPath . '.index', compact('sectors', 'subSectors' , 'subSectors'));
    }

     public function create()
    {
        $sectors = Sector::all(); // for dropdown

        $sub_sectors = [
            ['name_en' => 'Agriculture', 'name_ne' => 'कृषि'],
            ['name_en' => 'Industry', 'name_ne' => 'उद्योग'],
            ['name_en' => 'Tourism', 'name_ne' => 'पर्यटन'],
            ['name_en' => 'Cooperative', 'name_ne' => 'सहकारी'],
            ['name_en' => 'Finance Region/Area', 'name_ne' => 'वित्तीय क्षेत्र'],
            ['name_en' => 'Livestock Development', 'name_ne' => 'पशुपन्छी विकास'],
            ['name_en' => 'Commerce', 'name_ne' => 'वाणिज्य'],
            ['name_en' => 'Education', 'name_ne' => 'शिक्षा'],
            ['name_en' => 'Health', 'name_ne' => 'स्वास्थ्य'],
            ['name_en' => 'Water Supply and Sanitation', 'name_ne' => 'खानेपानी तथा सरसफाई'],
            ['name_en' => 'Language and Culture', 'name_ne' => 'भाषा तथा संस्कृति'],
            // Add remaining sub-sectors here if needed
        ];

        return view($this->viewPath . '.create', compact('sectors', 'sub_sectors'));
    }

    public function store(SubSectorRequest $request)
    {
        try {
            $data = $request->all();
            SubSector::create($data);

            return redirect()
                ->route('sub-sectors.index')
                ->with('message', class_basename($this->model) . ' created successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', class_basename($this->model) . ' already exists. ' . $e->getMessage());
        }
    }
}
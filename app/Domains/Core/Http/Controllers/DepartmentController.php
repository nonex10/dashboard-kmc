<?php

namespace App\Domains\Core\Http\Controllers;

 
 
use App\Domains\Core\Models\Program;
use App\Http\Controllers\Controller;
use App\Domains\Core\Models\Department;
 
use App\Domains\Core\Http\Requests\DepartmentRequest;

class DepartmentController extends Controller
{
   
    protected string $model = Department::class;
    protected string $viewPath = 'core.department';
    // protected ?string $formRequest = ProgramRequest::class;
    // protected array $with = ['department'];
    // protected ?string $permissionPrefix = 'programs';  // Spatie

    public function index()
    {
        $programs = Program::with('department')->get();

        $departments = Department::get();
 
        return view($this->viewPath . '.index', compact('departments', 'programs'));
    }

    public function create()
    {
        $programs = Program::with('department')->get();

        $departments = Department::get();
 
        return view($this->viewPath . '.index', compact('git', 'programs'));
    }

    public function store(DepartmentRequest $request)
    {
        try {
            $data = $request->all();
            Department::create($data);

            return redirect()
                ->route('departments.index')
                ->with('message', class_basename($this->model) . ' created successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', class_basename($this->model) . ' already exits.' . $e->getMessage());
        }
    }
}

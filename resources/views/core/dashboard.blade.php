
@extends('core.layout.app')

@section('content')
<div class="container-fluid" style="font-family: 'Times New Roman', Times, serif;">
    <h1 class="h3 mb-4 text-gray-800">Departments Dashboard</h1>

    <div class="row">
        @foreach($departments as $department)
            <div class="col-xl-3 col-md-4 col-sm-6 mb-4">
                <a href="{{ route('departments.show', $department->id) }}" class="text-decoration-none">
                    <div class="card shadow h-100 py-2 border-left-primary">
                        <div class="card-body text-center">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                {{ $department['code'] ?? $department->code }}
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $department['name_en'] ?? $department->name_en }}
                            </div>
                            <div class="text-muted small">
                                {{ $department['name_ne'] ?? $department->name_ne }}
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</div>
@endsection

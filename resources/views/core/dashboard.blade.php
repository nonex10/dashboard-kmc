@extends('core.layout.app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
    </div>

    <!-- Content Row -->
    <div class="row">

           <div class="col-lg-12">
            <h5>Program Budget Gap (FY: {{ $fiscalCode }})</h5>

<table class="table table-bordered table-sm">
    <thead>
        <tr>
            <th>#</th>
            <th>Program</th>
            <th>Allocated</th>
            <th>Revised</th>
            <th>Effective</th>
            <th>Expenditure</th>
            <th>Gap</th>
            <th>Utilization %</th>
        </tr>
    </thead>
    <tbody>
        @foreach($rows as $i => $r)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $r->name_ne ?? $r->name_en }}</td>
                <td>{{ number_format((float)($r->allocated_budget ?? 0), 2) }}</td>
                <td>{{ $r->revised_budget === null ? '-' : number_format((float)$r->revised_budget, 2) }}</td>
                <td>{{ number_format((float)($r->effective_budget ?? 0), 2) }}</td>
                <td>{{ number_format((float)($r->expenditure ?? 0), 2) }}</td>
                <td><strong>{{ number_format((float)($r->budget_gap ?? 0), 2) }}</strong></td>
                <td>{{ number_format((float)($r->utilization_percent ?? 0), 2) }}%</td>
            </tr>
        @endforeach
    </tbody>
</table>

           </div>
    </div>
@endsection

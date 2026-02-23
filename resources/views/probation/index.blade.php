@extends('layouts.main')

@section('content')
    <div class="container-fluid">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-0">Probation Management</h4>
                <small class="text-muted">HRM / Probation Management</small>
            </div>
            <a href="#" data-bs-toggle="modal" data-bs-target="#add_employee" class="btn btn-orange">
                + Add New Employee
            </a>
        </div>
        
        <!-- CARD -->
        <div class="card shadow-sm">
            <div class="card-body">




                <!-- TABLE -->


                <!-- SEARCH -->
                {{-- <div class="d-flex justify-content-end mb-3">
                    <input type="text" id="probationSearch" class="form-control w-25" placeholder="Search employee name">
                </div> --}}

                <div class="table-responsive">
                    <table id="probationTable"  class="table table-bordered table-hover align-middle text-center">

                        <thead class="table-light">
                            <tr>
                                <th>Emp ID</th>
                                <th>Name</th>
                                <th>Designation</th>
                                <th>Joining Date</th>
                                <th>Probation End Date</th>
                                <th>Status</th>
                                <th>Action</th>
                                <th>Clear</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($employees as $employee)
                                @php
                                    $onProbation =
                                        $employee->probation_end_date && now()->lte($employee->probation_end_date);
                                @endphp

                                <tr>

                                    <td>
                                        EMP-{{ str_pad($employee->id, 3, '0', STR_PAD_LEFT) }}
                                    </td>

                                    <td>
                                        {{ $employee->firstname }} {{ $employee->lastname }}
                                    </td>

                                    <td>
                                        {{ $employee->designation ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $employee->joining_date?->format('d M Y') ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $employee->probation_end_date?->format('d M Y') ?? '-' }}
                                    </td>

                                    <td>
                                        @if ($onProbation)
                                            <span class="badge bg-warning">On Probation</span>
                                        @else
                                            <span class="badge bg-success">Completed</span>
                                        @endif
                                    </td>

                                    <td>
                                        <button class="btn btn-sm btn-outline-primary viewEmployeeBtn"
                                            data-id="{{ $employee->id }}">
                                            <i class="fa-solid fa-eye"></i> 
                                        </button>
                                    </td>

                                    <td>
                                        <button class="btn btn-sm btn-success clearProbationBtn"
                                            data-id="{{ $employee->id }}">
                                            <i class="fa-solid fa-broom"></i>
                                        </button>
                                    </td>

                                </tr>

                            @empty
                                <tr>
                                    <td colspan="8" class="text-muted text-center py-4">
                                        No employees found
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>




            </div>
        </div>
        
    </div>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    @include('modal.ViewEmployee')
    @include('modal.AddEmployee')
    <script>
        document.addEventListener('click', function(e) {

            if (e.target.closest('.viewEmployeeBtn')) {

                let id = e.target.closest('.viewEmployeeBtn').dataset.id;

                fetch('/employee/' + id + '/view')
                    .then(res => res.json())
                    .then(emp => {

                        document.getElementById('m_emp_id').textContent =
                            'EMP-' + String(emp.id).padStart(3, '0');

                        document.getElementById('m_department').textContent =
                            emp.department ?? '-';

                        document.getElementById('m_joining').textContent =
                            formatDate(emp.joining_date);

                        document.getElementById('m_prob_start').textContent =
                            formatDate(emp.joining_date);

                        document.getElementById('m_prob_end').textContent =
                            emp.probation_end_date ?
                            formatDate(emp.probation_end_date) :
                            '-';

                        let onProbation =
                            emp.probation_end_date &&
                            new Date(emp.probation_end_date) > new Date();

                        document.getElementById('m_status_badge').innerHTML =
                            onProbation ?
                            '<span class="badge bg-warning">On Probation</span>' :
                            '<span class="badge bg-success">Completed</span>';

                        let duration = emp.probation_end_date ?
                            monthDiff(emp.joining_date, emp.probation_end_date) :
                            0;

                        document.getElementById('m_duration').textContent =
                            duration + ' Months';

                        // Store ID for extend
                        document.getElementById('extendBtn').dataset.id = emp.id;

                        new bootstrap.Modal(document.getElementById('view_employee')).show();
                    });
            }
        });

        function formatDate(date) {
            if (!date) return '-';
            return new Date(date).toLocaleDateString('en-GB', {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            });
        }

        function monthDiff(d1, d2) {
            let date1 = new Date(d1);
            let date2 = new Date(d2);
            return (date2.getFullYear() - date1.getFullYear()) * 12 +
                (date2.getMonth() - date1.getMonth());
        }
    </script>
    <script src="{{ asset('js/probation.js') }}"></script>
@endsection

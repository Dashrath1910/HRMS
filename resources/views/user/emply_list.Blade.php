@extends('layouts.main')
@section('content')
    <!-- Breadcrumb -->
    <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
        <div class="my-auto mb-2">
            <h2 class="mb-1">Employee List</h2>

        </div>
        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
            <div class="me-2 mb-2">

            </div>
            <div class="me-2 mb-2">
                <div class="dropdown">
                    <a href="javascript:void(0);" class="dropdown-toggle btn btn-white d-inline-flex align-items-center"
                        data-bs-toggle="dropdown">
                        <i class="fa-solid fa-file-arrow-down p-1"></i>Export
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end p-3">
                        <li>
                            <a href="#" id="exportPdf" class="dropdown-item rounded-1">
                                <i class="fa-solid fa-file-pdf"></i>Export as PDF
                            </a>
                        </li>
                        <li>
                            <a href="#" id="exportExcel" class="dropdown-item rounded-1">
                                <i class="fa-solid fa-file-excel"></i>Export as Excel
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="mb-2">
                <a href="#" data-bs-toggle="modal" data-bs-target="#add_employee"
                    class="btn btn-primary d-flex align-items-center"><i class="fa-solid fa-users me-2"></i>Add
                    Employee</a>
            </div>
            <div class="head-icons ms-2">
                {{-- <a href="javascript:void(0);" class="" data-bs-toggle="tooltip" data-bs-placement="top"
                    data-bs-original-title="Collapse" id="collapse-header">
                    <i class="ti ti-chevrons-up"></i>
                </a> --}}
            </div>
        </div>
    </div>
    <!-- /Breadcrumb -->

    <div class="row">
        <!-- Total Plans -->
        <div class="col-lg-3 col-md-6 d-flex">
            <div class="card flex-fill">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center overflow-hidden">
                        <div>
                            <span class="avatar avatar-lg bg-dark rounded-circle"><i
                                    class="fa-solid fa-user-group"></i></span>
                        </div>
                        <div class="ms-2 overflow-hidden">
                            <p class="fs-12 fw-medium mb-1 text-truncate">
                                Total Employee
                            </p>
                            <h4>{{ \App\Models\User::where('role', 'employee')->count() }}</h4>
                        </div>
                    </div>
                    <div>

                    </div>
                </div>
            </div>
        </div>
        <!-- /Total Plans -->

        <!-- Total Plans -->
        <div class="col-lg-3 col-md-6 d-flex">
            <div class="card flex-fill">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center overflow-hidden">
                        <div>
                            <span class="avatar avatar-lg bg-success rounded-circle"><i
                                    class="fa-solid fa-check"></i></span>
                        </div>
                        <div class="ms-2 overflow-hidden">
                            <p class="fs-12 fw-medium mb-1 text-truncate">
                                Active
                            </p>
                            <h4>{{ $employees->where('status', 1)->count() }}</h4>
                        </div>
                    </div>
                    <div>

                    </div>
                </div>
            </div>
        </div>
        <!-- /Total Plans -->

        <!-- Inactive Plans -->
        <div class="col-lg-3 col-md-6 d-flex">
            <div class="card flex-fill">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center overflow-hidden">
                        <div>
                            <span class="avatar avatar-lg bg-danger rounded-circle"><i class="fa-solid fa-xmark"></i></span>
                        </div>
                        <div class="ms-2 overflow-hidden">
                            <p class="fs-12 fw-medium mb-1 text-truncate">
                                InActive
                            </p>
                            <h4>{{ $employees->where('status', 0)->count() }}</h4>
                        </div>
                    </div>
                    <div>

                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 d-flex">
            <div class="card flex-fill">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center overflow-hidden">
                        <div>
                            <span class="avatar avatar-lg bg-info rounded-circle"><i class="fa-solid fa-plus"></i></span>
                        </div>
                        <div class="ms-2 overflow-hidden">
                            <p class="fs-12 fw-medium mb-1 text-truncate">
                                New Joiners
                            </p>
                            <h4>
                                {{ $employees->where('joining_date', '>=', now()->subDays(30))->count() }}
                            </h4>

                        </div>
                    </div>
                    <div>

                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="card">

        <!-- CARD HEADER -->
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap">
            <h5 class="mb-0">Employee List</h5>

            <div class="d-flex align-items-center flex-wrap gap-2">

                <!-- Date Range -->
                {{-- <div class="input-icon-end position-relative">
                <input type="text"
                       class="form-control date-range bookingrange"
                       placeholder="dd/mm/yyyy - dd/mm/yyyy">
                <span class="input-icon-addon">
                    <i class="fa-solid fa-chevron-down"></i>
                </span>
            </div> --}}

                <!-- Department -->
                <div class="dropdown">
                    <a href="javascript:void(0);" id="departmentButton" class="dropdown-toggle btn btn-white"
                        data-bs-toggle="dropdown">
                        Department
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a href="#" class="dropdown-item department-option" data-value="">All</a></li>
                        <li><a href="#" class="dropdown-item department-option" data-value="Sales">Sales</a></li>
                        <li><a href="#" class="dropdown-item department-option" data-value="Technical">Technical</a>
                        </li>
                        <li><a href="#" class="dropdown-item department-option" data-value="IT">IT</a></li>
                    </ul>
                </div>

                <!-- Status -->
                <div class="dropdown">
                    <a href="javascript:void(0);" id="statusButton" class="dropdown-toggle btn btn-white"
                        data-bs-toggle="dropdown">
                        Select Status
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a href="#" class="dropdown-item status-option" data-value="">All</a></li>
                        <li><a href="#" class="dropdown-item status-option" data-value="1">Active</a></li>
                        <li><a href="#" class="dropdown-item status-option" data-value="0">Inactive</a></li>
                    </ul>
                </div>

                {{-- <!-- Sort -->
            <div class="dropdown">
                <a href="javascript:void(0);" id="sortButton"
                   class="dropdown-toggle btn btn-white"
                   data-bs-toggle="dropdown">
                    Sort By
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a href="#" class="dropdown-item sort-option" data-value="desc">Last 7 Days (Newest)</a></li>
                    <li><a href="#" class="dropdown-item sort-option" data-value="asc">Oldest First</a></li>
                </ul>
            </div> --}}

            </div>
        </div>

        <!-- CARD BODY -->
        <div class="card-body">

            <div class="table-responsive">
                <table class="table display" id="EmployeeDatatable">
                    <thead class="thead-light">
                        <tr>
                            <th>Emp No</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Department</th>
                            <th>Joining Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                </table>
            </div>

        </div>

    </div>






    @include('modal.AddEmployee')
    @include('modal.EditEmployee')


    @push('scripts')
        <script src="{{ asset('js/employee.js') }}"></script>
    @endpush
@endsection
@push('scripts')
    <script>
        $(document).ready(function() {

            let table;

            if ($.fn.DataTable.isDataTable('#EmployeeDatatable')) {
                table = $('#EmployeeDatatable').DataTable();
            } else {
                table = $('#EmployeeDatatable').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: '/employees/datatable',
                        type: 'GET'
                    },
                    columns: [{
                            data: null,
                            name: 'serial',
                            orderable: false,
                            searchable: false,
                            render: function(data, type, row, meta) {
                                return meta.row + meta.settings._iDisplayStart + 1;
                            }
                        },
                        {
                            data: 'name',
                            orderable: false
                        },
                        {
                            data: 'email',
                            name: 'email'
                        },
                        {
                            data: 'mobile_number',
                            name: 'mobile_number'
                        },
                        {
                            data: 'department',
                            name: 'department'
                        },
                        {
                            data: 'joining_date',
                            name: 'joining_date'
                        },
                        {
                            data: 'status',
                            orderable: false
                        },
                        {
                            data: 'action',
                            orderable: false
                        }
                    ]
                });
            }

        });
    </script>
@endpush

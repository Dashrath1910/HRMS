@extends('layouts.main')
@section('content')

<div
    class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
    <div class="my-auto mb-2">
        <h2 class="mb-1">Admin Dashboard</h2>
        
    </div>
    <div
        class="d-flex my-xl-auto right-content align-items-center flex-wrap">
        <div class="me-2 mb-2">
            <div class="dropdown">
                {{-- <a
                    href="javascript:void(0);"
                    class="dropdown-toggle btn btn-white d-inline-flex align-items-center"
                    data-bs-toggle="dropdown">
                    <i class="fa-solid fa-file-export me-2"></i>Export
                </a>
                <ul class="dropdown-menu dropdown-menu-end p-3">
                    <li>
                        <a
                            href="javascript:void(0);"
                            class="dropdown-item rounded-1"><i class="fa-sharp fa-solid fa-file-pdf me-1"></i>Export as
                            PDF</a>
                    </li>
                    <li>
                        <a
                            href="javascript:void(0);"
                            class="dropdown-item rounded-1"><i class="fa-sharp fa-solid fa-table-cells-column-lock me-1"></i>Export as Excel
                        </a> --}}
                    </li>
                </ul>
            </div>
        </div>
        <div class="mb-2">
            {{-- <div class="input-icon w-100 position-relative">
                <span class="input-icon-addon">
                    <i class="fa-solid fa-calendar text-gray-9 ms-1"></i>
                </span>
                <input
                    type="text"
                    class="form-control yearpicker ms-1"
                    value="2025"
                    fdprocessedid="gwceir" />
            </div> --}}
        </div>
        
    </div>
</div>

<div class="card border-0">
    <div
        class="card-body d-flex align-items-center justify-content-between flex-wrap pb-1">
        <div class="d-flex align-items-center mb-3">
            <span class="avatar avatar-xl flex-shrink-0">
                <p class="rounded-circle bg-primary w-100 d-flex align-items-center justify-content-center fs-3">A</p>
            </span>
            <div class="ms-3">
                <h3 class="mb-2">
                    Welcome, Admin
                </h3>

            </div>
        </div>

    </div>
</div>


<div class="row">
  
    <div class="col-xxl-8 d-flex">
        <div class="row flex-fill">
            <div class="col-md-3 d-flex">
                <div class="card flex-fill">
                    <div class="card-body">
                        <span class="avatar rounded-circle bg-primary mb-2">
                            <i class="fa-solid fa-clipboard-user"></i>
                        </span>
                        <h6 class="fs-13 fw-medium text-default mb-1">
                            Attendance Overview
                        </h6>
                        <h3 class="mb-3">
                            120/154
                            <span class="fs-12 fw-medium text-success"><i class="fa-solid fa-caret-up me-1"></i>+2.1%</span>
                        </h3>
                        <a
                            href="https://smarthr.dreamstechnologies.com/laravel/template/public/attendance-employee"
                            class="link-default">View Details</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 d-flex">
                <div class="card flex-fill">
                    <div class="card-body">
                        <span class="avatar rounded-circle bg-secondary mb-2">
                            <i class="fa-solid fa-laptop"></i>

                        </span>
                        <h6 class="fs-13 fw-medium text-default mb-1">
                            Total No of Project's
                        </h6>
                        <h3 class="mb-3">
                            90/125
                            <span class="fs-12 fw-medium text-danger"><i class="fa-solid fa-caret-down me-1"></i>-2.1%</span>
                        </h3>
                        <a
                            href="https://smarthr.dreamstechnologies.com/laravel/template/public/projects"
                            class="link-default">View All</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 d-flex">
                <div class="card flex-fill">
                    <div class="card-body">
                        <span class="avatar rounded-circle bg-info mb-2">
                            <i class="fa-solid fa-people-arrows"></i>
                        </span>
                        <h6 class="fs-13 fw-medium text-default mb-1">
                            Total No of Clients
                        </h6>
                        <h3 class="mb-3">
                            69/86
                            <span class="fs-12 fw-medium text-danger"><i class="fa-solid fa-caret-down me-1"></i>-11.2%</span>
                        </h3>
                        <a
                            href="https://smarthr.dreamstechnologies.com/laravel/template/public/clients"
                            class="link-default">View All</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 d-flex">
                <div class="card flex-fill">
                    <div class="card-body">
                        <span class="avatar rounded-circle bg-pink mb-2">
                            <i class="fa-solid fa-list-check"></i>
                        </span>
                        <h6 class="fs-13 fw-medium text-default mb-1">
                            Total No of Tasks
                        </h6>
                        <h3 class="mb-3">
                            225/28
                            <span class="fs-12 fw-medium text-success"><i class="fa-solid fa-caret-down me-1"></i>+11.2%</span>
                        </h3>
                        <a
                            href="https://smarthr.dreamstechnologies.com/laravel/template/public/tasks"
                            class="link-default">View All</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 d-flex">
                <div class="card flex-fill">
                    <div class="card-body">
                        <span class="avatar rounded-circle bg-purple mb-2">
                            <i class="fa-solid fa-arrow-trend-up"></i>
                        </span>
                        <h6 class="fs-13 fw-medium text-default mb-1">
                            Earnings
                        </h6>
                        <h3 class="mb-3">
                            $21445
                            <span class="fs-12 fw-medium text-success"><i class="fa-solid fa-caret-up me-1"></i>+10.2%</span>
                        </h3>
                        <a
                            href="https://smarthr.dreamstechnologies.com/laravel/template/public/expenses"
                            class="link-default">View All</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 d-flex">
                <div class="card flex-fill">
                    <div class="card-body">
                        <span class="avatar rounded-circle bg-danger mb-2">
                            <i class="fa-solid fa-calendar-week"></i>
                        </span>
                        <h6 class="fs-13 fw-medium text-default mb-1">
                            Profit This Week
                        </h6>
                        <h3 class="mb-3">
                            $5,544
                            <span class="fs-12 fw-medium text-success"><i class="fa-solid fa-caret-up me-1"></i>+2.1%</span>
                        </h3>
                        <a
                            href="https://smarthr.dreamstechnologies.com/laravel/template/public/purchase-transaction"
                            class="link-default">View All</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 d-flex">
                <div class="card flex-fill">
                    <div class="card-body">
                        <span class="avatar rounded-circle bg-success mb-2">
                            <i class="fa-solid fa-briefcase"></i>
                        </span>
                        <h6 class="fs-13 fw-medium text-default mb-1">
                            Job Applicants
                        </h6>
                        <h3 class="mb-3">
                            98
                            <span class="fs-12 fw-medium text-success"><i class="fa-solid fa-caret-up me-1"></i>+2.1%</span>
                        </h3>
                        <a
                            href="https://smarthr.dreamstechnologies.com/laravel/template/public/job-list"
                            class="link-default">View All</a>a
                    </div>
                </div>
            </div>
            <div class="col-md-3 d-flex">
                <div class="card flex-fill">
                    <div class="card-body">
                        <span class="avatar rounded-circle bg-dark mb-2">
                            <i class="fa-solid fa-calendar-plus"></i>
                        </span>
                        <h6 class="fs-13 fw-medium text-default mb-1">
                            New Hire
                        </h6>
                        <h3 class="mb-3">
                            45/48
                            <span class="fs-12 fw-medium text-danger"><i class="fa-solid fa-caret-down me-1"></i>-11.2%</span>
                        </h3>
                        <a
                            href="https://smarthr.dreamstechnologies.com/laravel/template/public/candidates"
                            class="link-default">View All</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
   

    <div class="col-xxl-4 col-xl-6 d-flex">
        <div class="card flex-fill">
            <div
                class="card-header pb-2 d-flex align-items-center justify-content-between flex-wrap">
                <h5 class="mb-2">Attendance Overview</h5>
                <div class="dropdown mb-2">
                    <a
                        href="javascript:void(0);"
                        class="btn btn-white border btn-sm d-inline-flex align-items-center"
                        data-bs-toggle="dropdown">
                        <i class="fa-regular fa-calendar"></i>Today
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end p-3">
                        <li>
                            <a
                                href="javascript:void(0);"
                                class="dropdown-item rounded-1">This Month</a>
                        </li>
                        <li>
                            <a
                                href="javascript:void(0);"
                                class="dropdown-item rounded-1">This Week</a>
                        </li>
                        <li>
                            <a
                                href="javascript:void(0);"
                                class="dropdown-item rounded-1">Today</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="card-body">
                <div class="chartjs-wrapper-demo position-relative mb-4">
                    <canvas
                        id="attendance"
                        height="200"
                        width="480"
                        style="
                        display: block;
                        box-sizing: border-box;
                        height: 200px;
                        width: 480.3px;
                      "></canvas>
                    <div
                        class="position-absolute text-center attendance-canvas">
                        <p class="fs-13 mb-1">Total Attendance</p>
                        <h3>120</h3>
                    </div>
                </div>
                <h6 class="mb-3 ms-3 me-3 text-primary">Status</h6>
                <div
                    class="d-flex align-items-center justify-content-between ms-3 me-3">
                    <p class="f-13 mb-2">
                       Present
                    </p>
                    <p class="f-13 fw-medium text-gray-9 mb-2">59%</p>
                </div>
                <div
                    class="d-flex align-items-center justify-content-between ms-3 me-3">
                    <p class="f-13 mb-2">
                        Late
                    </p>
                    <p class="f-13 fw-medium text-gray-9 mb-2">21%</p>
                </div>
                <div
                    class="d-flex align-items-center justify-content-between ms-3 me-3">
                    <p class="f-13 mb-2">
                        Permission
                    </p>
                    <p class="f-13 fw-medium text-gray-9 mb-2">2%</p>
                </div>
                <div
                    class="d-flex align-items-center justify-content-between mb-2 ms-3 me-3">
                    <p class="f-13 mb-2">
                        Absent
                    </p>
                    <p class="f-13 fw-medium text-gray-9 mb-2">15%</p>
                </div>
                <!-- <div
                    class="bg-light br-5 box-shadow-xs p-2 pb-0 d-flex align-items-center justify-content-between flex-wrap">
                    <div class="d-flex align-items-center">
                        <p class="mb-2 me-2">Total Absenties</p>
                        <div class="avatar-list-stacked avatar-group-sm mb-2"></div>
                    </div>
                    <a
                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/leaves"
                        class="fs-13 link-primary text-decoration-underline mb-2">View Details</a>
                </div> -->
            </div>
        </div>
    </div>
    <!-- /Employees By Department -->
</div>

<div class="row">

    <!-- Birthdays -->
    <div class="col-xxl-4 col-xl-6 d-flex">
        <div class="card flex-fill">
            <div
                class="card-header pb-2 d-flex align-items-center justify-content-between flex-wrap">
                <h5 class="mb-2">Birthdays</h5>
                <a
                    href="javascript:void(0);"
                    class="btn btn-light btn-md mb-2">View All</a>
            </div>
            <div class="card-body pb-1">
                <h6 class="mb-2">Today</h6>
                <div
                    class="bg-light p-2 border border-dashed rounded-top mb-3">
                    <div
                        class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <a href="javascript:void(0);" class="avatar">
                                
                            </a>
                            <div class="ms-2 overflow-hidden">
                                <h6 class="fs-medium">Andrew Jermia</h6>
                                <p class="fs-13">IOS Developer</p>
                            </div>
                        </div>
                        <a
                            href="javascript:void(0);"
                            class="btn btn-secondary btn-xs"><i class="fa-solid fa-cake-candles me-1"></i>Send</a>
                    </div>
                </div>
                <h6 class="mb-2">Tomorow</h6>
                <div
                    class="bg-light p-2 border border-dashed rounded-top mb-3">
                    <div
                        class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <a href="javascript:void(0);" class="avatar">
                                                          </a>
                            <div class="ms-2 overflow-hidden">
                                <h6 class="fs-medium">
                                    <a href="javascript:void(0);">Mary Zeen</a>
                                </h6>
                                <p class="fs-13">UI/UX Designer</p>
                            </div>
                        </div>
                        <a
                            href="javascript:void(0);"
                            class="btn btn-secondary btn-xs"><i class="fa-solid fa-cake-candles me-1"></i>Send</a>
                    </div>
                </div>
                <div
                    class="bg-light p-2 border border-dashed rounded-top mb-3">
                    <div
                        class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <a href="javascript:void(0);" class="avatar">
                               
                            </a>
                            <div class="ms-2 overflow-hidden">
                                <h6 class="fs-medium">
                                    <a href="javascript:void(0);">Antony Lewis</a>
                                </h6>
                                <p class="fs-13">Android Developer</p>
                            </div>
                        </div>
                        <a
                            href="javascript:void(0);"
                            class="btn btn-secondary btn-xs"><i class="fa-solid fa-cake-candles me-1"></i>Send</a>
                    </div>
                </div>
                <h6 class="mb-2">25 Jan 2025</h6>
                <div
                    class="bg-light p-2 border border-dashed rounded-top mb-3">
                    <div
                        class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <span class="avatar ">
                        
                            </span>
                            <div class="ms-2 overflow-hidden">
                                <h6 class="fs-medium">Doglas Martini</h6>
                                <p class="fs-13">.Net Developer</p>
                            </div>
                        </div>
                        <a
                            href="javascript:void(0);"
                            class="btn btn-secondary btn-xs"><i class="fa-solid fa-cake-candles me-1"></i>Send</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Birthdays -->

    <!-- Clock-In/Out -->
    <div class="col-xxl-4 col-xl-6 d-flex">
        <div class="card flex-fill">
            <div
                class="card-header pb-2 d-flex align-items-center justify-content-between flex-wrap">
                <h5 class="mb-2">Clock-In/Out</h5>
                <div class="d-flex align-items-center">
                    <div class="dropdown mb-2">
                        <a
                            href="javascript:void(0);"
                            class="dropdown-toggle btn btn-white btn-sm d-inline-flex align-items-center border-0 fs-13 me-2"
                            data-bs-toggle="dropdown">
                            All Departments
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end p-3">
                            <li>
                                <a
                                    href="javascript:void(0);"
                                    class="dropdown-item rounded-1">Finance</a>
                            </li>
                            <li>
                                <a
                                    href="javascript:void(0);"
                                    class="dropdown-item rounded-1">Development</a>
                            </li>
                            <li>
                                <a
                                    href="javascript:void(0);"
                                    class="dropdown-item rounded-1">Marketing</a>
                            </li>
                        </ul>
                    </div>
                    <div class="dropdown mb-2">
                        <a
                            href="javascript:void(0);"
                            class="btn btn-white border btn-sm d-inline-flex align-items-center"
                            data-bs-toggle="dropdown">
                            <i class="fa-regular fa-calendar"></i>Today
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end p-3">
                            <li>
                                <a
                                    href="javascript:void(0);"
                                    class="dropdown-item rounded-1">This Month</a>
                            </li>
                            <li>
                                <a
                                    href="javascript:void(0);"
                                    class="dropdown-item rounded-1">This Week</a>
                            </li>
                            <li>
                                <a
                                    href="javascript:void(0);"
                                    class="dropdown-item rounded-1">Today</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div>
                    <div
                        class="d-flex align-items-center justify-content-between mb-3 p-2 border border-dashed br-5">
                        <div class="d-flex align-items-center">
                            <a
                                href="javascript:void(0);"
                                class="avatar flex-shrink-0">
                              
                            </a>
                            <div class="ms-2">
                                <h6 class="fs-14 fw-medium text-truncate">
                                    Daniel Esbella
                                </h6>
                                <p class="fs-13">UI/UX Designer</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <a href="javascript:void(0);" class="link-default me-2"><i class="fa-regular fa-clock"></i></a>
                            <span
                                class="fs-10 fw-medium d-inline-flex align-items-center badge badge-success"><i class="fa-solid fa-circle-check fs-5 me-1"></i>09:15</span>
                        </div>
                    </div>
                    <div
                        class="d-flex align-items-center justify-content-between mb-3 p-2 border br-5">
                        <div class="d-flex align-items-center">
                            <a
                                href="javascript:void(0);"
                                class="avatar flex-shrink-0">
                         
                            </a>
                            <div class="ms-2">
                                <h6 class="fs-14 fw-medium">Doglas Martini</h6>
                                <p class="fs-13">Project Manager</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <a href="javascript:void(0);" class="link-default me-2"><i class="fa-regular fa-clock"></i></a>
                            <span
                                class="fs-10 fw-medium d-inline-flex align-items-center badge badge-success"><i class="fa-solid fa-circle-check fs-5 me-1"></i>09:36</span>
                        </div>
                    </div>
                    <div class="mb-3 p-2 border br-5">
                        <div
                            class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <a
                                    href="javascript:void(0);"
                                    class="avatar flex-shrink-0">
                                   
                                </a>
                                <div class="ms-2">
                                    <h6 class="fs-14 fw-medium text-truncate">
                                        Brian Villalobos
                                    </h6>
                                    <p class="fs-13">PHP Developer</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-center">
                                <a
                                    href="javascript:void(0);"
                                    class="link-default me-2"><i class="fa-regular fa-clock"></i></a>
                                <span
                                    class="fs-10 fw-medium d-inline-flex align-items-center badge badge-success"><i class="fa-solid fa-circle-check fs-5 me-1"></i>09:15</span>
                            </div>
                        </div>
                        <div
                            class="d-flex align-items-center justify-content-between flex-wrap mt-2 border br-5 p-2 pb-0">
                            <div>
                                <p class="mb-1 d-inline-flex align-items-center">
                                    <i
                                        class="fa-solid fa-circle-check text-success fs-5 me-1"></i>Clock In
                                </p>
                                <h6 class="fs-13 fw-normal mb-2">10:30 AM</h6>
                            </div>
                            <div>
                                <p class="mb-1 d-inline-flex align-items-center">
                                    <i
                                        class="fa-solid fa-circle-check text-danger fs-5 me-1"></i>Clock Out
                                </p>
                                <h6 class="fs-13 fw-normal mb-2">09:45 AM</h6>
                            </div>
                            <div>
                                <p class="mb-1 d-inline-flex align-items-center">
                                    <i
                                        class="fa-solid fa-circle-check text-warning fs-5 me-1"></i>Production
                                </p>
                                <h6 class="fs-13 fw-normal mb-2">09:21 Hrs</h6>
                            </div>
                        </div>
                    </div>
                </div>
                <h6 class="mb-2">Late</h6>
                <div
                    class="d-flex align-items-center justify-content-between mb-3 p-2 border border-dashed br-5">
                    <div class="d-flex align-items-center">
                        <span class="avatar flex-shrink-0">
                          
                        </span>
                        <div class="ms-2">
                            <h6 class="fs-14 fw-medium text-truncate">
                                Anthony Lewis
                                <span
                                    class="fs-10 fw-medium d-inline-flex align-items-center badge badge-success"><i class="ti ti-clock-hour-11 me-1"></i>30
                                    Min</span>
                            </h6>
                            <p class="fs-13">Marketing Head</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <a href="javascript:void(0);" class="link-default me-2"><i class="fa-regular fa-clock"></i></a>
                        <span
                            class="fs-10 fw-medium d-inline-flex align-items-center badge badge-danger"><i class="fa-solid fa-circle-check fs-5 me-1"></i>08:35</span>
                    </div>
                </div>
                <a
                    href="https://smarthr.dreamstechnologies.com/laravel/template/public/attendance-report"
                    class="btn btn-light btn-md w-100">View All Attendance</a>
            </div>
        </div>
    </div>

    <div class="col-xxl-4 col-xl-6 d-flex">
        <div class="card flex-fill">
            <div
                class="card-header pb-2 d-flex align-items-center justify-content-between flex-wrap">
                <h5 class="mb-2">Employees</h5>
                <a
                    href="https://smarthr.dreamstechnologies.com/laravel/template/public/employees"
                    class="btn btn-light btn-md mb-2">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-nowrap mb-0">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Department</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <a href="javascript:void(0);" class="avatar">
                                 
                                        </a>
                                        <div class="ms-2">
                                            <h6 class="fw-medium">
                                                <a href="javascript:void(0);">Anthony Lewis</a>
                                            </h6>
                                            <span class="fs-12">Finance</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span
                                        class="badge badge-secondary-transparent badge-xs">
                                        Finance
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <a
                                            href="https://smarthr.dreamstechnologies.com/laravel/template/public/index#"
                                            class="avatar">
                                          
                                        </a>
                                        <div class="ms-2">
                                            <h6 class="fw-medium">
                                                <a
                                                    href="https://smarthr.dreamstechnologies.com/laravel/template/public/index#">Brian Villalobos</a>
                                            </h6>
                                            <span class="fs-12">PHP Developer</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span
                                        class="badge badge-danger-transparent badge-xs">Development</span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <a
                                            href="https://smarthr.dreamstechnologies.com/laravel/template/public/index#"
                                            class="avatar">
                                           
                                        </a>
                                        <div class="ms-2">
                                            <h6 class="fw-medium">
                                                <a
                                                    href="https://smarthr.dreamstechnologies.com/laravel/template/public/index#">Stephan Peralt</a>
                                            </h6>
                                            <span class="fs-12">Executive</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-info-transparent badge-xs">Marketing</span>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <a href="javascript:void(0);" class="avatar">
                                            
                                        </a>
                                        <div class="ms-2">
                                            <h6 class="fw-medium">
                                                <a href="javascript:void(0);">Doglas Martini</a>
                                            </h6>
                                            <span class="fs-12">Project Manager</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span
                                        class="badge badge-purple-transparent badge-xs">Manager</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="border-0">
                                    <div class="d-flex align-items-center">
                                        <a href="javascript:void(0);" class="avatar">
                                            
                                        </a>
                                        <div class="ms-2">
                                            <h6 class="fw-medium">
                                                <a href="javascript:void(0);">Anthony Lewis</a>
                                            </h6>
                                            <span class="fs-12">UI/UX Designer</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="border-0">
                                    <span class="badge badge-pink-transparent badge-xs">UI/UX Design</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- /Clock-In/Out -->
</div>

<div class="row">
    <!-- Employees -->

    <!-- /Employees -->
</div>


<!-- ========================
        End Page Content
    ========================= -->
<!-- /Main Wrapper -->

@endsection
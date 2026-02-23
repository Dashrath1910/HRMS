@extends('layouts.main')

@section('content')
<div class="container-fluid">

    <!-- HEADER -->

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">

    <!-- Left Title -->
    <div>
        <h2 class="mb-0">Attendance Admin</h2>
    </div>

    <!-- Right Controls -->
    <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-2">

        <!-- Import Form -->
        <form action="{{ route('attendance.import') }}" method="POST" enctype="multipart/form-data"
            class="d-flex gap-2">
            @csrf
            <input type="file" name="file" class="form-control" required>
            <button type="submit" class="btn btn-dark h-1 text-nowrap py-1">
                Import CSV
            </button>
        </form>

        <!-- Export Dropdown -->
        <div class="dropdown">
            <button class="btn btn-white dropdown-toggle d-flex align-items-center"
                data-bs-toggle="dropdown">
                <i class="fa-solid fa-file-arrow-down me-2"></i> Export
            </button>

            <ul class="dropdown-menu dropdown-menu-end shadow-sm rounded-3 p-2">
                <li>
                    <a href="{{ url('/attendance/export/pdf') }}"
                        class="dropdown-item d-flex align-items-center gap-2 rounded">
                        <i class="fa-solid fa-file-pdf"></i>
                        Export as PDF
                    </a>
                </li>
                <li>
                    <a href="{{ url('/attendance/export/excel') }}"
                        class="dropdown-item d-flex align-items-center gap-2 rounded">
                        <i class="fa-solid fa-file-excel"></i>
                        Export as Excel
                    </a>
                </li>
            </ul>
        </div>

        <!-- Add Button -->
        <button class="btn btn-primary h-1 text-nowrap py-1"
            data-bs-toggle="modal"
            data-bs-target="#AddAttendanceModal">
            Add Attendance
        </button>

    </div>
</div>





<!-- DASHBOARD CARDS -->
<div class="row mb-4">

    <!-- Present -->
    <div class="col-md-3">
        <div class="card shadow-sm border-0 p-3">
            <div class="d-flex justify-content-between">
                <div>
                    <h6>Present</h6>
                    <h4 id="presentCount">0</h4>
                </div>
                <div class="text-success">
                    <i class="fa fa-check-circle fa-2x"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Absent -->
    <div class="col-md-3">
        <div class="card shadow-sm border-0 p-3">
            <div class="d-flex justify-content-between">
                <div>
                    <h6>Absent</h6>
                    <h4 id="absentCount">0</h4>
                </div>
                <div class="text-danger">
                    <i class="fa fa-times-circle fa-2x"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- First Half -->
    <div class="col-md-3">
        <div class="card shadow-sm border-0 p-3">
            <div class="d-flex justify-content-between">
                <div>
                    <h6>First Half</h6>
                    <h4 id="firstHalfCount">0</h4>
                </div>
                <div class="text-warning">
                    <i class="fa fa-clock fa-2x"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Early Leave -->
    <div class="col-md-3">
        <div class="card shadow-sm border-0 p-3">
            <div class="d-flex justify-content-between">
                <div>
                    <h6>Second Half</h6>
                    <h4 id="earlyLeaveCount">0</h4>
                </div>
                <div class="text-info">
                    <i class="fa fa-clock fa-2x"></i>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- FILTERS -->
<div class="d-flex gap-3 mb-3">

    <input type="date" id="start" class="form-control w-auto">
    <input type="date" id="end" class="form-control w-auto">

    <select id="department" class="form-control w-auto">
        <option value="">Department</option>
        <option value="Sales">Sales</option>
        <option value="Technical">Technical</option>
        <option value="IT">IT</option>
    </select>

    <select id="status" class="form-control w-auto">
        <option value="">Select Status</option>
        <option value="Present">Present</option>
        <option value="Absent">Absent</option>
        <option value="First Half Leave">First Half Leave</option>
        <option value="Second Half Leave">Second Half Leave</option>
    </select>

</div>



<!-- TABLE -->
<div class="card p-3">
    <table class="table table-bordered" id="attendanceTable">
        <select id="monthSelect" class="form-control w-auto">
            <option value="">Current Month</option>
            @for ($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}">{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                @endfor
        </select>
        <thead>
            <tr>
                <th>Date</th>
                <th>Employee</th>
                <th>Status</th>
                <th>Clock In</th>
                <th>Clock Out</th>
                <th>Production Hours</th>
                <th>Action</th>
            </tr>
        </thead>
    </table>
</div>

</div>


<!-- ================= EDIT MODAL ================= -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form id="editForm">
                @csrf

                <div class="modal-header bg-warning">
                    <h5 class="modal-title">Edit Attendance</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                    </button>
                </div>

                <div class="modal-body">

                    <input type="hidden" id="edit_id">

                    <div class="mb-3">
                        <label>Clock In</label>
                        <input type="time" id="edit_clock_in" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Clock Out</label>
                        <input type="time" id="edit_clock_out" class="form-control" required>
                    </div>

                    <div id="edit_error" class="alert alert-danger d-none">
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-primary">
                        Update
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
@include('modal.AddAttendance')
<script>
    window.attendanceDeleteUrl = "{{ route('attendance.delete', ':id') }}";
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
    Swal.fire("Success", "{{ session('success') }}", "success");
</script>
@endif
@endsection
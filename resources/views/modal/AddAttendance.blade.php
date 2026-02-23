<!-- ADD ATTENDANCE MODAL -->
<div class="modal fade" id="AddAttendanceModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ url('/attendance/store') }}" method="POST">
            @csrf
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Add Attendance</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    {{-- Employee --}}
                    <div class="mb-3">
                        <label>Employee</label>
                        <select name="user_id" class="form-control" required>
                            <option value="">Select Employee</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}">
                                    {{ $emp->firstname }} {{ $emp->lastname }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Date --}}
                    <div class="mb-3">
                        <label>Date</label>
                        <input type="date" name="date" class="form-control" required>
                    </div>

                    {{-- Shift --}}
                    <div class="mb-3">
                        <label>Shift</label>
                        <select name="shift" class="form-control" required>
                            <option value="9:30-6:30">9:30 AM - 6:30 PM</option>
                            <option value="10:00-19:00">10:00 AM - 7:00 PM</option>
                        </select>
                    </div>

                    {{-- Clock In --}}
                    <div class="mb-3">
                        <label>Clock In</label>
                        <input type="time" name="clock_in" class="form-control" required>
                    </div>

                    {{-- Clock Out --}}
                    <div class="mb-3">
                        <label>Clock Out</label>
                        <input type="time" name="clock_out" class="form-control" required>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">
                        Save Attendance
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="view_employee" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content shadow">

            <!-- HEADER -->
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold">Employee Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- BODY -->
            <div class="modal-body">

                <!-- PROFILE CARD -->
                <div class="d-flex align-items-center gap-3 mb-4">
                    <img id="probationProfileImage"
                         class="rounded-circle"
                         width="80"
                         height="80"
                         style="object-fit:cover;">

                    <div>
                        <h5 class="mb-1 fw-semibold" id="m_name">Employee Name</h5>
                        <span class="badge bg-secondary" id="m_designation">Designation</span>
                    </div>
                </div>

                <!-- BASIC INFO -->
                <h6 class="fw-semibold mb-3">Basic Information</h6>

                <div class="row mb-2">
                    <div class="col-6 text-muted">Employee ID</div>
                    <div class="col-6 text-end fw-medium" id="m_emp_id">-</div>
                </div>

                <div class="row mb-2">
                    <div class="col-6 text-muted">Department</div>
                    <div class="col-6 text-end fw-medium" id="m_department">-</div>
                </div>

                <div class="row mb-4">
                    <div class="col-6 text-muted">Date of Joining</div>
                    <div class="col-6 text-end fw-medium" id="m_joining">-</div>
                </div>

                <!-- PROBATION INFO -->
                <h6 class="fw-semibold mb-3">Probation Details</h6>

                <div class="row mb-2">
                    <div class="col-6 text-muted">Probation Start</div>
                    <div class="col-6 text-end fw-medium" id="m_prob_start">-</div>
                </div>

                <div class="row mb-2">
                    <div class="col-6 text-muted">Probation End</div>
                    <div class="col-6 text-end fw-medium" id="m_prob_end">-</div>
                </div>

                <div class="row mb-2">
                    <div class="col-6 text-muted">Duration</div>
                    <div class="col-6 text-end fw-medium" id="m_duration">-</div>
                </div>

                <div class="row mb-4">
                    <div class="col-6 text-muted">Status</div>
                    <div class="col-6 text-end" id="m_status_badge">-</div>
                </div>

                <!-- EXTEND SECTION -->
                <div class="border-top pt-3">
                    <label class="form-label fw-medium">Extend Probation</label>

                    <div class="d-flex gap-2">
                        <select id="extend_months" class="form-select">
                            <option value="1">1 Month</option>
                            <option value="2">2 Months</option>
                            <option value="3">3 Months</option>
                        </select>

                        <button type="button" class="btn btn-warning" id="extendBtn">
                            Extend
                        </button>
                    </div>
                </div>

            </div> <!-- modal-body -->
        </div> <!-- modal-content -->
    </div> <!-- modal-dialog -->
</div> <!-- modal -->
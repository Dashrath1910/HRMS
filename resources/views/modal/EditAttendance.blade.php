<!-- EDIT ATTENDANCE MODAL -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">

            <form id="editForm">
                @csrf

                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title">
                        <i class="fa fa-pen me-2"></i> Edit Attendance
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <!-- Hidden ID -->
                    <input type="hidden" id="edit_id">

                    <!-- Clock In -->
                    <div class="mb-3">
                        <label class="form-label">Clock In</label>
                        <input type="time"
                               id="edit_clock_in"
                               class="form-control"
                               required>
                    </div>

                    <!-- Clock Out -->
                    <div class="mb-3">
                        <label class="form-label">Clock Out</label>
                        <input type="time"
                               id="edit_clock_out"
                               class="form-control"
                               required>
                    </div>

                    <!-- Validation Error Container -->
                    <div id="edit_error" class="alert alert-danger d-none"></div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit"
                            class="btn btn-primary">
                        <i class="fa fa-save me-1"></i> Update Attendance
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

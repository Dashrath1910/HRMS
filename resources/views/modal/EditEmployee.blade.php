<div class="modal fade" id="edit_employee" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <form id="editEmployeeForm">
                @csrf
                <input type="hidden" name="id" id="edit_id">
                <input type="hidden" name="_method" value="PUT">

                <div class="modal-header">
                    <h5>Edit Employee</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body row">

                    <div class="col-md-6 mb-3">
                        <label>First Name</label>
                        <input type="text" name="first_name" id="edit_first_name" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Last Name</label>
                        <input type="text" name="last_name" id="edit_last_name" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Email</label>
                        <input type="email" name="email" id="edit_email" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Phone</label>
                        <input type="text" name="mobile_number" id="edit_mobile_number" class="form-control">
                    </div>

                    {{-- <div class="col-md-6 mb-3">
                        <label>Address</label>
                        <input type="text" name="address" id="edit_address" class="form-control">
                    </div> --}}

                    <div class="col-md-6 mb-3">
                        <label>Department</label>
                        <select name="department" id="edit_department" class="form-select">
                            <option value="Sales">Sales</option>
                            <option value="Technical">Technical</option>
                            <option value="IT">IT</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Designation</label>
                        <select name="designation" id="edit_designation" class="form-select">
                            <option value="Junior">Junior</option>
                            <option value="Senior">Senior</option>
                            <option value="Lead">Lead</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Joining Date</label>
                        <input type="date" name="joining_date" id="edit_joining_date" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Status</label>
                        <select name ="status" id="edit_status" class="form-select">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-light" type="button" data-bs-dismiss="modal">Cancel</button>
                        <button class="btn btn-primary" type = "submit">Update</button>
                    </div>
            </form>

        </div>
    </div>
</div>

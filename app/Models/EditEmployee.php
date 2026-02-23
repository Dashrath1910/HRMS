<div class="modal fade" id="editEmployeeModal" tabindex="-1">
	<div class="modal-dialog modal-lg modal-dialog-centered">
		<div class="modal-content">

			<form id="editEmployeeForm">
				@csrf

				<div class="modal-header">
					<h4 class="modal-title">Edit Employee</h4>
					<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
				</div>

				<div class="modal-body">
					<input type="hidden" id="edit_id">

					<div class="row">
						<div class="col-md-6 mb-3">
							<label>First Name</label>
							<input type="text" id="edit_first_name" class="form-control">
						</div>

						<div class="col-md-6 mb-3">
							<label>Last Name</label>
							<input type="text" id="edit_last_name" class="form-control">
						</div>

						<div class="col-md-6 mb-3">
							<label>Email</label>
							<input type="email" id="edit_email" class="form-control">
						</div>

						<div class="col-md-6 mb-3">
							<label>Phone</label>
							<input type="text" id="edit_phone" class="form-control">
						</div>

						<div class="col-md-6 mb-3">
							<label>Department</label>
							<select id="edit_department" class="form-select">
								<option value="IT">Sales</option>
								<option value="HR">Technical</option>
								<option value="Finance">IT</option>
							</select>
						</div>

						<div class="col-md-6 mb-3">
							<label>Designation</label>
							<select id="edit_designation" class="form-select">
								<option value="Junior">Junior</option>
								<option value="Senior">Senior</option>
								<option value="Lead">Lead</option>
							</select>
						</div>

						<div class="col-md-6 mb-3">
							<label>Joining Date</label>
							<input type="date"
								id="edit_joining_date"
								name="joining_date"
								class="form-control">

						</div>

						<div class="col-md-6 mb-3">
							<label>Status</label>
							<select id="edit_status" class="form-select">
								<option value="1">Active</option>
								<option value="0">Inactive</option>
							</select>
						</div>
					</div>
				</div>

				<div class="modal-footer">
					<button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary">Update</button>
				</div>

			</form>

		</div>
	</div>
</div>
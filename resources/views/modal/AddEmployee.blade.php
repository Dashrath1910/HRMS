<div class="modal fade" id="add_employee" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <div class="d-flex align-items-center">
                    <h4 class="modal-title me-2">Add New Employee</h4>
                    <span>Employee ID : Auto Generated</span>
                </div>
                <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal">
                    <i class="fa-regular fa-circle-xmark"></i>
                </button>
            </div>
                <<form method="POST" action="{{ route('employee.store') }}" enctype="multipart/form-data">

                    @csrf


                    <div class="modal-body pb-0">
                        <div class="row">


                            <div class="col-md-12 text-center mb-3">
                                <label class="form-label d-block">Profile Picture</label>

                                <!-- Image Preview -->
                                <img id="previewImage" src="{{ asset('assets/img/default-avatar.png') }}"
                                    class="rounded-circle mb-2"
                                    style="width:120px;height:120px;object-fit:cover;border:2px solid #ddd;">

                                <!-- File Input -->
                                <input type="file" name="profile_picture" id="profilePictureInput"
                                    class="form-control" accept="image/*">
                            </div>


                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">First Name <span class="text-danger">*</span></label>
                                    <input type="text" name="first_name" class="form-control" required>
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" name="last_name" class="form-control">
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Username <span class="text-danger">*</span></label>
                                    <input type="text" name="username" class="form-control" required>
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Password <span class="text-danger">*</span></label>
                                    <input type="password" name="password" class="form-control" required>
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                                    <input type="text" name="phone_number" class="form-control" required>
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Aadhaar Card <span class="text-danger">*</span></label>
                                    <input type="text" name="adhar_card" class="form-control" maxlength="12"
                                        required>
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Monthly Salary <span class="text-danger">*</span></label>
                                    <input type="number" name="monthly_salary" class="form-control" required>
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Joining Date <span class="text-danger">*</span></label>
                                    <input type="date" name="joining_date" class="form-control" required>
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Department</label>
                                    <select name="department" class="form-select">
                                        <option value="">Select</option>
                                        <option value="Sales">Sales</option>
                                        <option value="Technical">Technical</option>
                                        <option value="IT">IT</option>
                                    </select>
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Designation</label>
                                    <select name="designation" class="form-select">
                                        <option value="">Select</option>
                                        <option value="Senior">Senior</option>
                                        <option value="Junior">Junior</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">State <span class="text-danger">*</span></label>
                                    <select name="state" id="state" class="form-select" required>
                                        <option value="">Select State</option>
                                        <option value="Gujarat">Gujarat</option>
                                        <option value="Maharashtra">Maharashtra</option>
                                        <option value="Rajasthan">Rajasthan</option>
                                    </select>
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">City <span class="text-danger">*</span></label>
                                    <select name="city" id="city" class="form-select" required></select>
                                </div>
                            </div>


                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Address <span class="text-danger">*</span></label>
                                    <textarea name="address" class="form-control" rows="3" required></textarea>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>

                </form>
                <script>
                    const cities = {
                        Gujarat: ['Ahmedabad', 'Surat', 'Vadodara', 'Rajkot', 'Gandhinagar', 'Bhavnagar', 'Jamnagar', 'Junagadh',
                            'Gandhidham', 'Morbi', 'Bharuch', 'Valsad'
                        ],
                        Maharashtra: ['Mumbai', 'Pune', 'Nagpur', 'Thane', 'Nashik', 'Chattrapati Sambhajinagar', 'Navi Mumbai',
                            'Kolhapur'
                        ],
                        Rajasthan: ['Jaipur', 'Udaipur', 'Mt Abu', 'Sirohi', 'Sanchore', 'Ajmer', 'Bikaner', 'Kota']
                    };

                    document.getElementById('state').addEventListener('change', function() {
                        let citySelect = document.getElementById('city');
                        citySelect.innerHTML = '<option value="">Select City</option>';

                        if (cities[this.value]) {
                            cities[this.value].forEach(city => {
                                let option = document.createElement('option');
                                option.value = city;
                                option.textContent = city;
                                citySelect.appendChild(option);
                            });
                        }
                    });
                </script>

        </div>
    </div>
</div>

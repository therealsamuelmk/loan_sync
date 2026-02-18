<div class="container-fluid px-0 py-3">

    <div class="container" style="max-width: 900px;">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="text-primary mb-0">
                <i class="fas fa-user-plus me-2"></i> Add New Customer
            </h4>

            <button class="btn btn-outline-secondary nav-btn" data-page="customer">
                <i class="fas fa-arrow-left me-1"></i> Back to Customers
            </button>
        </div>

        <!-- Form Card -->
        <div class="card shadow-sm border-0">
            <div class="card-body">

                <form id="addCustomerForm" enctype="multipart/form-data">

                    <div class="row g-3">

                        <!-- First Name -->
                        <div class="col-md-6">
                            <div class="form-outline">
                                <label class="form-label">First Name</label>
                                <input type="text"
                                       name="first_name"
                                       class="form-control border"
                                       required>
                                
                            </div>
                        </div>

                        <!-- Last Name -->
                        <div class="col-md-6">
                            <div class="form-outline">
                                <label class="form-label">Last Name</label>
                                <input type="text"
                                       name="last_name"
                                       class="form-control border"
                                       required>
                                
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="col-md-6">
                            <div class="form-outline">
                                <label class="form-label">Phone Number</label>
                                <input type="text"
                                       name="phone_number"
                                       class="form-control border"
                                       required>
                                
                            </div>
                        </div>

                        <!-- NRC -->
                        <div class="col-md-6">
                            <div class="form-outline">
                                <label class="form-label">NRC Number</label>
                                <input type="text"
                                       name="nrc_number"
                                       class="form-control border"
                                       required>
                                
                            </div>
                        </div>

                        <!-- NRC Front -->
                        <div class="col-md-6">
                            <label class="form-label">NRC Front</label>
                            <input type="file"
                                   name="nrc_front"
                                   class="form-control"
                                   accept="image/*"
                                   required>
                        </div>

                        <!-- NRC Back -->
                        <div class="col-md-6">
                            <label class="form-label">NRC Back</label>
                            <input type="file"
                                   name="nrc_back"
                                   class="form-control"
                                   accept="image/*"
                                   required>
                        </div>

                        <!-- DOB -->
                        <div class="col-md-6">
                            <div class="form-outline">
                                <label class="form-label">Date of Birth</label>
                                <input type="date"
                                       name="date_of_birth"
                                       class="form-control border"
                                       required>
                                
                            </div>
                        </div>

                        <!-- Employment -->
                        <div class="col-md-6">
                            <label class="form-label">Employment Status</label>
                            <select class="form-select"
                                    name="employment_status"
                                    required>
                                <option disabled selected>Select employment</option>
                                <option value="employed">Employed</option>
                                <option value="unemployed">Unemployed</option>
                                <option value="business">Business</option>
                            </select>
                        </div>

                    </div>

                    <!-- Actions -->
                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <button type="button"
                                class="btn btn-light nav-btn"
                                data-page="customers">
                            Cancel
                        </button>

                        <button type="submit"
                                class="btn btn-primary">
                            Add Customer
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

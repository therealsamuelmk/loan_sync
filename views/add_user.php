<div class="container-fluid p-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="text-primary mb-0">
            <i class="fas fa-user-plus me-2"></i> Add New User
        </h4>

        <button class="btn btn-outline-secondary nav-btn" data-page="users">
            <i class="fas fa-arrow-left me-1"></i> Back to Users
        </button>
    </div>

    <!-- Form Card -->
    <div class="card shadow-sm">
        <div class="card-body">

            <form id="addUserForm">

                <div class="row g-3">

                    <div class="col-md-6">
                        <div class="form-outline">
                            <input type="text" id="firstname" class="form-control" required />
                            <label class="form-label">First Name</label>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-outline">
                            <input type="text" id="lastname" class="form-control" required />
                            <label class="form-label">Last Name</label>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-outline">
                            <input type="text" id="phonenumber" class="form-control" required />
                            <label class="form-label">Phone Number</label>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <select class="form-select" id="role" required>
                            <option value="" disabled selected>Select role</option>
                            <option value="agent">Agent</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>

                </div>

                <!-- Buttons -->
                <div class="mt-4 d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-light nav-btn" data-page="users">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        Save User
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

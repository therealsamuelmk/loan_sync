<?php
    require_once '../models/CustomerModel.php';
    require_once '../config/Database.php';

    $db = (new Database())->connect();
    $customerModel = new CustomerModel($db);
    $customers = $customerModel->getAllCustomers();
?>
<div class="container-fluid">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="text-primary mb-0">
            <i class="fas fa-users me-2"></i> Customers
        </h4>

    <button class="btn btn-primary add-customer-btn" data-page="add_customer">
        <i class="fas fa-user-plus me-1"></i> Add New Customer
    </button>

    </div>

    <!-- Search -->
    <div class="row mb-3">
        <div class="col-md-4">
            <div class="form-outline">
                <input type="text" id="customerSearch" class="form-control border" />
                <label class="form-label" for="customerSearch">Search customers</label>
            </div>
        </div>
    </div>

    <!-- Customers Table -->
    <div class="card shadow-sm">
        <div class="card-body table-responsive">

            <table class="table table-hover align-middle" id="customersTable">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Full Name</th>
                        <th>Phone</th>
                        <th>NRC</th>
                        <th>Employment</th>
                        <th>Date of Birth</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- data -->
                    <?php foreach ($customers as $customer): ?>
                    <tr>
                        <td><?= $customer['id'] ?></td>
                        <td><?= $customer['first_name'] . ' ' . $customer['last_name'] ?></td>
                        <td><?= $customer['phone_number'] ?></td>
                        <td><?= $customer['nrc_number'] ?></td>
                        <td>
                            <span class="badge badge-success"><?= $customer['employment_status'] ?></span>
                        </td>
                        <td><?= $customer['date_of_birth'] ?></td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-primary view-customer-btn" data-id="<?= $customer['id'] ?>">
                                <i class="fas fa-eye"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        </div>
    </div>
</div>
<script>
$(document).ready(function () {

    // Search functionality
    $("#customerSearch").on("keyup", function () {
        const value = $(this).val().toLowerCase();
        $("#customersTable tbody tr").filter(function () {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });
});
</script>
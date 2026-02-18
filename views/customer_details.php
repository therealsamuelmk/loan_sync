<?php
require_once '../models/CustomerModel.php';
require_once '../config/Database.php';
$customerId = $_GET['id'] ?? null;
if (!$customerId) {
    echo "<div class='alert alert-danger'>No customer ID provided.</div>";
    exit;
}
$db = (new Database())->connect();
$customerModel = new CustomerModel($db);
$customer = $customerModel->getCustomerById($customerId);
if (!$customer) {
    echo "<div class='alert alert-danger'>Customer not found.</div>";
    exit;
}
?>
<div class="container-fluid px-0 py-3">

    <div class="container" style="max-width: 1000px;">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="text-primary mb-0">
                <i class="fas fa-id-card me-2"></i> Customer Details
            </h4>

            <button class="btn btn-outline-secondary nav-btn" data-page="customer">
                <i class="fas fa-arrow-left me-1"></i> Back to Customers
            </button>
        </div>

        <!-- Customer Bio Data -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-light fw-bold">
                <i class="fas fa-user me-2"></i> Bio Data
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <small class="text-muted">First Name</small>
                        <div class="fw-semibold">
                            <?= htmlspecialchars($customer['first_name']) ?>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted">Last Name</small>
                        <div class="fw-semibold">
                            <?= htmlspecialchars($customer['last_name']) ?>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted">Phone Number</small>
                        <div class="fw-semibold">
                            <?= htmlspecialchars($customer['phone_number']) ?>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted">NRC Number</small>
                        <div class="fw-semibold">
                            <?= htmlspecialchars($customer['nrc_number']) ?>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted">Date of Birth</small>
                        <div class="fw-semibold">
                            <?= htmlspecialchars($customer['date_of_birth']) ?>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <small class="text-muted">Employment Status</small>
                        <div class="fw-semibold text-capitalize">
                            <?= htmlspecialchars($customer['employment_status']) ?>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- NRC Images -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-light fw-bold">
                <i class="fas fa-image me-2"></i> NRC Documents
            </div>

            <div class="card-body">
                <div class="row g-4">

                    <!-- NRC Front -->
                    <div class="col-md-6 text-center">
                        <div class="mb-2 fw-semibold">NRC Front</div>

                        <?php if (!empty($customer['nrc_front'])): ?>
                            <img src="<?= htmlspecialchars($customer['nrc_front']) ?>"
                                class="img-fluid rounded shadow-sm border"
                                alt="NRC Front"
                                style="max-height: 300px;">
                        <?php else: ?>
                            <div class="text-muted fst-italic">No NRC front image</div>
                        <?php endif; ?>
                    </div>

                    <!-- NRC Back -->
                    <div class="col-md-6 text-center">
                        <div class="mb-2 fw-semibold">NRC Back</div>

                        <?php if (!empty($customer['nrc_back'])): ?>
                            <img src="<?= htmlspecialchars($customer['nrc_back']) ?>"
                                class="img-fluid rounded shadow-sm border"
                                alt="NRC Back"
                                style="max-height: 300px;">
                        <?php else: ?>
                            <div class="text-muted fst-italic">No NRC back image</div>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

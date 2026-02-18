<?php
    require_once '../config/Database.php';
    require_once '../models/LoanModel.php';

    $LoanId = $_GET['id'] ?? null;
    if (!$LoanId) {
        echo "<div class='alert alert-danger'>No Loan ID provided.</div>";
        exit;
    }

    $db = (new Database())->connect();
    $loanModel = new LoanModel($db);
    $loanDetails = $loanModel->getLoanById($LoanId);

    if (!$loanDetails) {
        echo "<div class='alert alert-danger'>Loan not found.</div>";
        exit;
    }
?>
<div class="container-fluid">

    <div class="container" style="max-width: 700px;">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="text-primary mb-0">
                <i class="fas fa-plus me-2"></i> Loan Details
            </h4>
            <button class="btn btn-outline-secondary loans-btn" data-page="loans">
                <i class="fas fa-arrow-left me-1"></i> Back to Loans
            </button>
        </div>

        <!-- Form Card -->
        <div class="card shadow-sm">
            <div class="card-body">

                <form id="editStatusForm" enctype="multipart/form-data">
                    <input type="hidden" name="loan_id" id="loan_id" value="<?=$loanDetails['loan_id']?>">

                    <!-- CUSTOMER SEARCH -->
                    <div class="mb-3 position-relative">
                        <label class="form-label">NRC Number</label>
                        <input type="text"
                            id="customerSearch"
                            class="form-control"
                            value="<?=$loanDetails['nrc_number']?>"
                            readonly
                            placeholder="Type NRC number..."
                            autocomplete="off"
                            required>

                        <input type="hidden" name="customer_id" id="customerId">

                        <div id="customerSuggestions"
                             class="list-group position-absolute w-100 shadow-sm"
                             style="z-index:1000; display:none;"></div>
                    </div>

                    <!-- LOAN PLAN -->
                    <div class="mb-3">
                        <label class="form-label">Loan Duration</label>
                        <select name="loan_plan_id"
                                class="form-select"
                                readonly
                                required>
                            <option value="" disabled selected><?=$loanDetails['loan_duration']?></option>
                        </select>
                    </div>

                    <!-- AMOUNT -->
                    <div class="mb-3">
                        <label class="form-label">Amount</label>
                        <input type="number"
                            id="loanAmount"
                            name="amount"
                            value="<?=$loanDetails['amount']?>"
                            readonly
                            class="form-control"
                            step="0.01"
                            required>
                    </div>

                    <!-- COLLATERAL -->
                    <div class="mb-3">
                        <label class="form-label">Collateral Description</label>
                        <input type="text" name="collateral_description" class="form-control"
                            value="<?=$loanDetails['collateral_description']?>"
                            readonly
                        >
                    </div>

                    <div class="mb-3">

                        <div class="mb-2 fw-semibold">Collateral Photo</div>

                        <?php if (!empty($loanDetails['photo_url'])): ?>
                            <img src="./uploads/items/<?=$loanDetails['photo_url']?>"
                                class="img-fluid rounded shadow-sm border"
                                alt="NRC Front"
                                style="max-height: 300px;">
                        <?php else: ?>
                            <div class="text-muted fst-italic">No collateral image</div>
                        <?php endif; ?>

                    </div>

                    <!-- AUTO RETURN AMOUNT -->
                    <div class="mb-3">
                        <label class="form-label">Return Amount (Auto)</label>
                        <input type="number"
                               id="returnAmount"
                               name="return_amount"
                               class="form-control"
                               step="0.01"
                               value="<?=$loanDetails['return_amount']?>"
                                readonly
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Return Date (Auto)</label>
                        <input type="date"
                            id="returnDate"
                            name="return_date"
                            class="form-control"
                            value="<?=$loanDetails['return_date']?>"
                            readonly
                            required>
                    </div>
                    <!-- LOAN STATUS -->
                    <div class="mb-3">
                        <label class="form-label">Loan Status</label>
                        <select name="loan_status"
                                id="loan_status"
                                class="form-select"
                                readonly
                                >
                            <option value="<?=$loanDetails['status']?>" selected><?=$loanDetails['status']?></option>
                            <option value="approved">Approve</option>
                            <option value="rejected">Reject</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-light" onclick="loadPage('loans')">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-primary">
                            Update Status
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

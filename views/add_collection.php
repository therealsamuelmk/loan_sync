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
<div class="container-fluid px-0 py-3">

    <div class="container">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="text-primary mb-0">
                <i class="fas fa-plus me-2"></i> Add Collection
            </h4>
            <button class="btn btn-outline-secondary collection-btn" data-page="collections">
                <i class="fas fa-arrow-left me-1"></i> Back
            </button>
        </div>

        <!-- Form Card -->
        <div class="card shadow-sm">
            <div class="card-body">

                <form id="addCollectionForm">

                    <!-- Loan -->
                    <div class="mb-3">
                        <label class="form-label">Loan ID</label>
                        <input type="text" class="form-control" name="loan_id" value="<?=$loanDetails['loan_id']?>" readonly required>
                    </div>

        

                    <!-- Amount -->
                    <div class="mb-3">
                        <label class="form-label">Amount Paid</label>
                        <input type="number" step="0.1" min="0" class="form-control"
                               name="amount_paid" required>
                    </div>

                    <!-- Mode -->
                    <div class="mb-3">
                        <label class="form-label">Collection Mode</label>
                        <select class="form-select" name="collection_mode">
                            <option value="full" selected>Full</option>
                            <option value="partial">Partial</option>
                        </select>
                    </div>

                    <!-- Feedback -->
                    <div class="mb-3">
                        <label class="form-label">Feedback </label>
                        <textarea class="form-control" rows="3"
                                  name="feedback_text"
                                  placeholder="Add short remarks about this collection..."></textarea>
                    </div>
                    <input type="hidden" name="customer_id" value="<?=$loanDetails['customer_id']?>">

                    <!-- Buttons -->
                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-light collection-btn"
                                data-page="collections">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-primary">
                            Save Collection
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

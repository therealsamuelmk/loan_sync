<?php
    require_once '../config/Database.php';
    require_once '../models/LoanModel.php';

    $planId = $_GET['id'] ?? null;
    if (!$planId) {
        echo "<div class='alert alert-danger'>No plan ID provided.</div>";
        exit;
    }

    $db = (new Database())->connect();
    $LoanModel = new LoanModel($db);
    $plans = $LoanModel->getLoanPlanByID($planId);
    
    if (!$plans) {
        echo "<div class='alert alert-danger'>Plan not found.</div>";
        exit;
    }
?>
<div class="container-fluid px-0 py-3">

    <div class="container" style="max-width: 600px;">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="text-primary mb-0">
                <i class="fas fa-plus me-2"></i> Edit Plan
            </h4>
            <button class="btn btn-outline-secondary add-customer-btn" data-page="loan_plans">
                <i class="fas fa-arrow-left me-1"></i> Back to Plans
            </button>
        </div>

        <!-- Form Card -->
        <div class="card shadow-sm">
            <div class="card-body">

                <form id="editPlanForm">
                    <input type="hidden" name="plan_id" value="<?=$planId?>">

                    <div class="form-outline mb-3">
                        <label class="form-label">Plan Duration (Days)</label>
                        <input type="number"
                               name="plan_duration"
                               class="form-control border"
                               min="1"
                               value="<?=$plans['duration_days']?>"
                               required />
                    </div>

                    <div class="form-outline mb-3">
                        <label class="form-label">Interest Percentage (%)</label>
                        <input type="number"
                               name="interest_percentage"
                               class="form-control border"
                               step="0.01"
                               min="0"
                               value="<?=$plans['interest_percentage']?>"
                               required />
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <button type="button"
                                class="btn btn-light add-customer-btn"
                                data-page="loan-plans">
                            Cancel
                        </button>

                        <button type="submit"
                                class="btn btn-primary">
                            Save Changes
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>

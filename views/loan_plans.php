<?php
    require_once '../models/LoanModel.php';
    require_once '../config/Database.php';

    $db = (new Database())->connect();
    $LoanModel = new LoanModel($db);
    $plans = $LoanModel->getLoanPlans();
?>
<div class="container-fluid px-0 py-3">

    <div class="container" >
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="text-primary mb-0">
                <i class="fas fa-list me-2"></i> Loan Plans
            </h4>
            <button class="btn btn-primary add-customer-btn" data-page="add-plan">
                <i class="fas fa-plus me-1"></i> Create New Plan
            </button>
        </div>

        <!-- Table Card -->
        <div class="card shadow-sm">
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle" id="plansTable">
                    <thead class="table-primary">
                        <tr>
                            <th>#</th>
                            <th>Plan Duration</th>
                            <th>Interest %</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- data -->
                         <?php
                            foreach($plans as $plan):
                        ?>
                        <tr>
                            <td><?= $plan['id'] ?></td>
                            <td><?= $plan['duration_days'] ?> days</td>
                            <td><?= $plan['interest_percentage'] ?></td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-primary view-plan-btn" data-id="<?= $plan['id'] ?>"><i class="fas fa-edit"></i></button>
                            </td>
                        </tr>
                        <?php
                         endforeach;
                         ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


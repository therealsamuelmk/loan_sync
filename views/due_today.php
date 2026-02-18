<?php
    require_once '../config/Database.php';
    require_once '../models/LoanModel.php';

    $db = (new Database())->connect();
    $loanModel = new LoanModel($db);
    $dueLoans = $loanModel->getDueToday();
?>
<div class="container-fluid px-0 py-3">

    <div class="container">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="text-warning mb-0">
                <i class="fas fa-exclamation-triangle me-2"></i> Due Today
            </h4>
        </div>

        <!-- Table Card -->
        <div class="card shadow-sm border-start border-warning border-4">
            <div class="card-body table-responsive">

                <!-- Search -->
                <input type="text"
                       id="dueSearch"
                       class="form-control mb-3"
                       placeholder="Search Due loans...">

                <table class="table table-hover align-middle" id="dueLoansTable">
                    <thead class="table-warning">
                        <tr>
                            <th>Loan ID</th>
                            <th>Customer</th>
                            <th>Phone</th>
                            <th>Obtained Loan</th>
                            <th>Loan Duration</th>
                            <th>Return Amount</th>
                            <th>Agent Assigned</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>

                        <!-- data Row -->
                         <?php
                            foreach ($dueLoans as $loan):
                         ?>
                        <tr>
                            <td>LN<?= htmlspecialchars($loan['loan_id']) ?></td>
                            <td><?= htmlspecialchars($loan['first_name']) ?> <?= htmlspecialchars($loan['last_name']) ?></td>
                            <td><?= htmlspecialchars($loan['phone_number']) ?></td>
                            <td>K<?= htmlspecialchars($loan['amount']) ?></td>
                            <td>
                                <span class="badge bg-warning"><?= htmlspecialchars($loan['loan_duration']) ?> Days</span>
                            </td>
                            <td class="text-warning fw-bold">
                               K<?= htmlspecialchars($loan['return_amount'])?>
                            </td>
                            <td>AGT<?= htmlspecialchars($loan['agent_id']) ?></td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-warning make-collection-btn" data-id="<?= htmlspecialchars($loan['loan_id']) ?>">
                                    collect
                                </button>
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

<script>
$(document).ready(function () {

    // Search filter
    $("#dueSearch").on("keyup", function () {
        const value = $(this).val().toLowerCase();
        $("#dueLoansTable tbody tr").filter(function () {
            $(this).toggle(
                $(this).text().toLowerCase().indexOf(value) > -1
            );
        });
    });

});
</script>

<?php
    require_once '../config/Database.php';
    require_once '../models/LoanModel.php';

    $db = (new Database())->connect();
    $loanModel = new LoanModel($db);
    $OverdueLoans = $loanModel->getOverdueLoans();
?>
<div class="container-fluid px-0 py-3">

    <div class="container">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="text-danger mb-0">
                <i class="fas fa-exclamation-triangle me-2"></i> Overdue Loans
            </h4>
        </div>

        <!-- Table Card -->
        <div class="card shadow-sm border-start border-danger border-4">
            <div class="card-body table-responsive">

                <!-- Search -->
                <input type="text"
                       id="overdueSearch"
                       class="form-control mb-3"
                       placeholder="Search overdue loans...">

                <table class="table table-hover align-middle" id="overdueLoansTable">
                    <thead class="table-danger">
                        <tr>
                            <th>Loan ID</th>
                            <th>Customer</th>
                            <th>Phone</th>
                            <th>Obtained Loan</th>
                            <th>Days Overdue</th>
                            <th>Amount Accumulated</th>
                            <th>Agent Assigned</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>

                        <!-- data Row -->
                         <?php
                            foreach ($OverdueLoans as $loan):
                         ?>
                        <tr>
                            <td>LN<?= htmlspecialchars($loan['loan_id']) ?></td>
                            <td><?= htmlspecialchars($loan['first_name']) ?> <?= htmlspecialchars($loan['last_name']) ?></td>
                            <td><?= htmlspecialchars($loan['phone_number']) ?></td>
                            <td>K<?= htmlspecialchars($loan['amount']) ?></td>
                            <td>
                                <span class="badge bg-danger"><?= htmlspecialchars($loan['days_overdue']) ?> Days</span>
                            </td>
                            <td class="text-danger fw-bold">
                               K<?= htmlspecialchars($loan['return_amount']) ?>
                            </td>
                            <td>AGT<?= htmlspecialchars($loan['agent_id']) ?></td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-danger make-collection-btn" data-id="<?= htmlspecialchars($loan['loan_id']) ?>">
                                    Collect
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
    $("#overdueSearch").on("keyup", function () {
        const value = $(this).val().toLowerCase();
        $("#overdueLoansTable tbody tr").filter(function () {
            $(this).toggle(
                $(this).text().toLowerCase().indexOf(value) > -1
            );
        });
    });

});
</script>

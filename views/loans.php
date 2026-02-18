<?php
    require_once '../config/Database.php';
    require_once '../models/LoanModel.php';
    session_start();

    $db = (new Database())->connect();
    $loanModel = new LoanModel($db);
    $loans = $loanModel->getAllLoans();
?>
<div class="container-fluid px-0 py-3">

    <div class="container">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="text-primary mb-0">
                <i class="fas fa-money-bill-wave me-2"></i> Loans
            </h4>
            <button class="btn btn-primary nav-btn" data-page="add_loan">
                <i class="fas fa-plus me-1"></i> New Loan
            </button>
        </div>

        <!-- Loans Table -->
        <div class="card shadow-sm">
            <div class="card-body table-responsive">
                <input class="form-control mb-3" id="loanSearch" placeholder="Search loans..." type="text">
                <table class="table table-hover align-middle" id="loansTable">
                    <thead class="table-primary">
                        <tr>
                            <th>#</th>
                            <th>Customer</th>
                            <th>Agent</th>
                            <th>Plan</th>
                            <th>Amount</th>
                            <th>Return Amount</th>
                            <th>Date Obtained</th>
                            <th>Return Date</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Data row -->
                         <?php
                            foreach ($loans as $loan):
                         ?>
                        <tr>
                            <td>LN<?= htmlspecialchars($loan['loan_id']) ?></td>
                            <td><?= htmlspecialchars($loan['first_name']) ?> <?= htmlspecialchars($loan['last_name']) ?></td>
                            <td>AGT<?= htmlspecialchars($loan['agent_id']) ?></td>
                            <td><?= htmlspecialchars($loan['loan_duration']) ?> Days</td>
                            <td>K<?= htmlspecialchars($loan['amount']) ?></td>
                            <td>K<?= htmlspecialchars($loan['return_amount']) ?></td>
                            <td><?= htmlspecialchars(date('d-m-Y', strtotime($loan['date_obtained']))) ?></td>
                            <td><?= htmlspecialchars(date('d-m-Y', strtotime($loan['return_date']))) ?></td>
                            <td><span class="badge <?php 
                                if($loan['status']=="pending"){
                                    echo 'bg-warning text-dark';
                                    }elseif($loan['status']=="approved"){
                                      echo 'bg-success text-white';  
                                    }elseif($loan['status']=="rejected" || $loan['status']=="overdue"){
                                      echo 'bg-danger text-white';  
                                    }else{
                                       echo 'bg-danger text-white'; 
                                    }  
                                ?>">
                                    <?= htmlspecialchars($loan['status']) ?></span>
                            </td>
                                <?php 
                                    if ($_SESSION['user_type']  === 'admin') {
                                ?>
                            <td class="text-end">
                                <button class="btn btn-sm btn-outline-primary view-loan-btn" data-id="<?= $loan['loan_id'] ?>"><i class="fas fa-edit"></i></button>
                            </td>
                                <?php
                                    }else{
                                        echo"";
                                    }
                                ?>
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

    // SPA loader for "New Loan"
    $(document).on("click", ".create-loan-btn", function(e) {
        e.preventDefault();
        const page = $(this).data("page");
        loadPage(page);
    });

    // Search functionality
    $("#loanSearch").on("keyup", function () {
        const value = $(this).val().toLowerCase();
        $("#loansTable tbody tr").filter(function () {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });
});
</script>

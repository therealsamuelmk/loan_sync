<nav id="sidebar"
     class="vh-100 d-flex flex-column p-3 bg-primary"
     >

    <!-- Brand -->
    <div class="mb-4 text-center">
        <h5 class="fw-bold mb-0">Loan Management</h5>
        <small style="opacity:0.75;">Collateral System</small>
    </div>

    <hr style="border-color: rgba(255,255,255,0.7);" class="my-2">

    <ul class="nav nav-pills flex-column gap-1 flex-grow-1">

        <!-- MAIN -->
        <li class="nav-item">
            <a class="nav-link nav-btn bg-primary text-white d-flex align-items-center"
               data-page="dashboard"
               href="#"
               style="">
                <i class="fas fa-chart-line me-3"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <!-- MANAGEMENT -->
        <li class="nav-item">
            <a class="nav-link nav-btn bg-primary text-white d-flex align-items-center"
               data-page="customer"
               href="#"
               style="">
                <i class="fas fa-users me-3"></i>
                <span>Customers</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link nav-btn text-white bg-primary d-flex align-items-center"
               data-page="loan_plans"
               href="#"
               style="">
                <i class="fas fa-file-invoice-dollar me-3"></i>
                <span>Loan Plans</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link nav-btn text-white bg-primary d-flex align-items-center"
               data-page="loans"
               href="#"
               style="">
                <i class="fas fa-hand-holding-usd me-3"></i>
                <span>Loans</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link nav-btn text-white bg-primary d-flex align-items-center"
               data-page="due_today"
               href="#"
               style="">
                <i class="fas fa-calendar me-3"></i>
                <span>Due Today</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link nav-btn text-white bg-primary d-flex align-items-center"
               data-page="overdue_loans"
               href="#"
               style="">
                <i class="fas fa-exclamation-circle me-3"></i>
                <span>Overdue Loans</span>
            </a>
        </li>

        <!-- COLLECTIONS -->
        <li class="nav-item">
            <a class="nav-link nav-btn text-white d-flex bg-primary align-items-center"
               data-page="collections"
               href="#"
               style="">
                <i class="fas fa-cash-register me-3"></i>
                <span>Collections</span>
            </a>
        </li>
        <?php 
            if (($_SESSION['user_type'] ?? '') === 'admin') {
        ?>
        <li class="nav-item">
            <a class="nav-link nav-btn text-white bg-primary d-flex align-items-center"
               data-page="users"
               href="#"
               style="">
                <i class="fas fa-user me-3"></i>
                <span>Users</span>
            </a>
        </li>
        <?php
            }
        ?>
    </ul>

    <hr style="border-color: rgba(255, 255, 255, 0.7);" class="my-2">

</nav>
<style>
    #sidebar {
        flex: 0 0 260px;
        height: 100vh;
        background-color: #0d6efd;
        color: #fff;
        display: flex;
        flex-direction: column;
        padding: 1.25rem;
        overflow-y: auto;
        scrollbar-width: none;
        transition: all 0.3s ease;
    }
    #sidebar .nav-link.active {
        background-color: #ffffff;
        color: #ffffff !important;
        box-shadow: 0 6px 14px rgba(0,0,0,0.12);
    }

    #sidebar .nav-link.active i {
        color: #ffffff;
    }

    #sidebar .nav-link:hover:not(.active) {
        background: rgba(255,255,255,0.15);
    }
</style>



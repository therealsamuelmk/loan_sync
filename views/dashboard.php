<?php
require_once '../config/Database.php';
require_once '../models/DashboardModel.php';

$db = (new Database())->connect();
$dashboard = new DashboardModel($db);

/* ===============================
   METRICS
=============================== */
$disbursedToday   = $dashboard->disbursedToday();
$disbursedMonth   = $dashboard->disbursedThisMonth();
$dueToday         = $dashboard->dueToday();
$dueMonth         = $dashboard->dueThisMonth();
$expectedToday    = $dashboard->expectedReturnToday();
$expectedMonth    = $dashboard->expectedReturnThisMonth();
$overdue          = $dashboard->totalOverdueLoans();
$activeCustomers  = $dashboard->totalCustomers();

/* ===============================
   TRENDS (Today vs Month Average)
=============================== */
// Avoid division by zero, compare today vs average per day of month
$daysInMonth = date('t'); // total days in current month
$disbursedTrend = $disbursedMonth == 0 ? 100 : round((($disbursedToday - ($disbursedMonth/$daysInMonth)) / ($disbursedMonth/$daysInMonth)) * 100, 1);
$expectedTrend  = $expectedMonth == 0 ? 100 : round((($expectedToday - ($expectedMonth/$daysInMonth)) / ($expectedMonth/$daysInMonth)) * 100, 1);

/* ===============================
   STATS ARRAY (with trend data)
=============================== */
$stats = [
    ["title"=>"Disbursed Today",      "value"=>$disbursedToday, "trend"=>$disbursedTrend],
    ["title"=>"Disbursed This Month", "value"=>$disbursedMonth],
    ["title"=>"Due Today",             "value"=>$dueToday],
    ["title"=>"Due This Month",        "value"=>$dueMonth],
    ["title"=>"Expected Today",        "value"=>$expectedToday, "trend"=>$expectedTrend],
    ["title"=>"Expected This Month",   "value"=>$expectedMonth],
    ["title"=>"Overdue",               "value"=>$overdue],
    ["title"=>"Active Customers",      "value"=>$activeCustomers]
];

/* ===============================
   RECENT LOANS
=============================== */
$recentLoans = $dashboard->recentLoans(5);
?>


<div class="dashboard-container">

    <!-- ================= METRIC CARDS ================= -->
    <div class="dashboard-cards">
        <?php
        $cards = [
            ["title"=>"Disbursed Today",      "value"=>"ZMW ".number_format($disbursedToday,1), "icon"=>"fas fa-coins", "bg"=>"bg-gradient-primary", "trend"=>$disbursedTrend],
            ["title"=>"Disbursed This Month", "value"=>"ZMW ".number_format($disbursedMonth,1), "icon"=>"fas fa-calendar-day", "bg"=>"bg-gradient-success"],
            ["title"=>"Due Today",             "value"=>"ZMW ".number_format($dueToday,1), "icon"=>"fas fa-calendar-check", "bg"=>"bg-gradient-info"],
            ["title"=>"Due This Month",        "value"=>"ZMW ".number_format($dueMonth,1), "icon"=>"fas fa-calendar-alt", "bg"=>"bg-gradient-warning"],
            ["title"=>"Expected Today",        "value"=>"ZMW ".number_format($expectedToday,1), "icon"=>"fas fa-chart-line", "bg"=>"bg-gradient-secondary", "trend"=>$expectedTrend],
            ["title"=>"Expected This Month",   "value"=>"ZMW ".number_format($expectedMonth,1), "icon"=>"fas fa-chart-area", "bg"=>"bg-gradient-dark"],
            ["title"=>"Overdue Loans",               "value"=>$overdue, "icon"=>"fas fa-exclamation-triangle", "bg"=>"bg-gradient-danger"],
            ["title"=>"Active Customers",      "value"=>$activeCustomers, "icon"=>"fas fa-users", "bg"=>"bg-gradient-info"]
        ];

        foreach($cards as $c): ?>
        <div class="dashboard-card">
            <div class="icon-shape <?= $c['bg'] ?>"><i class="<?= $c['icon'] ?>"></i></div>
            <div class="card-content text-end">
                <p class="text-sm mb-1 text-muted"><?= $c['title'] ?></p>
                <h4 class="fw-bold mb-0"><?= $c['value'] ?></h4>
                <?php if(isset($c['trend'])): ?>
                    <span class="trend <?= $c['trend']>=0 ? 'text-success' : 'text-danger' ?>">
                        <?= $c['trend']>=0 ? '▲' : '▼' ?> <?= abs($c['trend']) ?>%
                    </span>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
    </div>

    <!-- ================= RECENT LOANS ================= -->
    <div class="recent-loans">
        <div class="card">
            <div class="card-header">
                <h6><i class="fas fa-list me-2"></i> Recent Loans</h6>
                <button class="btn-view-all nav-btn" data-page="loans">View All</button>
            </div>
            <div class="card-body">
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Customer</th>
                                <th>Agent</th>
                                <th>Plan</th>
                                <th>Amount</th>
                                <th>Return</th>
                                <th>Return Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!$recentLoans): ?>
                                <tr><td colspan="7" class="text-center">No recent loans</td></tr>
                            <?php else: foreach($recentLoans as $i => $loan): ?>
                                <tr>
                                    <td><?= $i+1 ?></td>
                                    <td><?= htmlspecialchars($loan['customer']) ?></td>
                                    <td><?= htmlspecialchars($loan['agent']) ?></td>
                                    <td><?= $loan['duration_days'] ?> days</td>
                                    <td>ZMW <?= number_format($loan['amount'],2) ?></td>
                                    <td>ZMW <?= number_format($loan['return_amount'],2) ?></td>
                                    <td><?= htmlspecialchars($loan['return_date']) ?></td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

<style>/* ================= DASHBOARD CONTAINER ================= */
.dashboard-container {
    padding: 1rem 2rem;
    display: flex;
    flex-direction: column;
    gap: 2.5rem; /* vertical spacing between sections */
}

/* ================= DASHBOARD CARDS GRID ================= */
.dashboard-cards {
    display: grid;
    grid-template-columns: repeat(4, 1fr); /* 4 cards per row */
    gap: 2rem 1.5rem; /* row gap 2rem, column gap 1.5rem */
    width: 100%;
}

@media (max-width: 1200px) {
    .dashboard-cards {
        grid-template-columns: repeat(3, 1fr);
        gap: 1.75rem 1rem;
    }
}
@media (max-width: 992px) {
    .dashboard-cards {
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem 1rem;
    }
}
@media (max-width: 576px) {
    .dashboard-cards {
        grid-template-columns: 1fr;
        gap: 1rem 0;
    }
}

/* ================= CARD STYLING ================= */
.dashboard-card {
    background: #fff;
    border-radius: 0.75rem;
    box-shadow: 0 6px 18px rgba(0,0,0,0.12);
    position: relative;
    padding: 1.5rem 1rem 1rem 1rem;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    min-height: 180px;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}

.dashboard-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 18px 45px rgba(0,0,0,0.18);
}

/* ================= ICON IN CARD ================= */
.icon-shape {
    width: 56px;
    height: 56px;
    border-radius: 14px;
    position: absolute;
    top: -28px;
    right: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    color: #fff;
}

/* ================= GRADIENTS ================= */
.bg-gradient-primary { background: linear-gradient(45deg,#1a73e8,#4285f4); }
.bg-gradient-success { background: linear-gradient(45deg,#0f9d58,#34a853); }
.bg-gradient-info    { background: linear-gradient(45deg,#039be5,#29b6f6); }
.bg-gradient-warning { background: linear-gradient(45deg,#fbbc05,#ffca28); }
.bg-gradient-danger  { background: linear-gradient(45deg,#d93025,#ea4335); }
.bg-gradient-secondary { background: linear-gradient(45deg,#6c757d,#adb5bd); }
.bg-gradient-dark { background: linear-gradient(45deg,#343a40,#495057); }

/* ================= TRENDS ================= */
.trend {
    font-size: 0.85rem;
    font-weight: 600;
    margin-top: 0.5rem;
    display: inline-block;
}
.text-success { color: #34a853 !important; }
.text-danger  { color: #ea4335 !important; }

/* ================= RECENT LOANS TABLE ================= */
.recent-loans .card {
    box-shadow: 0 6px 18px rgba(0,0,0,0.12);
    border-radius: 0.75rem;
    overflow: hidden;
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: linear-gradient(45deg,#1a73e8,#4285f4);
    color: #fff;
    padding: 0.75rem 1rem;
}

.btn-view-all {
    background: #fff;
    color: #1a73e8;
    border: none;
    padding: 0.25rem 0.75rem;
    border-radius: 0.35rem;
    cursor: pointer;
    transition: background 0.2s ease, color 0.2s ease;
}
.btn-view-all:hover {
    background: #e8f0fe;
    color: #1a73e8;
}

.card-body {
    padding: 0.5rem 1rem;
}

.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 600px;
}

table th, table td {
    padding: 0.75rem 0.5rem;
    text-align: left;
    border-bottom: 1px solid #dee2e6;
}

table th {
    font-weight: 600;
    background: #f8f9fa;
}

.text-center { text-align: center; }

</style>

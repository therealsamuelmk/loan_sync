<?php
require_once '../config/Database.php';
require_once '../models/DashboardModel.php';

$db = (new Database())->connect();
$dashboard = new DashboardModel($db);

/* ===============================
   STATS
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
   TRENDS (Today vs Month)
=============================== */
$disbursedTrend = $disbursedMonth == 0 ? 100 : round((($disbursedToday - ($disbursedMonth/30)) / ($disbursedMonth/30)) * 100, 1);
$expectedTrend  = $expectedMonth == 0 ? 100 : round((($expectedToday - ($expectedMonth/30)) / ($expectedMonth/30)) * 100, 1);
?>

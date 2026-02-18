<?php

class DashboardModel
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    /* ===============================
       TOTAL COUNTS
    =============================== */

    public function totalCustomers()
    {
        return $this->fetchValue("SELECT COUNT(*) FROM customers");
    }

    public function totalLoans()
    {
        return $this->fetchValue("SELECT COUNT(*) FROM loans");
    }

    public function totalActiveLoans()
    {
        return $this->fetchValue("
            SELECT COUNT(*) 
            FROM loans 
            WHERE return_date >= CURDATE()
        ");
    }

    public function totalOverdueLoans()
    {
        return $this->fetchValue("
            SELECT COUNT(*) 
            FROM loans 
            WHERE return_date < CURDATE() AND loan_status != 'completed'
        ");
    }

    public function totalLoanAmount()
    {
        return $this->fetchValue("
            SELECT IFNULL(SUM(amount),0) FROM loans
        ");
    }

    public function totalExpectedReturn()
    {
        return $this->fetchValue("
            SELECT IFNULL(SUM(return_amount),0) FROM loans
        ");
    }

    /* ===============================
       DAILY TRENDS (LIGHTWEIGHT)
    =============================== */

    public function todayLoans()
    {
        return $this->fetchValue("
            SELECT COUNT(*) 
            FROM loans 
            WHERE DATE(date_obtained) = CURDATE()
        ");
    }

    public function yesterdayLoans()
    {
        return $this->fetchValue("
            SELECT COUNT(*) 
            FROM loans 
            WHERE DATE(date_obtained) = CURDATE() - INTERVAL 1 DAY
        ");
    }

    /* ===============================
       RECENT LOANS (FOR TABLE)
    =============================== */

    public function recentLoans($limit = 5)
    {
        $query = "
            SELECT 
                l.id,
                CONCAT(c.first_name,' ',c.last_name) AS customer,
                u.first_name AS agent,
                lp.duration_days,
                l.amount,
                l.return_amount,
                l.return_date
            FROM loans l
            JOIN customers c ON c.id = l.customer_id
            JOIN users u ON u.id = l.agent_id
            JOIN loan_plans lp ON lp.id = l.loan_plan_id
            ORDER BY l.id DESC
            LIMIT :limit
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* ===============================
       HELPER
    =============================== */

    private function fetchValue($sql)
    {
        $stmt = $this->conn->query($sql);
        return (int)$stmt->fetchColumn();
    }

    /* ===============================
    NEW METRICS
    =============================== */

    public function disbursedToday()
    {
        return $this->fetchValue("
            SELECT IFNULL(SUM(amount),0) 
            FROM loans 
            WHERE DATE(date_obtained) = CURDATE() AND loan_status = 'approved'
        ");
    }

    public function disbursedThisMonth()
    {
        return $this->fetchValue("
            SELECT IFNULL(SUM(amount),0)
            FROM loans
            WHERE YEAR(date_obtained) = YEAR(CURDATE())
            AND MONTH(date_obtained) = MONTH(CURDATE()) AND loan_status = 'approved' OR loan_status = 'completed' OR loan_status = 'overdue'
        ");
    }

    public function dueToday()
    {
        return $this->fetchValue("
            SELECT IFNULL(SUM(return_amount),0)
            FROM loans
            WHERE return_date = CURDATE() AND loan_status != 'completed'
        ");
    }

    public function dueThisMonth()
    {
        return $this->fetchValue("
            SELECT IFNULL(SUM(return_amount),0)
            FROM loans
            WHERE YEAR(return_date) = YEAR(CURDATE())
            AND MONTH(return_date) = MONTH(CURDATE())
            AND loan_status != 'completed' OR loan_status = 'pending' OR loan_status = 'rejected'
        ");
    }

    public function expectedReturnToday()
    {
        return $this->fetchValue("
            SELECT IFNULL(SUM(return_amount),0)
            FROM loans
            WHERE DATE(return_date) = CURDATE()
        ");
    }

    public function expectedReturnThisMonth()
    {
        return $this->fetchValue("
            SELECT IFNULL(SUM(return_amount),0)
            FROM loans
            WHERE YEAR(date_obtained) = YEAR(CURDATE())
            AND MONTH(return_date) = MONTH(CURDATE()) AND loan_status != 'completed' OR loan_status = 'pending' OR loan_status = 'rejected'
        ");
    }

}

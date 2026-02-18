<?php
    class LoanModel {
        private $conn;
        private $table_name = "loans";
        private $plan_table = "loan_plans";

        public function __construct($db) {
            $this->conn = $db;
        }

        public function createLoan($customer_id,$agent_id, $loan_plan_id,$amount,$collateral_description
        ,$photo_url,$return_amount,$date_obtained,$return_date) {
            $query = "INSERT INTO " . $this->table_name . " (customer_id, agent_id, loan_plan_id, amount, collateral_description, photo_url, return_amount, date_obtained, return_date) VALUES (:customer_id, :agent_id, :loan_plan_id, :amount, :collateral_description, :photo_url, :return_amount, :date_obtained, :return_date)";
            $stmt = $this->conn->prepare($query);

            // Sanitize inputs
            $customer_id = htmlspecialchars(strip_tags($customer_id));
            $agent_id = htmlspecialchars(strip_tags($agent_id));
            $loan_plan_id = htmlspecialchars(strip_tags($loan_plan_id));
            $amount = htmlspecialchars(strip_tags($amount));
            $collateral_description = htmlspecialchars(strip_tags($collateral_description));
            $photo_url = htmlspecialchars(strip_tags($photo_url));
            $return_amount = htmlspecialchars(strip_tags($return_amount));
            $date_obtained = htmlspecialchars(strip_tags($date_obtained));
            $return_date = htmlspecialchars(strip_tags($return_date));

            // Bind parameters
            $stmt->bindParam(':customer_id', $customer_id);
            $stmt->bindParam(':agent_id', $agent_id);
            $stmt->bindParam(':loan_plan_id', $loan_plan_id);
            $stmt->bindParam(':amount', $amount);
            $stmt->bindParam(':collateral_description', $collateral_description);
            $stmt->bindParam(':photo_url', $photo_url);
            $stmt->bindParam(':return_amount', $return_amount);
            $stmt->bindParam(':date_obtained', $date_obtained);
            $stmt->bindParam(':return_date', $return_date);

            try {
                if ($stmt->execute()) {
                    return true;
                }
                return false;
            } catch (PDOException $e) {
                file_put_contents('logs/db_errors.log', date('Y-m-d H:i:s') . " - Loan Creation Error: " . $e->getMessage() . "\n", FILE_APPEND);
                return false;
            }
        }
        public function createLoanPlans($duration_days,$interest_percentage) {
            $query = "INSERT INTO loan_plans (duration_days, interest_percentage) VALUES (:duration_days, :interest_percentage)";
            $stmt = $this->conn->prepare($query);

            // Sanitize inputs
            $duration_days = htmlspecialchars(strip_tags($duration_days));
            $interest_percentage = htmlspecialchars(strip_tags($interest_percentage));
            // Bind parameters
            $stmt->bindParam(':duration_days', $duration_days);
            $stmt->bindParam(':interest_percentage', $interest_percentage);

            try {
                if ($stmt->execute()) {
                    return true;
                }
                return false;
            } catch (PDOException $e) {
                file_put_contents('logs/db_errors.log', date('Y-m-d H:i:s') . " - Loan Plan Creation Error: " . $e->getMessage() . "\n", FILE_APPEND);
                return false;
            }

        }
        public function getLoanPlans() {
            
            $query = "SELECT * FROM loan_plans";
            $stmt = $this->conn->prepare($query);

            try {
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                file_put_contents('logs/db_errors.log', date('Y-m-d H:i:s') . " - Fetch Loan Plans Error: " . $e->getMessage() . "\n", FILE_APPEND);
                return [];
            }
        }
        public function getLoanPlanByID($id) {
            $query = "SELECT * FROM " . $this->plan_table . " WHERE id = :id LIMIT 0,1";
            $stmt = $this->conn->prepare($query);

            // Sanitize input
            $id = htmlspecialchars(strip_tags($id));

            // Bind parameter
            $stmt->bindParam(':id', $id);

            try {
                $stmt->execute();
                return $stmt->fetch(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                file_put_contents('db_errors.log', date('Y-m-d H:i:s') . " - Fetch Customer By ID Error: " . $e->getMessage() . "\n", FILE_APPEND);
                return null;
            }
        }
        public function editPlan($id,$duration_days,$interest_percentage){
            $query = "UPDATE ".$this->plan_table." SET interest_percentage = :interest, duration_days = :duration WHERE id = :id";
            $stmt = $this->conn->prepare($query);

            // Sanitize input
            $id = htmlspecialchars(strip_tags($id));
            $duration_days = htmlspecialchars(strip_tags($duration_days));
            $interest_percentage = htmlspecialchars(strip_tags($interest_percentage));

            // Bind parameter
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':interest', $interest_percentage);
            $stmt->bindParam(':duration', $duration_days);
            try {
                if ($stmt->execute()) {
                    return true;
                }
                return false;
            } catch (PDOException $e) {
                file_put_contents('logs/db_errors.log', date('Y-m-d H:i:s') . " - Loan Plan Creation Error: " . $e->getMessage() . "\n", FILE_APPEND);
                return false;
            }
        }
        public function getAllLoans() {
            $query = "
                SELECT 
                    l.id AS loan_id,
                    c.first_name,
                    c.last_name,
                    lp.duration_days AS loan_duration,
                    lp.interest_percentage,
                    l.agent_id,
                    l.amount,
                    l.return_amount,
                    l.collateral_description,
                    l.photo_url,
                    l.date_obtained,
                    l.return_date,
                    l.loan_status,
                    CASE 
                        WHEN l.loan_status = 'completed' THEN 'Completed'
                        WHEN l.return_date < CURDATE() AND l.loan_status != 'completed' THEN 'Overdue'
                        ELSE l.loan_status
                    END AS status
                FROM loans l
                INNER JOIN customers c ON l.customer_id = c.id
                INNER JOIN loan_plans lp ON l.loan_plan_id = lp.id
                ORDER BY l.id DESC
            ";

            $stmt = $this->conn->prepare($query);

            try {
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                // Log any database errors
                file_put_contents(
                    'logs/db_errors.log',
                    date('Y-m-d H:i:s') . " - Get Loans Error: " . $e->getMessage() . "\n",
                    FILE_APPEND
                );
                return [];
            }
        }
        public function getOverdueLoans(){
                $query = "
                SELECT 
                    l.id AS loan_id,
                    c.first_name,
                    c.last_name,
                    c.phone_number,
                    lp.duration_days AS loan_duration,
                    lp.interest_percentage,
                    l.agent_id,
                    l.amount,
                    l.return_amount,
                    l.collateral_description,
                    l.photo_url,
                    l.date_obtained,
                    l.return_date,
                    l.loan_status,
                    CURDATE() - l.return_date AS days_overdue,
                    CASE 
                        WHEN l.loan_status = 'completed' THEN 'Completed'
                        WHEN l.return_date < CURDATE() AND l.loan_status != 'completed' THEN 'overdue'
                        ELSE l.loan_status
                    END AS status
                FROM loans l
                INNER JOIN customers c ON l.customer_id = c.id
                INNER JOIN loan_plans lp ON l.loan_plan_id = lp.id
                WHERE l.return_date < CURDATE() AND l.loan_status != 'completed'
                ORDER BY l.id DESC
            ";

            $stmt = $this->conn->prepare($query);

            try {
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                // Log any database errors
                file_put_contents(
                    'logs/db_errors.log',
                    date('Y-m-d H:i:s') . " - Get Loans Error: " . $e->getMessage() . "\n",
                    FILE_APPEND
                );
                return [];
            }

        }

        public function getDueToday(){
                $query = "
                SELECT 
                    l.id AS loan_id,
                    c.first_name,
                    c.last_name,
                    c.phone_number,
                    lp.duration_days AS loan_duration,
                    lp.interest_percentage,
                    l.agent_id,
                    l.amount,
                    l.return_amount,
                    l.date_obtained,
                    l.return_date,
                    l.loan_status,
                    CASE 
                        WHEN l.loan_status = 'completed' THEN 'Completed'
                        WHEN l.return_date < CURDATE() AND l.loan_status != 'completed' THEN 'overdue'
                        ELSE l.loan_status
                    END AS status
                FROM loans l
                INNER JOIN customers c ON l.customer_id = c.id
                INNER JOIN loan_plans lp ON l.loan_plan_id = lp.id
                WHERE l.return_date = CURDATE()
                ORDER BY l.id DESC
            ";

            $stmt = $this->conn->prepare($query);

            try {
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                // Log any database errors
                file_put_contents(
                    'logs/db_errors.log',
                    date('Y-m-d H:i:s') . " - Get Loans Error: " . $e->getMessage() . "\n",
                    FILE_APPEND
                );
                return [];
            }

        }
        public function getLoanById($id){

                $query = "
                SELECT 
                    l.id AS loan_id,
                    l.customer_id,
                    c.first_name,
                    c.last_name,
                    c.nrc_number,
                    lp.duration_days AS loan_duration,
                    lp.interest_percentage,
                    l.agent_id,
                    l.amount,
                    l.return_amount,
                    l.collateral_description,
                    l.photo_url,
                    l.date_obtained,
                    l.return_date,
                    l.loan_status,
                    CASE 
                        WHEN l.loan_status = 'completed' THEN 'Completed'
                        WHEN l.return_date < CURDATE() AND l.loan_status != 'completed' THEN 'Overdue'
                        ELSE l.loan_status
                    END AS status
                FROM loans l
                INNER JOIN customers c ON l.customer_id = c.id
                INNER JOIN loan_plans lp ON l.loan_plan_id = lp.id
                WHERE l.id = :loan_id
                ORDER BY l.id DESC
            ";

            $stmt = $this->conn->prepare($query);
            // Bind parameter
            $stmt->bindParam(':loan_id', $id);

            try {
                $stmt->execute();
                return $stmt->fetch(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                // Log any database errors
                file_put_contents(
                    'db_errors.log',
                    date('Y-m-d H:i:s') . " - Get Loans Error: " . $e->getMessage() . "\n",
                    FILE_APPEND
                );
                return [];
            }
        }
        public function deleteLoanPlan($plan_id) {
            $query = "DELETE FROM loan_plans WHERE id = :plan_id";
            $stmt = $this->conn->prepare($query);

            // Sanitize input
            $plan_id = htmlspecialchars(strip_tags($plan_id));

            // Bind parameter
            $stmt->bindParam(':plan_id', $plan_id);

            try {
                if ($stmt->execute()) {
                    return true;
                }
                return false;
            } catch (PDOException $e) {
                file_put_contents('logs/db_errors.log', date('Y-m-d H:i:s') . " - Delete Loan Plan Error: " . $e->getMessage() . "\n", FILE_APPEND);
                return false;
            }
        }
        public function changeStatus($id,$status){
            $query = "UPDATE ".$this->table_name." SET loan_status = :status WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $id = htmlspecialchars(strip_tags($id));
            $status = htmlspecialchars(strip_tags($status));

            $stmt->bindParam(":status",$status);
            $stmt->bindParam(":id",$id);

            try {
                if ($stmt->execute()) {
                    return true;
                }
                return false;
            } catch (PDOException $e) {
                file_put_contents('logs/db_errors.log', date('Y-m-d H:i:s') . " - Loan Plan Creation Error: " . $e->getMessage() . "\n", FILE_APPEND);
                return false;
            }
        }
        public function reduceAmount($id,$amount){
            $query = "UPDATE {$this->table_name} SET return_amount = return_amount - :amount WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $id = htmlspecialchars(strip_tags($id));
            $amount = htmlspecialchars(strip_tags($amount));

            $stmt->bindParam(":amount",$amount);
            $stmt->bindParam(":id",$id);

            try {
                if ($stmt->execute()) {
                    return true;
                }
                return false;
            } catch (PDOException $e) {
                file_put_contents('logs/db_errors.log', date('Y-m-d H:i:s') . " - Loan Plan Creation Error: " . $e->getMessage() . "\n", FILE_APPEND);
                return false;
            }
        }
        public function increaseAmount(){
            $query = "UPDATE {$this->table_name}
            SET 
            return_amount = return_amount + (0.01 * return_amount),
            last_updated = CURDATE()
            WHERE 
            return_date < CURDATE()
            AND (last_updated IS NULL OR last_updated < CURDATE());
            ";
            $stmt = $this->conn->prepare($query);
            try {
                if ($stmt->execute()) {
                    return true;
                }
                return false;
            } catch (PDOException $e) {
                file_put_contents('logs/db_errors.log', date('Y-m-d H:i:s') . " - Loan Plan Creation Error: " . $e->getMessage() . "\n", FILE_APPEND);
                return false;
            }
        }

    }
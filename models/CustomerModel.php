<?php
    class CustomerModel {
        private $conn;
        private $table_name = "customers";

        public function __construct($db) {
            $this->conn = $db;
        }

        public function createCustomer($first_name,$last_name,$phone_number,$nrc_number,$nrc_front,$nrc_back,$date_of_birth,$employment_status) {
            $query = "INSERT INTO " . $this->table_name . " (first_name, last_name, phone_number, nrc_number, nrc_front, nrc_back, date_of_birth, employment_status) VALUES (:first_name, :last_name, :phone_number, :nrc_number, :nrc_front, :nrc_back, :date_of_birth, :employment_status)";
            $stmt = $this->conn->prepare($query);

            // Sanitize inputs
            $first_name = htmlspecialchars(strip_tags($first_name));
            $last_name = htmlspecialchars(strip_tags($last_name));
            $phone_number = htmlspecialchars(strip_tags($phone_number));
            $nrc_number = htmlspecialchars(strip_tags($nrc_number));
            $nrc_front = htmlspecialchars(strip_tags($nrc_front));
            $nrc_back = htmlspecialchars(strip_tags($nrc_back));
            $date_of_birth = htmlspecialchars(strip_tags($date_of_birth));
            $employment_status = htmlspecialchars(strip_tags($employment_status));

            // Bind parameters
            $stmt->bindParam(':first_name', $first_name);
            $stmt->bindParam(':last_name', $last_name);
            $stmt->bindParam(':phone_number', $phone_number);
            $stmt->bindParam(':nrc_number', $nrc_number);
            $stmt->bindParam(':nrc_front', $nrc_front);
            $stmt->bindParam(':nrc_back', $nrc_back);
            $stmt->bindParam(':date_of_birth', $date_of_birth);
            $stmt->bindParam(':employment_status', $employment_status);

            try {
                if ($stmt->execute()) {
                    return true;
                }
                return false;
            } catch (PDOException $e) {
                file_put_contents('logs/db_errors.log', date('Y-m-d H:i:s') . " - User Creation Error: " . $e->getMessage() . "\n", FILE_APPEND);
                return false;
            }
        }
        public function getAllCustomers() {
            $query = "SELECT * FROM " . $this->table_name;
            $stmt = $this->conn->prepare($query);

            try {
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                file_put_contents('logs/db_errors.log', date('Y-m-d H:i:s') . " - Fetch Customers Error: " . $e->getMessage() . "\n", FILE_APPEND);
                return [];
            }
        }
        public function getCustomerById($id) {
            $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id LIMIT 0,1";
            $stmt = $this->conn->prepare($query);

            // Sanitize input
            $id = htmlspecialchars(strip_tags($id));

            // Bind parameter
            $stmt->bindParam(':id', $id);

            try {
                $stmt->execute();
                return $stmt->fetch(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                file_put_contents('logs/db_errors.log', date('Y-m-d H:i:s') . " - Fetch Customer By ID Error: " . $e->getMessage() . "\n", FILE_APPEND);
                return null;
            }
        }
        public function searchByNRC($q) {
            $stmt = $this->conn->prepare(
                "SELECT id, first_name, last_name, nrc_number
                FROM customers
                WHERE nrc_number LIKE ?
                LIMIT 10"
            );
            $stmt->execute(["%$q%"]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }


    }
<?php
    class CollectionModel {
        private $conn;
        private $table_name = "collections";

        public function __construct($db) {
            $this->conn = $db;
        }

        public function recordCollection($loan_id,$agent_id,$customer_id,$amount_paid,$collection_mode,$feedback_text) {
            $query = "INSERT INTO " . $this->table_name . " (loan_id, agent_id, customer_id, amount_paid, collection_mode, feedback_text) VALUES (:loan_id, :agent_id, :customer_id, :amount_paid, :collection_mode, :feedback_text)";
            $stmt = $this->conn->prepare($query);
            // Sanitize inputs
            $loan_id = htmlspecialchars(strip_tags($loan_id));
            $agent_id = htmlspecialchars(strip_tags($agent_id));
            $customer_id = htmlspecialchars(strip_tags($customer_id));
            $amount_paid = htmlspecialchars(strip_tags($amount_paid));
            $collection_mode = htmlspecialchars(strip_tags($collection_mode));
            $feedback_text = htmlspecialchars(strip_tags($feedback_text));

            // Bind parameters
            $stmt->bindParam(':loan_id', $loan_id);
            $stmt->bindParam(':agent_id', $agent_id);
            $stmt->bindParam(':customer_id', $customer_id);
            $stmt->bindParam(':amount_paid', $amount_paid);
            $stmt->bindParam(':collection_mode', $collection_mode);
            $stmt->bindParam(':feedback_text', $feedback_text);

            try {
                if ($stmt->execute()) {
                    return true;
                }
                return false;
            } catch (PDOException $e) {
                file_put_contents('logs/db_errors.log', date('Y-m-d H:i:s') . " - Collection Recording Error: " . $e->getMessage() . "\n", FILE_APPEND);
                return false;
            }
        }
        public function getAllCollections() {
            //fettch all collections with customer name and loan details
            $query = "SELECT col.*, c.first_name AS customer_first_name, c.last_name AS customer_last_name, l.id AS loan_id, l.agent_id AS agent_id, l.amount AS loan_amount, l.return_date
                      FROM " . $this->table_name . " col
                      JOIN customers c ON col.customer_id = c.id
                      JOIN loans l ON col.loan_id = l.id";
            $stmt = $this->conn->prepare($query);

            try {
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                file_put_contents('logs/db_errors.log', date('Y-m-d H:i:s') . " - Fetch Collections Error: " . $e->getMessage() . "\n", FILE_APPEND);
                return [];
            }
        }
        public function getCollectionByid($id){
            $query = "SELECT * FROM collections WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id',$id);
        }

    }
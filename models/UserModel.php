<?php
    class UserModel {
        private $conn;
        private $table_name = "users";

        public function __construct($db) {
            $this->conn = $db;
        }

        public function createUser($first_name,$last_name,$phone_number,$role, $password) {
            $query = "INSERT INTO " . $this->table_name . " (first_name, last_name, phone_number, role, password) VALUES (:first_name, :last_name, :phone_number, :role, :password)";
            $stmt = $this->conn->prepare($query);

            // Sanitize inputs
            $first_name = htmlspecialchars(strip_tags($first_name));
            $last_name = htmlspecialchars(strip_tags($last_name));
            $phone_number = htmlspecialchars(strip_tags($phone_number));
            $role = htmlspecialchars(strip_tags($role));
            $password = password_hash($password, PASSWORD_DEFAULT);

            // Bind parameters
            $stmt->bindParam(':first_name', $first_name);
            $stmt->bindParam(':last_name', $last_name);
            $stmt->bindParam(':phone_number', $phone_number);
            $stmt->bindParam(':role', $role);
            $stmt->bindParam(':password', $password);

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
        public function authenticateUser($username, $password) {
            $query = "SELECT * FROM " . $this->table_name . " WHERE phone_number = :username LIMIT 0,1";
            $stmt = $this->conn->prepare($query);

            // Sanitize input
            $username = htmlspecialchars(strip_tags($username));

            // Bind parameter
            $stmt->bindParam(':username', $username);

            try {
                $stmt->execute();
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($user && password_verify($password, $user['password'])) {
                    return ['id' => $user['id'],'phone' => $user['phone_number'], 'user_type' => $user['role']];
                }
                return null;
            } catch (PDOException $e) {
                $file = 'logs/db_errors.log';
                $message = date('Y-m-d H:i:s') . " - User Authentication Error: " . $e->getMessage() . "\n";
                file_put_contents($file, $message, FILE_APPEND);
                return null;
            }
        }
        public function getAllUsers() {
            $query = "SELECT * FROM " . $this->table_name;
            $stmt = $this->conn->prepare($query);

            try {
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                file_put_contents('logs/db_errors.log', date('Y-m-d H:i:s') . " - Fetch Users Error: " . $e->getMessage() . "\n", FILE_APPEND);
                return [];
            }
        }
        public function changePassword($user_id, $current_password, $new_password)
        {
            // 1) Fetch current password hash
            $query = "SELECT password FROM " . $this->table_name . " WHERE id = :id LIMIT 1";
            $stmt = $this->conn->prepare($query);

            $user_id = htmlspecialchars(strip_tags($user_id));
            $stmt->bindParam(':id', $user_id);

            try {
                $stmt->execute();
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$user) {
                    return ["success" => false, "message" => "User not found."];
                }

                // 2) Verify current password
                if (!password_verify($current_password, $user['password'])) {
                    return ["success" => false, "message" => "Current password is incorrect."];
                }

                // 3) Prevent setting same password (optional but recommended)
                if (password_verify($new_password, $user['password'])) {
                    return ["success" => false, "message" => "New password cannot be the same as the current password."];
                }

                // 4) Hash and update
                $new_hash = password_hash($new_password, PASSWORD_DEFAULT);

                $update = "UPDATE " . $this->table_name . " SET password = :password WHERE id = :id";
                $updateStmt = $this->conn->prepare($update);
                $updateStmt->bindParam(':password', $new_hash);
                $updateStmt->bindParam(':id', $user_id);

                if ($updateStmt->execute()) {
                    return ["success" => true, "message" => "Password updated successfully."];
                }

                return ["success" => false, "message" => "Failed to update password."];

            } catch (PDOException $e) {
                file_put_contents(
                    'logs/db_errors.log',
                    date('Y-m-d H:i:s') . " - Change Password Error: " . $e->getMessage() . "\n",
                    FILE_APPEND
                );
                return ["success" => false, "message" => "Server error. Try again later."];
            }
        }

        public function deleteUser($user_id) {
            $query = "DELETE FROM " . $this->table_name . " WHERE id = :user_id";
            $stmt = $this->conn->prepare($query);

            // Sanitize input
            $user_id = htmlspecialchars(strip_tags($user_id));

            // Bind parameter
            $stmt->bindParam(':user_id', $user_id);

            try {
                if ($stmt->execute()) {
                    return true;
                }
                return false;
            } catch (PDOException $e) {
                file_put_contents('logs/db_errors.log', date('Y-m-d H:i:s') . " - Delete User Error: " . $e->getMessage() . "\n", FILE_APPEND);
                return false;
            }
        }
        public function getUserById($user_id) {
            $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id LIMIT 0,1";
            $stmt = $this->conn->prepare($query);

            // Sanitize input
            $user_id = htmlspecialchars(strip_tags($user_id));

            // Bind parameter
            $stmt->bindParam(':id', $user_id);

            try {
                $stmt->execute();
                return $stmt->fetch(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                file_put_contents('logs/db_errors.log', date('Y-m-d H:i:s') . " - Fetch User By ID Error: " . $e->getMessage() . "\n", FILE_APPEND);
                return null;
            }
        }
    }
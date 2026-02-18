<?php
    class Database{
        private $conn;
        public function connect(){
            $this->conn = null;
            try{
                $host = "localhost";
                $db_name = "loan_sync";
                $username = "root";
                $password = "";
                $this->conn = new PDO("mysql:host=".$host.";dbname=".$db_name, $username, $password);
                $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            }catch(PDOException $e){
                $file = 'logs/db_errors.log';
                $message = date('Y-m-d H:i:s') . " - Database Connection Error: " . $e->getMessage() . "\n";
                file_put_contents($file, $message, FILE_APPEND);
            }
            return $this->conn;
        }
    }

?>
<?php

class Database
{
    private $servername = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "UnityCareClinicV2";

    private $conn;
    public function getConnection()
    {
        try {
            $this->conn = new PDO("mysql:host = $this->servername;dbname=$this->dbname", $this->username, $this->password);
            if ($this->conn) {
                return $this->conn;
            }
        } catch (PDOException $err) {
            echo "connected failed", $err->getMessage();
        }
    }
}

<?php

session_start();
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../validation/Validator.php';


class Login
{


    private $conn;
    private $errors = [];
    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function login()
    {

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            echo "Invalid request method";
            return;
        }
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';


        if (empty($email) || empty($password)) {
            echo "email and password are required";
            exit;
        }
        if (!Validator::emailValidation($email)) {
            $this->errors[] = "incorrect email or password ";
            exit;
        }
        if (!empty($this->errors)) {
            foreach ($this->errors as $err) {
                echo $err . "<br>";
            }
            return;
        }
        $query = "SELECT * FROM users WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':email' => $email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];

           
            switch ($user['role']) {
                case 'admin':
                    header("Location: ../index.php");
                    exit;
                case 'doctor':
                    header("Location: ../pages/doctor_dashboard.php");
                    exit;
                case 'patient':
                    header("Location: ../pages/patient_dashboard.php");
                    exit;
                default:
                    header("Location: ../index.php");
                    exit;
            }
        } else {
            echo "incorrect email or password ";
        }
       
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $log = new Login();
    $log->login();
}

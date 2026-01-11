<?php
require_once __DIR__ . '/../validation/Validator.php';
require_once __DIR__ .'/../config/Database.php';
require_once __DIR__ . '/../models/Doctors.php';
require_once __DIR__ . '/BaseRepository.php';

class DoctorRepository implements BaseRepository
{
    private $connection;

    public function __construct()
    {
        $db = new Database();
        $this->connection = $db->getConnection();
    }

    public function Insert(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo "Invalid request method";
            return;
        }

        $first_name = $_POST['first_name'] ?? '';
        $last_name = $_POST['last_name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $specialization = $_POST['specialization'] ?? '';
        $department = $_POST['department'] ?? '';

        
        
        try {
            $this->connection->beginTransaction();

        
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $this->connection->prepare("
                INSERT INTO users (first_name, last_name, email, password, role)
                VALUES (:first_name, :last_name, :email, :password, 'doctor')
            ");

            $stmt->execute([
                ":first_name" => $first_name,
                ":last_name" => $last_name,
                ":email" => $email,
                ":password" => $hashed_password
            ]);

            $userId = $this->connection->lastInsertId();

        
            $stmt = $this->connection->prepare("
                INSERT INTO doctors (doctor_id, specialization, department_id)
                VALUES (:id, :specialization, :department_id)
            ");

            $stmt->execute([
                ":id" => $userId,
                ":specialization" => $specialization,
                ":department_id" => $department
            ]);

            $this->connection->commit();
            header("Location: ../index.php"); 
        } catch (PDOException $e) {
            $this->connection->rollBack();
            echo "Error: " . $e->getMessage();
        }
    }

    public function Edit($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo "Invalid request method";
            return;
        }

        $first_name = $_POST['first_name'] ?? '';
        $last_name = $_POST['last_name'] ?? '';
        $email = $_POST['email'] ?? '';
        $specialization = $_POST['specialization'] ?? '';
        $department = $_POST['department'] ?? '';
        
   
        
        try {
             $this->connection->beginTransaction();
             
            
             $queryUser = "UPDATE users SET first_name = :first_name, last_name = :last_name, email = :email WHERE id = :id";
             $stmtUser = $this->connection->prepare($queryUser);
             $stmtUser->execute([
                 ':first_name' => $first_name,
                 ':last_name' => $last_name,
                 ':email' => $email,
                 ':id' => $id
             ]);

            
             $queryDoc = "UPDATE doctors SET specialization = :specialization, department_id = :department WHERE doctor_id = :id";
             $stmtDoc = $this->connection->prepare($queryDoc);
             $stmtDoc->execute([
                 ':specialization' => $specialization,
                 ':department' => $department,
                 ':id' => $id
             ]);
             
             $this->connection->commit();
             header("Location: ../index.php"); 
             return;
        } catch (PDOException $e) {
            $this->connection->rollBack();
            echo "Update failed: " . $e->getMessage();
        }
    }

    public function Delete($id): void
    {
       
        try {
          
             $query = "DELETE FROM users WHERE id = :id"; 
          
             
             $stmt = $this->connection->prepare($query);
             $stmt->bindParam(":id", $id, PDO::PARAM_INT);
             if ($stmt->execute()) {
                 header("Location: ../index.php");
             } else {
                 echo "Delete failed";
             }
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    public function findById($id): bool 
    {
        $query = "SELECT d.*, u.first_name, u.last_name, u.email, dep.department_name 
                  FROM doctors d 
                  JOIN users u ON d.doctor_id = u.id 
                  LEFT JOIN departments dep ON d.department_id = dep.department_id
                  WHERE d.doctor_id = :id";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findAll(): array
    {
        $query = "SELECT d.*, u.first_name, u.last_name, u.email, dep.department_name 
                  FROM doctors d 
                  JOIN users u ON d.doctor_id = u.id 
                  LEFT JOIN departments dep ON d.department_id = dep.department_id";
        $stmt = $this->connection->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}


if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $repository = new DoctorRepository();
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'insert':
            $repository->Insert();
            break;
        case 'update':
            $id = $_POST['doctor_id'] ?? null;
            if ($id) $repository->Edit($id);
            break;
        case 'delete':
            $id = $_POST['doctor_id'] ?? null;
            if ($id) $repository->Delete($id);
            break;
    }
}

<?php
require_once __DIR__ .'/../config/Database.php';
require_once __DIR__ . '/BaseRepository.php';
require_once __DIR__ . '/../models/Admin.php';

class AdminRepository implements BaseRepository
{
    private $connection;

    public function __construct()
    {
        $db = new Database();
        $this->connection = $db->getConnection();
    }

    public function Insert(): void
    {
        if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $first_name = $_POST['first_name'] ?? '';
            $last_name = $_POST['last_name'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            try {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $this->connection->prepare("
                    INSERT INTO users (first_name, last_name, email, password, role)
                    VALUES (:first_name, :last_name, :email, :password, 'admin')
                ");
                $stmt->execute([
                    ":first_name" => $first_name,
                    ":last_name" => $last_name,
                    ":email" => $email,
                    ":password" => $hashed_password
                ]);
                header("Location: ../index.php");
            } catch (PDOException $e) {
                echo "Error: " . $e->getMessage();
            }
        }
    }

    public function Edit($id)
    {
        if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $first_name = $_POST['first_name'] ?? '';
            $last_name = $_POST['last_name'] ?? '';
            $email = $_POST['email'] ?? '';

            try {
                $stmt = $this->connection->prepare("
                    UPDATE users SET first_name = :first_name, last_name = :last_name, email = :email
                    WHERE id = :id AND role = 'admin'
                ");
                $stmt->execute([
                    ':first_name' => $first_name,
                    ':last_name' => $last_name,
                    ':email' => $email,
                    ':id' => $id
                ]);
                header("Location: ../index.php");
            } catch (PDOException $e) {
                echo "Error: " . $e->getMessage();
            }
        }
    }

    public function Delete($id): void
    {
        try {
            $stmt = $this->connection->prepare("DELETE FROM users WHERE id = :id AND role = 'admin'");
            $stmt->execute([':id' => $id]);
            header("Location: ../index.php");
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    public function findAll(): array
    {
        $stmt = $this->connection->prepare("SELECT * FROM users WHERE role = 'admin'");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($id): bool
    {
        $stmt = $this->connection->prepare("SELECT * FROM users WHERE id = :id AND role = 'admin'");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $repository = new AdminRepository();
    $action = $_POST['action'] ?? '';
    switch ($action) {
        case 'insert': $repository->Insert(); break;
        case 'update': 
            $id = $_POST['admin_id'] ?? null;
            if($id) $repository->Edit($id); 
            break;
        case 'delete':
            $id = $_POST['admin_id'] ?? null;
            if($id) $repository->Delete($id);
            break;
    }
}

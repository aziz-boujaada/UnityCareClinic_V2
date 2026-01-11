<?php
require_once __DIR__ .'/../config/Database.php'; // get file without problems from any folder
require_once "./config/Database.php"; // maybe showing error 
require_once __DIR__ . '/BaseRepository.php';

class DepartementsRepository implements BaseRepository
{
    private $connection;

    public function __construct()
    {
        $db = new Database();
        $this->connection = $db->getConnection();
    }

    public function Insert(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        $name = $_POST['department_name'] ?? '';
        $location = $_POST['department_location'] ?? '';

        try {
            $stmt = $this->connection->prepare("INSERT INTO departments (department_name, department_location) VALUES (:name, :location)");
            $stmt->execute([':name' => $name, ':location' => $location]);
            header("Location: ../index.php");
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    public function Edit($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;

        $name = $_POST['department_name'] ?? '';
        $location = $_POST['department_location'] ?? '';

        try {
            $stmt = $this->connection->prepare("UPDATE departments SET department_name = :name, department_location = :location WHERE department_id = :id");
            $stmt->execute([':name' => $name, ':location' => $location, ':id' => $id]);
            header("Location: ../index.php");
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    public function Delete($id): void
    {
        try {
            $stmt = $this->connection->prepare("DELETE FROM departments WHERE department_id = :id");
            $stmt->execute([':id' => $id]);
            header("Location: ../index.php");
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    public function findAll(): array
    {
        $stmt = $this->connection->prepare("SELECT * FROM departments");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($id): bool
    {
        $stmt = $this->connection->prepare("SELECT * FROM departments WHERE department_id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $repository = new DepartementsRepository();
    $action = $_POST['action'] ?? '';
    switch ($action) {
        case 'insert': $repository->Insert(); break;
        case 'update':
            $id = $_POST['department_id'] ?? null;
            if($id) $repository->Edit($id);
            break;
        case 'delete':
            $id = $_POST['department_id'] ?? null;
            if($id) $repository->Delete($id);
            break;
    }
}

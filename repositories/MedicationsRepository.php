<?php
require_once __DIR__ .'/../config/Database.php';
require_once __DIR__ . '/BaseRepository.php';

class MedicationsRepository implements BaseRepository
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
        
        $name = $_POST['medication_name'] ?? '';
        $instruction = $_POST['instruction'] ?? '';
        

        try {
            $stmt = $this->connection->prepare("INSERT INTO medications (name, instruction) VALUES (:name, :instruction)");
            $stmt->execute([':name' => $name, ':instruction' => $instruction]);
            header("Location: ../index.php");
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    public function Edit($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
        
        $name = $_POST['medication_name'] ?? '';
        $instruction = $_POST['instruction'] ?? '';
        
        try {
            $stmt = $this->connection->prepare("UPDATE medications SET name = :name, instruction = :instruction WHERE medication_id = :id");
            $stmt->execute([':name' => $name, ':instruction' => $instruction, ':id' => $id]);
            header("Location: ../index.php");
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    public function Delete($id): void
    {
        try {
            $stmt = $this->connection->prepare("DELETE FROM medications WHERE medication_id = :id");
            $stmt->execute([':id' => $id]);
            header("Location: ../index.php");
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    public function findAll(): array
    {
        $stmt = $this->connection->prepare("SELECT * FROM medications");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($id): bool
    {
        $stmt = $this->connection->prepare("SELECT * FROM medications WHERE medication_id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $repository = new MedicationsRepository();
    $action = $_POST['action'] ?? '';
    switch ($action) {
        case 'insert': $repository->Insert(); break;
        case 'update': 
            $id = $_POST['medication_id'] ?? null;
            if($id) $repository->Edit($id); 
            break;
        case 'delete':
            $id = $_POST['medication_id'] ?? null;
            if($id) $repository->Delete($id);
            break;
    }
}

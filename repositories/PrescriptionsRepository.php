<?php
require_once __DIR__ .'/../config/Database.php';
require_once __DIR__ . '/BaseRepository.php';

class PrescriptionsRepository implements BaseRepository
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

        $date = $_POST['prescription_date'] ?? '';
        $dosage = $_POST['dosage'] ?? '';
        $patient_id = $_POST['patient_id'] ?? '';
        $doctor_id = $_POST['doctor_id'] ?? '';
        $medication_id = $_POST['medication_id'] ?? '';

        try {
            $stmt = $this->connection->prepare("
                INSERT INTO prescriptions (prescription_date, dosage, patient_id, doctor_id, medication_id)
                VALUES (:date, :dosage, :pid, :did, :mid)
            ");
            $stmt->execute([
                ':date' => $date,
                ':dosage' => $dosage,
                ':pid' => $patient_id,
                ':did' => $doctor_id,
                ':mid' => $medication_id
            ]);
            header("Location: ../index.php");
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    public function Edit($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
        
        $date = $_POST['prescription_date'] ?? '';
        $dosage = $_POST['dosage'] ?? '';
        
        try {
            $stmt = $this->connection->prepare("UPDATE prescriptions SET prescription_date = :date, dosage = :dosage WHERE prescription_id = :id");
            $stmt->execute([':date' => $date, ':dosage' => $dosage, ':id' => $id]);
            header("Location: ../index.php");
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    public function Delete($id): void
    {
        try {
            $stmt = $this->connection->prepare("DELETE FROM prescriptions WHERE prescription_id = :id");
            $stmt->execute([':id' => $id]);
            header("Location: ../index.php");
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    public function findAll(): array
    {
        $query = "SELECT pr.*, 
                         p_u.first_name as patient_first, p_u.last_name as patient_last,
                         d_u.first_name as doctor_first, d_u.last_name as doctor_last
                  FROM prescriptions pr
                  JOIN patients p ON pr.patient_id = p.patient_id
                  JOIN users p_u ON p.patient_id = p_u.id
                  JOIN doctors d ON pr.doctor_id = d.doctor_id
                  JOIN users d_u ON d.doctor_id = d_u.id";
        $stmt = $this->connection->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($id): bool
    {
        $query = "SELECT pr.*, 
                         p_u.first_name as patient_first, p_u.last_name as patient_last,
                         d_u.first_name as doctor_first, d_u.last_name as doctor_last
                  FROM prescriptions pr
                  JOIN patients p ON pr.patient_id = p.patient_id
                  JOIN users p_u ON p.patient_id = p_u.id
                  JOIN doctors d ON pr.doctor_id = d.doctor_id
                  JOIN users d_u ON d.doctor_id = d_u.id
                  WHERE pr.prescription_id = :id";
        $stmt = $this->connection->prepare($query);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $repository = new PrescriptionsRepository();
    $action = $_POST['action'] ?? '';
    switch ($action) {
        case 'insert': $repository->Insert(); break;
        case 'update': 
            $id = $_POST['prescription_id'] ?? null;
            if($id) $repository->Edit($id); 
            break;
        case 'delete':
            $id = $_POST['prescription_id'] ?? null;
            if($id) $repository->Delete($id);
            break;
    }
}

<?php
require_once __DIR__ .'/../config/Database.php';
require_once __DIR__ . '/BaseRepository.php';

class AppointmentsRepository implements BaseRepository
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

        $date = $_POST['appointment_date'] ?? '';
        $time = $_POST['appointment_time'] ?? '';
        $reason = $_POST['reason'] ?? '';
        $status = $_POST['status'] ?? 'Scheduled';
        $patient_id = $_POST['patient_id'] ?? '';
        $doctor_id = $_POST['doctor_id'] ?? '';

        try {
            $stmt = $this->connection->prepare("
                INSERT INTO appointments (appointment_date, appointment_time, reason, status, patient_id, doctor_id)
                VALUES (:date, :time, :reason, :status, :patient_id, :doctor_id)
            ");
            $stmt->execute([
                ':date' => $date,
                ':time' => $time,
                ':reason' => $reason,
                ':status' => $status,
                ':patient_id' => $patient_id,
                ':doctor_id' => $doctor_id
            ]);
            header("Location: ../index.php");
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    public function Edit($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
        
        $date = $_POST['appointment_date'] ?? '';
        $time = $_POST['appointment_time'] ?? '';
        $reason = $_POST['reason'] ?? '';
        $status = $_POST['status'] ?? '';
        
        
        try {
            $query = "UPDATE appointments SET 
                      appointment_date = :date, 
                      appointment_time = :time,
                      reason = :reason,
                      status = :status
                      WHERE appointment_id = :id";
            $stmt = $this->connection->prepare($query);
            $stmt->execute([
                ':date' => $date,
                ':time' => $time,
                ':reason' => $reason,
                ':status' => $status,
                ':id' => $id
            ]);
            header("Location: ../index.php");
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    public function Delete($id): void
    {
        try {
            $stmt = $this->connection->prepare("DELETE FROM appointments WHERE appointment_id = :id");
            $stmt->execute([':id' => $id]);
            header("Location: ../index.php");
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    public function findAll(): array
    {
       
        $query = "SELECT a.*, 
                         p_u.first_name as patient_first, p_u.last_name as patient_last,
                         d_u.first_name as doctor_first, d_u.last_name as doctor_last
                  FROM appointments a
                  JOIN patients p ON a.patient_id = p.patient_id
                  JOIN users p_u ON p.patient_id = p_u.id
                  JOIN doctors d ON a.doctor_id = d.doctor_id
                  JOIN users d_u ON d.doctor_id = d_u.id";
        $stmt = $this->connection->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($id): bool
    {
        $query = "SELECT a.*, 
                         p_u.first_name as patient_first, p_u.last_name as patient_last,
                         d_u.first_name as doctor_first, d_u.last_name as doctor_last
                  FROM appointments a
                  JOIN patients p ON a.patient_id = p.patient_id
                  JOIN users p_u ON p.patient_id = p_u.id
                  JOIN doctors d ON a.doctor_id = d.doctor_id
                  JOIN users d_u ON d.doctor_id = d_u.id
                  WHERE a.appointment_id = :id";
        $stmt = $this->connection->prepare($query);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $repository = new AppointmentsRepository();
    $action = $_POST['action'] ?? '';
    switch ($action) {
        case 'insert': $repository->Insert(); break;
        case 'update': 
            $id = $_POST['appointment_id'] ?? null;
            if($id) $repository->Edit($id); 
            break;
        case 'delete':
            $id = $_POST['appointment_id'] ?? null;
            if($id) $repository->Delete($id);
            break;
    }
}

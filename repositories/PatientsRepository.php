<?php
require_once __DIR__ . '/../validation/Validator.php';
require_once __DIR__ .'/../config/Database.php';
require_once __DIR__ . '/../models/Patients.php';
require_once __DIR__ . '/BaseRepository.php';
class PatientsRepository implements BaseRepository
{

    private $connection;
    public function  __construct()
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

        $first_name   = $_POST['first_name'] ?? '';
        $last_name    = $_POST['last_name'] ?? '';
        $phone_number = $_POST['phone_number'] ?? '';
        $age          = $_POST['age'] ?? '';
        $gender       = $_POST['gender'] ?? '';
        $email        = $_POST['email'] ?? '';
        $adresse      = $_POST['adresse'] ?? '';
        $password     = $_POST['password'] ?? '';

        $errors = [];

        if (empty($first_name) || !Validator::nameValidation($first_name))
            $errors[] = "Invalid first name";

        if (empty($last_name) || !Validator::nameValidation($last_name))
            $errors[] = "Invalid last name";

        if (!Validator::emailValidation($email))
            $errors[] = "Invalid email";

        if (!Validator::phoneValidation($phone_number))
            $errors[] = "Invalid phone number";

        if (!Validator::ageValidation($age))
            $errors[] = "Invalid age";

        if (!Validator::genderValidation($gender))
            $errors[] = "Invalid gender";

        if (!empty($errors)) {
            echo implode("\n", $errors);
            return;
        }

        try {
            $this->connection->beginTransaction();
            

            // insert user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $this->connection->prepare("
            INSERT INTO users (first_name, last_name, email, password, role)
            VALUES (:first_name, :last_name, :email, :password, 'patient')
        ");

            $stmt->execute([
                ":first_name" => $first_name,
                ":last_name"  => $last_name,
                ":email"      => $email,
                ":password"   => $hashed_password
            ]);

            $userId = $this->connection->lastInsertId();

            // insert patient
            $stmt = $this->connection->prepare("
            INSERT INTO patients (patient_id, phone_number, gender, age, address)
            VALUES (:id, :phone, :gender, :age, :address)
        ");

            $stmt->execute([
                ":id"      => $userId,
                ":phone"   => $phone_number,
                ":gender"  => $gender,
                ":age"     => $age,
                ":address" => $adresse
            ]);

            $this->connection->commit();
            header("Location: ../index.php");
        } catch (PDOException $e) {
            $this->connection->rollBack();
            echo "Error: " . $e->getMessage();
        }
    }

    public function Edit($id): void
    {

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo "Invalid request method";
            return;
        }

        $first_name   = $_POST['first_name'] ?? '';
        $last_name    = $_POST['last_name'] ?? '';
        $phone_number = $_POST['phone_number'] ?? '';
        $age          = $_POST['age'] ?? '';
        $gender          = $_POST['gender'] ?? '';
        $email          = $_POST['email'] ?? '';
        $adresse      = $_POST['adresse'] ?? '';
        $password  = $_POST['password'];

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $patient = new Patients($first_name, $last_name, $phone_number, $email, $age, $adresse, $gender);


        $query = "UPDATE patients
          SET 
          first_name = :first_name  , 
          last_name = :last_name,
          email = :email ,
          age = :age ,
          phone_number = :phone_number , 
          gender = :gender ,
          adresse = :adresse            
          WHERE patient_id = :id";

        $stmt = $this->connection->prepare($query);

        $stmt->bindParam(":first_name", $patient->getFirstName(), PDO::PARAM_STR);
        $stmt->bindParam(":last_name", $patient->getLastName(), PDO::PARAM_STR);
        $stmt->bindParam(":email", $patient->getEmail(), PDO::PARAM_STR);
        $stmt->bindParam(":phone_number", $patient->getPhoneNumber(), PDO::PARAM_STR);
        $stmt->bindParam(":gender", $patient->getGender(), PDO::PARAM_STR);
        $stmt->bindParam(":age", $patient->getAge(), PDO::PARAM_INT);
        $stmt->bindParam(":adresse", $patient->getAdrresse(), PDO::PARAM_STR);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            header("Location: ../index.php");
            return;
        } else {
            echo "Update failed";
            return;
        }
    }


    public function Delete($id): void
    {
        $query = "DELETE FROM patients WHERE patient_id = :id";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            header("Location: ../index.php");
            return;
        } else {
            echo "Delete failed";
            return;
        }
    }


    public function findAll(): array
    {
        $query = "SELECT p.*, u.first_name, u.last_name, u.email 
                  FROM patients p 
                  JOIN users u ON p.patient_id = u.id";
        $stmt = $this->connection->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($id): bool
    {

        $query = "SELECT p.*, u.first_name, u.last_name, u.email 
                  FROM patients p 
                  JOIN users u ON p.patient_id = u.id 
                  WHERE p.patient_id = :id";
        $stmt = $this->connection->prepare($query);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $repository = new PatientsRepository();
    $action = $_POST['action'] ?? '';
   
    if (empty($action) && isset($_POST['first_name'])) {
        $action = 'insert';
    }
    
    switch ($action) {
        case 'insert':
            $repository->Insert();
            break;
        case 'update':
            $id = $_POST['patient_id'] ?? null;
            if ($id) {
                $repository->Edit($id);
            } else {
                echo "ID required for update";
            }
            break;
        case 'delete':
            $id = $_POST['patient_id'] ?? null;
            if ($id) {
                $repository->Delete($id);
            } else {
                echo "ID required for delete";
            }
            break;
        default:
            
            break;
    }
}


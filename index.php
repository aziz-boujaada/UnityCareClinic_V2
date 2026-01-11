

<?php

session_start();

require_once './repositories/PatientsRepository.php';
require_once './repositories/DoctorRepository.php';
require_once './repositories/AppointmentsRepository.php';
require_once './repositories/MedicationsRepository.php';
require_once './repositories/PrescriptionsRepository.php';


if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: ./pages/login_page.php");
    exit;
}


if (isset($_SESSION['role']) && $_SESSION['role'] !== 'admin') {
    switch ($_SESSION['role']) {
        case 'doctor':
            header("Location: ./pages/doctor_dashboard.php");
            exit;
        case 'patient':
            header("Location: ./pages/patient_dashboard.php");
            exit;
        default:
            header("Location: ./pages/login_page.php");
            exit;
    }
}

$patientRepo = new PatientsRepository();
$patients = $patientRepo->findAll();

$doctorRepo = new DoctorRepository();
$doctors = $doctorRepo->findAll();

$appointmentRepo = new AppointmentsRepository();
$appointments = $appointmentRepo->findAll();

$medicationRepo = new MedicationsRepository();
$medications = $medicationRepo->findAll();

$prescriptionRepo = new PrescriptionsRepository();
$prescriptions = $prescriptionRepo->findAll();

require_once './repositories/DepartementsRepository.php';

$departmentRepo = new DepartementsRepository();
$departments = $departmentRepo->findAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unity Care Clinic</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
</head>
<body class="bg-gray-100 p-10">
    <div class="container mx-auto">
        <div>
            <h2><?php echo "Hello"  . $_SESSION['role']?></h2>
        </div>
        <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
            <h1 class="text-3xl font-bold text-gray-800">Clinic Dashboard</h1>
            <div class="flex space-x-2 overflow-x-auto">
                <button onclick="switchTab('patients')" id="tab-btn-patients" class="tab-btn bg-blue-600 text-white px-4 py-2 rounded transition">Patients</button>
                <button onclick="switchTab('doctors')" id="tab-btn-doctors" class="tab-btn bg-gray-200 text-gray-700 px-4 py-2 rounded transition hover:bg-gray-300">Doctors</button>
                <button onclick="switchTab('departments')" id="tab-btn-departments" class="tab-btn bg-gray-200 text-gray-700 px-4 py-2 rounded transition hover:bg-gray-300">Departments</button>
                <button onclick="switchTab('appointments')" id="tab-btn-appointments" class="tab-btn bg-gray-200 text-gray-700 px-4 py-2 rounded transition hover:bg-gray-300">Appointments</button>
                <button onclick="switchTab('medications')" id="tab-btn-medications" class="tab-btn bg-gray-200 text-gray-700 px-4 py-2 rounded transition hover:bg-gray-300">Medications</button>
                <button onclick="switchTab('prescriptions')" id="tab-btn-prescriptions" class="tab-btn bg-gray-200 text-gray-700 px-4 py-2 rounded transition hover:bg-gray-300">Prescriptions</button>
            </div>
                <button onclick="openCurrentAddModal()" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
                <i class="fa-solid fa-plus mr-2"></i> Add New
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-white p-4 rounded shadow"> <div class="text-sm text-gray-500">Patients</div> <div class="text-2xl font-bold"><?php echo count($patients); ?></div> </div>
            <div class="bg-white p-4 rounded shadow"> <div class="text-sm text-gray-500">Doctors</div> <div class="text-2xl font-bold"><?php echo count($doctors); ?></div> </div>
            <div class="bg-white p-4 rounded shadow"> <div class="text-sm text-gray-500">Appointments</div> <div class="text-2xl font-bold"><?php echo count($appointments); ?></div> </div>
            <div class="bg-white p-4 rounded shadow"> <div class="text-sm text-gray-500">Prescriptions</div> <div class="text-2xl font-bold"><?php echo count($prescriptions); ?></div> </div>
            <div class="bg-white p-4 rounded shadow"> <div class="text-sm text-gray-500">Medications</div> <div class="text-2xl font-bold"><?php echo count($medications); ?></div> </div>
        </div>

        <!-- Patients Section -->
        <div id="section-patients" class="tab-section block bg-white shadow-md rounded-lg overflow-hidden">
            <div class="p-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-xl font-semibold text-gray-700">Patients List</h2>
            </div>
            <table class="min-w-full leading-normal">
                <thead>
                    <tr>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Name</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Age</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Gender</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Phone</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Email</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Address</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($patients as $patient): ?>
                    <tr>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap"><?php echo htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']); ?></p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap"><?php echo htmlspecialchars($patient['age']); ?></p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap"><?php echo htmlspecialchars($patient['gender']); ?></p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap"><?php echo htmlspecialchars($patient['phone_number']); ?></p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap"><?php echo htmlspecialchars($patient['email']); ?></p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap"><?php echo htmlspecialchars($patient['address'] ?? $patient['adresse'] ?? ''); ?></p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <button onclick='openEditModal(<?php echo json_encode($patient); ?>)' class="text-blue-600 hover:text-blue-900 mr-3"><i class="fa-solid fa-pen"></i></button>
                            <button onclick="deletePatient(<?php echo $patient['patient_id']; ?>)" class="text-red-600 hover:text-red-900"><i class="fa-solid fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div> <!-- End Patients Section -->

        <!-- Doctors Section -->
        <div id="section-doctors" class="tab-section hidden bg-white shadow-md rounded-lg overflow-hidden">
            <div class="p-4 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-700">Doctors List</h2>
            </div>
            <table class="min-w-full leading-normal">
                <thead>
                    <tr>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Name</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Specialization</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Email</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Department</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($doctors as $doctor): ?>
                    <tr>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap"><?php echo htmlspecialchars($doctor['first_name'] . ' ' . $doctor['last_name']); ?></p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap"><?php echo htmlspecialchars($doctor['specialization']); ?></p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap"><?php echo htmlspecialchars($doctor['email']); ?></p>
                        </td>
                         <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap"><?php echo htmlspecialchars($doctor['department_name'] ?? $doctor['department_id'] ?? 'N/A'); ?></p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <button onclick='openDoctorModal(<?php echo json_encode($doctor); ?>)' class="text-blue-600 hover:text-blue-900 mr-3"><i class="fa-solid fa-pen"></i></button>
                            <button onclick="deleteDoctor(<?php echo $doctor['doctor_id']; ?>)" class="text-red-600 hover:text-red-900"><i class="fa-solid fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Departments Section -->
        <div id="section-departments" class="tab-section hidden bg-white shadow-md rounded-lg overflow-hidden">
            <div class="p-4 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-700">Departments List</h2>
            </div>
            <table class="min-w-full leading-normal">
                <thead>
                    <tr>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Name</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Location</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($departments as $dept): ?>
                    <tr>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap"><?php echo htmlspecialchars($dept['department_name']); ?></p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap"><?php echo htmlspecialchars($dept['department_location'] ?? ''); ?></p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <button onclick='openDepartmentModal(<?php echo json_encode($dept); ?>)' class="text-blue-600 hover:text-blue-900 mr-3"><i class="fa-solid fa-pen"></i></button>
                            <button onclick="deleteDepartment(<?php echo $dept['department_id']; ?>)" class="text-red-600 hover:text-red-900"><i class="fa-solid fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Appointments Section -->
        <div id="section-appointments" class="tab-section hidden bg-white shadow-md rounded-lg overflow-hidden">
            <div class="p-4 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-700">Appointments List</h2>
            </div>
            <table class="min-w-full leading-normal">
                <thead>
                    <tr>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Date</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Time</th>
                         <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Patient</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Doctor</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $appt): ?>
                    <tr>
                         <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap"><?php echo htmlspecialchars($appt['appointment_date']); ?></p>
                        </td>
                         <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap"><?php echo htmlspecialchars($appt['appointment_time']); ?></p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap"><?php echo htmlspecialchars(($appt['patient_first'] ?? '') . ' ' . ($appt['patient_last'] ?? '')); ?></p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap"><?php echo htmlspecialchars(($appt['doctor_first'] ?? '') . ' ' . ($appt['doctor_last'] ?? '')); ?></p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <span class="relative inline-block px-3 py-1 font-semibold text-green-900 leading-tight">
                                <span aria-hidden class="absolute inset-0 bg-green-200 opacity-50 rounded-full"></span>
                                <span class="relative"><?php echo htmlspecialchars($appt['status']); ?></span>
                            </span>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <button onclick='openAppointmentModal(<?php echo json_encode($appt); ?>)' class="text-blue-600 hover:text-blue-900 mr-3"><i class="fa-solid fa-pen"></i></button>
                            <button onclick="deleteAppointment(<?php echo $appt['appointment_id']; ?>)" class="text-red-600 hover:text-red-900"><i class="fa-solid fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Medications Section -->
        <div id="section-medications" class="tab-section hidden bg-white shadow-md rounded-lg overflow-hidden">
            <div class="p-4 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-700">Medications List</h2>
            </div>
            <table class="min-w-full leading-normal">
                <thead>
                    <tr>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Name</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Instruction</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($medications as $med): ?>
                    <tr>
                         <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap"><?php echo htmlspecialchars($med['name']); ?></p>
                        </td>
                         <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap"><?php echo htmlspecialchars($med['instruction']); ?></p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <button onclick='openMedicationModal(<?php echo json_encode($med); ?>)' class="text-blue-600 hover:text-blue-900 mr-3"><i class="fa-solid fa-pen"></i></button>
                            <button onclick="deleteMedication(<?php echo $med['medication_id']; ?>)" class="text-red-600 hover:text-red-900"><i class="fa-solid fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Prescriptions Section -->
        <div id="section-prescriptions" class="tab-section hidden bg-white shadow-md rounded-lg overflow-hidden">
            <div class="p-4 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-700">Prescriptions List</h2>
            </div>
            <table class="min-w-full leading-normal">
                <thead>
                    <tr>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Date</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Dosage</th>
                         <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Patient</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Doctor</th>
                        <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($prescriptions as $presc): ?>
                    <tr>
                         <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap"><?php echo htmlspecialchars($presc['prescription_date']); ?></p>
                        </td>
                         <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap"><?php echo htmlspecialchars($presc['dosage']); ?></p>
                        </td>
                         <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap"><?php echo htmlspecialchars(($presc['patient_first'] ?? '') . ' ' . ($presc['patient_last'] ?? '')); ?></p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                             <p class="text-gray-900 whitespace-no-wrap"><?php echo htmlspecialchars(($presc['doctor_first'] ?? '') . ' ' . ($presc['doctor_last'] ?? '')); ?></p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <button onclick='openPrescriptionModal(<?php echo json_encode($presc); ?>)' class="text-blue-600 hover:text-blue-900 mr-3"><i class="fa-solid fa-pen"></i></button>
                            <button onclick="deletePrescription(<?php echo $presc['prescription_id']; ?>)" class="text-red-600 hover:text-red-900"><i class="fa-solid fa-trash"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
      <form
         action="./repositories/PatientsRepository.php"
         method="post"
        id="form_patients"
        class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 hidden">
        <div class="text-right">
          <button
            id="close_patient_form"
            type="button"
            class="bg-gray-300 p-1 rounded-md hover:text-red-600">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
        <h2 id="modal_title" class="text-2xl font-semibold text-transparent bg-clip-text bg-blue-600 text-center mb-3">
          Add New Patients
        </h2>
        <input type="hidden" name="action" id="form_action" value="insert">
        <input type="hidden" name="patient_id" id="patient_id" value="">

        <div class="flex flex-col gap-1">
          <label for="worker name" class="font-medium text-gray-700">First Name</label>
          <input
            name="first_name"
            type="text"
            id="first-name"
            placeholder="Enter first name"
            class="border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none" />
          <div id="first-name-error" class="error hidden"></div>
        </div>
        <div class="flex flex-col gap-1">
          <label for="last name" class="font-medium text-gray-700">Last Name</label>
          <input
            name="last_name"
            type="text"
            id="last-name"
            placeholder="Enter last name"
            class="border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none" />
          <div id="last-name-error" class="error hidden"></div>
        </div>

        <div class="flex flex-col gap-1">
          <label for="gender" class="font-medium text-gray-700">Gender</label>
          <select
            
            id="gender"
            name="gender"
            class="border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
            <option value="male">male</option>
            <option value="female">female</option>

          </select>
        </div>

        <div class="flex flex-col gap-1">
          <label for="email" class="font-medium text-gray-700">Email</label>
          <input
            name="email"
            type="email"
            id="patient-email"
            placeholder="example@mail.com"
            class="border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none" />
          <div id="patient-email-error" class="error hidden"></div>
        </div>
        <div class="flex flex-col gap-1">
          <label for="phone" class="font-medium text-gray-700">Phone Number</label>
          <input
            name="phone_number"
            type="text"
            id="patient-phone"
            placeholder="+212612345678"
            class="border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none" />
          <div id="patient-phone-error" class="error hidden"></div>
        </div>

        <div class="flex flex-col gap-1">
          <label for="age" class="font-medium text-gray-700">Age</label>
          <input
            name="age"
            type="number"
            id="age"
            placeholder=""
            class="border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none" />
          <div id="patient-age-error" class="error hidden"></div>
        </div>

        <div class="flex flex-col gap-1">
          <label for="adress" class="font-medium text-gray-700">Adress</label>
          <input
            name="adresse"
            type="text"
            id="adress"
            placeholder="EX:srteet 123,Los Angelos,USA"
            class="border border-gray-300 rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none" />
          <div id="patient-adress-error" class="error hidden"></div>
        </div>



        <div class="text-right pt-4">

          <button
          type="submit"
          id="save_patient"
          class="px-4 py-2 bg-blue-600 text-white font-semibold rounded-md hover:bg-blue-400 transition">
          Save Patient
        </button>
          <button
            type="button"
            id="update_patient"
            class="px-4 py-2 bg-blue-600 text-white font-semibold rounded-md hover:bg-blue-400 transition hidden">
            update Patient

          </button>
        </div>
      </form>
    </div>


    <!-- Doctor Modal -->
    <div id="doctor_form" class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 hidden">
        <form action="./repositories/DoctorRepository.php" method="post" id="form_doctors" class="bg-white w-[95%] sm:w-[500px] max-h-[90vh] overflow-y-auto rounded-lg shadow-2xl p-6">
            <div class="text-right"><button type="button" onclick="closeModal('doctor_form')" class="bg-gray-300 p-1 rounded hover:text-red-600"><i class="fa-solid fa-xmark"></i></button></div>
            <h2 id="doctor_modal_title" class="text-2xl font-semibold text-center text-blue-600 mb-4">Add Doctor</h2>
            <input type="hidden" name="action" id="doctor_action" value="insert">
            <input type="hidden" name="doctor_id" id="doctor_id" value="">
            <div class="mb-2"><label>First Name</label><input type="text" name="first_name" id="doc_first_name" class="border w-full p-2 rounded" required></div>
            <div class="mb-2"><label>Last Name</label><input type="text" name="last_name" id="doc_last_name" class="border w-full p-2 rounded" required></div>
            <div class="mb-2"><label>Email</label><input type="email" name="email" id="doc_email" class="border w-full p-2 rounded" required></div>
            <div class="mb-2"><label>Password</label><input type="password" name="password" id="doc_password" class="border w-full p-2 rounded" placeholder="Required for new"></div>
            <div class="mb-2"><label>Specialization</label><input type="text" name="specialization" id="doc_specialization" class="border w-full p-2 rounded"></div>
            <div class="mb-2"><label>Department</label>
                <select name="department" id="doc_department" class="border w-full p-2 rounded">
                    <option value="">-- Select Department --</option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?php echo $dept['department_id']; ?>"><?php echo htmlspecialchars($dept['department_name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="text-right mt-4"><button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Save</button></div>
        </form>
    </div>

    <!-- Appointment Modal -->
    <div id="appointment_form" class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 hidden">
        <form action="./repositories/AppointmentsRepository.php" method="post" id="form_appointments" class="bg-white w-[95%] sm:w-[500px] max-h-[90vh] overflow-y-auto rounded-lg shadow-2xl p-6">
            <div class="text-right"><button type="button" onclick="closeModal('appointment_form')" class="bg-gray-300 p-1 rounded hover:text-red-600"><i class="fa-solid fa-xmark"></i></button></div>
            <h2 id="appt_modal_title" class="text-2xl font-semibold text-center text-blue-600 mb-4">Add Appointment</h2>
            <input type="hidden" name="action" id="appt_action" value="insert">
            <input type="hidden" name="appointment_id" id="appt_id" value="">
            <div class="mb-2"><label>Date</label><input type="date" name="appointment_date" id="appt_date" class="border w-full p-2 rounded" required></div>
            <div class="mb-2"><label>Time</label><input type="time" name="appointment_time" id="appt_time" class="border w-full p-2 rounded" required></div>
            <div class="mb-2"><label>Reason</label><textarea name="reason" id="appt_reason" class="border w-full p-2 rounded"></textarea></div>
            <div class="mb-2"><label>Status</label>
                <select name="status" id="appt_status" class="border w-full p-2 rounded">
                    <option value="pending">Pending</option>
                    <option value="confirmed">Confirmed</option>
                    <option value="canceled">Canceled</option>
                </select>
            </div>
             <div class="mb-2"><label>Patient ID</label><input type="number" name="patient_id" id="appt_patient_id" class="border w-full p-2 rounded" required></div>
             <div class="mb-2"><label>Doctor ID</label><input type="number" name="doctor_id" id="appt_doctor_id" class="border w-full p-2 rounded" required></div>
            <div class="text-right mt-4"><button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Save</button></div>
        </form>
    </div>

    <!-- Medication Modal -->
    <div id="medication_form" class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 hidden">
        <form action="./repositories/MedicationsRepository.php" method="post" id="form_medications" class="bg-white w-[95%] sm:w-[500px] rounded-lg shadow-2xl p-6">
            <div class="text-right"><button type="button" onclick="closeModal('medication_form')" class="bg-gray-300 p-1 rounded hover:text-red-600"><i class="fa-solid fa-xmark"></i></button></div>
            <h2 id="med_modal_title" class="text-2xl font-semibold text-center text-blue-600 mb-4">Add Medication</h2>
            <input type="hidden" name="action" id="med_action" value="insert">
            <input type="hidden" name="medication_id" id="med_id" value="">
            <div class="mb-2"><label>Name</label><input type="text" name="medication_name" id="med_name" class="border w-full p-2 rounded" required></div>
            <div class="mb-2"><label>Instruction</label><textarea name="instruction" id="med_instruction" class="border w-full p-2 rounded"></textarea></div>
            <div class="text-right mt-4"><button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Save</button></div>
        </form>
    </div>

    <!-- Department Modal -->
    <div id="department_form" class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 hidden">
        <form action="./repositories/DepartementsRepository.php" method="post" id="form_departments" class="bg-white w-[95%] sm:w-[500px] rounded-lg shadow-2xl p-6">
            <div class="text-right"><button type="button" onclick="closeModal('department_form')" class="bg-gray-300 p-1 rounded hover:text-red-600"><i class="fa-solid fa-xmark"></i></button></div>
            <h2 id="dept_modal_title" class="text-2xl font-semibold text-center text-blue-600 mb-4">Add Department</h2>
            <input type="hidden" name="action" id="dept_action" value="insert">
            <input type="hidden" name="department_id" id="dept_id" value="">
            <div class="mb-2"><label>Name</label><input type="text" name="department_name" id="dept_name" class="border w-full p-2 rounded" required></div>
            <div class="mb-2"><label>Location</label><input type="text" name="department_location" id="dept_location" class="border w-full p-2 rounded"></div>
            <div class="text-right mt-4"><button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Save</button></div>
        </form>
    </div>

    <!-- Prescription Modal -->
    <div id="prescription_form" class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 hidden">
        <form action="./repositories/PrescriptionsRepository.php" method="post" id="form_prescriptions" class="bg-white w-[95%] sm:w-[500px] rounded-lg shadow-2xl p-6">
            <div class="text-right"><button type="button" onclick="closeModal('prescription_form')" class="bg-gray-300 p-1 rounded hover:text-red-600"><i class="fa-solid fa-xmark"></i></button></div>
            <h2 id="presc_modal_title" class="text-2xl font-semibold text-center text-blue-600 mb-4">Add Prescription</h2>
            <input type="hidden" name="action" id="presc_action" value="insert">
            <input type="hidden" name="prescription_id" id="presc_id" value="">
            <div class="mb-2"><label>Date</label><input type="date" name="prescription_date" id="presc_date" class="border w-full p-2 rounded" required></div>
            <div class="mb-2"><label>Dosage</label><input type="text" name="dosage" id="presc_dosage" class="border w-full p-2 rounded" required></div>
             <div class="mb-2"><label>Patient ID</label><input type="number" name="patient_id" id="presc_patient_id" class="border w-full p-2 rounded" required></div>
             <div class="mb-2"><label>Doctor ID</label><input type="number" name="doctor_id" id="presc_doctor_id" class="border w-full p-2 rounded" required></div>
             <div class="mb-2"><label>Medication ID</label><input type="number" name="medication_id" id="presc_medication_id" class="border w-full p-2 rounded" required></div>
            <div class="text-right mt-4"><button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Save</button></div>
        </form>
    </div>

    <script src="./assets/script.js"></script>
</body>
</html>


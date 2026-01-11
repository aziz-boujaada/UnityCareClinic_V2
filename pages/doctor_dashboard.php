<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor') {
    header("Location: ../pages/login_page.php");
    exit;
}

require_once __DIR__ . '/../repositories/AppointmentsRepository.php';
require_once __DIR__ . '/../repositories/MedicationsRepository.php';

$doctorId = $_SESSION['user_id'];

$appointmentRepo = new AppointmentsRepository();
$allAppointments = $appointmentRepo->findAll();
$myAppointments = array_filter($allAppointments, function($a) use ($doctorId) {
    return intval($a['doctor_id']) === intval($doctorId);
});

$medicationRepo = new MedicationsRepository();
$medications = $medicationRepo->findAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="container mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">Doctor Dashboard</h1>
            <div>Welcome, <strong>Doctor</strong></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div class="bg-white p-4 rounded shadow">
                <h2 class="text-xl font-semibold mb-3">Your Appointments</h2>
                <?php if (empty($myAppointments)): ?>
                    <div class="text-gray-600">No appointments assigned to you.</div>
                <?php else: ?>
                    <table class="min-w-full">
                        <thead>
                            <tr class="text-left text-sm text-gray-600"><th>Date</th><th>Time</th><th>Patient</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                        <?php foreach ($myAppointments as $a): ?>
                            <tr class="border-t">
                                <td class="py-2"><?php echo htmlspecialchars($a['appointment_date']); ?></td>
                                <td class="py-2"><?php echo htmlspecialchars($a['appointment_time']); ?></td>
                                <td class="py-2"><?php echo htmlspecialchars(($a['patient_first'] ?? '') . ' ' . ($a['patient_last'] ?? '')); ?></td>
                                <td class="py-2"><?php echo htmlspecialchars($a['status']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>

            <div class="bg-white p-4 rounded shadow">
                <h2 class="text-xl font-semibold mb-3">Medications</h2>
                <?php if (empty($medications)): ?>
                    <div class="text-gray-600">No medications found.</div>
                <?php else: ?>
                    <table class="min-w-full">
                        <thead>
                            <tr class="text-left text-sm text-gray-600"><th>Name</th><th>Instruction</th></tr>
                        </thead>
                        <tbody>
                        <?php foreach ($medications as $m): ?>
                            <tr class="border-t">
                                <td class="py-2"><?php echo htmlspecialchars($m['name']); ?></td>
                                <td class="py-2"><?php echo htmlspecialchars($m['instruction']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>

    </div>
</body>
</html>
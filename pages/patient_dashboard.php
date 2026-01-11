<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient') {
    header("Location: ../pages/login_page.php");
    exit;
}

require_once __DIR__ . '/../repositories/AppointmentsRepository.php';
require_once __DIR__ . '/../repositories/PrescriptionsRepository.php';

$patientId = $_SESSION['user_id'];

$appointmentRepo = new AppointmentsRepository();
$allAppointments = $appointmentRepo->findAll();
$myAppointments = array_filter($allAppointments, function($a) use ($patientId) {
    return intval($a['patient_id']) === intval($patientId);
});

$prescriptionRepo = new PrescriptionsRepository();
$allPrescriptions = $prescriptionRepo->findAll();
$myPrescriptions = array_filter($allPrescriptions, function($p) use ($patientId) {
    return intval($p['patient_id']) === intval($patientId);
});

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="container mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">Patient Dashboard</h1>
            <div>Welcome, <strong>Patient</strong></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div class="bg-white p-4 rounded shadow">
                <h2 class="text-xl font-semibold mb-3">Your Appointments</h2>
                <?php if (empty($myAppointments)): ?>
                    <div class="text-gray-600">No appointments found.</div>
                <?php else: ?>
                    <table class="min-w-full">
                        <thead>
                            <tr class="text-left text-sm text-gray-600"><th>Date</th><th>Time</th><th>Doctor</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                        <?php foreach ($myAppointments as $a): ?>
                            <tr class="border-t">
                                <td class="py-2"><?php echo htmlspecialchars($a['appointment_date']); ?></td>
                                <td class="py-2"><?php echo htmlspecialchars($a['appointment_time']); ?></td>
                                <td class="py-2"><?php echo htmlspecialchars(($a['doctor_first'] ?? '') . ' ' . ($a['doctor_last'] ?? '')); ?></td>
                                <td class="py-2"><?php echo htmlspecialchars($a['status']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>

            <div class="bg-white p-4 rounded shadow">
                <h2 class="text-xl font-semibold mb-3">Your Prescriptions</h2>
                <?php if (empty($myPrescriptions)): ?>
                    <div class="text-gray-600">No prescriptions found.</div>
                <?php else: ?>
                    <table class="min-w-full">
                        <thead>
                            <tr class="text-left text-sm text-gray-600"><th>Date</th><th>Dosage</th><th>Medication</th></tr>
                        </thead>
                        <tbody>
                        <?php foreach ($myPrescriptions as $p): ?>
                            <tr class="border-t">
                                <td class="py-2"><?php echo htmlspecialchars($p['prescription_date']); ?></td>
                                <td class="py-2"><?php echo htmlspecialchars($p['dosage']); ?></td>
                                <td class="py-2"><?php echo htmlspecialchars($p['medication_name'] ?? ''); ?></td>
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
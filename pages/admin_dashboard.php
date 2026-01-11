<?php

header("Location: ../index.php");
exit;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="container mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">Admin Dashboard</h1>
            <div>Welcome, <strong><?php echo htmlspecialchars($_SESSION['role']); ?></strong></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-white p-4 rounded shadow"> <div class="text-sm text-gray-500">Patients</div> <div class="text-2xl font-bold"><?php echo $counts['patients']; ?></div> </div>
            <div class="bg-white p-4 rounded shadow"> <div class="text-sm text-gray-500">Doctors</div> <div class="text-2xl font-bold"><?php echo $counts['doctors']; ?></div> </div>
            <div class="bg-white p-4 rounded shadow"> <div class="text-sm text-gray-500">Appointments</div> <div class="text-2xl font-bold"><?php echo $counts['appointments']; ?></div> </div>
            <div class="bg-white p-4 rounded shadow"> <div class="text-sm text-gray-500">Prescriptions</div> <div class="text-2xl font-bold"><?php echo $counts['prescriptions']; ?></div> </div>
            <div class="bg-white p-4 rounded shadow"> <div class="text-sm text-gray-500">Medications</div> <div class="text-2xl font-bold"><?php echo $counts['medications']; ?></div> </div>
        </div>

        <div class="bg-white p-4 rounded shadow">
            <h2 class="text-xl font-semibold mb-4">Recent Appointments</h2>
            <table class="min-w-full">
                <thead>
                    <tr class="text-left text-sm text-gray-600">
                        <th>Date</th>
                        <th>Time</th>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentAppointments as $a): ?>
                    <tr class="border-t">
                        <td class="py-2"><?php echo htmlspecialchars($a['appointment_date']); ?></td>
                        <td class="py-2"><?php echo htmlspecialchars($a['appointment_time']); ?></td>
                        <td class="py-2"><?php echo htmlspecialchars(($a['patient_first'] ?? '') . ' ' . ($a['patient_last'] ?? '')); ?></td>
                        <td class="py-2"><?php echo htmlspecialchars(($a['doctor_first'] ?? '') . ' ' . ($a['doctor_last'] ?? '')); ?></td>
                        <td class="py-2"><?php echo htmlspecialchars($a['status']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </div>
</body>
</html>
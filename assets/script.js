// Tab Switching Logic
let currentTab = 'patients';

function switchTab(tabName) {
    currentTab = tabName;

    
    document.querySelectorAll('.tab-section').forEach(el => el.classList.add('hidden'));

  
    document.getElementById(`section-${tabName}`).classList.remove('hidden');

   
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('bg-blue-600', 'text-white');
        btn.classList.add('bg-gray-200', 'text-gray-700');
    });

    const activeBtn = document.getElementById(`tab-btn-${tabName}`);
    if (activeBtn) {
        activeBtn.classList.remove('bg-gray-200', 'text-gray-700');
        activeBtn.classList.add('bg-blue-600', 'text-white');
    }
}


document.addEventListener('DOMContentLoaded', () => {
    switchTab('patients');
});



function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) modal.classList.remove('hidden');
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) modal.classList.add('hidden');
}

document.getElementById('close_patient_form')?.addEventListener('click', () => closeModal('patient_form'));


// --- Patient  ---
function openAddModal() {
    const form = document.getElementById('form_patients');
    const modalTitle = document.getElementById('modal_title');
    const actionInput = document.getElementById('form_action');
    const idInput = document.getElementById('patient_id');
    const saveBtn = document.getElementById('save_patient');
    const updateBtn = document.getElementById('update_patient');

    if (!form) return;

    form.reset();
    modalTitle.textContent = "Add New Patient";
    actionInput.value = "insert";
    idInput.value = "";
    saveBtn.classList.remove('hidden');
    updateBtn.classList.add('hidden');
    openModal('patient_form');
}

function openEditModal(patient) {
    const modalTitle = document.getElementById('modal_title');
    const actionInput = document.getElementById('form_action');
    const idInput = document.getElementById('patient_id');
    const saveBtn = document.getElementById('save_patient');
    const updateBtn = document.getElementById('update_patient');

    if (!document.getElementById('patient_form')) return;

    modalTitle.textContent = "Edit Patient";
    actionInput.value = "update";
    idInput.value = patient.patient_id;

    
    if (document.getElementById('first-name')) document.getElementById('first-name').value = patient.first_name || '';
    if (document.getElementById('last-name')) document.getElementById('last-name').value = patient.last_name || '';
    if (document.getElementById('patient-email')) document.getElementById('patient-email').value = patient.email || '';
    if (document.getElementById('patient-phone')) document.getElementById('patient-phone').value = patient.phone_number || '';
    if (document.getElementById('age')) document.getElementById('age').value = patient.age || '';
    if (document.getElementById('adress')) document.getElementById('adress').value = patient.address || patient.adresse || '';
    if (document.getElementById('gender')) document.getElementById('gender').value = patient.gender || 'male';

    saveBtn.classList.add('hidden');
    updateBtn.classList.remove('hidden');
    openModal('patient_form');
}

function deletePatient(id) {
    if (!confirm('Delete this patient?')) return;
    submitDelete('./repositories/PatientsRepository.php', 'patient_id', id);
}


// --- Doctor  ---
function openDoctorModal(doctor = null) {
    const form = document.getElementById('form_doctors');
    const modalTitle = document.getElementById('doctor_modal_title');
    const actionInput = document.getElementById('doctor_action');
    const idInput = document.getElementById('doctor_id');

    form.reset();
    if (doctor) {
        modalTitle.textContent = "Edit Doctor";
        actionInput.value = "update";
        idInput.value = doctor.doctor_id;
        document.getElementById('doc_first_name').value = doctor.first_name;
        document.getElementById('doc_last_name').value = doctor.last_name;
        document.getElementById('doc_email').value = doctor.email;
        document.getElementById('doc_specialization').value = doctor.specialization;
        document.getElementById('doc_department').value = doctor.department_id || '';
    } else {
        modalTitle.textContent = "Add Doctor";
        actionInput.value = "insert";
    }
    openModal('doctor_form');
}

function deleteDoctor(id) {
    if (!confirm('Delete this doctor?')) return;
    submitDelete('./repositories/DoctorRepository.php', 'doctor_id', id);
}

// --- Appointment ---
function openAppointmentModal(appt = null) {
    const form = document.getElementById('form_appointments');
    const modalTitle = document.getElementById('appt_modal_title');
    const actionInput = document.getElementById('appt_action');
    const idInput = document.getElementById('appt_id');

    form.reset();
    if (appt) {
        modalTitle.textContent = "Edit Appointment";
        actionInput.value = "update";
        idInput.value = appt.appointment_id;
        document.getElementById('appt_date').value = appt.appointment_date;
        document.getElementById('appt_time').value = appt.appointment_time;
        document.getElementById('appt_reason').value = appt.reason;
        document.getElementById('appt_status').value = appt.status;
        document.getElementById('appt_patient_id').value = appt.patient_id;
        document.getElementById('appt_doctor_id').value = appt.doctor_id;
    } else {
        modalTitle.textContent = "Add Appointment";
        actionInput.value = "insert";
    }
    openModal('appointment_form');
}

function deleteAppointment(id) {
    if (!confirm('Delete this appointment?')) return;
    submitDelete('./repositories/AppointmentsRepository.php', 'appointment_id', id);
}

// --- Medication ---
function openMedicationModal(med = null) {
    const form = document.getElementById('form_medications');
    const modalTitle = document.getElementById('med_modal_title');
    const actionInput = document.getElementById('med_action');
    const idInput = document.getElementById('med_id');

    form.reset();
    if (med) {
        modalTitle.textContent = "Edit Medication";
        actionInput.value = "update";
        idInput.value = med.medication_id;
        document.getElementById('med_name').value = med.name;
        document.getElementById('med_instruction').value = med.instruction;
    } else {
        modalTitle.textContent = "Add Medication";
        actionInput.value = "insert";
    }
    openModal('medication_form');
}

function deleteMedication(id) {
    if (!confirm('Delete this medication?')) return;
    submitDelete('./repositories/MedicationsRepository.php', 'medication_id', id);
}

// --- Department ---
function openDepartmentModal(dept = null) {
    const form = document.getElementById('form_departments');
    const modalTitle = document.getElementById('dept_modal_title');
    const actionInput = document.getElementById('dept_action');
    const idInput = document.getElementById('dept_id');

    form.reset();
    if (dept) {
        modalTitle.textContent = "Edit Department";
        actionInput.value = "update";
        idInput.value = dept.department_id;
        document.getElementById('dept_name').value = dept.department_name;
        document.getElementById('dept_location').value = dept.department_location || '';
    } else {
        modalTitle.textContent = "Add Department";
        actionInput.value = "insert";
    }
    openModal('department_form');
}

function deleteDepartment(id) {
    if (!confirm('Delete this department?')) return;
    submitDelete('./repositories/DepartementsRepository.php', 'department_id', id);
}

// --- Prescription---
function openPrescriptionModal(presc = null) {
    const form = document.getElementById('form_prescriptions');
    const modalTitle = document.getElementById('presc_modal_title');
    const actionInput = document.getElementById('presc_action');
    const idInput = document.getElementById('presc_id');

    form.reset();
    if (presc) {
        modalTitle.textContent = "Edit Prescription";
        actionInput.value = "update";
        idInput.value = presc.prescription_id;
        document.getElementById('presc_date').value = presc.prescription_date;
        document.getElementById('presc_dosage').value = presc.dosage;
        document.getElementById('presc_patient_id').value = presc.patient_id;
        document.getElementById('presc_doctor_id').value = presc.doctor_id;
        document.getElementById('presc_medication_id').value = presc.medication_id;
    } else {
        modalTitle.textContent = "Add Prescription";
        actionInput.value = "insert";
    }
    openModal('prescription_form');
}

function deletePrescription(id) {
    if (!confirm('Delete this prescription?')) return;
    submitDelete('./repositories/PrescriptionsRepository.php', 'prescription_id', id);
}


function submitDelete(actionUrl, idName, idValue) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = actionUrl;

    const actionField = document.createElement('input');
    actionField.type = 'hidden';
    actionField.name = 'action';
    actionField.value = 'delete';
    form.appendChild(actionField);

    const idField = document.createElement('input');
    idField.type = 'hidden';
    idField.name = idName;
    idField.value = idValue;
    form.appendChild(idField);

    document.body.appendChild(form);
    form.submit();
}


function openCurrentAddModal() {
    
    const activeSection = document.querySelector('.tab-section:not(.hidden)');
    let tab = currentTab;
    if (activeSection && activeSection.id) {
        tab = activeSection.id.replace('section-', '');
    }

    switch (tab) {
        case 'patients': openAddModal(); break;
        case 'doctors': openDoctorModal(); break;
        case 'departments': openDepartmentModal(); break;
        case 'appointments': openAppointmentModal(); break;
        case 'medications': openMedicationModal(); break;
        case 'prescriptions': openPrescriptionModal(); break;
        default: console.warn('Unknown tab for Add New:', tab); break;
    }
}

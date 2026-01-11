<?php
class Appointements
{
    private $appointment_date;
    private $appointment_time;
    private $reason;
    private $status ;
    private $patient;
    private $doctor ; 

    public function __construct($appointment_date = null, $appointment_time = null, $reason = null, $status = null, $patient = null, $doctor = null)
    {
        $this->appointment_date = $appointment_date;
        $this->appointment_time = $appointment_time;
        $this->reason = $reason;
        $this->status = $status;
        $this->patient = $patient;
        $this->doctor = $doctor;
    }

    public function getAppointmentDate()
    {
        return $this->appointment_date;
    }

    public function getAppointmentTime()
    {
        return $this->appointment_time;
    }

    public function getReason()
    {
        return $this->reason;
    }

    public function getStatus()
    {
        return $this->status;
    }

    public function getPatient()
    {
        return $this->patient;
    }

    public function getDoctor()
    {
        return $this->doctor;
    }
}



<?php
require_once __DIR__ . '/User.php';

class  Doctors extends User
{

    private $specialization;
    private $doctor_id;
    private $department;


    function __construct($specialization , $doctor_id , $department)
    {
         $this->specialization = $specialization;
        $this->doctor_id = $doctor_id;
        $this->department;
    }

    public function getSpecialization()
    {
        return $this->specialization;
    }


    public function getDoctorId()
    {
        return $this->doctor_id;
    }

    public function getDepartement()
    {
        return $this->department;
    }
}

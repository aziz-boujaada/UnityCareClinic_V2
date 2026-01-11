<?php
require_once __DIR__ . '/User.php';
require_once __DIR__ . '/User.php';

class  Patients extends User
{

    private $phone_number;
    private $age;
    private $adresse;
    private $gender;


    function __construct($phone_number, $age, $adresse,$gender)
    {
        $this->phone_number = $phone_number;
        $this->age = $age;
        $this->adresse = $adresse;
        $this->gender = $gender;
    }

    public function getPhoneNumber()
    {
        return $this->phone_number;
    }

    public function getAge()
    {
        return $this->age;
    }

    public function getAdrresse()
    {
        return $this->adresse;
    }

    public function getGender()
    {
        return $this->gender;
    }
}

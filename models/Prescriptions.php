<?php
class Prescriptions
{
	private $prescription_id;
	private $prescription_date;
	private $dosage;
	private $patient;
	private $doctor;
	private $medications_id;

	public function __construct($prescription_id = null, $prescription_date = null, $dosage = null, $patient = null, $doctor = null, $medications_id = null)
	{
		$this->prescription_id = $prescription_id;
		$this->prescription_date = $prescription_date;
		$this->dosage = $dosage;
		$this->patient = $patient;
		$this->doctor = $doctor;
		$this->medications_id = $medications_id;
	}

	public function getPrescriptionId()
	{
		return $this->prescription_id;
	}

	public function getPrescriptionDate()
	{
		return $this->prescription_date;
	}

	public function getDosage()
	{
		return $this->dosage;
	}

	public function getPatient()
	{
		return $this->patient;
	}

	public function getDoctor()
	{
		return $this->doctor;
	}

	public function getMedicationsId()
	{
		return $this->medications_id;
	}

}


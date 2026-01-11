<?php
class Medications
{
	private $id;
	private $medication_name;
	private $instruction;
	private $prescription_id;

	public function __construct($id = null, $medication_name = null, $instruction = null, $prescription_id = null)
	{
		$this->id = $id;
		$this->medication_name = $medication_name;
		$this->instruction = $instruction;
		$this->prescription_id = $prescription_id;
	}

	public function getId()
	{
		return $this->id;
	}

	public function getMedicationName()
	{
		return $this->medication_name;
	}

	public function getInstruction()
	{
		return $this->instruction;
	}

	public function getPrescriptionId()
	{
		return $this->prescription_id;
	}

}


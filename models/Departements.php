<?php
class Departements
{
	private $departement_id;
	private $departement_name;
	private $departement_location;

	public function __construct($departement_id = null, $departement_name = null, $departement_location = null)
	{
		$this->departement_id = $departement_id;
		$this->departement_name = $departement_name;
		$this->departement_location = $departement_location;
	}

	public function getDepartementId()
	{
		return $this->departement_id;
	}

	public function getDepartementName()
	{
		return $this->departement_name;
	}

	public function getDepartementLocation()
	{
		return $this->departement_location;
	}

}


<?php

class Respuestas_Candidatos {

    private $Candidato;
    private $Respuestas_JSON;
    private $Fecha_Creacion;

    private $db;

    public function __construct()
    {
        $this->db = Connection::connectSA();
    }

    public function getCandidato(){
		return $this->Candidato;
	}

	public function setCandidato($Candidato){
		$this->Candidato = $Candidato;
	}

	public function getRespuestas_JSON(){
		return $this->Respuestas_JSON;
	}

	public function setRespuestas_JSON($Respuestas_JSON){
		$this->Respuestas_JSON = $Respuestas_JSON;
	}

	public function getFecha_Creacion(){
		return $this->Fecha_Creacion;
	}

	public function setFecha_Creacion($Fecha_Creacion){
		$this->Fecha_Creacion = $Fecha_Creacion;
	}








    
}
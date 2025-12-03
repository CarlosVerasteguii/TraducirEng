<?php

class Opciones_Respuesta {

    private $ID;
    private $ID_Pregunta;
    private $Respuesta;
    private $ID_Pregunta_Secundaria;
    private $Orden;
    private $Estatus;

    private $db;

    public function __construct()
    {
        $this->db = Connection::connectSA();
    }

    public function getID(){
		return $this->ID;
	}

	public function setID($ID){
		$this->ID = $ID;
	}

	public function getID_Pregunta(){
		return $this->ID_Pregunta;
	}

	public function setID_Pregunta($ID_Pregunta){
		$this->ID_Pregunta = $ID_Pregunta;
	}

	public function getRespuesta(){
		return $this->Respuesta;
	}

	public function setRespuesta($Respuesta){
		$this->Respuesta = $Respuesta;
	}

	public function getID_Pregunta_Secundaria(){
		return $this->ID_Pregunta_Secundaria;
	}

	public function setID_Pregunta_Secundaria($ID_Pregunta_Secundaria){
		$this->ID_Pregunta_Secundaria = $ID_Pregunta_Secundaria;
	}

	public function getOrden(){
		return $this->Orden;
	}

	public function setOrden($Orden){
		$this->Orden = $Orden;
	}

	public function getEstatus(){
		return $this->Estatus;
	}

	public function setEstatus($Estatus){
		$this->Estatus = $Estatus;
	}



    

}
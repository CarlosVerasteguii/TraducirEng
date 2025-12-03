<?php


class HistoricoSustitucionPatronal 
{

    private $id;
    private $candidato;
    private $renglon;
    private $nombre_anterior;
    private $nombre_nuevo;
    private $usuario;
    private $fecha_creacion;
    private $db;

    public function __construct()
    {
        $this->db = Connection::connectLogs();
    }

    public function getId(){
		return $this->id;
	}

	public function setId($id){
		$this->id = $id;
	}

	public function getCandidato(){
		return $this->candidato;
	}

	public function setCandidato($candidato){
		$this->candidato = $candidato;
	}

	public function getRenglon(){
		return $this->renglon;
	}

	public function setRenglon($renglon){
		$this->renglon = $renglon;
	}

	public function getNombre_anterior(){
		return $this->nombre_anterior;
	}

	public function setNombre_anterior($nombre_anterior){
		$this->nombre_anterior = $nombre_anterior;
	}

	public function getNombre_nuevo(){
		return $this->nombre_nuevo;
	}

	public function setNombre_nuevo($nombre_nuevo){
		$this->nombre_nuevo = $nombre_nuevo;
	}

	public function getUsuario(){
		return $this->usuario;
	}

	public function setUsuario($usuario){
		$this->usuario = $usuario;
	}

	public function getFecha_creacion(){
		return $this->fecha_creacion;
	}

	public function setFecha_creacion($fecha_creacion){
		$this->fecha_creacion = $fecha_creacion;
	}

	public function save()
	{
		$result = false;

		$candidato = $this->getCandidato();
		$renglon = $this->getRenglon();
		$nombre_anterior = $this->getNombre_anterior();
		$nombre_nuevo = $this->getNombre_nuevo();
		$usuario = $this->getUsuario();

		$stmt = $this->db->prepare("INSERT INTO Historico_Sustitucion_Patronal (Candidato, Renglon, Nombre_Anterior, Nombre_Nuevo, Usuario)
				VALUES (:Candidato, :Renglon, :Nombre_Anterior, :Nombre_Nuevo, :Usuario)");	
		$stmt->bindParam(":Candidato", $candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Renglon", $renglon, PDO::PARAM_INT);
		$stmt->bindParam(":Nombre_Anterior", $nombre_anterior, PDO::PARAM_STR);
		$stmt->bindParam(":Nombre_Nuevo", $nombre_nuevo, PDO::PARAM_STR);
		$stmt->bindParam(":Usuario", $usuario, PDO::PARAM_STR);
		$result = $stmt->execute();

		if ($result) {
			$result = true;
		}	
		return $result;
	}

	public function getAllByCandidatoRenglon()
	{
		$candidato = $this->getCandidato();
		$renglon = $this->getRenglon();

		$stmt = $this->db->prepare("SELECT 	* 
									FROM 	Historico_Sustitucion_Patronal 
									WHERE 	Candidato = :Candidato
									AND 	Renglon = :Renglon
									ORDER BY Fecha_Creacion DESC");
		$stmt->bindParam(":Candidato", $candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Renglon", $renglon, PDO::PARAM_INT);
		$stmt->execute();
		$historicos = $stmt->fetchAll(PDO::FETCH_ASSOC);
		return $historicos;
	}



}





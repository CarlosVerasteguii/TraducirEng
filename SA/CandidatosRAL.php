<?php

class CandidatosRAL{
    private $Candidato;
    private $Nombre;
    private $Estado;
    private $Demandas;
    private $Total_Demandas;
    private $Total_Acuerdos;
    private $Tipo_Juicio;
    private $Fecha;
	private $Comentarios;
	
	private $Demanda_Civiles;
	private $Asuntos_Penales;
	private $Demandas_Administrativas;
	private $Demanda_Familiares;
	private $Asuntos_Laborales;
	private $Homnimos;


    private $db;
	 
	public function __construct() {
        $this->db = Connection::connectSA();
    }

    public function getCandidato(){
		return $this->Candidato;
	}

	public function setCandidato($Candidato){
		$this->Candidato = $Candidato;
	}

	//Este se va a quitar ya después
    public function getNombre(){
		return $this->Nombre;
	}

	public function setNombre($Nombre){
		$this->Nombre = $Nombre;
	}

    public function getEstado(){
		return $this->Estado;
	}

	public function setEstado($Estado){
		$this->Estado = $Estado;
	}

    public function getDemandas(){
		return $this->Demandas;
	}

	public function setDemandas($Demandas){
		$this->Demandas = $Demandas;
	}

    public function getTotal_Demandas(){
		return $this->Total_Demandas;
	}

	public function setTotal_Demandas($Total_Demandas){
		$this->Total_Demandas = $Total_Demandas;
	}

    public function getTotal_Acuerdos(){
		return $this->Total_Acuerdos;
	}

	public function setTotal_Acuerdos($Total_Acuerdos){
		$this->Total_Acuerdos = $Total_Acuerdos;
	}

	public function getTipo_Juicio(){
		return $this->Tipo_Juicio;
	}

	public function setTipo_Juicio($Tipo_Juicio){
		$this->Tipo_Juicio = $Tipo_Juicio;
	}

	public function getFecha(){
		return $this->Fecha;
	}

	public function setFecha($Fecha){
		$this->Fecha = $Fecha;
	}

	public function getComentarios(){
		return $this->Comentarios;
	}

	public function setComentarios($Comentarios){
		$this->Comentarios = $Comentarios;
	}

	public function getDemanda_Civiles(){
		return $this->Demanda_Civiles;
	}

	public function setDemanda_Civiles($Demanda_Civiles){
		$this->Demanda_Civiles = $Demanda_Civiles;
	}

	public function getAsuntos_Penales(){
		return $this->Asuntos_Penales;
	}

	public function setAsuntos_Penales($Asuntos_Penales){
		$this->Asuntos_Penales = $Asuntos_Penales;
	}

	public function getDemandas_Administrativas(){
		return $this->Demandas_Administrativas;
	}

	public function setDemandas_Administrativas($Demandas_Administrativas){
		$this->Demandas_Administrativas = $Demandas_Administrativas;
	}

	public function getDemanda_Familiares(){
		return $this->Demanda_Familiares;
	}

	public function setDemanda_Familiares($Demanda_Familiares){
		$this->Demanda_Familiares = $Demanda_Familiares;
	}

	public function getAsuntos_Laborales(){
		return $this->Asuntos_Laborales;
	}

	public function setAsuntos_Laborales($Asuntos_Laborales){
		$this->Asuntos_Laborales = $Asuntos_Laborales;
	}

	public function getHomnimos(){
		return $this->Homnimos;
	}

	public function setHomnimos($Homnimos){
		$this->Homnimos = $Homnimos;
	}

	public function getOne(){
        $Candidato=$this->getCandidato();

		$stmt = $this->db->prepare("SELECT * FROM rh_Candidatos_RAL WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch;
    }

	public function create(){
		$result = false;
		
		$Candidato = $this->getCandidato();
		$Nombre = $this->getNombre();
        $Demandas = $this->getDemandas();
        $Estado = $this->getEstado();
        $Total_Demandas = $this->getTotal_Demandas();
		$Total_Acuerdos = $this->getTotal_Acuerdos();
		$Tipo_Juicio = $this->getTipo_Juicio();

        $stmt = $this->db->prepare("INSERT INTO rh_Candidatos_RAL
			(Candidato, 
			Demandas, Nombre, Estado, 
			Total_Demandas, Total_Acuerdos, 
			Tipo_Juicio, Fecha)
		VALUES (:Candidato, 
			:Demandas, :Nombre, :Estado, 
			:Total_Demandas, :Total_Acuerdos, 
			:Tipo_Juicio, GETDATE())");
        $stmt->bindParam(":Demandas", $Demandas, PDO::PARAM_STR);
		$stmt->bindParam(":Nombre", $Nombre, PDO::PARAM_STR);
        $stmt->bindParam(":Estado", $Estado, PDO::PARAM_STR);
		$stmt->bindParam(":Total_Demandas", $Total_Demandas, PDO::PARAM_STR);
        $stmt->bindParam(":Total_Acuerdos", $Total_Acuerdos, PDO::PARAM_STR);
		$stmt->bindParam(":Tipo_Juicio", $Tipo_Juicio, PDO::PARAM_STR);
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

        $flag = $stmt->execute();
		
        if ($flag) {
            $result = true;
        }
        return $result;
    }

	public function update(){
        $result = false;

        $Candidato = $this->getCandidato();
		$Nombre = $this->getNombre();
        $Demandas = $this->getDemandas();
        $Estado = $this->getEstado();
        $Total_Demandas = $this->getTotal_Demandas();
		$Total_Acuerdos = $this->getTotal_Acuerdos();
		$Tipo_Juicio = $this->getTipo_Juicio();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos_RAL
		SET  Demandas=:Demandas
			,Nombre=:Nombre
			,Estado=:Estado
			,Total_Demandas=:Total_Demandas
			,Total_Acuerdos=:Total_Acuerdos
			,Tipo_Juicio=:Tipo_Juicio
		WHERE Candidato=:Candidato");
        $stmt->bindParam(":Demandas", $Demandas, PDO::PARAM_STR);
		$stmt->bindParam(":Nombre", $Nombre, PDO::PARAM_STR);
        $stmt->bindParam(":Estado", $Estado, PDO::PARAM_STR);
		$stmt->bindParam(":Total_Demandas", $Total_Demandas, PDO::PARAM_STR);
        $stmt->bindParam(":Total_Acuerdos", $Total_Acuerdos, PDO::PARAM_STR);
		$stmt->bindParam(":Tipo_Juicio", $Tipo_Juicio, PDO::PARAM_STR);
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }

	public function updateComentarios(){
        $result = false;

        $Candidato = $this->getCandidato();
		$Comentarios = $this->getComentarios();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos_RAL
		SET  Comentarios=:Comentarios
		WHERE Candidato=:Candidato");
        $stmt->bindParam(":Comentarios", $Comentarios, PDO::PARAM_STR);
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }
	

	public function updateComentariosDemandas(){
        $result = false;

        $Candidato = $this->getCandidato();
		$Comentarios = $this->getComentarios();
		$Demanda_Civiles = $this->getDemanda_Civiles();
		$Asuntos_Penales = $this->getAsuntos_Penales();
		$Demandas_Administrativas = $this->getDemandas_Administrativas();
		$Demanda_Familiares = $this->getDemanda_Familiares();
		$Asuntos_Laborales = $this->getAsuntos_Laborales();
		$Homnimos = $this->getHomnimos();


        $stmt = $this->db->prepare("UPDATE rh_Candidatos_RAL
		SET  Comentarios=:Comentarios,Demanda_Civiles=:Demanda_Civiles, Asuntos_Penales=:Asuntos_Penales, Demandas_Administrativas=:Demandas_Administrativas,Demanda_Familiares=:Demanda_Familiares,Asuntos_Laborales=:Asuntos_Laborales,Homnimos=:Homnimos WHERE Candidato=:Candidato");
                $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

		$stmt->bindParam(":Comentarios", $Comentarios, PDO::PARAM_STR);
        $stmt->bindParam(":Demanda_Civiles", $Demanda_Civiles, PDO::PARAM_INT);
        $stmt->bindParam(":Asuntos_Penales", $Asuntos_Penales, PDO::PARAM_INT);
        $stmt->bindParam(":Demandas_Administrativas", $Demandas_Administrativas, PDO::PARAM_INT);
        $stmt->bindParam(":Demanda_Familiares", $Demanda_Familiares, PDO::PARAM_INT);
        $stmt->bindParam(":Asuntos_Laborales", $Asuntos_Laborales, PDO::PARAM_INT);
        $stmt->bindParam(":Homnimos", $Homnimos, PDO::PARAM_INT);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }
	
	
		public function duplicateCharger($duplicar)
	{
		$result = false;

		$Candidato = $this->getCandidato();
		$Folio =$duplicar;

		$stmt = $this->db->prepare("INSERT INTO rh_Candidatos_RAL (Candidato,Nombre,Estado	,Demandas,Total_Demandas,Total_Acuerdos,Tipo_Juicio,Fecha,Comentarios) SELECT :Candidato,Nombre,Estado	,Demandas,Total_Demandas,Total_Acuerdos,Tipo_Juicio,Fecha,Comentarios FROM rh_Candidatos_RAL WHERE Candidato=:Folio");

		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Folio", $Folio, PDO::PARAM_INT);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}

	public function createSearchlook()
	{
		$result = false;

		$Candidato = $this->getCandidato();
		$Nombre = $this->getNombre();
		$Estado = $this->getEstado();
		$Demandas = $this->getDemandas();
		$Total_Demandas = $this->getTotal_Demandas();
		$Total_Acuerdos = $this->getTotal_Acuerdos();
		$Tipo_Juicio = $this->getTipo_Juicio();
		$Demanda_Civiles = $this->getDemanda_Civiles();
		$Asuntos_Penales = $this->getAsuntos_Penales();
		$Demandas_Administrativas = $this->getDemandas_Administrativas();
		$Demanda_Familiares = $this->getDemanda_Familiares();
		$Asuntos_Laborales = $this->getAsuntos_Laborales();
		$Homnimos = $this->getHomnimos();


		$stmt = $this->db->prepare("INSERT INTO rh_Candidatos_RAL
			(Candidato, 
			Demandas, Nombre, Estado, 
			Total_Demandas, Total_Acuerdos, 
			Tipo_Juicio, Fecha,Demanda_Civiles,Asuntos_Penales,Demandas_Administrativas,Demanda_Familiares,Asuntos_Laborales,Homnimos)
		VALUES (:Candidato, 
			:Demandas, :Nombre, :Estado, 
			:Total_Demandas, :Total_Acuerdos, 
			:Tipo_Juicio, GETDATE(),:Demanda_Civiles,:Asuntos_Penales,:Demandas_Administrativas,:Demanda_Familiares,:Asuntos_Laborales,:Homnimos)");
		$stmt->bindParam(":Demandas", $Demandas, PDO::PARAM_STR);
		$stmt->bindParam(":Nombre", $Nombre, PDO::PARAM_STR);
		$stmt->bindParam(":Estado", $Estado, PDO::PARAM_STR);
		$stmt->bindParam(":Total_Demandas", $Total_Demandas, PDO::PARAM_STR);
		$stmt->bindParam(":Total_Acuerdos", $Total_Acuerdos, PDO::PARAM_STR);
		$stmt->bindParam(":Tipo_Juicio", $Tipo_Juicio, PDO::PARAM_STR);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Demanda_Civiles", $Demanda_Civiles, PDO::PARAM_INT);
		$stmt->bindParam(":Asuntos_Penales", $Asuntos_Penales, PDO::PARAM_INT);
		$stmt->bindParam(":Demandas_Administrativas", $Demandas_Administrativas, PDO::PARAM_INT);
		$stmt->bindParam(":Demanda_Familiares", $Demanda_Familiares, PDO::PARAM_INT);
		$stmt->bindParam(":Asuntos_Laborales", $Asuntos_Laborales, PDO::PARAM_INT);
		$stmt->bindParam(":Homnimos", $Homnimos, PDO::PARAM_INT);



		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}
	
	public function updateSearchlook()
	{
		$result = false;

		$Candidato = $this->getCandidato();
		$Nombre = $this->getNombre();
		$Estado = $this->getEstado();
		$Demandas = $this->getDemandas();
		$Total_Demandas = $this->getTotal_Demandas();
		$Total_Acuerdos = $this->getTotal_Acuerdos();
		$Tipo_Juicio = $this->getTipo_Juicio();
		$Demanda_Civiles = $this->getDemanda_Civiles();
		$Asuntos_Penales = $this->getAsuntos_Penales();
		$Demandas_Administrativas = $this->getDemandas_Administrativas();
		$Demanda_Familiares = $this->getDemanda_Familiares();
		$Asuntos_Laborales = $this->getAsuntos_Laborales();
		$Homnimos = $this->getHomnimos();


		$stmt = $this->db->prepare("UPDATE rh_Candidatos_RAL
									SET  Nombre=:Nombre,
										 Estado=:Estado,
										 Total_Demandas=:Total_Demandas,  
										 Total_Acuerdos=:Total_Acuerdos,
										 Tipo_Juicio=:Tipo_Juicio,
										 Demandas=:Demandas,
										 Asuntos_Penales=:Asuntos_Penales,
										 Demandas_Administrativas=:Demandas_Administrativas,
										 Demanda_Familiares=:Demanda_Familiares,
										 Demanda_Civiles=:Demanda_Civiles,
										 Asuntos_Laborales=:Asuntos_Laborales,
										 Homnimos=:Homnimos,
										 Fecha = GETDATE()
										 WHERE Candidato=:Candidato");
		
		$stmt->bindParam(":Demandas", $Demandas, PDO::PARAM_STR);
		$stmt->bindParam(":Nombre", $Nombre, PDO::PARAM_STR);
		$stmt->bindParam(":Estado", $Estado, PDO::PARAM_STR);
		$stmt->bindParam(":Total_Demandas", $Total_Demandas, PDO::PARAM_STR);
		$stmt->bindParam(":Total_Acuerdos", $Total_Acuerdos, PDO::PARAM_STR);
		$stmt->bindParam(":Tipo_Juicio", $Tipo_Juicio, PDO::PARAM_STR);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Demanda_Civiles", $Demanda_Civiles, PDO::PARAM_INT);
		$stmt->bindParam(":Asuntos_Penales", $Asuntos_Penales, PDO::PARAM_INT);
		$stmt->bindParam(":Demandas_Administrativas", $Demandas_Administrativas, PDO::PARAM_INT);
		$stmt->bindParam(":Demanda_Familiares", $Demanda_Familiares, PDO::PARAM_INT);
		$stmt->bindParam(":Asuntos_Laborales", $Asuntos_Laborales, PDO::PARAM_INT);
		$stmt->bindParam(":Homnimos", $Homnimos, PDO::PARAM_INT);



		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}
	
	public function updateHomonimos(){
		$result = false;

		$Candidato = $this->getCandidato();
		$Homnimos = $this->getHomnimos();

		$stmt = $this->db->prepare("UPDATE rh_Candidatos_RAL SET Homnimos=:Homnimos WHERE Candidato=:Candidato");
		
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Homnimos", $Homnimos, PDO::PARAM_INT);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}
}
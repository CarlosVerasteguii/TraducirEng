<?php 

class SeccionInvestigacion {

    private $ID_Cliente;
    private $Datos_Personales;
    private $Datos_Contacto;
    private $Referencias;
    private $Referencias_Laborales;
    private $Datos_Extras;
    private $Progresion_Salarial;
    private $Busqueda_PDF;
    private $Comentarios_Generales;
    private $Fecha_Creacion;
    private $Ultima_Modificacion;

    private $db;

    public function __construct() {
        $this->db = Connection::connectSA();
    }

    public function getID_Cliente(){
		return $this->ID_Cliente;
	}

	public function setID_Cliente($ID_Cliente){
		$this->ID_Cliente = $ID_Cliente;
	}

    public function getDatos_Personales(){
		return $this->Datos_Personales;
	}

	public function setDatos_Personales($Datos_Personales){
		$this->Datos_Personales = $Datos_Personales;
	}

	public function getDatos_Contacto(){
		return $this->Datos_Contacto;
	}

	public function setDatos_Contacto($Datos_Contacto){
		$this->Datos_Contacto = $Datos_Contacto;
	}

	public function getReferencias(){
		return $this->Referencias;
	}

	public function setReferencias($Referencias){
		$this->Referencias = $Referencias;
	}

	public function getReferencias_Laborales(){
		return $this->Referencias_Laborales;
	}

	public function setReferencias_Laborales($Referencias_Laborales){
		$this->Referencias_Laborales = $Referencias_Laborales;
	}

	public function getDatos_Extras(){
		return $this->Datos_Extras;
	}

	public function setDatos_Extras($Datos_Extras){
		$this->Datos_Extras = $Datos_Extras;
	}

	public function getProgresion_Salarial(){
		return $this->Progresion_Salarial;
	}

	public function setProgresion_Salarial($Progresion_Salarial){
		$this->Progresion_Salarial = $Progresion_Salarial;
	}

	public function getBusqueda_PDF(){
		return $this->Busqueda_PDF;
	}

	public function setBusqueda_PDF($Busqueda_PDF){
		$this->Busqueda_PDF = $Busqueda_PDF;
	}

	public function getComentarios_Generales(){
		return $this->Comentarios_Generales;
	}

	public function setComentarios_Generales($Comentarios_Generales){
		$this->Comentarios_Generales = $Comentarios_Generales;
	}

	public function getFecha_Creacion(){
		return $this->Fecha_Creacion;
	}

	public function setFecha_Creacion($Fecha_Creacion){
		$this->Fecha_Creacion = $Fecha_Creacion;
	}

	public function getUltima_Modificacion(){
		return $this->Ultima_Modificacion;
	}

	public function setUltima_Modificacion($Ultima_Modificacion){
		$this->Ultima_Modificacion = $Ultima_Modificacion;
	}

    public function getOne(){
        $ID_Cliente=$this->getID_Cliente();
		
        $stmt = $this->db->prepare("SELECT * FROM Seccion_Investigacion WHERE ID_Cliente = :ID_Cliente");
		
        $stmt->bindParam(':ID_Cliente', $ID_Cliente, PDO::PARAM_INT);
        $stmt->execute();

		$fetch = $stmt->fetchObject();
        return $fetch;
	
	}

    public function save(){
        $result = false;

        $ID_Cliente = $this->getID_Cliente();
        $Datos_Personales = $this->getDatos_Personales();
        $Datos_Contacto = $this->getDatos_Contacto();
        $Referencias = $this->getReferencias();
        $Referencias_Laborales = $this->getReferencias_Laborales();
        $Datos_Extras = $this->getDatos_Extras();
        $Progresion_Salarial = $this->getProgresion_Salarial();
        $Busqueda_PDF = $this->getBusqueda_PDF();
        $Comentarios_Generales = $this->getComentarios_Generales();

        $stmt = $this->db->prepare("INSERT INTO Seccion_Investigacion (Datos_Personales, Datos_Contacto, Referencias, Referencias_Laborales, Datos_Extras, Progresion_Salarial, Busqueda_PDF, Comentarios_Generales, Fecha_Creacion, Ultima_Modificacion) 
                                    VALUES (:Datos_Personales, :Datos_Contacto, :Referencias, :Referencias_Laborales, :Datos_Extras, :Progresion_Salarial, :Busqueda_PDF, :Comentarios_Generales, GETDATE(), GETDATE())");
        $stmt->bindParam(':Datos_Personales', $Datos_Personales, PDO::PARAM_STR);
        $stmt->bindParam(':Datos_Contacto', $Datos_Contacto, PDO::PARAM_STR);
        $stmt->bindParam(':Referencias', $Referencias, PDO::PARAM_STR);
        $stmt->bindParam(':Referencias_Laborales', $Referencias_Laborales, PDO::PARAM_STR);
        $stmt->bindParam(':Datos_Extras', $Datos_Extras, PDO::PARAM_STR);
        $stmt->bindParam(':Progresion_Salarial', $Progresion_Salarial, PDO::PARAM_STR);
        $stmt->bindParam(':Busqueda_PDF', $Busqueda_PDF, PDO::PARAM_STR);
        $stmt->bindParam(':Comentarios_Generales', $Comentarios_Generales, PDO::PARAM_STR);
        $stmt->bindParam(':ID_Cliente', $ID_Cliente, PDO::PARAM_INT);

        $result = $stmt->execute();

        return $result;
    }


    public function update(){
        $result = false;

        $ID_Cliente = $this->getID_Cliente();
        $Datos_Personales = $this->getDatos_Personales();
        $Datos_Contacto = $this->getDatos_Contacto();
        $Referencias = $this->getReferencias();
        $Referencias_Laborales = $this->getReferencias_Laborales();
        $Datos_Extras = $this->getDatos_Extras();
        $Progresion_Salarial = $this->getProgresion_Salarial();
        $Busqueda_PDF = $this->getBusqueda_PDF();
        $Comentarios_Generales = $this->getComentarios_Generales();

        $stmt = $this->db->prepare("UPDATE  Seccion_Investigacion 
                                    SET     Datos_Personales = :Datos_Personales, 
                                            Datos_Contacto = :Datos_Contacto, 
                                            Referencias = :Referencias, 
                                            Referencias_Laborales = :Referencias_Laborales, 
                                            Datos_Extras = :Datos_Extras, 
                                            Progresion_Salarial = :Progresion_Salarial, 
                                            Busqueda_PDF = :Busqueda_PDF, 
                                            Comentarios_Generales = :Comentarios_Generales, 
                                            Ultima_Modificacion = GETDATE() 
                                    WHERE   ID_Cliente = :ID_Cliente");
        $stmt->bindParam(':Datos_Personales', $Datos_Personales, PDO::PARAM_STR);
        $stmt->bindParam(':Datos_Contacto', $Datos_Contacto, PDO::PARAM_STR);
        $stmt->bindParam(':Referencias', $Referencias, PDO::PARAM_STR);
        $stmt->bindParam(':Referencias_Laborales', $Referencias_Laborales, PDO::PARAM_STR);
        $stmt->bindParam(':Datos_Extras', $Datos_Extras, PDO::PARAM_STR);
        $stmt->bindParam(':Progresion_Salarial', $Progresion_Salarial, PDO::PARAM_STR);
        $stmt->bindParam(':Busqueda_PDF', $Busqueda_PDF, PDO::PARAM_STR);
        $stmt->bindParam(':Comentarios_Generales', $Comentarios_Generales, PDO::PARAM_STR);
        $stmt->bindParam(':ID_Cliente', $ID_Cliente, PDO::PARAM_INT);

        $result = $stmt->execute();

        return $result;
    }

    public function getSeccionesInvestigacion(){

        $ID_Cliente = $this->getID_Cliente();

        $procedure = 'sp_Secciones_Investigacion';

        $stmt = $this->db->prepare("{CALL $procedure(:ID_Cliente)}");
		$stmt->bindParam(":ID_Cliente", $ID_Cliente, PDO::PARAM_INT);

		$stmt->execute();
		$servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
		return $servicios;
    }

}
?>
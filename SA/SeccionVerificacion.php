<?php 

class SeccionVerificacion {

    private $ID_Cliente;
    private $Datos_Personales;
    private $Datos_Contacto;
    private $Conociendo_Al_Candidato;
    private $Documentacion;
    private $Escolaridad;
    private $Cohabitantes;
    private $Ubicacion;
    private $Ubicacion_Foranea;
    private $Fotos_De_La_Vivienda;
    private $Referencias;
    private $Economia_Familiar;
    private $Informacion_Financiera;
    private $Informacion_Patrimonial;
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

	public function getConociendo_Al_Candidato(){
		return $this->Conociendo_Al_Candidato;
	}

	public function setConociendo_Al_Candidato($Conociendo_Al_Candidato){
		$this->Conociendo_Al_Candidato = $Conociendo_Al_Candidato;
	}

	public function getDocumentacion(){
		return $this->Documentacion;
	}

	public function setDocumentacion($Documentacion){
		$this->Documentacion = $Documentacion;
	}

	public function getEscolaridad(){
		return $this->Escolaridad;
	}

	public function setEscolaridad($Escolaridad){
		$this->Escolaridad = $Escolaridad;
	}

	public function getCohabitantes(){
		return $this->Cohabitantes;
	}

	public function setCohabitantes($Cohabitantes){
		$this->Cohabitantes = $Cohabitantes;
	}

	public function getUbicacion(){
		return $this->Ubicacion;
	}

	public function setUbicacion($Ubicacion){
		$this->Ubicacion = $Ubicacion;
	}

	public function getUbicacion_Foranea(){
		return $this->Ubicacion_Foranea;
	}

	public function setUbicacion_Foranea($Ubicacion_Foranea){
		$this->Ubicacion_Foranea = $Ubicacion_Foranea;
	}

	public function getFotos_De_La_Vivienda(){
		return $this->Fotos_De_La_Vivienda;
	}

	public function setFotos_De_La_Vivienda($Fotos_De_La_Vivienda){
		$this->Fotos_De_La_Vivienda = $Fotos_De_La_Vivienda;
	}

	public function getReferencias(){
		return $this->Referencias;
	}

	public function setReferencias($Referencias){
		$this->Referencias = $Referencias;
	}

	public function getEconomia_Familiar(){
		return $this->Economia_Familiar;
	}

	public function setEconomia_Familiar($Economia_Familiar){
		$this->Economia_Familiar = $Economia_Familiar;
	}

	public function getInformacion_Financiera(){
		return $this->Informacion_Financiera;
	}

	public function setInformacion_Financiera($Informacion_Financiera){
		$this->Informacion_Financiera = $Informacion_Financiera;
	}

	public function getInformacion_Patrimonial(){
		return $this->Informacion_Patrimonial;
	}

	public function setInformacion_Patrimonial($Informacion_Patrimonial){
		$this->Informacion_Patrimonial = $Informacion_Patrimonial;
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
        $ID_Cliente = $this->getID_Cliente();
        $stmt = $this->db->prepare("SELECT * FROM Seccion_Verificacion WHERE ID_Cliente = :ID_Cliente");
        $stmt->bindParam(':ID_Cliente', $ID_Cliente, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAll(){
        $stmt = $this->db->prepare("SELECT * FROM Seccion_Verificacion");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function save(){
        $result = false;

        $ID_Cliente = $this->getID_Cliente();
        $Datos_Personales = $this->getDatos_Personales();
        $Datos_Contacto = $this->getDatos_Contacto();
        $Conociendo_Al_Candidato = $this->getConociendo_Al_Candidato();
        $Documentacion = $this->getDocumentacion();
        $Escolaridad = $this->getEscolaridad();
        $Cohabitantes = $this->getCohabitantes();
        $Ubicacion = $this->getUbicacion();
        $Ubicacion_Foranea = $this->getUbicacion_Foranea();
        $Fotos_De_La_Vivienda = $this->getFotos_De_La_Vivienda();
        $Referencias = $this->getReferencias();
        $Economia_Familiar = $this->getEconomia_Familiar();
        $Informacion_Financiera = $this->getInformacion_Financiera();
        $Informacion_Patrimonial = $this->getInformacion_Patrimonial();
        $Comentarios_Generales = $this->getComentarios_Generales();

        $stmt = $this->db->prepare("INSERT INTO Seccion_Verificacion (ID_Cliente, Datos_Personales, Datos_Contacto, Conociendo_Al_Candidato, Documentacion, Escolaridad, Cohabitantes, Ubicacion, Ubicacion_Foranea, Fotos_De_La_Vivienda, Referencias, Economia_Familiar, Informacion_Financiera, Informacion_Patrimonial, Comentarios_Generales, Fecha_Creacion, Ultima_Modificacion) 
                                    VALUES (:ID_Cliente, :Datos_Personales, :Datos_Contacto, :Conociendo_Al_Candidato, :Documentacion, :Escolaridad, :Cohabitantes, :Ubicacion, :Ubicacion_Foranea, :Fotos_De_La_Vivienda, :Referencias, :Economia_Familiar, :Informacion_Financiera, :Informacion_Patrimonial, :Comentarios_Generales, GETDATE(), GETDATE())");
        $stmt->bindParam(':ID_Cliente', $ID_Cliente, PDO::PARAM_INT);
        $stmt->bindParam(':Datos_Personales', $Datos_Personales, PDO::PARAM_STR);
        $stmt->bindParam(':Datos_Contacto', $Datos_Contacto, PDO::PARAM_STR);
        $stmt->bindParam(':Conociendo_Al_Candidato', $Conociendo_Al_Candidato, PDO::PARAM_STR);
        $stmt->bindParam(':Documentacion', $Documentacion, PDO::PARAM_STR);
        $stmt->bindParam(':Escolaridad', $Escolaridad, PDO::PARAM_STR);
        $stmt->bindParam(':Cohabitantes', $Cohabitantes, PDO::PARAM_STR);
        $stmt->bindParam(':Ubicacion', $Ubicacion, PDO::PARAM_STR);
        $stmt->bindParam(':Ubicacion_Foranea', $Ubicacion_Foranea, PDO::PARAM_STR);
        $stmt->bindParam(':Fotos_De_La_Vivienda', $Fotos_De_La_Vivienda, PDO::PARAM_STR);
        $stmt->bindParam(':Referencias', $Referencias, PDO::PARAM_STR);
        $stmt->bindParam(':Economia_Familiar', $Economia_Familiar, PDO::PARAM_STR);
        $stmt->bindParam(':Informacion_Financiera', $Informacion_Financiera, PDO::PARAM_STR);
        $stmt->bindParam(':Informacion_Patrimonial', $Informacion_Patrimonial, PDO::PARAM_STR);
        $stmt->bindParam(':Comentarios_Generales', $Comentarios_Generales, PDO::PARAM_STR);

        $result = $stmt->execute();

        return $result;
    }

    public function update(){
        $result = false;

        $ID_Cliente = $this->getID_Cliente();
        $Datos_Personales = $this->getDatos_Personales();
        $Datos_Contacto = $this->getDatos_Contacto();
        $Conociendo_Al_Candidato = $this->getConociendo_Al_Candidato();
        $Documentacion = $this->getDocumentacion();
        $Escolaridad = $this->getEscolaridad();
        $Cohabitantes = $this->getCohabitantes();
        $Ubicacion = $this->getUbicacion();
        $Ubicacion_Foranea = $this->getUbicacion_Foranea();
        $Fotos_De_La_Vivienda = $this->getFotos_De_La_Vivienda();
        $Referencias = $this->getReferencias();
        $Economia_Familiar = $this->getEconomia_Familiar();
        $Informacion_Financiera = $this->getInformacion_Financiera();
        $Informacion_Patrimonial = $this->getInformacion_Patrimonial();
        $Comentarios_Generales = $this->getComentarios_Generales();

        $stmt = $this->db->prepare("UPDATE  Seccion_Verificacion 
                                    SET     Datos_Personales = :Datos_Personales, 
                                            Datos_Contacto = :Datos_Contacto, 
                                            Conociendo_Al_Candidato = :Conociendo_Al_Candidato, 
                                            Documentacion = :Documentacion, 
                                            Escolaridad = :Escolaridad, 
                                            Cohabitantes = :Cohabitantes, 
                                            Ubicacion = :Ubicacion, 
                                            Ubicacion_Foranea = :Ubicacion_Foranea, 
                                            Fotos_De_La_Vivienda = :Fotos_De_La_Vivienda, 
                                            Referencias = :Referencias, 
                                            Economia_Familiar = :Economia_Familiar, 
                                            Informacion_Financiera = :Informacion_Financiera, 
                                            Informacion_Patrimonial = :Informacion_Patrimonial, 
                                            Comentarios_Generales = :Comentarios_Generales,
                                            Ultima_Modificacion = GETDATE()
                                    WHERE   ID_Cliente = :ID_Cliente");
        $stmt->bindParam(':Datos_Personales', $Datos_Personales, PDO::PARAM_STR);
        $stmt->bindParam(':Datos_Contacto', $Datos_Contacto, PDO::PARAM_STR);
        $stmt->bindParam(':Conociendo_Al_Candidato', $Conociendo_Al_Candidato, PDO::PARAM_STR);
        $stmt->bindParam(':Documentacion', $Documentacion, PDO::PARAM_STR);
        $stmt->bindParam(':Escolaridad', $Escolaridad, PDO::PARAM_STR);
        $stmt->bindParam(':Cohabitantes', $Cohabitantes, PDO::PARAM_STR);
        $stmt->bindParam(':Ubicacion', $Ubicacion, PDO::PARAM_STR);
        $stmt->bindParam(':Ubicacion_Foranea', $Ubicacion_Foranea, PDO::PARAM_STR);
        $stmt->bindParam(':Fotos_De_La_Vivienda', $Fotos_De_La_Vivienda, PDO::PARAM_STR);
        $stmt->bindParam(':Referencias', $Referencias, PDO::PARAM_STR);
        $stmt->bindParam(':Economia_Familiar', $Economia_Familiar, PDO::PARAM_STR);
        $stmt->bindParam(':Informacion_Financiera', $Informacion_Financiera, PDO::PARAM_STR);
        $stmt->bindParam(':Informacion_Patrimonial', $Informacion_Patrimonial, PDO::PARAM_STR);
        $stmt->bindParam(':Comentarios_Generales', $Comentarios_Generales, PDO::PARAM_STR);
        $stmt->bindParam(':ID_Cliente', $ID_Cliente, PDO::PARAM_INT);

        $result = $stmt->execute();

        return $result;
    }

    public function getSeccionesVerificacion(){

        $ID_Cliente = $this->getID_Cliente();

        $procedure = 'sp_Secciones_Verificacion';

        $stmt = $this->db->prepare("{CALL $procedure(:ID_Cliente)}");
		$stmt->bindParam(":ID_Cliente", $ID_Cliente, PDO::PARAM_INT);

		$stmt->execute();
		$servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
		return $servicios;
    }
	
	 public function updateFinancieroPatrimonial(){
        $result = false;

        $ID_Cliente = $this->getID_Cliente();
        $Informacion_Financiera = $this->getInformacion_Financiera();
        $Informacion_Patrimonial = $this->getInformacion_Patrimonial();

        $stmt = $this->db->prepare("UPDATE  Seccion_Verificacion 
                                    SET     
                                            Informacion_Financiera = :Informacion_Financiera, 
                                            Informacion_Patrimonial = :Informacion_Patrimonial, 
                                            Ultima_Modificacion = GETDATE()
                                    WHERE   ID_Cliente = :ID_Cliente");
        $stmt->bindParam(':Informacion_Financiera', $Informacion_Financiera, PDO::PARAM_STR);
        $stmt->bindParam(':Informacion_Patrimonial', $Informacion_Patrimonial, PDO::PARAM_STR);
        $stmt->bindParam(':ID_Cliente', $ID_Cliente, PDO::PARAM_INT);

        $result = $stmt->execute();

        return $result;
    }


}
?>

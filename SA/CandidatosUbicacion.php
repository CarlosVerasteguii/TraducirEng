<?php 


class CandidatosUbicacion{


    //rh_Candidatos_Ubicacion 
    private $Candidato;
    private $Calle;
    private $Exterior;
    private $Interior;
    private $Colonia;
    private $Entre_Calles;
    private $Municipio;
    private $Estado;//cbo_Ciudad_Estado
    private $Codigo_Postal;
    private $Via_acceso;
    private $Fachada;
    private $Zona;
    private $Foto;
    private $Foto1;
    private $Maps;
	private $ubicacion_videollamada;
    private $Guardado_por;
	private $acceso_denegado;
	private $db;
    private $distancia_ubicacion;

    public function __construct() {
        $this->db = Connection::connectSA();
    }
    public function getCandidato(){
        return $this->Candidato;
    }

    public function setCandidato($Candidato){
        $this->Candidato = $Candidato;
    }

    public function getCalle(){
        return $this->Calle;
    }

    public function setCalle($Calle){
        $this->Calle = $Calle;
    }

    public function getExterior(){
        return $this->Exterior;
    }

    public function setExterior($Exterior){
        $this->Exterior = $Exterior;
    }

    public function getInterior(){
        return $this->Interior;
    }

    public function setInterior($Interior){
        $this->Interior = $Interior;
    }

    public function getColonia(){
        return $this->Colonia;
    }

    public function setColonia($Colonia){
        $this->Colonia = $Colonia;
    }

    public function getEntre_Calles(){
        return $this->Entre_Calles;
    }

    public function setEntre_Calles($Entre_Calles){
        $this->Entre_Calles = $Entre_Calles;
    }

    public function getMunicipio(){
        return $this->Municipio;
    }

    public function setMunicipio($Municipio){
        $this->Municipio = $Municipio;
    }

    public function getEstado(){
        return $this->Estado;
    }

    public function setEstado($Estado){
        $this->Estado = $Estado;
    }

    public function getCodigo_Postal(){
        return $this->Codigo_Postal;
    }

    public function setCodigo_Postal($Codigo_Postal){
        $this->Codigo_Postal = $Codigo_Postal;
    }

    public function getVia_acceso(){
        return $this->Via_acceso;
    }

    public function setVia_acceso($Via_acceso){
        $this->Via_acceso = $Via_acceso;
    }

    public function getFachada(){
        return $this->Fachada;
    }

    public function setFachada($Fachada){
        $this->Fachada = $Fachada;
    }

    public function getZona(){
        return $this->Zona;
    }

    public function setZona($Zona){
        $this->Zona = $Zona;
    }

    public function getFoto(){
        return $this->Foto;
    }

    public function setFoto($Foto){
        $this->Foto = $Foto;
    }

    public function getFoto1(){
        return $this->Foto1;
    }

    public function setFoto1($Foto1){
        $this->Foto1 = $Foto1;
    }

    public function getMaps(){
        return $this->Maps;
    }

    public function setMaps($Maps){
        $this->Maps = $Maps;
    }
	
	   public function getUbicacion_Videollamada(){
        return $this->ubicacion_videollamada;
    }

    public function setUbicacion_Videollamada($ubicacion_videollamada){
        $this->ubicacion_videollamada = $ubicacion_videollamada;
    }
	
	public function getGuardado_por(){
		return $this->Guardado_por;
	}

	public function setGuardado_por($Guardado_por){
		$this->Guardado_por = $Guardado_por;
	}
	
		public function getAcceso_denegado(){
		return $this->acceso_denegado;
	}

	public function setAcceso_denegado($acceso_denegado){
		$this->acceso_denegado = $acceso_denegado;
	}

	public function getDistancia_ubicacion(){
		return $this->distancia_ubicacion;
	}

	public function setDistancia_ubicacion($distancia_ubicacion){
		$this->distancia_ubicacion = $distancia_ubicacion;
	}

    public function getAll(){
        $Candidato=$this->getCandidato();
        $stmt = $this->db->prepare(
            "SELECT * FROM rh_Candidatos_Ubicacion"
        );
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }
    
    public function getOne(){
        $Candidato=$this->getCandidato();
        $stmt = $this->db->prepare(
            "SELECT u.*, e.Descripcion AS Estado, u.Estado AS id_estado FROM rh_Candidatos_Ubicacion u LEFT JOIN General_Estados e ON u.Estado=e.Estado WHERE Candidato=:Candidato"
        );
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch;
    }
    public function getDomicilioCompleto(){
        $Candidato=$this->getCandidato();
        $stmt = $this->db->prepare(
            "SELECT CONCAT(Calle,' ',Exterior,' ',Colonia,' ',Municipio) AS domicilio FROM rh_Candidatos_Ubicacion WHERE Candidato=:Candidato"
        );
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        if ($fetch)
            return $fetch->domicilio;
        else
            return $fetch;
        
    }

    public function create(){
		$result = false;

		$Candidato = $this->getCandidato();
        $Calle = $this->getCalle();
        $Exterior = $this->getExterior();
		$Interior = $this->getInterior();
		$Colonia = $this->getColonia();
		$Entre_Calles = $this->getEntre_Calles();
		$Municipio = $this->getMunicipio();
		$Estado = $this->getEstado();
		$Codigo_Postal = $this->getCodigo_Postal();
        $Via_acceso = $this->getVia_acceso();
        $Fachada = $this->getFachada();
        $Zona = $this->getZona();
        $Maps = $this->getMaps();
		$Ubicacion_Videollamada = $this->getUbicacion_Videollamada();
		$Guardado_por = $this->getGuardado_por();
		
		
        $stmt = $this->db->prepare("INSERT INTO rh_Candidatos_Ubicacion (Candidato,Calle,Exterior,Interior,Colonia,Entre_Calles,Municipio,Estado,Codigo_Postal,Via_acceso,Fachada,Zona,Maps,Ubicacion_Videollamada, Guardado_por, Fecha_Ubicacion)
        VALUES (:Candidato, :Calle, :Exterior, :Interior, :Colonia, :Entre_Calles, :Municipio, :Estado, :Codigo_Postal, :Via_acceso, :Fachada, :Zona, :Maps,:Ubicacion_Videollamada, :Guardado_por, GETDATE())");
        $stmt->bindParam(":Calle", $Calle, PDO::PARAM_STR);
        $stmt->bindParam(":Exterior", $Exterior, PDO::PARAM_STR);
		$stmt->bindParam(":Interior", $Interior, PDO::PARAM_STR);
		$stmt->bindParam(":Colonia", $Colonia, PDO::PARAM_STR);
		$stmt->bindParam(":Entre_Calles", $Entre_Calles, PDO::PARAM_STR);
		$stmt->bindParam(":Municipio", $Municipio, PDO::PARAM_STR);
		$stmt->bindParam(":Estado", $Estado, PDO::PARAM_INT);
		$stmt->bindParam(":Codigo_Postal", $Codigo_Postal, PDO::PARAM_INT);
        $stmt->bindParam(":Via_acceso", $Via_acceso, PDO::PARAM_STR);
		$stmt->bindParam(":Fachada", $Fachada, PDO::PARAM_STR);
        $stmt->bindParam(":Zona", $Zona, PDO::PARAM_STR);
        $stmt->bindParam(":Maps", $Maps, PDO::PARAM_STR);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Ubicacion_Videollamada", $Ubicacion_Videollamada, PDO::PARAM_INT);
		$stmt->bindParam(":Guardado_por", $Guardado_por, PDO::PARAM_STR);

        $flag = $stmt->execute();
		
        if ($flag) {
            $result = true;
        }
        return $result;
    }

	public function update(){
        $result = false;

        $Candidato = $this->getCandidato();
        $Calle = $this->getCalle();
        $Exterior = $this->getExterior();
		$Interior = $this->getInterior();
		$Colonia = $this->getColonia();
		$Entre_Calles = $this->getEntre_Calles();
		$Municipio = $this->getMunicipio();
		$Estado = $this->getEstado();
		$Codigo_Postal = $this->getCodigo_Postal();
        $Via_acceso = $this->getVia_acceso();
        $Fachada = $this->getFachada();
        $Zona = $this->getZona();
        $Maps = $this->getMaps();
        $ubicacion_videollamada = $this->getMaps();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos_Ubicacion
		SET Calle = :Calle
			,Exterior = :Exterior
			,Interior = :Interior
			,Colonia = :Colonia
			,Entre_Calles = :Entre_Calles
			,Municipio = :Municipio
			,Estado = :Estado
			,Codigo_Postal = :Codigo_Postal
			,Via_acceso = :Via_acceso
			,Fachada = :Fachada
			,Zona = :Zona
            ,Maps = :Maps
			,ubicacion_videollamada = :ubicacion_videollamada
		WHERE Candidato = :Candidato");
        $stmt->bindParam(":Calle", $Calle, PDO::PARAM_STR);
        $stmt->bindParam(":Exterior", $Exterior, PDO::PARAM_STR);
		$stmt->bindParam(":Interior", $Interior, PDO::PARAM_STR);
		$stmt->bindParam(":Colonia", $Colonia, PDO::PARAM_STR);
		$stmt->bindParam(":Entre_Calles", $Entre_Calles, PDO::PARAM_STR);
		$stmt->bindParam(":Municipio", $Municipio, PDO::PARAM_STR);
		$stmt->bindParam(":Estado", $Estado, PDO::PARAM_INT);
		$stmt->bindParam(":Codigo_Postal", $Codigo_Postal, PDO::PARAM_INT);
        $stmt->bindParam(":Via_acceso", $Via_acceso, PDO::PARAM_STR);
		$stmt->bindParam(":Fachada", $Fachada, PDO::PARAM_STR);
        $stmt->bindParam(":Zona", $Zona, PDO::PARAM_STR);
        $stmt->bindParam(":Maps", $Maps, PDO::PARAM_STR);
		$stmt->bindParam(":ubicacion_videollamada", $ubicacion_videollamada, PDO::PARAM_STR);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }

    public function updateFoto() {
        
        $result = false;

        $Candidato = $this->getCandidato();
        $Foto = $this->getFoto();
        
        $stmt = $this->db->prepare("UPDATE rh_Candidatos_Ubicacion SET Foto=:Foto WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Foto", $Foto, PDO::PARAM_INT);
        
        $flag = $stmt->execute();
        if ($flag)
            $result = true;
            
        return $result;
    }

    public function updateFotoNo() {
        
        $result = false;

        $Candidato = $this->getCandidato();
        $Foto1 = $this->getFoto1();
        
        $stmt = $this->db->prepare("UPDATE rh_Candidatos_Ubicacion SET Foto1=:Foto1 WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Foto1", $Foto1, PDO::PARAM_INT);
        
        $flag = $stmt->execute();
        if ($flag)
            $result = true;
            
        return $result;
    }

    public function updateCiudadEstado() {
        
        $result = false;

        $Candidato = $this->getCandidato();
        $Municipio = $this->getMunicipio();
        $Estado = $this->getEstado();
        
        $stmt = $this->db->prepare("UPDATE rh_Candidatos_Ubicacion SET Municipio=:Municipio, Estado=:Estado WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Municipio", $Municipio, PDO::PARAM_STR);
        $stmt->bindParam(":Estado", $Estado, PDO::PARAM_INT);
        
        $flag = $stmt->execute();
        if ($flag)
            $result = true;
            
        return $result;
    }
	
	public function duplicate($duplicado){
		$result = false;

		$Candidato = $this->getCandidato();
        $Folio = $duplicado;
		//,ubicacion_videollamada,Fecha_Ubicacion,distancia_ubicacion   ,ubicacion_videollamada,Fecha_Ubicacion,distancia_ubicacion 
        $stmt = $this->db->prepare("INSERT INTO rh_Candidatos_Ubicacion (Candidato,Calle,Exterior,Interior,Colonia,Entre_Calles,Municipio,Estado,Codigo_Postal,Via_acceso,Fachada,Zona,Maps)
        SELECT :Candidato, Calle, Exterior, Interior, Colonia, Entre_Calles, Municipio, Estado, Codigo_Postal, Via_acceso, Fachada, Zona, Maps FROM rh_Candidatos_Ubicacion WHERE Candidato=:Folio");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Folio", $Folio, PDO::PARAM_INT);

        $flag = $stmt->execute();
		
        if ($flag) {
            $result = true;
        }
        return $result;
    }

    public function copiarInfo($duplicado){
		$result = false;

		$Candidato = $this->getCandidato();
        $Folio = $duplicado;
		
        $stmt = $this->db->prepare("UPDATE rh_Candidatos_Ubicacion SET Calle=t2.Calle, Exterior=t2.Exterior, Interior=t2.Interior, Colonia=t2.Colonia, Entre_Calles=t2.Entre_Calles, Estado=t2.Estado, Codigo_Postal=t2.Codigo_Postal, Via_acceso=t2.Via_acceso, Fachada=t2.Fachada FROM (SELECT * FROM rh_Candidatos_Ubicacion WHERE Candidato=:Folio) t2 WHERE rh_Candidatos_Ubicacion.Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Folio", $Folio, PDO::PARAM_INT);

        $flag = $stmt->execute();
		
        if ($flag) {
            $result = true;
        }
        return $result;
    }
	
	
	 
    public function getUbicacionParentesco($CURP='',$Cliente){
        $Calle = '%'.$this->getCalle().'%';
        $Exterior = '%'.$this->getExterior().'%';
        $Municipio = '%'.$this->getMunicipio().'%';
        $Estado = $this->getEstado();
        $Codigo_Postal = $this->getCodigo_Postal();
        $CURP = $CURP;
        $Cliente = $Cliente;
            
        $stmt = $this->db->prepare("SELECT cd.*,cu.*
        FROM rh_Candidatos_Ubicacion cu RIGHT JOIN rh_Candidatos rc on cu.Candidato=rc.Candidato LEFT JOIN rh_Candidatos_datos cd on cu.Candidato=cd.Candidato
        WHERE cu.Calle like :Calle AND cu.Exterior like :Exterior AND cu.Municipio like :Municipio AND cu.Estado=:Estado AND cu.Codigo_Postal=:Codigo_Postal AND  rc.Ejecutivo<>'MIGUELCASANOVA' AND rc.Cliente=:Cliente  AND CURP<>:CURP");
        $stmt->bindParam(":Calle", $Calle, PDO::PARAM_STR);
        $stmt->bindParam(":Exterior", $Exterior, PDO::PARAM_STR);
		$stmt->bindParam(":Municipio", $Municipio, PDO::PARAM_STR);
		$stmt->bindParam(":Estado", $Estado, PDO::PARAM_INT);
		$stmt->bindParam(":Codigo_Postal", $Codigo_Postal, PDO::PARAM_INT);
        $stmt->bindParam(":CURP", $CURP, PDO::PARAM_STR);
        $stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_STR);

        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }
	 public function update_Ubicacion_Videollamada()
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $videollamada = $this->getUbicacion_Videollamada();
		$Guardado_por = $this->getGuardado_por(); 
		$DistanciaUbicacion = $this->getDistancia_ubicacion();


        $stmt = $this->db->prepare("UPDATE 	top (1) rh_Candidatos_Ubicacion 
									SET 	ubicacion_videollamada=:videollamada,
											Guardado_por = :Guardado_por,
											Fecha_Ubicacion = GETDATE(),
											distancia_ubicacion = :DistanciaUbicacion
									WHERE 	Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":videollamada", $videollamada, PDO::PARAM_STR);
		$stmt->bindParam(":Guardado_por", $Guardado_por, PDO::PARAM_STR);
		$stmt->bindParam(":DistanciaUbicacion", $DistanciaUbicacion, PDO::PARAM_INT);


        $flag = $stmt->execute();
        if ($flag)
            $result = true;

        return $result;
    }
	public function create_ubicacion_videollamada() {
		$result = false;

		$Candidato = $this->getCandidato();
        $UbicacionVideollamada = $this->getUbicacion_Videollamada();
		$GuardadoPor = $this->getGuardado_por();

        $stmt = $this->db->prepare("INSERT INTO rh_Candidatos_Ubicacion (Candidato, ubicacion_videollamada, Guardado_por) VALUES (:Candidato, :Ubicacion_Videollamada, :Guardado_Por)");

		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Ubicacion_Videollamada", $UbicacionVideollamada, PDO::PARAM_INT);
		$stmt->bindParam(":Guardado_Por", $GuardadoPor, PDO::PARAM_INT);

        $flag = $stmt->execute();
		
        if ($flag) {
            $result = true;
        }
        return $result;
    }
	
	public function clear_ubicacion_candidato(){
        $result = false;

        $Candidato = $this->getCandidato();

        $stmt = $this->db->prepare("UPDATE TOP(1) rh_Candidatos_Ubicacion SET 
                                    Calle=NULL, 
                                    Exterior=NULL, 
                                    Interior=NULL, 
                                    Colonia=NULL, 
                                    Entre_Calles=NULL, 
                                    Municipio=NULL, 
                                    Estado=NULL, 
                                    Codigo_Postal=NULL 
                                    WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);


        $flag = $stmt->execute();
        if ($flag)
            $result = true;

        return $result;
    }
	
    public function update_ubicacion_candidato()
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $Calle = $this->getCalle();
        $Exterior = $this->getExterior();
        $Interior = $this->getInterior();
        $Colonia = $this->getColonia();
        $Municipio = $this->getMunicipio();
        $Estado = $this->getEstado();


        $stmt = $this->db->prepare("UPDATE rh_Candidatos_Ubicacion
		SET Calle = :Calle
			,Exterior = :Exterior
			,Interior = :Interior
			,Colonia = :Colonia
			,Municipio = :Municipio
			,Estado = :Estado
			
		WHERE Candidato = :Candidato");
        $stmt->bindParam(":Calle", $Calle, PDO::PARAM_STR);
        $stmt->bindParam(":Exterior", $Exterior, PDO::PARAM_STR);
        $stmt->bindParam(":Interior", $Interior, PDO::PARAM_STR);
        $stmt->bindParam(":Colonia", $Colonia, PDO::PARAM_STR);
        $stmt->bindParam(":Municipio", $Municipio, PDO::PARAM_STR);
        $stmt->bindParam(":Estado", $Estado, PDO::PARAM_INT);
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

        $flag = $stmt->execute();
        if ($flag)
            $result = true;

        return $result;
    }


    public function getOneWithEstado()
    {
        $Candidato = $this->getCandidato();
        $stmt = $this->db->prepare(
            "SELECT e.Descripcion FROM rh_Candidatos_Ubicacion u LEFT JOIN General_Estados e ON u.Estado=e.Estado WHERE Candidato=:Candidato"
        );
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch;
    }
	
	//buro
	public function createUbicacionBC(){
		$result = false;

		$Candidato = $this->getCandidato();
        $Calle = $this->getCalle();
        $Exterior = $this->getExterior();
		$Interior = $this->getInterior();
		$Colonia = $this->getColonia();
		$Entre_Calles = $this->getEntre_Calles();
		$Municipio = $this->getMunicipio();
		$Estado = $this->getEstado();
		$Codigo_Postal = $this->getCodigo_Postal();
		
		
        $stmt = $this->db->prepare("INSERT INTO rh_Candidatos_Ubicacion (Candidato, Calle, Exterior, Interior, Colonia, Entre_Calles, Municipio, Estado, Codigo_Postal)
                                    VALUES (:Candidato, :Calle, :Exterior, :Interior, :Colonia, :Entre_Calles, :Municipio, :Estado, :Codigo_Postal)");
        $stmt->bindParam(":Calle", $Calle, PDO::PARAM_STR);
        $stmt->bindParam(":Exterior", $Exterior, PDO::PARAM_STR);
		$stmt->bindParam(":Interior", $Interior, PDO::PARAM_STR);
		$stmt->bindParam(":Colonia", $Colonia, PDO::PARAM_STR);
		$stmt->bindParam(":Entre_Calles", $Entre_Calles, PDO::PARAM_STR);
		$stmt->bindParam(":Municipio", $Municipio, PDO::PARAM_STR);
		$stmt->bindParam(":Estado", $Estado, PDO::PARAM_INT);
		$stmt->bindParam(":Codigo_Postal", $Codigo_Postal, PDO::PARAM_INT);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

        $flag = $stmt->execute();
		
        if ($flag) {
            $result = true;
        }
        return $result;
    }
	
	
    public function update_bc(){
		$result = false;

		$Candidato = $this->getCandidato();
        $Calle = $this->getCalle();
        $Exterior = $this->getExterior();
		$Interior = $this->getInterior();
		$Colonia = $this->getColonia();
		$Municipio = $this->getMunicipio();
		$Estado = $this->getEstado();
		$Codigo_Postal = $this->getCodigo_Postal();
		
		
        $stmt = $this->db->prepare("UPDATE rh_Candidatos_Ubicacion
		SET Calle = :Calle
			,Exterior = :Exterior
			,Interior = :Interior
			,Colonia = :Colonia
			,Municipio = :Municipio
			,Estado = :Estado
			,Codigo_Postal = :Codigo_Postal
		WHERE Candidato = :Candidato");
        
        $stmt->bindParam(":Calle", $Calle, PDO::PARAM_STR);
        $stmt->bindParam(":Exterior", $Exterior, PDO::PARAM_STR);
		$stmt->bindParam(":Interior", $Interior, PDO::PARAM_STR);
		$stmt->bindParam(":Colonia", $Colonia, PDO::PARAM_STR);
		$stmt->bindParam(":Municipio", $Municipio, PDO::PARAM_STR);
		$stmt->bindParam(":Estado", $Estado, PDO::PARAM_INT);
		$stmt->bindParam(":Codigo_Postal", $Codigo_Postal, PDO::PARAM_INT);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

        $flag = $stmt->execute();
		
        if ($flag) {
            $result = true;
        }
        return $result;
    }
	
	
		  public function acceso_denegado()
    {
        $Candidato = $this->getCandidato();
       
        $stmt = $this->db->prepare("UPDATE rh_Candidatos_Ubicacion SET
        acceso_denegado = 1
        WHERE Candidato = :Candidato");

        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
        $flag= $stmt->execute();
		
		  if ($flag) {
            $result = true;
        }
        return $result;
    }
	
	 public function delete_ubicacion()
    {
        $Candidato = $this->getCandidato();
       
        $stmt = $this->db->prepare("DELETE top(1) rh_Candidatos_Ubicacion WHERE Candidato  = :Candidato");

        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
        $flag= $stmt->execute();
		
		  if ($flag) {
            $result = true;
        }
        return $result;
    }
	
	

    	  public function updateEntrecalles()
    {
        $Candidato = $this->getCandidato();
        $Entre_Calles = $this->getEntre_Calles();
       
        $stmt = $this->db->prepare("UPDATE rh_Candidatos_Ubicacion SET
        Entre_Calles = :Entre_Calles
        WHERE Candidato = :Candidato");

        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
        $stmt->bindParam(":Entre_Calles", $Entre_Calles, PDO::PARAM_STR);

        $flag= $stmt->execute();
		
		  if ($flag) {
            $result = true;
        }
        return $result;
    }
	
       	  public function updateFachada()
    {
        $Candidato = $this->getCandidato();
        $Fachada = $this->getFachada();
       
        $stmt = $this->db->prepare("UPDATE rh_Candidatos_Ubicacion SET
        Fachada = :Fachada
        WHERE Candidato = :Candidato");

        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
        $stmt->bindParam(":Fachada", $Fachada, PDO::PARAM_STR);

        $flag= $stmt->execute();
		
		  if ($flag) {
            $result = true;
        }
        return $result;
    }
	


    
	public function update_info(){
        $result = false;


        $Candidato = $this->getCandidato();
        $Calle = $this->getCalle();
        $Exterior = $this->getExterior();
        $Interior = $this->getInterior();
		$Colonia = $this->getColonia();
		$Municipio = $this->getMunicipio();
		$Estado = $this->getEstado();
		$Codigo_Postal = $this->getCodigo_Postal();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos_Ubicacion
		SET Calle = :Calle
			,Exterior = :Exterior
			,Interior = :Interior
			,Colonia = :Colonia
			,Municipio = :Municipio
			,Estado = :Estado
			,Codigo_Postal = :Codigo_Postal
			
		WHERE Candidato = :Candidato");
        $stmt->bindParam(":Calle", $Calle, PDO::PARAM_STR);
        $stmt->bindParam(":Exterior", $Exterior, PDO::PARAM_STR);
        $stmt->bindParam(":Interior", $Interior, PDO::PARAM_STR);

		$stmt->bindParam(":Colonia", $Colonia, PDO::PARAM_STR);
		$stmt->bindParam(":Municipio", $Municipio, PDO::PARAM_STR);
		$stmt->bindParam(":Estado", $Estado, PDO::PARAM_INT);
		$stmt->bindParam(":Codigo_Postal", $Codigo_Postal, PDO::PARAM_INT);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }

	public function save_distancia_ubicacion(){
        $result = false;

        $Candidato = $this->getCandidato();
        $distancia_ubicacion = $this->getDistancia_ubicacion();

        $stmt = $this->db->prepare("UPDATE  rh_Candidatos_Ubicacion
                                        SET distancia_ubicacion = :distancia_ubicacion
                                    WHERE   Candidato = :Candidato");
        $stmt->bindParam(":distancia_ubicacion", $distancia_ubicacion, PDO::PARAM_STR);
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        
        return $result;
    }
	
	
}
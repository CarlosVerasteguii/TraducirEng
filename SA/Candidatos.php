<?php

class Candidatos
{
    private $candidato;
    private $fecha_solicitud;
    private $fecha_aplicacion;
    private $fecha_entregado;
    private $Ejecutivo;
    private $Logistica;
    private $Tipo_Investigacion;
    private $Servicio_Solicitado;
    private $Estado;
    private $Fase;
    private $Ciudad;
    private $Contacto;
    private $Razon;
    private $Puesto;
    private $Cliente;
    private $Nombre_Cliente;
    private $CC_Cliente;
    private $Enlace_Drive;
    private $Comentario_Escolaridad;
    private $Comentario_Documentos;
    private $Comentario_Economia;
    private $Comentario_Cliente;
    private $Comentario_Cancelado;
    private $Comentario_Cohabitan;
    private $Comentario_Vivienda;
    private $Comentario_Finalizacion;
    private $Factura;
    private $Foto;
    private $Plaza_Cliente;
    private $Nivel;
    private $ID_Busqueda_RAL;
    private $INFONAVIT;
    private $Reactivado;
    private $IL;
    private $ESE;
    private $A_RAL;
    private $Contactado;
    private $Fecha_Contactado;
    private $Fecha_Pausado_RAL;
    private $Fecha_Pausado_IL;
    private $Fecha_Pausado_ESE;
    private $Fecha_Reanudado_IL;
    private $Fecha_Reanudado_ESE;
    private $Comentario_Pausa;
    // ===[19 de mayo 2023 estudios]===
    private $replicado;
    // ===[19 de mayo 2023 estudios fin ]===
    // ===[27 jULIO 2023 REPLICADO fin ]===
    private $Ejecutivo_modificacion;
    private $Gestor_modificacion;
    // ===[27 jULIO 2023 REPLICADO fin ]===
    private $db;
    private $empresa;
    private $permiso_finalizacion;
	private $Fecha_Entregado_INV;
    private $tipo_homeoffice;
    private $notificado;
    private $reagenda_cita;
	private $Fecha_Entregado_ESE;
	private $ID_Document;
	private $ID_BC;
    private $creado_cliente;
    private $Candidato_Origen;
    private $Avances;
    private $videollamada;
    private $documentos;
	private $Usuario_Finalizo_ESE;
    private $Usuario_Finalizo_INV;
	private $Fecha_Subida_BC;
    private $Quien_agendo;
	private $logistica_origen;

	private $entrevistador;
	
	private $link_meet;
	private $Precio_Visita;
	private $username;
	
	private $Key_Calendar;

	private $ID_RAL;
	private $Estatus;
    private $Tipo_Unidad;
    private $dbLogs;
	private $RequiereEntorno;
	
	    private  $justificacionRetrasoESE;
    private $justificacionRetrasoINV;


	
	public function setRequiereEntorno($RequiereEntorno){
        $this->RequiereEntorno = $RequiereEntorno;
    }

    public function getRequiereEntorno() {
        return $this->RequiereEntorno;
    }
    public function getID_RAL(){
        return $this->ID_RAL;
    }

    public function setID_RAL($ID_RAL){
        $this->ID_RAL = $ID_RAL;
    }

    public function getEstatus(){
        return $this->Estatus;
    }

    public function setEstatus($Estatus){
        $this->Estatus = $Estatus;
    }

	
    public function getFecha_Entregado_INV()
    {
        return $this->Fecha_Entregado_INV;
    }
	
	  public function setJustificacionRetrasoESE($justificacionRetrasoESE){
        $this->justificacionRetrasoESE = $justificacionRetrasoESE;
    }

    public function getJustificacionRetrasoESE() {
        return $this->justificacionRetrasoESE;
    }

    public function setJustificacionRetrasoINV($justificacionRetrasoINV){
        $this->justificacionRetrasoINV = $justificacionRetrasoINV;
    }

    public function getJustificacionRetrasoINV() {
        return $this->justificacionRetrasoINV;
    }

    public function setFecha_Entregado_INV($Fecha_Entregado_INV)
    {
        $this->Fecha_Entregado_INV = $Fecha_Entregado_INV;
    }

    public function __construct()
    {
        $this->db = Connection::connectSA();
		$this->dbLogs = Connection::connectLogs();
    }

    public function getCandidato()
    {
        return $this->candidato;
    }

    public function setCandidato($candidato)
    {
        $this->candidato = $candidato;
    }

    public function getFecha_solicitud()
    {
        return $this->fecha_solicitud;
    }

    public function setFecha_solicitud($fecha_solicitud)
    {
        $this->fecha_solicitud = $fecha_solicitud;
    }

    public function getFecha_aplicacion()
    {
        return $this->fecha_aplicacion;
    }

    public function setFecha_aplicacion($fecha_aplicacion)
    {
        $this->fecha_aplicacion = $fecha_aplicacion;
    }

    public function getFecha_entregado()
    {
        return $this->fecha_entregado;
    }

    public function setFecha_entregado($fecha_entregado)
    {
        $this->fecha_entregado = $fecha_entregado;
    }

    public function getEjecutivo()
    {
        return $this->Ejecutivo;
    }

    public function setEjecutivo($Ejecutivo)
    {
        $this->Ejecutivo = $Ejecutivo;
    }

    public function getLogistica()
    {
        return $this->Logistica;
    }

    public function setLogistica($Logistica)
    {
        $this->Logistica = $Logistica;
    }

    public function getTipo_Investigacion()
    {
        return $this->Tipo_Investigacion;
    }

    public function setTipo_Investigacion($Tipo_Investigacion)
    {
        $this->Tipo_Investigacion = $Tipo_Investigacion;
    }

    public function getServicio_Solicitado()
    {
        return $this->Servicio_Solicitado;
    }

    public function setServicio_Solicitado($Servicio_Solicitado)
    {
        $this->Servicio_Solicitado = $Servicio_Solicitado;
    }

    public function getFase()
    {
        return $this->Fase;
    }

    public function setFase($Fase)
    {
        $this->Fase = $Fase;
    }

    public function getCiudad()
    {
        return $this->Ciudad;
    }

    public function setCiudad($Ciudad)
    {
        $this->Ciudad = $Ciudad;
    }

    public function getEstado()
    {
        return $this->Estado;
    }

    public function setEstado($Estado)
    {
        $this->Estado = $Estado;
    }

    public function getContacto()
    {
        return $this->Contacto;
    }

    public function setContacto($Contacto)
    {
        $this->Contacto = $Contacto;
    }

    public function getRazon()
    {
        return $this->Razon;
    }

    public function setRazon($Razon)
    {
        $this->Razon = $Razon;
    }

    public function getPuesto()
    {
        return $this->Puesto;
    }

    public function setPuesto($Puesto)
    {
        $this->Puesto = $Puesto;
    }

    public function getCliente()
    {
        return $this->Cliente;
    }

    public function setCliente($Cliente)
    {
        $this->Cliente = $Cliente;
    }

    public function getNombre_Cliente()
    {
        return $this->Nombre_Cliente;
    }

    public function setNombre_Cliente($Nombre_Cliente)
    {
        $this->Nombre_Cliente = $Nombre_Cliente;
    }

    public function getCC_Cliente()
    {
        return $this->CC_Cliente;
    }

    public function setCC_Cliente($CC_Cliente)
    {
        $this->CC_Cliente = $CC_Cliente;
    }

    public function getEnlace_Drive()
    {
        return $this->Enlace_Drive;
    }

    public function setEnlace_Drive($Enlace_Drive)
    {
        $this->Enlace_Drive = $Enlace_Drive;
    }

    public function getComentario_Escolaridad()
    {
        return $this->Comentario_Escolaridad;
    }

    public function setComentario_Escolaridad($Comentario_Escolaridad)
    {
        $this->Comentario_Escolaridad = $Comentario_Escolaridad;
    }

    public function getComentario_Documentos()
    {
        return $this->Comentario_Documentos;
    }

    public function setComentario_Documentos($Comentario_Documentos)
    {
        $this->Comentario_Documentos = $Comentario_Documentos;
    }

    public function getComentario_Economia()
    {
        return $this->Comentario_Economia;
    }

    public function setComentario_Economia($Comentario_Economia)
    {
        $this->Comentario_Economia = $Comentario_Economia;
    }

    public function getComentario_Cliente()
    {
        return $this->Comentario_Cliente;
    }

    public function setComentario_Cliente($Comentario_Cliente)
    {
        $this->Comentario_Cliente = $Comentario_Cliente;
    }

    public function getComentario_Cancelado()
    {
        return $this->Comentario_Cancelado;
    }

    public function setComentario_Cancelado($Comentario_Cancelado)
    {
        $this->Comentario_Cancelado = $Comentario_Cancelado;
    }

    public function getComentario_Cohabitan()
    {
        return $this->Comentario_Cohabitan;
    }

    public function setComentario_Cohabitan($Comentario_Cohabitan)
    {
        $this->Comentario_Cohabitan = $Comentario_Cohabitan;
    }

    public function getComentario_Vivienda()
    {
        return $this->Comentario_Vivienda;
    }

    public function setComentario_Vivienda($Comentario_Vivienda)
    {
        $this->Comentario_Vivienda = $Comentario_Vivienda;
    }

    public function getComentario_Finalizacion()
    {
        return $this->Comentario_Finalizacion;
    }

    public function setComentario_Finalizacion($Comentario_Finalizacion)
    {
        $this->Comentario_Finalizacion = $Comentario_Finalizacion;
    }

    public function getFactura()
    {
        return $this->Factura;
    }

    public function setFactura($Factura)
    {
        $this->Factura = $Factura;
    }

    public function getFoto()
    {
        return $this->Foto;
    }

    public function setFoto($Foto)
    {
        $this->Foto = $Foto;
    }

    public function getPlaza_Cliente()
    {
        return $this->Plaza_Cliente;
    }

    public function setPlaza_Cliente($Plaza_Cliente)
    {
        $this->Plaza_Cliente = $Plaza_Cliente;
    }

    public function getNivel()
    {
        return $this->Nivel;
    }

    public function setNivel($Nivel)
    {
        $this->Nivel = $Nivel;
    }

    public function getID_Busqueda_RAL()
    {
        return $this->ID_Busqueda_RAL;
    }

    public function setID_Busqueda_RAL($ID_Busqueda_RAL)
    {
        $this->ID_Busqueda_RAL = $ID_Busqueda_RAL;
    }

    public function getINFONAVIT()
    {
        return $this->INFONAVIT;
    }

    public function setINFONAVIT($INFONAVIT)
    {
        $this->INFONAVIT = $INFONAVIT;
    }

    public function getReactivado()
    {
        return $this->Reactivado;
    }

    public function setReactivado($Reactivado)
    {
        $this->Reactivado = $Reactivado;
    }

    public function getIL()
    {
        return $this->IL;
    }

    public function setIL($IL)
    {
        $this->IL = $IL;
    }

    public function getESE()
    {
        return $this->ESE;
    }

    public function setESE($ESE)
    {
        $this->ESE = $ESE;
    }

    public function getA_RAL()
    {
        return $this->A_RAL;
    }

    public function setA_RAL($A_RAL)
    {
        $this->A_RAL = $A_RAL;
    }

    public function getContactado()
    {
        return $this->Contactado;
    }

    public function setContactado($Contactado)
    {
        $this->Contactado = $Contactado;
    }

    public function getFecha_Contactado()
    {
        return $this->Fecha_Contactado;
    }

    public function setFecha_Contactado($Fecha_Contactado)
    {
        $this->Fecha_Contactado = $Fecha_Contactado;
    }

    public function getFecha_Pausado_RAL()
    {
        return $this->Fecha_Pausado_RAL;
    }

    public function setFecha_Pausado_RAL($Fecha_Pausado_RAL)
    {
        $this->Fecha_Pausado_RAL = $Fecha_Pausado_RAL;
    }

    public function getFecha_Pausado_IL()
    {
        return $this->Fecha_Pausado_IL;
    }

    public function setFecha_Pausado_IL($Fecha_Pausado_IL)
    {
        $this->Fecha_Pausado_IL = $Fecha_Pausado_IL;
    }

    public function getFecha_Pausado_ESE()
    {
        return $this->Fecha_Pausado_ESE;
    }

    public function setFecha_Pausado_ESE($Fecha_Pausado_ESE)
    {
        $this->Fecha_Pausado_ESE = $Fecha_Pausado_ESE;
    }

    public function getFecha_Reanudado_IL()
    {
        return $this->Fecha_Reanudado_IL;
    }

    public function setFecha_Reanudado_IL($Fecha_Reanudado_IL)
    {
        $this->Fecha_Reanudado_IL = $Fecha_Reanudado_IL;
    }

    public function getFecha_Reanudado_ESE()
    {
        return $this->Fecha_Reanudado_ESE;
    }

    public function setFecha_Reanudado_ESE($Fecha_Reanudado_ESE)
    {
        $this->Fecha_Reanudado_ESE = $Fecha_Reanudado_ESE;
    }

    public function getComentario_Pausa()
    {
        return $this->Comentario_Pausa;
    }

    public function setComentario_Pausa($Comentario_Pausa)
    {
        $this->Comentario_Pausa = $Comentario_Pausa;
    }

    // ===[19 de mayo 2023 estudios]===
    public function getReplicado()
    {
        return $this->replicado;
    }

    public function setReplicado($replicado)
    {
        $this->replicado = $replicado;
    }
    // ===[19 de mayo 2023 estudios fin ]===

    public function getEjecutivo_modificacion()
    {
        return $this->Ejecutivo_modificacion;
    }

    public function setEjecutivo_modificacion($Ejecutivo_modificacion)
    {
        $this->Ejecutivo_modificacion = $Ejecutivo_modificacion;
    }

    public function getGestor_modificacion()
    {
        return $this->Gestor_modificacion;
    }

    public function setGestor_modificacion($Gestor_modificacion)
    {
        $this->Gestor_modificacion = $Gestor_modificacion;
    }
    public function setEmpresa($empresa)
    {
        $this->empresa = $empresa;
    }

    public function getEmpresa()
    {
        return $this->empresa;
    }
	
	    public function setPermiso_Finalizacion($permiso_finalizacion)
    {
        $this->permiso_finalizacion = $permiso_finalizacion;
    }

    public function getPermiso_Finalizacion()
    {
        return $this->permiso_finalizacion;
    }

	public function getTipo_homeoffice(){
		return $this->tipo_homeoffice;
	}

	public function setTipo_homeoffice($tipo_homeoffice){
		$this->tipo_homeoffice = $tipo_homeoffice;
	}
	
	public function getNotificado()
    {
        return $this->notificado;
    }

    public function setNotificado($notificado)
    {
        $this->notificado = $notificado;
    }

    public function getReagenda_cita(){
		return $this->reagenda_cita;
	}

	public function setReagenda_cita($reagenda_cita){
		$this->reagenda_cita = $reagenda_cita;
	}
	
    public function getFecha_Entregado_ESE(){
		return $this->Fecha_Entregado_ESE;
	}

	public function setFecha_Entregado_ESE($Fecha_Entregado_ESE){
		$this->Fecha_Entregado_ESE = $Fecha_Entregado_ESE;
	}

    public function getID_Document()
    {
        return $this->ID_Document;
    }

    public function setID_Document($ID_Document)
    {
        $this->ID_Document = $ID_Document;
    }

    public function getID_BC()
    {
        return $this->ID_BC;
    }

    public function setID_BC($ID_BC)
    {
        $this->ID_BC = $ID_BC;
    }
	
	
	
    public function getCreado_cliente()
    {
        return $this->creado_cliente;
    }

    public function setCreado_cliente($creado_cliente)
    {
        $this->creado_cliente = $creado_cliente;
    }

	public function getCandidato_Origen(){
		return $this->Candidato_Origen;
	}

	public function setCandidato_Origen($Candidato_Origen){
		$this->Candidato_Origen = $Candidato_Origen;
	}
	
	public function getAvances(){
		return $this->Avances;
	}

	public function setAvances($Avances){
		$this->Avances = $Avances;
	}
	
   public function getVideollamada(){
		return $this->videollamada;
	}

	public function setVideollamada($videollamada){
		$this->videollamada = $videollamada;
	}

	public function getDocumentos(){
		return $this->documentos;
	}

	public function setDocumentos($documentos){
		$this->documentos = $documentos;
	}
	
	public function getUsuario_Finalizo_ESE(){
		return $this->Usuario_Finalizo_ESE;
	}

	public function setUsuario_Finalizo_ESE($Usuario_Finalizo_ESE){
		$this->Usuario_Finalizo_ESE = $Usuario_Finalizo_ESE;
	}

	public function getUsuario_Finalizo_INV(){
		return $this->Usuario_Finalizo_INV;
	}

	public function setUsuario_Finalizo_INV($Usuario_Finalizo_INV){
		$this->Usuario_Finalizo_INV = $Usuario_Finalizo_INV;
	}
	
	public function getFecha_Subida_BC()
    {
        return $this->Fecha_Subida_BC;
    }

    public function setFecha_Subida_BC($Fecha_Subida_BC)
    {
        $this->Fecha_Subida_BC = $Fecha_Subida_BC;
    }

		public function getQuien_agendo(){
		return $this->Quien_agendo;
	}

	public function setQuien_agendo($Quien_agendo){
		$this->Quien_agendo = $Quien_agendo;
	}
	
		public function getHora_registro_agenda(){
		return $this->Hora_registro_agenda;
	}

	public function setHora_registro_agenda($Hora_registro_agenda){
		$this->Hora_registro_agenda = $Hora_registro_agenda;
	}
	
	public function getLogistica_origen(){
		return $this->logistica_origen;
	}

	public function setLogistica_origen($logistica_origen){
		$this->logistica_origen = $logistica_origen;
	}
	
	public function getEntrevistador(){
		return $this->entrevistador;
	}

	public function setEntrevistador($entrevistador){
		$this->entrevistador = $entrevistador;
	}
	
	public function getFechaActualSQL() {
		return date('Y-m-d H:i:s');
	}
	
    public function getMax()
    {
        $stmt = $this->db->prepare(
            "SELECT ISNULL(MAX(Candidato), 0) AS Candidato FROM rh_Candidatos"
        );
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->Candidato;
    }
	
	public function getLink_meet(){
		return $this->link_meet;
	}

	public function setLink_meet($link_meet){
		$this->link_meet = $link_meet;
	}
	
	public function getPrecio_Visita(){
		return $this->Precio_Visita;
	}

	public function setPrecio_Visita($Precio_Visita){
		$this->Precio_Visita = $Precio_Visita;
	}
	
	public function getUsername(){
		return $this->username;
	}

	public function setUsername($username){
		$this->username = $username;
	}
	
	public function setKeyCalendar($KeyCalendar)
    {
        $this->Key_Calendar = $KeyCalendar;
    }
    
    public function getKeyCalendar()
    {
        return $this->Key_Calendar;
    }
	public function setTipoUnidad(string $TipoUnidad){
        $this->Tipo_Unidad = $TipoUnidad;
    }

    public function getTipoUnidad() {
        return $this->Tipo_Unidad;
    }


    public function create()
    {
        $result = false;

        $Candidato = $this->getMax() + 1;
        $Fecha = $this->getFecha_solicitud();
        $Puesto = $this->getPuesto();
        $Ciudad = $this->getCiudad();
        $Ejecutivo = $this->getEjecutivo();
        $Razon = $this->getRazon();
        $Estado = $this->getEstado();
        $Servicio_Solicitado = $this->getServicio_Solicitado();
        $Fase = $this->getFase();
        $Cliente = $this->getCliente();
        $Nombre_Cliente = $this->getNombre_Cliente();
        $Comentario_Cliente = $this->getComentario_Cliente();
        $CC_Cliente = $this->getCC_Cliente();
        $Plaza_Cliente = $this->getPlaza_Cliente();
        $Nivel = $this->getNivel();
        // ===[19 de mayo 2023 estudios]===
        $Replicado = $this->getReplicado();
		 $creado_cliente = $this->getCreado_cliente();
		 $videollamada = $this->getVideollamada();
		 $documentos = $this->getDocumentos();
        $tipo_HomeOffice = $this->getTipo_homeoffice() != NULL? $this->getTipo_homeoffice(): 0;
        $tipoUnidad = $this->getTipoUnidad();
        $requiereEntorno = $this->getRequiereEntorno();



        $stmt = $this->db->prepare("INSERT INTO rh_Candidatos(Candidato, Fecha, Puesto, Ciudad, Ejecutivo, Razon, Estado, Servicio_Solicitado, Servicio, Cliente, Nombre_Cliente, Viatico, Foto, Comentario_Cliente, CC_Cliente, Plaza_Cliente, Factura, Nivel, Contactado,replicado,creado_cliente,videollamada,documentos,tipo_HomeOffice, Tipo_Unidad, Requiere_Entorno) VALUES (:Candidato, :Fecha, :Puesto, :Ciudad, :Ejecutivo, :Razon, :Estado, :Servicio_Solicitado, :Fase, :Cliente, :Nombre_Cliente, 0, 0, :Comentario_Cliente, :CC_Cliente, :Plaza_Cliente, '', :Nivel, 2,:Replicado,:creado_cliente,:Videollamada,:Documentos,:tipo_HomeOffice, :tipoUnidad, :requiereEntorno)");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Fecha", $Fecha, PDO::PARAM_STR);
        $stmt->bindParam(":Puesto", $Puesto, PDO::PARAM_INT);
        $stmt->bindParam(":Ciudad", $Ciudad, PDO::PARAM_STR);
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->bindParam(":Razon", $Razon, PDO::PARAM_STR);
        $stmt->bindParam(":Estado", $Estado, PDO::PARAM_INT);
        $stmt->bindParam(":Servicio_Solicitado", $Servicio_Solicitado, PDO::PARAM_INT);
        $stmt->bindParam(":Fase", $Fase, PDO::PARAM_INT);
        $stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);
        $stmt->bindParam(":Nombre_Cliente", $Nombre_Cliente, PDO::PARAM_INT);
        $stmt->bindParam(":Comentario_Cliente", $Comentario_Cliente, PDO::PARAM_STR);
        $stmt->bindParam(":CC_Cliente", $CC_Cliente, PDO::PARAM_STR);
        $stmt->bindParam(":Plaza_Cliente", $Plaza_Cliente, PDO::PARAM_STR);
        $stmt->bindParam(":Nivel", $Nivel, PDO::PARAM_INT);
        $stmt->bindParam(":Replicado", $Replicado, PDO::PARAM_INT);
		$stmt->bindParam(":creado_cliente", $creado_cliente, PDO::PARAM_INT);
		$stmt->bindParam(":Videollamada", $videollamada, PDO::PARAM_INT);
		$stmt->bindParam(":Documentos", $documentos, PDO::PARAM_INT);
        $stmt->bindParam(":tipo_HomeOffice", $tipo_HomeOffice, PDO::PARAM_INT);
        $stmt->bindParam(":tipoUnidad", $tipoUnidad, PDO::PARAM_STR);
        $stmt->bindParam(":requiereEntorno", $requiereEntorno, PDO::PARAM_INT);

        // ===[19 de mayo 2023 estudios fin ]===
        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
            $this->setCandidato($Candidato);
        }
        return $result;
    }

	public function updatePuntajeCandidatos($puntajehistorico)
	{
        $result = false;
        $Candidato = $this->getCandidato();
        $stmt = $this->db->prepare("UPDATE Puntaje_Candidatos SET ID_Puntaje_Historico=:ID_PUNTAJE WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":ID_PUNTAJE", $puntajehistorico, PDO::PARAM_INT);

        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
            $this->setCandidato($this->db->lastInsertId());
        }
        return $result;
    }

    public function getServiciosDeHoy()
    {
    /*    $stmt = $this->db->prepare("SELECT Folio=RC.Candidato
        ,[Solicitud]=RC.Fecha
        ,Estado =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Estado))
        ,[Estatus] = CASE WHEN RC.Servicio=298 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Ral en Proceso' WHEN (RC.Servicio=299 OR RC.Servicio=231) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Investigación en Proceso' WHEN (RC.Servicio=300 OR RC.Servicio=230) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita en Proceso' WHEN RC.Servicio=310 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Validación de Licencia en Proceso' WHEN RC.Servicio=324 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita Presencial en Proceso' WHEN RC.Servicio=328 AND RC.Estado=250 OR RC.Estado=251 THEN 'Análisis de RAL en Proceso' WHEN RC.Estado=252 THEN 'Finalizado' WHEN RC.Estado=254 THEN 'Facturado' WHEN RC.Estado=258 THEN 'Cancelado' WHEN RC.Estado=249 THEN 'Pausado' WHEN RC.Servicio=291 AND RC.Estado=250 OR RC.Estado=251 THEN 'RAL Consultado' ELSE '' END
        ,VLF = (SELECT TOP 1 CASE WHEN Candidato IS NOT NULL THEN 'VLF + ' ELSE '' END FROM Validacion_Licencia_Federal lic WHERE lic.Candidato=RC.Candidato)
        ,ID_Cliente = RC.Cliente
        ,Cliente= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT UPPER(AE.Nombre_Cliente) FROM [rh_Ventas_Alta] AE WHERE AE.Cliente=RC.Cliente) END
        ,Fase = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
		,A_RAL = CASE WHEN A_RAL>0 THEN 'ARAL' ELSE '' END
        ,Nombre_Candidato=TRANSLATE(UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')
        ,[Aplicacion] = RC.Fecha_Aplicacion
        ,[Entrega]=RC.Fecha_Entregado
        ,[Ejecutivo] = UPPER(RC.Ejecutivo)
        ,[HO] = RC.Gestor
        ,[Dias] = CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, GETDATE()) WHEN RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, RC.Fecha_Entregado) ELSE '-1' END
        ,[Tiempo_IL] = CASE WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_INV IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_INV) ELSE '0' END
        ,[Tiempo_ESE] = CASE WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_ESE IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_ESE) ELSE '0' END
        ,[Tiempo] = CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado) ELSE '0' END
        ,[Fecha] = RC.Fecha
        ,[Centro_C] = (SELECT Centro_Costos FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente)
        ,[Puesto] = RC.Puesto
        ,[Empresa] = (SELECT Nombre_Empresa FROM rh_Ventas_Empresas WHERE Empresa=(SELECT Empresa FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente))  
        ,[Repetidos] = (SELECT COUNT(rh_Candidatos_Datos.Candidato) FROM rh_Candidatos_Datos left join rh_Candidatos on rh_Candidatos_Datos.Candidato = rh_Candidatos.Candidato WHERE ((rh_Candidatos_Datos.Nombres=CD.Nombres and rh_Candidatos_Datos.Apellido_Paterno=CD.Apellido_Paterno and rh_Candidatos_Datos.Apellido_Materno=CD.Apellido_Materno) OR (rh_Candidatos_Datos.CURP=CD.CURP and rh_Candidatos_Datos.CURP<>'')) and rh_Candidatos.Ejecutivo<>'MIGUELCASANOVA')
        ,[Solicita] = (SELECT Nombre FROM rh_Candidatos_Personas_Solicitan WHERE ID=RC.Nombre_Cliente)
        ,[CC_Cliente] = RC.CC_Cliente
        ,[Razon] = RC.Razon
        ,[Factura] = RC.Factura
        ,[Plaza_Cliente]=RC.Plaza_Cliente
        ,[Servicio_Solicitado] = (SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio_Solicitado)
        ,[Ciudad]=(SELECT Municipio FROM rh_Candidatos_Ubicacion WHERE Candidato=RC.Candidato)
        ,[Estado_MX]=(SELECT Descripcion FROM General_Estados WHERE Estado=(SELECT Estado FROM rh_Candidatos_Ubicacion WHERE Candidato=RC.Candidato))
        ,[Solicitud_De] = RC.Solicitud_De
        ,[Viabilidad] = (select CONVERT(varchar(1), Viable) from rh_Candidatos_Obs_Generales where Candidato=Rc.Candidato)
        ,[Progreso] = (SELECT (Datos_Generales+Datos_Adicionales+Documentos+salud+Sociales+Ubicacion+Estructura+Ref_Vecinal+Obs_Generales) as Total from Progreso_Gestor WHERE Candidato=RC.Candidato)
        ,Comentario_Cliente
        ,Comentario_Cancelado
        ,ISNULL(Comentario_Finalizado, '') AS Comentario_Finalizado
        ,RC.Reactivado
    FROM rh_Candidatos RC
        INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato LEFT JOIN [rh_Candidatos_Facturas] RF ON RC.Factura=rf.Folio_Factura
         WHERE (rc.Ejecutivo<>'miguelcasanova' and RC.Cliente<>0 and RC.Estado<>257 and RC.Estado<>258 OR Fecha >=CONVERT (date, GETDATE())) AND (RC.Estado=250 OR RC.Estado=252 OR RC.Estado=251)
        ORDER BY Estatus DESC, Folio DESC");*/
		$procedure = "sp_ServiciosDeHoy";

        $stmt = $this->db->prepare("{CALL $procedure }");
		
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosUltimos30($id_encuesta)
    {/*
        $stmt = $this->db->prepare("SELECT RC.Fecha, RC.Fecha_Entregado_INV , Folio=RC.Candidato
        ,[Solicitud]=RC.Fecha
        ,RC.Estado
        ,[Estatus] = CASE WHEN RC.Servicio=298 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Ral en Proceso' WHEN (RC.Servicio=299 OR RC.Servicio=231) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Investigación en Proceso' WHEN (RC.Servicio=300 OR RC.Servicio=230) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita en Proceso' WHEN RC.Servicio=310 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Validación de Licencia en Proceso' WHEN RC.Servicio=324 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita Presencial en Proceso' WHEN RC.Servicio=328 AND RC.Estado=250 OR RC.Estado=251 THEN 'Análisis de RAL en Proceso' WHEN RC.Estado=252 THEN 'Finalizado' WHEN RC.Estado=254 THEN 'Facturado' WHEN RC.Estado=258 THEN 'Cancelado' WHEN RC.Estado=249 THEN 'Pausado' WHEN RC.Servicio=291 AND RC.Estado=250 OR RC.Estado=251 THEN 'RAL Consultado' ELSE '' END
        ,VLF = (SELECT TOP 1 CASE WHEN Candidato IS NOT NULL THEN 'VLF + ' ELSE '' END FROM Validacion_Licencia_Federal lic WHERE lic.Candidato=RC.Candidato)
        ,[Empresa] = (SELECT Nombre_Empresa FROM rh_Ventas_Empresas WHERE Empresa=(SELECT Empresa FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente))
        ,Cliente= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT AE.Nombre_Cliente FROM [rh_Ventas_Alta] AE WHERE AE.Cliente=RC.Cliente) END
        ,Fase = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
		,A_RAL = CASE WHEN A_RAL>0 THEN 'ARAL' ELSE '' END
        ,RC.Servicio
        ,Nombre_Candidato=TRANSLATE(UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')
        ,[Aplicacion] = RC.Fecha_Aplicacion
        ,[Fecha_Entregado]=RC.Fecha_Entregado
        ,[Ejecutivo] = UPPER(RC.Ejecutivo)
        ,[HO] = RC.Gestor
        ,[Dias] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, GETDATE()) WHEN RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, RC.Fecha_Entregado) ELSE '-1' END ELSE  '0' END
        ,[Tiempo_IL] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN CASE WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_INV IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_INV) ELSE '0' END ELSE  '0.0' END
        ,[Tiempo_ESE] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN CASE WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_ESE IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_ESE) ELSE '0' END ELSE  '0.0' END
        ,[Tiempo] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado) ELSE '0' END ELSE  '0.0' END
        ,[Viatico] = RC.Viatico
        ,[Solicitud_De] = RC.Solicitud_De
        ,[Progreso] = (SELECT (Datos_Generales+Datos_Adicionales+Documentos+salud+Sociales+Ubicacion+Estructura+Ref_Vecinal+Obs_Generales) as Total from Progreso_Gestor WHERE Candidato=RC.Candidato)
        ,[Servicio_Solicitado] =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Servicio_Solicitado))
        ,[Repetidos] = (SELECT COUNT(rh_Candidatos_Datos.Candidato) FROM rh_Candidatos_Datos left join rh_Candidatos on rh_Candidatos_Datos.Candidato = rh_Candidatos.Candidato WHERE ((rh_Candidatos_Datos.Nombres COLLATE Latin1_general_CI_AI =CD.Nombres COLLATE Latin1_general_CI_AI and rh_Candidatos_Datos.Apellido_Paterno COLLATE Latin1_general_CI_AI =CD.Apellido_Paterno COLLATE Latin1_general_CI_AI and rh_Candidatos_Datos.Apellido_Materno COLLATE Latin1_general_CI_AI =CD.Apellido_Materno COLLATE Latin1_general_CI_AI)) and rh_Candidatos.Ejecutivo<>'MIGUELCASANOVA') 
        ,RC.Factura
        ,Enlace_Drive
        ,[Centro_C] = (SELECT Centro_Costos FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente)
        ,RC.Razon
        ,[Solicita] = (SELECT Nombre FROM rh_Candidatos_Personas_Solicitan WHERE ID=RC.Nombre_Cliente)
		,ob.Viable
    FROM rh_Candidatos RC
        INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato 
		LEFT JOIN rh_Candidatos_Obs_Generales ob ON RC.Candidato=ob.Candidato
         WHERE rc.Ejecutivo<>'miguelcasanova' AND Fecha >= DATEADD(DAY, -15, GETDATE())
        ORDER BY Fecha DESC");*/
		$procedure = "sp_Candidatos_Servicios_Ultimos";

        // $stmt = $this->db->prepare("{CALL $procedure }");
		$stmt = $this->db->prepare("{CALL $procedure(?)}");
		$stmt->bindParam(1, $id_encuesta, PDO::PARAM_INT);
		
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }


    public function getServiciosPorEjecutivo($id_encuesta)
    {
        $Ejecutivo = $this->getEjecutivo();
     /*   $stmt = $this->db->prepare("
		SELECT  RC.Fecha,RC.Fecha_Entregado_INV ,Folio=RC.Candidato
        ,[Solicitud]=RC.Fecha
        ,RC.Estado
        ,[Estatus] = CASE WHEN RC.Servicio=298 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Ral en Proceso' WHEN (RC.Servicio=299 OR RC.Servicio=231) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Investigación en Proceso' WHEN (RC.Servicio=300 OR RC.Servicio=230) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita en Proceso' WHEN RC.Servicio=310 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Validación de Licencia en Proceso' WHEN RC.Servicio=324 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita Presencial en Proceso' WHEN RC.Servicio=328 AND RC.Estado=250 OR RC.Estado=251 THEN 'Análisis de RAL en Proceso' WHEN RC.Estado=252 THEN 'Finalizado' WHEN RC.Estado=254 THEN 'Facturado' WHEN RC.Estado=258 THEN 'Cancelado' WHEN RC.Estado=249 THEN 'Pausado' WHEN RC.Servicio=291 AND RC.Estado=250 OR RC.Estado=251 THEN 'RAL Consultado' ELSE '' END
        ,VLF = (SELECT TOP 1 CASE WHEN Candidato IS NOT NULL THEN 'VLF + ' ELSE '' END FROM Validacion_Licencia_Federal lic WHERE lic.Candidato=RC.Candidato)
        ,Cliente= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT AE.Nombre_Cliente FROM [rh_Ventas_Alta] AE WHERE AE.Cliente=RC.Cliente) END
		,Empresa= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT RVE.Nombre_Empresa FROM [rh_Ventas_Alta] AE INNER JOIN rh_Ventas_Empresas RVE ON AE.Empresa=RVE.Empresa WHERE AE.Cliente=RC.Cliente) END
        ,Fase = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
		,A_RAL = CASE WHEN A_RAL>0 THEN 'ARAL' ELSE '' END
        ,RC.Servicio
        ,Nombre_Candidato=TRANSLATE(UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')
        ,[Aplicacion] = RC.Fecha_Aplicacion
        ,[Fecha_Entregado]=RC.Fecha_Entregado
        ,[Ejecutivo] = UPPER(RC.Ejecutivo)
        ,[HO] = RC.Gestor
        ,[Dias] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN    CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, GETDATE()) WHEN RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, RC.Fecha_Entregado) ELSE '-1' END   ELSE  '0'   END
       ,[Tiempo_IL] =  CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN   CASE WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN CONCAT(dbo.count_days(RC.Fecha, GETDATE()),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, GETDATE()))%1440/14.4)) WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN CONCAT(dbo.count_days(RC.Fecha, RC.Fecha_Entregado_INV),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, RC.Fecha_Entregado_INV))%1440/14.4)) ELSE '' END  ELSE  '0.0'   END
        ,[Tiempo_ESE] =  CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN   CASE WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN CONCAT(dbo.count_days(RC.Fecha, GETDATE()),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, GETDATE()))%1440/14.4)) WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN CONCAT(dbo.count_days(RC.Fecha, RC.Fecha_Entregado_ESE),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, RC.Fecha_Entregado_ESE))%1440/14.4)) ELSE '' END   ELSE  '0.0'   END
      ,[Tiempo] =  CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN   CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado) ELSE '0' END  ELSE  '0.0'   END
        ,[Viatico] = RC.Viatico
        ,[Solicitud_De] = RC.Solicitud_De
        ,[Progreso] = (SELECT (Datos_Generales+Datos_Adicionales+Documentos+salud+Sociales+Ubicacion+Estructura+Ref_Vecinal+Obs_Generales) as Total from Progreso_Gestor WHERE Candidato=RC.Candidato)
        ,[Servicio_Solicitado] =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Servicio_Solicitado))
        ,[Repetidos] = (SELECT COUNT(rh_Candidatos_Datos.Candidato) FROM rh_Candidatos_Datos left join rh_Candidatos on rh_Candidatos_Datos.Candidato = rh_Candidatos.Candidato WHERE ((rh_Candidatos_Datos.Nombres=CD.Nombres and rh_Candidatos_Datos.Apellido_Paterno=CD.Apellido_Paterno and rh_Candidatos_Datos.Apellido_Materno=CD.Apellido_Materno)) and rh_Candidatos.Ejecutivo<>'MIGUELCASANOVA')
        ,RC.Factura
        ,Enlace_Drive
		,ob.Viable
    FROM rh_Candidatos RC
        INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato 
		LEFT JOIN rh_Candidatos_Obs_Generales ob ON RC.Candidato=ob.Candidato
         WHERE rc.Ejecutivo=:Ejecutivo AND  RC.Estado>=252
        ORDER BY Fecha DESC");
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR); */
		$procedure = "sp_Servicios_x_Ejecutivo";

        //$stmt = $this->db->prepare("{CALL $procedure(?)}");
		$stmt = $this->db->prepare("{CALL $procedure(?, ?)}");
        $stmt->bindParam(1, $Ejecutivo, PDO::PARAM_STR);
        $stmt->bindParam(2, $id_encuesta, PDO::PARAM_INT);
		
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosPorLogistica()
    {
        $Logistica = $this->getLogistica();
    /*    $stmt = $this->db->prepare("SELECT RC.Fecha,RC.Fecha_Entregado_INV , Folio=RC.Candidato
        ,[Solicitud]=RC.Fecha
        ,RC.Estado
        ,[Estatus] = CASE WHEN RC.Servicio=298 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Ral en Proceso' WHEN (RC.Servicio=299 OR RC.Servicio=231) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Investigación en Proceso' WHEN (RC.Servicio=300 OR RC.Servicio=230) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita en Proceso' WHEN RC.Servicio=310 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Validación de Licencia en Proceso' WHEN RC.Servicio=324 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita Presencial en Proceso' WHEN RC.Servicio=328 AND RC.Estado=250 OR RC.Estado=251 THEN 'Análisis de RAL en Proceso' WHEN RC.Estado=252 THEN 'Finalizado' WHEN RC.Estado=254 THEN 'Facturado' WHEN RC.Estado=258 THEN 'Cancelado' WHEN RC.Estado=249 THEN 'Pausado' WHEN RC.Servicio=291 AND RC.Estado=250 OR RC.Estado=251 THEN 'RAL Consultado' ELSE '' END
        ,VLF = (SELECT TOP 1 CASE WHEN Candidato IS NOT NULL THEN 'VLF + ' ELSE '' END FROM Validacion_Licencia_Federal lic WHERE lic.Candidato=RC.Candidato)
        ,Cliente= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT AE.Nombre_Cliente FROM [rh_Ventas_Alta] AE WHERE AE.Cliente=RC.Cliente) END
		,Empresa= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT RVE.Nombre_Empresa FROM [rh_Ventas_Alta] AE INNER JOIN rh_Ventas_Empresas RVE ON AE.Empresa=RVE.Empresa WHERE AE.Cliente=RC.Cliente) END
        ,Fase = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
		,A_RAL = CASE WHEN A_RAL>0 THEN 'ARAL' ELSE '' END
        ,RC.Servicio
        ,Nombre_Candidato=TRANSLATE(UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')
        ,[Aplicacion] = RC.Fecha_Aplicacion
        ,[Fecha_Entregado]=RC.Fecha_Entregado
        ,[Ejecutivo] = UPPER(RC.Ejecutivo)
        ,[HO] = RC.Gestor
        ,[Dias] =  CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN    CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, GETDATE()) WHEN RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, RC.Fecha_Entregado) ELSE '-1' END  ELSE  '0'   END
        ,[Tiempo_IL] =  CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN    CASE WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_INV IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_INV) ELSE '0' END  ELSE  '0.0'   END
        ,[Tiempo_ESE] =  CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN    CASE WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_ESE IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_ESE) ELSE '0' END  ELSE  '0.0'   END
        ,[Tiempo] =  CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN    CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado) ELSE '0' END  ELSE  '0.0'   END
        ,[Viatico] = RC.Viatico
        ,[Solicitud_De] = RC.Solicitud_De
        ,[Progreso] = (SELECT (Datos_Generales+Datos_Adicionales+Documentos+salud+Sociales+Ubicacion+Estructura+Ref_Vecinal+Obs_Generales) as Total from Progreso_Gestor WHERE Candidato=RC.Candidato)
        ,[Servicio_Solicitado] =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Servicio_Solicitado))
        ,[Repetidos] = (SELECT COUNT(rh_Candidatos_Datos.Candidato) FROM rh_Candidatos_Datos left join rh_Candidatos on rh_Candidatos_Datos.Candidato = rh_Candidatos.Candidato WHERE ((rh_Candidatos_Datos.Nombres=CD.Nombres and rh_Candidatos_Datos.Apellido_Paterno=CD.Apellido_Paterno and rh_Candidatos_Datos.Apellido_Materno=CD.Apellido_Materno) OR (rh_Candidatos_Datos.CURP=CD.CURP and rh_Candidatos_Datos.CURP<>'')) and rh_Candidatos.Ejecutivo<>'MIGUELCASANOVA')
        ,RC.Factura
        ,Enlace_Drive
        ,ob.Viable
    FROM rh_Candidatos RC
        INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato 
        LEFT JOIN rh_Candidatos_Obs_Generales ob ON RC.Candidato=ob.Candidato
         WHERE rc.Gestor=:Logistica AND RC.Estado>=252
        ORDER BY Fecha DESC");
        $stmt->bindParam(":Logistica", $Logistica, PDO::PARAM_STR);*/
		$procedure = "sp_Servicios_x_Logistica";

        // $stmt = $this->db->prepare("{CALL $procedure(?)}");
		$stmt = $this->db->prepare("{CALL $procedure(?, ?)}");
        $stmt->bindParam(1, $Logistica, PDO::PARAM_STR);
		$stmt->bindParam(2, $id_encuesta, PDO::PARAM_INT);
		
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }
    public function getServiciosPorRangoDeFecha()
    {
        $date1 = $this->getFecha_solicitud();
        $date2 = $this->getFecha_entregado();

        $stmt = $this->db->prepare("SELECT Folio=RC.Candidato
        ,[Solicitud]=RC.Fecha
        ,Estado =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Estado))
        ,[Estatus] = CASE WHEN RC.Servicio=298 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Ral en Proceso' WHEN (RC.Servicio=299 OR RC.Servicio=231) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Investigación en Proceso' WHEN (RC.Servicio=300 OR RC.Servicio=230) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita en Proceso' WHEN RC.Servicio=310 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Validación de Licencia en Proceso' WHEN RC.Servicio=324 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita Presencial en Proceso' WHEN RC.Servicio=328 AND RC.Estado=250 OR RC.Estado=251 THEN 'Análisis de RAL en Proceso' WHEN RC.Estado=252 THEN 'Finalizado' WHEN RC.Estado=254 THEN 'Facturado' WHEN RC.Estado=258 THEN 'Cancelado' WHEN RC.Estado=249 THEN 'Pausado' WHEN RC.Servicio=291 AND RC.Estado=250 OR RC.Estado=251 THEN 'RAL Consultado' ELSE '' END
        ,VLF = (SELECT TOP 1 CASE WHEN Candidato IS NOT NULL THEN 'VLF + ' ELSE '' END FROM Validacion_Licencia_Federal lic WHERE lic.Candidato=RC.Candidato)
        ,ID_Cliente = RC.Cliente
        ,Cliente= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT UPPER(AE.Nombre_Cliente) FROM [rh_Ventas_Alta] AE WHERE AE.Cliente=RC.Cliente) END
        ,Fase = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
		,A_RAL = CASE WHEN A_RAL>0 THEN 'ARAL' ELSE '' END
        ,Nombre_Candidato=TRANSLATE(UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')
        ,[Aplicacion] = RC.Fecha_Aplicacion
        ,[Entrega]=RC.Fecha_Entregado
        ,[Ejecutivo] = UPPER(RC.Ejecutivo)
        ,[Fecha] = RC.Fecha
        ,[Centro_C] = (SELECT Centro_Costos FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente)
        ,[Puesto] = RC.Puesto
        ,[Empresa] = (SELECT Nombre_Empresa FROM rh_Ventas_Empresas WHERE Empresa=(SELECT Empresa FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente))  
        ,[Repetidos] = (SELECT COUNT(rh_Candidatos_Datos.Candidato) FROM rh_Candidatos_Datos left join rh_Candidatos on rh_Candidatos_Datos.Candidato = rh_Candidatos.Candidato WHERE ((rh_Candidatos_Datos.Nombres=CD.Nombres and rh_Candidatos_Datos.Apellido_Paterno=CD.Apellido_Paterno and rh_Candidatos_Datos.Apellido_Materno=CD.Apellido_Materno)) and rh_Candidatos.Ejecutivo<>'MIGUELCASANOVA')
        ,[Solicita] = (SELECT Nombre FROM rh_Candidatos_Personas_Solicitan WHERE ID=RC.Nombre_Cliente)
        ,[CC_Cliente] = RC.CC_Cliente
        ,[Razon] = RC.Razon
        ,[Factura] = RC.Factura
        ,[Plaza_Cliente]=RC.Plaza_Cliente
        ,[Servicio_Solicitado] = (SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio_Solicitado)
        ,[Ciudad]=(SELECT Municipio FROM rh_Candidatos_Ubicacion WHERE Candidato=RC.Candidato)
        ,[Estado_MX]=(SELECT Descripcion FROM General_Estados WHERE Estado=(SELECT Estado FROM rh_Candidatos_Ubicacion WHERE Candidato=RC.Candidato))
        ,[Solicitud_De] = RC.Solicitud_De
        ,[Viabilidad] = (select CONVERT(varchar(1), Viable) from rh_Candidatos_Obs_Generales where Candidato=Rc.Candidato)
        ,[Progreso] = (SELECT (Datos_Generales+Datos_Adicionales+Documentos+salud+Sociales+Ubicacion+Estructura+Ref_Vecinal+Obs_Generales) as Total from Progreso_Gestor WHERE Candidato=RC.Candidato)
        ,RC.Reactivado
    FROM rh_Candidatos RC
        INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato LEFT JOIN [rh_Candidatos_Facturas] RF ON RC.Factura=rf.Folio_Factura
         WHERE rc.Ejecutivo<>'miguelcasanova' and RC.Cliente<>0 and RC.Estado<>257 and RC.Estado<>258 AND CONVERT(DATE,Fecha) BETWEEN :date1 AND :date2
        ORDER BY Estatus DESC, RC.Candidato DESC");
        $stmt->bindParam(":date1", $date1, PDO::PARAM_STR);
        $stmt->bindParam(":date2", $date2, PDO::PARAM_STR);
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosHoyConCancelados()
    {
        $date1 = $this->getFecha_solicitud();
        $date2 = $this->getFecha_entregado();

        $stmt = $this->db->prepare("SELECT Creado, Folio=RC.Candidato
        ,[Solicitud]=RC.Fecha
        ,RC.Estado
        ,[Estatus] = CASE WHEN RC.Servicio=298 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Ral en Proceso' WHEN (RC.Servicio=299 OR RC.Servicio=231) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Investigación en Proceso' WHEN (RC.Servicio=300 OR RC.Servicio=230) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita en Proceso' WHEN RC.Servicio=310 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Validación de Licencia en Proceso' WHEN RC.Servicio=324 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita Presencial en Proceso' WHEN RC.Servicio=328 AND RC.Estado=250 OR RC.Estado=251 THEN 'Análisis de RAL en Proceso' WHEN RC.Estado=252 THEN 'Finalizado' WHEN RC.Estado=254 THEN 'Facturado' WHEN RC.Estado=258 THEN 'Cancelado' WHEN RC.Estado=249 THEN 'Pausado' WHEN RC.Servicio=291 AND RC.Estado=250 OR RC.Estado=251 THEN 'RAL Consultado' ELSE '' END
        ,VLF = (SELECT TOP 1 CASE WHEN Candidato IS NOT NULL THEN 'VLF + ' ELSE '' END FROM Validacion_Licencia_Federal lic WHERE lic.Candidato=RC.Candidato)
        ,[Empresa] = (SELECT Nombre_Empresa FROM rh_Ventas_Empresas WHERE Empresa=(SELECT Empresa FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente))
        ,Cliente= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT AE.Nombre_Cliente FROM [rh_Ventas_Alta] AE WHERE AE.Cliente=RC.Cliente) END
        ,Plaza_Cliente
        ,Fase = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
		,A_RAL = CASE WHEN A_RAL>0 THEN 'ARAL' ELSE '' END
        ,RC.Servicio
        ,Nombre_Candidato=TRANSLATE(UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')
        ,[Puesto] = RC.Puesto
        ,[Aplicacion] = RC.Fecha_Aplicacion
        ,[Fecha_Entregado]=RC.Fecha_Entregado
        ,[Ejecutivo] = UPPER(RC.Ejecutivo)
        ,[HO] = RC.Gestor
        ,[Dias] = CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, GETDATE()) WHEN RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, RC.Fecha_Entregado) ELSE '-1' END
        ,[Tiempo_IL] = CASE WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_INV IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_INV) ELSE '0' END
        ,[Tiempo_ESE] = CASE WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_ESE IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_ESE) ELSE '0' END
        ,[Tiempo] = CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado) ELSE '0' END
        ,[Viatico] = RC.Viatico
        ,[Solicitud_De] = RC.Solicitud_De
        ,[Progreso] = (SELECT (Datos_Generales+Datos_Adicionales+Documentos+salud+Sociales+Ubicacion+Estructura+Ref_Vecinal+Obs_Generales) as Total from Progreso_Gestor WHERE Candidato=RC.Candidato)
        ,[Servicio_Solicitado] =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Servicio_Solicitado))
        ,[Ciudad]=(SELECT Municipio FROM rh_Candidatos_Ubicacion WHERE Candidato=RC.Candidato)
        ,[Estado_MX]=(SELECT Descripcion FROM General_Estados WHERE Estado=(SELECT Estado FROM rh_Candidatos_Ubicacion WHERE Candidato=RC.Candidato))
        ,[Repetidos] = (SELECT COUNT(rh_Candidatos_Datos.Candidato) FROM rh_Candidatos_Datos left join rh_Candidatos on rh_Candidatos_Datos.Candidato = rh_Candidatos.Candidato WHERE ((rh_Candidatos_Datos.Nombres=CD.Nombres and rh_Candidatos_Datos.Apellido_Paterno=CD.Apellido_Paterno and rh_Candidatos_Datos.Apellido_Materno=CD.Apellido_Materno)) and rh_Candidatos.Ejecutivo<>'MIGUELCASANOVA')
        ,RC.Factura
        ,Enlace_Drive
        ,[Centro_C] = (SELECT Centro_Costos FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente)
        ,RC.Razon
        ,[Solicita] = (SELECT Nombre FROM rh_Candidatos_Personas_Solicitan WHERE ID=RC.Nombre_Cliente)
        ,CC_Cliente
        ,Comentario_Cliente
        ,Comentario_Cancelado
        ,ISNULL(Comentario_Finalizado, '') AS Comentario_Finalizado
    FROM rh_Candidatos RC
        INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato 
         WHERE rc.Ejecutivo<>'miguelcasanova' and RC.Cliente<>0 AND CONVERT(DATE,Fecha) >= CONVERT(DATE, GETDATE())
        ORDER BY RC.Fecha DESC");
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosPorRangoDeFechaConCancelados($id_encuesta=1)
    {
        $date1 = $this->getFecha_solicitud();
        $date2 = $this->getFecha_entregado();

     /*   $stmt = $this->db->prepare("WITH CandidatosLimpios AS (
			SELECT
				Candidato,
				UPPER(TRANSLATE(LTRIM(Nombres) + ' ' + LTRIM(Apellido_Paterno) + ' ' + LTRIM(Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')) AS Nombre_Completo
			FROM rh_Candidatos_Datos
		)
		SELECT va.Cliente id_cliente,Creado, RC.Fecha, RC.Fecha_Entregado_INV , Folio=RC.Candidato
        ,[Solicitud]=RC.Fecha
        ,RC.Estado
		,RC.replicado
		,va.Empresa as id_empresa
        ,[Estatus] = CASE WHEN RC.Servicio=298 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Ral en Proceso' WHEN (RC.Servicio=299 OR RC.Servicio=231) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Investigación en Proceso' WHEN (RC.Servicio=300 OR RC.Servicio=230) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita en Proceso' WHEN RC.Servicio=310 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Validación de Licencia en Proceso' WHEN RC.Servicio=324 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita Presencial en Proceso' WHEN RC.Servicio=328 AND RC.Estado=250 OR RC.Estado=251 THEN 'Análisis de RAL en Proceso' WHEN RC.Estado=252 THEN 'Finalizado' WHEN RC.Estado=254 THEN 'Facturado' WHEN RC.Estado=258 THEN 'Cancelado' WHEN RC.Estado=249 THEN 'Pausado' WHEN RC.Servicio=291 AND RC.Estado=250 OR RC.Estado=251 THEN 'RAL Consultado' ELSE '' END
        ,VLF = (SELECT TOP 1 CASE WHEN Candidato IS NOT NULL THEN 'VLF + ' ELSE '' END FROM Validacion_Licencia_Federal lic WHERE lic.Candidato=RC.Candidato)
        ,[Empresa] = (SELECT Nombre_Empresa FROM rh_Ventas_Empresas WHERE Empresa=(SELECT Empresa FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente))
        ,Cliente= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT AE.Nombre_Cliente FROM [rh_Ventas_Alta] AE WHERE AE.Cliente=RC.Cliente) END
        ,Plaza_Cliente
        ,Fase = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
		,A_RAL = CASE WHEN A_RAL>0 THEN 'ARAL' ELSE '' END
        ,RC.Servicio
    	,Nombre_Candidato=TRANSLATE(UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')
		,Puesto
        ,[Aplicacion] = RC.Fecha_Aplicacion
        ,[Fecha_Entregado]=RC.Fecha_Entregado
        ,[Ejecutivo] = UPPER(RC.Ejecutivo)
        ,[HO] = RC.Gestor
        ,[Dias] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN  CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, GETDATE()) WHEN RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, RC.Fecha_Entregado) ELSE '-1' END ELSE  '0' END
        ,[Tiempo_IL] =CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN  CASE WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_INV IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_INV) ELSE '0' END ELSE  '0.0' END
        ,[Tiempo_ESE] =CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN  CASE WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_ESE IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_ESE) ELSE '0' END ELSE  '0.0' END
        ,[Tiempo] =CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN  CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado) ELSE '0' END ELSE  '0.0' END
        ,[Viatico] = RC.Viatico
        ,[Solicitud_De] = RC.Solicitud_De
        ,[Progreso] = (SELECT (Datos_Generales+Datos_Adicionales+Documentos+salud+Sociales+Ubicacion+Estructura+Ref_Vecinal+Obs_Generales) as Total from Progreso_Gestor WHERE Candidato=RC.Candidato)
        ,[Servicio_Solicitado] =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Servicio_Solicitado))
        ,[Ciudad]=(SELECT Municipio FROM rh_Candidatos_Ubicacion WHERE Candidato=RC.Candidato)
        ,[Estado_MX]=(SELECT Descripcion FROM General_Estados WHERE Estado=(SELECT Estado FROM rh_Candidatos_Ubicacion WHERE Candidato=RC.Candidato))
        ,COUNT(*) OVER (PARTITION BY CL.Nombre_Completo) - 1 AS Repetidos
        ,RC.Factura
        ,Enlace_Drive
        ,[Centro_C] = (SELECT Centro_Costos FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente)
        ,RC.Razon
        ,[Solicita] = (SELECT Nombre FROM rh_Candidatos_Personas_Solicitan WHERE ID=RC.Nombre_Cliente)
		,CC_Cliente
        ,Comentario_Cliente
        ,Comentario_Cancelado
        ,ISNULL(Comentario_Finalizado, '') AS Comentario_Finalizado
        ,ob.Viable
        ,RC.IL
        ,RC.ESE
		,RC.Factura
    FROM rh_Candidatos RC
        INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato 
        LEFT JOIN rh_Candidatos_Obs_Generales ob ON RC.Candidato=ob.Candidato
		INNER JOIN CandidatosLimpios CL ON CL.Candidato = RC.Candidato
		INNER JOiN rh_Ventas_Alta va on va.Cliente=RC.Cliente
         WHERE rc.Ejecutivo<>'miguelcasanova' AND CONVERT(DATE,Fecha) BETWEEN :date1 AND :date2
        ORDER BY RC.Fecha DESC");
        $stmt->bindParam(":date1", $date1, PDO::PARAM_STR);
        $stmt->bindParam(":date2", $date2, PDO::PARAM_STR); */
		$procedure = "sp_Servicios_x_RangoDeFecha_Cancelados";

        //$stmt = $this->db->prepare("{CALL $procedure(:date1,:date2)}");
		$stmt = $this->db->prepare("{CALL $procedure(:date1,:date2,:id_encuesta)}");
        $stmt->bindParam(":date1", date('Ymd', strtotime($date1)), PDO::PARAM_STR);
        $stmt->bindParam(":date2", date('Ymd', strtotime($date2)), PDO::PARAM_STR);
		$stmt->bindParam(":id_encuesta", $id_encuesta, PDO::PARAM_INT);
		
        $stmt->execute();
        $servicios = $stmt->fetchAll(pdo::FETCH_ASSOC);
        return $servicios;
    }

    public function getServiciosEnProceso($id_encuesta)
    {
		$procedure  = "sp_Candidatos_Servicios_enproceso";

        $stmt = $this->db->prepare("{CALL $procedure(:id_encuesta)}");
		$stmt->bindParam(":id_encuesta", $id_encuesta, PDO::PARAM_INT);
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosEnProcesoPorEjecutivo($id_encuesta)
    {
        $Ejecutivo = $this->getEjecutivo();

    /*    $stmt = $this->db->prepare("SELECT RC.Fecha_Entregado_INV , Folio=RC.Candidato
        ,[Solicitud]=RC.Fecha
        ,RC.Estado
		,RC.Nivel
		,(SELECT count(1) FROM rh_Candidatos_Datos_Extra WHERE Candidato=RC.Candidato)	as	Bandera_Datos_Extra
        ,[Estatus] = CASE WHEN RC.Servicio='353' THEN 'ISELA'  WHEN RC.Servicio='354' THEN 'ISELA + INV' WHEN RC.Servicio='355' THEN 'ISELA + INV + ESE'  WHEN RC.Servicio='356' THEN 'ISELA + INV + ESE + VISITA'  WHEN RC.Servicio='353' THEN 'ISELA'  WHEN RC.Servicio='354' THEN 'ISELA + INV' WHEN RC.Servicio='355' THEN 'ISELA + INV + ESE'  WHEN RC.Servicio='356' THEN 'ISELA + INV + ESE + VISITA'  WHEN RC.Servicio='351' THEN 'VD' WHEN RC.Servicio=298 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Ral en Proceso' WHEN (RC.Servicio=299 OR RC.Servicio=231) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Investigación en Proceso' WHEN (RC.Servicio=300 OR RC.Servicio=230) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita en Proceso' WHEN RC.Servicio=310 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Validación de Licencia en Proceso' WHEN RC.Servicio=324 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita Presencial en Proceso' WHEN RC.Servicio=328 AND RC.Estado=250 OR RC.Estado=251 THEN 'Análisis de RAL en Proceso' WHEN RC.Estado=252 THEN 'Finalizado' WHEN RC.Estado=254 THEN 'Facturado' WHEN RC.Estado=258 THEN 'Cancelado' WHEN RC.Estado=249 THEN 'Pausado' WHEN RC.Servicio=291 AND RC.Estado=250 OR RC.Estado=251 THEN 'RAL Consultado' ELSE '' END
        ,VLF = (SELECT TOP 1 CASE WHEN Candidato IS NOT NULL THEN 'VLF + ' ELSE '' END FROM Validacion_Licencia_Federal lic WHERE lic.Candidato=RC.Candidato)
        ,Cliente= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT AE.Nombre_Cliente FROM [rh_Ventas_Alta] AE WHERE AE.Cliente=RC.Cliente) END
		,Empresa= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT RVE.Nombre_Empresa FROM [rh_Ventas_Alta] AE INNER JOIN rh_Ventas_Empresas RVE ON AE.Empresa=RVE.Empresa WHERE AE.Cliente=RC.Cliente) END
        ,Fase = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
		,A_RAL = CASE WHEN A_RAL>0 THEN 'ARAL' ELSE '' END
        ,Nombre_Candidato=TRANSLATE(UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')
        ,[Aplicacion] = RC.Fecha_Aplicacion
        ,[Fecha_Entregado]=RC.Fecha_Entregado
        ,[Ejecutivo] = UPPER(RC.Ejecutivo)
        ,[HO] = RC.Gestor
        ,[Dias] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN  CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, GETDATE()) WHEN RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, RC.Fecha_Entregado) ELSE '-1' END ELSE  '0' END
        ,[Tiempo_IL] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN  CASE WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_INV IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_INV) ELSE '0' END ELSE  '0.0' END
        ,[Tiempo_ESE] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN  CASE WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_ESE IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_ESE) ELSE '0' END ELSE  '0.0' END
        ,[Tiempo] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN  CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado) ELSE '0' END ELSE  '0.0' END
        ,[Viatico] = RC.Viatico
        ,[Solicitud_De] = RC.Solicitud_De
        ,[Progreso] = (SELECT (Datos_Generales+Datos_Adicionales+Documentos+salud+Sociales+Ubicacion+Estructura+Ref_Vecinal+Obs_Generales) as Total from Progreso_Gestor WHERE Candidato=RC.Candidato)
        ,[Servicio_Solicitado] =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Servicio_Solicitado))
        ,[Repetidos] = (SELECT COUNT(rh_Candidatos_Datos.Candidato) FROM rh_Candidatos_Datos left join rh_Candidatos on rh_Candidatos_Datos.Candidato = rh_Candidatos.Candidato WHERE ((rh_Candidatos_Datos.Nombres=CD.Nombres and rh_Candidatos_Datos.Apellido_Paterno=CD.Apellido_Paterno and rh_Candidatos_Datos.Apellido_Materno=CD.Apellido_Materno) OR (rh_Candidatos_Datos.CURP=CD.CURP)) and rh_Candidatos.Ejecutivo<>'MIGUELCASANOVA')
        ,RC.Factura
        ,Enlace_Drive
        ,ob.Viable,
        RC.replicado
    FROM rh_Candidatos RC
        INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato 
        LEFT JOIN rh_Candidatos_Obs_Generales ob ON RC.Candidato=ob.Candidato
         WHERE rc.Ejecutivo<>'miguelcasanova' AND rc.Estado < 252 AND RC.Ejecutivo=:Ejecutivo
        ORDER BY Fecha DESC");*/
		
		$procedure  = "sp_ServiciosEnProceso_x_Ejecutivo";

        $stmt = $this->db->prepare("{CALL $procedure(:Ejecutivo, :id_encuesta)}");
		
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
		$stmt->bindParam(":id_encuesta", $id_encuesta, PDO::PARAM_INT);
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosEnProcesoPorEjecutivoLogistica($id_encuesta, $bandera = 0)
    {
        $Logistica = $this->getLogistica();
		
		$procedure  = "sp_ServiciosEnProceso_x_Logistica";

        $stmt = $this->db->prepare("{CALL $procedure(:Logistica, :id_encuesta, :bandera)}");
		
        $stmt->bindParam(":Logistica", $Logistica, PDO::PARAM_STR);
		$stmt->bindParam(":id_encuesta", $id_encuesta, PDO::PARAM_INT);
        $stmt->bindParam(":bandera", $bandera, PDO::PARAM_INT);
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosAgendados($condicion = '', $id_encuesta = 1)
    {
        $Logistica = $this->getLogistica();

    /*    $stmt = $this->db->prepare("SELECT  RC.Fecha_Entregado_INV , RC.Fecha, Folio=RC.Candidato
        ,[Solicitud]=RC.Fecha
        ,RC.Estado
		 ,RC.Nivel
        ,[Estatus] = CASE WHEN RC.Servicio='353' THEN 'ISELA'  WHEN RC.Servicio='354' THEN 'ISELA + INV' WHEN RC.Servicio='355' THEN 'ISELA + INV + ESE'  WHEN RC.Servicio='356' THEN 'ISELA + INV + ESE + VISITA'  WHEN RC.Servicio='351' THEN 'VD'  WHEN RC.Servicio=298 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Ral en Proceso' WHEN (RC.Servicio=299 OR RC.Servicio=231) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Investigación en Proceso' WHEN (RC.Servicio=300 OR RC.Servicio=230) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita en Proceso' WHEN RC.Servicio=310 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Validación de Licencia en Proceso' WHEN RC.Servicio=324 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita Presencial en Proceso' WHEN RC.Servicio=328 AND RC.Estado=250 OR RC.Estado=251 THEN 'Análisis de RAL en Proceso' WHEN RC.Estado=252 THEN 'Finalizado' WHEN RC.Estado=254 THEN 'Facturado' WHEN RC.Estado=258 THEN 'Cancelado' WHEN RC.Estado=249 THEN 'Pausado' WHEN RC.Servicio=291 AND RC.Estado=250 OR RC.Estado=251 THEN 'RAL Consultado' ELSE '' END
        ,VLF = (SELECT TOP 1 CASE WHEN Candidato IS NOT NULL THEN 'VLF + ' ELSE '' END FROM Validacion_Licencia_Federal lic WHERE lic.Candidato=RC.Candidato)
        ,Cliente= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT AE.Nombre_Cliente FROM [rh_Ventas_Alta] AE WHERE AE.Cliente=RC.Cliente) END
        ,Fase = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
		,A_RAL = CASE WHEN A_RAL>0 THEN 'ARAL' ELSE '' END
        ,Nombre_Candidato=TRANSLATE(UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')
		,[Empresa] = (SELECT Nombre_Empresa FROM rh_Ventas_Empresas WHERE Empresa=(SELECT Empresa FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente))  
        ,[Aplicacion] = RC.Fecha_Aplicacion
        ,[Fecha_Entregado]=RC.Fecha_Entregado
        ,[Ejecutivo] = UPPER(RC.Ejecutivo)
        ,[HO] = RC.Gestor
        ,[Dias] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, GETDATE()) WHEN RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, RC.Fecha_Entregado) ELSE '-1' END ELSE  '0' END
        ,[Tiempo_IL] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN CASE WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_INV IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_INV) ELSE '0' END ELSE  '0.0' END
        ,[Tiempo_ESE] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN CASE WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_ESE IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_ESE) ELSE '0' END ELSE  '0.0' END
        ,[Tiempo] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado) ELSE '0' END ELSE  '0.0' END
        ,[Viatico] = RC.Viatico
        ,[Solicitud_De] = RC.Solicitud_De
        ,[Progreso] = (SELECT (Datos_Generales+Datos_Adicionales+Documentos+salud+Sociales+Ubicacion+Estructura+Ref_Vecinal+Obs_Generales) as Total from Progreso_Gestor WHERE Candidato=RC.Candidato)
        ,[Servicio_Solicitado] =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Servicio_Solicitado))
        ,[Repetidos] = (SELECT COUNT(rh_Candidatos_Datos.Candidato) FROM rh_Candidatos_Datos left join rh_Candidatos on rh_Candidatos_Datos.Candidato = rh_Candidatos.Candidato WHERE ((rh_Candidatos_Datos.Nombres=CD.Nombres and rh_Candidatos_Datos.Apellido_Paterno=CD.Apellido_Paterno and rh_Candidatos_Datos.Apellido_Materno=CD.Apellido_Materno) OR (rh_Candidatos_Datos.CURP=CD.CURP and rh_Candidatos_Datos.CURP<>'')) and rh_Candidatos.Ejecutivo<>'MIGUELCASANOVA')
        ,RC.Factura
        ,Enlace_Drive
        ,ob.Viable
    FROM rh_Candidatos RC
        INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato
        LEFT JOIN rh_Candidatos_Obs_Generales ob ON RC.Candidato=ob.Candidato
         WHERE rc.Ejecutivo<>'miguelcasanova' AND rc.Estado < 252 AND RC.Servicio_Solicitado=230 AND RC.Gestor<>'' " . $condicion . "
        ORDER BY Fecha_Aplicacion");*/
		
		$procedure  = "sp_Servicios_Agendados";

		// $stmt = $this->db->prepare("{CALL $procedure(:condicion)}");
		$stmt = $this->db->prepare("{CALL $procedure(:condicion, :id_encuesta)}");
        $stmt->bindParam(':condicion', $condicion, PDO::PARAM_STR);
		$stmt->bindParam(":id_encuesta", $id_encuesta, PDO::PARAM_INT);        
		
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosAgendadosPorEjecutivoLogistica($condicion = '', $id_encuesta = 1, $bandera = 0)
    {
        $Logistica = $this->getLogistica();

		$procedure  = "sp_ServiciosAgendados_x_EjecutivoLogistica";
		
		//$stmt = $this->db->prepare("{CALL $procedure(:condicion, :Logistica)}");
		$stmt = $this->db->prepare("{CALL $procedure(:condicion, :Logistica, :id_encuesta, :bandera)}");
		$stmt->bindParam(':condicion', $condicion, PDO::PARAM_STR);
		$stmt->bindParam(":Logistica", $Logistica, PDO::PARAM_STR);
		$stmt->bindParam(":id_encuesta", $id_encuesta, PDO::PARAM_INT);
		$stmt->bindParam(":bandera", $bandera, PDO::PARAM_INT);

		$stmt->execute();
		$servicios = $stmt->fetchAll();
		return $servicios;

    }

    public function getServiciosPorContacto()
    {
        $Contacto = $this->getContacto();
     /*   $stmt = $this->db->prepare("SELECT TOP(7200) RC.Fecha,RC.Fecha_Entregado_INV , Folio=RC.Candidato,RC.Cliente ID_Ciente
        ,[Solicitud]=RC.Fecha
        ,RC.Estado
        ,[Estatus] = CASE WHEN RC.Servicio=298 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Ral en Proceso' WHEN (RC.Servicio=299 OR RC.Servicio=231) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Investigación en Proceso' WHEN (RC.Servicio=300 OR RC.Servicio=230) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita en Proceso' WHEN RC.Servicio=310 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Validación de Licencia en Proceso' WHEN RC.Servicio=324 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita Presencial en Proceso' WHEN RC.Servicio=328 AND RC.Estado=250 OR RC.Estado=251 THEN 'Análisis de RAL en Proceso' WHEN RC.Estado=252 THEN 'Finalizado' WHEN RC.Estado=254 THEN 'Facturado' WHEN RC.Estado=258 THEN 'Cancelado' WHEN RC.Estado=249 THEN 'Pausado' WHEN RC.Servicio=291 AND RC.Estado=250 OR RC.Estado=251 THEN 'RAL Consultado' ELSE '' END
        ,VLF = (SELECT TOP 1 CASE WHEN Candidato IS NOT NULL THEN 'VLF + ' ELSE '' END FROM Validacion_Licencia_Federal lic WHERE lic.Candidato=RC.Candidato)
        ,Cliente= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT AE.Nombre_Cliente FROM [rh_Ventas_Alta] AE WHERE AE.Cliente=RC.Cliente) END
        ,Fase = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
		,A_RAL = CASE WHEN A_RAL>0 THEN 'ARAL' ELSE '' END
        ,RC.Servicio
        ,Nombre_Candidato=TRANSLATE(UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')
        ,[Aplicacion] = RC.Fecha_Aplicacion
        ,[Fecha_Entregado]=RC.Fecha_Entregado
        ,[Ejecutivo] = UPPER(RC.Ejecutivo)
        ,[HO] = RC.Gestor
        ,[Dias] = CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, GETDATE()) WHEN RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, RC.Fecha_Entregado) ELSE '-1' END
        ,[Tiempo_IL] = CASE WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN CONCAT(dbo.count_days(RC.Fecha, GETDATE()),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, GETDATE()))%1440/14.4)) WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN CONCAT(dbo.count_days(RC.Fecha, RC.Fecha_Entregado_INV),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, RC.Fecha_Entregado_INV))%1440/14.4)) ELSE '' END
        ,[Tiempo_ESE] = CASE WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN CONCAT(dbo.count_days(RC.Fecha, GETDATE()),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, GETDATE()))%1440/14.4)) WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN CONCAT(dbo.count_days(RC.Fecha, RC.Fecha_Entregado_ESE),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, RC.Fecha_Entregado_ESE))%1440/14.4)) ELSE '' END
        ,[Tiempo] = CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN CONCAT(dbo.count_days(RC.Fecha, GETDATE()),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, GETDATE()))%1440/14.4)) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN CONCAT(dbo.count_days(RC.Fecha, RC.Fecha_Entregado),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, RC.Fecha_Entregado))%1440/14.4)) ELSE '' END
        ,[Viatico] = RC.Viatico
        ,[Solicitud_De] = RC.Solicitud_De
        ,[Progreso] = (SELECT (Datos_Generales+Datos_Adicionales+Documentos+salud+Sociales+Ubicacion+Estructura+Ref_Vecinal+Obs_Generales) as Total from Progreso_Gestor WHERE Candidato=RC.Candidato)
        ,[Servicio_Solicitado] =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Servicio_Solicitado))
        ,[Repetidos] = (SELECT COUNT(rh_Candidatos_Datos.Candidato) FROM rh_Candidatos_Datos left join rh_Candidatos on rh_Candidatos_Datos.Candidato = rh_Candidatos.Candidato WHERE ((rh_Candidatos_Datos.Nombres=CD.Nombres and rh_Candidatos_Datos.Apellido_Paterno=CD.Apellido_Paterno and rh_Candidatos_Datos.Apellido_Materno=CD.Apellido_Materno)) and rh_Candidatos.Ejecutivo<>'MIGUELCASANOVA')
		 ,RC.replicado
        ,[Solicita]= (SELECT Nombre FROM rh_Candidatos_Personas_Solicitan WHERE ID=RC.Nombre_Cliente)
        ,RC.Factura
        ,Enlace_Drive
        ,RC.CC_Cliente
        ,ob.Viable
		,RAL = (SELECT top(1)cral.Candidato from rh_Candidatos_RAL cral WHERE cral.Candidato=RC.Candidato )
        ,RC.ID_Busqueda_RAL
        ,RC.Fecha_Entregado_INV
        ,RC.Fecha_Entregado_ESE
		,[Cliente_Activo] = (SELECT Activo FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente)
		,CD.Aprobacion
        ,CD.Fecha_Aprobacion
		,CD.Usuario_Comentario
    FROM rh_Candidatos RC
        INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato
        LEFT JOIN rh_Candidatos_Obs_Generales ob ON RC.Candidato=ob.Candidato
         WHERE RC.Cliente IN (SELECT ID_Cliente FROM rh_Ventas_Cliente_Contactos WHERE ID_Contacto=:Contacto) AND  rc.Ejecutivo<>'miguelcasanova'
        ORDER BY RC.Fecha DESC");
        $stmt->bindParam(":Contacto", $Contacto, PDO::PARAM_STR);*/
		$procedure = "sp_Servicios_x_Contacto";

        $stmt = $this->db->prepare("{CALL $procedure(?)}");
        $stmt->bindParam(1, $Contacto, PDO::PARAM_INT);
		
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosPorContactoYViabilidad()
    {
        $Contacto = $this->getContacto();
        $stmt = $this->db->prepare("SELECT TOP(7200) Folio=RC.Candidato,RC.Cliente ID_Ciente,va.Empresa id_empresa
        ,[Solicitud]=RC.Fecha
        ,RC.Estado
        ,[Estatus] = CASE WHEN RC.Servicio=298 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Ral en Proceso' WHEN (RC.Servicio=299 OR RC.Servicio=231) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Investigación en Proceso' WHEN (RC.Servicio=300 OR RC.Servicio=230) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita en Proceso' WHEN RC.Servicio=310 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Validación de Licencia en Proceso' WHEN RC.Servicio=324 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita Presencial en Proceso' WHEN RC.Servicio=328 AND RC.Estado=250 OR RC.Estado=251 THEN 'Análisis de RAL en Proceso' WHEN RC.Estado=252 THEN 'Finalizado' WHEN RC.Estado=254 THEN 'Facturado' WHEN RC.Estado=258 THEN 'Cancelado' WHEN RC.Estado=249 THEN 'Pausado' WHEN RC.Servicio=291 AND RC.Estado=250 OR RC.Estado=251 THEN 'RAL Consultado' ELSE '' END
        ,VLF = (SELECT TOP 1 CASE WHEN Candidato IS NOT NULL THEN 'VLF + ' ELSE '' END FROM Validacion_Licencia_Federal lic WHERE lic.Candidato=RC.Candidato)
        ,Cliente= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT AE.Nombre_Cliente FROM [rh_Ventas_Alta] AE WHERE AE.Cliente=RC.Cliente) END
        ,Fase = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
		,A_RAL = CASE WHEN A_RAL>0 THEN 'ARAL' ELSE '' END
        ,RC.Servicio
        ,Nombre_Candidato=TRANSLATE(UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')
        ,[Aplicacion] = RC.Fecha_Aplicacion
        ,[Fecha_Entregado]=RC.Fecha_Entregado
        ,[Ejecutivo] = UPPER(RC.Ejecutivo)
        ,[HO] = RC.Gestor
        ,[Dias] = CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, GETDATE()) WHEN RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, RC.Fecha_Entregado) ELSE '-1' END
        ,[Tiempo_IL] = CASE WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN CONCAT(dbo.count_days_with_decimal(RC.Fecha, GETDATE()),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, GETDATE()))%1440/14.4)) WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN CONCAT(dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_INV),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, RC.Fecha_Entregado_INV))%1440/14.4)) ELSE '' END
        ,[Tiempo_ESE] = CASE WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN CONCAT(dbo.count_days_with_decimal(RC.Fecha, GETDATE()),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, GETDATE()))%1440/14.4)) WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN CONCAT(dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_ESE),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, RC.Fecha_Entregado_ESE))%1440/14.4)) ELSE '' END
        ,[Tiempo] = CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN CONCAT(dbo.count_days_with_decimal(RC.Fecha, GETDATE()),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, GETDATE()))%1440/14.4)) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN CONCAT(dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, RC.Fecha_Entregado))%1440/14.4)) ELSE '' END
        ,[Viatico] = RC.Viatico
        ,[Solicitud_De] = RC.Solicitud_De
        ,[Progreso] = (SELECT (Datos_Generales+Datos_Adicionales+Documentos+salud+Sociales+Ubicacion+Estructura+Ref_Vecinal+Obs_Generales) as Total from Progreso_Gestor WHERE Candidato=RC.Candidato)
        ,[Servicio_Solicitado] =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Servicio_Solicitado))
        ,[Repetidos] = (SELECT COUNT(rh_Candidatos_Datos.Candidato) FROM rh_Candidatos_Datos left join rh_Candidatos on rh_Candidatos_Datos.Candidato = rh_Candidatos.Candidato WHERE ((rh_Candidatos_Datos.Nombres=CD.Nombres and rh_Candidatos_Datos.Apellido_Paterno=CD.Apellido_Paterno and rh_Candidatos_Datos.Apellido_Materno=CD.Apellido_Materno)) and rh_Candidatos.Ejecutivo<>'MIGUELCASANOVA')
		 ,RC.replicado
        ,[Solicita]= (SELECT Nombre FROM rh_Candidatos_Personas_Solicitan WHERE ID=RC.Nombre_Cliente)
        ,RC.Factura
        ,Enlace_Drive
        ,RC.CC_Cliente
        ,ob.Viable
		,RAL = cral.Candidato
        ,RC.ID_Busqueda_RAL
        ,RC.Fecha_Entregado_INV
        ,RC.Fecha_Entregado_ESE
		,[Cliente_Activo] = (SELECT Activo FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente)
    FROM rh_Candidatos RC
        INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato
        LEFT JOIN rh_Candidatos_Obs_Generales ob ON RC.Candidato=ob.Candidato
		LEFT JOIN rh_Candidatos_RAL cral ON RC.Candidato=cral.Candidato
        INNER JOiN rh_Ventas_Alta va on va.Cliente=RC.Cliente
        WHERE RC.Cliente IN (SELECT ID_Cliente FROM rh_Ventas_Cliente_Contactos WHERE ID_Contacto=:Contacto) AND  rc.Ejecutivo<>'miguelcasanova' AND (ob.Viable=1 OR ob.Viable=2 OR ob.Viable=5 )
        ORDER BY RC.Fecha DESC");
        $stmt->bindParam(":Contacto", $Contacto, PDO::PARAM_STR);
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }


    public function getServiciosPorContactoTranspais()
    {
        $Contacto = $this->getContacto();
   /*     $stmt = $this->db->prepare("SELECT TOP(7200) RC.Fecha,RC.Fecha_Entregado_INV , Folio=RC.Candidato
        ,[Solicitud]=RC.Fecha
        ,RC.Estado
        ,[Estatus] = CASE WHEN RC.Servicio=298 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Ral en Proceso' WHEN (RC.Servicio=299 OR RC.Servicio=231) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Investigación en Proceso' WHEN (RC.Servicio=300 OR RC.Servicio=230) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita en Proceso' WHEN RC.Servicio=310 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Validación de Licencia en Proceso' WHEN RC.Servicio=324 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita Presencial en Proceso' WHEN RC.Servicio=328 AND RC.Estado=250 OR RC.Estado=251 THEN 'Análisis de RAL en Proceso' WHEN RC.Estado=252 THEN 'Finalizado' WHEN RC.Estado=254 THEN 'Facturado' WHEN RC.Estado=258 THEN 'Cancelado' WHEN RC.Estado=249 THEN 'Pausado' WHEN RC.Servicio=291 AND RC.Estado=250 OR RC.Estado=251 THEN 'RAL Consultado' ELSE '' END
        ,VLF = (SELECT TOP 1 CASE WHEN Candidato IS NOT NULL THEN 'VLF + ' ELSE '' END FROM Validacion_Licencia_Federal lic WHERE lic.Candidato=RC.Candidato)
        ,Cliente= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT AE.Nombre_Cliente FROM [rh_Ventas_Alta] AE WHERE AE.Cliente=RC.Cliente) END
        ,Fase = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
		,A_RAL = CASE WHEN A_RAL>0 THEN 'ARAL' ELSE '' END
        ,RC.Servicio
        ,Nombre_Candidato=TRANSLATE(UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')
        ,[Aplicacion] = RC.Fecha_Aplicacion
        ,[Fecha_Entregado]=RC.Fecha_Entregado
        ,[Ejecutivo] = UPPER(RC.Ejecutivo)
        ,[HO] = RC.Gestor
        ,[Dias] = CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, GETDATE()) WHEN RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, RC.Fecha_Entregado) ELSE '-1' END
        ,[Tiempo_IL] = CASE WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN CONCAT(dbo.count_days_with_decimal(RC.Fecha, GETDATE()),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, GETDATE()))%1440/14.4)) WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN CONCAT(dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_INV),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, RC.Fecha_Entregado_INV))%1440/14.4)) ELSE '' END
        ,[Tiempo_ESE] = CASE WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN CONCAT(dbo.count_days_with_decimal(RC.Fecha, GETDATE()),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, GETDATE()))%1440/14.4)) WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN CONCAT(dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_ESE),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, RC.Fecha_Entregado_ESE))%1440/14.4)) ELSE '' END
        ,[Tiempo] = CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN CONCAT(dbo.count_days_with_decimal(RC.Fecha, GETDATE()),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, GETDATE()))%1440/14.4)) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN CONCAT(dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, RC.Fecha_Entregado))%1440/14.4)) ELSE '' END
        ,[Viatico] = RC.Viatico
        ,[Solicitud_De] = RC.Solicitud_De
        ,[Progreso] = (SELECT (Datos_Generales+Datos_Adicionales+Documentos+salud+Sociales+Ubicacion+Estructura+Ref_Vecinal+Obs_Generales) as Total from Progreso_Gestor WHERE Candidato=RC.Candidato)
        ,[Servicio_Solicitado] =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Servicio_Solicitado))
        ,[Repetidos] = (SELECT COUNT(rh_Candidatos_Datos.Candidato) FROM rh_Candidatos_Datos left join rh_Candidatos on rh_Candidatos_Datos.Candidato = rh_Candidatos.Candidato WHERE ((rh_Candidatos_Datos.Nombres=CD.Nombres and rh_Candidatos_Datos.Apellido_Paterno=CD.Apellido_Paterno and rh_Candidatos_Datos.Apellido_Materno=CD.Apellido_Materno)) and rh_Candidatos.Ejecutivo<>'MIGUELCASANOVA')
        ,[Solicita]= (SELECT Nombre FROM rh_Candidatos_Personas_Solicitan WHERE ID=RC.Nombre_Cliente)
        ,RC.Factura
        ,Enlace_Drive
        ,RC.CC_Cliente
        ,ob.Viable
		,RAL = (SELECT top(1)cral.Candidato from rh_Candidatos_RAL cral WHERE cral.Candidato=RC.Candidato )
        ,RC.ID_Busqueda_RAL
        ,RC.Fecha_Entregado_INV
        ,RC.Fecha_Entregado_ESE
		 ,[Cliente_Activo] = (SELECT Activo FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente)
    FROM rh_Candidatos RC
        INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato
        LEFT JOIN rh_Candidatos_Obs_Generales ob ON RC.Candidato=ob.Candidato
        WHERE RC.Cliente IN (SELECT ID_Cliente FROM rh_Ventas_Cliente_Contactos WHERE ID_Contacto=:Contacto) AND  rc.Ejecutivo<>'miguelcasanova' AND RC.Fecha>='2023-06-01' 
        ORDER BY RC.Fecha DESC");
        $stmt->bindParam(":Contacto", $Contacto, PDO::PARAM_STR);*/
		$procedure = "sp_Servicios_x_ContactoTranspais";

        $stmt = $this->db->prepare("{CALL $procedure(?)}");
        $stmt->bindParam(1, $Contacto, PDO::PARAM_INT);
		
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosPorContacto1()
    {
        $Contacto = $this->getContacto();
        $stmt = $this->db->prepare("SELECT TOP(400) Folio=RC.Candidato
        ,[Solicitud]=RC.Fecha
        ,RC.Estado
        ,[Estatus] = CASE WHEN RC.Servicio=298 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Ral en Proceso' WHEN (RC.Servicio=299 OR RC.Servicio=231) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Investigación en Proceso' WHEN (RC.Servicio=300 OR RC.Servicio=230) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita en Proceso' WHEN RC.Servicio=310 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Validación de Licencia en Proceso' WHEN RC.Servicio=324 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita Presencial en Proceso' WHEN RC.Servicio=328 AND RC.Estado=250 OR RC.Estado=251 THEN 'Análisis de RAL en Proceso' WHEN RC.Estado=252 THEN 'Finalizado' WHEN RC.Estado=254 THEN 'Facturado' WHEN RC.Estado=258 THEN 'Cancelado' WHEN RC.Estado=249 THEN 'Pausado' WHEN RC.Servicio=291 AND RC.Estado=250 OR RC.Estado=251 THEN 'RAL Consultado' ELSE '' END
        ,VLF = (SELECT TOP 1 CASE WHEN Candidato IS NOT NULL THEN 'VLF + ' ELSE '' END FROM Validacion_Licencia_Federal lic WHERE lic.Candidato=RC.Candidato)
        ,Cliente= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT AE.Nombre_Cliente FROM [rh_Ventas_Alta] AE WHERE AE.Cliente=RC.Cliente) END
        ,Fase = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
		,A_RAL = CASE WHEN A_RAL>0 THEN 'ARAL' ELSE '' END
        ,RC.Servicio
        ,Nombre_Candidato=TRANSLATE(UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')
        ,[Aplicacion] = RC.Fecha_Aplicacion
        ,[Fecha_Entregado]=RC.Fecha_Entregado
        ,[Ejecutivo] = UPPER(RC.Ejecutivo)
        ,[HO] = RC.Gestor
        ,[Dias] = CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, GETDATE()) WHEN RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, RC.Fecha_Entregado) ELSE '-1' END
        ,[Tiempo_IL] = CASE WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_INV IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_INV) ELSE '0' END
        ,[Tiempo_ESE] = CASE WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_ESE IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_ESE) ELSE '0' END
        ,[Tiempo] = CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado) ELSE '0' END
        ,[Viatico] = RC.Viatico
        ,[Solicitud_De] = RC.Solicitud_De
        ,[Progreso] = (SELECT (Datos_Generales+Datos_Adicionales+Documentos+salud+Sociales+Ubicacion+Estructura+Ref_Vecinal+Obs_Generales) as Total from Progreso_Gestor WHERE Candidato=RC.Candidato)
        ,[Servicio_Solicitado] =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Servicio_Solicitado))
        ,[Repetidos] = (SELECT COUNT(rh_Candidatos_Datos.Candidato) FROM rh_Candidatos_Datos left join rh_Candidatos on rh_Candidatos_Datos.Candidato = rh_Candidatos.Candidato WHERE ((rh_Candidatos_Datos.Nombres=CD.Nombres and rh_Candidatos_Datos.Apellido_Paterno=CD.Apellido_Paterno and rh_Candidatos_Datos.Apellido_Materno=CD.Apellido_Materno)) and rh_Candidatos.Ejecutivo<>'MIGUELCASANOVA')
        ,[Solicita]= (SELECT Nombre FROM rh_Candidatos_Personas_Solicitan WHERE ID=RC.Nombre_Cliente)
        ,RC.Factura
        ,Enlace_Drive
        ,RC.CC_Cliente
        ,ob.Viable
		,RAL = cral.Candidato
        ,RC.ID_Busqueda_RAL
        ,RC.Fecha_Entregado_INV
        ,RC.Fecha_Entregado_ESE
    FROM rh_Candidatos RC
        INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato
        LEFT JOIN rh_Candidatos_Obs_Generales ob ON RC.Candidato=ob.Candidato
		LEFT JOIN rh_Candidatos_RAL cral ON RC.Candidato=cral.Candidato
         WHERE RC.Cliente IN (SELECT ID_Cliente FROM rh_Ventas_Cliente_Contactos WHERE ID_Contacto=:Contacto)
        ORDER BY RC.Fecha DESC");
        $stmt->bindParam(":Contacto", $Contacto, PDO::PARAM_STR);
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getAll()
    {
        $stmt = $this->db->prepare("SELECT Folio=RC.Candidato
        ,[Solicitud]=RC.Fecha
        ,RC.Estado
        ,[Estatus] = CASE WHEN RC.Servicio=298 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Ral en Proceso' WHEN (RC.Servicio=299 OR RC.Servicio=231) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Investigación en Proceso' WHEN (RC.Servicio=300 OR RC.Servicio=230) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita en Proceso' WHEN RC.Servicio=310 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Validación de Licencia en Proceso' WHEN RC.Servicio=324 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita Presencial en Proceso' WHEN RC.Servicio=328 AND RC.Estado=250 OR RC.Estado=251 THEN 'Análisis de RAL en Proceso' WHEN RC.Estado=252 THEN 'Finalizado' WHEN RC.Estado=254 THEN 'Facturado' WHEN RC.Estado=258 THEN 'Cancelado' WHEN RC.Estado=249 THEN 'Pausado' WHEN RC.Servicio=291 AND RC.Estado=250 OR RC.Estado=251 THEN 'RAL Consultado' ELSE '' END
        ,VLF = (SELECT TOP 1 CASE WHEN Candidato IS NOT NULL THEN 'VLF + ' ELSE '' END FROM Validacion_Licencia_Federal lic WHERE lic.Candidato=RC.Candidato)
        ,Cliente= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT AE.Nombre_Cliente FROM [rh_Ventas_Alta] AE WHERE AE.Cliente=RC.Cliente) END
        ,Fase = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
		,A_RAL = CASE WHEN A_RAL>0 THEN 'ARAL' ELSE '' END
        ,RC.Servicio
        ,Nombre_Candidato=TRANSLATE(UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')
        ,[Aplicacion] = RC.Fecha_Aplicacion
        ,[Fecha_Entregado]=RC.Fecha_Entregado
        ,[Ejecutivo] = UPPER(RC.Ejecutivo)
        ,[HO] = RC.Gestor
        ,[Dias] = CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, GETDATE()) WHEN RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, RC.Fecha_Entregado) ELSE '-1' END
        ,[Tiempo_IL] = CASE WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_INV IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_INV) ELSE '0' END
        ,[Tiempo_ESE] = CASE WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_ESE IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_ESE) ELSE '0' END
        ,[Tiempo] = CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado) ELSE '0' END
        ,[Viatico] = RC.Viatico
        ,[Solicitud_De] = RC.Solicitud_De
        ,[Progreso] = (SELECT (Datos_Generales+Datos_Adicionales+Documentos+salud+Sociales+Ubicacion+Estructura+Ref_Vecinal+Obs_Generales) as Total from Progreso_Gestor WHERE Candidato=RC.Candidato)
        ,[Servicio_Solicitado] =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Servicio_Solicitado))
        ,[Repetidos] = (SELECT COUNT(rh_Candidatos_Datos.Candidato) FROM rh_Candidatos_Datos left join rh_Candidatos on rh_Candidatos_Datos.Candidato = rh_Candidatos.Candidato WHERE ((rh_Candidatos_Datos.Nombres=CD.Nombres and rh_Candidatos_Datos.Apellido_Paterno=CD.Apellido_Paterno and rh_Candidatos_Datos.Apellido_Materno=CD.Apellido_Materno) OR (rh_Candidatos_Datos.CURP=CD.CURP and rh_Candidatos_Datos.CURP<>'')) and rh_Candidatos.Ejecutivo<>'MIGUELCASANOVA')
        ,RC.Factura
        ,Enlace_Drive
    FROM rh_Candidatos RC
        INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato 
         WHERE rc.Ejecutivo<>'miguelcasanova' AND YEAR(RC.Fecha) = 2021
        ORDER BY Fecha DESC");
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosPorContactoForEmployee(){
        $Contacto = $this->getContacto();
        $stmt = $this->db->prepare("SELECT Folio=RC.Candidato
        ,Fase = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
        ,Nombre_Candidato=TRANSLATE(UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')
        ,[Servicio_Solicitado] =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Servicio_Solicitado))
    FROM rh_Candidatos RC
        INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato
        LEFT JOIN rh_Candidatos_Obs_Generales ob ON RC.Candidato=ob.Candidato
        LEFT JOIN rh_Candidatos_RAL cral ON RC.Candidato=cral.Candidato
        LEFT JOIN root.employees E ON E.ID_Candidato=RC.Candidato
        WHERE RC.Cliente IN (SELECT ID_Cliente FROM rh_Ventas_Cliente_Contactos WHERE ID_Contacto=:Contacto) AND E.ID_Candidato IS NULL
        ORDER BY RC.Fecha DESC");
        $stmt->bindParam(":Contacto", $Contacto, PDO::PARAM_STR);
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }


    public function getOne()
    {
        $candidato = $this->getCandidato();

    /*   $stmt = $this->db->prepare("SELECT Folio=RC.Candidato,
         [id_Servicio_Solicitado] = RC.Servicio_Solicitado
        ,[Solicitud]=RC.Fecha
        ,Estado =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Estado))
        ,Cliente= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT UPPER(AE.Nombre_Cliente) FROM [rh_Ventas_Alta] AE WHERE AE.Cliente=RC.Cliente) END
        ,ID_Cliente = RC.Cliente
        ,Servicio = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
        ,Nombre_Candidato=UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno)
        ,[Aplicacion] = RC.Fecha_Aplicacion
        ,[Logistica] = RC.Gestor
        ,[Dias] = CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, GETDATE()) WHEN RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, RC.Fecha_Entregado) ELSE '-1' END
        ,[Tiempo_IL] = CASE WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_INV IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_INV) ELSE '0' END
        ,[Tiempo_ESE] = CASE WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_ESE IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_ESE) ELSE '0' END
        ,[Tiempo] = CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado) ELSE '0' END
        ,[Entrega]=RC.Fecha_Entregado
        ,[Ejecutivo] = UPPER(RC.Ejecutivo)
        ,[Fecha] = RC.Fecha
        ,[Centro_C] = (SELECT Centro_Costos FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente)
        ,[Puesto] = RC.Puesto
        ,[Empresa] = (SELECT Nombre_Empresa FROM rh_Ventas_Empresas WHERE Empresa=(SELECT Empresa FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente)) 
        ,[Repetidos] = (SELECT COUNT(rh_Candidatos_Datos.Candidato) FROM rh_Candidatos_Datos left join rh_Candidatos on rh_Candidatos_Datos.Candidato = rh_Candidatos.Candidato WHERE ((rh_Candidatos_Datos.Nombres=CD.Nombres and rh_Candidatos_Datos.Apellido_Paterno=CD.Apellido_Paterno and rh_Candidatos_Datos.Apellido_Materno=CD.Apellido_Materno) OR (rh_Candidatos_Datos.CURP=CD.CURP and rh_Candidatos_Datos.CURP<>'')) and rh_Candidatos.Ejecutivo<>'MIGUELCASANOVA')
        ,[Solicita] = (SELECT Nombre FROM rh_Candidatos_Personas_Solicitan WHERE ID=RC.Nombre_Cliente)
        ,[CC_Cliente] = RC.CC_Cliente
        ,[Razon] = RC.Razon
        ,[Factura] = RC.Factura
        ,[Plaza_Cliente]=RC.Plaza_Cliente
        ,[Servicio_Solicitado] = (SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio_Solicitado)
        ,[Ciudad]=(SELECT Municipio FROM rh_Candidatos_Ubicacion WHERE Candidato=RC.Candidato)
        ,[Estado_Aplicacion]=(SELECT Descripcion FROM General_Estados WHERE Estado=(SELECT Estado FROM rh_Candidatos_Ubicacion WHERE Candidato=RC.Candidato))
        ,[Solicitud_De] = RC.Solicitud_De
        ,[Viabilidad] = (select CONVERT(varchar(1), Viable) from rh_Candidatos_Obs_Generales where Candidato=Rc.Candidato)
        ,[Progreso] = (SELECT (Datos_Generales+Datos_Adicionales+Documentos+salud+Sociales+Ubicacion+Estructura+Ref_Vecinal+Obs_Generales) as Total from Progreso_Gestor WHERE Candidato=RC.Candidato)
		,RC.Nombre_Cliente
        ,RC.Comentario_Cliente
        ,RC.Comentario_Cancelado
        ,RC.Enlace_Drive
        ,RC.INFONAVIT
        ,RC.Fecha_Entregado_INV
        ,RC.Fecha_Entregado_ESE
		,va.Empresa id_empresa
		,ob.Viable,
        RC.Fecha_Ejecutivo_Fin,
        RC.Fecha_Logistica_Fin,
		RC.Nivel,
        RC.reagenda_cita,
		RC.Creado,
        CASE WHEN CONVERT(date, RC.Fecha) >= CONVERT(date, '2024-07-09') THEN  'true' ELSE 'false' END as banderaArraigo
    FROM rh_Candidatos RC
        INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato 
		LEFT JOIN [rh_Candidatos_Facturas] RF ON RC.Factura=rf.Folio_Factura
		 LEFT JOIN rh_Candidatos_Obs_Generales ob ON RC.Candidato=ob.Candidato
		 INNER JOiN rh_Ventas_Alta va on va.Cliente=RC.Cliente
         WHERE RC.Candidato=:Candidato");*/
		$procedure = "sp_getOne_Candidatos";

        $stmt = $this->db->prepare("{CALL $procedure(:Candidato)}");
        $stmt->bindParam(":Candidato", $candidato, PDO::PARAM_INT);
        $stmt->execute();

        $fetch = $stmt->fetchObject();
        return $fetch;
    }

    public function getTime()
    {
        $candidato = $this->getCandidato();

        $stmt = $this->db->prepare("SELECT [Dias] = CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, GETDATE()) WHEN RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, RC.Fecha_Entregado) ELSE '-1' END
        ,[Tiempo_IL] = CASE WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_INV IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_INV) ELSE '0' END
        ,[Tiempo_ESE] = CASE WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_ESE IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_ESE) ELSE '0' END
        ,[Tiempo] = CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado) ELSE '0' END
    FROM rh_Candidatos RC 
         WHERE RC.Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $candidato, PDO::PARAM_INT);
        $stmt->execute();

        $fetch = $stmt->fetchObject();
        return $fetch;
    }

    public function updateConfig()
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $Fecha_Solicitud = $this->getFecha_solicitud();
        $Ejecutivo = $this->getEjecutivo();
        $Fecha_Entregado = $this->getFecha_entregado();
		$Fecha_Entregado_INV = $this->getFecha_Entregado_INV();
		$Fecha_Entregado_ESE = $this->getFecha_Entregado_ESE();
		$Entrevistador = $this->getEntrevistador();

        $stmt = $this->db->prepare("UPDATE  rh_Candidatos 
                                    SET     Fecha=:Fecha_Solicitud, 
                                            Ejecutivo=:Ejecutivo, 
                                            Fecha_Entregado=:Fecha_Entregado, 
                                            Modificado=GETDATE(),
                                            Fecha_Entregado_INV=:Fecha_Entregado_INV, 
                                            Fecha_Entregado_ESE=:Fecha_Entregado_ESE,
											Entrevistador = :Entrevistador
                                    WHERE   Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Fecha_Solicitud", $Fecha_Solicitud, PDO::PARAM_STR);
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->bindParam(":Fecha_Entregado", $Fecha_Entregado, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_Entregado_INV", $Fecha_Entregado_INV, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_Entregado_ESE", $Fecha_Entregado_ESE, PDO::PARAM_STR);
		$stmt->bindParam(":Entrevistador", $Entrevistador, PDO::PARAM_STR);

        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
            //$this->setId($this->db->lastInsertId());
        }
        return $result;
    }

    public function updateSchedule()
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $fecha_aplicacion = $this->getFecha_aplicacion();
        $Logistica = $this->getLogistica();
		$Logistica_origen = $this->getLogistica_origen();


        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Fecha_Aplicacion=:Fecha_Aplicacion, Gestor=:Logistica,logistica_origen=:Logistica_origen, Modificado=GETDATE() WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Fecha_Aplicacion", $fecha_aplicacion, PDO::PARAM_STR);
        $stmt->bindParam(":Logistica", $Logistica, PDO::PARAM_STR);
		$stmt->bindParam(":Logistica_origen", $Logistica_origen, PDO::PARAM_STR);


        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
            $this->setCandidato($this->db->lastInsertId());
        }
        return $result;
    }

    public function updateContact()
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $Contactado = $this->getContactado();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Contactado=:Contactado, Fecha_Contactado=GETDATE() WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Contactado", $Contactado, PDO::PARAM_INT);

        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
        }
        return $result;
    }

    public function updateTipoInvestigacion()
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $Tipo_Investigacion = $this->getTipo_Investigacion();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Tipo_Investigacion=:Tipo_Investigacion WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Tipo_Investigacion", $Tipo_Investigacion, PDO::PARAM_INT);

        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }

    public function getTipoServicio()
    {
        $candidato = $this->getCandidato();

        $stmt = $this->db->prepare("SELECT Precio_Visita,Fecha, Fecha_Entregado, Servicio_Solicitado,Servicio AS Fase,(SELECT Nuevo_Procedimiento FROM rh_Ventas_Empresas WHERE Empresa=(SELECT Empresa FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente)) as Nuevo_Procedimiento, RC.Estado, RC.Comentario_Cancelado, RC.Comentario_Finalizado, RC.Factura, RC.Comentario_Pausa, RC.Fecha_Ejecutivo_Fin ,PC.Aviso_Privacidad, PC.Cooperacion, PC.Validacion_Informacion, PC.Cartas_Laborales FROM rh_candidatos RC INNER JOIN Puntaje_Candidatos PC ON RC.Candidato=PC.Candidato WHERE RC.Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $candidato, PDO::PARAM_INT);
        $stmt->execute();

        $fetch = $stmt->fetchObject();
        return $fetch;
    }

    public function updateService()
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $Servicio_Solicitado = $this->getServicio_Solicitado();
        $Fase = $this->getFase();
        $Estado = $this->getEstado();
		$Precio_Visita = $this->getPrecio_Visita();
		
        $stmt = $this->db->prepare("UPDATE rh_Candidatos 
									SET Servicio_Solicitado=:Servicio_Solicitado, 
										Servicio=:Fase, 
										Estado=:Estado, 
										Modificado=GETDATE(),
										Precio_Visita=:Precio_Visita
										WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Servicio_Solicitado", $Servicio_Solicitado, PDO::PARAM_INT);
        $stmt->bindParam(":Fase", $Fase, PDO::PARAM_INT);
        $stmt->bindParam(":Estado", $Estado, PDO::PARAM_INT);
        $stmt->bindParam(":Precio_Visita", $Precio_Visita, PDO::PARAM_INT);

	
        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
            //$this->setId($this->db->lastInsertId());
        }
        return $result;
    }

    public function updateDatosEmpresa()
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $Cliente = $this->getCliente();
        $Contacto = $this->getContacto();
        $Razon = $this->getRazon();
        $Puesto = $this->getPuesto();
        $cc_cliente = $this->getCC_Cliente();
        $Nivel = $this->getNivel();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Cliente=:Cliente, Nombre_Cliente=:Contacto, Razon=:Razon, Puesto=:Puesto, Modificado=GETDATE(),CC_Cliente=:cc_cliente,Nivel=:Nivel WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);
        $stmt->bindParam(":Contacto", $Contacto, PDO::PARAM_INT);
        $stmt->bindParam(":Razon", $Razon, PDO::PARAM_STR);
        $stmt->bindParam(":Puesto", $Puesto, PDO::PARAM_STR);
        $stmt->bindParam(":cc_cliente", $cc_cliente, PDO::PARAM_STR);
        $stmt->bindParam(":Nivel", $Nivel, PDO::PARAM_STR);

        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
            //$this->setId($this->db->lastInsertId());
        }
        return $result;
    }

    public function updateEnlaceDrive()
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $Enlace_Drive = $this->getEnlace_Drive();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Enlace_Drive=:Enlace_Drive WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Enlace_Drive", $Enlace_Drive, PDO::PARAM_STR);

        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
            //$this->setId($this->db->lastInsertId());
        }
        return $result;
    }

    public function updateCiudad()
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $Ciudad = $this->getCiudad();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Ciudad=:Ciudad WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Ciudad", $Ciudad, PDO::PARAM_STR);

        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
            //$this->setId($this->db->lastInsertId());
        }
        return $result;
    }

    public function getComentarios()
    {
        $candidato = $this->getCandidato();

        $stmt = $this->db->prepare("SELECT RC.Comentario_Escolaridad, RC.Comentario_Documentos, RC.Comentario_Economia, RC.Comentario_Cliente, RC.Comentario_Cancelado, RC.Comentario_Cohabitan, RC.Comentario_Vivienda, RC.INFONAVIT FROM rh_candidatos RC WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $candidato, PDO::PARAM_INT);
        $stmt->execute();

        $fetch = $stmt->fetchObject();
        return $fetch;
    }

    public function updateComentarioEscolaridad()
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $Comentario_Escolaridad = $this->getComentario_Escolaridad();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Comentario_Escolaridad=:Comentario_Escolaridad WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Comentario_Escolaridad", $Comentario_Escolaridad, PDO::PARAM_STR);

        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }

    public function updateComentarioCohabitan()
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $Comentario_Cohabitan = $this->getComentario_Cohabitan();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Comentario_Cohabitan=:Comentario_Cohabitan WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Comentario_Cohabitan", $Comentario_Cohabitan, PDO::PARAM_STR);

        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }

    public function updateComentarioEconomia()
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $Comentario_Economia = $this->getComentario_Economia();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Comentario_Economia=:Comentario_Economia WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Comentario_Economia", $Comentario_Economia, PDO::PARAM_STR);

        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }

    public function updateComentario_Vivienda()
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $Comentario_Vivienda = $this->getComentario_Vivienda();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Comentario_Vivienda=:Comentario_Vivienda WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Comentario_Vivienda", $Comentario_Vivienda, PDO::PARAM_STR);

        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }

    public function updateComentarioDocumentos()
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $Comentario_Documentos = $this->getComentario_Documentos();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Comentario_Documentos=:Comentario_Documentos WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Comentario_Documentos", $Comentario_Documentos, PDO::PARAM_STR);

        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }

    public function updateINFONAVIT()
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $INFONAVIT = $this->getINFONAVIT();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET INFONAVIT=:INFONAVIT WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":INFONAVIT", $INFONAVIT, PDO::PARAM_INT);

        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }
	
	public function saveRetrasoInv(){
	  $result = false;

        $Justificacion = $this->getJustificacionRetrasoINV();
		$Candidato = $this->getCandidato();
		
        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Justificacion_Retraso_INV=:Justificacion WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Justificacion", $Justificacion, PDO::PARAM_INT);

        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
	}
	
		public function saveRetrasoESE(){
	  $result = false;

        $Justificacion = $this->getJustificacionRetrasoESE();
		$Candidato = $this->getCandidato();
		
        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Justificacion_Retraso_ESE=:Justificacion WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Justificacion", $Justificacion, PDO::PARAM_INT);

        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
	}

    public function saveCancelacion()
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $Estado = $this->getEstado();
        $Fase = $this->getFase();
        $Comentario_Cancelado = $this->getComentario_Cancelado();
        //$justificacionRetrasoESE = $this->getJustificacionRetrasoESE();
        //$justificacionRetrasoINV = $this->getJustificacionRetrasoINV();

		
        if ($Estado == 252)
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Estado=:Estado, Servicio=:Fase, Comentario_Cancelado=:Comentario_Cancelado, Fecha_Entregado=GETDATE() WHERE Candidato=:Candidato");
        else
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Estado=:Estado, Servicio=:Fase, Comentario_Cancelado=:Comentario_Cancelado WHERE Candidato=:Candidato");

		/*
       if ($Estado == 252)
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Estado=:Estado, Servicio=:Fase, Comentario_Cancelado=:Comentario_Cancelado, Fecha_Entregado=GETDATE(), Justificacion_Retraso_ESE=:justificacionEse, Justificacion_Retraso_INV=:justificacionInv WHERE Candidato=:Candidato");
        else
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Estado=:Estado, Servicio=:Fase, Comentario_Cancelado=:Comentario_Cancelado,Justificacion_Retraso_ESE=:justificacionEse, Justificacion_Retraso_INV=:justificacionInv WHERE Candidato=:Candidato");
*/

        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Estado", $Estado, PDO::PARAM_INT);
        $stmt->bindParam(":Fase", $Fase, PDO::PARAM_INT);
        $stmt->bindParam(":Comentario_Cancelado", $Comentario_Cancelado, PDO::PARAM_STR);
		//$stmt->bindParam(":justificacionEse", $justificacionRetrasoESE, PDO::PARAM_STR);
        //$stmt->bindParam(":justificacionInv", $justificacionRetrasoINV, PDO::PARAM_STR);

        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }
	
	public function comprobar_fase_fuera_tiempo () {
        $procedure = "sp_Servicio_FueraDeTiempo";

        $candidato = $this->getCandidato();
        $fase = $this->getFase();

        $stmt = $this->db->prepare("{CALL $procedure(:candidato, :fase)}");
        $stmt->bindParam(":candidato", $candidato, PDO::PARAM_INT);
        $stmt->bindParam(":fase", $fase, PDO::PARAM_INT);

        $stmt->execute();
        $result = $stmt->fetchObject();
        return $result->bandera_fuera_tiempo ;
    }

    public function saveFinalizacion($username = null)
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $Estado = $this->getEstado();
        $Fase = $this->getFase();
        $Comentario_Finalizacion = $this->getComentario_Finalizacion();
		$fecha_actual = $this->getFechaActualSQL();
		

        if ($Fase == 298 || $Fase == 291) {
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Estado=:Estado, Servicio=:Fase, Comentario_Finalizado=:Comentario_Finalizacion, Fecha_Entregado_RAL=:fecha_actual1, Fecha_Entregado=:fecha_actual2 WHERE Candidato=:Candidato");
        } elseif ($Fase == 231) {
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Estado=:Estado, Servicio=:Fase, Comentario_Finalizado=:Comentario_Finalizacion, Fecha_Entregado_INV=:fecha_actual1, Fecha_Entregado=:fecha_actual2, Usuario_Finalizo_INV = :username WHERE Candidato=:Candidato");
        } elseif ($Fase == 232) {
            $Fase = 230;
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Estado=:Estado, Servicio=:Fase, Comentario_Finalizado=:Comentario_Finalizacion, Fecha_Entregado_INV=:fecha_actual1, Fecha_Entregado=:fecha_actual2, Usuario_Finalizo_INV = :username WHERE Candidato=:Candidato");
        } elseif ($Fase == 299) {
            $Fase = 300;
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Estado=:Estado, Servicio=:Fase, Comentario_Finalizado=:Comentario_Finalizacion, Fecha_Entregado_ESE=:fecha_actual1, Fecha_Entregado=:fecha_actual2, Usuario_Finalizo_ESE = :username WHERE Candidato=:Candidato");
        } elseif ($Fase == 230) {
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Estado=:Estado, Servicio=:Fase, Comentario_Finalizado=:Comentario_Finalizacion, Fecha_Entregado_ESE=:fecha_actual1, Fecha_Entregado=:fecha_actual2, Usuario_Finalizo_ESE = :username WHERE Candidato=:Candidato");
        } elseif ($Fase == 300) {
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Estado=:Estado, Servicio=:Fase, Comentario_Finalizado=:Comentario_Finalizacion, Fecha_Entregado_INV=:fecha_actual1, Fecha_Entregado=:fecha_actual2, Usuario_Finalizo_INV = :username WHERE Candidato=:Candidato");
        } elseif ($Fase == 354) {
            $Fase = 355;
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Estado=:Estado, Servicio=:Fase, Comentario_Finalizado=:Comentario_Finalizacion, Fecha_Entregado_INV=:fecha_actual1, Fecha_Entregado=:fecha_actual2, Usuario_Finalizo_INV = :username WHERE Candidato=:Candidato");
        } elseif ($Fase == 355) {
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Estado=:Estado, Servicio=:Fase, Comentario_Finalizado=:Comentario_Finalizacion, Fecha_Entregado_ESE=:fecha_actual1, Fecha_Entregado=:fecha_actual2, Usuario_Finalizo_ESE = :username WHERE Candidato=:Candidato");
        } else {
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Estado=:Estado, Servicio=:Fase, Comentario_Finalizado=:Comentario_Finalizacion, Fecha_Entregado=:fecha_actual1 WHERE Candidato=:Candidato");
        }


        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Estado", $Estado, PDO::PARAM_INT);
        $stmt->bindParam(":Fase", $Fase, PDO::PARAM_INT);
        $stmt->bindParam(":Comentario_Finalizacion", $Comentario_Finalizacion, PDO::PARAM_STR);
		$stmt->bindParam(":username", $username, PDO::PARAM_STR);
		$stmt->bindParam(":fecha_actual1", $fecha_actual, PDO::PARAM_STR);
		$stmt->bindParam(":fecha_actual2", $fecha_actual, PDO::PARAM_STR);

        $flag = $stmt->execute();
		error_log($flag);
        if ($flag)
            $result = true;
        return $result;
    }

    public function saveTerminado($username = null)
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $Fase = $this->getFase();
        $Comentario_Finalizacion = $this->getComentario_Finalizacion();

        if ($Fase == 231) {
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET  Comentario_Finalizado=:Comentario_Finalizacion, Fecha_Entregado_INV=GETDATE(), Usuario_Finalizo_INV = :username WHERE Candidato=:Candidato");
        } elseif ($Fase == 230) {
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Comentario_Finalizado=:Comentario_Finalizacion, Fecha_Entregado_ESE=GETDATE(), Usuario_Finalizo_ESE = :username WHERE Candidato=:Candidato");
        } elseif ($Fase == 299) {
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Comentario_Finalizado=:Comentario_Finalizacion, Fecha_Entregado_ESE=GETDATE(), Usuario_Finalizo_ESE = :username WHERE Candidato=:Candidato");
        } elseif ($Fase == 300) {
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Comentario_Finalizado=:Comentario_Finalizacion, Fecha_Entregado_INV=GETDATE(), Usuario_Finalizo_INV = :username, Servicio=300 WHERE Candidato=:Candidato");
        } elseif ($Fase == 232) {
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Comentario_Finalizado=:Comentario_Finalizacion, Fecha_Entregado_INV=GETDATE(), Usuario_Finalizo_INV = :username WHERE Candidato=:Candidato");
        } elseif ($Fase == 355){
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Comentario_Finalizado=:Comentario_Finalizacion, Fecha_Entregado_ESE=GETDATE(), Usuario_Finalizo_ESE = :username WHERE Candidato=:Candidato");
        } elseif ($Fase == 354){
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Comentario_Finalizado=:Comentario_Finalizacion, Fecha_Entregado_INV=GETDATE(), Usuario_Finalizo_INV = :username, Servicio=355 WHERE Candidato=:Candidato");
        }

        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Comentario_Finalizacion", $Comentario_Finalizacion, PDO::PARAM_STR);
		$stmt->bindParam(":username", $username, PDO::PARAM_STR);

        $flag = $stmt->execute();
		error_log($flag);
        if ($flag)
            $result = true;
        return $result;
    }

    public function saveAvanzar()
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $Estado = $this->getEstado();
        $Fase = $this->getFase();

        if ($Fase == 298) {
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Servicio=299, Fecha_Entregado_RAL=GETDATE() WHERE Candidato=:Candidato");
        } elseif ($Fase == 299) {
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Servicio=300, Fecha_Entregado_INV=GETDATE() WHERE Candidato=:Candidato");
        } elseif ($Fase == 310) {
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Servicio=298 WHERE Candidato=:Candidato");
        } elseif ($Fase == 300) {
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Servicio=324 WHERE Candidato=:Candidato");
        } elseif ($Fase == 353) { //isela -> inv
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Servicio=354 WHERE Candidato=:Candidato");
        } elseif ($Fase == 354) { //inv -> ese
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Servicio=355, Fecha_Entregado_INV=GETDATE() WHERE Candidato=:Candidato");
        } elseif ($Fase == 355) { //ese -> ese + visita
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Servicio=356 WHERE Candidato=:Candidato");
        } 

        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        //$stmt->bindParam(":Estado", $Estado, PDO::PARAM_INT);

        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }

    public function saveServicioSiguienteRAL()
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $Fecha_Solicitud = $this->getFecha_solicitud();
        $Servicio_Solicitado = $this->getServicio_Solicitado();
        $Fase = $this->getFase();
        $Puesto = $this->getPuesto();
        $Ejecutivo = $this->getEjecutivo();
        $Comentario_Cliente = $this->getComentario_Cliente();
        $Nivel = $this->getNivel();
        $tipo_HomeOffice = $this->getTipo_homeoffice();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Fecha=:Fecha, Servicio=:Fase, Servicio_Solicitado=:Servicio_Solicitado, Puesto=:Puesto, Ejecutivo=:Ejecutivo, Comentario_Cliente=:Comentario_Cliente, Estado=250, Fecha_Entregado=NULL,Nivel=:Nivel, tipo_HomeOffice = :tipo_HomeOffice WHERE Candidato=:Candidato");
        $stmt->bindParam(":Fecha", $Fecha_Solicitud, PDO::PARAM_STR);
        $stmt->bindParam(":Servicio_Solicitado", $Servicio_Solicitado, PDO::PARAM_INT);
        $stmt->bindParam(":Puesto", $Puesto, PDO::PARAM_STR);
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->bindParam(":Comentario_Cliente", $Comentario_Cliente, PDO::PARAM_STR);
        $stmt->bindParam(":Fase", $Fase, PDO::PARAM_INT);
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Nivel", $Nivel, PDO::PARAM_INT);
        $stmt->bindParam(":tipo_HomeOffice", $tipo_HomeOffice, PDO::PARAM_INT);

        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }

    public function savePausa()
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $Estado = $this->getEstado();
        $Fase = $this->getFase();
        $Comentario_Pausa = $this->getComentario_Pausa();

        if ($Fase == 298 || $Fase == 291) {
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Estado=:Estado, Comentario_Pausa=:Comentario_Pausa, Fecha_Pausado_RAL=GETDATE() WHERE Candidato=:Candidato");
        } elseif ($Fase == 231 || $Fase == 299) {
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Estado=:Estado, Comentario_Pausa=:Comentario_Pausa, Fecha_Pausado_IL=GETDATE() WHERE Candidato=:Candidato");
        } elseif ($Fase == 230 || $Fase == 300) {
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Estado=:Estado, Comentario_Pausa=:Comentario_Pausa, Fecha_Pausado_ESE=GETDATE() WHERE Candidato=:Candidato");
        }

        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Estado", $Estado, PDO::PARAM_INT);
        $stmt->bindParam(":Comentario_Pausa", $Comentario_Pausa, PDO::PARAM_STR);

        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }

    public function saveReanudar()
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $Estado = $this->getEstado();
        $Fase = $this->getFase();

        if ($Fase == 231 || $Fase == 299)
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Estado=:Estado, Fecha_Reanudado_IL=GETDATE() WHERE Candidato=:Candidato");
        elseif ($Fase == 230 || $Fase == 300)
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Estado=:Estado, Fecha_Reanudado_ESE=GETDATE() WHERE Candidato=:Candidato");

        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Estado", $Estado, PDO::PARAM_INT);

        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }

    public function reactivar()
    {

        $result = false;

        $Candidato = $this->getCandidato();
        //$Estado = $this->getEstado();
        $Fase = $this->getFase();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET 
									  Servicio = :Fase, 
									  Fecha = CASE WHEN Servicio IN (351, 353) THEN GETDATE() ELSE Fecha END,
									  Entrevistador = CASE WHEN Servicio IN (351, 353) THEN NULL ELSE Entrevistador END,
									  Fecha_Entregado = NULL, 
									  Estado = 250, 
									  Reactivado = 2 
									WHERE Candidato = :Candidato");

        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Fase", $Fase, PDO::PARAM_INT);

        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }

    public function eliminar()
    {

        $result = false;

        $Candidato = $this->getCandidato();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Ejecutivo='miguelcasanova', Cliente=6 WHERE Candidato=:Candidato");

        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }
	
	public function cortesia()
    {

        $result = false;

        $Candidato = $this->getCandidato();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Es_Cortesia=1 WHERE Candidato=:Candidato");

        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }

    public function duplicate()
    {
        $result = false;

        $Candidato = $this->getMax() + 1;
        $Folio = $this->getCandidato();

            $stmt = $this->db->prepare("INSERT INTO rh_Candidatos(Candidato, Fecha, Puesto, Ciudad, Ejecutivo, Razon, Estado, Servicio_Solicitado, Servicio, Cliente, Nombre_Cliente, Viatico, Foto, Comentario_Cliente, CC_Cliente, Plaza_Cliente, Factura, Nivel,Candidato_origen,contactado) SELECT :Candidato, GETDATE(), Puesto, Ciudad, Ejecutivo, Razon, Estado, Servicio_Solicitado, Servicio, Cliente, Nombre_Cliente, 0, 0, Comentario_Cliente, CC_Cliente, Plaza_Cliente, '', Nivel,:Candidato_origen,2 FROM rh_Candidatos WHERE Candidato=:Folio");
		
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Folio", $Folio, PDO::PARAM_INT);
		        $stmt->bindParam(":Candidato_origen", $Folio, PDO::PARAM_INT);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
			$this->setCandidato($Candidato);
        }
        return $result;
    }

    public function copiarInfo($duplicado)
    {
        $result = false;

        $Candidato = $this->getCandidato();
        $Folio = $duplicado;

        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Comentario_Documentos=t2.Comentario_Documentos, Comentario_Cohabitan=t2.Comentario_Cohabitan FROM (SELECT * FROM rh_Candidatos WHERE Candidato=:Folio) t2 WHERE	rh_Candidatos.Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Folio", $Folio, PDO::PARAM_INT);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }

    public function updateFactura()
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $Estado = $this->getEstado();
        $Factura = $this->getFactura();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Factura=:Factura, Estado=:Estado WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Factura", $Factura, PDO::PARAM_STR);
        $stmt->bindParam(":Estado", $Estado, PDO::PARAM_INT);

        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
            //$this->setId($this->db->lastInsertId());
        }
        return $result;
    }

    public function updateFoto()
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $Foto = $this->getFoto();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Foto=:Foto WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Foto", $Foto, PDO::PARAM_INT);

        $flag = $stmt->execute();
        if ($flag)
            $result = true;

        return $result;
    }

    public function updateBusquedaRAL()
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $ID_Busqueda_RAL = $this->getID_Busqueda_RAL();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET ID_Busqueda_RAL=:ID_Busqueda_RAL WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":ID_Busqueda_RAL", $ID_Busqueda_RAL, PDO::PARAM_INT);

        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }

    public function updateIL()
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $IL = $this->getIL();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET IL=:IL WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":IL", $IL, PDO::PARAM_INT);

        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }

    public function updateESE()
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $ESE = $this->getESE();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET ESE=:ESE WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":ESE", $ESE, PDO::PARAM_INT);

        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }

    public function updateARAL()
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $A_RAL = $this->getA_RAL();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET A_RAL=:A_RAL WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":A_RAL", $A_RAL, PDO::PARAM_INT);

        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }

    public function getTotalServiciosPorDia()
    {
        $Fecha = $this->getFecha_solicitud();
        /* $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE CONVERT(date, Fecha)=CONVERT(date, :Fecha) AND Ejecutivo<>'miguelcasanova' AND Estado<>257 AND Estado<>258 AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND Servicio_Solicitado=230 AND Servicio=230 AND Estado<252)"); */
        $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE CONVERT(date, Fecha)=CONVERT(date, :Fecha) AND Ejecutivo<>'miguelcasanova' AND Estado<>257 AND Estado<>258 AND ESE IS NULL AND IL IS NULL and (replicado<>2 OR replicado is null)");
        $stmt->bindParam(":Fecha", $Fecha, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }

    public function getTotalRALESPorDia()
    {
        $Fecha = $this->getFecha_solicitud();
        $procedure = 'sp_TotalRALES_x_Dia';
        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE CONVERT(date, Fecha)=CONVERT(date, :Fecha) AND Ejecutivo<>'miguelcasanova' AND (Servicio_Solicitado=298 OR Servicio_Solicitado=291 OR Servicio_Solicitado=328) AND ESE IS NULL AND IL IS NULL and (replicado<>2 OR replicado is null)");
        $stmt = $this->db->prepare("{CALL $procedure(:Fecha)}");
        $stmt->bindParam(":Fecha", $Fecha, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }
	
	 public function getTotalISELASPorDia()
    {
        $Fecha = $this->getFecha_solicitud();
        $procedure = 'sp_TotalISELAS_x_Dia';
        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE CONVERT(date, Fecha)=CONVERT(date, :Fecha) AND Ejecutivo<>'miguelcasanova' AND (Servicio_Solicitado=352) AND ESE IS NULL AND IL IS NULL and (replicado<>2 OR replicado is null)");
        $stmt = $this->db->prepare("{CALL $procedure(:Fecha)}");
        $stmt->bindParam(":Fecha", $Fecha, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }

    public function getTotalInvPorDia()
    {
        $Fecha = $this->getFecha_solicitud();
        $procedure = 'sp_TotalInv_x_Dia';
        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE CONVERT(date, Fecha)=CONVERT(date, :Fecha) AND Ejecutivo<>'miguelcasanova' AND Servicio_Solicitado=231 and (replicado<>2 OR replicado is null)");
        $stmt = $this->db->prepare("{CALL $procedure(:Fecha)}");
        $stmt->bindParam(":Fecha", $Fecha, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }

	  public function getTotalVDPorDia()
    {
        $Fecha = $this->getFecha_solicitud();
        $procedure = 'sp_TotalVD_x_Dia';
        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE CONVERT(date, Fecha)=CONVERT(date, :Fecha) AND Ejecutivo<>'miguelcasanova' AND Servicio_Solicitado=350 and (replicado<>2 OR replicado is null)");
        $stmt = $this->db->prepare("{CALL $procedure(:Fecha)}");
        $stmt->bindParam(":Fecha", $Fecha, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }
	
    public function getTotalESESPorDia()
    {
        $Fecha = $this->getFecha_solicitud();
        $procedure = 'sp_TotalESE_x_Dia';
        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE CONVERT(date, Fecha)=CONVERT(date, :Fecha) AND Ejecutivo<>'miguelcasanova' AND (Servicio_Solicitado=230) AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND Servicio_Solicitado=230  AND Servicio=230 AND Estado<252) and (replicado<>2 OR replicado is null)");
        $stmt = $this->db->prepare("{CALL $procedure(:Fecha)}");
        $stmt->bindParam(":Fecha", $Fecha, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }


    public function getTotalESESOIPorDia()
    {
        $Fecha = $this->getFecha_solicitud();
        $procedure = 'sp_TotalESESOI_x_Dia';
        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE CONVERT(date, Fecha)=CONVERT(date, :Fecha) AND Ejecutivo<>'miguelcasanova' AND (Servicio_Solicitado=340) AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND Servicio_Solicitado=340 AND Servicio=340 AND Estado<252) and (replicado<>2 OR replicado is null)");
        $stmt = $this->db->prepare("{CALL $procedure(:Fecha)}");
        $stmt->bindParam(":Fecha", $Fecha, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }
    public function getTotalESESMARTPorDia()
    {
        $Fecha = $this->getFecha_solicitud();
        $procedure = 'sp_TotalESESMART_x_Dia';
        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE CONVERT(date, Fecha)=CONVERT(date, :Fecha) AND Ejecutivo<>'miguelcasanova' AND (Servicio_Solicitado=341) AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND Servicio_Solicitado=341  AND Servicio=230 AND Estado<252) and (replicado<>2 OR replicado is null)");
        $stmt = $this->db->prepare("{CALL $procedure(:Fecha)}");
        $stmt->bindParam(":Fecha", $Fecha, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }


    public function getTotalServiciosPorDiaYEjecutivo()
    {
        $Fecha = $this->getFecha_solicitud();
        $Ejecutivo = $this->getEjecutivo();
        $procedure = 'sp_TotalServicios_x_DiaYEjecutivo';
        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE CONVERT(date, Fecha)=CONVERT(date, :Fecha) AND Estado<>257 AND Estado<>258 AND Ejecutivo=:Ejecutivo AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND Servicio_Solicitado=230 AND Servicio=230 AND Estado<252) and (replicado<>2 OR replicado is null)");
        $stmt = $this->db->prepare("{CALL $procedure(:Fecha, :Ejecutivo)}");
        $stmt->bindParam(":Fecha", $Fecha, PDO::PARAM_STR);
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }

    public function getTotalRALESPorDiaYEjecutivo()
    {
        $Fecha = $this->getFecha_solicitud();
        $Ejecutivo = $this->getEjecutivo();
        $procedure = 'sp_TotalRALES_X_DiaYEjecutivo';
        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE CONVERT(date, Fecha)=CONVERT(date, :Fecha) AND Servicio_Solicitado=298 AND Estado<>257 AND Estado<>258 AND Ejecutivo=:Ejecutivo");
        $stmt = $this->db->prepare("{CALL $procedure(:Fecha, :Ejecutivo)}");
        $stmt->bindParam(":Fecha", $Fecha, PDO::PARAM_STR);
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }

    public function getTotalInvPorDiaYEjecutivo()
    {
        $Fecha = $this->getFecha_solicitud();
        $Ejecutivo = $this->getEjecutivo();
        $procedure = 'sp_TotalInv_X_DiaYEjecutivo';
        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE CONVERT(date, Fecha)=CONVERT(date, :Fecha) AND Servicio_Solicitado=231 AND Estado<>257 AND Estado<>258 AND Ejecutivo=:Ejecutivo");
        $stmt = $this->db->prepare("{CALL $procedure(:Fecha, :Ejecutivo)}");
        $stmt->bindParam(":Fecha", $Fecha, PDO::PARAM_STR);
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }
    public function getTotalESESPorDiaYEjecutivo()
    {
        $Fecha = $this->getFecha_solicitud();
        $Ejecutivo = $this->getEjecutivo();
        $procedure = 'sp_TotalESE_X_DiaYEjecutivo';
        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE CONVERT(date, Fecha)=CONVERT(date, :Fecha) AND (Servicio_Solicitado=230 ) AND Estado<>257 AND Estado<>258 AND Ejecutivo=:Ejecutivo AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND(Servicio_Solicitado=230) AND Servicio=230 AND Estado<252)");
        $stmt = $this->db->prepare("{CALL $procedure(:Fecha, :Ejecutivo)}");
        $stmt->bindParam(":Fecha", $Fecha, PDO::PARAM_STR);
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }


    public function getTotalESESOIPorDiaYEjecutivo()
    {
        $Fecha = $this->getFecha_solicitud();
        $Ejecutivo = $this->getEjecutivo();
        $procedure = 'sp_TotalESESOI_X_DiaYEjecutivo';
        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE CONVERT(date, Fecha)=CONVERT(date, :Fecha) AND (Servicio_Solicitado=340 ) AND Estado<>257 AND Estado<>258 AND Ejecutivo=:Ejecutivo AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND(Servicio_Solicitado=340) AND Servicio=340 AND Estado<252)");
        $stmt = $this->db->prepare("{CALL $procedure(:Fecha, :Ejecutivo)}");
        $stmt->bindParam(":Fecha", $Fecha, PDO::PARAM_STR);
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }

    public function getTotalESESMARTPorDiaYEjecutivo()
    {
        $Fecha = $this->getFecha_solicitud();
        $Ejecutivo = $this->getEjecutivo();
        $procedure = 'sp_TotalESESMART_X_DiaYEjecutivo';
        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE CONVERT(date, Fecha)=CONVERT(date, :Fecha) AND (Servicio_Solicitado=341) AND Estado<>257 AND Estado<>258 AND Ejecutivo=:Ejecutivo AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND(Servicio_Solicitado=341) AND Servicio=341    AND Estado<252)");
        $stmt = $this->db->prepare("{CALL $procedure(:Fecha, :Ejecutivo)}");
        $stmt->bindParam(":Fecha", $Fecha, PDO::PARAM_STR);
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }
    public function getTotalServiciosEnProceso()
    {
        $procedure = 'sp_TotalServiciosEnProceso';
        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE Ejecutivo<>'miguelcasanova' AND Estado < 252 AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND Servicio_Solicitado=230 AND Servicio=230 AND Estado<252) and (replicado<>2 OR replicado is null)");
        $stmt = $this->db->prepare("{CALL $procedure}");
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }

    public function getTotalRALESEnProceso()
    {
        $procedure = 'sp_TotalRALESEnProceso';
        // $stmt = $this->db->prepare("SELECT COUNT(c.Candidato) AS total FROM rh_Candidatos c INNER JOIN rh_Candidatos_Datos d ON c.Candidato=d.Candidato WHERE Ejecutivo<>'miguelcasanova' AND Servicio_Solicitado=298 AND Estado < 252 and (replicado<>2 OR replicado is null)");
        $stmt = $this->db->prepare("{CALL $procedure}");
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }

	
    public function getTotalIselaESEnProceso()
    {
        $procedure = 'sp_TotalIselaEnProceso';
        // $stmt = $this->db->prepare("SELECT COUNT(c.Candidato) AS total FROM rh_Candidatos c INNER JOIN rh_Candidatos_Datos d ON c.Candidato=d.Candidato WHERE Ejecutivo<>'miguelcasanova' AND Servicio_Solicitado=352 AND Estado < 254 and (replicado<>2 OR replicado is null)");
        $stmt = $this->db->prepare("{CALL $procedure}");
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }
	
    public function getTotalInvEnProceso()
    {
        $procedure = 'sp_TotalInvEnProceso';
        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE Ejecutivo<>'miguelcasanova' AND Servicio_Solicitado=231 AND Estado < 252 and (replicado<>2 OR replicado is null)");
        $stmt = $this->db->prepare("{CALL $procedure}");
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }

  public function getTotalESESEnProceso()
    {
        $procedure = 'sp_TotalESESEnProceso';
        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE Ejecutivo<>'miguelcasanova' AND (Servicio_Solicitado=230 or Servicio_Solicitado=323  or Servicio_Solicitado=340 or Servicio_Solicitado=341) AND Estado < 252 AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND (Servicio_Solicitado=230 or Servicio_Solicitado=323  or Servicio_Solicitado=340 or Servicio_Solicitado=341)  AND Estado<252) and (replicado<>2 OR replicado is null)");
        $stmt = $this->db->prepare("{CALL $procedure}");
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }

  
    public function getTotalVDEnProceso()
    {
        $procedure = 'sp_TotalVDEnProceso';
        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE Ejecutivo<>'miguelcasanova' AND (Servicio_Solicitado=350) AND Estado < 252 AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND (Servicio_Solicitado=350)  AND Estado<252) and (replicado<>2 OR replicado is null)");
        $stmt = $this->db->prepare("{CALL $procedure}");
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }





    public function getTotalServiciosEnProcesoEjecutivo()
    {
        $procedure = 'sp_TotalServiciosEnProceso_x_Ejecutivo';
        $Ejecutivo = $this->getEjecutivo();
        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE Estado < 252 AND Ejecutivo=:Ejecutivo AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND Servicio_Solicitado=230 AND Servicio=230 AND Estado<252)");
        $stmt = $this->db->prepare("{CALL $procedure(:Ejecutivo)}");
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }

    public function getTotalRALESEnProcesoEjecutivo()
    {
        $procedure = 'sp_TotalRALESEnProceso_x_Ejecutivo';
        $Ejecutivo = $this->getEjecutivo();
        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE Servicio_Solicitado=298 AND Estado < 252 AND Ejecutivo=:Ejecutivo");
        $stmt = $this->db->prepare("{CALL $procedure(:Ejecutivo)}");
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }

    public function getTotalInvEnProcesoEjecutivo()
    {
        $Ejecutivo = $this->getEjecutivo();
        $procedure = 'sp_TotalInvEnProceso_x_Ejecutivo';
        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE Servicio_Solicitado=231 AND Estado < 252 AND Ejecutivo=:Ejecutivo");
        $stmt = $this->db->prepare("{CALL $procedure(:Ejecutivo)}");
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }

    public function getTotalESESEnProcesoEjecutivo()
    {
        $Ejecutivo = $this->getEjecutivo();
        $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE (Servicio_Solicitado=230 or Servicio_Solicitado=340 or Servicio_Solicitado=341) AND Estado < 252 AND Ejecutivo=:Ejecutivo AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND (Servicio_Solicitado=230 or Servicio_Solicitado=340 or Servicio_Solicitado=341) AND Servicio=230 AND Estado<252)");
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }


    public function getTotalServiciosSemana()
    {
        $procedure = 'sp_TotalServiciosSemana';
        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE Ejecutivo<>'miguelcasanova' AND Estado<>257 AND Estado<>258 AND YEAR(Fecha)=YEAR(GETDATE()) AND  DATEPART(WEEK, Fecha) = DATEPART(WEEK, GETDATE()) AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND Servicio_Solicitado=230 AND Servicio=230 AND Estado<252) and (replicado<>2 OR replicado is null)");
        $stmt = $this->db->prepare("{CALL $procedure}");
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }

    public function getTotalRALESSemana()
    {
        $procedure = 'sp_TotalRALESSemana';
        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE Ejecutivo<>'miguelcasanova' AND Servicio_Solicitado=298 AND Estado<>257 AND Estado<>258 AND YEAR(Fecha)=YEAR(GETDATE()) AND  DATEPART(WEEK, Fecha) = DATEPART(WEEK, GETDATE()) and (replicado<>2 OR replicado is null)");
        $stmt = $this->db->prepare("{CALL $procedure}");
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }

    public function getTotalInvSemana()
    {
        $procedure = 'sp_TotalInvSemana';
        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE Ejecutivo<>'miguelcasanova' AND Servicio_Solicitado=231 AND Estado<>257 AND Estado<>258 AND YEAR(Fecha)=YEAR(GETDATE()) AND  DATEPART(WEEK, Fecha) = DATEPART(WEEK, GETDATE()) and (replicado<>2 OR replicado is null)");
        $stmt = $this->db->prepare("{CALL $procedure}");
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }

    public function getTotalESESSemana()
    {
        $procedure = 'sp_TotalESESSemana';
        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE Ejecutivo<>'miguelcasanova' AND (Servicio_Solicitado=230 or Servicio_Solicitado=340 or Servicio_Solicitado=341) AND Estado<>257 AND Estado<>258 AND YEAR(Fecha)=YEAR(GETDATE()) AND  DATEPART(WEEK, Fecha) = DATEPART(WEEK, GETDATE()) AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND (Servicio_Solicitado=230 or Servicio_Solicitado=340 or Servicio_Solicitado=341) AND Servicio=230 AND Estado<252) and (replicado<>2 OR replicado is null)");
        $stmt = $this->db->prepare("{CALL $procedure}");
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }

    public function getTotalServiciosSemanaEjecutivo()
    {
        $Ejecutivo = $this->getEjecutivo();
        $procedure = 'sp_TotalServiciosSemana_x_Ejecutivo';
        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE Estado<>257 AND Estado<>258 AND Ejecutivo=:Ejecutivo AND YEAR(Fecha)=YEAR(GETDATE()) AND  DATEPART(WEEK, Fecha) = DATEPART(WEEK, GETDATE()) AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND Servicio_Solicitado=230 AND Servicio=230 AND Estado<252)");
        $stmt = $this->db->prepare("{CALL $procedure(:Ejecutivo)}");
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }

    public function getTotalRALESSemanaEjecutivo()
    {
        $Ejecutivo = $this->getEjecutivo();
        $procedure = 'sp_TotalRALESSemana_x_Ejecutivo';
        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE Servicio_Solicitado=298 AND Estado<>257 AND Estado<>258 AND Ejecutivo=:Ejecutivo AND YEAR(Fecha)=YEAR(GETDATE()) AND  DATEPART(WEEK, Fecha) = DATEPART(WEEK, GETDATE())");
        $stmt = $this->db->prepare("{CALL $procedure(:Ejecutivo)}");
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }

    public function getTotalInvSemanaEjecutivo()
    {
        $Ejecutivo = $this->getEjecutivo();
        $procedure = 'sp_TotalInvSemana_x_Ejecutivo';
        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE Servicio_Solicitado=231 AND Estado<>257 AND Estado<>258 AND Ejecutivo=:Ejecutivo AND YEAR(Fecha)=YEAR(GETDATE()) AND  DATEPART(WEEK, Fecha) = DATEPART(WEEK, GETDATE())");
        $stmt = $this->db->prepare("{CALL $procedure(:Ejecutivo)}");
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }


    public function getTotalESESSemanaEjecutivo()
    {
        $Ejecutivo = $this->getEjecutivo();
        $procedure = 'sp_TotalESESSemana_x_Ejecutivo';
        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE (Servicio_Solicitado=230 or Servicio_Solicitado=340 or Servicio_Solicitado=341) AND Estado<>257 AND Estado<>258 AND Ejecutivo=:Ejecutivo AND YEAR(Fecha)=YEAR(GETDATE()) AND  DATEPART(WEEK, Fecha) = DATEPART(WEEK, GETDATE()) AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND (Servicio_Solicitado=230 or Servicio_Solicitado=340 or Servicio_Solicitado=341) AND Servicio=230 AND Estado<252)");
        $stmt = $this->db->prepare("{CALL $procedure(:Ejecutivo)}");
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }

    public function getTotalServiciosMes()
    {
        $procedure = 'sp_TotalServiciosMes';
        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE Ejecutivo<>'miguelcasanova' AND Estado<>257 AND Estado<>258 AND YEAR(Fecha)=YEAR(GETDATE()) AND MONTH(Fecha)=MONTH(GETDATE()) AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND Servicio_Solicitado=230 AND Servicio=230 AND Estado<252) and (replicado<>2 OR replicado is null)");
        $stmt = $this->db->prepare("{CALL $procedure}");
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }

    public function getTotalRALESMes()
    {
        $procedure = 'sp_TotalRALESMes';
        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE Ejecutivo<>'miguelcasanova' AND (Servicio_Solicitado=298 OR Servicio_Solicitado=291 OR Servicio_Solicitado=328) AND Estado<>257 AND Estado<>258 AND YEAR(Fecha)=YEAR(GETDATE()) AND MONTH(Fecha)=MONTH(GETDATE()) and (replicado<>2 OR replicado is null)");
        $stmt = $this->db->prepare("{CALL $procedure}");
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }

    public function getTotalInvMes()
    {
        $procedure = 'sp_TotalInvMes';
        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE Ejecutivo<>'miguelcasanova' AND Servicio_Solicitado=231 AND Estado<>257 AND Estado<>258 AND YEAR(Fecha)=YEAR(GETDATE()) AND MONTH(Fecha)=MONTH(GETDATE()) and (replicado<>2 OR replicado is null)");
        $stmt = $this->db->prepare("{CALL $procedure}");
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }


    public function getTotalESESMes()
    {
        $procedure = 'sp_TotalESESMes';
        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE Ejecutivo<>'miguelcasanova' AND (Servicio_Solicitado=230 or Servicio_Solicitado=340 or Servicio_Solicitado=341)AND Estado<>257 AND Estado<>258 AND YEAR(Fecha)=YEAR(GETDATE()) AND MONTH(Fecha)=MONTH(GETDATE()) AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND (Servicio_Solicitado=230 or Servicio_Solicitado=340 or Servicio_Solicitado=341) AND Estado<252) and (replicado<>2 OR replicado is null)");
        $stmt = $this->db->prepare("{CALL $procedure}");
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }



    public function getTotalServiciosMesEjecutivo()
    {
        $Ejecutivo = $this->getEjecutivo();
        $procedure = 'sp_TotalServiciosMes_x_Ejecutivo';

        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE Estado<>257 AND Estado<>258 AND Ejecutivo=:Ejecutivo AND YEAR(Fecha)=YEAR(GETDATE()) AND MONTH(Fecha)=MONTH(GETDATE()) AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND Servicio_Solicitado=230 AND Servicio=230 AND Estado<252)");
        $stmt = $this->db->prepare("{CALL $procedure(:Ejecutivo)}");
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }

    public function getTotalRALESMesEjecutivo()
    {
        $Ejecutivo = $this->getEjecutivo();
        $procedure = 'sp_TotalRALESMes_x_Ejecutivo';

        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE Servicio_Solicitado=298 AND Estado<>257 AND Estado<>258 AND Ejecutivo=:Ejecutivo AND YEAR(Fecha)=YEAR(GETDATE()) AND MONTH(Fecha)=MONTH(GETDATE())");
        $stmt = $this->db->prepare("{CALL $procedure(:Ejecutivo)}");
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }

    public function getTotalInvMesEjecutivo()
    {
        $Ejecutivo = $this->getEjecutivo();
        $procedure = 'sp_TotalInvMes_x_Ejecutivo';
        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE Servicio_Solicitado=231 AND Estado<>257 AND Estado<>258 AND Ejecutivo=:Ejecutivo AND YEAR(Fecha)=YEAR(GETDATE()) AND MONTH(Fecha)=MONTH(GETDATE())");
        $stmt = $this->db->prepare("{CALL $procedure(:Ejecutivo)}");
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }

    public function getTotalESESMesEjecutivo()
    {
        $Ejecutivo = $this->getEjecutivo();
        $procedure = 'sp_TotalESESMes_x_Ejecutivo';
        // $stmt = $this->db->prepare("SELECT COUNT(Candidato) AS total FROM rh_Candidatos WHERE (Servicio_Solicitado=230 or Servicio_Solicitado=340 or Servicio_Solicitado=341) AND Estado<>257 AND Estado<>258 AND Ejecutivo=:Ejecutivo AND YEAR(Fecha)=YEAR(GETDATE()) AND MONTH(Fecha)=MONTH(GETDATE()) AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND (Servicio_Solicitado=230 or Servicio_Solicitado=340 or Servicio_Solicitado=341) AND Servicio=230 AND Estado<252)");
        $stmt = $this->db->prepare("{CALL $procedure(:Ejecutivo)}");
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }

    public function getServiciosSolicitadosPorClientesHoy()
    {
        $procedure = 'sp_ServiciosSolicitados_X_ClientesHoy';
        // $stmt = $this->db->prepare("SELECT RVA.Nombre_Cliente, 
        // SUM(case when RC.Servicio_Solicitado = 298 Or RC.Servicio_Solicitado = 291  Or RC.Servicio_Solicitado = 328  then 1 else 0 end) AS No_RAL, 
        // SUM(case when RC.Servicio_Solicitado = 299 Or RC.Servicio_Solicitado = 231 then 1 else 0 end) AS No_INV, 
        // SUM(case when RC.Servicio_Solicitado = 300 Or RC.Servicio_Solicitado = 230 Or RC.Servicio_Solicitado = 340 Or RC.Servicio_Solicitado = 341 then 1 else 0 end) AS No_ESE, 
        // COUNT(DISTINCT(Candidato)) AS No_Servicios 
        // FROM rh_Candidatos RC INNER JOIN rh_Ventas_Alta RVA ON RC.Cliente=RVA.Cliente 
        // WHERE CONVERT(date, Fecha)=CONVERT(date, GETDATE()) AND Ejecutivo<>'miguelcasanova' AND Estado<>257 AND Estado<>258 GROUP BY RVA.Nombre_Cliente ORDER BY No_Servicios DESC");
        $stmt = $this->db->prepare("{CALL $procedure}");
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosSolicitadosPorClientesYEjecutivoHoy()
    {
        $Ejecutivo = $this->getEjecutivo();

         $procedure = 'sp_ServiciosSolicitados_X_ClientesYEjecutivoHoy';

        // $stmt = $this->db->prepare("SELECT RVA.Nombre_Cliente, SUM(case when RC.Servicio_Solicitado = 298 Or RC.Servicio_Solicitado = 291 then 1 else 0 end) AS No_RAL, SUM(case when RC.Servicio_Solicitado = 299 Or RC.Servicio_Solicitado = 231 then 1 else 0 end) AS No_INV, SUM(case when RC.Servicio_Solicitado = 300 Or RC.Servicio_Solicitado = 230 then 1 else 0 end) AS No_ESE, COUNT(DISTINCT(Candidato)) AS No_Servicios FROM rh_Candidatos RC INNER JOIN rh_Ventas_Alta RVA ON RC.Cliente=RVA.Cliente WHERE CONVERT(date, Fecha)=CONVERT(date, GETDATE()) AND Ejecutivo=:Ejecutivo AND Estado<>257 AND Estado<>258 GROUP BY RVA.Nombre_Cliente ORDER BY No_Servicios DESC");
        $stmt = $this->db->prepare("{CALL $procedure(:Ejecutivo)}");
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosSolicitadosPorClientesEnProceso()
    {
        $procedure = 'sp_ServiciosSolicitados_X_ClientesEnProceso';
        // $stmt = $this->db->prepare("SELECT RVA.Nombre_Cliente, SUM(case when RC.Servicio_Solicitado = 298 Or RC.Servicio_Solicitado = 291 then 1 else 0 end) AS No_RAL, SUM(case when RC.Servicio_Solicitado = 299 Or RC.Servicio_Solicitado = 231 then 1 else 0 end) AS No_INV, SUM(case when RC.Servicio_Solicitado = 300 Or RC.Servicio_Solicitado = 230 then 1 else 0 end) AS No_ESE, COUNT(DISTINCT(Candidato)) AS No_Servicios FROM rh_Candidatos RC INNER JOIN rh_Ventas_Alta RVA ON RC.Cliente=RVA.Cliente WHERE Ejecutivo<>'miguelcasanova' AND Estado < 252 GROUP BY RVA.Nombre_Cliente ORDER BY No_Servicios DESC");
        $stmt = $this->db->prepare("{CALL $procedure}");
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosSolicitadosPorClientesYEjecutivoEnProceso()
    {
        $Ejecutivo = $this->getEjecutivo();

        $procedure = 'sp_ServiciosSolicitados_x_ClientesYEjecutivoEnProceso';
        // $stmt = $this->db->prepare("SELECT RVA.Nombre_Cliente, SUM(case when RC.Servicio_Solicitado = 298 Or RC.Servicio_Solicitado = 291 then 1 else 0 end) AS No_RAL, SUM(case when RC.Servicio_Solicitado = 299 Or RC.Servicio_Solicitado = 231 then 1 else 0 end) AS No_INV, SUM(case when RC.Servicio_Solicitado = 300 Or RC.Servicio_Solicitado = 230 then 1 else 0 end) AS No_ESE, COUNT(DISTINCT(Candidato)) AS No_Servicios FROM rh_Candidatos RC INNER JOIN rh_Ventas_Alta RVA ON RC.Cliente=RVA.Cliente WHERE Ejecutivo=:Ejecutivo AND Estado < 252 GROUP BY RVA.Nombre_Cliente ORDER BY No_Servicios DESC");
        $stmt = $this->db->prepare("{CALL $procedure(:Ejecutivo)}");
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosSolicitadosPorClientesSemana()
    {
        $procedure = 'sp_ServiciosSolicitados_x_ClientesSemana';
        // $stmt = $this->db->prepare("SELECT RVA.Nombre_Cliente, SUM(case when RC.Servicio_Solicitado = 298 Or RC.Servicio_Solicitado = 291 then 1 else 0 end) AS No_RAL, SUM(case when RC.Servicio_Solicitado = 299 Or RC.Servicio_Solicitado = 231 then 1 else 0 end) AS No_INV, SUM(case when RC.Servicio_Solicitado = 300 Or RC.Servicio_Solicitado = 230 then 1 else 0 end) AS No_ESE, COUNT(DISTINCT(Candidato)) AS No_Servicios FROM rh_Candidatos RC INNER JOIN rh_Ventas_Alta RVA ON RC.Cliente=RVA.Cliente WHERE YEAR(Fecha)=YEAR(GETDATE()) AND  DATEPART(WEEK, Fecha) = DATEPART(WEEK, GETDATE()) AND Ejecutivo<>'miguelcasanova' AND Estado<>257 AND Estado<>258  and (replicado<>2 OR replicado is null) GROUP BY RVA.Nombre_Cliente ORDER BY No_Servicios DESC");
        $stmt = $this->db->prepare("{CALL $procedure}");
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosSolicitadosPorClientesYEjecutivoSemana()
    {
        $Ejecutivo = $this->getEjecutivo();

        $procedure = 'sp_ServiciosSolicitados_x_ClientesYEjecutivoSemana';
        // $stmt = $this->db->prepare("SELECT RVA.Nombre_Cliente, SUM(case when RC.Servicio_Solicitado = 298 Or RC.Servicio_Solicitado = 291 then 1 else 0 end) AS No_RAL, SUM(case when RC.Servicio_Solicitado = 299 Or RC.Servicio_Solicitado = 231 then 1 else 0 end) AS No_INV, SUM(case when RC.Servicio_Solicitado = 300 Or RC.Servicio_Solicitado = 230 then 1 else 0 end) AS No_ESE, COUNT(DISTINCT(Candidato)) AS No_Servicios FROM rh_Candidatos RC INNER JOIN rh_Ventas_Alta RVA ON RC.Cliente=RVA.Cliente WHERE YEAR(Fecha)=YEAR(GETDATE()) AND  DATEPART(WEEK, Fecha) = DATEPART(WEEK, GETDATE()) AND Ejecutivo=:Ejecutivo AND Estado<>257 AND Estado<>258 GROUP BY RVA.Nombre_Cliente ORDER BY No_Servicios DESC");
        $stmt = $this->db->prepare("{CALL $procedure(:Ejecutivo)}");
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosSolicitadosPorClientesMes()
    {
        $procedure = 'sp_ServiciosSolicitados_x_ClientesMes';
        // $stmt = $this->db->prepare("SELECT RVA.Nombre_Cliente, SUM(case when RC.Servicio_Solicitado = 298 Or RC.Servicio_Solicitado = 291 then 1 else 0 end) AS No_RAL, SUM(case when RC.Servicio_Solicitado = 299 Or RC.Servicio_Solicitado = 231 then 1 else 0 end) AS No_INV, SUM(case when RC.Servicio_Solicitado = 300 Or RC.Servicio_Solicitado = 230 then 1 else 0 end) AS No_ESE, COUNT(DISTINCT(Candidato)) AS No_Servicios FROM rh_Candidatos RC INNER JOIN rh_Ventas_Alta RVA ON RC.Cliente=RVA.Cliente WHERE YEAR(Fecha)=YEAR(GETDATE()) AND MONTH(Fecha) = MONTH(GETDATE()) AND Ejecutivo<>'miguelcasanova' AND Estado<>257 AND Estado<>258  and (replicado<>2 OR replicado is null) GROUP BY RVA.Nombre_Cliente ORDER BY No_Servicios DESC");
        $stmt = $this->db->prepare("{CALL $procedure}");
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosSolicitadosPorClientesYEjecutivoMes()
    {
        $Ejecutivo = $this->getEjecutivo();
        $procedure = 'sp_ServiciosSolicitados_x_ClientesYEjecutivoMes';

        // $stmt = $this->db->prepare("SELECT RVA.Nombre_Cliente, SUM(case when RC.Servicio_Solicitado = 298 Or RC.Servicio_Solicitado = 291 then 1 else 0 end) AS No_RAL, SUM(case when RC.Servicio_Solicitado = 299 Or RC.Servicio_Solicitado = 231 then 1 else 0 end) AS No_INV, SUM(case when RC.Servicio_Solicitado = 300 Or RC.Servicio_Solicitado = 230 then 1 else 0 end) AS No_ESE, COUNT(DISTINCT(Candidato)) AS No_Servicios FROM rh_Candidatos RC INNER JOIN rh_Ventas_Alta RVA ON RC.Cliente=RVA.Cliente WHERE YEAR(Fecha)=YEAR(GETDATE()) AND MONTH(Fecha) = MONTH(GETDATE()) AND Ejecutivo=:Ejecutivo AND Estado<>257 AND Estado<>258 GROUP BY RVA.Nombre_Cliente ORDER BY No_Servicios DESC");
        $stmt = $this->db->prepare("{CALL $procedure(:Ejecutivo)}");
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }


    public function getServiciosSolicitadosPorCCHoy()
    {
        $procedure = 'sp_ServiciosSolicitados_X_CCHoy';
        // $stmt = $this->db->prepare("SELECT RVA.Centro_Costos, 
        // SUM(case when RC.Servicio_Solicitado = 298 Or RC.Servicio_Solicitado = 291 Or RC.Servicio_Solicitado = 328 then 1 else 0 end) AS No_RAL, 
        // SUM(case when RC.Servicio_Solicitado = 299 Or RC.Servicio_Solicitado = 231 then 1 else 0 end) AS No_INV, 
        // SUM(case when RC.Servicio_Solicitado = 300 Or RC.Servicio_Solicitado = 230 Or RC.Servicio_Solicitado = 340 Or RC.Servicio_Solicitado = 341 then 1 else 0 end) AS No_ESE, 
        // COUNT(DISTINCT(Candidato)) AS No_Servicios FROM rh_Candidatos RC INNER JOIN rh_Ventas_Alta RVA ON RC.Cliente=RVA.Cliente WHERE CONVERT(date, Fecha)=CONVERT(date, GETDATE()) AND Ejecutivo<>'miguelcasanova' AND Estado<>257 AND Estado<>258  and (replicado<>2 OR replicado is null) GROUP BY RVA.Centro_Costos ORDER BY No_Servicios DESC");
        $stmt = $this->db->prepare("{CALL $procedure}");
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosSolicitadosPorCCYEjecutivoHoy()
    {
        $Ejecutivo = $this->getEjecutivo();

        $procedure = 'sp_ServiciosSolicitados_X_CCYEjecutivoHoy';
        // $stmt = $this->db->prepare("SELECT RVA.Centro_Costos, SUM(case when RC.Servicio_Solicitado = 298 Or RC.Servicio_Solicitado = 291 then 1 else 0 end) AS No_RAL, SUM(case when RC.Servicio_Solicitado = 299 Or RC.Servicio_Solicitado = 231 then 1 else 0 end) AS No_INV, SUM(case when RC.Servicio_Solicitado = 300 Or RC.Servicio_Solicitado = 230 then 1 else 0 end) AS No_ESE, COUNT(DISTINCT(Candidato)) AS No_Servicios FROM rh_Candidatos RC INNER JOIN rh_Ventas_Alta RVA ON RC.Cliente=RVA.Cliente WHERE CONVERT(date, Fecha)=CONVERT(date, GETDATE()) AND Ejecutivo=:Ejecutivo AND Estado<>257 AND Estado<>258 GROUP BY RVA.Centro_Costos ORDER BY No_Servicios DESC");
        $stmt = $this->db->prepare("{CALL $procedure(:Ejecutivo)}");
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosSolicitadosPorCCEnProceso()
    {
        $procedure = 'sp_ServiciosSolicitados_x_CCEnProceso';
        // $stmt = $this->db->prepare("SELECT RVA.Centro_Costos, SUM(case when RC.Servicio_Solicitado = 298 Or RC.Servicio_Solicitado = 291 then 1 else 0 end) AS No_RAL, SUM(case when RC.Servicio_Solicitado = 299 Or RC.Servicio_Solicitado = 231 then 1 else 0 end) AS No_INV, SUM(case when RC.Servicio_Solicitado = 300 Or RC.Servicio_Solicitado = 230 then 1 else 0 end) AS No_ESE, COUNT(DISTINCT(Candidato)) AS No_Servicios FROM rh_Candidatos RC INNER JOIN rh_Ventas_Alta RVA ON RC.Cliente=RVA.Cliente WHERE Ejecutivo<>'miguelcasanova' AND Estado < 252  and (replicado<>2 OR replicado is null) GROUP BY RVA.Centro_Costos ORDER BY No_Servicios DESC");
        $stmt = $this->db->prepare("{CALL $procedure}");
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosSolicitadosPorCCYEjecutivoEnProceso()
    {
        $Ejecutivo = $this->getEjecutivo();

        $procedure = 'sp_ServiciosSolicitados_x_CCYEjecutivoEnProceso';
        // $stmt = $this->db->prepare("SELECT RVA.Centro_Costos, SUM(case when RC.Servicio_Solicitado = 298 Or RC.Servicio_Solicitado = 291 then 1 else 0 end) AS No_RAL, SUM(case when RC.Servicio_Solicitado = 299 Or RC.Servicio_Solicitado = 231 then 1 else 0 end) AS No_INV, SUM(case when RC.Servicio_Solicitado = 300 Or RC.Servicio_Solicitado = 230 then 1 else 0 end) AS No_ESE, COUNT(DISTINCT(Candidato)) AS No_Servicios FROM rh_Candidatos RC INNER JOIN rh_Ventas_Alta RVA ON RC.Cliente=RVA.Cliente WHERE Ejecutivo=:Ejecutivo AND Estado < 252 GROUP BY RVA.Centro_Costos ORDER BY No_Servicios DESC");
        $stmt = $this->db->prepare("{CALL $procedure(:Ejecutivo)}");
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosSolicitadosPorCCSemana()
    {
        $procedure = 'sp_ServiciosSolicitados_x_CCSemana';
        // $stmt = $this->db->prepare("SELECT RVA.Centro_Costos, SUM(case when RC.Servicio_Solicitado = 298 Or RC.Servicio_Solicitado = 291 then 1 else 0 end) AS No_RAL, SUM(case when RC.Servicio_Solicitado = 299 Or RC.Servicio_Solicitado = 231 then 1 else 0 end) AS No_INV, SUM(case when RC.Servicio_Solicitado = 300 Or RC.Servicio_Solicitado = 230 then 1 else 0 end) AS No_ESE, COUNT(DISTINCT(Candidato)) AS No_Servicios FROM rh_Candidatos RC INNER JOIN rh_Ventas_Alta RVA ON RC.Cliente=RVA.Cliente WHERE YEAR(Fecha)=YEAR(GETDATE()) AND  DATEPART(WEEK, Fecha) = DATEPART(WEEK, GETDATE()) AND Ejecutivo<>'miguelcasanova' AND Estado<>257 AND Estado<>258 GROUP BY RVA.Centro_Costos ORDER BY No_Servicios DESC");
        $stmt = $this->db->prepare("{CALL $procedure}");
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosSolicitadosPorCCYEjecutivoSemana()
    {
        $Ejecutivo = $this->getEjecutivo();

        $procedure = 'sp_ServiciosSolicitados_x_CCYEjecutivoSemana';

        // $stmt = $this->db->prepare("SELECT RVA.Centro_Costos, SUM(case when RC.Servicio_Solicitado = 298 Or RC.Servicio_Solicitado = 291 then 1 else 0 end) AS No_RAL, SUM(case when RC.Servicio_Solicitado = 299 Or RC.Servicio_Solicitado = 231 then 1 else 0 end) AS No_INV, SUM(case when RC.Servicio_Solicitado = 300 Or RC.Servicio_Solicitado = 230 then 1 else 0 end) AS No_ESE, COUNT(DISTINCT(Candidato)) AS No_Servicios FROM rh_Candidatos RC INNER JOIN rh_Ventas_Alta RVA ON RC.Cliente=RVA.Cliente WHERE YEAR(Fecha)=YEAR(GETDATE()) AND  DATEPART(WEEK, Fecha) = DATEPART(WEEK, GETDATE()) AND Ejecutivo=:Ejecutivo AND Estado<>257 AND Estado<>258 GROUP BY RVA.Centro_Costos ORDER BY No_Servicios DESC");
        $stmt = $this->db->prepare("{CALL $procedure(:Ejecutivo)}");
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosSolicitadosPorCCMes()
    {
        $procedure = 'sp_ServiciosSolicitados_x_CCMes';
        // $stmt = $this->db->prepare("SELECT RVA.Centro_Costos, SUM(case when RC.Servicio_Solicitado = 298 Or RC.Servicio_Solicitado = 291 OR RC.Servicio_Solicitado = 328 then 1 else 0 end) AS No_RAL, SUM(case when RC.Servicio_Solicitado = 299 Or RC.Servicio_Solicitado = 231 then 1 else 0 end) AS No_INV, SUM(case when RC.Servicio_Solicitado = 300 Or RC.Servicio_Solicitado = 230  Or RC.Servicio_Solicitado = 340 Or RC.Servicio_Solicitado = 341 then 1 else 0 end) AS No_ESE, COUNT(DISTINCT(Candidato)) AS No_Servicios FROM rh_Candidatos RC INNER JOIN rh_Ventas_Alta RVA ON RC.Cliente=RVA.Cliente WHERE YEAR(Fecha)=YEAR(GETDATE()) AND MONTH(Fecha) = MONTH(GETDATE()) AND Ejecutivo<>'miguelcasanova' AND Estado<>257 AND Estado<>258 GROUP BY RVA.Centro_Costos ORDER BY No_Servicios DESC");
        $stmt = $this->db->prepare("{CALL $procedure}");
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosSolicitadosPorCCYEjecutivoMes()
    {
        $Ejecutivo = $this->getEjecutivo();

        $procedure = 'sp_ServiciosSolicitados_x_CCYEjecutivoMes';

        // $stmt = $this->db->prepare("SELECT RVA.Centro_Costos, SUM(case when RC.Servicio_Solicitado = 298 Or RC.Servicio_Solicitado = 291 OR RC.Servicio_Solicitado = 328 then 1 else 0 end) AS No_RAL, SUM(case when RC.Servicio_Solicitado = 299 Or RC.Servicio_Solicitado = 231 then 1 else 0 end) AS No_INV, SUM(case when RC.Servicio_Solicitado = 300 Or RC.Servicio_Solicitado = 230 then 1 else 0 end) AS No_ESE, COUNT(DISTINCT(Candidato)) AS No_Servicios FROM rh_Candidatos RC INNER JOIN rh_Ventas_Alta RVA ON RC.Cliente=RVA.Cliente WHERE YEAR(Fecha)=YEAR(GETDATE()) AND MONTH(Fecha) = MONTH(GETDATE()) AND Ejecutivo=:Ejecutivo AND Estado<>257 AND Estado<>258 GROUP BY RVA.Centro_Costos ORDER BY No_Servicios DESC");
        $stmt = $this->db->prepare("{CALL $procedure(:Ejecutivo)}");
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosSolicitadosPorEjecutivoHoy()
    {
        $procedure = 'sp_ServiciosSolicitados_x_EjecutivoHoy';
        // $stmt = $this->db->prepare("SELECT CONCAT(U.first_name, ' ', U.last_name) AS Nombre, SUM(case when RC.Servicio_Solicitado = 298 then 1 else 0 end) AS No_RAL, SUM(case when RC.Servicio_Solicitado = 299 Or RC.Servicio_Solicitado = 231 then 1 else 0 end) AS No_INV, SUM(case when RC.Servicio_Solicitado = 300 Or RC.Servicio_Solicitado = 230 then 1 else 0 end) AS No_ESE, COUNT(DISTINCT(Candidato)) AS No_Servicios, AVG(CAST(dbo.count_days(RC.Fecha, RC.Fecha_Entregado) AS Decimal)) AS Tiempo FROM rh_Candidatos RC INNER JOIN reclutamiento.dbo.Users U ON RC.Ejecutivo=U.username WHERE CONVERT(date, Fecha)=CONVERT(date, GETDATE()) AND Ejecutivo<>'miguelcasanova' AND Estado<>257 AND Estado<>258 GROUP BY U.first_name, U.last_name ORDER BY No_Servicios DESC");
        $stmt = $this->db->prepare("{CALL $procedure}");
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosSolicitadosPorEjecutivoUnicoHoy()
    {
        $Ejecutivo = $this->getEjecutivo();

        $stmt = $this->db->prepare("SELECT CONCAT(U.first_name, ' ', U.last_name) AS Nombre, SUM(case when RC.Servicio = 298 then 1 else 0 end) AS No_RAL, SUM(case when RC.Servicio = 299 Or RC.Servicio = 231 then 1 else 0 end) AS No_INV, SUM(case when RC.Servicio = 300 Or RC.Servicio = 230 then 1 else 0 end) AS No_ESE, COUNT(DISTINCT(Candidato)) AS No_Servicios, AVG(CAST(dbo.count_days(RC.Fecha, RC.Fecha_Entregado) AS Decimal)) AS Tiempo FROM rh_Candidatos RC INNER JOIN reclutamiento.dbo.Users U ON RC.Ejecutivo=U.username WHERE CONVERT(date, Fecha)=CONVERT(date, GETDATE()) AND Ejecutivo=:Ejecutivo AND Estado<>257 AND Estado<>258 GROUP BY U.first_name, U.last_name ORDER BY No_Servicios DESC");
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosEntregadosPorEjecutivoHoy()
    {
        $stmt = $this->db->prepare("SELECT CONCAT(U.first_name, ' ', U.last_name) AS Nombre, SUM(case when RC.Servicio = 298 then 1 else 0 end) AS No_RAL, SUM(case when RC.Servicio = 299 Or RC.Servicio = 231 then 1 else 0 end) AS No_INV, SUM(case when RC.Servicio = 300 Or RC.Servicio = 230 then 1 else 0 end) AS No_ESE, COUNT(DISTINCT(Candidato)) AS No_Servicios, AVG(CAST(dbo.count_days(RC.Fecha, RC.Fecha_Entregado) AS Decimal)) AS Tiempo FROM rh_Candidatos RC INNER JOIN reclutamiento.dbo.Users U ON RC.Ejecutivo=U.username WHERE CONVERT(date, Fecha)=CONVERT(date, GETDATE()) AND Ejecutivo<>'miguelcasanova' AND (Estado=254 OR Estado=252) GROUP BY U.first_name, U.last_name ORDER BY No_Servicios DESC");
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosEntregadosPorEjecutivoUnicoHoy()
    {
        $Ejecutivo = $this->getEjecutivo();

        $stmt = $this->db->prepare("SELECT CONCAT(U.first_name, ' ', U.last_name) AS Nombre, SUM(case when RC.Servicio = 298 then 1 else 0 end) AS No_RAL, SUM(case when RC.Servicio = 299 Or RC.Servicio = 231 then 1 else 0 end) AS No_INV, SUM(case when RC.Servicio = 300 Or RC.Servicio = 230 then 1 else 0 end) AS No_ESE, COUNT(DISTINCT(Candidato)) AS No_Servicios, AVG(CAST(dbo.count_days(RC.Fecha, RC.Fecha_Entregado) AS Decimal)) AS Tiempo FROM rh_Candidatos RC INNER JOIN reclutamiento.dbo.Users U ON RC.Ejecutivo=U.username WHERE CONVERT(date, Fecha)=CONVERT(date, GETDATE()) AND Ejecutivo=:Ejecutivo AND (Estado=254 OR Estado=252) GROUP BY U.first_name, U.last_name ORDER BY No_Servicios DESC");
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosEntregadosPorEjecutivoSemana()
    {
        $procedure = 'sp_ServiciosEntregados_x_EjecutivoSemana';
        // $stmt = $this->db->prepare("SELECT CONCAT(U.first_name, ' ', U.last_name) AS Nombre, SUM(case when RC.Servicio = 298 then 1 else 0 end) AS No_RAL, SUM(case when RC.Servicio = 299 Or RC.Servicio = 231 then 1 else 0 end) AS No_INV, SUM(case when RC.Servicio = 300 Or RC.Servicio = 230 then 1 else 0 end) AS No_ESE, COUNT(DISTINCT(Candidato)) AS No_Servicios, AVG(CAST(dbo.count_days(RC.Fecha, RC.Fecha_Entregado) AS Decimal)) AS Tiempo FROM rh_Candidatos RC INNER JOIN reclutamiento.dbo.Users U ON RC.Ejecutivo=U.username WHERE YEAR(Fecha)=YEAR(GETDATE()) AND  DATEPART(WEEK, Fecha) = DATEPART(WEEK, GETDATE()) AND Ejecutivo<>'miguelcasanova' AND (Estado=254 OR Estado=252) GROUP BY U.first_name, U.last_name ORDER BY No_Servicios DESC");
        $stmt = $this->db->prepare("{CALL $procedure}");
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosEntregadosPorEjecutivoUnicoSemana()
    {
        $Ejecutivo = $this->getEjecutivo();

        $procedure = 'sp_ServiciosEntregados_x_EjecutivoUnicoSemana';

        // $stmt = $this->db->prepare("SELECT CONCAT(U.first_name, ' ', U.last_name) AS Nombre, SUM(case when RC.Servicio = 298 then 1 else 0 end) AS No_RAL, SUM(case when RC.Servicio = 299 Or RC.Servicio = 231 then 1 else 0 end) AS No_INV, SUM(case when RC.Servicio = 300 Or RC.Servicio = 230 then 1 else 0 end) AS No_ESE, COUNT(DISTINCT(Candidato)) AS No_Servicios, AVG(CAST(dbo.count_days(RC.Fecha, RC.Fecha_Entregado) AS Decimal)) AS Tiempo FROM rh_Candidatos RC INNER JOIN reclutamiento.dbo.Users U ON RC.Ejecutivo=U.username WHERE YEAR(Fecha)=YEAR(GETDATE()) AND MONTH(Fecha) = MONTH(GETDATE()) AND Ejecutivo=:Ejecutivo AND (Estado=254 OR Estado=252) GROUP BY U.first_name, U.last_name ORDER BY No_Servicios DESC");
        $stmt = $this->db->prepare("{CALL $procedure(:Ejecutivo)}");
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosEntregadosPorEjecutivoMes()
    {
        $procedure = 'sp_ServiciosEntregados_x_EjecutivoMes';
        // $stmt = $this->db->prepare("SELECT CONCAT(U.first_name, ' ', U.last_name) AS Nombre, SUM(case when RC.Servicio = 298 then 1 else 0 end) AS No_RAL, SUM(case when RC.Servicio = 299 Or RC.Servicio = 231 then 1 else 0 end) AS No_INV, SUM(case when RC.Servicio = 300 Or RC.Servicio = 230 then 1 else 0 end) AS No_ESE, COUNT(DISTINCT(Candidato)) AS No_Servicios, AVG(CAST(dbo.count_days(RC.Fecha, RC.Fecha_Entregado) AS Decimal)) AS Tiempo FROM rh_Candidatos RC INNER JOIN reclutamiento.dbo.Users U ON RC.Ejecutivo=U.username WHERE YEAR(Fecha)=YEAR(GETDATE()) AND MONTH(Fecha) = MONTH(GETDATE()) AND Ejecutivo<>'miguelcasanova' AND (Estado=254 OR Estado=252) GROUP BY U.first_name, U.last_name ORDER BY No_Servicios DESC");
        $stmt = $this->db->prepare("{CALL $procedure}");
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosEntregadosPorEjecutivoUnicoMes()
    {
        $Ejecutivo = $this->getEjecutivo();

        $procedure = 'sp_ServiciosEntregados_x_EjecutivoUnicoMes';

        // $stmt = $this->db->prepare("SELECT CONCAT(U.first_name, ' ', U.last_name) AS Nombre, SUM(case when RC.Servicio = 298 then 1 else 0 end) AS No_RAL, SUM(case when RC.Servicio = 299 Or RC.Servicio = 231 then 1 else 0 end) AS No_INV, SUM(case when RC.Servicio = 300 Or RC.Servicio = 230 then 1 else 0 end) AS No_ESE, COUNT(DISTINCT(Candidato)) AS No_Servicios, AVG(CAST(dbo.count_days(RC.Fecha, RC.Fecha_Entregado) AS Decimal)) AS Tiempo FROM rh_Candidatos RC INNER JOIN reclutamiento.dbo.Users U ON RC.Ejecutivo=U.username WHERE YEAR(Fecha)=YEAR(GETDATE()) AND MONTH(Fecha) = MONTH(GETDATE()) AND Ejecutivo=:Ejecutivo AND (Estado=254 OR Estado=252) GROUP BY U.first_name, U.last_name ORDER BY No_Servicios DESC");
        $stmt = $this->db->prepare("{CALL $procedure(:Ejecutivo)}");
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosSolicitadosPorEjecutivoRangoFechas()
    {
        $date1 = $this->getFecha_solicitud();
        $date2 = $this->getFecha_entregado();

        $stmt = $this->db->prepare("SELECT CONCAT(U.first_name, ' ', U.last_name) AS Nombre, SUM(case when RC.Servicio_Solicitado = 298 then 1 else 0 end) AS No_RAL, SUM(case when RC.Servicio_Solicitado = 299 Or RC.Servicio_Solicitado = 231 then 1 else 0 end) AS No_INV, SUM(case when RC.Servicio_Solicitado = 300 Or RC.Servicio_Solicitado = 230 then 1 else 0 end) AS No_ESE, COUNT(DISTINCT(Candidato)) AS No_Servicios, AVG(CAST(dbo.count_days(RC.Fecha, RC.Fecha_Entregado) AS Decimal)) AS Tiempo FROM rh_Candidatos RC INNER JOIN reclutamiento.dbo.Users U ON RC.Ejecutivo=U.username WHERE CONVERT(DATE,Fecha) BETWEEN :date1 AND :date2 AND Ejecutivo<>'miguelcasanova' AND Estado<>257 AND Estado<>258 GROUP BY U.first_name, U.last_name ORDER BY No_Servicios DESC");
        $stmt->bindParam(":date1", $date1, PDO::PARAM_STR);
        $stmt->bindParam(":date2", $date2, PDO::PARAM_STR);
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosSolicitadosPorLogisticaRangoFechas()
    {
        $date1 = $this->getFecha_solicitud();
        $date2 = $this->getFecha_entregado();

     /*   $stmt = $this->db->prepare("SELECT CONCAT(U.first_name, ' ', U.last_name) AS Nombre, SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 324) and (RC.Estado = 252 OR Estado = 254 ) then 1 else 0 end) AS No_ESE_FIN FROM rh_Candidatos RC INNER JOIN reclutamiento.dbo.Users U ON RC.Gestor=U.username WHERE CONVERT(DATE,Fecha) BETWEEN :date1 AND :date2 AND Ejecutivo<>'miguelcasanova' AND Fecha_Aplicacion IS NOT NULL AND Estado<>257 AND Estado<>258 GROUP BY U.first_name, U.last_name ORDER BY No_ESE_FIN DESC");
        $stmt->bindParam(":date1", $date1, PDO::PARAM_STR);
        $stmt->bindParam(":date2", $date2, PDO::PARAM_STR); */
		$procedure = "sp_ServiciosSolicitados_x_LogisticaRangoFechas";

        $stmt = $this->db->prepare("{CALL $procedure(:date1,:date2)}");
        $stmt->bindParam(":date1", date('Ymd', strtotime($date1)), PDO::PARAM_STR);
        $stmt->bindParam(":date2", date('Ymd', strtotime($date2)), PDO::PARAM_STR);
		
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }
	
	public function getServiciosFaseRangoFechas()
    {
        $date1 = $this->getFecha_solicitud();
        $date2 = $this->getFecha_entregado();

		$procedure = "sp_ServiciosFase_x_RangoFechas";

        $date1Formatted = date('Ymd', strtotime($date1));
        $date2Formatted = date('Ymd', strtotime($date2));

        $stmt = $this->db->prepare("{CALL $procedure(:date1, :date2)}");

        $stmt->bindParam(":date1", $date1Formatted, PDO::PARAM_STR);
        $stmt->bindParam(":date2", $date2Formatted, PDO::PARAM_STR);
		//$stmt->bindParam(":date1", date('Ymd', strtotime($date1)), PDO::PARAM_STR);
        //$stmt->bindParam(":date2", date('Ymd', strtotime($date2)), PDO::PARAM_STR);
		
        $stmt->execute();
        $servicios = $stmt->fetchObject();
        return $servicios;
    }

    public function getServiciosFasePorEjecutivoRangoFechas()
    {
        $date1 = $this->getFecha_solicitud();
        $date2 = $this->getFecha_entregado();

     /*   $stmt = $this->db->prepare("SELECT 
        CONCAT(U.first_name, ' ', U.last_name) AS Nombre, 
        SUM(case when (RC.Servicio = 299 Or RC.Servicio = 231) and (RC.Estado = 252 OR Estado = 254) then 1 else 0 end) AS No_INV_FIN, 
        SUM(case when (RC.Servicio = 324 Or RC.Servicio = 300 Or RC.Servicio = 230)  and (RC.Estado = 252 OR Estado = 254) AND RC.Servicio_Solicitado=230 then 1 else 0 end) AS No_ESE_FIN, 
        SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230)  and (RC.Estado = 252 OR Estado = 254) AND RC.Servicio_Solicitado=340 then 1 else 0 end) AS No_ESE_FIN_SOI, 
        SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230)  and (RC.Estado = 252 OR Estado = 254) AND RC.Servicio_Solicitado=341 then 1 else 0 end) AS No_ESE_FIN_SMART, 
        SUM(case when (RC.Servicio = 299 Or RC.Servicio = 231) and (RC.Estado < 252) then 1 else 0 end) AS No_INV_Proc, 
        SUM(case when (RC.Servicio = 324 Or RC.Servicio = 300 Or RC.Servicio = 230) and (RC.Estado < 252) then 1 else 0 end) AS No_ESE_Proc, 
        SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230) and (RC.Estado < 252) AND RC.Servicio_Solicitado=340 then 1 else 0 end) AS No_ESE_SOI_Proc, 
        SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230) and (RC.Estado < 252) AND RC.Servicio_Solicitado=341 then 1 else 0 end) AS No_ESE_SMART_Proc, 
        SUM(case when (RC.Servicio = 299 Or RC.Servicio = 231) and (RC.Estado = 252 OR Estado = 254 OR EStado < 252) then 1 else 0 end) AS No_INV_Total, 
        SUM(case when (RC.Servicio = 324 Or RC.Servicio = 300 Or RC.Servicio = 230) and (RC.Estado = 252 OR Estado = 254 OR Estado < 252) then 1 else 0 end) AS No_ESE_Total, 
        SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230) and (RC.Estado = 252 OR Estado = 254 OR Estado < 252) AND RC.Servicio_Solicitado=340  then 1 else 0 end) AS No_ESE_SOI_Total, 
        SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230) and (RC.Estado = 252 OR Estado = 254 OR Estado < 252) AND RC.Servicio_Solicitado=341  then 1 else 0 end) AS No_ESE_SMART_Total, 
        SUM(case when (RC.Servicio = 299 Or RC.Servicio = 231 or RC.Servicio = 324 or RC.Servicio = 300 Or RC.Servicio = 230) and (RC.Estado = 252 OR Estado = 254 OR Estado < 252) then 1 else 0 end) AS No_Total 
        FROM rh_Candidatos RC INNER JOIN reclutamiento.dbo.Users U ON RC.Ejecutivo=U.username WHERE CONVERT(DATE,Fecha) BETWEEN :date1 AND :date2 AND Ejecutivo<>'miguelcasanova' AND Estado<>257 AND Estado<>258 GROUP BY U.first_name, U.last_name ORDER BY No_Total DESC");
        $stmt->bindParam(":date1", $date1, PDO::PARAM_STR);
        $stmt->bindParam(":date2", $date2, PDO::PARAM_STR); */
		$procedure = "sp_ServiciosFase_x_EjecutivoRangoFechas";

        $stmt = $this->db->prepare("{CALL $procedure(:date1,:date2)}");
        $stmt->bindParam(":date1", date('Ymd', strtotime($date1)), PDO::PARAM_STR);
        $stmt->bindParam(":date2", date('Ymd', strtotime($date2)), PDO::PARAM_STR);
		
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosPorClienteRangoFechas()
    {
        $date1 = $this->getFecha_solicitud();
        $date2 = $this->getFecha_entregado();

    /*    $stmt = $this->db->prepare("SELECT RVA.Nombre_Cliente, 
            SUM(case when (RC.Servicio_Solicitado = 291 OR RC.Servicio_Solicitado = 298 OR RC.Servicio_Solicitado = 328) AND (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) then 1 else 0 end) AS No_RAL_Avanzados,
            SUM(case when (RC.Servicio_Solicitado = 298 Or RC.Servicio_Solicitado = 291 OR RC.Servicio_Solicitado = 328) AND RC.ESE IS NULL AND RC.IL IS NULL then 1 else 0 end) AS No_RAL_Netos,
            SUM(case when RC.Servicio_Solicitado = 298 Or RC.Servicio_Solicitado = 291  OR RC.Servicio_Solicitado = 328 then 1 else 0 end) AS No_RAL_Brutos, 
            SUM(case when (RC.Servicio_Solicitado = 299 Or RC.Servicio_Solicitado = 231) and (RC.Estado = 252 OR RC.Estado = 254) then 1 else 0 end) AS No_INV_FIN,
            SUM(case when (RC.Servicio_Solicitado = 230 OR RC.Servicio_Solicitado = 300 OR RC.Servicio_Solicitado = 324) and (RC.Estado = 252 OR RC.Estado = 254) then 1 else 0 end) AS No_ESE_FIN, 
            SUM(case when (RC.Servicio_Solicitado = 340 ) and (RC.Estado = 252 OR RC.Estado = 254) then 1 else 0 end) AS No_SOI_FIN, 
            SUM(case when (RC.Servicio_Solicitado = 341 ) and (RC.Estado = 252 OR RC.Estado = 254) then 1 else 0 end) AS No_SMART_FIN, 
            SUM(case when (RC.Servicio_Solicitado = 299 Or RC.Servicio_Solicitado = 231) and (RC.Estado < 252) then 1 else 0 end) AS No_INV_Proc,
            SUM(case when (RC.Servicio_Solicitado = 230 OR RC.Servicio_Solicitado = 300 OR RC.Servicio_Solicitado = 324) and (RC.Estado < 252) then 1 else 0 end) AS No_ESE_Proc, 
            SUM(case when (RC.Servicio = 299 Or RC.Servicio = 231) and (RC.Estado = 252 OR Estado = 254 OR EStado < 252) then 1 else 0 end) AS No_INV_Total, 
            SUM(case when (RC.Servicio = 230 OR RC.Servicio = 300 OR RC.Servicio = 324) and (RC.Estado = 252 OR Estado = 254 OR Estado < 252) then 1 else 0 end) AS No_ESE_Total,
            SUM(case when ((RC.Servicio = 230 OR RC.Servicio = 231 OR RC.Servicio = 291 OR RC.Servicio = 299 or RC.Servicio = 300 or RC.Servicio = 324 or RC.Servicio = 328 ) and (RC.Estado = 252 OR Estado = 254 OR Estado < 252) OR (RC.Servicio_Solicitado = 298 Or RC.Servicio_Solicitado = 291) AND RC.ESE IS NULL AND RC.IL IS NULL) then 1 else 0 end) AS No_Servicios
        FROM rh_Candidatos RC INNER JOIN rh_Ventas_Alta RVA ON RC.Cliente=RVA.Cliente WHERE  CONVERT(DATE,Fecha) BETWEEN :date1 AND :date2 AND Ejecutivo<>'miguelcasanova' AND Estado<>257 AND Estado<>258 GROUP BY RVA.Nombre_Cliente ORDER BY No_Servicios DESC");
        $stmt->bindParam(":date1", $date1, PDO::PARAM_STR);
        $stmt->bindParam(":date2", $date2, PDO::PARAM_STR); */
		$procedure = "sp_Servicios_x_ClienteRangoFechas";

        $stmt = $this->db->prepare("{CALL $procedure(:date1,:date2)}");
        $stmt->bindParam(":date1", date('Ymd', strtotime($date1)), PDO::PARAM_STR);
        $stmt->bindParam(":date2", date('Ymd', strtotime($date2)), PDO::PARAM_STR);
		
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosRALPorRangoDeFechaConCancelados()
    {
        $date1 = $this->getFecha_solicitud();
        $date2 = $this->getFecha_entregado();

    /*    $stmt = $this->db->prepare("SELECT Creado, Folio=RC.Candidato
        ,[Solicitud]=RC.Fecha
        ,RC.Estado
        ,[Estatus] = CASE WHEN RC.Servicio=298 AND (RC.Estado <= 251) THEN 'Ral en Proceso' WHEN (RC.Servicio=299 OR RC.Servicio=231) AND (RC.Estado <= 251) THEN 'Investigación en Proceso' WHEN (RC.Servicio=300 OR RC.Servicio=230) AND (RC.Estado <= 251) THEN 'Visita en Proceso' WHEN RC.Servicio=310 AND (RC.Estado <= 251) THEN 'Validación de Licencia en Proceso' WHEN RC.Servicio=324 AND (RC.Estado <= 251) THEN 'Visita Presencial en Proceso' WHEN RC.Estado=328 THEN 'Análisis de RAL en Proceso' WHEN RC.Estado=252 THEN 'Finalizado' WHEN RC.Estado=254 THEN 'Facturado' WHEN RC.Estado=258 THEN 'Cancelado' ELSE '' END
        ,VLF = (SELECT TOP(1) CASE WHEN Candidato IS NOT NULL THEN 'VLF + ' ELSE '' END FROM Validacion_Licencia_Federal lic WHERE lic.Candidato=RC.Candidato)
        ,[Empresa] = (SELECT Nombre_Empresa FROM rh_Ventas_Empresas WHERE Empresa=(SELECT Empresa FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente))
        ,Cliente= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT AE.Nombre_Cliente FROM [rh_Ventas_Alta] AE WHERE AE.Cliente=RC.Cliente) END
        ,Plaza_Cliente
        ,Fase = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
		,A_RAL = CASE WHEN A_RAL>0 THEN 'ARAL' ELSE '' END
        ,RC.Servicio
        ,Nombre_Candidato=TRANSLATE(UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')
        ,[Puesto] = RC.Puesto
        ,[Aplicacion] = RC.Fecha_Aplicacion
        ,[Fecha_Entregado]=RC.Fecha_Entregado
        ,[Ejecutivo] = UPPER(RC.Ejecutivo)
        ,[HO] = RC.Gestor
        ,[Dias] = CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, GETDATE()) WHEN RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, RC.Fecha_Entregado) ELSE '-1' END
        ,[Tiempo_IL] = CASE WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_INV IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_INV) ELSE '0' END
        ,[Tiempo_ESE] = CASE WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_ESE IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_ESE) ELSE '0' END
        ,[Tiempo] = CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado) ELSE '0' END
        ,[Viatico] = RC.Viatico
        ,[Solicitud_De] = RC.Solicitud_De
        ,[Progreso] = (SELECT (Datos_Generales+Datos_Adicionales+Documentos+salud+Sociales+Ubicacion+Estructura+Ref_Vecinal+Obs_Generales) as Total from Progreso_Gestor WHERE Candidato=RC.Candidato)
        ,[Servicio_Solicitado] =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Servicio_Solicitado))
        ,[Ciudad]=(SELECT Municipio FROM rh_Candidatos_Ubicacion WHERE Candidato=RC.Candidato)
        ,[Estado_MX]=(SELECT Descripcion FROM General_Estados WHERE Estado=(SELECT Estado FROM rh_Candidatos_Ubicacion WHERE Candidato=RC.Candidato))
        ,[Repetidos] = (SELECT COUNT(rh_Candidatos_Datos.Candidato) FROM rh_Candidatos_Datos left join rh_Candidatos on rh_Candidatos_Datos.Candidato = rh_Candidatos.Candidato WHERE ((rh_Candidatos_Datos.Nombres=CD.Nombres and rh_Candidatos_Datos.Apellido_Paterno=CD.Apellido_Paterno and rh_Candidatos_Datos.Apellido_Materno=CD.Apellido_Materno)) and rh_Candidatos.Ejecutivo<>'MIGUELCASANOVA')
        ,RC.Factura
        ,Enlace_Drive
        ,[Centro_C] = (SELECT Centro_Costos FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente)
        ,RC.Razon
        ,[Solicita] = (SELECT Nombre FROM rh_Candidatos_Personas_Solicitan WHERE ID=RC.Nombre_Cliente)
        ,CC_Cliente
        ,Comentario_Cliente
        ,Comentario_Cancelado
        ,ISNULL(Comentario_Finalizado, '') AS Comentario_Finalizado
        ,ob.Viable
        ,RC.IL
        ,RC.ESE
    FROM rh_Candidatos RC
        INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato
        LEFT JOIN rh_Candidatos_Obs_Generales ob ON RC.Candidato=ob.Candidato 
         WHERE rc.Ejecutivo<>'miguelcasanova' and RC.Cliente<>0 AND CONVERT(DATE,Fecha) BETWEEN :date1 AND :date2 AND  (RC.Servicio_Solicitado=291 OR RC.Servicio_Solicitado=298)
        ORDER BY RC.Fecha DESC");
        $stmt->bindParam(":date1", $date1, PDO::PARAM_STR);
        $stmt->bindParam(":date2", $date2, PDO::PARAM_STR); */
		$procedure = "sp_ServiciosRAL_x_RangoDeFecha_Cancelados";

        $stmt = $this->db->prepare("{CALL $procedure(:date1,:date2)}");
        $stmt->bindParam(":date1", date('Ymd', strtotime($date1)), PDO::PARAM_STR);
        $stmt->bindParam(":date2", date('Ymd', strtotime($date2)), PDO::PARAM_STR);
		
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function inhabilitarRALExcesoTiempo()
    {
        $result = false;

        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Estado=252, Fecha_Entregado=GETDATE(), Fecha_Entregado_RAL=GETDATE(), Comentario_Finalizado=CONCAT('Este servicio fue finalizado automáticamente, ya que tenía ', dbo.count_days_with_decimal(Fecha, GETDATE()), ' días activo.') WHERE Servicio=291 AND Estado<252 AND Ejecutivo<>'miguelcasanova' AND Cliente<>6 AND dbo.count_days_with_decimal(Fecha, GETDATE()) >= 7");

        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }


    public function getDetallePorAnio($flag = null)
    {

        //Servicios =324
        $Anio = $this->getFecha_solicitud();
     /*   $stmt = $this->db->prepare(
            "SELECT ve.Nombre_Empresa,
			v.Nombre_Cliente,
			v.RAL,
			v.Investigacion_L,
			v.ESE,
			v.Centro_Costos,
			v.Empresa,
			v.Cliente,	
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when ((RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328 ) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=1 then 1 else 0 end end) AS No_RAL_Brutos_Ene, 
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=1 then 1 else 0 end end) AS No_RAL_Avanzados_Ene,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328  Or RC.Servicio = 353 ) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=1 then 1 else 0 end end) AS No_RAL_Netos_Ene,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio=354) AND MONTH(RC.Fecha)=1 then 1 else 0 end end) AS No_INV_FIN_Ene,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 324 Or RC.Servicio=355 Or RC.Servicio=356) AND MONTH(RC.Fecha)=1 then 1 else 0 end end) AS No_ESE_FIN_Ene,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 324 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328  Or RC.Servicio = 353  Or RC.Servicio = 354  Or RC.Servicio = 355  Or RC.Servicio = 356 ) AND MONTH(RC.Fecha)=1 then 1 else 0 end end) AS No_FIN_Ene,
		
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when ((RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328 ) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=2 then 1 else 0 end end) AS No_RAL_Brutos_Feb,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=2 then 1 else 0 end end) AS No_RAL_Avanzados_Feb,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328  Or RC.Servicio = 353 ) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=2 then 1 else 0 end end) AS No_RAL_Netos_Feb, 
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio=354) AND MONTH(RC.Fecha)=2 then 1 else 0 end end) AS No_INV_FIN_Feb,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 324 Or RC.Servicio=355 Or RC.Servicio=356) AND MONTH(RC.Fecha)=2 then 1 else 0 end end) AS No_ESE_FIN_Feb,
            SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 324 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328  Or RC.Servicio = 353  Or RC.Servicio = 354  Or RC.Servicio = 355  Or RC.Servicio = 356 ) AND MONTH(RC.Fecha)=2 then 1 else 0 end end) AS No_FIN_Feb,
		
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when ((RC.Servicio = 298 Or RC.Servicio = 291) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=3 then 1 else 0 end end) AS No_RAL_Brutos_Mar, 
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=3 then 1 else 0 end end) AS No_RAL_Avanzados_Mar,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 298 Or RC.Servicio = 291) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=3 then 1 else 0 end end) AS No_RAL_Netos_Mar,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio=354) AND MONTH(RC.Fecha)=3 then 1 else 0 end end) AS No_INV_FIN_Mar,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 324 Or RC.Servicio=355 Or RC.Servicio=356) AND MONTH(RC.Fecha)=3 then 1 else 0 end end) AS No_ESE_FIN_Mar,
            SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 324 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328  Or RC.Servicio = 353  Or RC.Servicio = 354  Or RC.Servicio = 355  Or RC.Servicio = 356) AND MONTH(RC.Fecha)=3 then 1 else 0 end end) AS No_FIN_Mar,
		
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when ((RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328 ) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=4 then 1 else 0 end end) AS No_RAL_Brutos_Abr, 
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=4 then 1 else 0 end end) AS No_RAL_Avanzados_Abr,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328  Or RC.Servicio = 353 ) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=4 then 1 else 0 end end) AS No_RAL_Netos_Abr,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio=354) AND MONTH(RC.Fecha)=4 then 1 else 0 end end) AS No_INV_FIN_Abr,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 324 Or RC.Servicio=355 Or RC.Servicio=356) AND MONTH(RC.Fecha)=4 then 1 else 0 end end) AS No_ESE_FIN_Abr,
            SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 324 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328  Or RC.Servicio = 353  Or RC.Servicio = 354  Or RC.Servicio = 355  Or RC.Servicio = 356 ) AND MONTH(RC.Fecha)=4 then 1 else 0 end end) AS No_FIN_Abr,
		
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when ((RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328 ) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=5 then 1 else 0 end end) AS No_RAL_Brutos_May, 
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=5 then 1 else 0 end end) AS No_RAL_Avanzados_May,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328  Or RC.Servicio = 353 ) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=5 then 1 else 0 end end) AS No_RAL_Netos_May,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio=354) AND MONTH(RC.Fecha)=5 then 1 else 0 end end) AS No_INV_FIN_May,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 324 Or RC.Servicio=355 Or RC.Servicio=356) AND MONTH(RC.Fecha)=5 then 1 else 0 end end) AS No_ESE_FIN_May,
            SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 324 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328  Or RC.Servicio = 353  Or RC.Servicio = 354  Or RC.Servicio = 355  Or RC.Servicio = 356 ) AND MONTH(RC.Fecha)=5 then 1 else 0 end end) AS No_FIN_May,
		
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when ((RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328 ) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=6 then 1 else 0 end end) AS No_RAL_Brutos_Jun, 
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=6 then 1 else 0 end end) AS No_RAL_Avanzados_Jun,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328  Or RC.Servicio = 353 ) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=6 then 1 else 0 end end) AS No_RAL_Netos_Jun,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio=354) AND MONTH(RC.Fecha)=6 then 1 else 0 end end) AS No_INV_FIN_Jun,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 324 Or RC.Servicio=355 Or RC.Servicio=356) AND MONTH(RC.Fecha)=6 then 1 else 0 end end) AS No_ESE_FIN_Jun,
            SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 324 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328  Or RC.Servicio = 353  Or RC.Servicio = 354  Or RC.Servicio = 355  Or RC.Servicio = 356 ) AND MONTH(RC.Fecha)=6 then 1 else 0 end end) AS No_FIN_Jun,
		
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when ((RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328 ) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=7 then 1 else 0 end end) AS No_RAL_Brutos_Jul, 
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=7 then 1 else 0 end end) AS No_RAL_Avanzados_Jul,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328  Or RC.Servicio = 353 ) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=7 then 1 else 0 end end) AS No_RAL_Netos_Jul,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio=354) AND MONTH(RC.Fecha)=7 then 1 else 0 end end) AS No_INV_FIN_Jul,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 324 Or RC.Servicio=355 Or RC.Servicio=356) AND MONTH(RC.Fecha)=7 then 1 else 0 end end) AS No_ESE_FIN_Jul,
            SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 324 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328  Or RC.Servicio = 353  Or RC.Servicio = 354  Or RC.Servicio = 355  Or RC.Servicio = 356 ) AND MONTH(RC.Fecha)=7 then 1 else 0 end end) AS No_FIN_Jul,
		
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when ((RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328 ) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=8 then 1 else 0 end end) AS No_RAL_Brutos_Ago, 
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=8 then 1 else 0 end end) AS No_RAL_Avanzados_Ago,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328  Or RC.Servicio = 353 ) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=8 then 1 else 0 end end) AS No_RAL_Netos_Ago,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio=354) AND MONTH(RC.Fecha)=8 then 1 else 0 end end) AS No_INV_FIN_Ago,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 324 Or RC.Servicio=355 Or RC.Servicio=356) AND MONTH(RC.Fecha)=8 then 1 else 0 end end) AS No_ESE_FIN_Ago,
            SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 324 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328  Or RC.Servicio = 353  Or RC.Servicio = 354  Or RC.Servicio = 355  Or RC.Servicio = 356 ) AND MONTH(RC.Fecha)=8 then 1 else 0 end end) AS No_FIN_Ago,
		
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when ((RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328 ) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=9 then 1 else 0 end end) AS No_RAL_Brutos_Sep, 
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=9 then 1 else 0 end end) AS No_RAL_Avanzados_Sep,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328  Or RC.Servicio = 353 ) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=9 then 1 else 0 end end) AS No_RAL_Netos_Sep,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio=354) AND MONTH(RC.Fecha)=9 then 1 else 0 end end) AS No_INV_FIN_Sep,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 324 Or RC.Servicio=355 Or RC.Servicio=356) AND MONTH(RC.Fecha)=9 then 1 else 0 end end) AS No_ESE_FIN_Sep,
            SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 324 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328  Or RC.Servicio = 353  Or RC.Servicio = 354  Or RC.Servicio = 355  Or RC.Servicio = 356 ) AND MONTH(RC.Fecha)=9 then 1 else 0 end end) AS No_FIN_Sep,
		
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when ((RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328 ) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=10 then 1 else 0 end end) AS No_RAL_Brutos_Oct, 
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=10 then 1 else 0 end end) AS No_RAL_Avanzados_Oct,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328  Or RC.Servicio = 353 ) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=10 then 1 else 0 end end) AS No_RAL_Netos_Oct,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio=354) AND MONTH(RC.Fecha)=10 then 1 else 0 end end) AS No_INV_FIN_Oct,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 324 Or RC.Servicio=355 Or RC.Servicio=356) AND MONTH(RC.Fecha)=10 then 1 else 0 end end) AS No_ESE_FIN_Oct,
            SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 324 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328  Or RC.Servicio = 353  Or RC.Servicio = 354  Or RC.Servicio = 355  Or RC.Servicio = 356 ) AND MONTH(RC.Fecha)=10 then 1 else 0 end end) AS No_FIN_Oct,
		
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when ((RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328 ) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=11 then 1 else 0 end end) AS No_RAL_Brutos_Nov, 
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=11 then 1 else 0 end end) AS No_RAL_Avanzados_Nov,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328  Or RC.Servicio = 353 ) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=11 then 1 else 0 end end) AS No_RAL_Netos_Nov,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio=354) AND MONTH(RC.Fecha)=11 then 1 else 0 end end) AS No_INV_FIN_Nov,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 324 Or RC.Servicio=355 Or RC.Servicio=356) AND MONTH(RC.Fecha)=11 then 1 else 0 end end) AS No_ESE_FIN_Nov,
            SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 324 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328  Or RC.Servicio = 353  Or RC.Servicio = 354  Or RC.Servicio = 355  Or RC.Servicio = 356 ) AND MONTH(RC.Fecha)=11 then 1 else 0 end end) AS No_FIN_Nov,
		
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when ((RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328 ) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=12 then 1 else 0 end end) AS No_RAL_Brutos_Dic, 
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=12 then 1 else 0 end end) AS No_RAL_Avanzados_Dic,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328  Or RC.Servicio = 353 ) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=12 then 1 else 0 end end) AS No_RAL_Netos_Dic,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio=354) AND MONTH(RC.Fecha)=12 then 1 else 0 end end) AS No_INV_FIN_Dic,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 324 Or RC.Servicio=355 Or RC.Servicio=356) AND MONTH(RC.Fecha)=12 then 1 else 0 end end) AS No_ESE_FIN_Dic,
            SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 324 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328  Or RC.Servicio = 353  Or RC.Servicio = 354  Or RC.Servicio = 355  Or RC.Servicio = 356 ) AND MONTH(RC.Fecha)=12 then 1 else 0 end end) AS No_FIN_Dic,
		
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when ((RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328 ) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) then 1 else 0 end end) AS No_RAL_Brutos, 
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) then 1 else 0 end end) AS No_RAL_Avanzados,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328  Or RC.Servicio = 353 ) AND RC.ESE IS NULL AND RC.IL IS NULL then 1 else 0 end end) AS No_RAL_Netos,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio=354) then 1 else 0 end end) AS No_INV_FIN,
			SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 324 Or RC.Servicio=355 Or RC.Servicio=356) then 1 else 0 end end) AS No_ESE_FIN,
            SUM(case when (v.Empresa=413 AND rc.replicado=2 ) then 0 else case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 324 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291 Or RC.Servicio = 328  Or RC.Servicio = 353  Or RC.Servicio = 354  Or RC.Servicio = 355  Or RC.Servicio = 356 ) then 1 else 0 end end) AS No_FIN,
            STUFF( (SELECT ', '  + CONCAT(s.first_name,' ',s.last_name) FROM rh_Ventas_Alta c INNER JOIN rh_Candidatos_Ejecutivos_Plazas p ON c.Cliente=p.ID_Cliente INNER JOIN reclutamiento.dbo.users s ON p.ID_Ejecutivo=s.username WHERE c.Cliente=v.Cliente AND id_user_type=13 ORDER BY s.username FOR XML PATH ('')), 1, 2, '') as cuenta,
			STUFF( (SELECT ', '  + CONCAT(s.first_name,' ',s.last_name) FROM rh_Ventas_Alta c INNER JOIN rh_Candidatos_Ejecutivos_Plazas p ON c.Cliente=p.ID_Cliente INNER JOIN reclutamiento.dbo.users s ON p.ID_Ejecutivo=s.username WHERE c.Cliente=v.Cliente AND id_user_type=14 ORDER BY s.username FOR XML PATH ('')), 1, 2, '') as logistica,v.Tiene_IL,v.Tiene_ESE,v.Tiene_SMART,v.Tiene_SOI,v.Tiene_VISITA,v.Tiene_ACTUALIZAR
		FROM rh_Candidatos RC
			INNER JOIN rh_Ventas_Alta v 
				ON RC.Cliente=v.Cliente 
            INNER JOIN rh_Ventas_Empresas ve 
				ON v.Empresa=ve.Empresa
			WHERE YEAR(Fecha)=:Anio
				AND Ejecutivo<>'miguelcasanova' AND RC.Estado in (249, 250, 251, 252, 254, 257, 258) AND v.Cliente <> 132 AND v.Cliente <> 250 AND (v.RAL<>0  or v.Investigacion_L<>0 OR v.ESE<>0)
			GROUP BY v.Nombre_Cliente, v.RAL, v.Investigacion_L, v.ESE, v.Centro_Costos,v.Empresa,v.Cliente,ve.Nombre_Empresa,v.Tiene_IL,v.Tiene_ESE,v.Tiene_SMART,v.Tiene_SOI,v.Tiene_VISITA,v.Tiene_ACTUALIZAR
			ORDER BY No_ESE_FIN DESC"
        );*/
		$procedure = "sp_Detalle_x_anio";

        $stmt = $this->db->prepare("{CALL $procedure(:Anio, :flag)}");
		
        $stmt->bindParam(":Anio", $Anio, PDO::PARAM_INT);
		$stmt->bindParam(":flag", $flag, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }
	
	public function getTendienciasMes()
    {
        $Anio = $this->getFecha_solicitud();
		$empresa = $this->getEmpresa(); 
		        $ejecutivo = $this->getEjecutivo(); 

        $procedure = "sp_Tendencias_Mes";
		try {
        	$stmt = $this->db->prepare("{CALL $procedure(:Anio,:empresa,:ejecutivo)}");

        	$stmt->bindParam(":Anio", $Anio, PDO::PARAM_INT);
			$stmt->bindParam(":empresa", $empresa, PDO::PARAM_INT);
			$stmt->bindParam(":ejecutivo", $ejecutivo, PDO::PARAM_STR);

        	$stmt->execute();
        	$fetch = $stmt->fetchAll();
        	return $fetch;
		} catch (Throwable $error) {
			// ERROR Uncaught PDOException: SQLSTATE[22012]: [Microsoft][ODBC Driver 17 for SQL Server][SQL Server]Divide by zero error encountered
			return false;
		}
    }

    public function getDetallePorAnioClienteSinServicio()
    {
        $Anio = $this->getFecha_solicitud();
        $stmt = $this->db->prepare("SELECT  Nombre_Cliente,
        STUFF( (SELECT ', '  + CONCAT(s.first_name,' ',s.last_name) FROM rh_Ventas_Alta c INNER JOIN rh_Candidatos_Ejecutivos_Plazas p ON c.Cliente=p.ID_Cliente INNER JOIN reclutamiento.dbo.users s ON p.ID_Ejecutivo=s.username WHERE c.Cliente=ve.Cliente AND id_user_type=13 ORDER BY s.username FOR XML PATH ('')), 1, 2, '') as cuenta,
		STUFF( (SELECT ', '  + CONCAT(s.first_name,' ',s.last_name) FROM rh_Ventas_Alta c INNER JOIN rh_Candidatos_Ejecutivos_Plazas p ON c.Cliente=p.ID_Cliente INNER JOIN reclutamiento.dbo.users s ON p.ID_Ejecutivo=s.username WHERE c.Cliente=ve.Cliente AND id_user_type=14 ORDER BY s.username FOR XML PATH ('')), 1, 2, '') as logistica
	   FROM rh_Ventas_Alta ve where ve.Cliente <> ALL
        (SELECT  	v.Cliente
                   FROM rh_Candidatos RC
                    INNER JOIN rh_Ventas_Alta v 
                        ON RC.Cliente=v.Cliente 
                    WHERE YEAR(Fecha)=:Anio 
                        AND Ejecutivo<>'miguelcasanova' AND (Estado=252 OR Estado=254) AND v.Cliente <> 132 AND v.Cliente <> 250
                    GROUP BY v.Nombre_Cliente, v.RAL, v.Investigacion_L, v.ESE, v.Centro_Costos, v.Cliente) ORDER BY Nombre_Cliente ASC");
        $stmt->bindParam(":Anio", $Anio, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }



    public function getAnios()
    {
        $stmt = $this->db->prepare("SELECT DISTINCT YEAR(Fecha) AS Anio FROM rh_Candidatos ORDER BY Anio DESC");
        $stmt->execute();
        $anios = $stmt->fetchAll();
        return $anios;
    }

    //============================[Ulises Marzo 07]==========================================
    public function getAllCandidatosPorPrefactura()
    {
        $Factura = $this->getFactura();

        $stmt = $this->db->prepare("SELECT * FROM rh_Candidatos WHERE Factura=:Factura");
        $stmt->bindParam(":Factura", $Factura, PDO::PARAM_STR);
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }
    //==========================================================================================

    //============================[Ulises Marzo 21]==========================================
    public function getCandidatosSinprefacutraPorCliente()
    {
        $Cliente = $this->getCliente();

        $stmt = $this->db->prepare("SELECT Folio=RC.Candidato,RC.Factura
        ,[Solicitud]=RC.Fecha
        ,Estado =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Estado))
        ,[Estatus] = CASE WHEN RC.Servicio=298 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Ral en Proceso' WHEN (RC.Servicio=299 OR RC.Servicio=231) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Investigación en Proceso' WHEN (RC.Servicio=300 OR RC.Servicio=230) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita en Proceso' WHEN RC.Servicio=310 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Validación de Licencia en Proceso' WHEN RC.Servicio=324 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita Presencial en Proceso' WHEN RC.Servicio=328 AND RC.Estado=250 OR RC.Estado=251 THEN 'Análisis de RAL en Proceso' WHEN RC.Estado=252 THEN 'Finalizado' WHEN RC.Estado=254 THEN 'Facturado' WHEN RC.Estado=258 THEN 'Cancelado' WHEN RC.Estado=249 THEN 'Pausado' WHEN RC.Servicio=291 AND RC.Estado=250 OR RC.Estado=251 THEN 'RAL Consultado' ELSE '' END
        ,ID_Cliente = RC.Cliente
        ,Cliente= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT UPPER(AE.Nombre_Cliente) FROM [rh_Ventas_Alta] AE WHERE AE.Cliente=RC.Cliente) END
        ,Fase = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
        ,Nombre_Candidato=TRANSLATE(UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')
         ,[Fecha] = RC.Fecha
        ,[Puesto] = RC.Puesto
        ,[Servicio_Solicitado] = (SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio_Solicitado)
    FROM rh_Candidatos RC
        INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato LEFT JOIN [rh_Candidatos_Facturas] RF ON RC.Factura=rf.Folio_Factura
         WHERE (rc.Ejecutivo<>'miguelcasanova' and RC.Cliente<>0) and  RC.Estado=252 AND RC.Factura='' AND RC.Cliente=:Cliente
		 ORDER BY Nombre_Candidato");

        $stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);

        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }
    //==========================================================================================

    //============================[Ulises Marzo 23]==========================================
    public function getServiciosPorRangoDeFechaEmpresa($Empresa)
    {
        $date1 = $this->getFecha_solicitud();
        $date2 = $this->getFecha_entregado();

    /*    $stmt = $this->db->prepare("SELECT Folio=RC.Candidato
        ,[Solicitud]=RC.Fecha
        ,Estado =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Estado))
        ,[Estatus] = CASE WHEN RC.Servicio=298 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Ral en Proceso' WHEN (RC.Servicio=299 OR RC.Servicio=231) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Investigación en Proceso' WHEN (RC.Servicio=300 OR RC.Servicio=230) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita en Proceso' WHEN RC.Servicio=310 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Validación de Licencia en Proceso' WHEN RC.Servicio=324 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita Presencial en Proceso' WHEN RC.Servicio=328 AND RC.Estado=250 OR RC.Estado=251 THEN 'Análisis de RAL en Proceso' WHEN RC.Estado=252 THEN 'Finalizado' WHEN RC.Estado=254 THEN 'Facturado' WHEN RC.Estado=258 THEN 'Cancelado' WHEN RC.Estado=249 THEN 'Pausado' WHEN RC.Servicio=291 AND RC.Estado=250 OR RC.Estado=251 THEN 'RAL Consultado' ELSE '' END
        ,VLF = (SELECT TOP 1 CASE WHEN Candidato IS NOT NULL THEN 'VLF + ' ELSE '' END FROM Validacion_Licencia_Federal lic WHERE lic.Candidato=RC.Candidato)
        ,ID_Cliente = RC.Cliente
        ,Cliente= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT UPPER(AE.Nombre_Cliente) FROM [rh_Ventas_Alta] AE WHERE AE.Cliente=RC.Cliente) END
        ,Fase = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
		,A_RAL = CASE WHEN A_RAL>0 THEN 'ARAL' ELSE '' END
        ,Nombre_Candidato=TRANSLATE(UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')
        ,[Aplicacion] = RC.Fecha_Aplicacion
        ,[Entrega]=RC.Fecha_Entregado
        ,[Ejecutivo] = UPPER(RC.Ejecutivo)
        ,[Fecha] = RC.Fecha
        ,[Centro_C] = (SELECT Centro_Costos FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente)
        ,[Puesto] = RC.Puesto
        ,[Empresa] = (SELECT Nombre_Empresa FROM rh_Ventas_Empresas WHERE Empresa=(SELECT Empresa FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente))  
        ,[Repetidos] = (SELECT COUNT(rh_Candidatos_Datos.Candidato) FROM rh_Candidatos_Datos left join rh_Candidatos on rh_Candidatos_Datos.Candidato = rh_Candidatos.Candidato WHERE ((rh_Candidatos_Datos.Nombres=CD.Nombres and rh_Candidatos_Datos.Apellido_Paterno=CD.Apellido_Paterno and rh_Candidatos_Datos.Apellido_Materno=CD.Apellido_Materno)) and rh_Candidatos.Ejecutivo<>'MIGUELCASANOVA')
        ,[Solicita] = (SELECT Nombre FROM rh_Candidatos_Personas_Solicitan WHERE ID=RC.Nombre_Cliente)
        ,[CC_Cliente] = RC.CC_Cliente
        ,[Razon] = RC.Razon
        ,[Factura] = RC.Factura
        ,[Plaza_Cliente]=RC.Plaza_Cliente
        ,[Servicio_Solicitado] = (SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio_Solicitado)
        ,[Ciudad]=(SELECT Municipio FROM rh_Candidatos_Ubicacion WHERE Candidato=RC.Candidato)
        ,[Estado_MX]=(SELECT Descripcion FROM General_Estados WHERE Estado=(SELECT Estado FROM rh_Candidatos_Ubicacion WHERE Candidato=RC.Candidato))
        ,[Solicitud_De] = RC.Solicitud_De
        ,[Viabilidad] = (select CONVERT(varchar(1), Viable) from rh_Candidatos_Obs_Generales where Candidato=Rc.Candidato)
        ,[Progreso] = (SELECT (Datos_Generales+Datos_Adicionales+Documentos+salud+Sociales+Ubicacion+Estructura+Ref_Vecinal+Obs_Generales) as Total from Progreso_Gestor WHERE Candidato=RC.Candidato)
        ,RC.Reactivado
    FROM rh_Candidatos RC
        INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato LEFT JOIN [rh_Candidatos_Facturas] RF ON RC.Factura=rf.Folio_Factura  LEFT JOIN [rh_Ventas_Alta] va on va.Cliente = rc.Cliente
							  LEFT JOIN rh_Ventas_Empresas ve on va.Empresa = ve.Empresa
         WHERE rc.Ejecutivo<>'miguelcasanova' and RC.Cliente<>0 and RC.Estado<>257 and RC.Estado<>258 AND CONVERT(DATE,Fecha) BETWEEN :date1 AND :date2 AND ve.Empresa=:Empresa
        ORDER BY Estatus DESC, RC.Candidato DESC
");
        $stmt->bindParam(":date1", $date1, PDO::PARAM_STR);
        $stmt->bindParam(":date2", $date2, PDO::PARAM_STR);
        $stmt->bindParam(":Empresa", $Empresa, PDO::PARAM_STR);*/
		$procedure = "sp_Servicios_x_RangoDeFechaEmpresa";

        $stmt = $this->db->prepare("{CALL $procedure(:date1,:date2,:Empresa)}");
        $stmt->bindParam(":date1", date('Ymd', strtotime($date1)), PDO::PARAM_STR);
        $stmt->bindParam(":date2", date('Ymd', strtotime($date2)), PDO::PARAM_STR);
        $stmt->bindParam(":Empresa", $Empresa, PDO::PARAM_INT);
		
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }
    //==========================================================================================
    //============================[Ulises Marzo 29]==========================================
     public function getServiciosPorRangoDeFechaConCanceladosEmpresa($Empresa, $id_encuesta)
    {
        $date1 = $this->getFecha_solicitud();
        $date2 = $this->getFecha_entregado();

    /*    $stmt = $this->db->prepare("WITH CandidatosLimpios AS (
			SELECT
				Candidato,
				UPPER(TRANSLATE(LTRIM(Nombres) + ' ' + LTRIM(Apellido_Paterno) + ' ' + LTRIM(Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')) AS Nombre_Completo
			FROM rh_Candidatos_Datos
		)
		SELECT va.Cliente id_cliente,Creado,RC.Fecha, RC.Fecha_Entregado_INV , Folio=RC.Candidato
        ,[Solicitud]=RC.Fecha
        ,RC.Estado
		,RC.replicado
		,va.Empresa id_empresa
        ,[Estatus] = CASE WHEN RC.Servicio=298 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Ral en Proceso' WHEN (RC.Servicio=299 OR RC.Servicio=231) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Investigación en Proceso' WHEN (RC.Servicio=300 OR RC.Servicio=230) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita en Proceso' WHEN RC.Servicio=310 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Validación de Licencia en Proceso' WHEN RC.Servicio=324 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita Presencial en Proceso' WHEN RC.Servicio=328 AND RC.Estado=250 OR RC.Estado=251 THEN 'Análisis de RAL en Proceso' WHEN RC.Estado=252 THEN 'Finalizado' WHEN RC.Estado=254 THEN 'Facturado' WHEN RC.Estado=258 THEN 'Cancelado' WHEN RC.Estado=249 THEN 'Pausado' WHEN RC.Servicio=291 AND RC.Estado=250 OR RC.Estado=251 THEN 'RAL Consultado' ELSE '' END
        ,VLF = (SELECT TOP 1 CASE WHEN Candidato IS NOT NULL THEN 'VLF + ' ELSE '' END FROM Validacion_Licencia_Federal lic WHERE lic.Candidato=RC.Candidato)
        ,[Empresa] = (SELECT Nombre_Empresa FROM rh_Ventas_Empresas WHERE Empresa=(SELECT Empresa FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente))
        ,Cliente= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT AE.Nombre_Cliente FROM [rh_Ventas_Alta] AE WHERE AE.Cliente=RC.Cliente) END
        ,Plaza_Cliente
        ,Fase = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
		,A_RAL = CASE WHEN A_RAL>0 THEN 'ARAL' ELSE '' END
        ,RC.Servicio
    	,Nombre_Candidato=TRANSLATE(UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')
		,Puesto
        ,[Aplicacion] = RC.Fecha_Aplicacion
        ,[Fecha_Entregado]=RC.Fecha_Entregado
        ,[Ejecutivo] = UPPER(RC.Ejecutivo)
        ,[HO] = RC.Gestor
        ,[Dias] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, GETDATE()) WHEN RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, RC.Fecha_Entregado) ELSE '-1' END ELSE  '0' END
        ,[Tiempo_IL] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN CASE WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_INV IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_INV) ELSE '0' END ELSE  '0.0'   END
        ,[Tiempo_ESE] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN CASE WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_ESE IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_ESE) ELSE '0' END ELSE  '0.0'   END
        ,[Tiempo] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado) ELSE '0' END ELSE  '0.0'   END
        ,[Viatico] = RC.Viatico
        ,[Solicitud_De] = RC.Solicitud_De
        ,[Progreso] = (SELECT (Datos_Generales+Datos_Adicionales+Documentos+salud+Sociales+Ubicacion+Estructura+Ref_Vecinal+Obs_Generales) as Total from Progreso_Gestor WHERE Candidato=RC.Candidato)
        ,[Servicio_Solicitado] =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Servicio_Solicitado))
        ,[Ciudad]=(SELECT Municipio FROM rh_Candidatos_Ubicacion WHERE Candidato=RC.Candidato)
        ,[Estado_MX]=(SELECT Descripcion FROM General_Estados WHERE Estado=(SELECT Estado FROM rh_Candidatos_Ubicacion WHERE Candidato=RC.Candidato))
        ,COUNT(*) OVER (PARTITION BY CL.Nombre_Completo) - 1 AS Repetidos
        ,RC.Factura
        ,Enlace_Drive
        ,[Centro_C] = (SELECT Centro_Costos FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente)
        ,RC.Razon
        ,[Solicita] = (SELECT Nombre FROM rh_Candidatos_Personas_Solicitan WHERE ID=RC.Nombre_Cliente)
		,CC_Cliente
        ,Comentario_Cliente
        ,Comentario_Cancelado
        ,ISNULL(Comentario_Finalizado, '') AS Comentario_Finalizado
        ,ob.Viable
        ,RC.IL
        ,RC.ESE
		,RC.Factura
    FROM rh_Candidatos RC
        INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato 
        LEFT JOIN rh_Candidatos_Obs_Generales ob ON RC.Candidato=ob.Candidato
		INNER JOIN CandidatosLimpios CL ON CL.Candidato = RC.Candidato
		INNER JOiN rh_Ventas_Alta va on va.Cliente=RC.Cliente
        INNER JOIN rh_Ventas_Empresas ve on va.Empresa = ve.Empresa
         WHERE rc.Ejecutivo<>'miguelcasanova' AND CONVERT(DATE,Fecha) BETWEEN :date1 AND :date2 AND ve.Empresa=:Empresa
        ORDER BY RC.Fecha DESC");
        
        $stmt->bindParam(":date1", $date1, PDO::PARAM_STR);
        $stmt->bindParam(":date2", $date2, PDO::PARAM_STR);
        $stmt->bindParam(":Empresa", $Empresa, PDO::PARAM_STR); */
		$procedure = "SP_Servicios_x_RangoDeFecha_CanceladosEmpresa";

        // $stmt = $this->db->prepare("{CALL $procedure(:date1,:date2,:Empresa)}");
		$stmt = $this->db->prepare("{CALL $procedure(:date1,:date2,:Empresa,:id_encuesta)}");
        $stmt->bindParam(":date1", date('Ymd', strtotime($date1)), PDO::PARAM_STR);
        $stmt->bindParam(":date2", date('Ymd', strtotime($date2)), PDO::PARAM_STR);
        $stmt->bindParam(":Empresa", $Empresa, PDO::PARAM_INT);
		$stmt->bindParam(":id_encuesta", $id_encuesta, PDO::PARAM_INT);
		 
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }
	//==========================================================================================
    //============================[Ulises Abril 20]==========================================
    public function getDetallePorAnioYCliente()
    {
        $Anio = $this->getFecha_solicitud();
        $Cliente = $this->getCliente();
        $stmt = $this->db->prepare(
            "SELECT v.Nombre_Cliente,
                        v.RAL,
                        v.Investigacion_L,
                        v.ESE,
                        v.Centro_Costos,
                        SUM(case when ((RC.Servicio = 298 Or RC.Servicio = 291) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=1 then 1 else 0 end) AS No_RAL_Brutos_Ene, 
                        SUM(case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=1 then 1 else 0 end) AS No_RAL_Avanzados_Ene,
                        SUM(case when (RC.Servicio = 298 Or RC.Servicio = 291) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=1 then 1 else 0 end) AS No_RAL_Netos_Ene,
                        SUM(case when (RC.Servicio = 299 Or RC.Servicio = 231) AND MONTH(RC.Fecha)=1 then 1 else 0 end) AS No_INV_FIN_Ene,
                        SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230) AND MONTH(RC.Fecha)=1 then 1 else 0 end) AS No_ESE_FIN_Ene,
                        SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291) AND MONTH(RC.Fecha)=1 then 1 else 0 end) AS No_FIN_Ene,
                    
                        SUM(case when ((RC.Servicio = 298 Or RC.Servicio = 291) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=2 then 1 else 0 end) AS No_RAL_Brutos_Feb,
                        SUM(case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=2 then 1 else 0 end) AS No_RAL_Avanzados_Feb,
                        SUM(case when (RC.Servicio = 298 Or RC.Servicio = 291) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=2 then 1 else 0 end) AS No_RAL_Netos_Feb, 
                        SUM(case when (RC.Servicio = 299 Or RC.Servicio = 231) AND MONTH(RC.Fecha)=2 then 1 else 0 end) AS No_INV_FIN_Feb,
                        SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230) AND MONTH(RC.Fecha)=2 then 1 else 0 end) AS No_ESE_FIN_Feb,
                        SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291) AND MONTH(RC.Fecha)=2 then 1 else 0 end) AS No_FIN_Feb,
                    
                        SUM(case when ((RC.Servicio = 298 Or RC.Servicio = 291) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=3 then 1 else 0 end) AS No_RAL_Brutos_Mar, 
                        SUM(case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=3 then 1 else 0 end) AS No_RAL_Avanzados_Mar,
                        SUM(case when (RC.Servicio = 298 Or RC.Servicio = 291) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=3 then 1 else 0 end) AS No_RAL_Netos_Mar,
                        SUM(case when (RC.Servicio = 299 Or RC.Servicio = 231) AND MONTH(RC.Fecha)=3 then 1 else 0 end) AS No_INV_FIN_Mar,
                        SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230) AND MONTH(RC.Fecha)=3 then 1 else 0 end) AS No_ESE_FIN_Mar,
                        SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291) AND MONTH(RC.Fecha)=3 then 1 else 0 end) AS No_FIN_Mar,
                    
                        SUM(case when ((RC.Servicio = 298 Or RC.Servicio = 291) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=4 then 1 else 0 end) AS No_RAL_Brutos_Abr, 
                        SUM(case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=4 then 1 else 0 end) AS No_RAL_Avanzados_Abr,
                        SUM(case when (RC.Servicio = 298 Or RC.Servicio = 291) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=4 then 1 else 0 end) AS No_RAL_Netos_Abr,
                        SUM(case when (RC.Servicio = 299 Or RC.Servicio = 231) AND MONTH(RC.Fecha)=4 then 1 else 0 end) AS No_INV_FIN_Abr,
                        SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230) AND MONTH(RC.Fecha)=4 then 1 else 0 end) AS No_ESE_FIN_Abr,
                        SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291) AND MONTH(RC.Fecha)=4 then 1 else 0 end) AS No_FIN_Abr,
                    
                        SUM(case when ((RC.Servicio = 298 Or RC.Servicio = 291) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=5 then 1 else 0 end) AS No_RAL_Brutos_May, 
                        SUM(case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=5 then 1 else 0 end) AS No_RAL_Avanzados_May,
                        SUM(case when (RC.Servicio = 298 Or RC.Servicio = 291) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=5 then 1 else 0 end) AS No_RAL_Netos_May,
                        SUM(case when (RC.Servicio = 299 Or RC.Servicio = 231) AND MONTH(RC.Fecha)=5 then 1 else 0 end) AS No_INV_FIN_May,
                        SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230) AND MONTH(RC.Fecha)=5 then 1 else 0 end) AS No_ESE_FIN_May,
                        SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291) AND MONTH(RC.Fecha)=5 then 1 else 0 end) AS No_FIN_May,
                    
                        SUM(case when ((RC.Servicio = 298 Or RC.Servicio = 291) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=6 then 1 else 0 end) AS No_RAL_Brutos_Jun, 
                        SUM(case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=6 then 1 else 0 end) AS No_RAL_Avanzados_Jun,
                        SUM(case when (RC.Servicio = 298 Or RC.Servicio = 291) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=6 then 1 else 0 end) AS No_RAL_Netos_Jun,
                        SUM(case when (RC.Servicio = 299 Or RC.Servicio = 231) AND MONTH(RC.Fecha)=6 then 1 else 0 end) AS No_INV_FIN_Jun,
                        SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230) AND MONTH(RC.Fecha)=6 then 1 else 0 end) AS No_ESE_FIN_Jun,
                        SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291) AND MONTH(RC.Fecha)=6 then 1 else 0 end) AS No_FIN_Jun,
                    
                        SUM(case when ((RC.Servicio = 298 Or RC.Servicio = 291) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=7 then 1 else 0 end) AS No_RAL_Brutos_Jul, 
                        SUM(case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=7 then 1 else 0 end) AS No_RAL_Avanzados_Jul,
                        SUM(case when (RC.Servicio = 298 Or RC.Servicio = 291) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=7 then 1 else 0 end) AS No_RAL_Netos_Jul,
                        SUM(case when (RC.Servicio = 299 Or RC.Servicio = 231) AND MONTH(RC.Fecha)=7 then 1 else 0 end) AS No_INV_FIN_Jul,
                        SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230) AND MONTH(RC.Fecha)=7 then 1 else 0 end) AS No_ESE_FIN_Jul,
                        SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291) AND MONTH(RC.Fecha)=7 then 1 else 0 end) AS No_FIN_Jul,
                    
                        SUM(case when ((RC.Servicio = 298 Or RC.Servicio = 291) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=8 then 1 else 0 end) AS No_RAL_Brutos_Ago, 
                        SUM(case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=8 then 1 else 0 end) AS No_RAL_Avanzados_Ago,
                        SUM(case when (RC.Servicio = 298 Or RC.Servicio = 291) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=8 then 1 else 0 end) AS No_RAL_Netos_Ago,
                        SUM(case when (RC.Servicio = 299 Or RC.Servicio = 231) AND MONTH(RC.Fecha)=8 then 1 else 0 end) AS No_INV_FIN_Ago,
                        SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230) AND MONTH(RC.Fecha)=8 then 1 else 0 end) AS No_ESE_FIN_Ago,
                        SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291) AND MONTH(RC.Fecha)=8 then 1 else 0 end) AS No_FIN_Ago,
                    
                        SUM(case when ((RC.Servicio = 298 Or RC.Servicio = 291) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=9 then 1 else 0 end) AS No_RAL_Brutos_Sep, 
                        SUM(case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=9 then 1 else 0 end) AS No_RAL_Avanzados_Sep,
                        SUM(case when (RC.Servicio = 298 Or RC.Servicio = 291) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=9 then 1 else 0 end) AS No_RAL_Netos_Sep,
                        SUM(case when (RC.Servicio = 299 Or RC.Servicio = 231) AND MONTH(RC.Fecha)=9 then 1 else 0 end) AS No_INV_FIN_Sep,
                        SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230) AND MONTH(RC.Fecha)=9 then 1 else 0 end) AS No_ESE_FIN_Sep,
                        SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291) AND MONTH(RC.Fecha)=9 then 1 else 0 end) AS No_FIN_Sep,
                    
                        SUM(case when ((RC.Servicio = 298 Or RC.Servicio = 291) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=10 then 1 else 0 end) AS No_RAL_Brutos_Oct, 
                        SUM(case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=10 then 1 else 0 end) AS No_RAL_Avanzados_Oct,
                        SUM(case when (RC.Servicio = 298 Or RC.Servicio = 291) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=10 then 1 else 0 end) AS No_RAL_Netos_Oct,
                        SUM(case when (RC.Servicio = 299 Or RC.Servicio = 231) AND MONTH(RC.Fecha)=10 then 1 else 0 end) AS No_INV_FIN_Oct,
                        SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230) AND MONTH(RC.Fecha)=10 then 1 else 0 end) AS No_ESE_FIN_Oct,
                        SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291) AND MONTH(RC.Fecha)=10 then 1 else 0 end) AS No_FIN_Oct,
                    
                        SUM(case when ((RC.Servicio = 298 Or RC.Servicio = 291) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=11 then 1 else 0 end) AS No_RAL_Brutos_Nov, 
                        SUM(case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=11 then 1 else 0 end) AS No_RAL_Avanzados_Nov,
                        SUM(case when (RC.Servicio = 298 Or RC.Servicio = 291) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=11 then 1 else 0 end) AS No_RAL_Netos_Nov,
                        SUM(case when (RC.Servicio = 299 Or RC.Servicio = 231) AND MONTH(RC.Fecha)=11 then 1 else 0 end) AS No_INV_FIN_Nov,
                        SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230) AND MONTH(RC.Fecha)=11 then 1 else 0 end) AS No_ESE_FIN_Nov,
                        SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291) AND MONTH(RC.Fecha)=11 then 1 else 0 end) AS No_FIN_Nov,
                    
                        SUM(case when ((RC.Servicio = 298 Or RC.Servicio = 291) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=12 then 1 else 0 end) AS No_RAL_Brutos_Dic, 
                        SUM(case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=12 then 1 else 0 end) AS No_RAL_Avanzados_Dic,
                        SUM(case when (RC.Servicio = 298 Or RC.Servicio = 291) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=12 then 1 else 0 end) AS No_RAL_Netos_Dic,
                        SUM(case when (RC.Servicio = 299 Or RC.Servicio = 231) AND MONTH(RC.Fecha)=12 then 1 else 0 end) AS No_INV_FIN_Dic,
                        SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230) AND MONTH(RC.Fecha)=12 then 1 else 0 end) AS No_ESE_FIN_Dic,
                        SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291) AND MONTH(RC.Fecha)=12 then 1 else 0 end) AS No_FIN_Dic,
                    
                        SUM(case when ((RC.Servicio = 298 Or RC.Servicio = 291) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) then 1 else 0 end) AS No_RAL_Brutos, 
                        SUM(case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) then 1 else 0 end) AS No_RAL_Avanzados,
                        SUM(case when (RC.Servicio = 298 Or RC.Servicio = 291) AND RC.ESE IS NULL AND RC.IL IS NULL then 1 else 0 end) AS No_RAL_Netos,
                        SUM(case when (RC.Servicio = 299 Or RC.Servicio = 231) then 1 else 0 end) AS No_INV_FIN,
                        SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230) then 1 else 0 end) AS No_ESE_FIN,
                        SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291) then 1 else 0 end) AS No_FIN
                    FROM rh_Candidatos RC
                        INNER JOIN rh_Ventas_Alta v 
                            ON RC.Cliente=v.Cliente 
                        WHERE YEAR(Fecha)=:Anio
                            AND Ejecutivo<>'miguelcasanova' AND (Estado=252 OR Estado=254) AND v.Cliente <> 132 AND v.Cliente <> 250 AND v.Cliente=:Cliente
                        GROUP BY v.Nombre_Cliente, v.RAL, v.Investigacion_L, v.ESE, v.Centro_Costos
                        ORDER BY No_ESE_FIN DESC"
        );
        $stmt->bindParam(":Anio", $Anio, PDO::PARAM_INT);
        $stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch;
    }
    //==========================================================================================
    //===============================[Ulises Abril 26]==========================================================
    public function getDetallePorAnioCortesias()
    {
        $Anio = $this->getFecha_solicitud();
        $stmt = $this->db->prepare(
            "SELECT 
			v.Nombre_Cliente,
			v.RAL,
			v.Investigacion_L,
			v.ESE,
			v.Centro_Costos,
			SUM(case when ((RC.Servicio = 298 Or RC.Servicio = 291) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=1 then 1 else 0 end) AS No_RAL_Brutos_Ene, 
			SUM(case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=1 then 1 else 0 end) AS No_RAL_Avanzados_Ene,
			SUM(case when (RC.Servicio = 298 Or RC.Servicio = 291) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=1 then 1 else 0 end) AS No_RAL_Netos_Ene,
			SUM(case when (RC.Servicio = 299 Or RC.Servicio = 231) AND MONTH(RC.Fecha)=1 then 1 else 0 end) AS No_INV_FIN_Ene,
			SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230) AND MONTH(RC.Fecha)=1 then 1 else 0 end) AS No_ESE_FIN_Ene,
			SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291) AND MONTH(RC.Fecha)=1 then 1 else 0 end) AS No_FIN_Ene,
		
			SUM(case when ((RC.Servicio = 298 Or RC.Servicio = 291) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=2 then 1 else 0 end) AS No_RAL_Brutos_Feb,
			SUM(case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=2 then 1 else 0 end) AS No_RAL_Avanzados_Feb,
			SUM(case when (RC.Servicio = 298 Or RC.Servicio = 291) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=2 then 1 else 0 end) AS No_RAL_Netos_Feb, 
			SUM(case when (RC.Servicio = 299 Or RC.Servicio = 231) AND MONTH(RC.Fecha)=2 then 1 else 0 end) AS No_INV_FIN_Feb,
			SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230) AND MONTH(RC.Fecha)=2 then 1 else 0 end) AS No_ESE_FIN_Feb,
            SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291) AND MONTH(RC.Fecha)=2 then 1 else 0 end) AS No_FIN_Feb,
		
			SUM(case when ((RC.Servicio = 298 Or RC.Servicio = 291) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=3 then 1 else 0 end) AS No_RAL_Brutos_Mar, 
			SUM(case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=3 then 1 else 0 end) AS No_RAL_Avanzados_Mar,
			SUM(case when (RC.Servicio = 298 Or RC.Servicio = 291) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=3 then 1 else 0 end) AS No_RAL_Netos_Mar,
			SUM(case when (RC.Servicio = 299 Or RC.Servicio = 231) AND MONTH(RC.Fecha)=3 then 1 else 0 end) AS No_INV_FIN_Mar,
			SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230) AND MONTH(RC.Fecha)=3 then 1 else 0 end) AS No_ESE_FIN_Mar,
            SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291) AND MONTH(RC.Fecha)=3 then 1 else 0 end) AS No_FIN_Mar,
		
			SUM(case when ((RC.Servicio = 298 Or RC.Servicio = 291) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=4 then 1 else 0 end) AS No_RAL_Brutos_Abr, 
			SUM(case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=4 then 1 else 0 end) AS No_RAL_Avanzados_Abr,
			SUM(case when (RC.Servicio = 298 Or RC.Servicio = 291) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=4 then 1 else 0 end) AS No_RAL_Netos_Abr,
			SUM(case when (RC.Servicio = 299 Or RC.Servicio = 231) AND MONTH(RC.Fecha)=4 then 1 else 0 end) AS No_INV_FIN_Abr,
			SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230) AND MONTH(RC.Fecha)=4 then 1 else 0 end) AS No_ESE_FIN_Abr,
            SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291) AND MONTH(RC.Fecha)=4 then 1 else 0 end) AS No_FIN_Abr,
		
			SUM(case when ((RC.Servicio = 298 Or RC.Servicio = 291) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=5 then 1 else 0 end) AS No_RAL_Brutos_May, 
			SUM(case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=5 then 1 else 0 end) AS No_RAL_Avanzados_May,
			SUM(case when (RC.Servicio = 298 Or RC.Servicio = 291) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=5 then 1 else 0 end) AS No_RAL_Netos_May,
			SUM(case when (RC.Servicio = 299 Or RC.Servicio = 231) AND MONTH(RC.Fecha)=5 then 1 else 0 end) AS No_INV_FIN_May,
			SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230) AND MONTH(RC.Fecha)=5 then 1 else 0 end) AS No_ESE_FIN_May,
            SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291) AND MONTH(RC.Fecha)=5 then 1 else 0 end) AS No_FIN_May,
		
			SUM(case when ((RC.Servicio = 298 Or RC.Servicio = 291) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=6 then 1 else 0 end) AS No_RAL_Brutos_Jun, 
			SUM(case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=6 then 1 else 0 end) AS No_RAL_Avanzados_Jun,
			SUM(case when (RC.Servicio = 298 Or RC.Servicio = 291) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=6 then 1 else 0 end) AS No_RAL_Netos_Jun,
			SUM(case when (RC.Servicio = 299 Or RC.Servicio = 231) AND MONTH(RC.Fecha)=6 then 1 else 0 end) AS No_INV_FIN_Jun,
			SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230) AND MONTH(RC.Fecha)=6 then 1 else 0 end) AS No_ESE_FIN_Jun,
            SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291) AND MONTH(RC.Fecha)=6 then 1 else 0 end) AS No_FIN_Jun,
		
			SUM(case when ((RC.Servicio = 298 Or RC.Servicio = 291) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=7 then 1 else 0 end) AS No_RAL_Brutos_Jul, 
			SUM(case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=7 then 1 else 0 end) AS No_RAL_Avanzados_Jul,
			SUM(case when (RC.Servicio = 298 Or RC.Servicio = 291) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=7 then 1 else 0 end) AS No_RAL_Netos_Jul,
			SUM(case when (RC.Servicio = 299 Or RC.Servicio = 231) AND MONTH(RC.Fecha)=7 then 1 else 0 end) AS No_INV_FIN_Jul,
			SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230) AND MONTH(RC.Fecha)=7 then 1 else 0 end) AS No_ESE_FIN_Jul,
            SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291) AND MONTH(RC.Fecha)=7 then 1 else 0 end) AS No_FIN_Jul,
		
			SUM(case when ((RC.Servicio = 298 Or RC.Servicio = 291) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=8 then 1 else 0 end) AS No_RAL_Brutos_Ago, 
			SUM(case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=8 then 1 else 0 end) AS No_RAL_Avanzados_Ago,
			SUM(case when (RC.Servicio = 298 Or RC.Servicio = 291) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=8 then 1 else 0 end) AS No_RAL_Netos_Ago,
			SUM(case when (RC.Servicio = 299 Or RC.Servicio = 231) AND MONTH(RC.Fecha)=8 then 1 else 0 end) AS No_INV_FIN_Ago,
			SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230) AND MONTH(RC.Fecha)=8 then 1 else 0 end) AS No_ESE_FIN_Ago,
            SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291) AND MONTH(RC.Fecha)=8 then 1 else 0 end) AS No_FIN_Ago,
		
			SUM(case when ((RC.Servicio = 298 Or RC.Servicio = 291) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=9 then 1 else 0 end) AS No_RAL_Brutos_Sep, 
			SUM(case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=9 then 1 else 0 end) AS No_RAL_Avanzados_Sep,
			SUM(case when (RC.Servicio = 298 Or RC.Servicio = 291) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=9 then 1 else 0 end) AS No_RAL_Netos_Sep,
			SUM(case when (RC.Servicio = 299 Or RC.Servicio = 231) AND MONTH(RC.Fecha)=9 then 1 else 0 end) AS No_INV_FIN_Sep,
			SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230) AND MONTH(RC.Fecha)=9 then 1 else 0 end) AS No_ESE_FIN_Sep,
            SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291) AND MONTH(RC.Fecha)=9 then 1 else 0 end) AS No_FIN_Sep,
		
			SUM(case when ((RC.Servicio = 298 Or RC.Servicio = 291) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=10 then 1 else 0 end) AS No_RAL_Brutos_Oct, 
			SUM(case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=10 then 1 else 0 end) AS No_RAL_Avanzados_Oct,
			SUM(case when (RC.Servicio = 298 Or RC.Servicio = 291) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=10 then 1 else 0 end) AS No_RAL_Netos_Oct,
			SUM(case when (RC.Servicio = 299 Or RC.Servicio = 231) AND MONTH(RC.Fecha)=10 then 1 else 0 end) AS No_INV_FIN_Oct,
			SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230) AND MONTH(RC.Fecha)=10 then 1 else 0 end) AS No_ESE_FIN_Oct,
            SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291) AND MONTH(RC.Fecha)=10 then 1 else 0 end) AS No_FIN_Oct,
		
			SUM(case when ((RC.Servicio = 298 Or RC.Servicio = 291) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=11 then 1 else 0 end) AS No_RAL_Brutos_Nov, 
			SUM(case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=11 then 1 else 0 end) AS No_RAL_Avanzados_Nov,
			SUM(case when (RC.Servicio = 298 Or RC.Servicio = 291) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=11 then 1 else 0 end) AS No_RAL_Netos_Nov,
			SUM(case when (RC.Servicio = 299 Or RC.Servicio = 231) AND MONTH(RC.Fecha)=11 then 1 else 0 end) AS No_INV_FIN_Nov,
			SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230) AND MONTH(RC.Fecha)=11 then 1 else 0 end) AS No_ESE_FIN_Nov,
            SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291) AND MONTH(RC.Fecha)=11 then 1 else 0 end) AS No_FIN_Nov,
		
			SUM(case when ((RC.Servicio = 298 Or RC.Servicio = 291) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) AND MONTH(RC.Fecha)=12 then 1 else 0 end) AS No_RAL_Brutos_Dic, 
			SUM(case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) AND MONTH(RC.Fecha)=12 then 1 else 0 end) AS No_RAL_Avanzados_Dic,
			SUM(case when (RC.Servicio = 298 Or RC.Servicio = 291) AND RC.ESE IS NULL AND RC.IL IS NULL AND MONTH(RC.Fecha)=12 then 1 else 0 end) AS No_RAL_Netos_Dic,
			SUM(case when (RC.Servicio = 299 Or RC.Servicio = 231) AND MONTH(RC.Fecha)=12 then 1 else 0 end) AS No_INV_FIN_Dic,
			SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230) AND MONTH(RC.Fecha)=12 then 1 else 0 end) AS No_ESE_FIN_Dic,
            SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291) AND MONTH(RC.Fecha)=12 then 1 else 0 end) AS No_FIN_Dic,
		
			SUM(case when ((RC.Servicio = 298 Or RC.Servicio = 291) OR (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL)) then 1 else 0 end) AS No_RAL_Brutos, 
			SUM(case when (RC.ESE IS NOT NULL OR RC.IL IS NOT NULL) then 1 else 0 end) AS No_RAL_Avanzados,
			SUM(case when (RC.Servicio = 298 Or RC.Servicio = 291) AND RC.ESE IS NULL AND RC.IL IS NULL then 1 else 0 end) AS No_RAL_Netos,
			SUM(case when (RC.Servicio = 299 Or RC.Servicio = 231) then 1 else 0 end) AS No_INV_FIN,
			SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230) then 1 else 0 end) AS No_ESE_FIN,
            SUM(case when (RC.Servicio = 300 Or RC.Servicio = 230 Or RC.Servicio = 299 Or RC.Servicio = 231 Or RC.Servicio = 298 Or RC.Servicio = 291) then 1 else 0 end) AS No_FIN
		FROM rh_Candidatos RC
			INNER JOIN rh_Ventas_Alta v 
				ON RC.Cliente=v.Cliente 
			WHERE YEAR(Fecha)=:Anio
				AND Ejecutivo<>'miguelcasanova' AND (Estado=252 OR Estado=254) AND v.Cliente <> 132 AND v.Cliente <> 250  AND v.Cliente <> 250 AND v.Investigacion_L=0  and v.ESE=0
			GROUP BY v.Nombre_Cliente, v.RAL, v.Investigacion_L, v.ESE, v.Centro_Costos
			ORDER BY No_ESE_FIN DESC"
        );
        $stmt->bindParam(":Anio", $Anio, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }
	
	  public function sp_getDetallePorAnioCortesias()
    {
        $Anio = $this->getFecha_solicitud();
		$procedure  = "sp_Clientes_Cortezias";
        $stmt = $this->db->prepare("{CALL $procedure(:Anio)}");
	    $stmt->bindParam(":Anio", $Anio, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }

    // ===[19 de mayo 2023 estudios]===
    public function GetOnePorCurp($cliente, $curp)
    {
        $curp = $curp;
        $cliente = $cliente;

        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM rh_Candidatos RC
        INNER JOIN rh_Candidatos_Datos CD on CD.Candidato=RC.Candidato
         WHERE CD.curp=:curp and RC.cliente=:cliente");
        $stmt->bindParam(":curp", $curp, PDO::PARAM_INT);
        $stmt->bindParam(":cliente", $cliente, PDO::PARAM_INT);
        $stmt->execute();

        $fetch = $stmt->fetchObject();
        return $fetch;
    }

    public function updateReplicado()
    {
        $Candidato = $this->getCandidato();
        $Replicado = $this->getReplicado();
        $stmt = $this->db->prepare("UPDATE TOP(1) rh_Candidatos SET replicado=:Replicado WHERE Candidato=:Candidato ");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Replicado", $Replicado, PDO::PARAM_INT);
        $stmt->execute();

        $fetch = $stmt->execute();

        return $fetch;
    }

    // ===[19 de mayo 2023 estudios fin]===
    public function getServiciosPorUsuario()
    {
        $Contacto = $this->getContacto();
        $Cliente = $this->getCliente();
    /*    $stmt = $this->db->prepare("SELECT TOP(7200) RC.Fecha, RC.Fecha_Entregado_INV , Folio=RC.Candidato,RC.Cliente ID_Ciente
        ,[Solicitud]=RC.Fecha
        ,RC.Estado
        ,[Estatus] = CASE WHEN RC.Servicio=298 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Ral en Proceso' WHEN (RC.Servicio=299 OR RC.Servicio=231) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Investigación en Proceso' WHEN (RC.Servicio=300 OR RC.Servicio=230) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita en Proceso' WHEN RC.Servicio=310 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Validación de Licencia en Proceso' WHEN RC.Servicio=324 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita Presencial en Proceso' WHEN RC.Servicio=328 AND RC.Estado=250 OR RC.Estado=251 THEN 'Análisis de RAL en Proceso' WHEN RC.Estado=252 THEN 'Finalizado' WHEN RC.Estado=254 THEN 'Facturado' WHEN RC.Estado=258 THEN 'Cancelado' WHEN RC.Estado=249 THEN 'Pausado' WHEN RC.Servicio=291 AND RC.Estado=250 OR RC.Estado=251 THEN 'RAL Consultado' ELSE '' END
        ,VLF = (SELECT TOP 1 CASE WHEN Candidato IS NOT NULL THEN 'VLF + ' ELSE '' END FROM Validacion_Licencia_Federal lic WHERE lic.Candidato=RC.Candidato)
        ,Cliente= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT AE.Nombre_Cliente FROM [rh_Ventas_Alta] AE WHERE AE.Cliente=RC.Cliente) END
        ,Fase = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
		,A_RAL = CASE WHEN A_RAL>0 THEN 'ARAL' ELSE '' END
        ,RC.Servicio
        ,Nombre_Candidato=TRANSLATE(UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')
        ,[Aplicacion] = RC.Fecha_Aplicacion
        ,[Fecha_Entregado]=RC.Fecha_Entregado
        ,[Ejecutivo] = UPPER(RC.Ejecutivo)
        ,[HO] = RC.Gestor
        ,[Dias] = CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, GETDATE()) WHEN RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, RC.Fecha_Entregado) ELSE '-1' END
       ,[Tiempo_IL] = CASE WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN CONCAT(dbo.count_days_with_decimal(RC.Fecha, GETDATE()),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, GETDATE()))%1440/14.4)) WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN CONCAT(dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_INV),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, RC.Fecha_Entregado_INV))%1440/14.4)) ELSE '' END
        ,[Tiempo_ESE] = CASE WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN CONCAT(dbo.count_days_with_decimal(RC.Fecha, GETDATE()),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, GETDATE()))%1440/14.4)) WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN CONCAT(dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_ESE),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, RC.Fecha_Entregado_ESE))%1440/14.4)) ELSE '' END
        ,[Tiempo] = CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN CONCAT(dbo.count_days_with_decimal(RC.Fecha, GETDATE()),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, GETDATE()))%1440/14.4)) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN CONCAT(dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, RC.Fecha_Entregado))%1440/14.4)) ELSE '' END
        ,[Viatico] = RC.Viatico
        ,[Solicitud_De] = RC.Solicitud_De
        ,[Progreso] = (SELECT (Datos_Generales+Datos_Adicionales+Documentos+salud+Sociales+Ubicacion+Estructura+Ref_Vecinal+Obs_Generales) as Total from Progreso_Gestor WHERE Candidato=RC.Candidato)
        ,[Servicio_Solicitado] =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Servicio_Solicitado))
        ,[Repetidos] = (SELECT COUNT(rh_Candidatos_Datos.Candidato) FROM rh_Candidatos_Datos left join rh_Candidatos on rh_Candidatos_Datos.Candidato = rh_Candidatos.Candidato WHERE ((rh_Candidatos_Datos.Nombres=CD.Nombres and rh_Candidatos_Datos.Apellido_Paterno=CD.Apellido_Paterno and rh_Candidatos_Datos.Apellido_Materno=CD.Apellido_Materno)) and rh_Candidatos.Ejecutivo<>'MIGUELCASANOVA')
        ,[Solicita]= (SELECT Nombre FROM rh_Candidatos_Personas_Solicitan WHERE ID=RC.Nombre_Cliente)
        ,RC.Factura
        ,Enlace_Drive
        ,RC.CC_Cliente
        ,ob.Viable
		,RAL = cral.Candidato
        ,RC.ID_Busqueda_RAL
        ,RC.Fecha_Entregado_INV
        ,RC.Fecha_Entregado_ESE
        ,RC.replicado
		,CD.Aprobacion
		,[Cliente_Activo] = (SELECT Activo FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente)
    FROM rh_Candidatos RC
        INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato
        LEFT JOIN rh_Candidatos_Obs_Generales ob ON RC.Candidato=ob.Candidato
		LEFT JOIN rh_Candidatos_RAL cral ON RC.Candidato=cral.Candidato
        INNER JOIN rh_Candidatos_Personas_Solicitan cp ON rc.Nombre_Cliente=cp.ID
        WHERE RC.Nombre_Cliente = (SELECT ID FROM rh_Candidatos_Personas_Solicitan WHERE Usuario=:Contacto AND Cliente=:Cliente) AND  rc.Ejecutivo<>'miguelcasanova'
        ORDER BY RC.Fecha DESC");
        $stmt->bindParam(":Contacto", $Contacto, PDO::PARAM_STR);
        $stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_STR); */
		$procedure = "sp_Servicios_x_Usuario";

        $stmt = $this->db->prepare("{CALL $procedure(?,?)}");
        $stmt->bindParam(1, $Contacto, PDO::PARAM_STR);
        $stmt->bindParam(2, $Cliente, PDO::PARAM_INT);
		
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }


    public function getModificacionEjecutivoGestor()
    {
        $Candidato = $this->getCandidato();
        $stmt = $this->db->prepare("SELECT Ejecutivo_modificacion,Gestor_modificacion FROM rh_candidatos WHERE Candidato=:Candidato ");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->execute();
        $stmt->execute();
        $fetch = $stmt->fetchObject();

        return $fetch;
    }

    public function updateModificacionEjecutivo()
    {
        $Candidato = $this->getCandidato();
        $stmt = $this->db->prepare("UPDATE TOP(1) rh_candidatos SET Ejecutivo_modificacion=(SELECT (CASE WHEN Ejecutivo_modificacion IS NULL THEN 0  ELSE Ejecutivo_modificacion END) +1 FROM rh_candidatos WHERE Candidato=:Candidato1) WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Candidato1", $Candidato, PDO::PARAM_INT);
        $fetch = $stmt->execute();
        return $fetch;
    }
    public function updateModificacionGestor()
    {
        $Candidato = $this->getCandidato();
        $stmt = $this->db->prepare("UPDATE TOP(1) rh_candidatos SET Gestor_modificacion=(SELECT (CASE WHEN Gestor_modificacion IS NULL THEN 0  ELSE Gestor_modificacion END) +1 FROM rh_candidatos WHERE Candidato=:Candidato1) WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Candidato1", $Candidato, PDO::PARAM_INT);
        $fetch = $stmt->execute();
        return $fetch;
    }

    public function getServiciosSOI()
    {

        $stmt = $this->db->prepare("SELECT Creado, Folio=RC.Candidato
        ,[Solicitud]=RC.Fecha
        ,RC.Estado
        ,[Estatus] = CASE WHEN RC.Servicio=298 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Ral en Proceso' WHEN (RC.Servicio=299 OR RC.Servicio=231) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Investigación en Proceso' WHEN (RC.Servicio=300 OR RC.Servicio=230) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita en Proceso' WHEN RC.Servicio=310 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Validación de Licencia en Proceso' WHEN RC.Servicio=324 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita Presencial en Proceso' WHEN RC.Servicio=328 AND RC.Estado=250 OR RC.Estado=251 THEN 'Análisis de RAL en Proceso' WHEN RC.Estado=252 THEN 'Finalizado' WHEN RC.Estado=254 THEN 'Facturado' WHEN RC.Estado=258 THEN 'Cancelado' WHEN RC.Estado=249 THEN 'Pausado' WHEN RC.Servicio=291 AND RC.Estado=250 OR RC.Estado=251 THEN 'RAL Consultado' ELSE '' END
        ,VLF = (SELECT TOP(1) CASE WHEN Candidato IS NOT NULL THEN 'VLF + ' ELSE '' END FROM Validacion_Licencia_Federal lic WHERE lic.Candidato=RC.Candidato)
        ,[Empresa] = (SELECT Nombre_Empresa FROM rh_Ventas_Empresas WHERE Empresa=(SELECT Empresa FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente))
        ,Cliente= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT AE.Nombre_Cliente FROM [rh_Ventas_Alta] AE WHERE AE.Cliente=RC.Cliente) END
        ,Plaza_Cliente
        ,Fase = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
        ,A_RAL = CASE WHEN A_RAL=0 THEN '' ELSE 'ARAL' END
        ,RC.Servicio
        ,Nombre_Candidato=TRANSLATE(UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')
        ,[Puesto] = RC.Puesto
        ,[Aplicacion] = RC.Fecha_Aplicacion
        ,[Fecha_Entregado]=RC.Fecha_Entregado
        ,[Ejecutivo] = UPPER(RC.Ejecutivo)
        ,[HO] = RC.Gestor
        ,[Dias] = CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, GETDATE()) WHEN RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, RC.Fecha_Entregado) ELSE '-1' END
        ,[Tiempo_IL] = CASE WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_INV IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_INV) ELSE '0' END
        ,[Tiempo_ESE] = CASE WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_ESE IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_ESE) ELSE '0' END
        ,[Tiempo] = CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado) ELSE '0' END
        ,[Viatico] = RC.Viatico
        ,[Solicitud_De] = RC.Solicitud_De
        ,[Progreso] = (SELECT (Datos_Generales+Datos_Adicionales+Documentos+salud+Sociales+Ubicacion+Estructura+Ref_Vecinal+Obs_Generales) as Total from Progreso_Gestor WHERE Candidato=RC.Candidato)
        ,[Servicio_Solicitado] =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Servicio_Solicitado))
        ,[Ciudad]=(SELECT Municipio FROM rh_Candidatos_Ubicacion WHERE Candidato=RC.Candidato)
        ,[Estado_MX]=(SELECT Descripcion FROM General_Estados WHERE Estado=(SELECT Estado FROM rh_Candidatos_Ubicacion WHERE Candidato=RC.Candidato))
        ,[Repetidos] = (SELECT COUNT(rh_Candidatos_Datos.Candidato) FROM rh_Candidatos_Datos left join rh_Candidatos on rh_Candidatos_Datos.Candidato = rh_Candidatos.Candidato WHERE ((rh_Candidatos_Datos.Nombres=CD.Nombres and rh_Candidatos_Datos.Apellido_Paterno=CD.Apellido_Paterno and rh_Candidatos_Datos.Apellido_Materno=CD.Apellido_Materno)) and rh_Candidatos.Ejecutivo<>'MIGUELCASANOVA')
        ,RC.Factura
        ,Enlace_Drive
        ,[Centro_C] = (SELECT Centro_Costos FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente)
        ,RC.Razon
        ,[Solicita] = (SELECT Nombre FROM rh_Candidatos_Personas_Solicitan WHERE ID=RC.Nombre_Cliente)
        ,CC_Cliente
        ,Comentario_Cliente
        ,Comentario_Cancelado
        ,ISNULL(Comentario_Finalizado, '') AS Comentario_Finalizado
        ,ob.Viable
        ,RC.IL
        ,RC.ESE
    FROM rh_Candidatos RC
        INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato
        LEFT JOIN rh_Candidatos_Obs_Generales ob ON RC.Candidato=ob.Candidato
        INNER JOIN SOI ON RC.Candidato=SOI.Candidato 
         WHERE rc.Ejecutivo<>'miguelcasanova' and RC.Cliente<>0 
        ORDER BY RC.Fecha DESC");
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function countCandidatosPorCliente()
    {
        $Cliente = $this->getCliente();
        $stmt = $this->db->prepare("SELECT count(*) as Total FROM rh_Candidatos WHERE Cliente=:Cliente");
        $stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);
        $fetch = $stmt->execute();
        $fetch = $stmt->fetchObject();

        return $fetch;
    }
    public function countCandidatosPorEmpresa()
    {
        $empresa = $this->getEmpresa();
        $stmt = $this->db->prepare("SELECT count(*) as Total FROM rh_Candidatos rc INNER JOIN rh_Ventas_Alta rva ON rc.Cliente=rva.Cliente WHERE rva.empresa=:empresa");
        $stmt->bindParam(":empresa", $empresa, PDO::PARAM_INT);
        $fetch = $stmt->execute();
        $fetch = $stmt->fetchObject();

        return $fetch;
    }

	 public function getServiciosPorRangoDeFechaConCanceladosCharger()
    {
        $date1 = $this->getFecha_solicitud();
        $date2 = $this->getFecha_entregado();

        $stmt = $this->db->prepare("WITH CandidatosLimpios AS (
			SELECT
				Candidato,
				UPPER(TRANSLATE(LTRIM(Nombres) + ' ' + LTRIM(Apellido_Paterno) + ' ' + LTRIM(Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')) AS Nombre_Completo
			FROM rh_Candidatos_Datos
		)
		SELECT RC.Fecha_Entregado_INV ,  va.Cliente id_cliente,Creado,RC.Fecha, Folio=RC.Candidato
        ,[Solicitud]=RC.Fecha
        ,RC.Estado
		,RC.replicado
		,RC.replicado
		,RC.Nivel
		,va.Empresa id_empresa
        ,[Estatus] = CASE WHEN RC.Servicio='351' THEN 'VD' WHEN RC.Servicio=298 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Ral en Proceso' WHEN (RC.Servicio=299 OR RC.Servicio=231) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Investigación en Proceso' WHEN (RC.Servicio=300 OR RC.Servicio=230) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita en Proceso' WHEN RC.Servicio=310 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Validación de Licencia en Proceso' WHEN RC.Servicio=324 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita Presencial en Proceso' WHEN RC.Servicio=328 AND RC.Estado=250 OR RC.Estado=251 THEN 'Análisis de RAL en Proceso' WHEN RC.Estado=252 THEN 'Finalizado' WHEN RC.Estado=254 THEN 'Facturado' WHEN RC.Estado=258 THEN 'Cancelado' WHEN RC.Estado=249 THEN 'Pausado' WHEN RC.Servicio=291 AND RC.Estado=250 OR RC.Estado=251 THEN 'RAL Consultado' ELSE '' END
        ,VLF = (SELECT TOP 1 CASE WHEN Candidato IS NOT NULL THEN 'VLF + ' ELSE '' END FROM Validacion_Licencia_Federal lic WHERE lic.Candidato=RC.Candidato)
        ,[Empresa] = (SELECT Nombre_Empresa FROM rh_Ventas_Empresas WHERE Empresa=(SELECT Empresa FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente))
        ,Cliente= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT AE.Nombre_Cliente FROM [rh_Ventas_Alta] AE WHERE AE.Cliente=RC.Cliente) END
        ,Plaza_Cliente
        ,Fase = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
		,A_RAL = CASE WHEN A_RAL>0 THEN 'ARAL' ELSE '' END
        ,RC.Servicio
    	,Nombre_Candidato=TRANSLATE(UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')
		,Puesto
        ,[Aplicacion] = RC.Fecha_Aplicacion
        ,[Fecha_Entregado]=RC.Fecha_Entregado
        ,[Ejecutivo] = UPPER(RC.Ejecutivo)
        ,[HO] = RC.Gestor
        ,[Dias] =  CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN  CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, GETDATE()) WHEN RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, RC.Fecha_Entregado) ELSE '-1' END ELSE  '0' END ELSE  '0' END
        ,[Tiempo_IL] =  CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN  CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN CASE WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_INV IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_INV) ELSE '0' END ELSE  '0.0'   END ELSE  '0.0' END
        ,[Tiempo_ESE] =  CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN  CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN CASE WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_ESE IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_ESE) ELSE '0' END ELSE  '0.0'   END ELSE  '0.0' END
        ,[Tiempo] =  CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN  CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado) ELSE '0' END ELSE  '0.0'   END ELSE  '0.0' END
        ,[Viatico] = RC.Viatico
        ,[Solicitud_De] = RC.Solicitud_De
        ,[Progreso] = (SELECT (Datos_Generales+Datos_Adicionales+Documentos+salud+Sociales+Ubicacion+Estructura+Ref_Vecinal+Obs_Generales) as Total from Progreso_Gestor WHERE Candidato=RC.Candidato)
        ,[Servicio_Solicitado] =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Servicio_Solicitado))
        ,[Ciudad]=(SELECT Municipio FROM rh_Candidatos_Ubicacion WHERE Candidato=RC.Candidato)
        ,[Estado_MX]=(SELECT Descripcion FROM General_Estados WHERE Estado=(SELECT Estado FROM rh_Candidatos_Ubicacion WHERE Candidato=RC.Candidato))
        ,COUNT(*) OVER (PARTITION BY CL.Nombre_Completo) - 1 AS Repetidos
        ,RC.Factura
        ,Enlace_Drive
        ,[Centro_C] = (SELECT Centro_Costos FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente)
        ,RC.Razon
        ,[Solicita] = (SELECT Nombre FROM rh_Candidatos_Personas_Solicitan WHERE ID=RC.Nombre_Cliente)
		,CC_Cliente
        ,Comentario_Cliente
        ,Comentario_Cancelado
        ,ISNULL(Comentario_Finalizado, '') AS Comentario_Finalizado
        ,ob.Viable
        ,RC.IL
        ,RC.ESE
		,RC.Factura
    FROM rh_Candidatos RC
        INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato 
        LEFT JOIN rh_Candidatos_Obs_Generales ob ON RC.Candidato=ob.Candidato
		INNER JOIN CandidatosLimpios CL ON CL.Candidato = RC.Candidato
		INNER JOiN rh_Ventas_Alta va on va.Cliente=RC.Cliente
         WHERE rc.Ejecutivo<>'miguelcasanova' AND CONVERT(DATE,Fecha) BETWEEN :date1 AND :date2 AND (va.Empresa=413 OR va.Empresa=480) 
        ORDER BY RC.Fecha DESC");
        $stmt->bindParam(":date1", $date1, PDO::PARAM_STR);
        $stmt->bindParam(":date2", $date2, PDO::PARAM_STR);
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }


    public function getServiciosUltimos30Charger()
    {
        $stmt = $this->db->prepare("SELECT  RC.Fecha, RC.Fecha_Entregado_INV ,Folio=RC.Candidato
        ,[Solicitud]=RC.Fecha
        ,RC.Estado
        ,[Estatus] = CASE WHEN RC.Servicio='351' THEN 'VD'  WHEN RC.Servicio=298 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Ral en Proceso' WHEN (RC.Servicio=299 OR RC.Servicio=231) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Investigación en Proceso' WHEN (RC.Servicio=300 OR RC.Servicio=230) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita en Proceso' WHEN RC.Servicio=310 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Validación de Licencia en Proceso' WHEN RC.Servicio=324 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita Presencial en Proceso' WHEN RC.Servicio=328 AND RC.Estado=250 OR RC.Estado=251 THEN 'Análisis de RAL en Proceso' WHEN RC.Estado=252 THEN 'Finalizado' WHEN RC.Estado=254 THEN 'Facturado' WHEN RC.Estado=258 THEN 'Cancelado' WHEN RC.Estado=249 THEN 'Pausado' WHEN RC.Servicio=291 AND RC.Estado=250 OR RC.Estado=251 THEN 'RAL Consultado' ELSE '' END
        ,VLF = (SELECT TOP 1 CASE WHEN Candidato IS NOT NULL THEN 'VLF + ' ELSE '' END FROM Validacion_Licencia_Federal lic WHERE lic.Candidato=RC.Candidato)
        ,[Empresa] = (SELECT Nombre_Empresa FROM rh_Ventas_Empresas WHERE Empresa=(SELECT Empresa FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente))
        ,Cliente= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT AE.Nombre_Cliente FROM [rh_Ventas_Alta] AE WHERE AE.Cliente=RC.Cliente) END
        ,Fase = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
		,A_RAL = CASE WHEN A_RAL>0 THEN 'ARAL' ELSE '' END
        ,RC.Servicio
        ,Nombre_Candidato=TRANSLATE(UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')
        ,[Aplicacion] = RC.Fecha_Aplicacion
        ,[Fecha_Entregado]=RC.Fecha_Entregado
        ,[Ejecutivo] = UPPER(RC.Ejecutivo)
        ,[HO] = RC.Gestor
        ,[Dias] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, GETDATE()) WHEN RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, RC.Fecha_Entregado) ELSE '-1' END ELSE  '0' END
        ,[Tiempo_IL] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN CASE WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_INV IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_INV) ELSE '0' END ELSE  '0.0' END
        ,[Tiempo_ESE] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN CASE WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_ESE IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_ESE) ELSE '0' END ELSE  '0.0' END
        ,[Tiempo] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado) ELSE '0' END ELSE  '0.0' END
        ,[Viatico] = RC.Viatico
        ,[Solicitud_De] = RC.Solicitud_De
        ,[Progreso] = (SELECT (Datos_Generales+Datos_Adicionales+Documentos+salud+Sociales+Ubicacion+Estructura+Ref_Vecinal+Obs_Generales) as Total from Progreso_Gestor WHERE Candidato=RC.Candidato)
        ,[Servicio_Solicitado] =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Servicio_Solicitado))
        ,[Repetidos] = (SELECT COUNT(rh_Candidatos_Datos.Candidato) FROM rh_Candidatos_Datos left join rh_Candidatos on rh_Candidatos_Datos.Candidato = rh_Candidatos.Candidato WHERE ((rh_Candidatos_Datos.Nombres COLLATE Latin1_general_CI_AI =CD.Nombres COLLATE Latin1_general_CI_AI and rh_Candidatos_Datos.Apellido_Paterno COLLATE Latin1_general_CI_AI =CD.Apellido_Paterno COLLATE Latin1_general_CI_AI and rh_Candidatos_Datos.Apellido_Materno COLLATE Latin1_general_CI_AI =CD.Apellido_Materno COLLATE Latin1_general_CI_AI)) and rh_Candidatos.Ejecutivo<>'MIGUELCASANOVA') 
        ,RC.Factura
        ,Enlace_Drive
        ,[Centro_C] = (SELECT Centro_Costos FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente)
        ,RC.Razon
        ,[Solicita] = (SELECT Nombre FROM rh_Candidatos_Personas_Solicitan WHERE ID=RC.Nombre_Cliente)
		,ob.Viable
    FROM rh_Candidatos RC
        INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato 
		LEFT JOIN rh_Candidatos_Obs_Generales ob ON RC.Candidato=ob.Candidato
        INNER JOiN rh_Ventas_Alta va on va.Cliente=RC.Cliente
   		WHERE rc.Ejecutivo<>'miguelcasanova' AND Fecha >= DATEADD(DAY, -30, GETDATE())  AND (va.Empresa=413 OR va.Empresa=480 OR RC.Ejecutivo=:ejecutivo)
        ORDER BY Fecha DESC");
        $stmt->bindParam(":ejecutivo", $_SESSION['identity']->username, PDO::PARAM_STR);
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }


    public function getServiciosEnProcesoCharger()
    {
    /*    $stmt = $this->db->prepare("SELECT RC.Fecha_Entregado_INV , Folio=RC.Candidato
        ,[Solicitud]=RC.Fecha
        ,RC.Estado
		        ,RC.Nivel

        ,[Estatus] = CASE WHEN RC.Servicio='353' THEN 'ISELA'  WHEN RC.Servicio='354' THEN 'ISELA + INV' WHEN RC.Servicio='355' THEN 'ISELA + INV + ESE'  WHEN RC.Servicio='356' THEN 'ISELA + INV + ESE + VISITA'  WHEN RC.Servicio='351' THEN 'VD'  WHEN RC.Servicio=298 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Ral en Proceso' WHEN (RC.Servicio=299 OR RC.Servicio=231) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Investigación en Proceso' WHEN (RC.Servicio=300 OR RC.Servicio=230) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita en Proceso' WHEN RC.Servicio=310 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Validación de Licencia en Proceso' WHEN RC.Servicio=324 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita Presencial en Proceso' WHEN RC.Servicio=328 AND RC.Estado=250 OR RC.Estado=251 THEN 'Análisis de RAL en Proceso' WHEN RC.Estado=252 THEN 'Finalizado' WHEN RC.Estado=254 THEN 'Facturado' WHEN RC.Estado=258 THEN 'Cancelado' WHEN RC.Estado=249 THEN 'Pausado' WHEN RC.Servicio=291 AND RC.Estado=250 OR RC.Estado=251 THEN 'RAL Consultado' ELSE '' END
        ,VLF = (SELECT TOP 1 CASE WHEN Candidato IS NOT NULL THEN 'VLF + ' ELSE '' END FROM Validacion_Licencia_Federal lic WHERE lic.Candidato=RC.Candidato)
        ,Cliente= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT AE.Nombre_Cliente FROM [rh_Ventas_Alta] AE WHERE AE.Cliente=RC.Cliente) END
		,Empresa= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT RVE.Nombre_Empresa FROM [rh_Ventas_Alta] AE INNER JOIN rh_Ventas_Empresas RVE ON AE.Empresa=RVE.Empresa WHERE AE.Cliente=RC.Cliente) END
        ,Fase = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
		,A_RAL = CASE WHEN A_RAL>0 THEN 'ARAL' ELSE '' END
        ,Nombre_Candidato=TRANSLATE(UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')
        ,[Aplicacion] = RC.Fecha_Aplicacion
        ,[Fecha_Entregado]=RC.Fecha_Entregado 
        ,[Ejecutivo] = UPPER(RC.Ejecutivo)
        ,[HO] = RC.Gestor
        ,[Dias] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, GETDATE()) WHEN RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, RC.Fecha_Entregado) ELSE '-1' END  ELSE  '0' END
        ,[Tiempo_IL] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN CASE WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_INV IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_INV) ELSE '0' END ELSE  '0.0' END
        ,[Tiempo_ESE] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN CASE WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_ESE IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_ESE) ELSE '0' END ELSE  '0.0' END
        ,[Tiempo] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado) ELSE '0' END ELSE  '0.0' END
		,[Viatico] = RC.Viatico
        ,[Solicitud_De] = RC.Solicitud_De
        ,[Progreso] = (SELECT (Datos_Generales+Datos_Adicionales+Documentos+salud+Sociales+Ubicacion+Estructura+Ref_Vecinal+Obs_Generales) as Total from Progreso_Gestor WHERE Candidato=RC.Candidato)
        ,[Servicio_Solicitado] =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Servicio_Solicitado))
        ,[Repetidos] = (SELECT COUNT(rh_Candidatos_Datos.Candidato) FROM rh_Candidatos_Datos left join rh_Candidatos on rh_Candidatos_Datos.Candidato = rh_Candidatos.Candidato WHERE ((rh_Candidatos_Datos.Nombres=CD.Nombres and rh_Candidatos_Datos.Apellido_Paterno=CD.Apellido_Paterno and rh_Candidatos_Datos.Apellido_Materno=CD.Apellido_Materno) OR (rh_Candidatos_Datos.CURP=CD.CURP and rh_Candidatos_Datos.CURP<>'')) and rh_Candidatos.Ejecutivo<>'MIGUELCASANOVA')
        ,RC.Factura
        ,Enlace_Drive
        ,ob.Viable
		,RC.replicado
		,(SELECT count(1) FROM rh_Candidatos_Datos_Extra WHERE Candidato=RC.Candidato)	as	Bandera_Datos_Extra
    FROM rh_Candidatos RC
        INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato 
        LEFT JOIN rh_Candidatos_Obs_Generales ob ON RC.Candidato=ob.Candidato
        INNER JOiN rh_Ventas_Alta va on va.Cliente=RC.Cliente
        WHERE rc.Ejecutivo<>'miguelcasanova' AND rc.Estado < 252 AND (va.Empresa=413 OR va.Empresa=480 OR RC.Ejecutivo=:ejecutivo)
        ORDER BY Fecha DESC");*/
			
		$procedure  = "sp_ServiciosEnProceso_Charger";

        $stmt = $this->db->prepare("{CALL $procedure(:ejecutivo)}");
		
        $stmt->bindParam(":ejecutivo", $_SESSION['identity']->username, PDO::PARAM_STR);
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

	
	public function getServiciosCliente($id_encuesta)
    {
    /*    $stmt = $this->db->prepare("SELECT TOP(7200) Folio=RC.Candidato,RC.Cliente ID_Ciente
        ,[Solicitud]=RC.Fecha
        ,RC.Estado
        ,[Estatus] = CASE WHEN RC.Servicio='353' THEN 'ISELA'  WHEN RC.Servicio='354' THEN 'ISELA + INV' WHEN RC.Servicio='355' THEN 'ISELA + INV + ESE'  WHEN RC.Servicio='356' THEN 'ISELA + INV + ESE + VISITA'  WHEN RC.Servicio='351' THEN 'VD' WHEN RC.Servicio=298 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Ral en Proceso' WHEN (RC.Servicio=299 OR RC.Servicio=231) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Investigación en Proceso' WHEN (RC.Servicio=300 OR RC.Servicio=230) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita en Proceso' WHEN RC.Servicio=310 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Validación de Licencia en Proceso' WHEN RC.Servicio=324 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita Presencial en Proceso' WHEN RC.Servicio=328 AND RC.Estado=250 OR RC.Estado=251 THEN 'Análisis de RAL en Proceso' WHEN RC.Estado=252 THEN 'Finalizado' WHEN RC.Estado=254 THEN 'Facturado' WHEN RC.Estado=258 THEN 'Cancelado' WHEN RC.Estado=249 THEN 'Pausado' WHEN RC.Servicio=291 AND RC.Estado=250 OR RC.Estado=251 THEN 'RAL Consultado' ELSE '' END
        ,VLF = (SELECT TOP 1 CASE WHEN Candidato IS NOT NULL THEN 'VLF + ' ELSE '' END FROM Validacion_Licencia_Federal lic WHERE lic.Candidato=RC.Candidato)
        ,Cliente= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT AE.Nombre_Cliente FROM [rh_Ventas_Alta] AE WHERE AE.Cliente=RC.Cliente) END
        ,Fase = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
		,A_RAL = CASE WHEN A_RAL>0 THEN 'ARAL' ELSE '' END
        ,RC.Servicio
        ,Nombre_Candidato=TRANSLATE(UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')
        ,[Aplicacion] = RC.Fecha_Aplicacion
        ,[Fecha_Entregado]=RC.Fecha_Entregado
        ,[Ejecutivo] = UPPER(RC.Ejecutivo)
        ,[HO] = RC.Gestor
        ,[Dias] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, GETDATE()) WHEN RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, RC.Fecha_Entregado) ELSE '-1' END ELSE  '0' END
        ,[Tiempo_IL] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN CASE WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN CONCAT(dbo.count_days(RC.Fecha, GETDATE()),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, GETDATE()))%1440/14.4)) WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN CONCAT(dbo.count_days(RC.Fecha, RC.Fecha_Entregado_INV),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, RC.Fecha_Entregado_INV))%1440/14.4)) ELSE '' END ELSE  '0.0' END
        ,[Tiempo_ESE] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN CASE WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN CONCAT(dbo.count_days(RC.Fecha, GETDATE()),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, GETDATE()))%1440/14.4)) WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN CONCAT(dbo.count_days(RC.Fecha, RC.Fecha_Entregado_ESE),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, RC.Fecha_Entregado_ESE))%1440/14.4)) ELSE '' END ELSE  '0.0' END
        ,[Tiempo] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN CONCAT(dbo.count_days(RC.Fecha, GETDATE()),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, GETDATE()))%1440/14.4)) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN CONCAT(dbo.count_days(RC.Fecha, RC.Fecha_Entregado),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, RC.Fecha_Entregado))%1440/14.4)) ELSE '' END ELSE  '0.0' END
        ,[Viatico] = RC.Viatico
        ,[Solicitud_De] = RC.Solicitud_De
        ,[Progreso] = (SELECT (Datos_Generales+Datos_Adicionales+Documentos+salud+Sociales+Ubicacion+Estructura+Ref_Vecinal+Obs_Generales) as Total from Progreso_Gestor WHERE Candidato=RC.Candidato)
        ,[Servicio_Solicitado] =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Servicio_Solicitado))
        ,[Repetidos] = (SELECT COUNT(rh_Candidatos_Datos.Candidato) FROM rh_Candidatos_Datos left join rh_Candidatos on rh_Candidatos_Datos.Candidato = rh_Candidatos.Candidato WHERE ((rh_Candidatos_Datos.Nombres=CD.Nombres and rh_Candidatos_Datos.Apellido_Paterno=CD.Apellido_Paterno and rh_Candidatos_Datos.Apellido_Materno=CD.Apellido_Materno)) and rh_Candidatos.Ejecutivo<>'MIGUELCASANOVA')
		 ,RC.replicado
        ,[Solicita]= (SELECT Nombre FROM rh_Candidatos_Personas_Solicitan WHERE ID=RC.Nombre_Cliente)
        ,RC.Factura
        ,Enlace_Drive
        ,RC.CC_Cliente
        ,ob.Viable
		,RAL = cral.Candidato
        ,RC.ID_Busqueda_RAL
        ,RC.Fecha_Entregado_INV
        ,RC.Fecha_Entregado_ESE
		,[Cliente_Activo] = (SELECT Activo FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente)
		,CD.Aprobacion
        ,CD.Fecha_Aprobacion
		,(SELECT count(1) FROM rh_Candidatos_Datos_Extra WHERE Candidato=RC.Candidato)	as	Bandera_Datos_Extra
    FROM rh_Candidatos RC
        INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato
        LEFT JOIN rh_Candidatos_Obs_Generales ob ON RC.Candidato=ob.Candidato
		LEFT JOIN rh_Candidatos_RAL cral ON RC.Candidato=cral.Candidato
        WHERE rc.Ejecutivo<>'miguelcasanova' AND rc.Estado < 252
        ORDER BY RC.Fecha DESC");*/
				  
		$procedure  = "sp_ServiciosCliente";

        $stmt = $this->db->prepare("{CALL $procedure}");
		
		//$stmt = $this->db->prepare("{CALL $procedure(:id_encuesta)}");		  
        //$stmt->bindParam(":id_encuesta", $id_encuesta, PDO::PARAM_INT);
				  
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

	public function duplicateTotal()
    {
        $result = false;

        $Candidato = $this->getMax() + 1;
        $Folio = $this->getCandidato();

        $stmt = $this->db->prepare("INSERT INTO rh_Candidatos(Candidato, Fecha, Puesto, Ciudad, Ejecutivo, Razon, Estado, Servicio_Solicitado, Servicio, Cliente, Nombre_Cliente, Viatico, Foto, Comentario_Cliente, CC_Cliente, Plaza_Cliente, Factura, Nivel,Comentario_Cohabitan,Comentario_Economia,Comentario_Escolaridad,Comentario_Documentos,Comentario_Vivienda,ID_Busqueda_RAL,INFONAVIT,Enlace_Drive,Contactado,Candidato_Origen,ID_Document,Fecha_Aviso_Firmado) SELECT :Candidato, GETDATE(), Puesto, Ciudad, Ejecutivo, Razon, Estado, Servicio_Solicitado, Servicio, Cliente, Nombre_Cliente, 0, 0, Comentario_Cliente, CC_Cliente, Plaza_Cliente, '', Nivel,Comentario_Cohabitan,Comentario_Economia,Comentario_Escolaridad,Comentario_Documentos,Comentario_Vivienda,ID_Busqueda_RAL,INFONAVIT,Enlace_Drive,2,:Folio2, ID_Document,Fecha_Aviso_Firmado FROM rh_Candidatos WHERE Candidato=:Folio");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Folio2", $Folio, PDO::PARAM_INT);
        $stmt->bindParam(":Folio", $Folio, PDO::PARAM_INT);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
            $this->setCandidato($Candidato);
        }
        return $result;
    }
   
	
    public function duplicateCharger()
    {
        $result = false;

        $Candidato = $this->getMax() + 1;
        $Folio = $this->getCandidato();

        $stmt = $this->db->prepare("INSERT INTO rh_Candidatos(Candidato, Fecha, Puesto, Ciudad, Ejecutivo, Razon, Estado, Servicio_Solicitado, Servicio, Cliente, Nombre_Cliente, Viatico, Foto, Comentario_Cliente, CC_Cliente, Plaza_Cliente, Factura, Nivel,Comentario_Cohabitan,Comentario_Economia,Comentario_Escolaridad,Comentario_Documentos,Comentario_Vivienda,ID_Busqueda_RAL,INFONAVIT,Enlace_Drive,replicado,Candidato_Origen,ID_Document,Fecha_Aviso_Firmado) SELECT :Candidato, GETDATE(), Puesto, Ciudad, Ejecutivo, Razon, Estado, Servicio_Solicitado, 298, Cliente, Nombre_Cliente, 0, 0, Comentario_Cliente, CC_Cliente, Plaza_Cliente, '', Nivel,Comentario_Cohabitan,Comentario_Economia,Comentario_Escolaridad,Comentario_Documentos,Comentario_Vivienda,ID_Busqueda_RAL,INFONAVIT,Enlace_Drive,2,:Folio2, ID_Document,Fecha_Aviso_Firmado FROM rh_Candidatos WHERE Candidato=:Folio");

		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Folio", $Folio, PDO::PARAM_INT);
		$stmt->bindParam(":Folio2", $Folio, PDO::PARAM_INT);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
            $this->setCandidato($Candidato);
        }
        return $result;
    }
	
	public function getMargenUtilidades($start_date, $end_date)
    {
        $procedure = "sp_MargenUtilidades";

        $stmt = $this->db->prepare("{CALL $procedure(:start_date, :end_date)}");

        $stmt->bindParam(":start_date", $start_date, PDO::PARAM_INT);
        $stmt->bindParam(":end_date", $end_date, PDO::PARAM_INT);

        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }
	
	public function updateEstado()
    {

        $result = false;

        $Candidato = $this->getCandidato();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Estado=250 ,Modificado=GETDATE() WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);


        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
            //$this->setId($this->db->lastInsertId());
        }
        return $result;
    }
	
  	public function getServiciosRALPorRangoDeFechaConCanceladosEmpresa($Empresa)
    {
        $date1 = $this->getFecha_solicitud();
        $date2 = $this->getFecha_entregado();

     /*   $stmt = $this->db->prepare("SELECT Creado, Folio=RC.Candidato
        ,[Solicitud]=RC.Fecha
        ,RC.Estado
        ,[Estatus] = CASE WHEN RC.Servicio=298 AND (RC.Estado <= 251) THEN 'Ral en Proceso' WHEN (RC.Servicio=299 OR RC.Servicio=231) AND (RC.Estado <= 251) THEN 'Investigación en Proceso' WHEN (RC.Servicio=300 OR RC.Servicio=230) AND (RC.Estado <= 251) THEN 'Visita en Proceso' WHEN RC.Servicio=310 AND (RC.Estado <= 251) THEN 'Validación de Licencia en Proceso' WHEN RC.Servicio=324 AND (RC.Estado <= 251) THEN 'Visita Presencial en Proceso' WHEN RC.Estado=328 THEN 'Análisis de RAL en Proceso' WHEN RC.Estado=252 THEN 'Finalizado' WHEN RC.Estado=254 THEN 'Facturado' WHEN RC.Estado=258 THEN 'Cancelado' ELSE '' END
        ,VLF = (SELECT TOP(1) CASE WHEN Candidato IS NOT NULL THEN 'VLF + ' ELSE '' END FROM Validacion_Licencia_Federal lic WHERE lic.Candidato=RC.Candidato)
        ,[Empresa] = (SELECT Nombre_Empresa FROM rh_Ventas_Empresas WHERE Empresa=(SELECT Empresa FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente))
        ,Cliente= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT AE.Nombre_Cliente FROM [rh_Ventas_Alta] AE WHERE AE.Cliente=RC.Cliente) END
        ,Plaza_Cliente
        ,Fase = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
		,A_RAL = CASE WHEN A_RAL>0 THEN 'ARAL' ELSE '' END
        ,RC.Servicio
        ,Nombre_Candidato=TRANSLATE(UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')
        ,[Puesto] = RC.Puesto
        ,[Aplicacion] = RC.Fecha_Aplicacion
        ,[Fecha_Entregado]=RC.Fecha_Entregado
        ,[Ejecutivo] = UPPER(RC.Ejecutivo)
        ,[HO] = RC.Gestor
        ,[Dias] = CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, GETDATE()) WHEN RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, RC.Fecha_Entregado) ELSE '-1' END
        ,[Tiempo_IL] = CASE WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_INV IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_INV) ELSE '0' END
        ,[Tiempo_ESE] = CASE WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_ESE IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_ESE) ELSE '0' END
        ,[Tiempo] = CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado) ELSE '0' END
        ,[Viatico] = RC.Viatico
        ,[Solicitud_De] = RC.Solicitud_De
        ,[Progreso] = (SELECT (Datos_Generales+Datos_Adicionales+Documentos+salud+Sociales+Ubicacion+Estructura+Ref_Vecinal+Obs_Generales) as Total from Progreso_Gestor WHERE Candidato=RC.Candidato)
        ,[Servicio_Solicitado] =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Servicio_Solicitado))
        ,[Ciudad]=(SELECT Municipio FROM rh_Candidatos_Ubicacion WHERE Candidato=RC.Candidato)
        ,[Estado_MX]=(SELECT Descripcion FROM General_Estados WHERE Estado=(SELECT Estado FROM rh_Candidatos_Ubicacion WHERE Candidato=RC.Candidato))
        ,[Repetidos] = (SELECT COUNT(rh_Candidatos_Datos.Candidato) FROM rh_Candidatos_Datos left join rh_Candidatos on rh_Candidatos_Datos.Candidato = rh_Candidatos.Candidato WHERE ((rh_Candidatos_Datos.Nombres=CD.Nombres and rh_Candidatos_Datos.Apellido_Paterno=CD.Apellido_Paterno and rh_Candidatos_Datos.Apellido_Materno=CD.Apellido_Materno)) and rh_Candidatos.Ejecutivo<>'MIGUELCASANOVA')
        ,RC.Factura
        ,Enlace_Drive
        ,[Centro_C] = (SELECT Centro_Costos FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente)
        ,RC.Razon
        ,[Solicita] = (SELECT Nombre FROM rh_Candidatos_Personas_Solicitan WHERE ID=RC.Nombre_Cliente)
        ,CC_Cliente
        ,Comentario_Cliente
        ,Comentario_Cancelado
        ,ISNULL(Comentario_Finalizado, '') AS Comentario_Finalizado
        ,ob.Viable
        ,RC.IL
        ,RC.ESE
    FROM rh_Candidatos RC
    INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato 
        LEFT JOIN rh_Candidatos_Obs_Generales ob ON RC.Candidato=ob.Candidato  LEFT JOIN [rh_Ventas_Alta] va on va.Cliente = rc.Cliente
        LEFT JOIN rh_Ventas_Empresas ve on va.Empresa = ve.Empresa
         WHERE rc.Ejecutivo<>'miguelcasanova' and RC.Cliente<>0 AND CONVERT(DATE,Fecha) BETWEEN :date1 AND :date2 AND  (RC.Servicio_Solicitado=291 OR RC.Servicio_Solicitado=298) AND ve.Empresa=:Empresa
        ORDER BY RC.Fecha DESC");
        $stmt->bindParam(":date1", $date1, PDO::PARAM_STR);
        $stmt->bindParam(":date2", $date2, PDO::PARAM_STR);
        $stmt->bindParam(":Empresa", $Empresa, PDO::PARAM_STR); */
	  	$procedure = "sp_ServiciosRAL_x_RangoDeFecha_CanceladosEmpresa";

        $stmt = $this->db->prepare("{CALL $procedure(:date1,:date2,:Empresa)}");
        $stmt->bindParam(":date1", date('Ymd', strtotime($date1)), PDO::PARAM_STR);
        $stmt->bindParam(":date2", date('Ymd', strtotime($date2)), PDO::PARAM_STR);
        $stmt->bindParam(":Empresa", $Empresa, PDO::PARAM_INT);
	  
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }
	
	public function getServiciosPorNivel()
    {
        $Contacto = $this->getContacto();
    /*    $stmt = $this->db->prepare("SELECT TOP(7200) RC.Fecha,RC.Fecha_Entregado_INV ,Folio=RC.Candidato,RC.Cliente ID_Ciente
        ,[Solicitud]=RC.Fecha
        ,RC.Estado
        ,[Estatus] = CASE WHEN RC.Servicio=298 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Ral en Proceso' WHEN (RC.Servicio=299 OR RC.Servicio=231) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Investigación en Proceso' WHEN (RC.Servicio=300 OR RC.Servicio=230) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita en Proceso' WHEN RC.Servicio=310 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Validación de Licencia en Proceso' WHEN RC.Servicio=324 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita Presencial en Proceso' WHEN RC.Servicio=328 AND RC.Estado=250 OR RC.Estado=251 THEN 'Análisis de RAL en Proceso' WHEN RC.Estado=252 THEN 'Finalizado' WHEN RC.Estado=254 THEN 'Facturado' WHEN RC.Estado=258 THEN 'Cancelado' WHEN RC.Estado=249 THEN 'Pausado' WHEN RC.Servicio=291 AND RC.Estado=250 OR RC.Estado=251 THEN 'RAL Consultado' ELSE '' END
        ,VLF = (SELECT TOP 1 CASE WHEN Candidato IS NOT NULL THEN 'VLF + ' ELSE '' END FROM Validacion_Licencia_Federal lic WHERE lic.Candidato=RC.Candidato)
        ,Cliente= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT AE.Nombre_Cliente FROM [rh_Ventas_Alta] AE WHERE AE.Cliente=RC.Cliente) END
        ,Fase = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
		,A_RAL = CASE WHEN A_RAL>0 THEN 'ARAL' ELSE '' END
        ,RC.Servicio
        ,Nombre_Candidato=TRANSLATE(UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')
        ,[Aplicacion] = RC.Fecha_Aplicacion
        ,[Fecha_Entregado]=RC.Fecha_Entregado
        ,[Ejecutivo] = UPPER(RC.Ejecutivo)
        ,[HO] = RC.Gestor
        ,[Dias] = CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, GETDATE()) WHEN RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, RC.Fecha_Entregado) ELSE '-1' END
        ,[Tiempo_IL] = CASE WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN CONCAT(dbo.count_days_with_decimal(RC.Fecha, GETDATE()),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, GETDATE()))%1440/14.4)) WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN CONCAT(dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_INV),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, RC.Fecha_Entregado_INV))%1440/14.4)) ELSE '' END
        ,[Tiempo_ESE] = CASE WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN CONCAT(dbo.count_days_with_decimal(RC.Fecha, GETDATE()),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, GETDATE()))%1440/14.4)) WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN CONCAT(dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_ESE),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, RC.Fecha_Entregado_ESE))%1440/14.4)) ELSE '' END
        ,[Tiempo] = CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN CONCAT(dbo.count_days_with_decimal(RC.Fecha, GETDATE()),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, GETDATE()))%1440/14.4)) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN CONCAT(dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado),'.', CONVERT(INT, (DATEDIFF(MINUTE, RC.Fecha, RC.Fecha_Entregado))%1440/14.4)) ELSE '' END
        ,[Viatico] = RC.Viatico
        ,[Solicitud_De] = RC.Solicitud_De
        ,[Progreso] = (SELECT (Datos_Generales+Datos_Adicionales+Documentos+salud+Sociales+Ubicacion+Estructura+Ref_Vecinal+Obs_Generales) as Total from Progreso_Gestor WHERE Candidato=RC.Candidato)
        ,[Servicio_Solicitado] =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Servicio_Solicitado))
        ,[Repetidos] = (SELECT COUNT(rh_Candidatos_Datos.Candidato) FROM rh_Candidatos_Datos left join rh_Candidatos on rh_Candidatos_Datos.Candidato = rh_Candidatos.Candidato WHERE ((rh_Candidatos_Datos.Nombres=CD.Nombres and rh_Candidatos_Datos.Apellido_Paterno=CD.Apellido_Paterno and rh_Candidatos_Datos.Apellido_Materno=CD.Apellido_Materno)) and rh_Candidatos.Ejecutivo<>'MIGUELCASANOVA')
		 ,RC.replicado
        ,[Solicita]= (SELECT Nombre FROM rh_Candidatos_Personas_Solicitan WHERE ID=RC.Nombre_Cliente)
        ,RC.Factura
        ,Enlace_Drive
        ,RC.CC_Cliente
        ,ob.Viable
		,RAL = cral.Candidato
        ,RC.ID_Busqueda_RAL
        ,RC.Fecha_Entregado_INV
        ,RC.Fecha_Entregado_ESE
		,[Cliente_Activo] = (SELECT Activo FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente)
		,CD.Aprobacion
        ,CD.Fecha_Aprobacion
		,CD.Usuario_Comentario
    FROM rh_Candidatos RC
        INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato
        LEFT JOIN rh_Candidatos_Obs_Generales ob ON RC.Candidato=ob.Candidato
		LEFT JOIN rh_Candidatos_RAL cral ON RC.Candidato=cral.Candidato
         WHERE RC.Cliente IN (SELECT ID_Cliente FROM rh_Ventas_Cliente_Contactos WHERE ID_Contacto=:Contacto) AND  rc.Ejecutivo<>'miguelcasanova' AND rc.Nivel=5
        ORDER BY RC.Fecha DESC");
        $stmt->bindParam(":Contacto", $Contacto, PDO::PARAM_STR);*/
		$procedure = "sp_Servicios_x_Nivel";

        $stmt = $this->db->prepare("{CALL $procedure(?)}");
        $stmt->bindParam(1, $Contacto, PDO::PARAM_INT);  
		  
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }		
	
	
	public function  updatePermiso_Finalizacion()
    {

        $result = false;
        $Candidato = $this->getCandidato();
        $permiso_finalizacion = $this->getPermiso_Finalizacion();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET permiso_finalizacion=:permiso_finalizacion ,Modificado=GETDATE() WHERE Candidato=:Candidato");
        $stmt->bindParam(":permiso_finalizacion", $permiso_finalizacion, PDO::PARAM_INT);
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);



        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
        }
        return $result;
    }
			
	
	public function actualizar()
    {
        $result = false;

        $Candidato = $this->getMax() + 1;
        $Folio = $this->getCandidato();
        $ejecutivo = $this->getEjecutivo();
        $Comentario_Cliente=$this->getComentario_Cliente();
        $Fecha_solicitud=$this->getFecha_solicitud();
        $Nombre_Cliente=$this->getNombre_Cliente();

        $stmt = $this->db->prepare("INSERT INTO rh_Candidatos(Candidato, Fecha, Puesto, Ciudad, Ejecutivo, Razon, Estado, Servicio_Solicitado, Servicio, Cliente, Nombre_Cliente, Viatico, Foto, Comentario_Cliente, CC_Cliente, Plaza_Cliente, Factura, Nivel,Comentario_Cohabitan,Comentario_Economia,Comentario_Escolaridad,Comentario_Documentos,Comentario_Vivienda,ID_Busqueda_RAL,INFONAVIT,replicado,Fecha_Entregado_RAL,Fecha_Entregado_INV,Fecha_Aplicacion) SELECT :Candidato, :Fecha_solicitud, Puesto, Ciudad, :ejecutivo, Razon, Estado, 344, 300, Cliente, :Nombre_Cliente, 0, 0, :Comentario_Cliente, CC_Cliente, Plaza_Cliente, '', Nivel,'','','','','',ID_Busqueda_RAL,'',1,Fecha_Entregado_RAL,GETDATE(),:Fecha_Aplicacion FROM rh_Candidatos WHERE Candidato=:Folio");

        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Folio", $Folio, PDO::PARAM_INT);
        $stmt->bindParam(":ejecutivo", $ejecutivo, PDO::PARAM_INT);
        $stmt->bindParam(":Comentario_Cliente", $Comentario_Cliente, PDO::PARAM_INT);

        $stmt->bindParam(":Fecha_solicitud", $Fecha_solicitud, PDO::PARAM_INT);
		$stmt->bindParam(":Fecha_Aplicacion", $Fecha_solicitud, PDO::PARAM_INT);

        $stmt->bindParam(":Nombre_Cliente", $Nombre_Cliente, PDO::PARAM_INT);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
            $this->setCandidato($Candidato);
        }
        return $result;
    }
	
	public function getServiciosEnProcesoMayor2_5($id_encuesta)
    {
    /*    $stmt = $this->db->prepare("SELECT  RC.Fecha_Entregado_INV , Folio=RC.Candidato
        ,[Solicitud]=RC.Fecha
        ,RC.Estado
        ,[Estatus] = CASE WHEN RC.Servicio='353' THEN 'ISELA'  WHEN RC.Servicio='354' THEN 'ISELA + INV' WHEN RC.Servicio='355' THEN 'ISELA + INV + ESE'  WHEN RC.Servicio='356' THEN 'ISELA + INV + ESE + VISITA'  WHEN RC.Servicio='353' THEN 'ISELA'  WHEN RC.Servicio='354' THEN 'ISELA + INV' WHEN RC.Servicio='355' THEN 'ISELA + INV + ESE'  WHEN RC.Servicio='356' THEN 'ISELA + INV + ESE + VISITA'  WHEN RC.Servicio='351' THEN 'VD'  WHEN RC.Servicio=298 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Ral en Proceso' WHEN (RC.Servicio=299 OR RC.Servicio=231) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Investigación en Proceso' WHEN (RC.Servicio=300 OR RC.Servicio=230) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita en Proceso' WHEN RC.Servicio=310 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Validación de Licencia en Proceso' WHEN RC.Servicio=324 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita Presencial en Proceso' WHEN RC.Servicio=328 AND RC.Estado=250 OR RC.Estado=251 THEN 'Análisis de RAL en Proceso' WHEN RC.Estado=252 THEN 'Finalizado' WHEN RC.Estado=254 THEN 'Facturado' WHEN RC.Estado=258 THEN 'Cancelado' WHEN RC.Estado=249 THEN 'Pausado' WHEN RC.Servicio=291 AND RC.Estado=250 OR RC.Estado=251 THEN 'RAL Consultado' ELSE '' END
        ,VLF = (SELECT TOP 1 CASE WHEN Candidato IS NOT NULL THEN 'VLF + ' ELSE '' END FROM Validacion_Licencia_Federal lic WHERE lic.Candidato=RC.Candidato)
        ,Cliente= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT AE.Nombre_Cliente FROM [rh_Ventas_Alta] AE WHERE AE.Cliente=RC.Cliente) END
		,Empresa= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT RVE.Nombre_Empresa FROM [rh_Ventas_Alta] AE INNER JOIN rh_Ventas_Empresas RVE ON AE.Empresa=RVE.Empresa WHERE AE.Cliente=RC.Cliente) END
        ,Fase = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
		,A_RAL = CASE WHEN A_RAL>0 THEN 'ARAL' ELSE '' END
        ,Nombre_Candidato=TRANSLATE(UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')
        ,[Aplicacion] = RC.Fecha_Aplicacion
        ,[Fecha_Entregado]=RC.Fecha_Entregado
        ,[Ejecutivo] = UPPER(RC.Ejecutivo)
        ,[HO] = RC.Gestor
        ,[Dias] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN   CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, GETDATE()) WHEN RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, RC.Fecha_Entregado) ELSE '-1' END ELSE  '0'   END
        ,[Tiempo_IL] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN   CASE WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_INV IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_INV) ELSE '0' END ELSE  '0.0'   END
        ,[Tiempo_ESE] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN   CASE WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_ESE IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_ESE) ELSE '0' END ELSE  '0.0'   END
        ,[Tiempo] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN   CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado) ELSE '0' END ELSE  '0.0'   END
		,[Viatico] = RC.Viatico
        ,[Solicitud_De] = RC.Solicitud_De
        ,[Progreso] = (SELECT (Datos_Generales+Datos_Adicionales+Documentos+salud+Sociales+Ubicacion+Estructura+Ref_Vecinal+Obs_Generales) as Total from Progreso_Gestor WHERE Candidato=RC.Candidato)
        ,[Servicio_Solicitado] =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Servicio_Solicitado))
        ,[Repetidos] = (SELECT COUNT(rh_Candidatos_Datos.Candidato) FROM rh_Candidatos_Datos left join rh_Candidatos on rh_Candidatos_Datos.Candidato = rh_Candidatos.Candidato WHERE ((rh_Candidatos_Datos.Nombres=CD.Nombres and rh_Candidatos_Datos.Apellido_Paterno=CD.Apellido_Paterno and rh_Candidatos_Datos.Apellido_Materno=CD.Apellido_Materno) OR (rh_Candidatos_Datos.CURP=CD.CURP and rh_Candidatos_Datos.CURP<>'')) and rh_Candidatos.Ejecutivo<>'MIGUELCASANOVA')
        ,RC.Factura
        ,Enlace_Drive
        ,ob.Viable,
        RC.replicado
    FROM rh_Candidatos RC
        INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato 
        LEFT JOIN rh_Candidatos_Obs_Generales ob ON RC.Candidato=ob.Candidato
        WHERE rc.Ejecutivo<>'miguelcasanova' AND rc.Estado < 252 and CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN   CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado) ELSE '0' END ELSE  '0.0'   END>2.5  
                ORDER BY CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN   CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado) ELSE '0' END ELSE  '0.0'   END DESC");*/
		 
		$procedure = "sp_ServiciosEnProcesoMayor2_5";

        
		//$stmt = $this->db->prepare("{CALL $procedure}"); 
		$stmt = $this->db->prepare("{CALL $procedure(:id_encuesta)}"); 
		$stmt->bindParam(":id_encuesta", $id_encuesta, PDO::PARAM_INT);
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }
	
	
	public function getServiciosEnProcesoMayor2_5PorLogistica($id_encuesta)
    {
        $Logistica = $this->getLogistica();

    /*    $stmt = $this->db->prepare("SELECT  RC.Fecha_Entregado_INV , Folio=RC.Candidato
        ,[Solicitud]=RC.Fecha
        ,RC.Estado
		,RC.Nivel
        ,[Estatus] = CASE WHEN RC.Servicio='353' THEN 'ISELA'  WHEN RC.Servicio='354' THEN 'ISELA + INV' WHEN RC.Servicio='355' THEN 'ISELA + INV + ESE'  WHEN RC.Servicio='356' THEN 'ISELA + INV + ESE + VISITA'  WHEN RC.Servicio='353' THEN 'ISELA'  WHEN RC.Servicio='354' THEN 'ISELA + INV' WHEN RC.Servicio='355' THEN 'ISELA + INV + ESE'  WHEN RC.Servicio='356' THEN 'ISELA + INV + ESE + VISITA' WHEN RC.Servicio='351' THEN 'VD' WHEN RC.Servicio=298 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Ral en Proceso' WHEN (RC.Servicio=299 OR RC.Servicio=231) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Investigación en Proceso' WHEN (RC.Servicio=300 OR RC.Servicio=230) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita en Proceso' WHEN RC.Servicio=310 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Validación de Licencia en Proceso' WHEN RC.Servicio=324 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita Presencial en Proceso' WHEN RC.Servicio=328 AND RC.Estado=250 OR RC.Estado=251 THEN 'Análisis de RAL en Proceso' WHEN RC.Estado=252 THEN 'Finalizado' WHEN RC.Estado=254 THEN 'Facturado' WHEN RC.Estado=258 THEN 'Cancelado' WHEN RC.Estado=249 THEN 'Pausado' WHEN RC.Servicio=291 AND RC.Estado=250 OR RC.Estado=251 THEN 'RAL Consultado' ELSE '' END
        ,VLF = (SELECT TOP 1 CASE WHEN Candidato IS NOT NULL THEN 'VLF + ' ELSE '' END FROM Validacion_Licencia_Federal lic WHERE lic.Candidato=RC.Candidato)
        ,Cliente= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT AE.Nombre_Cliente FROM [rh_Ventas_Alta] AE WHERE AE.Cliente=RC.Cliente) END
		,Empresa= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT RVE.Nombre_Empresa FROM [rh_Ventas_Alta] AE INNER JOIN rh_Ventas_Empresas RVE ON AE.Empresa=RVE.Empresa WHERE AE.Cliente=RC.Cliente) END
        ,Fase = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
		,A_RAL = CASE WHEN A_RAL>0 THEN 'ARAL' ELSE '' END
        ,Nombre_Candidato=TRANSLATE(UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')
        ,[Aplicacion] = RC.Fecha_Aplicacion
        ,[Fecha_Entregado]=RC.Fecha_Entregado
        ,[Ejecutivo] = UPPER(RC.Ejecutivo)
        ,[HO] = RC.Gestor
        ,[Dias] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN   CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, GETDATE()) WHEN RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, RC.Fecha_Entregado) ELSE '-1' END ELSE  '0'   END
        ,[Tiempo_IL] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN   CASE WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_INV IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_INV) ELSE '0' END ELSE  '0.0'   END
        ,[Tiempo_ESE] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN   CASE WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_ESE IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_ESE) ELSE '0' END ELSE  '0.0'   END
        ,[Tiempo] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN   CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado) ELSE '0' END ELSE  '0.0'   END
		,[Viatico] = RC.Viatico
        ,[Solicitud_De] = RC.Solicitud_De
        ,[Progreso] = (SELECT (Datos_Generales+Datos_Adicionales+Documentos+salud+Sociales+Ubicacion+Estructura+Ref_Vecinal+Obs_Generales) as Total from Progreso_Gestor WHERE Candidato=RC.Candidato)
        ,[Servicio_Solicitado] =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Servicio_Solicitado))
        ,[Repetidos] = (SELECT COUNT(rh_Candidatos_Datos.Candidato) FROM rh_Candidatos_Datos left join rh_Candidatos on rh_Candidatos_Datos.Candidato = rh_Candidatos.Candidato WHERE ((rh_Candidatos_Datos.Nombres=CD.Nombres and rh_Candidatos_Datos.Apellido_Paterno=CD.Apellido_Paterno and rh_Candidatos_Datos.Apellido_Materno=CD.Apellido_Materno) OR (rh_Candidatos_Datos.CURP=CD.CURP and rh_Candidatos_Datos.CURP<>'')) and rh_Candidatos.Ejecutivo<>'MIGUELCASANOVA')
        ,RC.Factura
        ,Enlace_Drive
        ,ob.Viable,
        RC.replicado
    FROM rh_Candidatos RC
        INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato 
        LEFT JOIN rh_Candidatos_Obs_Generales ob ON RC.Candidato=ob.Candidato
        WHERE rc.Gestor=:Logistica AND rc.Ejecutivo<>'miguelcasanova' AND rc.Estado < 252 and CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN   CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado) ELSE '0' END ELSE  '0.0'   END>2.5  
        ORDER BY CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN   CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado) ELSE '0' END ELSE  '0.0'   END DESC");*/
		  
		
        $procedure = "sp_ServiciosEnProcesoMayor2_5PorLogistica";

        // $stmt = $this->db->prepare("{CALL $procedure(:Logistica)}");
		$stmt = $this->db->prepare("{CALL $procedure(:Logistica,:id_encuesta)}");
        $stmt->bindParam(":Logistica", $Logistica, PDO::PARAM_STR);
		$stmt->bindParam(":id_encuesta", $id_encuesta, PDO::PARAM_INT);


        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    
    public function getServiciosEnProcesoMayor2_5PorCuenta($id_encuesta)
    {
        $Ejecutivo = $this->getEjecutivo();

    /*    $stmt = $this->db->prepare("SELECT  RC.Fecha_Entregado_INV , Folio=RC.Candidato
        ,[Solicitud]=RC.Fecha
        ,RC.Estado
        ,RC.Nivel
,[Estatus] = CASE WHEN RC.Servicio='353' THEN 'ISELA'  WHEN RC.Servicio='354' THEN 'ISELA + INV' WHEN RC.Servicio='355' THEN 'ISELA + INV + ESE'  WHEN RC.Servicio='356' THEN 'ISELA + INV + ESE + VISITA'  WHEN RC.Servicio='353' THEN 'ISELA'  WHEN RC.Servicio='354' THEN 'ISELA + INV' WHEN RC.Servicio='355' THEN 'ISELA + INV + ESE'  WHEN RC.Servicio='356' THEN 'ISELA + INV + ESE + VISITA' WHEN RC.Servicio='351' THEN 'VD' WHEN RC.Servicio=298 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Ral en Proceso' WHEN (RC.Servicio=299 OR RC.Servicio=231) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Investigación en Proceso' WHEN (RC.Servicio=300 OR RC.Servicio=230) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita en Proceso' WHEN RC.Servicio=310 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Validación de Licencia en Proceso' WHEN RC.Servicio=324 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita Presencial en Proceso' WHEN RC.Servicio=328 AND RC.Estado=250 OR RC.Estado=251 THEN 'Análisis de RAL en Proceso' WHEN RC.Estado=252 THEN 'Finalizado' WHEN RC.Estado=254 THEN 'Facturado' WHEN RC.Estado=258 THEN 'Cancelado' WHEN RC.Estado=249 THEN 'Pausado' WHEN RC.Servicio=291 AND RC.Estado=250 OR RC.Estado=251 THEN 'RAL Consultado' ELSE '' END
        ,VLF = (SELECT TOP 1 CASE WHEN Candidato IS NOT NULL THEN 'VLF + ' ELSE '' END FROM Validacion_Licencia_Federal lic WHERE lic.Candidato=RC.Candidato)
        ,Cliente= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT AE.Nombre_Cliente FROM [rh_Ventas_Alta] AE WHERE AE.Cliente=RC.Cliente) END
		,Empresa= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT RVE.Nombre_Empresa FROM [rh_Ventas_Alta] AE INNER JOIN rh_Ventas_Empresas RVE ON AE.Empresa=RVE.Empresa WHERE AE.Cliente=RC.Cliente) END
        ,Fase = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
		,A_RAL = CASE WHEN A_RAL>0 THEN 'ARAL' ELSE '' END
        ,Nombre_Candidato=TRANSLATE(UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')
        ,[Aplicacion] = RC.Fecha_Aplicacion
        ,[Fecha_Entregado]=RC.Fecha_Entregado
        ,[Ejecutivo] = UPPER(RC.Ejecutivo)
        ,[HO] = RC.Gestor
        ,[Dias] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN   CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, GETDATE()) WHEN RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, RC.Fecha_Entregado) ELSE '-1' END ELSE  '0'   END
        ,[Tiempo_IL] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN   CASE WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_INV IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_INV) ELSE '0' END ELSE  '0.0'   END
        ,[Tiempo_ESE] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN   CASE WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_ESE IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_ESE) ELSE '0' END ELSE  '0.0'   END
        ,[Tiempo] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN   CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado) ELSE '0' END ELSE  '0.0'   END
		,[Viatico] = RC.Viatico
        ,[Solicitud_De] = RC.Solicitud_De
        ,[Progreso] = (SELECT (Datos_Generales+Datos_Adicionales+Documentos+salud+Sociales+Ubicacion+Estructura+Ref_Vecinal+Obs_Generales) as Total from Progreso_Gestor WHERE Candidato=RC.Candidato)
        ,[Servicio_Solicitado] =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Servicio_Solicitado))
        ,[Repetidos] = (SELECT COUNT(rh_Candidatos_Datos.Candidato) FROM rh_Candidatos_Datos left join rh_Candidatos on rh_Candidatos_Datos.Candidato = rh_Candidatos.Candidato WHERE ((rh_Candidatos_Datos.Nombres=CD.Nombres and rh_Candidatos_Datos.Apellido_Paterno=CD.Apellido_Paterno and rh_Candidatos_Datos.Apellido_Materno=CD.Apellido_Materno) OR (rh_Candidatos_Datos.CURP=CD.CURP and rh_Candidatos_Datos.CURP<>'')) and rh_Candidatos.Ejecutivo<>'MIGUELCASANOVA')
        ,RC.Factura
        ,Enlace_Drive
        ,ob.Viable,
        RC.replicado
    FROM rh_Candidatos RC
        INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato 
        LEFT JOIN rh_Candidatos_Obs_Generales ob ON RC.Candidato=ob.Candidato
        WHERE rc.Ejecutivo=:Ejecutivo AND rc.Ejecutivo<>'miguelcasanova' AND rc.Estado < 252 and CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN   CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado) ELSE '0' END ELSE  '0.0'   END>2.5  
        ORDER BY CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN   CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado) ELSE '0' END ELSE  '0.0'   END DESC");*/
		
        $procedure = "sp_ServiciosEnProcesoMayor2_5PorCuenta";

        //$stmt = $this->db->prepare("{CALL $procedure(:Ejecutivo)}");
		$stmt = $this->db->prepare("{CALL $procedure(:Ejecutivo, :id_encuesta)}");
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
		$stmt->bindParam(":id_encuesta", $id_encuesta, PDO::PARAM_INT);

        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

	
	

	public function getServiciosEnProcesoMayor2_5PorFecha($id_encuesta)
    {
		$date1 = $this->getFecha_solicitud();
        $date2 = $this->getFecha_entregado();

     /*   $stmt = $this->db->prepare("SELECT  RC.Fecha_Entregado_INV , Folio=RC.Candidato
        ,[Solicitud]=RC.Fecha
        ,RC.Estado
		        ,RC.Nivel
        ,[Estatus] = CASE WHEN RC.Servicio='353' THEN 'ISELA'  WHEN RC.Servicio='354' THEN 'ISELA + INV' WHEN RC.Servicio='355' THEN 'ISELA + INV + ESE'  WHEN RC.Servicio='356' THEN 'ISELA + INV + ESE + VISITA'  WHEN RC.Servicio='353' THEN 'ISELA'  WHEN RC.Servicio='354' THEN 'ISELA + INV' WHEN RC.Servicio='355' THEN 'ISELA + INV + ESE'  WHEN RC.Servicio='356' THEN 'ISELA + INV + ESE + VISITA' WHEN RC.Servicio='351' THEN 'VD' WHEN RC.Servicio=298 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Ral en Proceso' WHEN (RC.Servicio=299 OR RC.Servicio=231) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Investigación en Proceso' WHEN (RC.Servicio=300 OR RC.Servicio=230) AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita en Proceso' WHEN RC.Servicio=310 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Validación de Licencia en Proceso' WHEN RC.Servicio=324 AND (RC.Estado=250 OR RC.Estado=251) THEN 'Visita Presencial en Proceso' WHEN RC.Servicio=328 AND RC.Estado=250 OR RC.Estado=251 THEN 'Análisis de RAL en Proceso' WHEN RC.Estado=252 THEN 'Finalizado' WHEN RC.Estado=254 THEN 'Facturado' WHEN RC.Estado=258 THEN 'Cancelado' WHEN RC.Estado=249 THEN 'Pausado' WHEN RC.Servicio=291 AND RC.Estado=250 OR RC.Estado=251 THEN 'RAL Consultado' ELSE '' END
        ,VLF = (SELECT TOP 1 CASE WHEN Candidato IS NOT NULL THEN 'VLF + ' ELSE '' END FROM Validacion_Licencia_Federal lic WHERE lic.Candidato=RC.Candidato)
        ,Cliente= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT AE.Nombre_Cliente FROM [rh_Ventas_Alta] AE WHERE AE.Cliente=RC.Cliente) END
		,Empresa= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT RVE.Nombre_Empresa FROM [rh_Ventas_Alta] AE INNER JOIN rh_Ventas_Empresas RVE ON AE.Empresa=RVE.Empresa WHERE AE.Cliente=RC.Cliente) END
        ,Fase = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
		,A_RAL = CASE WHEN A_RAL>0 THEN 'ARAL' ELSE '' END
        ,Nombre_Candidato=TRANSLATE(UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')
        ,[Aplicacion] = RC.Fecha_Aplicacion
        ,[Fecha_Entregado]=RC.Fecha_Entregado
        ,[Ejecutivo] = UPPER(RC.Ejecutivo)
        ,[HO] = RC.Gestor
        ,[Dias] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN   CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, GETDATE()) WHEN RC.Estado <> 258 THEN dbo.count_days(RC.Fecha, RC.Fecha_Entregado) ELSE '-1' END ELSE  '0'   END
        ,[Tiempo_IL] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN   CASE WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_INV IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_INV IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_INV) ELSE '0' END ELSE  '0.0'   END
        ,[Tiempo_ESE] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN   CASE WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha <= GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado_ESE IS NULL AND RC.Fecha > GETDATE() AND (RC.Estado<>258 AND RC.Estado<>249) THEN '0.0' WHEN RC.Fecha_Entregado_ESE IS NOT NULL AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado_ESE) ELSE '0' END ELSE  '0.0'   END
        ,[Tiempo] = CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN   CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado) ELSE '0' END ELSE  '0.0'   END
		,[Viatico] = RC.Viatico
        ,[Solicitud_De] = RC.Solicitud_De
        ,[Progreso] = (SELECT (Datos_Generales+Datos_Adicionales+Documentos+salud+Sociales+Ubicacion+Estructura+Ref_Vecinal+Obs_Generales) as Total from Progreso_Gestor WHERE Candidato=RC.Candidato)
        ,[Servicio_Solicitado] =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Servicio_Solicitado))
        ,[Repetidos] = (SELECT COUNT(rh_Candidatos_Datos.Candidato) FROM rh_Candidatos_Datos left join rh_Candidatos on rh_Candidatos_Datos.Candidato = rh_Candidatos.Candidato WHERE ((rh_Candidatos_Datos.Nombres=CD.Nombres and rh_Candidatos_Datos.Apellido_Paterno=CD.Apellido_Paterno and rh_Candidatos_Datos.Apellido_Materno=CD.Apellido_Materno) OR (rh_Candidatos_Datos.CURP=CD.CURP and rh_Candidatos_Datos.CURP<>'')) and rh_Candidatos.Ejecutivo<>'MIGUELCASANOVA')
        ,RC.Factura
        ,Enlace_Drive
        ,ob.Viable,
        RC.replicado
    FROM rh_Candidatos RC
        INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato 
        LEFT JOIN rh_Candidatos_Obs_Generales ob ON RC.Candidato=ob.Candidato
        WHERE rc.Ejecutivo<>'miguelcasanova' AND rc.Estado < 252 and CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN   CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado) ELSE '0' END ELSE  '0.0'   END>2.5  AND CONVERT(DATE,Fecha) BETWEEN :date1 AND :date2
                ORDER BY CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN   CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258 THEN '0.0' WHEN RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado) ELSE '0' END ELSE  '0.0'   END DESC");*/
		
		$procedure = "sp_ServiciosEnProcesoMayor2_5PorFecha";

        // $stmt = $this->db->prepare("{CALL $procedure(:date1,:date2)}");
		$stmt = $this->db->prepare("{CALL $procedure(:date1,:date2, :id_encuesta)}");
        $stmt->bindParam(":date1", date('Ymd', strtotime($date1)), PDO::PARAM_STR);
        $stmt->bindParam(":date2", date('Ymd', strtotime($date2)), PDO::PARAM_STR);
		$stmt->bindParam(":id_encuesta", $id_encuesta, PDO::PARAM_INT);
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;

    }
	



	
    public function getServiciosForWhatsaap()
    {
        $result = false;

        $stmt = $this->db->prepare("SELECT 
        SUM( case when (RC.Servicio_Solicitado=291 OR RC.Servicio_Solicitado=298 OR RC.Servicio_Solicitado=328) then 1 else 0 end ) AS Solicitado_RAL,
        SUM( case when (RC.Servicio_Solicitado=231)  then 1 else 0 end ) AS Solicitado_INV,
        SUM( case when (RC.Servicio_Solicitado=230 ) then 1 else 0 end ) AS Solicitado_ESE,
        SUM( case when (RC.Servicio_Solicitado=340 ) then 1 else 0 end ) AS Solicitado_SOI,
        SUM( case when (RC.Servicio_Solicitado=323 ) then 1 else 0 end ) AS Solicitado_SMART,
		SUM( case when (RC.Servicio_Solicitado=341 ) then 1 else 0 end ) AS Solicitado_VISITA,
        SUM( case when  ((RC.Servicio_Solicitado=291 OR RC.Servicio_Solicitado=298 OR RC.Servicio_Solicitado=328) OR RC.Servicio_Solicitado=230 OR RC.Servicio_Solicitado=231  OR RC.Servicio_Solicitado=323 OR RC.Servicio_Solicitado=340 OR RC.Servicio_Solicitado=341 ) then 1 else 0 end ) AS Solicitado_total,
        
      
        SUM( CASE  WHEN RC.Servicio=298 AND (RC.Estado=250 OR RC.Estado=251) then 1 else 0 end ) AS Ral_en_proceso,
		SUM( CASE  WHEN RC.Servicio=291 AND RC.Estado=250 OR RC.Estado=251  then 1 else 0 end ) AS RAL_consultado,

		SUM( CASE  WHEN (RC.Servicio=299 OR RC.Servicio=231) AND (RC.Estado=250 OR RC.Estado=251) then 1 else 0 end ) AS Investigación_en_proceso,
		SUM( CASE WHEN (RC.Servicio=300 OR RC.Servicio=230) AND (RC.Estado=250 OR RC.Estado=251) then 1 else 0 end ) AS Visita_en_proceso,
		SUM( CASE WHEN  RC.Estado=249 then 1 else 0 end ) AS Pausado,

	    SUM( case when (   ( RC.Servicio=291 AND RC.Estado=250 OR RC.Estado=251)        OR         (RC.Servicio=298 AND (RC.Estado=250 OR RC.Estado=251)) OR   ((RC.Servicio=299 OR RC.Servicio=231) AND (RC.Estado=250 OR RC.Estado=251)) OR ((RC.Servicio=300 OR RC.Servicio=230) AND (RC.Estado=250 OR RC.Estado=251))  OR   (RC.Estado=249)  ) then 1 else 0 end ) AS Estado_total

		FROM rh_Candidatos RC
		WHERE rc.Ejecutivo<>'miguelcasanova' AND rc.Estado < 252 ");

        $stmt->execute();
        $fetch = $stmt->fetchObject();


        return $fetch;
    }



    public function GetServiciosSA2Punto5ForWhatsaap()
    {
        $result = false;
		

        $stmt = $this->db->prepare("SELECT 
        SUM( case when (RC.Servicio_Solicitado=291 OR RC.Servicio_Solicitado=298 OR RC.Servicio_Solicitado=328) then 1 else 0 end ) AS Solicitado_RAL,
        SUM( case when (RC.Servicio_Solicitado=231)  then 1 else 0 end ) AS Solicitado_INV,
        SUM( case when (RC.Servicio_Solicitado=230 ) then 1 else 0 end ) AS Solicitado_ESE,
        SUM( case when (RC.Servicio_Solicitado=340 ) then 1 else 0 end ) AS Solicitado_SOI,
        SUM( case when (RC.Servicio_Solicitado=323 ) then 1 else 0 end ) AS Solicitado_SMART,
		SUM( case when (RC.Servicio_Solicitado=341 ) then 1 else 0 end ) AS Solicitado_VISITA,
        SUM( case when (  (RC.Servicio_Solicitado=291 OR RC.Servicio_Solicitado=298 OR RC.Servicio_Solicitado=328) OR              RC.Servicio_Solicitado=230 OR RC.Servicio_Solicitado=231  OR RC.Servicio_Solicitado=323 OR RC.Servicio_Solicitado=340 OR RC.Servicio_Solicitado=341 ) then 1 else 0 end ) AS Solicitado_total,

		SUM( CASE  WHEN RC.Servicio=298 AND (RC.Estado=250 OR RC.Estado=251) then 1 else 0 end ) AS Ral_en_proceso,
		SUM( CASE  WHEN RC.Servicio=291 AND RC.Estado=250 OR RC.Estado=251  then 1 else 0 end ) AS RAL_consultado,
		SUM( CASE  WHEN (RC.Servicio=299 OR RC.Servicio=231) AND (RC.Estado=250 OR RC.Estado=251) then 1 else 0 end ) AS Investigación_en_proceso,
		SUM( CASE WHEN (RC.Servicio=300 OR RC.Servicio=230) AND (RC.Estado=250 OR RC.Estado=251) then 1 else 0 end ) AS Visita_en_proceso,
		SUM( CASE WHEN  RC.Estado=249 then 1 else 0 end ) AS Pausado,

	    SUM( case when ( ( RC.Servicio=291 AND RC.Estado=250 OR RC.Estado=251)        OR         (RC.Servicio=298 AND (RC.Estado=250 OR RC.Estado=251)) OR                    ( (RC.Servicio=299 OR RC.Servicio=231) AND (RC.Estado=250 OR RC.Estado=251)) OR ((RC.Servicio=300 OR RC.Servicio=230) AND (RC.Estado=250 OR RC.Estado=251))  OR   (RC.Estado=249)  ) then 1 else 0 end ) AS Estado_total

		FROM rh_Candidatos RC
		WHERE rc.Ejecutivo<>'miguelcasanova' 
		AND rc.Estado < 252 and CASE WHEN (RC.Servicio<>328 and  RC.Servicio<>298 and RC.Servicio<>291)   THEN   CASE WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha <= GETDATE() AND RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, GETDATE()) WHEN RC.Fecha_Entregado IS NULL AND RC.Fecha > GETDATE() AND RC.Estado<>258
		THEN '0.0' WHEN RC.Estado<>258 THEN dbo.count_days_with_decimal(RC.Fecha, RC.Fecha_Entregado) ELSE '0' END ELSE '0.0' END>2.5 ");

        $stmt->execute();
        $fetch = $stmt->fetchObject();


        return $fetch;
    }
	



    public function getServicio()
    {
        $folio = $this->getCandidato();
        $stmt = $this->db->prepare("SELECT  servicio,Fecha_Entregado_ESE,Fecha_Entregado_INV from rh_Candidatos WHERE Candidato=:folio");
        $stmt->bindParam(":folio", $folio, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch;
    }




    public function saveFinalizacion2($username = null)
    {

        $result = false;

        $Candidato = $this->getCandidato();

        $Fase = $this->getFase();
        $Comentario_Finalizacion = $this->getComentario_Finalizacion();

        if ($Fase == 300) {
            //   $Fase = 300;
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET  Comentario_Finalizado=:Comentario_Finalizacion, Fecha_Entregado_ESE=GETDATE(), Usuario_Finalizo_ESE = :username WHERE Candidato=:Candidato");
        } elseif ($Fase == 299) {
            $Fase = 300;
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET  Comentario_Finalizado=:Comentario_Finalizacion, Servicio=:Fase, Fecha_Entregado_INV=GETDATE(), Usuario_Finalizo_INV = :username WHERE Candidato=:Candidato");
            $stmt->bindParam(":Fase", $Fase, PDO::PARAM_INT);
        } elseif ($Fase == 355) {
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET  Comentario_Finalizado=:Comentario_Finalizacion, Fecha_Entregado_ESE=GETDATE(), Usuario_Finalizo_ESE = :username WHERE Candidato=:Candidato");
        } elseif ($Fase == 354) {
            $Fase = 355;
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET  Comentario_Finalizado=:Comentario_Finalizacion, Servicio=:Fase, Fecha_Entregado_INV=GETDATE(), Usuario_Finalizo_INV = :username WHERE Candidato=:Candidato");
            $stmt->bindParam(":Fase", $Fase, PDO::PARAM_INT);
        } 


        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);


        $stmt->bindParam(":Comentario_Finalizacion", $Comentario_Finalizacion, PDO::PARAM_STR);
		$stmt->bindParam(":username", $username, PDO::PARAM_STR);

        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }


    public function saveTerminado2($username = null)
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $Estado = 250;
        $Fase = $this->getFase();
        $Comentario_Finalizacion = $this->getComentario_Finalizacion();
        $servicio_colicitado = $this->getServicio_Solicitado();
		
		
		if ($Fase == 299 && $servicio_colicitado == 230) {
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Estado=:Estado,Servicio=:Fase,Comentario_Finalizado=:Comentario_Finalizacion, Fecha_Entregado_INV=GETDATE(), Fecha_Entregado=GETDATE(), Usuario_Finalizo_INV = :username WHERE Candidato=:Candidato");
        } else if ($Fase == 299 && $servicio_colicitado == 231) {
            $Estado = 252;
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Estado=:Estado,Servicio=:Fase,Comentario_Finalizado=:Comentario_Finalizacion, Fecha_Entregado_INV=GETDATE(), Fecha_Entregado=GETDATE(), Usuario_Finalizo_INV = :username WHERE Candidato=:Candidato");
        } else if ($Fase == 300) {// ESE + VISITA
            $Fase = 324;
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Estado=:Estado,Servicio=:Fase,Comentario_Finalizado=:Comentario_Finalizacion, Fecha_Entregado_ESE=GETDATE(), Fecha_Entregado=GETDATE(), Usuario_Finalizo_ESE = :username WHERE Candidato=:Candidato");
        } elseif ($Fase == 299) {// ESE + VISITA
            $Fase = 324;
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Estado=:Estado,Servicio=:Fase,Comentario_Finalizado=:Comentario_Finalizacion, Fecha_Entregado_INV=GETDATE(), Fecha_Entregado=GETDATE(), Usuario_Finalizo_INV = :username WHERE Candidato=:Candidato");
        } elseif ($Fase == 351 && $servicio_colicitado == 350) {// VD
            $Estado = 252;
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Servicio=:Fase, Estado=:Estado,Comentario_Finalizado=:Comentario_Finalizacion, Fecha_Entregado_ESE=GETDATE(), Fecha_Entregado=GETDATE(), Usuario_Finalizo_ESE = :username WHERE Candidato=:Candidato");
        } else if ($Fase == 354 && $servicio_colicitado == 231) {
            $Estado = 252;
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Estado=:Estado,
			Servicio=:Fase,
			Comentario_Finalizado=:Comentario_Finalizacion, 
			Fecha_Entregado_INV=GETDATE(), 
			Fecha_Entregado=GETDATE(), 
			Usuario_Finalizo_INV = :username 
			WHERE Candidato=:Candidato");
			
        } else if ($servicio_colicitado == 344) {
            $Estado = 252;
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Estado=:Estado,Servicio=:Fase,Comentario_Finalizado=:Comentario_Finalizacion, Fecha_Entregado_INV=GETDATE(), Fecha_Entregado=GETDATE(), Usuario_Finalizo_INV = :username WHERE Candidato=:Candidato");
        }

        $stmt->bindParam(":Fase", $Fase, PDO::PARAM_INT);
        $stmt->bindParam(":Estado", $Estado, PDO::PARAM_INT);
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Comentario_Finalizacion", $Comentario_Finalizacion, PDO::PARAM_STR);
		$stmt->bindParam(":username", $username, PDO::PARAM_STR);
		
	
			
        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }
	
	   public function hacerGrabacionEntorno()
    {
        $sql = "SELECT TOP (1) Requiere_Entorno FROM rh_Candidatos WHERE Candidato = :candidato";
        $candidato = $this->getCandidato();
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":candidato", $candidato, PDO::PARAM_INT);
        $stmt->execute();
        
        $resultadoDB = $stmt->fetchColumn(); 

        return $resultadoDB;
    }

    public function UpdateFechaAplicacion()
    {
        $result = false;

        $candidato = $this->getCandidato();
        $fecha_aplicacion = $this->getFecha_aplicacion();
        $logistica = $this->getLogistica();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Fecha_Aplicacion=:Fecha_Aplicacion, Gestor=:logistica WHERE Candidato=:Candidato");

        $stmt->bindParam(":Candidato", $candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Fecha_Aplicacion", $fecha_aplicacion, PDO::PARAM_INT);
        $stmt->bindParam(":logistica", $logistica, PDO::PARAM_INT);

        $flag = $stmt->execute();
        if ($flag)
            $result = true;

        return $result;
    }
	
	
	

	    public function getServiciosCandidatosConDocumentosPendientes()
    {
        $stmt = $this->db->prepare("SELECT  RC.candidato,
											RC.Fecha_Aplicacion,
											RC.Fecha,
											RC.Estado,
											RC.EStado,
											RC.Servicio_Solicitado,
											RC.Nombre_Cliente,
											CONCAT(CD.lada,CD.Celular) as Celular             ,
											(Select top (1) rva.Telefono from rh_Candidatos_Personas_Solicitan cps INNER JOIN reclutamiento.dbo.users u on u.username=cps.Usuario INNER JOIN rh_Ventas_Alta_Contactos rva ON rva.Usuario=cps.Usuario where cps.id=RC.Nombre_Cliente) as telefono_Cliente,
											(Select top (1) rva.Celular from rh_Candidatos_Personas_Solicitan cps INNER JOIN reclutamiento.dbo.users u on u.username=cps.Usuario INNER JOIN rh_Ventas_Alta_Contactos rva ON rva.Usuario=cps.Usuario  where cps.id=RC.Nombre_Cliente) as celular_Cliente

									FROM rh_Candidatos RC
									INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato 
									LEFT JOIN rh_Candidatos_Obs_Generales ob ON RC.Candidato=ob.Candidato
									WHERE UPPER(rc.Ejecutivo)<>'MIGUELCASANOVA' 
									AND rc.Estado < 252 
									AND (Servicio_Solicitado='230' OR Servicio_Solicitado='340' 
										OR Servicio_Solicitado='341' OR Servicio_Solicitado='323'  
										OR Servicio_Solicitado = '350') 
									AND Fecha_Aplicacion > GETDATE()
									ORDER BY Fecha DESC
");
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }
	
	public function getServiciosCandidatosConDocumentosPendientes2()
    {
        $stmt = $this->db->prepare("SELECT  RC.Candidato,
                                            RC.Fecha_Aplicacion,
                                            RC.Fecha,
                                            RC.Estado,
                                            RC.Servicio_Solicitado,
                                            RC.Nombre_Cliente,
                                            CONCAT(CD.lada,CD.Celular) as Celular             ,
                                            RC.Fecha_Entregado_ESE,
                                            RC.Cliente,
											RC.Fecha_Entregado_INV,
											isnull(RC.reagenda_cita, '0') as reagenda_cita, 
											RC.Fecha_Logistica_Fin,
											isnull(ob.Viabilidad, '') as Viabilidad
                                    FROM rh_Candidatos RC
                                    INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato = RC.Candidato 
                                    LEFT JOIN rh_Candidatos_Obs_Generales ob ON RC.Candidato = ob.Candidato
                                    WHERE   UPPER(rc.Ejecutivo)<>'MIGUELCASANOVA' 
                                    AND     rc.Estado < 252 
                                    AND     (Servicio_Solicitado = '230' OR Servicio_Solicitado = '340'
                                          OR Servicio_Solicitado = '341' OR Servicio_Solicitado = '323'
										  OR Servicio_Solicitado = '350' ) 
                                    AND    CONVERT(DATE,GETDATE()) 
													BETWEEN CONVERT(DATE,Fecha_Aplicacion) AND CONVERT(DATE, DATEADD(DD, 1 ,Fecha_Aplicacion))
                                    ORDER BY Fecha DESC");
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }
	
										


	public function getServicioEnProcesMasUnDiaoPorNombrecliente()
    {
        $Nombre_Cliente = $this->getNombre_Cliente();

        $stmt = $this->db->prepare("SELECT DISTINCT rc.Candidato,rd.Nombres,rd.Apellido_Paterno,rd.Apellido_Materno, rc.Puesto, rc.Fecha, isnull(rc.Notificado, 0) as Notificado
                                    FROM rh_Candidatos rc 
                                    INNER JOIN rh_Candidatos_Datos rd on rc.Candidato=rd.Candidato 
                                    INNER JOIN rh_Candidatos_Personas_Solicitan vcc on rc.Nombre_Cliente=vcc.ID
                                    INNER JOIN rh_Ventas_Alta_Contactos vac on vac.Usuario=vcc.Usuario
                                    WHERE rc.Ejecutivo<>'miguelcasanova' AND Estado in (250,251) 
                                    AND Servicio_Solicitado IN  (231,230,323,340,341) 
                                    AND Servicio IN(231,299,354) 
                                    AND GETDATE()>DATEADD(d,1,rc.Fecha)
                                    AND rc.Nombre_Cliente=:Nombre_Cliente
                                    order by rc.Fecha,rd.Nombres,rd.Apellido_Paterno,rd.Apellido_Materno");
        $stmt->bindParam(":Nombre_Cliente", $Nombre_Cliente, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }
	
    public function getNombreclienteEnProcesMasUnDiao()
    {

        $stmt = $this->db->prepare("SELECT  top 10 vac.Correo, vac.Nombre_Contacto, vac.Apellido_Contacto,rc.Nombre_Cliente
                                    FROM rh_Candidatos rc 
                                    INNER JOIN rh_Candidatos_Personas_Solicitan vcc on rc.Nombre_Cliente=vcc.ID
                                    INNER JOIN rh_Ventas_Alta_Contactos vac on vac.Usuario=vcc.Usuario
                                    WHERE rc.Ejecutivo<>'miguelcasanova' AND Estado in (250,251) 
                                    AND Servicio_Solicitado IN  (231,230,323,340,341) 
                                    AND Servicio IN(231,299,354) 
                                    AND GETDATE()>DATEADD(d,1,rc.Fecha)
									AND	RC.Notificado <> 1
                                    group by rc.Nombre_Cliente, vac.Correo, vac.Nombre_Contacto, vac.Apellido_Contacto");
        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }

    public function saveNotificado()
    {
        $result = false;
        $Candidato = $this->getCandidato();
        $notificado = $this->getNotificado();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET  Notificado=:notificado WHERE Candidato=:Candidato");
        
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":notificado", $notificado, PDO::PARAM_STR);

        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }
	
	
		public function getServiciosCandidatosPendientesRecordatorioAgendar()
    {
        $stmt = $this->db->prepare("SELECT  RC.Candidato,
                                            RC.Fecha_Aplicacion,
                                            RC.Fecha,
                                            RC.Estado,
                                            RC.Servicio_Solicitado,
                                            RC.Nombre_Cliente,
                                            CONCAT(CD.lada,CD.Celular) as Celular ,
                                            (Select top (1) rva.Telefono from rh_Candidatos_Personas_Solicitan cps INNER JOIN reclutamiento.dbo.users u on u.username=cps.Usuario INNER JOIN rh_Ventas_Alta_Contactos rva ON rva.Usuario=cps.Usuario where cps.id=RC.Nombre_Cliente) as telefono_Cliente,
                                            (Select top (1) rva.Celular from rh_Candidatos_Personas_Solicitan cps INNER JOIN reclutamiento.dbo.users u on u.username=cps.Usuario INNER JOIN rh_Ventas_Alta_Contactos rva ON rva.Usuario=cps.Usuario  where cps.id=RC.Nombre_Cliente) as celular_Cliente,
                                            RC.Fecha_Entregado_ESE,
                                            RC.Cliente,
											CONCAT(CD.Nombres,' ',CD.Apellido_Paterno,' ',CD.Apellido_Materno) as Nombre_candidato
                                    FROM rh_Candidatos RC
                                    INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato 
                                    LEFT JOIN rh_Candidatos_Obs_Generales ob ON RC.Candidato=ob.Candidato
                                    WHERE   UPPER(rc.Ejecutivo)<>'MIGUELCASANOVA' 
                                    AND     rc.Estado < 252 
                                    AND  (   RC.Servicio_Solicitado in (230, 323, 350) 
                                        OR ( RC.Servicio_Solicitado in (340) AND RC.Fecha < '2025-11-28'))
                                    ORDER BY Fecha DESC");
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }
	
	

		public function getServiciosCandidatosPendientesRecordatorio15()
    {
        $stmt = $this->db->prepare("SELECT  RC.Candidato,
                                            RC.Fecha_Aplicacion,
                                            RC.Fecha,
                                            RC.Estado,
                                            RC.Servicio_Solicitado,
                                            RC.Nombre_Cliente,
                                            CONCAT(CD.lada,CD.Celular) as Celular             ,
                                            (Select top (1) rva.Telefono from rh_Candidatos_Personas_Solicitan cps INNER JOIN reclutamiento.dbo.users u on u.username=cps.Usuario INNER JOIN rh_Ventas_Alta_Contactos rva ON rva.Usuario=cps.Usuario where cps.id=RC.Nombre_Cliente) as telefono_Cliente,
                                            (Select top (1) rva.Celular from rh_Candidatos_Personas_Solicitan cps INNER JOIN reclutamiento.dbo.users u on u.username=cps.Usuario INNER JOIN rh_Ventas_Alta_Contactos rva ON rva.Usuario=cps.Usuario  where cps.id=RC.Nombre_Cliente) as celular_Cliente,
                                            RC.Fecha_Entregado_ESE,
                                            RC.Cliente,
											RC.link_meet
                                    FROM rh_Candidatos RC
                                    INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato 
                                    LEFT JOIN rh_Candidatos_Obs_Generales ob ON RC.Candidato=ob.Candidato
                                    WHERE   UPPER(rc.Ejecutivo)<>'MIGUELCASANOVA' 
                                    AND     rc.Estado < 252 
                                    AND  (   RC.Servicio_Solicitado in (230, 323, 350) 
                                        OR ( RC.Servicio_Solicitado in (340) AND RC.Fecha < '2025-11-28'))
									AND     CAST(Fecha_Aplicacion AS DATE) = CONVERT(DATE,GETDATE())
									AND		DATEADD(MINUTE, 5, CAST(Fecha_Aplicacion AS TIME)) > CAST(GETDATE() AS TIME)
									AND NOT EXISTS (SELECT	1
											FROM	rh_Notificaciones AS N 
											WHERE	N.candidato = RC.Candidato  
											AND		N.platilla_whatsapp IN ('recordatorio_cita', 'recordatorio_cita_meet')  
											AND		CAST(N.create_at AS DATE) = CAST(GETDATE() AS DATE))
									ORDER BY Fecha_Aplicacion");
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }
	
	public function updateServicioSolicitadoFaseEstado($entregado)
    {
        $result = false;
        $Candidato = $this->getCandidato();
        $Servicio = $this->getServicio_Solicitado();
        $Fase = $this->getFase();
        $Estado = $this->getEstado();

        if ($entregado == 1) {
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Estado = :Estado, Servicio = :Fase, Servicio_Solicitado = :Servicio, Fecha_Entregado = GETDATE() WHERE Candidato = :Candidato");
            $stmt->bindParam(":Estado", $Estado, PDO::PARAM_STR);
        } else {
            $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Servicio = :Fase, Servicio_Solicitado = :Servicio WHERE Candidato = :Candidato");
        }

        $stmt->bindParam(":Fase", $Fase, PDO::PARAM_STR);
        $stmt->bindParam(":Servicio", $Servicio, PDO::PARAM_STR);
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }
	
	public function saveEjecutivoFin()
    {

        $result = false;
        $Candidato = $this->getCandidato();
        $Comentario_Finalizacion = $this->getComentario_Finalizacion();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET  Comentario_Finalizado=:Comentario_Finalizacion, Fecha_Ejecutivo_Fin = GETDATE() WHERE Candidato=:Candidato");
        
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Comentario_Finalizacion", $Comentario_Finalizacion, PDO::PARAM_STR);

        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }

    public function saveLogiticaFin()
    {

        $result = false;
        $Candidato = $this->getCandidato();
        $Comentario_Finalizacion = $this->getComentario_Finalizacion();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET  Comentario_Finalizado=:Comentario_Finalizacion, Fecha_Logistica_Fin = GETDATE() WHERE Candidato=:Candidato");
        
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Comentario_Finalizacion", $Comentario_Finalizacion, PDO::PARAM_STR);

        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }

 public function getTieneIselaByCliente(){

        $candidato = $this->getCandidato();

        $stmt = $this->db->prepare("SELECT  isnull(rva.Tiene_ISELA,0) as Tiene_ISELA
                                    FROM  rh_Candidatos		as	rc
                                    INNER JOIN  rh_Ventas_Alta	as	rva on rc.Cliente = rva.Cliente
                                    WHERE rc.Candidato	=	:candidato");
        $stmt->bindParam(":candidato", $candidato, PDO::PARAM_INT); 

        $stmt->execute();
        $fetch = $stmt->fetchObject();
        
        return $fetch;
    }
	
    public function saveResultApi()
    {

        $result = false;
        $Candidato = $this->getCandidato();
        $Comentario_Pausa = $this->getComentario_Pausa();


        $stmt = $this->db->prepare("UPDATE top(1) rh_Candidatos SET Comentario_Pausa=:Comentario_Pausa WHERE Candidato=:Candidato");
        
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Comentario_Pausa", $Comentario_Pausa, PDO::PARAM_STR);


        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }
	
	public function getOneConLogisticaPorFecha()
    {

        $result = false;
        $logistica = $this->getLogistica();
        $Fecha_Aplicacion = $this->getFecha_aplicacion();


        $stmt = $this->db->prepare("SELECT top(1) * from rh_Candidatos rc where Estado=250 and Gestor=:logistica  and  Fecha_Aplicacion = :Fecha_Aplicacion and Ejecutivo<>'miguelcasanova' ");

        $stmt->bindParam(":logistica", $logistica, PDO::PARAM_STR);
        $stmt->bindParam(":Fecha_Aplicacion", $Fecha_Aplicacion, PDO::PARAM_INT);

        $flag = $stmt->execute();
        $result = $stmt->fetchObject();

        return $result;
    }
	
	public function updateAsistenciaCita(){
		
		/*
		-	Cuando reagenda_cita esta en 0 es porque aun sigue en su primera agenda
		-	Cuando reagenda_cita pasa a 1 es porque no se presento a la videollamada por "Fallo de conexcion" o solo "No se presento"
		-	Cuando reagenda_cita pasa a 2 es porque se le envio la reagenda
		-	Cuando reagenda_cita esta en 3 es porque ya se reagendo
		-	Cuando reagenda_cita pasa a 4 es porque se confirmo su videollamada, pasara 5 cuando se confirme la videollamda de la reagenda, para menteter una distincion
		- 	Cuando reagenda_cita pasa a 6 es porque no se presento a su reagenda
		*/

        $result = false;
        $Candidato = $this->getCandidato();
        $reagenda_cita = $this->getReagenda_cita();

        $stmt = $this->db->prepare("UPDATE  rh_Candidatos 
                                        SET reagenda_cita = CASE 
                                                                WHEN reagenda_cita = '3' AND :reagenda_cita_4 = '4' THEN '5'
																WHEN reagenda_cita = '3' AND :reagenda_cita_5 = '1' THEN '6'
                                                                ELSE :reagenda_cita
                                                            END
                                    WHERE   Candidato = :Candidato 
                                    AND    ((ISNULL(reagenda_cita, '0') = '0' AND :reagenda_cita_0 IN ('1', '2', '4')) 
                                    OR      (reagenda_cita = '1' AND :reagenda_cita_1 = '2') 
									OR		(reagenda_cita = '2' AND :reagenda_cita_2 = '3') 
                                    OR      (reagenda_cita = '3' AND :reagenda_cita_3 IN ('1', '4')))");
        
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":reagenda_cita", $reagenda_cita, PDO::PARAM_STR);
        $stmt->bindParam(":reagenda_cita_0", $reagenda_cita, PDO::PARAM_STR);
        $stmt->bindParam(":reagenda_cita_1", $reagenda_cita, PDO::PARAM_STR);
        $stmt->bindParam(":reagenda_cita_2", $reagenda_cita, PDO::PARAM_STR);
		$stmt->bindParam(":reagenda_cita_3", $reagenda_cita, PDO::PARAM_STR);
		$stmt->bindParam(":reagenda_cita_4", $reagenda_cita, PDO::PARAM_STR);
		$stmt->bindParam(":reagenda_cita_5", $reagenda_cita, PDO::PARAM_STR);
		
        $flag = $stmt->execute();
		error_log("UPDATE ejecutado $flag para Candidato: $Candidato con nuevo valor reagenda_cita: $reagenda_cita");
        if ($flag){
            $result = true;
            //error_log("UPDATE ejecutado correctamente para Candidato: $Candidato con nuevo valor reagenda_cita: $reagenda_cita");
        }
        return $result;
    }
	
	
public function getOneSimple()
    {

        $result = false;
        $Candidato = $this->getCandidato();



        $stmt = $this->db->prepare("SELECT top(1) * from rh_Candidatos rc where Candidato=:Candidato  and Ejecutivo<>'miguelcasanova' ");

        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);

        $flag = $stmt->execute();
        $result = $stmt->fetchObject();

        return $result;
    }
   
	public function updateDuplicados(){

        $result = false;
        $Candidato = $this->getCandidato();
        $Replicado = $this->getReplicado();
        $Fecha_Solicitud = $this->getFecha_solicitud();
        $Puesto = $this->getPuesto();
        $Ciudad = $this->getCiudad();
        $Ejecutivo = $this->getEjecutivo();
        $Razon = $this->getRazon();
        $Estado = $this->getEstado();
        $Servicio_Solicitado = $this->getServicio_Solicitado();
        $Fase = $this->getFase();
        $Cliente = $this->getCliente();
        $Comentario_Cliente = $this->getComentario_Cliente();
        $CC_Cliente = $this->getCC_Cliente();
        $Plaza_Cliente = $this->getPlaza_Cliente();
        $Nivel = $this->getNivel();
        
        $stmt = $this->db->prepare("UPDATE  rh_Candidatos 
                                    SET     Replicado = :Replicado,
                                            Fecha = :Fecha_Solicitud,
                                            Puesto = :Puesto,
                                            Ciudad = :Ciudad,
                                            Ejecutivo = :Ejecutivo,
                                            Razon = :Razon,
                                            Estado = :Estado,
                                            Servicio_Solicitado = :Servicio_Solicitado,
                                            Servicio = :Fase,
                                            Cliente = :Cliente,
                                            Comentario_Cliente = :Comentario_Cliente,
                                            CC_Cliente = :CC_Cliente,
                                            Plaza_Cliente = :Plaza_Cliente,
                                            Nivel = :Nivel
                                    WHERE   Candidato = :Candidato");
        
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Replicado", $Replicado, PDO::PARAM_STR);
        $stmt->bindParam(":Fecha_Solicitud", $Fecha_Solicitud, PDO::PARAM_STR);
        $stmt->bindParam(":Puesto", $Puesto, PDO::PARAM_STR);
        $stmt->bindParam(":Ciudad", $Ciudad, PDO::PARAM_STR);
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->bindParam(":Razon", $Razon, PDO::PARAM_STR);
        $stmt->bindParam(":Estado", $Estado, PDO::PARAM_STR);
        $stmt->bindParam(":Servicio_Solicitado", $Servicio_Solicitado, PDO::PARAM_STR);
        $stmt->bindParam(":Fase", $Fase, PDO::PARAM_STR);
        $stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_STR);
        $stmt->bindParam(":Comentario_Cliente", $Comentario_Cliente, PDO::PARAM_STR);
        $stmt->bindParam(":CC_Cliente", $CC_Cliente, PDO::PARAM_STR);
        $stmt->bindParam(":Plaza_Cliente", $Plaza_Cliente, PDO::PARAM_STR);
        $stmt->bindParam(":Nivel", $Nivel, PDO::PARAM_STR);

        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }
	
	public function updateServicioSolicitado()
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $Servicio_Solicitado = $this->getServicio_Solicitado();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Servicio_Solicitado=:Servicio_Solicitado,Servicio=354 WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Servicio_Solicitado", $Servicio_Solicitado, PDO::PARAM_INT);
        $flag = $stmt->execute();
        if ($flag) {
            $result = true;;
        }
        return $result;
    }
	
	public function updateID_Document()
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $ID_Document = $this->getID_Document();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET ID_Document=:ID_Document WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":ID_Document", $ID_Document, PDO::PARAM_INT);
        $flag = $stmt->execute();
        if ($flag) {
            $result = true;;
        }
        return $result;
    }
	
	public function updateID_BC()
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $ID_BC = $this->getID_BC();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET ID_BC=:ID_BC WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":ID_BC", $ID_BC, PDO::PARAM_INT);
        $flag = $stmt->execute();
        if ($flag) {
            $result = true;;
        }
        return $result;
    }
	
	public function getPermisoWhatsapp(){

        $Candidato = $this->getCandidato();

		//WHEN C.Nivel = 1 AND VE.Empresa = 190 AND C.Servicio_Solicitado = 231 THEN 'false'
        $stmt = $this->db->prepare("SELECT	CASE
												WHEN C.Servicio_Solicitado = 340 AND VE.Empresa = 141 THEN 'false'
                                                ELSE 'true'
                                            END AS Permiso
                                    FROM	rh_Candidatos AS C
                                    INNER JOIN rh_Ventas_Alta AS VA ON C.Cliente = VA.Cliente
                                    INNER JOIN rh_Ventas_Empresas AS VE ON VA.Empresa = VE.Empresa
                                    WHERE	C.Candidato = :Candidato");

        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);

        $flag = $stmt->execute();
        $result = $stmt->fetchObject();

        return $result;
    }
	
	public function getPermisoContactarCandidato(){

        $Candidato = $this->getCandidato();

        $stmt = $this->db->prepare("SELECT	/*CASE 
                                                WHEN C.Nivel = 1 AND VE.Empresa = 190 AND C.Servicio_Solicitado = 231 THEN 'false'
                                                ELSE 'true'
                                            END*/
                                            'true' AS Permiso
                                    FROM	rh_Candidatos AS C
                                    INNER JOIN rh_Ventas_Alta AS VA ON C.Cliente = VA.Cliente
                                    INNER JOIN rh_Ventas_Empresas AS VE ON VA.Empresa = VE.Empresa
                                    WHERE	C.Candidato = :Candidato");

        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);

        $flag = $stmt->execute();
        $result = $stmt->fetchObject();

        return $result;
    }
	
	public function dividir_Servicio(){
        $result = false;

        $candidato = $this->getCandidato();
        $procedure = "sp_Dividir_Servicio";

        $stmt = $this->db->prepare("{CALL $procedure(:candidato)}");
        $stmt->bindParam(":candidato", $candidato, PDO::PARAM_INT);
    
        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
        }
        return $result;
    }    
    
    public function getCandidato_ServicioDividido(){

        $candidato = $this->getCandidato_Origen();

        $stmt = $this->db->prepare("SELECT TOP(1) C.*
                                    FROM	rh_Candidatos AS C
                                    WHERE	C.Candidato_Origen = :candidato");

        $stmt->bindParam(":candidato", $candidato, PDO::PARAM_STR);

        $flag = $stmt->execute();
        $result = $stmt->fetchObject();

        return $result;
    }
	
	 public function TieneDivision(){

        $candidato = $this->getCandidato();

        $stmt = $this->db->prepare("SELECT TOP(1) * from rh_candidatos where Candidato_Origen=:candidato  ");

        $stmt->bindParam(":candidato", $candidato, PDO::PARAM_STR);

        $flag = $stmt->execute();
        $result = $stmt->fetchObject();

        return $result;
    }
	
	  public function updateFechaAplicacionOriginal()
    {

        $result = false;

        $Candidato = $this->getCandidato();
      
        $stmt = $this->db->prepare("UPDATE TOP (1) rh_Candidatos SET Fecha_Aplicacion_Original=Fecha_Aplicacion WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $flag = $stmt->execute();
        if ($flag) {
            $result = true;;
        }
        return $result;
    }
	
    public function getCandidato_ServicioViejo(){

        $candidato = $this->getCandidato();

        $stmt = $this->db->prepare("SELECT TOP(1) C.*
                                    FROM	rh_Candidatos AS C
                                    WHERE	C.Candidato =:candidato");

        $stmt->bindParam(":candidato", $candidato, PDO::PARAM_STR);

        $flag = $stmt->execute();
        $result = $stmt->fetchObject();

        return $result;
    }
	
	public function updateAvances(){

        $result = false;

        $Candidato = $this->getCandidato();
        $Avances = $this->getAvances();

        $stmt = $this->db->prepare("UPDATE  rh_Candidatos 
                                    SET     Avances = :Avances 
                                    WHERE   Candidato = :Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Avances", $Avances, PDO::PARAM_STR);
        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
        }
        return $result;

    }
	
	
	    public function getBCPorCandidato()
    {
        $result = false;



        $stmt = $this->db->prepare("SELECT  rc.Candidato,rc.Fecha,CONCAT(rd.Nombres,' ',rd.Apellido_Paterno,' ',rd.Apellido_Materno) AS nombres, rc.ID_BC,rd.Fecha_BC,rd.Folio_BC,va.Nombre_Cliente,ve.Nombre_Empresa,rc.Razon,d.status,rd.Fecha_Subida_BC
FROM 
	rh_Candidatos rc INNER JOIN 
	rh_Candidatos_Datos rd ON rc.Candidato =rd.Candidato INNER JOIN
	rh_Ventas_Alta va ON va.Cliente= rc.Cliente INNER JOIN
	rh_Ventas_Empresas ve on ve.Empresa=va.Empresa INNER JOIN
	reclutamiento.dbo.documents d on d.id=rc.ID_BC
WHERE rc.ID_BC is not null AND rc.Cliente <> 6
ORDER BY rd.Folio_BC desc ");
					
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }
	
	public function getCandidatesByClient() {
        $id_cliente = $this->getCliente(); 
		
        $stmt = $this->db->prepare("EXEC sp_EnviaCorreo_CandidatosSinFactura :id_cliente");
        $stmt->bindParam(":id_cliente", $id_cliente, PDO::PARAM_INT);
        $stmt->execute();
        $candidatos = $stmt->fetchAll();
        return $candidatos;
    }
	
	public function getCandidatesByEmpresa() {
        $empresa = $this->getEmpresa(); 
		
        $stmt = $this->db->prepare("EXEC sp_EnviaCorreo_CandidatosSinFactura_x_empresa :empresa");
        $stmt->bindParam(":empresa", $empresa, PDO::PARAM_INT);
        $stmt->execute();
        $candidatos = $stmt->fetchAll();
        return $candidatos;
    }

    public function getActiveListClients() {
        $stmt = $this->db->prepare("SELECT (SELECT Nombre_Empresa FROM rh_Ventas_Empresas where Empresa = t2.Empresa) AS Nombre_Empresa, * FROM rh_ventas_alta_contactos_cobranza t1 INNER JOIN rh_ventas_alta t2 on t1.id_cliente = t2.Cliente WHERE Corte_Servicio != 1 and t1.enviar_listado = 1
");
		
        $stmt->execute();
        $candidatos = $stmt->fetchAll();
		return $candidatos; 
    }
	
	public function getFechaSubidaBCByCandidato()
    {
        $id_candidato = $this->getCandidato();
        $stmt = $this->db->prepare("SELECT TOP(1) c.Candidato, cd.Fecha_Subida_BC FROM rh_Candidatos as c INNER JOIN rh_Candidatos_Datos as cd ON c.Candidato=cd.Candidato WHERE c.Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $id_candidato, PDO::PARAM_INT);
        $stmt->execute();
        $candidato = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $candidato;
    }

    public function setFechaSubidaBCByCandidato()
    {   
        $result = false;

        $Candidato = $this->getCandidato();
        $Fecha_Subida_BC = $this->getFecha_Subida_BC();
        $stmt = $this->db->prepare("UPDATE rh_Candidatos_Datos SET Fecha_Subida_BC=:Fecha_Subida_BC WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Fecha_Subida_BC", $Fecha_Subida_BC, PDO::PARAM_STR);
        $flag = $stmt->execute();
        
        if ($flag) {
            $result = true;
        }
        return $result;
    }
	

   public function UpdateFechaAplicacion2()
    {
        $result = false;


        $candidato = $this->getCandidato();
        $fecha_aplicacion = $this->getFecha_aplicacion();
        $logistica = $this->getLogistica();
        $quien_agendo = $this->getQuien_agendo();
        $stmt = $this->db->prepare("UPDATE rh_Candidatos 
									SET Fecha_Aplicacion=:Fecha_Aplicacion,
										Gestor=:logistica,
										Quien_agendo=:quien_agendo,
										Hora_registro_agenda=GETDATE() 
									WHERE Candidato=:Candidato");

        $stmt->bindParam(":Candidato", $candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Fecha_Aplicacion", $fecha_aplicacion, PDO::PARAM_INT);
        $stmt->bindParam(":logistica", $logistica, PDO::PARAM_INT);
        $stmt->bindParam(":quien_agendo", $quien_agendo, PDO::PARAM_INT);

        $flag = $stmt->execute();
        if ($flag)
            $result = true;

        return $result;
    }
	
	public function getServiciosUnidosPorContacto()
    {
        $Contacto = $this->getContacto();

		$procedure = "sp_Servicios_divididos_x_Contacto";

        $stmt = $this->db->prepare("{CALL $procedure(:Contacto)}");
        $stmt->bindParam(":Contacto", $Contacto, PDO::PARAM_INT);
		
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }
	
	

		public function ExisteCandidatoPrudential()
    {
	    $CC_Cliente = $this->getCC_Cliente();
        $Cliente = $this->getCliente();

        $stmt = $this->db->prepare("SELECT TOP(1) * from rh_candidatos WHERE cc_cliente=:cc_cliente and cliente=:cliente and Ejecutivo<>'miguelcasanova'");
			
        $stmt->bindParam(":cc_cliente", $CC_Cliente, PDO::PARAM_INT);
	    $stmt->bindParam(":cliente", $Cliente, PDO::PARAM_INT);

        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch;
    }
	
	public function showDemandsByCandidate() {
		$candidato = $this->getCandidato();
		
		$stmt = $this->db->prepare("SELECT 	t2.ID as 'ID_EXP',  
											* FROM busqueda_ral t1 
									INNER JOIN Expediente_RAL t2 ON t1.ID = t2.ID_Busqueda_RAL 
									INNER JOIN rh_Candidatos  t3 ON t1.ID = t3.ID_Busqueda_RAL 
									WHERE t3.Candidato = :candidato");
		$stmt->bindParam(":candidato", $candidato, PDO::PARAM_INT);

		$stmt->execute();
		$result = $stmt->fetchAll();
        return $result ;
		
	}
	
	public function editDemandsByCandidate() {
		$id = $this->getID_RAL();
		$estatus = $this->getEstatus(); 
		
		$stmt = $this->db->prepare("UPDATE Expediente_RAL SET estatus = :estatus WHERE ID = :id");
		$stmt->bindParam(":id", $id, PDO::PARAM_INT);
		$stmt->bindParam(":estatus", $estatus, PDO::PARAM_INT);
		$result = $stmt->execute();
		return $result;
	}
	
	public function deleteDemandsByCandidate() {
		$id = $this->getID_RAL();
		
		$stmt = $this->db->prepare("exec dbo.sp_eliminarDemandas_y_Acuerdos :id");
		$stmt->bindParam(":id", $id, PDO::PARAM_INT);
		$result = $stmt->execute();
		return $result;
	}
	
	public function generarAsistencias(){

        $procedure = "GenerarAsistencias";

        $stmt = $this->db->prepare("{CALL $procedure}");

        $stmt->execute();
 
    }
	
	
	public function LlenarCandidatoOrigen() {
		$candidato = $this->getCandidato();
		$stmt = $this->db->prepare("SELECT TOP(1) Candidato_Origen FROM	rh_Candidatos AS C WHERE C.Candidato=:candidato");

        $stmt->bindParam(":candidato", $candidato, PDO::PARAM_STR);

        $flag = $stmt->execute();
        $result = $stmt->fetchObject();
		return $result;
	}

	public function getCandidatosInvPorCliente()
    {
        $Cliente = $this->getCliente();

		$procedure = "sp_CandidatosInv_x_Cliente";

        $stmt = $this->db->prepare("{CALL $procedure(:Cliente)}");
        $stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);
		
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getCandidatosVD_Curp($curp)
    {

		$procedure = "sp_CandidatosVD_x_CURP";

        $stmt = $this->db->prepare("{CALL $procedure(:curp)}");
        $stmt->bindParam(":curp", $curp, PDO::PARAM_STR);
		
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function UpdateCandidatoOrigen()
    {
        $result = false;


        $candidato = $this->getCandidato();
        $candidato_origen = $this->getCandidato_Origen();

        $stmt = $this->db->prepare("UPDATE  rh_Candidatos 
									SET     Candidato_Origen = :candidato_origen 
									WHERE   Candidato = :candidato");

        $stmt->bindParam(":candidato", $candidato, PDO::PARAM_INT);
        $stmt->bindParam(":candidato_origen", $candidato_origen, PDO::PARAM_INT);

        $flag = $stmt->execute();
        if ($flag)
            $result = true;

        return $result;
    }
	
	/*public function showDemandsByCandidate() {
		
		$flag = false;
		
		$candidato = $this->getCandidato(); 
		$stmt = $this->db->prepare("SELECT t2.* FROM busqueda_ral t1 INNER JOIN Expediente_RAL t2 ON t1.ID = t2.ID_Busqueda_RAL WHERE Candidato = :candidato");
		$stmt->bindParam(":candidato", $candidato, PDO::PARAM_INT);

		
		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
		
	}
	
	public function editDemandsByCandidate() {
		
		$result = false;
		
		$id = $this->getID_Busqueda_RAL();
		$RAL = $this->getID_RAL();
		
		$stmt = $this->db->prepare("SELECT t2.* FROM busqueda_ral t1 INNER JOIN Expediente_RAL t2 ON t1.ID = t2.ID_Busqueda_RAL WHERE Candidato = :candidato");
		$flag = $stmt->execute();
		if ($flag) {
            $result = true;
        }
        return $result;
		
	}*/
	
	//buro
	public function create_bc()
    {
        $result = false;

        $Candidato = $this->getMax() + 1;
        $Fecha = $this->getFecha_solicitud();
        $Ejecutivo = $this->getEjecutivo();
        $Razon = $this->getRazon();
        $Estado = $this->getEstado();
        $Servicio_Solicitado = $this->getServicio_Solicitado();
        $Fase = $this->getFase();
        $Cliente = $this->getCliente();
        $Nombre_Cliente = $this->getNombre_Cliente();
        $CC_Cliente = $this->getCC_Cliente();
        $Nivel = $this->getNivel();
        $Replicado = $this->getReplicado();

        $stmt = $this->db->prepare("INSERT INTO rh_Candidatos(Candidato, Fecha, Ejecutivo, Razon, Estado, Servicio_Solicitado, Servicio, Cliente, Nombre_Cliente, Viatico, Foto, CC_Cliente, Factura, Nivel, Contactado, replicado) 
                                    VALUES (:Candidato, :Fecha, :Ejecutivo, :Razon, :Estado, :Servicio_Solicitado, :Fase, :Cliente, :Nombre_Cliente, 0, 0, :CC_Cliente, '', :Nivel, 2, :Replicado)");
                                    
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Fecha", $Fecha, PDO::PARAM_STR);
        $stmt->bindParam(":Ejecutivo", $Ejecutivo, PDO::PARAM_STR);
        $stmt->bindParam(":Razon", $Razon, PDO::PARAM_STR);
        $stmt->bindParam(":Estado", $Estado, PDO::PARAM_INT);
        $stmt->bindParam(":Servicio_Solicitado", $Servicio_Solicitado, PDO::PARAM_INT);
        $stmt->bindParam(":Fase", $Fase, PDO::PARAM_INT);
        $stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);
        $stmt->bindParam(":Nombre_Cliente", $Nombre_Cliente, PDO::PARAM_INT);
        $stmt->bindParam(":CC_Cliente", $CC_Cliente, PDO::PARAM_STR);
        $stmt->bindParam(":Nivel", $Nivel, PDO::PARAM_INT);
        $stmt->bindParam(":Replicado", $Replicado, PDO::PARAM_INT);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
            $this->setCandidato($Candidato);
        }
        return $result;
    }
	
	public function getCandidatosIselaEnProceso()
    {

        $stmt = $this->db->prepare("SELECT  C.*, VA.Empresa
                                    FROM    rh_Candidatos   AS  C
                                    INNER JOIN rh_Ventas_Alta       AS  VA  ON  C.Cliente = VA.Cliente
                                    WHERE   C.Servicio = '353' 
                                    AND     C.Estado = 250 
                                    AND     C.Ejecutivo <> 'miguelcasanova' ");
		
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }
	
	
    public function updateEstadoCandidato()
    {
		$candidato = $this->getCandidato();
        $Estado = $this->getEstado();
			
		
        $stmt = $this->db->prepare("UPDATE rh_Candidatos set Estado=:Estado WHERE Candidato=:Candidato");
		   

		$stmt->bindParam(":Candidato", $candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Estado", $Estado, PDO::PARAM_INT);
  
        $servicios=$stmt->execute();	

		return $servicios;
    }
	
	public function ServiciosCliente_x_Candidato()
    {
        $candidato = $this->getCandidato();

        $stmt = $this->db->prepare("SELECT	VA.Cliente, 
                                            C.Candidato,
                                            VA.Tiene_ESE,
                                            VA.Tiene_VISITA,
                                            VA.Tiene_SMART, 
                                            VA.Tiene_SOI,
											 VA.Tiene_IL,
                                             VA.Tiene_VD,
                                            C.Servicio  as  Fase,
                                            C.Estado
                                    FROM	rh_Candidatos		as	C
                                    INNER JOIN	rh_Ventas_Alta	as	VA	on C.Cliente = VA.Cliente
                                    where	C.Candidato = :candidato");

        $stmt->bindParam(":candidato", $candidato, PDO::PARAM_STR);

        $flag = $stmt->execute();
        $result = $stmt->fetchObject();
        return $result;
    }

    public function saveAvanzarServicio()
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $Estado = $this->getEstado();
        $Fase = $this->getFase();
        $videollamada = $this->getvideollamada();
        $Servicio_Solicitado = $this->getServicio_Solicitado();

        $stmt = $this->db->prepare("UPDATE  rh_Candidatos 
                                    SET     Estado = :Estado, 
                                            Servicio_Solicitado = :Servicio_Solicitado, 
                                            Servicio = :Fase,
                                            videollamada = :videollamada
                                    WHERE   Candidato = :Candidato");

        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Estado", $Estado, PDO::PARAM_INT);
        $stmt->bindParam(":Fase", $Fase, PDO::PARAM_STR);
        $stmt->bindParam(":Servicio_Solicitado", $Servicio_Solicitado, PDO::PARAM_INT);
        $stmt->bindParam(":videollamada", $videollamada, PDO::PARAM_INT);

        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }
	
	
	  public function finalizarBuro()
    {

        $result = false;
		  
        $Candidato = $this->getCandidato();

        $Estado = $this->getEstado();
		
        

        $stmt = $this->db->prepare("UPDATE  rh_Candidatos 
                                    SET     Fecha_Entregado = GETDATE(), 
                                            Estado = :Estado
                                    WHERE   Candidato = :Candidato");

        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Estado", $Estado, PDO::PARAM_STR);
 

        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }
	
	public function getServiciosPorContactoFiltroPorFechas($fecha_inicio, $fecha_final, $Clientes = NULL, $Razones = NULL, $Centro_Costo = NULL)
    {
        $Contacto = $this->getContacto();
		$procedure = "sp_Servicios_x_Contacto_x_Fechas";

        $stmt = $this->db->prepare("{CALL $procedure(:Contacto, :fecha_inicio, :fecha_final, :Clientes, :Razones, :Centro_Costo)}");
        $stmt->bindParam(":Contacto", $Contacto, PDO::PARAM_INT);
        $stmt->bindParam(":fecha_inicio", $fecha_inicio, PDO::PARAM_STR);
        $stmt->bindParam(":fecha_final", $fecha_final, PDO::PARAM_STR);
        $stmt->bindParam(":Clientes", $Clientes, PDO::PARAM_STR);
        $stmt->bindParam(":Razones", $Razones, PDO::PARAM_STR);
        $stmt->bindParam(":Centro_Costo", $Centro_Costo, PDO::PARAM_STR);
		
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosPorContactoTranspaisFiltroPorFechas($fecha_inicio, $fecha_final)
    {
        $Contacto = $this->getContacto();
		$procedure = "sp_Servicios_x_ContactoTranspais_x_Fechas";

        $stmt = $this->db->prepare("{CALL $procedure(?, ?, ?)}");
        $stmt->bindParam(1, $Contacto, PDO::PARAM_INT);
        $stmt->bindParam(2, $fecha_inicio, PDO::PARAM_STR);
        $stmt->bindParam(3, $fecha_final, PDO::PARAM_STR);
		
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosPorUsuarioFiltroPorFechas($fecha_inicio, $fecha_final)
    {
        $Contacto = $this->getContacto();
        $Cliente = $this->getCliente();
		$procedure = "sp_Servicios_x_Usuario_x_Fechas";

        $stmt = $this->db->prepare("{CALL $procedure(?,?,?,?)}");
        $stmt->bindParam(1, $Contacto, PDO::PARAM_STR);
        $stmt->bindParam(2, $Cliente, PDO::PARAM_INT);
        $stmt->bindParam(3, $fecha_inicio, PDO::PARAM_STR);
        $stmt->bindParam(4, $fecha_final, PDO::PARAM_STR);
		
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosPorNivelFiltroPorFechas($fecha_inicio, $fecha_final)
    {
        $Contacto = $this->getContacto();
		$procedure = "sp_Servicios_x_Nivel_x_Fechas";

        $stmt = $this->db->prepare("{CALL $procedure(?,?,?)}");
        $stmt->bindParam(1, $Contacto, PDO::PARAM_INT);
        $stmt->bindParam(2, $fecha_inicio, PDO::PARAM_STR);
        $stmt->bindParam(3, $fecha_final, PDO::PARAM_STR);
		  
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }	
	
		public function getDiaFestivo()
    {
        $candidato = $this->getCandidato();

        $stmt = $this->db->prepare("SELECT top(5) CONVERT(DATE,Fecha) from dias_inhabiles order by Fecha Desc ");

        $flag = $stmt->execute();
        $result = $stmt->fetchAll();
        return $result;
    }

		public function getSolicudesParaWhatsaap()
    {
        $candidato = $this->getCandidato();
			
			
//select * from rh_Candidatos rc  LEFT JOIN rh_notificaciones rn on rc.Candidato= rn.candidato and platilla_whatsapp='agendar_cita' where  CONVERT(DATE, Creado) = CONVERT(DATE, GETDATE())  and Creado> '2024-10-09 14:36:16.323' and Fecha_Aplicacion is NULL and platilla_whatsapp is NULL
        $stmt = $this->db->prepare("
select *,rva.Nombre_Cliente as 'nombre_del_cliente', CONCAT(rcd.lada ,rcd.Celular) as 'celular_candidato' 
from rh_Candidatos rc  
LEFT JOIN rh_notificaciones rn on rc.Candidato= rn.candidato and (platilla_whatsapp='agendar_cita' or (platilla_whatsapp='candidato_proceso' and rc.Creado > '2025-03-07 02:00:00'))
INNER JOIN rh_Ventas_Alta  rva on rva.Cliente=rc.Cliente
INNER JOIN rh_Candidatos_Datos rcd on rc.candidato=rcd.candidato

where  CONVERT(DATE, Creado) = CONVERT(DATE, GETDATE())   and Fecha_Aplicacion is NULL and platilla_whatsapp is NULL and Creado> '2024-10-11 10:42' and rc.Cliente<>6 and Servicio_Solicitado<>231 and Servicio_Solicitado<>352 and Servicio_Solicitado<>357 and Servicio_Solicitado<>344
 ");

        $flag = $stmt->execute();
        $result = $stmt->fetchAll();
        return $result;
    }
	
	
		public function getSolicudesParaWhatsaapDocumentos()
    {
        $candidato = $this->getCandidato();
			
			
//select * from rh_Candidatos rc  LEFT JOIN rh_notificaciones rn on rc.Candidato= rn.candidato and platilla_whatsapp='agendar_cita' where  CONVERT(DATE, Creado) = CONVERT(DATE, GETDATE())  and Creado> '2024-10-09 14:36:16.323' and Fecha_Aplicacion is NULL and platilla_whatsapp is NULL
        $stmt = $this->db->prepare("
select *,rva.Nombre_Cliente as 'nombre_del_cliente', rcd.Celular as 'celular_candidato' from rh_Candidatos rc  LEFT JOIN rh_notificaciones rn on rc.Candidato= rn.candidato and platilla_whatsapp='agendar_cita'


INNER JOIN rh_Ventas_Alta  rva on rva.Cliente=rc.Cliente
INNER JOIN rh_Candidatos_Datos rcd on rc.candidato=rcd.candidato

where  CONVERT(DATE, Creado) = CONVERT(DATE, GETDATE())   and Fecha_Aplicacion is NULL and platilla_whatsapp is NULL and Creado> '2024-10-11 10:42' and rc.Cliente<>6 and Servicio_Solicitado=231
 ");

        $flag = $stmt->execute();
        $result = $stmt->fetchAll();
        return $result;
    }
	
	    public function getCandidatos_FinalizadosAyer()
    {
        $Cliente = $this->getCliente();
		$procedure = "sp_Candidatos_FinalizadosAyer";
        $fechaActual = date('Y-m-d');
        $stmt = $this->db->prepare("{CALL $procedure(:Cliente,:fecha)}");
        $stmt->bindParam(':Cliente',$Cliente, PDO::PARAM_INT);
        $stmt->bindParam(':fecha',$fechaActual, PDO::PARAM_STR);
		  
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }	
	
	
	

    public function updatePuesto()
    {

        $result = false;
		  
        $Candidato = $this->getCandidato();

        $Puesto = $this->getPuesto();
		
      


        $stmt = $this->db->prepare("UPDATE  rh_Candidatos 
                                    SET     Puesto = :Puesto
                                    WHERE   Candidato = :Candidato");

        $stmt->bindParam(":Puesto", $Puesto, PDO::PARAM_INT);
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

 

        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }



    public function updateCometarios()
    {

        $result = false;
		  
        $Candidato = $this->getCandidato();


		
        $Comentario_cliente = $this->getComentario_Cliente();


        $stmt = $this->db->prepare("UPDATE  rh_Candidatos
                                    SET       Comentario_Cliente = :Comentario_Cliente
                                    WHERE   Candidato = :Candidato");

        $stmt->bindParam(":Comentario_Cliente", $Comentario_cliente, PDO::PARAM_STR);
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);


        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }
	
	
	
    public function updateEjecutivo()
    {

        $result = false;
		  
        $Candidato = $this->getCandidato();
        $ejecutivo = $this->getEjecutivo();
		 $Fecha = $this->getFecha_solicitud();


        $stmt = $this->db->prepare("UPDATE TOP(1)  rh_Candidatos
                                    SET       ejecutivo = :ejecutivo,
									          Fecha=:Fecha,
                                              Modificado=GETDATE()
                                    WHERE   Candidato = :Candidato");

        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
        $stmt->bindParam(":ejecutivo", $ejecutivo, PDO::PARAM_INT);
		$stmt->bindParam(":Fecha", $Fecha, PDO::PARAM_STR);



        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }
	
	public function correoEjecutivo_x_Candidato()
    {
        $candidato = $this->getCandidato();

        $stmt = $this->db->prepare("SELECT	U.email, 
                                            U.first_name,
                                            U.last_name
                                    from	rh_Candidatos	as	C
                                    left join	reclutamiento.dbo.users	as	U on C.Ejecutivo = U.username
                                    where	C.Candidato = :candidato");
        $stmt->bindParam(":candidato", $candidato, PDO::PARAM_STR);

        $flag = $stmt->execute();
        $result = $stmt->fetchObject();
        return $result;
    }
	
	public function getServiciosPorEntrevistador($id_encuesta) //historico con firma
    {
        $entrevistador = $this->getEntrevistador();

        $procedure = "sp_Servicios_x_Entrevistador";

		$stmt = $this->db->prepare("{CALL $procedure(:entrevistador, :id_encuesta)}");
        $stmt->bindParam(":entrevistador", $entrevistador, PDO::PARAM_STR);
		$stmt->bindParam(":id_encuesta", $id_encuesta, PDO::PARAM_INT);
		
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }
	
	public function getServiciosPorEntrevistador_sin_firma($id_encuesta) //historico con firma
    {
        $entrevistador = $this->getEntrevistador();

        $procedure = "sp_Servicios_x_Entrevistador_SinAvisoFirmado";

		$stmt = $this->db->prepare("{CALL $procedure(:entrevistador, :id_encuesta)}");
        $stmt->bindParam(":entrevistador", $entrevistador, PDO::PARAM_STR);
		$stmt->bindParam(":id_encuesta", $id_encuesta, PDO::PARAM_INT);
		
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }
	
	public function getServiciosEnProcesoPorEntrevistador($id_encuesta) //en proceso con firma
    {
        $entrevistador = $this->getEntrevistador();

        $procedure = "sp_ServiciosEnProceso_x_Entrevistador";

		$stmt = $this->db->prepare("{CALL $procedure(:entrevistador, :id_encuesta)}");
        $stmt->bindParam(":entrevistador", $entrevistador, PDO::PARAM_STR);
		$stmt->bindParam(":id_encuesta", $id_encuesta, PDO::PARAM_INT);
		
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }
	public function getServiciosEnProcesoPorEntrevistador_sin_firma($id_encuesta) //en proceso con firma
    {
        $entrevistador = $this->getEntrevistador();

        $procedure = "sp_ServiciosEnProceso_x_Entrevistador_SinAvisoFirmado";

		$stmt = $this->db->prepare("{CALL $procedure(:entrevistador, :id_encuesta)}");
        $stmt->bindParam(":entrevistador", $entrevistador, PDO::PARAM_STR);
		$stmt->bindParam(":id_encuesta", $id_encuesta, PDO::PARAM_INT);
		
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }
	
	

	
	public function getReporte_Prudential()
    {
		$procedure = "sp_Reporte_Prudential";

        $stmt = $this->db->prepare("{CALL $procedure}");
		
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }	
	
	
	public function documentosFail()
    {
		$procedure = "sp_Documentos_A_Expirar";

        $stmt = $this->db->prepare("{CALL $procedure}");
		
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }	
	
	public function NoAgendados()
    {
		$procedure = "sp_NoAgendados";

        $stmt = $this->db->prepare("{CALL $procedure}");
		
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }	
	

	public function referenciasPersonales_SinContestar()
    {
		$procedure = "sp_ReferenciasPersonales_SinContestar";

        $stmt = $this->db->prepare("{CALL $procedure}");
		
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }	
	

	public function documentos_A_Borrar()
    {
		$procedure = "sp_Documentos_A_Borrar";

        $stmt = $this->db->prepare("{CALL $procedure}");
		
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }	
	
	public function Validacion_Finalizacion_Servicio_INV()
    {
        $candidato = $this->getCandidato();

		$procedure = "sp_Validacion_Finalizacion_Servicio_INV";

        $stmt = $this->db->prepare("{CALL $procedure(:candidato)}");
        $stmt->bindParam(":candidato", $candidato, PDO::PARAM_INT);
		
        $stmt->execute();
        $servicios = $stmt->fetchObject();
        return $servicios;
    }	
	
	public function Candidatos_ReAgenda()
    {
		$procedure = "sp_Candidatos_ReAgenda";

        $stmt = $this->db->prepare("{CALL $procedure}");
		
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }
	
	//fue culpa de kike que este aqui yo le dije que iba en wpp notificaciones atte gabito
	public function Notificaciones_x_Candidato()
    {
        $candidato = $this->getCandidato();

		$procedure = "sp_getNotificaciones_x_Candidato";

        $stmt = $this->db->prepare("{CALL $procedure(:candidato)}");
        $stmt->bindParam(":candidato", $candidato, PDO::PARAM_INT);
		
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }	
	
	
    public function updateLink_meet()
    {

        $result = false;
		  
        $Candidato = $this->getCandidato();
        $link = $this->getLink_meet();


        $stmt = $this->db->prepare("UPDATE  rh_Candidatos
                                    SET       link_meet = :link_meet
                                    WHERE   Candidato = :Candidato");

        $stmt->bindParam(":link_meet", $link, PDO::PARAM_STR);
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);


        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }

	
	    public function candidatosInforme_Seguimiento_Candidatos()
    {
		$procedure = "sp_Informe_Seguimiento_Candidatos";
        $stmt = $this->db->prepare("{CALL $procedure()}");
		
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
			
    }
	
	 public function update_candidatoFD()
    {
        $Candidato = $this->getCandidato();
       
        $stmt = $this->db->prepare("UPDATE TOP (1) rh_Candidatos SET Fecha_Aplicacion = NULL, ID_Document = NULL WHERE Candidato  =:Candidato");

        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
        $flag= $stmt->execute();
		
		  if ($flag) {
            $result = true;
        }
        return $result;
    }
	    public function MoverCandidato()
    {

        $result = false;

        $Candidato = $this->getCandidato();
        $Factura = $this->getFactura();
        $Estado = $this->getEstado();

        $stmt = $this->db->prepare("UPDATE TOP (1) rh_Candidatos SET Factura=?, Estado=? WHERE Candidato=?");

        $flag = $stmt->execute([$Factura,$Estado,$Candidato]);
        if ($flag) {
            $result = true;
            //$this->setId($this->db->lastInsertId());
        }
        return $result;
    }
	
	public function Validar_Servicio_Solicitado($curp, $telefono, $cliente, $servicio_solicitado)
    {
		$procedure = "sp_Validar_Servicio_Solicitado";

        $stmt = $this->db->prepare("{CALL $procedure(:curp, :telefono, :cliente, :servicio_solicitado)}");
        $stmt->bindParam(":curp", $curp, PDO::PARAM_STR);
        $stmt->bindParam(":telefono", $telefono, PDO::PARAM_STR);
        $stmt->bindParam(":cliente", $cliente, PDO::PARAM_INT);
        $stmt->bindParam(":servicio_solicitado", $servicio_solicitado, PDO::PARAM_INT);
		
        $stmt->execute();
        $servicios = $stmt->fetchObject();
        return $servicios;
    }
	
	public function Estatus_Whapp_Candidato()
    {
        $candidato = $this->getCandidato();
		$procedure = "sp_Estatus_Whapp_Candidato";

        $stmt = $this->db->prepare("{CALL $procedure(:candidato)}");
        $stmt->bindParam(":candidato", $candidato, PDO::PARAM_INT);
		
        $stmt->execute();
        $servicios = $stmt->fetchObject();
        return $servicios;
    }
	
	public function usuarioCanceloESE()
    {
		$result = false;
		
		$name = $this->getUsername();
        $candidato = $this->getCandidato();
		
		$stmt = $this->db->prepare("UPDATE TOP(1) rh_Candidatos SET Usuario_Cancelo_ESE = :user WHERE Candidato = :candidato");

		$stmt->bindParam(":user", $name, PDO::PARAM_STR);
		$stmt->bindParam(":candidato", $candidato, PDO::PARAM_STR);
		
            $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }
	
	
	public function usuarioCanceloINV()
    {
		 $result = false;
		
		$name = $this->getUsername();
        $candidato = $this->getCandidato();
		
		$stmt = $this->db->prepare("UPDATE TOP(1) rh_Candidatos SET Usuario_Cancelo_INV = :user WHERE Candidato = :candidato");

		$stmt->bindParam(":user", $name, PDO::PARAM_STR);
		$stmt->bindParam(":candidato", $candidato, PDO::PARAM_STR);
		
        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }
	
	    public function save_calendar_id()
    {
        $Candidato = $this->getCandidato();
        $Key_Calendar = $this->getKeyCalendar();

        $stmt = $this->db->prepare("UPDATE TOP(1) rh_Candidatos SET Key_Calendar=:Key_Calendar WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Key_Calendar", $Key_Calendar, PDO::PARAM_STR);
        $stmt->execute();
    }
	
	   public function sp_cancelar_vd()
    {
		$procedure = "sp_Candidatos_DespuesDe72Horas";

        $stmt = $this->db->prepare("{CALL $procedure}");
        
		
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }
	
		public function Cancelar_VD()
    {
		$result = false;
		$candidato = $this->getCandidato();
		$estado = $this->getEstado();
		$fase = $this->getFase();
		$fecha_entregado = $this->getFecha_Entregado();

		
		$stmt = $this->db->prepare("UPDATE TOP(1) rh_Candidatos SET Estado = :estado, Fecha_Entregado= :fecha_entregado , Servicio = :fase WHERE Candidato = :candidato");
        $stmt->bindParam(":candidato", $candidato, PDO::PARAM_STR);
		$stmt->bindParam(":estado", $estado, PDO::PARAM_STR);
		$stmt->bindParam(":fase", $fase, PDO::PARAM_STR);
		$stmt->bindParam(":fecha_entregado", $fecha_entregado, PDO::PARAM_STR);


		
        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }
		    public function get_servicio_gabo()
    {
        $Candidato = 147488;
       

        $stmt = $this->db->prepare("SELECT * from  rh_Candidatos WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
  
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }
	
	public function getReporte_Ejecutivos_Cuenta()
    {
        $fecha_inicio = $this->getFecha_solicitud();
        $fecha_final = $this->getFecha_Entregado();

        $procedure = "sp_Reporte_Ejecutivos_Cuenta";

        $stmt = $this->db->prepare("{CALL $procedure(:fecha_inicio, :fecha_final)}");
        $stmt->bindParam(":fecha_inicio", $fecha_inicio, PDO::PARAM_STR);
        $stmt->bindParam(":fecha_final", $fecha_final, PDO::PARAM_STR);

        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }

    public function getReporte_Ejecutivos_Logistica()
    {
        $fecha_inicio = $this->getFecha_solicitud();
        $fecha_final = $this->getFecha_Entregado();

        $procedure = "sp_Reporte_Ejecutivos_Logistica";

        $stmt = $this->db->prepare("{CALL $procedure(:fecha_inicio, :fecha_final)}");
        $stmt->bindParam(":fecha_inicio", $fecha_inicio, PDO::PARAM_STR);
        $stmt->bindParam(":fecha_final", $fecha_final, PDO::PARAM_STR);

        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }

    public function getReporte_Ejecutivos_Entrevistador()
    {
        $fecha_inicio = $this->getFecha_solicitud();
        $fecha_final = $this->getFecha_Entregado();

        $procedure = "sp_Reporte_Ejecutivos_Entrevistador";

        $stmt = $this->db->prepare("{CALL $procedure(:fecha_inicio, :fecha_final)}");
        $stmt->bindParam(":fecha_inicio", $fecha_inicio, PDO::PARAM_STR);
        $stmt->bindParam(":fecha_final", $fecha_final, PDO::PARAM_STR);

        $stmt->execute();
        // primer SELECT
        $resultados = [];
        $resultados[] = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // siguientes SELECTs (si existen)
        while ($stmt->nextRowset()) {
            $resultados[] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        return $resultados;
    }

    public function getReporte_DepartamentoSA($modo)
    {
        $fecha_inicio = $this->getFecha_solicitud();
        $fecha_final = $this->getFecha_Entregado();

        $procedure = "sp_Reporte_DepartamentoSA";

        $stmt = $this->db->prepare("{CALL $procedure(:fecha_inicio, :fecha_final, :modo)}");
        $stmt->bindParam(":fecha_inicio", $fecha_inicio, PDO::PARAM_STR);
        $stmt->bindParam(":fecha_final", $fecha_final, PDO::PARAM_STR);
        $stmt->bindParam(":modo", $modo, PDO::PARAM_STR);
        
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }
	
	public function copiarPuntaje($folio) {
        $result = false;
        $candidato = $this->getCandidato();

        $stmt = $this->db->prepare("UPDATE	pc_target
										SET	pc_target.Aviso_Privacidad	=	pc_source.Aviso_Privacidad,
											pc_target.Cartas_Laborales	=	pc_source.Cartas_Laborales,
											pc_target.Cooperacion		=	pc_source.Cooperacion
									FROM	Puntaje_Candidatos		AS	pc_target
									INNER JOIN Puntaje_Candidatos	AS	pc_source ON pc_source.Candidato = :folio
									WHERE pc_target.Candidato = :candidato");
        $stmt->bindParam(":folio", $folio, PDO::PARAM_INT);
        $stmt->bindParam(":candidato", $candidato, PDO::PARAM_INT);

        $flag = $stmt->execute();
        if ($flag)
            $result = true;
        return $result;
    }
	
	public function getIDContactoByCandidato($username, $cliente, $candidato,$empresa){
        $stmt = $this->db->prepare( "SELECT
                                                (SELECT
                                                    ID
                                                FROM rh_Ventas_Alta_Contactos rvac
                                                WHERE Usuario=:username) as ID_Contacto
                                                ,ps.Usuario
                                            FROM rh_Candidatos c
                                            INNER JOIN rh_Candidatos_Personas_Solicitan ps ON ps.ID=c.Nombre_Cliente
                                            WHERE ps.Empresa=:Empresa AND ps.Cliente=:Cliente AND c.Candidato=:Candidato");

        $stmt->bindParam(":username", $username, PDO::PARAM_STR);
        $stmt->bindParam(":Empresa", $empresa, PDO::PARAM_STR);
        $stmt->bindParam(":Cliente", $cliente, PDO::PARAM_STR);
        $stmt->bindParam(":Candidato", $candidato, PDO::PARAM_STR);

        $flag = $stmt->execute();
        $result = $stmt->fetchObject();
        return $result;
    }
	
	public function updateForReagenda()
    {
        $candidato = $this->getCandidato();
        $stmt = $this->db->prepare("UPDATE 	rh_Candidatos 
										SET reagenda_cita = 3  
									WHERE 	Candidato = :candidato 
									AND 	reagenda_cita = 2");
        $stmt->bindParam(":candidato", $candidato, PDO::PARAM_INT);
        $stmt->execute();
    }
	
	public function getReporte_DepartamentoSAxMeses()
    {
        $procedure = "sp_Reporte_DepartamentoSA_Meses";

        $stmt = $this->db->prepare("{CALL $procedure}");
        
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }
	
	public function getReporte_Servicios_SA($fecha_inicio, $fecha_final, $empresa = NULL)
    {
        $procedure = "sp_Reporte_Servicios_SA";

        $stmt = $this->db->prepare("{CALL $procedure(:fecha_inicio, :fecha_final, :empresa)}");
        $stmt->bindParam(":fecha_inicio", $fecha_inicio, PDO::PARAM_STR);
        $stmt->bindParam(":fecha_final", $fecha_final, PDO::PARAM_STR);
        $stmt->bindParam(":empresa", $empresa, PDO::PARAM_INT);
        
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }
	
	public function insertLog($funcion, $data)
    {
        $result = false;
        $Candidato = $this->getCandidato();

        $stmt = $this->dbLogs->prepare("INSERT INTO LogSA (funcion, data_object, candidato)  VALUES (:Funcion, :DataObject, :Candidato)");
        $stmt->bindParam(":Funcion", $funcion, PDO::PARAM_STR);
        $stmt->bindParam(":DataObject", $data, PDO::PARAM_STR);
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

        $flag = $stmt->execute();
        if($flag){
            $result = true;
        }
        return $result;
    }
	
	 public function getCandidatos_SinIMSS_UnaHora()
    {
        $procedure = "sp_Candidatos_SinIMSS_UnaHora";

        $stmt = $this->db->prepare("{CALL $procedure}");
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }
	
	    public function getClientesConPreguntasEspeciales()
    {
        $Cliente = $this->getCliente();
        $stmt = $this->db->prepare("SELECT Cliente from Preguntas_Clientes WHERE Cliente=:Cliente AND Area = 'Entrevistador'");
        $stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch() ? true : false;
    }

    public function getRespuestasEspeciales()
    {
        $Candidato = $this->getCandidato();
        $stmt = $this->db->prepare("SELECT Respuestas_JSON FROM Respuestas_Candidatos WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch() ? true : false;
    }
	
	public function getPuntajeCandidato()
    {
        $Candidato = $this->getCandidato();
        $stmt = $this->db->prepare("SELECT *, (Aviso_Privacidad + Cooperacion + Validacion_Informacion + Cartas_Laborales) as TotalPuntos FROM Puntaje_Candidatos WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
        $stmt->execute();
        $puntajes = $stmt->fetchObject();
        return $puntajes;
    }
	
	public function updateAvisoDePrivacidad()
    {
        $Candidato = $this->getCandidato();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Fecha_Aviso_Firmado=GETDATE() WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
        }
        return $result;
    }
	
	public function getReporte_Servicios_SA_Sin_Facturar()
    {
		$procedure = "sp_Reporte_Servicios_SA_Sin_Facturar_Hoy";

        $stmt = $this->db->prepare("EXEC $procedure");
		
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }
	
   public function getCandidatos_SinIMSS_Nubarium()
    {
        $procedure = "sp_Candidatos_SinIMSS_Nubarium";

        $stmt = $this->db->prepare("{CALL $procedure}");
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }
	
	
		
   	public function getCandidatosSinNSS()
    {
        $stmt = $this->db->prepare("SELECT	C.Candidato, CD.CURP, CD.RFC
			FROM	rh_Candidatos_Datos	AS	CD
			INNER JOIN	rh_Candidatos	AS	C	ON	C.Candidato = CD.Candidato
			WHERE	CD.IMSS IN ('No NSS', '', 'Pendiente', 'NA', '--')
			AND		CAST(C.Creado AS DATE) >= '2025-09-08' 
			AND		C.Estado NOT IN (258)
			AND		C.Ejecutivo NOT IN ('miguelcasanova')
			AND		C.Servicio_Solicitado NOT IN (350)");
        $stmt->execute();  
        $result = $stmt->fetchAll();
        return $result;
    }
	
		   	public function getCandidatosSinCURP()
    {
        $stmt = $this->db->prepare("SELECT	C.Candidato, 
			CD.CURP,
			CD.Nombres,	
			CD.Apellido_Paterno,
			CD.Apellido_Materno
	FROM	rh_Candidatos			AS	C
	INNER JOIN	rh_Candidatos_Datos	AS	CD	ON	C.Candidato = CD.Candidato
	WHERE	C.Creado >= '2025-10-07 18:00:00'
	AND		C.Servicio <> '351'
	AND		ISNULL(CD.Nombres, '') = ''
	AND		ISNULL(CD.Apellido_Paterno, '') = ''
	AND		ISNULL(CD.Apellido_Materno, '') = '' AND C.CANDIDATO NOT IN(169523,
169535,
169534,
169525,
169521,
169520,
169539,
169519,
169522,
169527,
169530,
169526,169542,169531,
169541)");
				$stmt->execute();  
        $result = $stmt->fetchAll();
        return $result;
    }
	
	
	public function updateCliente()
    {
        $Candidato = $this->getCandidato();
        $Cliente = $this->getCliente();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET cliente=:cliente WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":cliente", $Cliente, PDO::PARAM_INT);

        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
        }
        return $result;
    }
	
    public function getCandidatos_SinIMSS_Lite()
    {
        $procedure = "sp_Candidatos_SinIMSS_Aux";

        $stmt = $this->db->prepare("{CALL $procedure}");
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }
	
	
		public function getCandidatos_Subdelegacion_SinIMSS_Lite()
    {
        $stmt = $this->db->prepare("
		SELECT	cd.Candidato, cd.CURP, cd.IMSS
			FROM	rh_candidatos AS c 
			INNER JOIN	rh_Candidatos_Datos_Extra AS d
			ON c.Candidato = d.Candidato
			INNER JOIN  rh_Candidatos_Datos AS cd
			ON c.Candidato = cd.Candidato
			WHERE 
			c.Estado <> 258
			AND c.Ejecutivo <> 'miguel.casanova'
			AND c.CREADO >= '2025-10-24 00:00:00'
			AND d.Semanas_Cotizadas = 'Acudir subdelegación'");
      
      	$stmt->execute();  
        $result = $stmt->fetchAll();
        return $result;
    }
	
    public function getCandidatos_SinIMSS_Palenca_Acudir_Subdelegacion(){
        $procedure = "sp_Candidatos_SinIMSS_Palenca_Acudir_Subdelegacion";

        $stmt = $this->db->prepare("{CALL $procedure}");
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }
	
	public function getCandidatos_SinIMSS_Palenca()
    {
        $procedure = "sp_Candidatos_SinIMSS_Palenca";

        $stmt = $this->db->prepare("{CALL $procedure}");
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }
	
    public function sp_Notificaciones_ESE_247()
    {
        $procedure = "sp_Notificaciones_ESE_247";

        $stmt = $this->db->prepare("{CALL $procedure}");
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }
	
			   	public function getCandidatosSinCURPGABO()
    {
        $stmt = $this->db->prepare("SELECT	C.Candidato, 
		CD.CURP,
		CD.Nombres,	
		CD.Apellido_Paterno,
		CD.Apellido_Materno,
		c.Creado
		FROM	rh_Candidatos			AS	C
		INNER JOIN	rh_Candidatos_Datos	AS	CD	ON	C.Candidato = CD.Candidato
		WHERE	C.Creado >= '2025-10-07 18:00:00'  and cd.CURP='IACG980326HTSZDB02'
		AND		C.Servicio <> '351'
		order by c.Creado");
				$stmt->execute();  
        $result = $stmt->fetchAll();
        return $result;
    }
	
	    public function getCandidatosConSemanasPendientes()
    {
        $stmt = $this->db->prepare("
        SELECT TOP(100) *
        FROM 
            rh_candidatos r
        INNER JOIN 
            rh_candidatos_datos_extra e ON r.Candidato = e.Candidato
        INNER JOIN 
            rh_candidatos_datos f ON r.Candidato = f.Candidato
        WHERE 
            e.Semanas_Cotizadas = 'Acudir subdelegación'
            AND r.Fecha > '2025-10-05'
            AND r.Ejecutivo <> 'miguelcasanova'
    ");

        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_OBJ);

        return $result;
    }
	
    public function getCandidatosSinRFC()
    {

                $stmt = $this->db->prepare("
               select	top(5) * 
				from	RH_CANDIDATOS_DATOS r
				INNER JOIN rh_candidatos f ON r.Candidato = f.Candidato 
				WHERE	f.Fecha > '2025-10-05' 
				AND		f.Ejecutivo <> 'miguelcasanova' 
				AND		f.Servicio_Solicitado <> 350
				AND		r.RFC = ''
				AND		r.CURP <> ''
				--AND		DATEADD(HOUR, 1, f.Creado) > GETDATE()
                ");
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_OBJ);

        return $result;
    }
	
	public function Checklist_Charger()
    {
        $procedure = "sp_Checklist_Charger";

        $candidato = $this->getCandidato();
        $stmt = $this->db->prepare("{CALL $procedure(:candidato)}");
        $stmt->bindParam(":candidato", $candidato, PDO::PARAM_INT);
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }
	
	public function getCandidatesNoImss()
    {
        $stmt = $this->db->prepare("SELECT TOP 10	C.Candidato, 
			CD.CURP
	FROM	rh_Candidatos			AS	C
	INNER JOIN	rh_Candidatos_Datos	AS	CD	ON	C.Candidato = CD.Candidato
	WHERE	CD.IMSS = ''
	AND		CD.CURP <> ''
	AND		C.Creado > '2025-10-15'
	AND		DATEADD(MINUTE, 10, C.Creado) <= GETDATE()
	AND		DATEADD(HOUR, 1, C.Creado) > GETDATE()
	AND		C.Ejecutivo <> 'miguelcasanova'
	AND		C.Servicio_Solicitado NOT IN (344, 350, 357)
	AND	(	C.Estado = 250
		OR (C.Estado IN(252, 254) AND C.Servicio_Solicitado = 352 ))
	AND		C.Cliente NOT IN (0, 6, 132)");

        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_OBJ);

        return $result;
    }
	
	public function Recordatorio_Aviso_NoFirmado()
    {
        $procedure = "sp_Recordatorio_Aviso_NoFirmado";

        $stmt = $this->db->prepare("{CALL $procedure}");
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }
	

public function update_Fecha_Finalizado_ESE()
    {
        $Candidato = $this->getCandidato();
        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Fecha_Entregado_ESE=GETDATE() WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
        }else{
			 $result = false;
		}
        return $result;
    }

	public function update_Fecha_Finalizado_ESE_y_Finalizacion()
    {
        $Candidato = $this->getCandidato();
        $stmt = $this->db->prepare("UPDATE rh_Candidatos SET Fecha_Entregado_ESE=GETDATE(),Fecha_Entregado=GETDATE(),estado=252,servicio=355 WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
        }else{
			 $result = false;
		}
        return $result;
    }
	
	    public function getLicencia()
    {
        $candidato = $this->getCandidato();

        $sql = "SELECT Antiguedad_Licencia 
            FROM Validacion_Licencia_Federal 
            WHERE candidato = :candidato";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(":candidato", $candidato, PDO::PARAM_INT);
        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['Antiguedad_Licencia'] : null;
    }
	
	
	public function Acudir_Subdelegacion()
	{
    $stmt = $this->db->query("SELECT COUNT(*) 
        FROM rh_candidatos AS c
        INNER JOIN rh_Candidatos_Datos_Extra AS d ON c.Candidato = d.Candidato
        INNER JOIN rh_Candidatos_Datos AS b ON c.Candidato = b.Candidato
        WHERE 
            c.Estado <> 258
            AND c.Ejecutivo <> 'miguel.casanova'
            AND CAST(c.CREADO AS DATE) = CAST(GETDATE() AS DATE)
            AND d.Semanas_Cotizadas = 'Acudir subdelegación'
    ");
    return $stmt->fetchColumn();
	}
	
public function hay_Email_Subdelegacion()
{
    $stmt = $this->db->query("
        SELECT 1
        FROM logs.dbo.email_logs
        WHERE subject_email = 'Aviso Acudir a Delegación'
          AND CAST(created_at AS DATE) = CAST(GETDATE() AS DATE)
    ");

    return (bool) $stmt->fetch();
}
	
    	public function update_puntos()
	{
		$candidato = $this->getCandidato();

		$stmt = $this->db->prepare("
        UPDATE rh_Candidatos
        SET Fecha_Entregado_INV = DATEADD(SECOND, 1, Fecha_Entregado_INV)
        WHERE candidato = :candidato
    ");
		$stmt->bindParam(":candidato", $candidato, PDO::PARAM_INT);

		return $stmt->execute();
	}
	
	public function clearAllDemands(){
        $id = $this->getID_RAL();
		$estatus = 2;
		
		$stmt = $this->db->prepare("UPDATE Expediente_RAL SET estatus = :estatus WHERE ID_Busqueda_RAL = :id");
		$stmt->bindParam(":id", $id, PDO::PARAM_INT);
		$stmt->bindParam(":estatus", $estatus, PDO::PARAM_INT);
		$result = $stmt->execute();
		return $result;
    }
	
		    public function Imss_Faltantes()
    {
        $stmt = $this->db->query("SELECT COUNT(*) 
        FROM rh_candidatos AS c
        INNER JOIN rh_Candidatos_Datos_Extra AS d ON c.Candidato = d.Candidato
        INNER JOIN rh_Candidatos_Datos AS b ON c.Candidato = b.Candidato
        WHERE 
            c.Estado <> 258
            AND c.Ejecutivo <> 'miguel.casanova'
			AND c.CREADO >= CAST(GETDATE() AS DATE)
			AND c.CREADO < DATEADD(DAY, 1, CAST(GETDATE() AS DATE))
            AND d.imss = 'false'
    ");
        return $stmt->fetchColumn();
    }
	    public function hay_Email_IMSS()
    {
        $stmt = $this->db->query("
        SELECT 1
        FROM logs.dbo.email_logs
        WHERE subject_email = 'Aviso Candidatos sin IMSS'
          AND CAST(created_at AS DATE) = CAST(GETDATE() AS DATE)
    ");

        return (bool) $stmt->fetch();
    }
	
				   public function getDatosEntrevistador()
    {
        $candidato = $this->getCandidato();

        $stmt = $this->db->prepare("SELECT
                                        C.Entrevistador,
                                        U.phone
                                    FROM rh_Candidatos C
                                    INNER JOIN reclutamiento.dbo.users U ON C.Entrevistador=U.username
                                    WHERE C.Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $candidato, PDO::PARAM_INT);
        $stmt->execute();

        $fetch = $stmt->fetch(PDO::FETCH_ASSOC);
        return $fetch;
    }
	
}

<?php

class CandidatosDatos{
    private $fecha_solicitud;
    private $fecha_entregado;

    //rh_Candidatos_Datos
    private $Cliente;
    private $Candidato;
    private $Nombres;
    private $Apellido_Paterno;
    private $Apellido_Materno;
    private $Nacimiento;
    private $Lugar_Nacimiento;
    private $Sexo;
    private $Fecha_Matrimonio;
    private $Nacionalidad;
    private $Estado_Civil;
    private $Hijos;
    private $Vive_con;
    private $Telefono_fijo;
    private $Correos;
    private $Celular;
    private $Otro_Contacto;
    private $Desplazamiento;
    private $Actividad_Adicional;
    private $Continuar_estudios;
    private $Cual_Estudio;
    private $Sindicato;
    private $Cual_Sindicato;
    private $Aspiracion;
    private $Espera_Empresa;
    private $Como_entro;
    private $Accidente;
    private $Demanda_Laboral;
    private $Religion;
    private $Pasatiempos;
    private $Afiliacion_politica;
    private $Afiliacion_Club;
	private $CURP;
	private $IMSS;
	private $RFC;
	private $Domicilio;
	private $Comentario_Demanda;
	private $Tiempo;
    private $Cual_Actividad;
    private $Comentario_Contacto;
    private $Edad;
    private $Linkedin;
    private $Facebook;
    private $Numero_Licencia;
	private $Aprobacion;
	private $Fecha_Aprobacion;
	private $Usuario_Cliente;
	private $Usuario_Comentario;
	private $semanasIMMSI_SSSTE;
	private $db;
	private $zona_horaria;
	private $Fecha_BC;
	private $Folio_BC;
	
	private $lada;
		//¿¿
	private $Promedio_Academico;
	//¿¿
	
    private $numero_cohabitantes;
    private $numero_economia;
    private $estudio_finalizado;
	private $Estado_Residencia;





    public function __construct() {
        $this->db = Connection::connectSA();
    }

    public function getFecha_solicitud(){
		return $this->fecha_solicitud;
	}

	public function setFecha_solicitud($fecha_solicitud){
		$this->fecha_solicitud = $fecha_solicitud;
	}

	public function getFecha_entregado(){
		return $this->fecha_entregado;
	}

	public function setFecha_entregado($fecha_entregado){
		$this->fecha_entregado = $fecha_entregado;
	}

    public function getCliente(){
		return $this->Cliente;
	}

	public function setCliente($Cliente){
		$this->Cliente = $Cliente;
	}

	public function getCandidato(){
		return $this->Candidato;
	}

	public function setCandidato($Candidato){
		$this->Candidato = $Candidato;
	}

	public function getNombres(){
		return $this->Nombres;
	}

	public function setNombres($Nombres){
		$this->Nombres = $Nombres;
	}

	public function getApellido_Paterno(){
		return $this->Apellido_Paterno;
	}

	public function setApellido_Paterno($Apellido_Paterno){
		$this->Apellido_Paterno = $Apellido_Paterno;
	}

	public function getApellido_Materno(){
		return $this->Apellido_Materno;
	}

	public function setApellido_Materno($Apellido_Materno){
		$this->Apellido_Materno = $Apellido_Materno;
	}

	public function getNacimiento(){
		return $this->Nacimiento;
	}

	public function setNacimiento($Nacimiento){
		$this->Nacimiento = $Nacimiento;
	}

	public function getLugar_Nacimiento(){
		return $this->Lugar_Nacimiento;
	}

	public function setLugar_Nacimiento($Lugar_Nacimiento){
		$this->Lugar_Nacimiento = $Lugar_Nacimiento;
	}

	public function getSexo(){
		return $this->Sexo;
	}

	public function setSexo($Sexo){
		$this->Sexo = $Sexo;
	}

	public function getFecha_Matrimonio(){
		return $this->Fecha_Matrimonio;
	}

	public function setFecha_Matrimonio($Fecha_Matrimonio){
		$this->Fecha_Matrimonio = $Fecha_Matrimonio;
	}

	public function getNacionalidad(){
		return $this->Nacionalidad;
	}

	public function setNacionalidad($Nacionalidad){
		$this->Nacionalidad = $Nacionalidad;
	}

	public function getEstado_Civil(){
		return $this->Estado_Civil;
	}

	public function setEstado_Civil($Estado_Civil){
		$this->Estado_Civil = $Estado_Civil;
	}

	public function getHijos(){
		return $this->Hijos;
	}

	public function setHijos($Hijos){
		$this->Hijos = $Hijos;
	}

	public function getVive_con(){
		return $this->Vive_con;
	}

	public function setVive_con($Vive_con){
		$this->Vive_con = $Vive_con;
	}

	public function getTelefono_fijo(){
		return $this->Telefono_fijo;
	}

	public function setTelefono_fijo($Telefono_fijo){
		$this->Telefono_fijo = $Telefono_fijo;
	}

	public function getCorreos(){
		return $this->Correos;
	}

	public function setCorreos($Correos){
		$this->Correos = $Correos;
	}

	public function getCelular(){
		return $this->Celular;
	}

	public function setCelular($Celular){
		$this->Celular = $Celular;
	}

	public function getOtro_Contacto(){
		return $this->Otro_Contacto;
	}

	public function setOtro_Contacto($Otro_Contacto){
		$this->Otro_Contacto = $Otro_Contacto;
	}

	public function getDesplazamiento(){
		return $this->Desplazamiento;
	}

	public function setDesplazamiento($Desplazamiento){
		$this->Desplazamiento = $Desplazamiento;
	}

	public function getActividad_Adicional(){
		return $this->Actividad_Adicional;
	}

	public function setActividad_Adicional($Actividad_Adicional){
		$this->Actividad_Adicional = $Actividad_Adicional;
	}

	public function getContinuar_estudios(){
		return $this->Continuar_estudios;
	}

	public function setContinuar_estudios($Continuar_estudios){
		$this->Continuar_estudios = $Continuar_estudios;
	}

	public function getCual_Estudio(){
		return $this->Cual_Estudio;
	}

	public function setCual_Estudio($Cual_Estudio){
		$this->Cual_Estudio = $Cual_Estudio;
	}

	public function getSindicato(){
		return $this->Sindicato;
	}

	public function setSindicato($Sindicato){
		$this->Sindicato = $Sindicato;
	}

	public function getCual_Sindicato(){
		return $this->Cual_Sindicato;
	}

	public function setCual_Sindicato($Cual_Sindicato){
		$this->Cual_Sindicato = $Cual_Sindicato;
	}

	public function getAspiracion(){
		return $this->Aspiracion;
	}

	public function setAspiracion($Aspiracion){
		$this->Aspiracion = $Aspiracion;
	}

	public function getEspera_Empresa(){
		return $this->Espera_Empresa;
	}

	public function setEspera_Empresa($Espera_Empresa){
		$this->Espera_Empresa = $Espera_Empresa;
	}

	public function getComo_entro(){
		return $this->Como_entro;
	}

	public function setComo_entro($Como_entro){
		$this->Como_entro = $Como_entro;
	}

	public function getAccidente(){
		return $this->Accidente;
	}

	public function setAccidente($Accidente){
		$this->Accidente = $Accidente;
	}

	public function getDemanda_Laboral(){
		return $this->Demanda_Laboral;
	}

	public function setDemanda_Laboral($Demanda_Laboral){
		$this->Demanda_Laboral = $Demanda_Laboral;
	}

	public function getReligion(){
		return $this->Religion;
	}

	public function setReligion($Religion){
		$this->Religion = $Religion;
	}

	public function getPasatiempos(){
		return $this->Pasatiempos;
	}

	public function setPasatiempos($Pasatiempos){
		$this->Pasatiempos = $Pasatiempos;
	}

	public function getAfiliacion_politica(){
		return $this->Afiliacion_politica;
	}

	public function setAfiliacion_politica($Afiliacion_politica){
		$this->Afiliacion_politica = $Afiliacion_politica;
	}

	public function getAfiliacion_Club(){
		return $this->Afiliacion_Club;
	}

	public function setAfiliacion_Club($Afiliacion_Club){
		$this->Afiliacion_Club = $Afiliacion_Club;
	}

	public function getCURP(){
		return $this->CURP;
	}

	public function setCURP($CURP){
		$this->CURP = $CURP;
	}

	public function getIMSS(){
		return $this->IMSS;
	}

	public function setIMSS($IMSS){
		$this->IMSS = $IMSS;
	}

	public function getRFC(){
		return $this->RFC;
	}

	public function setRFC($RFC){
		$this->RFC = $RFC;
	}

	public function getDomicilio(){
		return $this->Domicilio;
	}

	public function setDomicilio($Domicilio){
		$this->Domicilio = $Domicilio;
	}

	public function getComentario_Demanda(){
		return $this->Comentario_Demanda;
	}

	public function setComentario_Demanda($Comentario_Demanda){
		$this->Comentario_Demanda = $Comentario_Demanda;
	}

	public function getTiempo(){
		return $this->Tiempo;
	}

	public function setTiempo($Tiempo){
		$this->Tiempo = $Tiempo;
	}

	public function getCual_Actividad(){
		return $this->Cual_Actividad;
	}

	public function setCual_Actividad($Cual_Actividad){
		$this->Cual_Actividad = $Cual_Actividad;
	}

	public function getComentario_Contacto(){
		return $this->Comentario_Contacto;
	}

	public function setComentario_Contacto($Comentario_Contacto){
		$this->Comentario_Contacto = $Comentario_Contacto;
	}

	public function getEdad(){
		return $this->Edad;
	}

	public function setEdad($Edad){
		$this->Edad = $Edad;
	}

	public function getLinkedin(){
		return $this->Linkedin;
	}

	public function setLinkedin($Linkedin){
		$this->Linkedin = $Linkedin;
	}

	public function getFacebook(){
		return $this->Facebook;
	}

	public function setFacebook($Facebook){
		$this->Facebook = $Facebook;
	}

	public function getNumero_Licencia(){
		return $this->Numero_Licencia;
	}

	public function setNumero_Licencia($Numero_Licencia){
		$this->Numero_Licencia = $Numero_Licencia;
	}

	public function getAprobacion()
	{
		return $this->Aprobacion;
	}

	public function setAprobacion($Aprobacion)
	{
		$this->Aprobacion = $Aprobacion;
	}

	public function getFecha_Aprobacion()
	{
		return $this->Fecha_Aprobacion;
	}

	public function setFecha_Aprobacion($Fecha_Aprobacion)
	{
		$this->Fecha_Aprobacion = $Fecha_Aprobacion;
	}

	public function getUsuario_Cliente()
	{
		return $this->Usuario_Cliente;
	}

	public function setUsuario_Cliente($Usuario_Cliente)
	{
		$this->Usuario_Cliente = $Usuario_Cliente;
	}
	public function getUsuario_Comentario(){
		return $this->Usuario_Comentario;
	}

	public function setUsuario_Comentario($Usuario_Comentario){
		$this->Usuario_Comentario = $Usuario_Comentario;
	}
	
	public function getSemanasIMMSI_SSSTE(){
		return $this->semanasIMMSI_SSSTE;
	}

	public function setSemanasIMMSI_SSSTE($semanasIMMSI_SSSTE){
		$this->semanasIMMSI_SSSTE = $semanasIMMSI_SSSTE;
	}
	
	public function setZona_horaria($zona_horaria)
	{
		$this->zona_horaria = $zona_horaria;
	}

	public function getZona_horaria()
	{
		return $this->zona_horaria;
	}

	public function getFecha_BC(){
		return $this->Fecha_BC;
	}

	public function setFecha_BC($Fecha_BC){
		$this->Fecha_BC = $Fecha_BC;
	}

	public function getFolio_BC(){
		return $this->Folio_BC;
	}

	public function setFolio_BC($Folio_BC){
		$this->Folio_BC = $Folio_BC;
	}
	
	public function getLada(){
		return $this->lada;
	}

	public function setLada($lada){
		$this->lada = $lada;
	}
	
	
    	public function getNumero_cohabitantes(){
		return $this->numero_cohabitantes;
	}

	public function setNumero_cohabitantes($numero_cohabitantes){
		$this->numero_cohabitantes = $numero_cohabitantes;
	}

	public function getNumero_economia(){
		return $this->numero_economia;
	}

	public function setNumero_economia($numero_economia){
		$this->numero_economia = $numero_economia;
	}

    	public function getEstudio_finalizado(){
		return $this->estudio_finalizado;
	}

	public function setEstudio_finalizado($estudio_finalizado){
		$this->estudio_finalizado = $estudio_finalizado;
	}

	
		//¿¿
	public function getPromedioAcademico()
	{
		return $this->Promedio_Academico;
	}

	public function setPromedioAcademico($Promedio_Academico)
	{
		$this->Promedio_Academico = $Promedio_Academico;
	}
	
		public function getEstado_Residencia(){
		return $this->Estado_Residencia;
	}

	public function setEstado_Residencia($Estado_Residencia){
		$this->Estado_Residencia = $Estado_Residencia;
	}

	//¿¿
	
    public function getServiciosDeHoy(){
        $stmt = $this->db->prepare("SELECT Folio=RC.Candidato
        ,[Solicitud]=RC.Fecha
        ,Estado =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Estado))
        ,Cliente= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT UPPER(AE.Nombre_Cliente) FROM [rh_Ventas_Alta] AE WHERE AE.Cliente=RC.Cliente) END
        ,Fase = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
        ,Nombre=UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno)
        ,[Aplicacion] = RC.Fecha_Aplicacion
        ,[Entrega]=RC.Fecha_Entregado
        ,[Ejecutivo] = UPPER(RC.Ejecutivo)
        ,[Fecha] = RC.Fecha
        ,[Centro_C] = (SELECT Centro_Costos FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente)
        ,[Puesto] = RC.Puesto
        ,[Empresa] = (SELECT Nombre_Empresa FROM rh_Ventas_Empresas WHERE Empresa=(SELECT Empresa FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente))  
        ,[Repetidos] = (SELECT COUNT(rh_Candidatos_Datos.Candidato) FROM rh_Candidatos_Datos left join rh_Candidatos on rh_Candidatos_Datos.Candidato = rh_Candidatos.Candidato WHERE rh_Candidatos_Datos.Nombres=CD.Nombres and rh_Candidatos_Datos.Apellido_Paterno=CD.Apellido_Paterno and rh_Candidatos_Datos.Apellido_Materno=CD.Apellido_Materno and rh_Candidatos.Ejecutivo<>'MIGUELCASANOVA')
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
    FROM rh_Candidatos RC
        INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato LEFT JOIN [rh_Candidatos_Facturas] RF ON RC.Factura=rf.Folio_Factura
         WHERE rc.Ejecutivo<>'miguelcasanova' and RC.Cliente<>0 and RC.Estado<>257 and RC.Estado<>258 and Fecha >=CONVERT (date, GETDATE())
        ORDER BY RC.Estado DESC, Folio DESC");
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getServiciosPorRangoDeFecha(){
        $date1 = $this->getFecha_solicitud();
        $date2 = $this->getFecha_entregado();

        $stmt = $this->db->prepare("SELECT Folio=RC.Candidato
        ,[Solicitud]=RC.Fecha
        ,Estado =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Estado))
        ,Cliente= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT UPPER(AE.Nombre_Cliente) FROM [rh_Ventas_Alta] AE WHERE AE.Cliente=RC.Cliente) END
        ,Fase = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
        ,Nombre=UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno)
        ,[Aplicacion] = RC.Fecha_Aplicacion
        ,[Entrega]=RC.Fecha_Entregado
        ,[Ejecutivo] = UPPER(RC.Ejecutivo)
        ,[Fecha] = RC.Fecha
        ,[Centro_C] = (SELECT Centro_Costos FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente)
        ,[Puesto] = RC.Puesto
        ,[Empresa] = (SELECT Nombre_Empresa FROM rh_Ventas_Empresas WHERE Empresa=(SELECT Empresa FROM rh_Ventas_Alta WHERE Cliente=RC.Cliente))  
        ,[Repetidos] = (SELECT COUNT(rh_Candidatos_Datos.Candidato) FROM rh_Candidatos_Datos left join rh_Candidatos on rh_Candidatos_Datos.Candidato = rh_Candidatos.Candidato WHERE rh_Candidatos_Datos.Nombres=CD.Nombres and rh_Candidatos_Datos.Apellido_Paterno=CD.Apellido_Paterno and rh_Candidatos_Datos.Apellido_Materno=CD.Apellido_Materno and rh_Candidatos.Ejecutivo<>'MIGUELCASANOVA')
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
    FROM rh_Candidatos RC
        INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato LEFT JOIN [rh_Candidatos_Facturas] RF ON RC.Factura=rf.Folio_Factura
         WHERE rc.Ejecutivo<>'miguelcasanova' and RC.Cliente<>0 and RC.Estado<>257 and RC.Estado<>258 AND CONVERT(DATE,Fecha) BETWEEN :date1 AND :date2
        ORDER BY RC.Estado DESC, Folio DESC");
        $stmt->bindParam(":date1", $date1, PDO::PARAM_STR);
        $stmt->bindParam(":date2", $date2, PDO::PARAM_STR);
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }

    public function getAll(){
        $stmt = $this->db->prepare("SELECT Folio=RC.Candidato
        ,[Solicitud]=RC.Fecha
        ,Estado =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Estado))
        ,Cliente= CASE WHEN RC.Cliente=0 THEN (SELECT AE.Alias FROM [adm_Empresas] AE WHERE AE.Empresa=RC.Empresa) ELSE (SELECT AE.Nombre_Cliente FROM [rh_Ventas_Alta] AE WHERE AE.Cliente=RC.Cliente) END
        ,Fase = CASE WHEN RC.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=RC.Servicio)ELSE' -sin asignar-'END
        ,Nombre_Candidato=TRANSLATE(UPPER(CD.Nombres +' '+ cd.Apellido_Paterno +' '+ cd.Apellido_Materno), 'ÁÉÍÓÚÑ', 'AEIOUN')
        ,[Aplicacion] = RC.Fecha_Aplicacion
        ,[Fecha_Entregado]=RC.Fecha_Entregado
        ,[Ejecutivo] = UPPER(RC.Ejecutivo)
        ,[HO] = RC.Gestor
        ,[Tiempo] = CASE WHEN RC.Fecha_Entregado IS NULL THEN CONCAT(dbo.count_days(RC.Fecha, GETDATE()),'d ', (DATEDIFF(MINUTE, RC.Fecha, GETDATE()))%1440/60, 'h ') ELSE CONCAT(dbo.count_days(RC.Fecha, RC.Fecha_Entregado),'d ', (DATEDIFF(MINUTE, RC.Fecha, RC.Fecha_Entregado))%1440/60, 'h ') END
        ,[Viatico] = RC.Viatico
        ,[Solicitud_De] = RC.Solicitud_De
        ,[Progreso] = (SELECT (Datos_Generales+Datos_Adicionales+Documentos+salud+Sociales+Ubicacion+Estructura+Ref_Vecinal+Obs_Generales) as Total from Progreso_Gestor WHERE Candidato=RC.Candidato)
        ,[Servicio_Solicitado] =UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= RC.Servicio_Solicitado))
        ,[Repetidos] = (SELECT COUNT(rh_Candidatos_Datos.Candidato) FROM rh_Candidatos_Datos left join rh_Candidatos on rh_Candidatos_Datos.Candidato = rh_Candidatos.Candidato WHERE rh_Candidatos_Datos.Nombres=CD.Nombres and rh_Candidatos_Datos.Apellido_Paterno=CD.Apellido_Paterno and rh_Candidatos_Datos.Apellido_Materno=CD.Apellido_Materno and rh_Candidatos.Ejecutivo<>'MIGUELCASANOVA')
    FROM rh_Candidatos AS RC
        INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato 
         WHERE rc.Ejecutivo<>'miguelcasanova'
        ORDER BY Fecha DESC");
        $stmt->execute();
        $servicios = $stmt->fetchAll();
        return $servicios;
    }
	
	public function resendWhatsApp()
	{
		$result = false;

		$Candidato = $this->getCandidato();

		$stmt = $this->db->prepare("UPDATE rh_Candidatos SET ID_Document=NULL, Fecha_Aviso_Firmado=NULL WHERE Candidato=:Candidato");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}


    public function getOne(){
		
        $Candidato=$this->getCandidato();
     /*   $stmt = $this->db->prepare(
            "SELECT CD.*, 
				C.*, 
				hora_candidato= CASE WHEN CD.zona_horaria='UTC-5' THEN DATEADD(HOUR,1,C.Fecha_Aplicacion) 
                WHEN CD.zona_horaria='UTC-7' THEN DATEADD(HOUR,-1,C.Fecha_Aplicacion) ELSE  C.Fecha_Aplicacion END,
				V.Nombre_Cliente,
				V.Nombre_Cliente,
				CD.CURP,
				CD.RFC,
				--F.NSS AS IMSS,
				CD.IMSS,
				[ID_Empresa] = (SELECT Empresa FROM rh_Ventas_Empresas WHERE Empresa=(SELECT Empresa FROM rh_Ventas_Alta WHERE Cliente=C.Cliente)),
				[Empresa] = (SELECT Nombre_Empresa FROM rh_Ventas_Empresas WHERE Empresa=(SELECT Empresa FROM rh_Ventas_Alta WHERE Cliente=C.Cliente)),
				[Especificaciones] = (SELECT Especificaciones  FROM rh_Ventas_Empresas WHERE Empresa=(SELECT Empresa FROM rh_Ventas_Alta WHERE Cliente=C.Cliente)),
				[Nuevo_Procedimiento] = (SELECT Nuevo_Procedimiento FROM rh_Ventas_Empresas WHERE Empresa=(SELECT Empresa FROM rh_Ventas_Alta WHERE Cliente=C.Cliente)),
				[Servicio_Solicitado] = (SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=C.Servicio_Solicitado),
				[Quien_Solicita] = p.Nombre,
				vc.Correo AS Correo_Cliente,
				vc.Telefono AS Telefono_Cliente,
				vc.Extension AS Extension_Cliente,
				vc.Celular AS Celular_Cliente,
				Fase = CASE WHEN C.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=C.Servicio)ELSE' -sin asignar-'END,
				Estatus = UPPER((SELECT ES.Descripcion FROM sys_Campos ES WHERE ES.Campo= C.Estado)),
				CONCAT(cu.first_name, ' ', cu.last_name) AS Analista, 
				CONCAT(lo.first_name, ' ', lo.last_name) AS Verificador,
				cu.email AS Correo_Analista,
				lo.email AS Correo_Verificador,
				C.Nombre_Cliente AS Solicita,
				C.ID_Document,
				C.ID_BC,
				CD.Fecha_BC,
				CD.Folio_BC,
				e.Descripcion AS EstadoMX,
				u.Estado AS id_Estado,
				V.Tiene_IL,
				V.Tiene_ESE,
				V.Tiene_SOI,
				V.Tiene_SMART,
				V.Tiene_VISITA,
				V.Tiene_ACTUALIZAR,
				V.Tiene_buro,
				isnull(v.Tiene_ISELA, 0) as Tiene_ISELA,
				uc.id AS id_user_Cliente,
				CASE 
					WHEN CONVERT(date, C.creado) >= CONVERT(date, '2024-02-16') THEN 
						CASE 
							WHEN C.replicado = 2 AND C.replicado is not null THEN 'false' 
							ELSE 'true' 
						END
					ELSE 'false'
				END as banderaFecha,
				CASE WHEN CONVERT(date, C.creado) >= CONVERT(date, '2024-05-17') THEN  'true' ELSE 'false' END as banderaFecha2,
				[Especificacion_cliente]=v.Comentario,
				doc.signed_file AS URLAviso,
				bc.signed_file AS URLBC,
				CASE WHEN CONVERT(date, C.Fecha) >= CONVERT(date, '2024-07-09') THEN  'true' ELSE 'false' END as banderaArraigo,
				(SELECT CONCAT(us.first_name, ' ', us.last_name) FROM reclutamiento.dbo.users AS us WHERE us.username=C.Usuario_Finalizo_ESE) AS Usuario_Final_ESE,
				(SELECT CONCAT(us.first_name, ' ', us.last_name) FROM reclutamiento.dbo.users AS us WHERE us.username=C.Usuario_Finalizo_INV) AS Usuario_Final_INV
			FROM rh_Candidatos_Datos CD 
				INNER JOIN rh_Candidatos C 
					ON CD.Candidato=C.Candidato 
				LEFT JOIN rh_Candidatos_Folio_Documentos F
					ON CD.Candidato=F.Candidato
				LEFT JOIN rh_Ventas_Alta V 
					ON C.Cliente=V.Cliente 
				LEFT JOIN reclutamiento.dbo.users cu 
					ON cu.username=C.Ejecutivo 
				LEFT JOIN reclutamiento.dbo.users lo 
					ON lo.username=C.Gestor 
				LEFT JOIN rh_Candidatos_Ubicacion u 
					ON C.Candidato=u.Candidato
				LEFT JOIN General_Estados e 
					ON u.Estado=e.Estado
				LEFT JOIN rh_Candidatos_Personas_Solicitan p
					ON C.Nombre_Cliente=p.ID
				LEFT JOIN rh_Ventas_Alta_Contactos vc
					ON p.Usuario=vc.Usuario
				LEFT JOIN reclutamiento.dbo.users uc
					ON vc.Usuario=uc.username
				LEFT JOIN reclutamiento.dbo.documents doc
					ON c.ID_Document=doc.id
				LEFT JOIN reclutamiento.dbo.documents bc
					ON c.ID_BC=bc.id
			WHERE C.Candidato=:Candidato"
        );*/
		$procedure = "sp_getOne_CandidatosDatos";

        $stmt = $this->db->prepare("{CALL $procedure(:Candidato)}");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch;
    }


	
	
	public function create(){
		$result = false;

		$Candidato = $this->getCandidato();
        $Nombres = $this->getNombres();
        $Apellido_Paterno = $this->getApellido_Paterno();
        $Apellido_Materno = $this->getApellido_Materno();
        $Nacimiento = $this->getNacimiento();
		$Lugar_Nacimiento = $this->getLugar_Nacimiento();
        $Sexo = $this->getSexo();
        $Estado_Civil = $this->getEstado_Civil();
        $Fecha_Matrimonio = $this->getFecha_Matrimonio();
        $Hijos = $this->getHijos();
        $Vive_con = $this->getVive_con();
        $Telefono_fijo = $this->getTelefono_fijo();
		$Celular = $this->getCelular();
		$Otro_Contacto = $this->getOtro_Contacto();
		$Correos = $this->getCorreos();
		$CURP = $this->getCURP();
		$IMSS = $this->getIMSS();
		$lada = $this->getLada();
		$Estado_Residencia = $this->getEstado_Residencia();


        $stmt = $this->db->prepare("INSERT INTO rh_Candidatos_Datos(Candidato, Nombres, Apellido_Paterno, Apellido_Materno, Nacimiento, Lugar_Nacimiento, Sexo, Estado_Civil, Fecha_Matrimonio, Hijos, Vive_con, Telefono_fijo, Celular, Otro_Contacto, Correos, CURP, IMSS,lada, Estado_Residencia) VALUES (:Candidato, :Nombres, :Apellido_Paterno, :Apellido_Materno, :Nacimiento, :Lugar_Nacimiento, :Sexo, :Estado_Civil, :Fecha_Matrimonio, :Hijos, :Vive_con, :Telefono_fijo, :Celular, :Otro_Contacto, :Correos, :CURP, :IMSS,:lada,:Estado_Residencia)");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Nombres", $Nombres, PDO::PARAM_STR);
        $stmt->bindParam(":Apellido_Paterno", $Apellido_Paterno, PDO::PARAM_STR);
        $stmt->bindParam(":Apellido_Materno", $Apellido_Materno, PDO::PARAM_STR);
        $stmt->bindParam(":Nacimiento", $Nacimiento, PDO::PARAM_STR);
		$stmt->bindParam(":Lugar_Nacimiento", $Lugar_Nacimiento, PDO::PARAM_STR);
        $stmt->bindParam(":Sexo", $Sexo, PDO::PARAM_INT);
        $stmt->bindParam(":Estado_Civil", $Estado_Civil, PDO::PARAM_INT);
        $stmt->bindParam(":Fecha_Matrimonio", $Fecha_Matrimonio, PDO::PARAM_INT);
        $stmt->bindParam(":Hijos", $Hijos, PDO::PARAM_INT);
        $stmt->bindParam(":Vive_con", $Vive_con, PDO::PARAM_STR);
        $stmt->bindParam(":Telefono_fijo", $Telefono_fijo, PDO::PARAM_STR);
        $stmt->bindParam(":Celular", $Celular, PDO::PARAM_STR);
        $stmt->bindParam(":Otro_Contacto", $Otro_Contacto, PDO::PARAM_STR);
        $stmt->bindParam(":Correos", $Correos, PDO::PARAM_STR);
		$stmt->bindParam(":CURP", $CURP, PDO::PARAM_STR);
		$stmt->bindParam(":IMSS", $IMSS, PDO::PARAM_STR);
		$stmt->bindParam(":lada", $lada, PDO::PARAM_STR);
		$stmt->bindParam(":Estado_Residencia", $Estado_Residencia, PDO::PARAM_STR);


        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
            $this->setCandidato($Candidato);
        }
        return $result;
    }   

	public function updateContacto(){
        $result = false;

		$Candidato = $this->getCandidato();
        $Telefono_fijo = $this->getTelefono_fijo();
        $Celular = $this->getCelular();
        $Otro_Contacto = $this->getOtro_Contacto();
		$Correos = $this->getCorreos();
		$Facebook = $this->getFacebook();
		$Linkedin = $this->getLinkedin();
		$Domicilio = $this->getDomicilio();
		$lada = $this->getLada();

		

        $stmt = $this->db->prepare("UPDATE rh_Candidatos_Datos SET Telefono_fijo=:Telefono_fijo, Celular=:Celular, Otro_Contacto=:Otro_Contacto, Correos=:Correos, Facebook=:Facebook, Linkedin=:Linkedin, Domicilio=:Domicilio, lada=:lada WHERE Candidato=:Candidato");
        $stmt->bindParam(":Telefono_fijo", $Telefono_fijo, PDO::PARAM_STR);
        $stmt->bindParam(":Celular", $Celular, PDO::PARAM_STR);
		$stmt->bindParam(":Otro_Contacto", $Otro_Contacto, PDO::PARAM_STR);
		$stmt->bindParam(":Correos", $Correos, PDO::PARAM_STR);
		$stmt->bindParam(":Facebook", $Facebook, PDO::PARAM_STR);
		$stmt->bindParam(":Linkedin", $Linkedin, PDO::PARAM_STR);
		$stmt->bindParam(":Domicilio", $Domicilio, PDO::PARAM_STR);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":lada", $lada, PDO::PARAM_STR);


        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }

	public function updateDatosPersonales(){
        $result = false;

		$Candidato = $this->getCandidato();
        $Nacimiento = $this->getNacimiento();
		$Edad = $this->getEdad();
		$Sexo = $this->getSexo();
		$Lugar_Nacimiento = $this->getLugar_Nacimiento();
		$Estado_Civil = $this->getEstado_Civil();
		$Fecha_Matrimonio = $this->getFecha_Matrimonio();
		$Hijos = $this->getHijos();
		$Nacionalidad = $this->getNacionalidad();
		$Vive_con = $this->getVive_con();
		$CURP = $this->getCURP();
		$IMSS = $this->getIMSS();
		$RFC = $this->getRFC();
		$Numero_Licencia = $this->getNumero_Licencia();
		//¿¿
		$Promedio_Academico = $this->getPromedioAcademico();
		$stmt = $this->db->prepare("UPDATE rh_Candidatos_Datos SET Promedio_Academico=:Promedio_Academico, Nacimiento=:Nacimiento, Edad=:Edad, Sexo=:Sexo, Lugar_Nacimiento=:Lugar_Nacimiento, Estado_Civil=:Estado_Civil, Fecha_Matrimonio=:Fecha_Matrimonio, Hijos=:Hijos, Nacionalidad=:Nacionalidad, Vive_con=:Vive_con, CURP=:CURP, IMSS=:IMSS, RFC=:RFC,Numero_Licencia=:Numero_Licencia WHERE Candidato=:Candidato");
		//¿¿
        $stmt->bindParam(":Nacimiento", $Nacimiento, PDO::PARAM_STR);
		$stmt->bindParam(":Edad", $Edad, PDO::PARAM_INT);
		$stmt->bindParam(":Sexo", $Sexo, PDO::PARAM_INT);
		$stmt->bindParam(":Lugar_Nacimiento", $Lugar_Nacimiento, PDO::PARAM_STR);
		$stmt->bindParam(":Estado_Civil", $Estado_Civil, PDO::PARAM_INT);
		$stmt->bindParam(":Fecha_Matrimonio", $Fecha_Matrimonio, PDO::PARAM_STR);
		$stmt->bindParam(":Hijos", $Hijos, PDO::PARAM_INT);
		$stmt->bindParam(":Nacionalidad", $Nacionalidad, PDO::PARAM_STR);
		$stmt->bindParam(":Vive_con", $Vive_con, PDO::PARAM_STR);
		$stmt->bindParam(":CURP", $CURP, PDO::PARAM_STR);
		$stmt->bindParam(":IMSS", $IMSS, PDO::PARAM_STR);
		$stmt->bindParam(":RFC", $RFC, PDO::PARAM_STR);
		$stmt->bindParam(":Numero_Licencia", $Numero_Licencia, PDO::PARAM_STR);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		//¿¿
		$stmt->bindParam(":Promedio_Academico", $Promedio_Academico, PDO::PARAM_INT);
		//¿¿

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }

	public function updateName(){
        $result = false;

		$Candidato = $this->getCandidato();
        $Nombres = $this->getNombres();
        $Apellido_Paterno = $this->getApellido_Paterno();
        $Apellido_Materno = $this->getApellido_Materno();
		
        $stmt = $this->db->prepare("UPDATE rh_Candidatos_Datos SET Nombres=:Nombres, Apellido_Paterno=:Apellido_Paterno, Apellido_Materno=:Apellido_Materno WHERE Candidato=:Candidato");
        $stmt->bindParam(":Nombres", $Nombres, PDO::PARAM_STR);
        $stmt->bindParam(":Apellido_Paterno", $Apellido_Paterno, PDO::PARAM_STR);
		$stmt->bindParam(":Apellido_Materno", $Apellido_Materno, PDO::PARAM_STR);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }

	public function updateNameData(){
        $result = false;
		$Candidato = $this->getCandidato();
        $Nombres = $this->getNombres();
        $Apellido_Paterno = $this->getApellido_Paterno();
        $Apellido_Materno = $this->getApellido_Materno();
		$RFC=$this->getRFC();
		$CURP=$this->getCURP();
		$IMSS=$this->getIMSS();
		
        $stmt = $this->db->prepare("UPDATE rh_Candidatos_Datos SET Nombres=:Nombres, Apellido_Paterno=:Apellido_Paterno, Apellido_Materno=:Apellido_Materno,RFC=:RFC,CURP=:CURP,IMSS=:IMSS WHERE Candidato=:Candidato");
        $stmt->bindParam(":Nombres", $Nombres, PDO::PARAM_STR);
        $stmt->bindParam(":Apellido_Paterno", $Apellido_Paterno, PDO::PARAM_STR);
		$stmt->bindParam(":Apellido_Materno", $Apellido_Materno, PDO::PARAM_STR);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":RFC", $RFC, PDO::PARAM_INT);
		$stmt->bindParam(":CURP", $CURP, PDO::PARAM_INT);
		$stmt->bindParam(":IMSS", $IMSS, PDO::PARAM_INT);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }
	
	public function getOneCurp(){
        $result = false;
		$CURP=$this->getCURP();
        $stmt = $this->db->prepare("SELECT Candidato,Nombres,Apellido_Paterno,Apellido_Materno FROM rh_Candidatos_Datos WHERE CURP=:CURP");
        $stmt->bindParam(":CURP", $CURP, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();

        return $fetch;
    }

	public function getOneCurpForDuplicate(){
        $result = false;
		$CURP=$this->getCURP();
        $stmt = $this->db->prepare("SELECT 	TOP(1) d.Candidato, Nombres,Apellido_Paterno, Apellido_Materno 
									FROM 	rh_Candidatos_Datos d INNER JOIN rh_Candidatos c ON d.Candidato=c.Candidato 
									WHERE 	(Estado=252 OR Estado=254) 
									AND 	Servicio in ('230', '231', '299', '300', '324', '351', '354', '355', '356')
									AND 	CURP = :CURP");
        $stmt->bindParam(":CURP", $CURP, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();

        return $fetch;
    }
	
	public function getCandidatosPorCURPoIMSS(){
		$CURP = $this->getCURP();
		$IMSS = $this->getIMSS();
		$Candidato = $this->getCandidato();
        $stmt = $this->db->prepare("SELECT c.Candidato, Nombres, Apellido_Paterno, Apellido_Materno, Fecha, IMSS, v.Nombre_Cliente, Servicio, Fase = CASE WHEN C.Servicio>0 THEN(SELECT UPPER(TS.Descripcion) FROM sys_Campos TS WHERE TS.Campo=C.Servicio)ELSE' -sin asignar-' END FROM rh_Candidatos_Datos d INNER JOIN rh_Candidatos c ON d.Candidato=c.Candidato INNER JOIN rh_Ventas_Alta v ON c.Cliente=v.Cliente WHERE ((CURP=:CURP AND CURP<>'') OR (IMSS=:IMSS AND IMSS not in ('No proporciona', 'No Nss', '')))AND c.Ejecutivo<>'miguelcasanova' AND c.Candidato<>:Candidato");
        $stmt->bindParam(":CURP", $CURP, PDO::PARAM_STR);
		$stmt->bindParam(":IMSS", $IMSS, PDO::PARAM_STR);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->execute();
        $servicios = $stmt->fetchAll();

        return $servicios;
    }
	
	public function updateDatosBasicos(){
        $result = false;

		$Candidato = $this->getCandidato();
        $Nacimiento = $this->getNacimiento();
		$Lugar_Nacimiento = $this->getLugar_Nacimiento();
		$Celular = $this->getCelular();
		$CURP = $this->getCURP();
		$IMSS = $this->getIMSS();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos_Datos SET Nacimiento=:Nacimiento, Lugar_Nacimiento=:Lugar_Nacimiento, Celular=:Celular, CURP=:CURP, IMSS=:IMSS WHERE Candidato=:Candidato");
        $stmt->bindParam(":Nacimiento", $Nacimiento, PDO::PARAM_STR);
		$stmt->bindParam(":Lugar_Nacimiento", $Lugar_Nacimiento, PDO::PARAM_STR);
		$stmt->bindParam(":Celular", $Celular, PDO::PARAM_STR);
		$stmt->bindParam(":CURP", $CURP, PDO::PARAM_STR);
		$stmt->bindParam(":IMSS", $IMSS, PDO::PARAM_STR);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }
	
	public function duplicate(Candidatos $candidate){
		$result = false;

		$Candidato = $this->getCandidato();
        $Folio = $candidate->getCandidato();

		$stmt = $this->db->prepare("INSERT INTO rh_Candidatos_Datos(Candidato, Nombres, Apellido_Paterno, Apellido_Materno, Nacimiento, Lugar_Nacimiento, Sexo, Estado_Civil, Fecha_Matrimonio, Hijos, Vive_con, Telefono_fijo, Celular, Otro_Contacto, Correos, CURP, IMSS, Nacionalidad, Numero_Licencia, semanasIMMSI_SSSTE,RFC) 
									SELECT :Candidato, Nombres, Apellido_Paterno, Apellido_Materno, Nacimiento, Lugar_Nacimiento, Sexo, Estado_Civil, Fecha_Matrimonio, Hijos, Vive_con, Telefono_fijo, Celular, Otro_Contacto, Correos, CURP, IMSS, Nacionalidad, Numero_Licencia, semanasIMMSI_SSSTE,RFC	FROM rh_Candidatos_Datos WHERE Candidato=:Folio");

        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Folio", $Folio, PDO::PARAM_INT);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }
	
	
	public function duplicateCharger(Candidatos $candidate){
		$result = false;

		$Candidato = $this->getCandidato();
        $Folio = $candidate->getCandidato();

		$stmt = $this->db->prepare("INSERT INTO rh_Candidatos_Datos(Candidato, Nombres, Apellido_Paterno, Apellido_Materno, Nacimiento, Lugar_Nacimiento, Sexo, Estado_Civil, Fecha_Matrimonio, Hijos, Vive_con, Telefono_fijo, Celular, Otro_Contacto, Correos, CURP, IMSS, Nacionalidad, Domicilio, edad, Numero_Licencia, semanasIMMSI_SSSTE,RFC) 
									SELECT :Candidato, Nombres, Apellido_Paterno, Apellido_Materno, Nacimiento, Lugar_Nacimiento, Sexo, Estado_Civil, Fecha_Matrimonio, Hijos, Vive_con, Telefono_fijo, Celular, Otro_Contacto, Correos, CURP, IMSS, Nacionalidad, Domicilio, edad, Numero_Licencia, semanasIMMSI_SSSTE,RFC 
									FROM rh_Candidatos_Datos WHERE Candidato=:Folio");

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

		$stmt = $this->db->prepare("UPDATE rh_Candidatos_Datos SET Sexo=t2.Sexo, Fecha_Matrimonio=t2.Fecha_Matrimonio, Nacionalidad=t2.Nacionalidad, Estado_Civil=t2.Estado_Civil, Hijos=t2.Hijos, Vive_con=t2.Vive_con, Correos=t2.Correos, Celular=t2.Celular, Otro_Contacto=t2.Otro_Contacto, RFC=t2.RFC, Domicilio=t2.Domicilio, Comentario_Demanda=t2.Comentario_Demanda, Comentario_Contacto=t2.Comentario_Contacto, Lugar_Nacimiento=t2.Lugar_Nacimiento, Nacimiento=t2.Nacimiento FROM (SELECT * FROM rh_Candidatos_Datos WHERE Candidato=:Folio) t2 WHERE rh_Candidatos_Datos.Candidato=:Candidato");

        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Folio", $Folio, PDO::PARAM_INT);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    } 
	
	public function getAprobacionCliente()
	{
		$result = false;

		$Candidato = $this->getCandidato();

		$stmt = $this->db->prepare("SELECT Candidato,Aprobacion,Fecha_Aprobacion,Usuario_Cliente,Usuario_Comentario FROM rh_Candidatos_Datos WHERE Candidato=:Candidato");

		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->execute();

		$fetch = $stmt->fetchObject();
		return $fetch;
		return $result;
	}

	public function updateAprobacionCliente()
	{
		$result = false;

		$Candidato = $this->getCandidato();
		$Aprobacion = $this->getAprobacion();
		$Fecha_Aprobacion = $this->getFecha_Aprobacion();
		$Usuario_Cliente = $this->getUsuario_Cliente();
		$Usuario_Comentario = $this->getUsuario_Comentario();

		$stmt = $this->db->prepare("UPDATE TOP(1) rh_Candidatos_Datos SET Aprobacion=:Aprobacion,Fecha_Aprobacion=:Fecha_Aprobacion,Usuario_Cliente=:Usuario_Cliente,Usuario_Comentario=:Usuario_Comentario WHERE Candidato=:Candidato");

		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Aprobacion", $Aprobacion, PDO::PARAM_INT);
		$stmt->bindParam(":Fecha_Aprobacion", $Fecha_Aprobacion, PDO::PARAM_INT);
		$stmt->bindParam(":Usuario_Cliente", $Usuario_Cliente, PDO::PARAM_INT);
		$stmt->bindParam(":Usuario_Comentario", $Usuario_Comentario, PDO::PARAM_INT);
		$fetch =$stmt->execute();

		return $fetch;
	}
	
	
	public function getOneByCelular()
	{
		$result = false;

		$Celular = $this->getCelular();
		$stmt = $this->db->prepare("SELECT top(1) * FROM rh_Candidatos_Datos rcd INNER JOIN rh_Candidatos rc ON rcd.Candidato=rc.Candidato  WHERE CONCAT(lada,REPLACE(Celular, ' ', '') ) = :Celular And rc.Estado<252  order by rcd.Candidato desc;");
		$stmt->bindParam(":Celular", $Celular, PDO::PARAM_INT);

		$fetch = $stmt->execute();
		$fetch = $stmt->fetchObject();
		return $fetch;
	}
	
	
	public function actualizar(Candidatos $candidate){
		$result = false;

		$Candidato = $this->getCandidato();
        $Folio = $candidate->getCandidato();
		$Celular= $this->getCelular();

		$stmt = $this->db->prepare("INSERT INTO rh_Candidatos_Datos(Candidato, Nombres, Apellido_Paterno, Apellido_Materno, Nacimiento, Lugar_Nacimiento, Sexo, Estado_Civil, Fecha_Matrimonio, Hijos, Vive_con, Telefono_fijo, Celular, Otro_Contacto, Correos, CURP, IMSS,Nacionalidad,Domicilio,edad) SELECT :Candidato, Nombres, Apellido_Paterno, Apellido_Materno, Nacimiento, Lugar_Nacimiento, Sexo, '', Fecha_Matrimonio, '', '', Telefono_fijo, :Celular, Otro_Contacto, Correos, CURP, IMSS,Nacionalidad,'',0 FROM rh_Candidatos_Datos WHERE Candidato=:Folio");

        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Folio", $Folio, PDO::PARAM_INT);
        $stmt->bindParam(":Celular", $Celular, PDO::PARAM_INT);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    } 
	
		
	public function updateDataInfo(){
        $result = false;
		$Candidato = $this->getCandidato();
		$RFC=$this->getRFC();
		$CURP=$this->getCURP();
		$IMSS=$this->getIMSS();
		$Edad=$this->getEdad();
		$semanasIMMSI_SSSTE=$this->getsemanasIMMSI_SSSTE();
		
        $stmt = $this->db->prepare("UPDATE rh_Candidatos_Datos SET RFC=:RFC,CURP=:CURP,IMSS=:IMSS,Edad=:Edad,semanasIMMSI_SSSTE=:semanasIMMSI_SSSTE WHERE Candidato=:Candidato");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":RFC", $RFC, PDO::PARAM_INT);
		$stmt->bindParam(":CURP", $CURP, PDO::PARAM_INT);
		$stmt->bindParam(":IMSS", $IMSS, PDO::PARAM_INT);
		$stmt->bindParam(":Edad", $Edad, PDO::PARAM_INT);
		$stmt->bindParam(":semanasIMMSI_SSSTE", $semanasIMMSI_SSSTE, PDO::PARAM_INT);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }
	
	
	
			public function getOneByCURP()
	{
		$result = false;

		$curp = $this->getCURP();
		$stmt = $this->db->prepare("SELECT top(1) * FROM rh_Candidatos_Datos rcd INNER JOIN rh_Candidatos rc on rcd.candidato=rc.candidato  WHERE curp=:curp
and ejecutivo <>'miguelcasanova' order by rcd.Candidato desc");
		$stmt->bindParam(":curp", $curp, PDO::PARAM_INT);

		$fetch = $stmt->execute();
		$fetch = $stmt->fetchObject();
		return $fetch;
	}
	

		public function updateIMSSeISSTE(){
        $result = false;
		$Candidato = $this->getCandidato();
		$semanasIMMSI_SSSTE=$this->getsemanasIMMSI_SSSTE();
		
        $stmt = $this->db->prepare("UPDATE rh_Candidatos_Datos SET semanasIMMSI_SSSTE=:semanasIMMSI_SSSTE WHERE Candidato=:Candidato");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":semanasIMMSI_SSSTE", $semanasIMMSI_SSSTE, PDO::PARAM_INT);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }
	
	public function updateZona_horaria()
	{
		$result = false;
		$Candidato = $this->getCandidato();
		$zona_horaria = $this->getZona_horaria();


		$stmt = $this->db->prepare("UPDATE rh_Candidatos_Datos SET zona_horaria=:zona_horaria WHERE Candidato=:Candidato");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":zona_horaria", $zona_horaria, PDO::PARAM_INT);


		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}
	
	
			public function getOneSimple()
	{
		$result = false;

		$candidato = $this->getCandidato();
		$stmt = $this->db->prepare("SELECT top(1) * FROM rh_Candidatos_Datos where candidato=:candidato");
		$stmt->bindParam(":candidato", $candidato, PDO::PARAM_INT);

		$fetch = $stmt->execute();
		$fetch = $stmt->fetchObject();
		return $fetch;
	}
	
	public function updateCelular()
	{
		$result = false;
		$Candidato = $this->getCandidato();
		$Celular = $this->getCelular();


		$stmt = $this->db->prepare("UPDATE 	rh_Candidatos_Datos 
									SET 	Celular = :Celular 
									WHERE 	Candidato = :Candidato");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Celular", $Celular, PDO::PARAM_INT);


		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}

		public function updateDataInfoGeneral()
	{
		$result = false;
		$Candidato = $this->getCandidato();
		$Nombres = $this->getNombres();
		$Apellido_Paterno = $this->getApellido_Paterno();
		$Apellido_Materno = $this->getApellido_Materno();
		$Nacimiento = $this->getNacimiento();
		$Lugar_Nacimiento = $this->getLugar_Nacimiento();
		$Sexo = $this->getSexo();
		$RFC = $this->getRFC();
		$CURP = $this->getCURP();
		$IMSS = $this->getIMSS();
		$Edad = $this->getEdad();
		$semanasIMMSI_SSSTE = $this->getsemanasIMMSI_SSSTE();

		$stmt = $this->db->prepare("UPDATE rh_Candidatos_Datos SET Nombres=:Nombres,Apellido_Paterno=:Apellido_Paterno,Apellido_Materno=:Apellido_Materno,Nacimiento=:Nacimiento,Lugar_Nacimiento=:Lugar_Nacimiento,Sexo=:Sexo,RFC=:RFC,CURP=:CURP,IMSS=:IMSS,Edad=:Edad,semanasIMMSI_SSSTE=:semanasIMMSI_SSSTE WHERE Candidato=:Candidato");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Nombres", $Nombres, PDO::PARAM_INT);
		$stmt->bindParam(":Apellido_Paterno", $Apellido_Paterno, PDO::PARAM_INT);
		$stmt->bindParam(":Apellido_Materno", $Apellido_Materno, PDO::PARAM_INT);
		$stmt->bindParam(":Nacimiento", $Nacimiento, PDO::PARAM_INT);
		$stmt->bindParam(":Lugar_Nacimiento", $Lugar_Nacimiento, PDO::PARAM_INT);
		$stmt->bindParam(":Sexo", $Sexo, PDO::PARAM_INT);
		$stmt->bindParam(":RFC", $RFC, PDO::PARAM_INT);
		$stmt->bindParam(":CURP", $CURP, PDO::PARAM_INT);
		$stmt->bindParam(":IMSS", $IMSS, PDO::PARAM_INT);
		$stmt->bindParam(":Edad", $Edad, PDO::PARAM_INT);
		$stmt->bindParam(":semanasIMMSI_SSSTE", $semanasIMMSI_SSSTE, PDO::PARAM_INT);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}
	
	public function updateBuroCreditoInfo(){
		$result = false;
		$Candidato = $this->getCandidato();
		$Fecha_BC = $this->getFecha_BC();
		$Folio_BC = $this->getFolio_BC();

		$stmt = $this->db->prepare("UPDATE rh_Candidatos_Datos SET Fecha_BC=:Fecha_BC, Folio_BC=:Folio_BC WHERE Candidato=:Candidato");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Fecha_BC", $Fecha_BC, PDO::PARAM_STR);
		$stmt->bindParam(":Folio_BC", $Folio_BC, PDO::PARAM_STR);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}
	
	
		public function validarCurpYCliente(){
			
		$curp = $this->getCURP();
		$cliente = $this->getCliente();
			
		$procedure  = "sp_CurpRepedita_x_Cliente_NoFacturado";
        $stmt = $this->db->prepare("{CALL $procedure(:curp, :cliente)}");
        $stmt->bindParam(':curp', $curp, PDO::PARAM_STR);
        $stmt->bindParam(":cliente", $cliente, PDO::PARAM_STR);
			
		$flag = $stmt->execute();
		$existe = $stmt->fetchObject();
		return $existe;
	}
	
    public function getAllByCURP() {
        $result = false;

        $curp = $this -> getCURP();
        $stmt = $this -> db -> prepare("SELECT * FROM rh_Candidatos_Datos rcd INNER JOIN rh_Candidatos rc on rcd.candidato=rc.candidato WHERE curp=:curp
and ejecutivo <> 'miguelcasanova' order by rcd.Candidato desc");
$stmt -> bindParam(":curp", $curp, PDO:: PARAM_INT);

        $fetch = $stmt -> execute();
        $fetch = $stmt -> fetchAll();
        return $fetch;
    }

    public function getOneById() {
        $result = false;

        $candidato = $this -> getCandidato();
        $stmt = $this -> db -> prepare("SELECT * FROM rh_Candidatos_Datos rcd INNER JOIN rh_Candidatos rc on rcd.candidato=rc.candidato WHERE rcd.candidato=:candidato
and ejecutivo <> 'miguelcasanova' order by rcd.Candidato desc");
$stmt -> bindParam(":candidato", $candidato, PDO:: PARAM_INT);

        $fetch = $stmt -> execute();
        $fetch = $stmt -> fetchObject();
        return $fetch;
    }

	public function getPendientesSearchlook() {
        $result = false;

        $candidato = $this -> getCandidato();
        $stmt = $this -> db -> prepare("SELECT	C.Candidato, J.id
										FROM	rh_Candidatos					as	C
										INNER JOIN	rh_Candidatos_Datos			as	D	ON	C.Candidato = D.Candidato 
										INNER JOIN	rh_Candidatos_Datos_Extra	as	DE	ON	C.Candidato = DE.Candidato
										INNER JOIN	json_api					AS	J	ON	D.CURP = J.curp
										INNER JOIN (SELECT	J.curp,
															MAX(J.created_at) AS max_created_at
													FROM	json_api AS J
													GROUP BY J.curp)			AS SubJ ON	J.curp = SubJ.curp AND J.created_at = SubJ.max_created_at
										WHERE	cast(Creado as Date) between '2024-09-11' and  '2024-09-18'
										AND		Finalizados = 'false'
										and		Ejecutivo <> 'miguelcasanova'
										and		Estado not in (258)
										and		Servicio_Solicitado not in (350)");

        $fetch = $stmt -> execute();
        $fetch = $stmt -> fetchAll();
		//$fetch = $stmt -> fetchObject();
        return $fetch;
    }
	
	//buro
public function create_bc()
	{
		$result = false;

		$Candidato = $this->getCandidato();
		$Nombres = $this->getNombres();
		$Apellido_Paterno = $this->getApellido_Paterno();
		$Apellido_Materno = $this->getApellido_Materno();
		$RFC = $this->getRFC();

		$Lada = $this->getLada();
		$Celular = $this->getCelular();

		$stmt = $this->db->prepare("INSERT INTO rh_Candidatos_Datos(Candidato, Nombres, Apellido_Paterno, Apellido_Materno, RFC,Lada,Celular) 
									VALUES (:Candidato, :Nombres, :Apellido_Paterno, :Apellido_Materno, :RFC,:Lada,:Celular)");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Nombres", $Nombres, PDO::PARAM_STR);
		$stmt->bindParam(":Apellido_Paterno", $Apellido_Paterno, PDO::PARAM_STR);
		$stmt->bindParam(":Apellido_Materno", $Apellido_Materno, PDO::PARAM_STR);
		$stmt->bindParam(":Lada", $Lada, PDO::PARAM_STR);
		$stmt->bindParam(":Celular", $Celular, PDO::PARAM_STR);

		$stmt->bindParam(":RFC", $RFC, PDO::PARAM_STR);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
			$this->setCandidato($Candidato);
		}
		return $result;
	}

	

	public function update_bc(){
		$result = false;

		$Candidato = $this->getCandidato();
        $Nombres = $this->getNombres();
        $Apellido_Paterno = $this->getApellido_Paterno();
        $Apellido_Materno = $this->getApellido_Materno();
		$RFC = $this->getRFC();

		

        $stmt = $this->db->prepare("UPDATE rh_Candidatos_Datos SET Nombres=:Nombres,Apellido_Paterno=:Apellido_Paterno,Apellido_Materno=:Apellido_Materno,RFC=:RFC  WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Nombres", $Nombres, PDO::PARAM_STR);
        $stmt->bindParam(":Apellido_Paterno", $Apellido_Paterno, PDO::PARAM_STR);
        $stmt->bindParam(":Apellido_Materno", $Apellido_Materno, PDO::PARAM_STR);
        $stmt->bindParam(":RFC", $RFC, PDO::PARAM_STR);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }   

	
		public function actualizar_telefono(){
		$result = false;

		$Candidato = $this->getCandidato();
        $Celular = $this->getCelular();
        $lada = $this->getLada();

		

        $stmt = $this->db->prepare("UPDATE rh_Candidatos_Datos SET Celular=:Celular, lada=:lada WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Celular", $Celular, PDO::PARAM_STR);
		$stmt->bindParam(":lada", $lada, PDO::PARAM_STR);

 
        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }   
	
	
	public function GetCandidateAnswers(){
	
		$Candidato = $this->getCandidato();

		$query = "SELECT 
		c.Candidato,
		p.ID AS pregunta_id,
		p.Pregunta,
		p.Tipo_Respuesta,
		CASE 
			WHEN p.Tipo_Respuesta = 'Unica' AND TRY_CAST(j.valor AS INT) IS NOT NULL THEN r.Respuesta
			ELSE j.valor
		END AS valor_respuesta,
		CASE 
			WHEN p.Tipo_Respuesta = 'Unica' AND TRY_CAST(j.valor AS INT) IS NOT NULL THEN r.ID_Pregunta_Secundaria
			ELSE NULL
		END AS id_pregunta_secundaria,
		c.Fecha_Respuesta,
		p.Area,
		p.Seccion_Investigacion
		FROM 
			Respuestas_Candidatos c
		CROSS APPLY 
			OPENJSON(c.Respuestas_JSON) WITH (
				pregunta_id int '$.pregunta_id',
				tipo varchar(50) '$.tipo',
				valor varchar(500) '$.valor'
			) AS j
		JOIN 
		dbo.Preguntas_Clientes p ON j.pregunta_id = p.ID
		LEFT JOIN 
			dbo.Opciones_Respuesta r ON p.ID = r.ID_Pregunta AND r.ID = TRY_CAST(j.valor AS INT)
		WHERE 
			c.Candidato = ? 
		ORDER BY 
		 pregunta_id ASC; ";
		$stmt = $this->db->prepare($query);
		$stmt->execute([$Candidato]);
		
		
		$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
		return $result;
	}
	
	
    	public function actualizarNumero_cohabitantes()
    {
        $result = false;

        $numero_cohabitantes = $this->getNumero_cohabitantes();
        $Candidato = $this->getCandidato();

        $stmt = $this->db->prepare("UPDATE  rh_Candidatos_Datos_Extra 
                                        SET numero_cohabitantes = :numero_cohabitantes 
                                    WHERE   Candidato = :Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
        $stmt->bindParam(":numero_cohabitantes", $numero_cohabitantes, PDO::PARAM_STR);

        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
        }
        return $result;
    }


  	public function actualizarNumero_economia()
    {
        $result = false;

        $numero_economia = $this->getNumero_economia();
        $Candidato = $this->getCandidato();

        $stmt = $this->db->prepare("UPDATE  rh_Candidatos_Datos_Extra
                                        SET numero_economia = :numero_economia
                                    WHERE   Candidato = :Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
        $stmt->bindParam(":numero_economia", $numero_economia, PDO::PARAM_STR);

        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
        }
        return $result;
    }

	public function actualizarEstudio_finalizado()
    {
        $result = false;

        $estudio_finalizado = $this->getEstudio_finalizado();
        $Candidato = $this->getCandidato();

        $stmt = $this->db->prepare("UPDATE  rh_Candidatos_Datos_Extra
                                        SET estudio_finalizado = :estudio_finalizado
                                    WHERE   Candidato = :Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
        $stmt->bindParam(":estudio_finalizado", $estudio_finalizado, PDO::PARAM_STR);

        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
        }
        return $result;
    }
	

public function actualizarImss()
    {
        $result = false;

        $imss = $this->getImss();
        $Candidato = $this->getCandidato();

        $stmt = $this->db->prepare("UPDATE  rh_Candidatos_Datos
                                        SET imss = :imss
                                    WHERE   Candidato = :Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
        $stmt->bindParam(":imss", $imss, PDO::PARAM_STR);

        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
        }
        return $result;
    }
	
	public function actualizarCURP()
    {
        $result = false;

        $curp = $this->getCURP();
        $Candidato = $this->getCandidato();

        $stmt = $this->db->prepare("UPDATE TOP(1)  rh_Candidatos_Datos
                                        SET curp = :curp
                                    WHERE   Candidato = :Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
        $stmt->bindParam(":curp", $curp, PDO::PARAM_STR);

        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
        }
        return $result;
    }
	
	
}
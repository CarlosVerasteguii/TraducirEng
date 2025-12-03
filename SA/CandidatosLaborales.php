<?php

class CandidatosLaborales
{
	private $Candidato;
	private $Renglon;
	private $Empresa;
	private $Giro;
	private $Domicilio;
	private $Telefono;
	private $Fecha_Ingreso;
	private $Fecha_Baja;
	private $Puesto_Inicial;
	private $Puesto_Final;
	private $Jefe;
	private $Puesto_Jefe;
	private $Motivo_Separacion;
	private $Comentarios;
	private $Recontratable;
	private $Recontratable_PorQue;
	private $Informante;
	private $Calif;
	private $Dopaje;
	private $Validacion_Datos_Cooperacion;


	//Transportistas
	/* private $Finiquitado_Liquidado;
	private $Recomienda_Contratacion; */
	private $Sindicalizado;
	private $Sindicato;
	private $Comite_Sindical;
	private $Puesto_Sindical;
	private $Funciones_Sindicato;
	private $Tiempo_Sindicato;

	private $Sitio_Web;
	private $Correo;
	private $Puesto_Informante;
	private $Razon_Social;

	private $Tipo_Recision;

	private $pregunta_noviable_1;
	private $pregunta_noviable_2;
	private $pregunta_noviable_3;
	private $pregunta_noviable_4;
	private $pregunta_noviable_5;
	private $pregunta_noviable_6;
	private $pregunta_viableobs_1;
	private $pregunta_viableobs_2;
	private $pregunta_viableobs_3;
	private $pregunta_viableobs_4;
	private $pregunta_viable_1;
	private $pregunta_viable_2;

	private $Estado_empleo;
	private $Salario;

	private $Ejecutivo_Referencia;
	private $Comentario_Mensaje;
	private $ID_Documento;
	private $Fecha_Envio;
	private $Tipo_Empleo;
	private $Comentario_Ejecutivo;

	//buro
	private $Estado;
	private $Ciudad;
	private $Codigo_Postal;

	private $Empresa_isela;
	private $Fecha_Ingreso_isela;
	private $Fecha_Baja_isela;
	private $status;

	private $griver_1;
	private $griver_2;
	private $griver_3;
	private $griver_4;
	private $Tipo_Unidad_Operada;
	private $Tipo_Carga_Transportada;

	private $prellenado_candidato;
	private $prellenado_entrevistador;
	private $idPeriodoInactividad;

	private $correosFormulario;
	private $toques;
	
	private $Alcohol_Resultado_Mayor;
	private $Drogas_Positivo;
	private $Se_Nego_Prueba;
	private $Violacion_Regulaciones_DOT;
	private $Reporte_Violacion_Empleador_Previo;
	private $Completo_Proceso_Retorno_Servicio;
	private $UsDotNumberCharger;


	private $db;
	
	public function setUsDotNumberCharger($dotNumber)
	{
		$this->UsDotNumberCharger = $dotNumber;
	}

	public function getUsDotNumberCharger()
	{
		return $this->UsDotNumberCharger;
	}

	
	public function __construct()
	{
		$this->db = Connection::connectSA();
	}

	public function getCandidato()
	{
		return $this->Candidato;
	}

	public function setCandidato($Candidato)
	{
		$this->Candidato = $Candidato;
	}

	public function getRenglon()
	{
		return $this->Renglon;
	}

	public function setRenglon($Renglon)
	{
		$this->Renglon = $Renglon;
	}

	public function getEmpresa()
	{
		return $this->Empresa;
	}

	public function setEmpresa($Empresa)
	{
		$this->Empresa = $Empresa;
	}

	public function getGiro()
	{
		return $this->Giro;
	}

	public function setGiro($Giro)
	{
		$this->Giro = $Giro;
	}

	public function getDomicilio()
	{
		return $this->Domicilio;
	}

	public function setDomicilio($Domicilio)
	{
		$this->Domicilio = $Domicilio;
	}

	public function getTelefono()
	{
		return $this->Telefono;
	}

	public function setTelefono($Telefono)
	{
		$this->Telefono = $Telefono;
	}

	public function getFecha_Ingreso()
	{
		return $this->Fecha_Ingreso;
	}

	public function setFecha_Ingreso($Fecha_Ingreso)
	{
		$this->Fecha_Ingreso = $Fecha_Ingreso;
	}

	public function getFecha_Baja()
	{
		return $this->Fecha_Baja;
	}

	public function setFecha_Baja($Fecha_Baja)
	{
		$this->Fecha_Baja = $Fecha_Baja;
	}

	public function getPuesto_Inicial()
	{
		return $this->Puesto_Inicial;
	}

	public function setPuesto_Inicial($Puesto_Inicial)
	{
		$this->Puesto_Inicial = $Puesto_Inicial;
	}

	public function getPuesto_Final()
	{
		return $this->Puesto_Final;
	}

	public function setPuesto_Final($Puesto_Final)
	{
		$this->Puesto_Final = $Puesto_Final;
	}

	public function getValidacion_Datos_Cooperacion()
	{
		return $this->Validacion_Datos_Cooperacion;
	}

	public function setValidacion_Datos_Cooperacion($Validacion_Datos_Cooperacion)
	{
		$this->Validacion_Datos_Cooperacion = $Validacion_Datos_Cooperacion;
	}

	public function getJefe()
	{
		return $this->Jefe;
	}

	public function setJefe($Jefe)
	{
		$this->Jefe = $Jefe;
	}

	public function getPuesto_Jefe()
	{
		return $this->Puesto_Jefe;
	}

	public function setPuesto_Jefe($Puesto_Jefe)
	{
		$this->Puesto_Jefe = $Puesto_Jefe;
	}

	public function getMotivo_Separacion()
	{
		return $this->Motivo_Separacion;
	}

	public function setMotivo_Separacion($Motivo_Separacion)
	{
		$this->Motivo_Separacion = $Motivo_Separacion;
	}

	public function getComentarios()
	{
		return $this->Comentarios;
	}

	public function setComentarios($Comentarios)
	{
		$this->Comentarios = $Comentarios;
	}

	public function getRecontratable()
	{
		return $this->Recontratable;
	}

	public function setRecontratable($Recontratable)
	{
		$this->Recontratable = $Recontratable;
	}

	public function getRecontratable_PorQue()
	{
		return $this->Recontratable_PorQue;
	}

	public function setRecontratable_PorQue($Recontratable_PorQue)
	{
		$this->Recontratable_PorQue = $Recontratable_PorQue;
	}

	public function getInformante()
	{
		return $this->Informante;
	}

	public function setInformante($Informante)
	{
		$this->Informante = $Informante;
	}

	public function getCalif()
	{
		return $this->Calif;
	}

	public function setCalif($Calif)
	{
		$this->Calif = $Calif;
	}

	public function getDopaje()
	{
		return $this->Dopaje;
	}

	public function setDopaje($Dopaje)
	{
		$this->Dopaje = $Dopaje;
	}

	/* public function getFiniquitado_Liquidado(){
		return $this->Finiquitado_Liquidado;
	}

	public function setFiniquitado_Liquidado($Finiquitado_Liquidado){
		$this->Finiquitado_Liquidado = $Finiquitado_Liquidado;
	}

	public function getFRecomienda_Contratacion(){
		return $this->Recomienda_Contratacion;
	}

	public function setFRecomienda_Contratacion($Recomienda_Contratacion){
		$this->Recomienda_Contratacion = $Recomienda_Contratacion;
	} */

	public function getSindicalizado()
	{
		return $this->Sindicalizado;
	}

	public function setSindicalizado($Sindicalizado)
	{
		$this->Sindicalizado = $Sindicalizado;
	}

	public function getSindicato()
	{
		return $this->Sindicato;
	}

	public function setSindicato($Sindicato)
	{
		$this->Sindicato = $Sindicato;
	}

	public function getComite_Sindical()
	{
		return $this->Comite_Sindical;
	}

	public function setComite_Sindical($Comite_Sindical)
	{
		$this->Comite_Sindical = $Comite_Sindical;
	}

	public function getPuesto_Sindical()
	{
		return $this->Puesto_Sindical;
	}

	public function setPuesto_Sindical($Puesto_Sindical)
	{
		$this->Puesto_Sindical = $Puesto_Sindical;
	}

	public function getFunciones_Sindicato()
	{
		return $this->Funciones_Sindicato;
	}

	public function setFunciones_Sindicato($Funciones_Sindicato)
	{
		$this->Funciones_Sindicato = $Funciones_Sindicato;
	}

	public function getTiempo_Sindicato()
	{
		return $this->Tiempo_Sindicato;
	}

	public function setTiempo_Sindicato($Tiempo_Sindicato)
	{
		$this->Tiempo_Sindicato = $Tiempo_Sindicato;
	}

	public function getSitio_Web()
	{
		return $this->Sitio_Web;
	}

	public function setSitio_Web($Sitio_Web)
	{
		$this->Sitio_Web = $Sitio_Web;
	}

	public function getCorreo()
	{
		return $this->Correo;
	}

	public function setCorreo($Correo)
	{
		$this->Correo = $Correo;
	}

	public function getPuesto_Informante()
	{
		return $this->Puesto_Informante;
	}

	public function setPuesto_Informante($Puesto_Informante)
	{
		$this->Puesto_Informante = $Puesto_Informante;
	}

	public function getRazon_Social()
	{
		return $this->Razon_Social;
	}

	public function setRazon_Social($Razon_Social)
	{
		$this->Razon_Social = $Razon_Social;
	}

	public function getTipo_Recision()
	{
		return $this->Tipo_Recision;
	}

	public function setTipo_Recision($Tipo_Recision)
	{
		$this->Tipo_Recision = $Tipo_Recision;
	}


	public function getPregunta_noviable_1()
	{
		return $this->pregunta_noviable_1;
	}

	public function setPregunta_noviable_1($pregunta_noviable_1)
	{
		$this->pregunta_noviable_1 = $pregunta_noviable_1;
	}

	public function getPregunta_noviable_2()
	{
		return $this->pregunta_noviable_2;
	}

	public function setPregunta_noviable_2($pregunta_noviable_2)
	{
		$this->pregunta_noviable_2 = $pregunta_noviable_2;
	}

	public function getPregunta_noviable_3()
	{
		return $this->pregunta_noviable_3;
	}

	public function setPregunta_noviable_3($pregunta_noviable_3)
	{
		$this->pregunta_noviable_3 = $pregunta_noviable_3;
	}

	public function getPregunta_noviable_4()
	{
		return $this->pregunta_noviable_4;
	}

	public function setPregunta_noviable_4($pregunta_noviable_4)
	{
		$this->pregunta_noviable_4 = $pregunta_noviable_4;
	}

	public function getPregunta_noviable_5()
	{
		return $this->pregunta_noviable_5;
	}

	public function setPregunta_noviable_5($pregunta_noviable_5)
	{
		$this->pregunta_noviable_5 = $pregunta_noviable_5;
	}

	public function getPregunta_noviable_6()
	{
		return $this->pregunta_noviable_6;
	}

	public function setPregunta_noviable_6($pregunta_noviable_6)
	{
		$this->pregunta_noviable_6 = $pregunta_noviable_6;
	}

	public function getPregunta_viableobs_1()
	{
		return $this->pregunta_viableobs_1;
	}

	public function setPregunta_viableobs_1($pregunta_viableobs_1)
	{
		$this->pregunta_viableobs_1 = $pregunta_viableobs_1;
	}

	public function getPregunta_viableobs_2()
	{
		return $this->pregunta_viableobs_2;
	}

	public function setPregunta_viableobs_2($pregunta_viableobs_2)
	{
		$this->pregunta_viableobs_2 = $pregunta_viableobs_2;
	}

	public function getPregunta_viableobs_3()
	{
		return $this->pregunta_viableobs_3;
	}

	public function setPregunta_viableobs_3($pregunta_viableobs_3)
	{
		$this->pregunta_viableobs_3 = $pregunta_viableobs_3;
	}

	public function getPregunta_viableobs_4()
	{
		return $this->pregunta_viableobs_4;
	}

	public function setPregunta_viableobs_4($pregunta_viableobs_4)
	{
		$this->pregunta_viableobs_4 = $pregunta_viableobs_4;
	}

	public function getPregunta_viable_1()
	{
		return $this->pregunta_viable_1;
	}

	public function setPregunta_viable_1($pregunta_viable_1)
	{
		$this->pregunta_viable_1 = $pregunta_viable_1;
	}

	public function getPregunta_viable_2()
	{
		return $this->pregunta_viable_2;
	}

	public function setPregunta_viable_2($pregunta_viable_2)
	{
		$this->pregunta_viable_2 = $pregunta_viable_2;
	}


	public function getEstado_empleo()
	{
		return $this->Estado_empleo;
	}

	public function setEstado_empleo($Estado_empleo)
	{
		$this->Estado_empleo = $Estado_empleo;
	}

	public function getSalario()
	{
		return $this->Salario;
	}

	public function setSalario($Salario)
	{
		$this->Salario = $Salario;
	}

	public function getEjecutivo_Referencia()
	{
		return $this->Ejecutivo_Referencia;
	}

	public function setEjecutivo_Referencia($Ejecutivo_Referencia)
	{
		$this->Ejecutivo_Referencia = $Ejecutivo_Referencia;
	}

	public function getComentario_Mensaje()
	{
		return $this->Comentario_Mensaje;
	}

	public function setComentario_Mensaje($Comentario_Mensaje)
	{
		$this->Comentario_Mensaje = $Comentario_Mensaje;
	}

	public function getID_Documento()
	{
		return $this->ID_Documento;
	}

	public function setID_Documento($ID_Documento)
	{
		$this->ID_Documento = $ID_Documento;
	}

	public function getFecha_Envio()
	{
		return $this->Fecha_Envio;
	}

	public function getTipo_Empleo()
	{
		return $this->Tipo_Empleo;
	}

	public function setTipo_Empleo($Tipo_Empleo)
	{
		$this->Tipo_Empleo = $Tipo_Empleo;
	}

	public function setFecha_Envio($Fecha_Envio)
	{
		$this->Fecha_Envio = $Fecha_Envio;
	}

	public function getComentario_Ejecutivo()
	{
		return $this->Comentario_Ejecutivo;
	}

	public function setComentario_Ejecutivo($Comentario_Ejecutivo)
	{
		$this->Comentario_Ejecutivo = $Comentario_Ejecutivo;
	}

	//buro
	public function getEstado()
	{
		return $this->Estado;
	}

	public function setEstado($Estado)
	{
		$this->Estado = $Estado;
	}

	public function getCiudad()
	{
		return $this->Ciudad;
	}

	public function setCiudad($Ciudad)
	{
		$this->Ciudad = $Ciudad;
	}

	public function getCodigo_Postal()
	{
		return $this->Codigo_Postal;
	}

	public function setCodigo_Postal($Codigo_Postal)
	{
		$this->Codigo_Postal = $Codigo_Postal;
	}

	public function getEmpresa_isela()
	{
		return $this->Empresa_isela;
	}

	public function setEmpresa_isela($Empresa_isela)
	{
		$this->Empresa_isela = $Empresa_isela;
	}

	public function getFecha_Ingreso_isela()
	{
		return $this->Fecha_Ingreso_isela;
	}

	public function setFecha_Ingreso_isela($Fecha_Ingreso_isela)
	{
		$this->Fecha_Ingreso_isela = $Fecha_Ingreso_isela;
	}

	public function getFecha_Baja_isela()
	{
		return $this->Fecha_Baja_isela;
	}

	public function setFecha_Baja_isela($Fecha_Baja_isela)
	{
		$this->Fecha_Baja_isela = $Fecha_Baja_isela;
	}

	public function getStatus()
	{
		return $this->status;
	}

	public function setStatus($status)
	{
		$this->status = $status;
	}

	public function getGriver_1()
	{
		return $this->griver_1;
	}

	public function setGriver_1($griver_1)
	{
		$this->griver_1 = $griver_1;
	}

	public function getGriver_2()
	{
		return $this->griver_2;
	}

	public function setGriver_2($griver_2)
	{
		$this->griver_2 = $griver_2;
	}

	public function getGriver_3()
	{
		return $this->griver_3;
	}

	public function setGriver_3($griver_3)
	{
		$this->griver_3 = $griver_3;
	}

	public function getGriver_4()
	{
		return $this->griver_4;
	}

	public function setGriver_4($griver_4)
	{
		$this->griver_4 = $griver_4;
	}
	public function getPrellenado_candidato()
	{
		return $this->prellenado_candidato;
	}

	public function setPrellenado_candidato($prellenado_candidato)
	{
		$this->prellenado_candidato = $prellenado_candidato;
	}



	public function getPrellenado_entrevistador()
	{
		return $this->prellenado_entrevistador;
	}

	public function setPrellenado_entrevistador($prellenado_entrevistador)
	{
		$this->prellenado_entrevistador = $prellenado_entrevistador;
	}

	public function getIdPeriodoInactividad()
	{
		return $this->idPeriodoInactividad;
	}

	public function setIdPeriodoInactividad($idPeriodoInactividad)
	{
		$this->idPeriodoInactividad = $idPeriodoInactividad;
	}

	public function getTipo_Unidad_Operada()
	{
		return $this->Tipo_Unidad_Operada;
	}

	public function setTipo_Unidad_Operada($Tipo_Unidad_Operada)
	{
		$this->Tipo_Unidad_Operada = $Tipo_Unidad_Operada;
	}

	public function getTipo_Carga_Transportada()
	{
		return $this->Tipo_Carga_Transportada;
	}

	public function setTipo_Carga_Transportada($Tipo_Carga_Transportada)
	{
		$this->Tipo_Carga_Transportada = $Tipo_Carga_Transportada;
	}

	public function getCorreos_Formulario()
	{
		return $this->correosFormulario;
	}

	public function setCorreos_Formulario($correosFormulario)
	{
		$this->correosFormulario = $correosFormulario;
	}

	public function getToques()
	{
		return $this->toques;
	}

	public function setToques($toques)
	{
		$this->toques = $toques;
	}

	public function getAlcohol_Resultado_Mayor()
	{
		return $this->Alcohol_Resultado_Mayor;
	}

	public function setAlcohol_Resultado_Mayor($Alcohol_Resultado_Mayor)
	{
		$this->Alcohol_Resultado_Mayor = $Alcohol_Resultado_Mayor;
	}

	public function getDrogas_Positivo()
	{
		return $this->Drogas_Positivo;
	}

	public function setDrogas_Positivo($Drogas_Positivo)
	{
		$this->Drogas_Positivo = $Drogas_Positivo;
	}

	public function getSe_Nego_Prueba()
	{
		return $this->Se_Nego_Prueba;
	}

	public function setSe_Nego_Prueba($Se_Nego_Prueba)
	{
		$this->Se_Nego_Prueba = $Se_Nego_Prueba;
	}

	public function getViolacion_Regulaciones_DOT()
	{
		return $this->Violacion_Regulaciones_DOT;
	}

	public function setViolacion_Regulaciones_DOT($Violacion_Regulaciones_DOT)
	{
		$this->Violacion_Regulaciones_DOT = $Violacion_Regulaciones_DOT;
	}

	public function getReporte_Violacion_Empleador_Previo()
	{
		return $this->Reporte_Violacion_Empleador_Previo;
	}

	public function setReporte_Violacion_Empleador_Previo($Reporte_Violacion_Empleador_Previo)
	{
		$this->Reporte_Violacion_Empleador_Previo = $Reporte_Violacion_Empleador_Previo;
	}

	public function getCompleto_Proceso_Retorno_Servicio()
	{
		return $this->Completo_Proceso_Retorno_Servicio;
	}

	public function setCompleto_Proceso_Retorno_Servicio($Completo_Proceso_Retorno_Servicio)
	{
		$this->Completo_Proceso_Retorno_Servicio = $Completo_Proceso_Retorno_Servicio;
	}


	public function getLaboralesPorCandidato()
	{
		$Candidato = $this->getCandidato();
		$stmt = $this->db->prepare(
			"SELECT *, l.Renglon ,e.Estado as id_estado 
			FROM 	rh_Candidatos_Laborales l 
			LEFT JOIN 	rh_Candidatos_Laborales_Conceptos lc ON l.Candidato = lc.Candidato AND l.Renglon = lc.Renglon    LEFT JOIN General_Estados e ON l.Estado=e.Estado 
			WHERE 	l.Candidato = :Candidato
			ORDER BY CASE WHEN l.Fecha_Baja IS NULL OR Fecha_Baja = '' THEN 0 ELSE 1 END, Fecha_Baja desc"
		);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->execute();
		$fetch = $stmt->fetchAll();
		return $fetch;
	}

	public function getLaboralesPorCandidatoReporteIsela()
	{
		$Candidato = $this->getCandidato();
		$stmt = $this->db->prepare(
			"SELECT *, l.Renglon 
			FROM 	rh_Candidatos_Laborales l 
			LEFT JOIN 	rh_Candidatos_Laborales_Conceptos lc ON l.Candidato = lc.Candidato AND l.Renglon = lc.Renglon 
			WHERE 	l.Candidato=:Candidato  AND Salario is not null
			and		isnull(l.Tipo_Empleo, 'Formal') = 'Formal' and l.status=1
			ORDER BY CASE WHEN l.Fecha_Baja IS NULL OR Fecha_Baja = '' THEN 0 ELSE 1 END, Fecha_Baja desc"
		);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->execute();
		$fetch = $stmt->fetchAll();
		return $fetch;
	}


	public function getAll()
	{
		$Candidato = $this->getCandidato();
		$stmt = $this->db->prepare(
			"SELECT * FROM rh_Candidatos_Laborales WHERE Candidato=:Candidato"
		);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->execute();
		$servicios = $stmt->fetchAll();
		return $servicios;
	}

	public function getOne()
	{
		//
		$Candidato = $this->getCandidato();
		$Renglon = $this->getRenglon();
		$stmt = $this->db->prepare(
			" SELECT *,e.Estado as id_estado,ID_Documento, 
            CASE
                WHEN prellenado_candidato = 1
					AND (NULLIF(JSON_VALUE(Datos_Cooperacion, '$.Telefono'), '') IS NOT NULL
					OR NULLIF(JSON_VALUE(Datos_Cooperacion, '$.Correo'), '') IS NOT NULL)          
				THEN 1
                ELSE 0
            END AS Bloquear_Validacion_DatosCooperacion
			FROM rh_Candidatos_Laborales l LEFT JOIN rh_Candidatos_Laborales_Conceptos lc ON l.Candidato=lc.Candidato AND l.Renglon=lc.Renglon LEFT JOIN General_Estados   e ON l.Estado=e.Estado   WHERE l.Candidato=:Candidato AND l.Renglon=:Renglon"
		);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Renglon", $Renglon, PDO::PARAM_INT);
		$stmt->execute();
		$fetch = $stmt->fetchObject();
		return $fetch;
	}

	public function getRenglonMax()
	{
		$Candidato = $this->getCandidato();
		$stmt = $this->db->prepare(
			"SELECT ISNULL(MAX(Renglon), 0) AS Renglon FROM rh_Candidatos_Laborales WHERE Candidato=:Candidato"
		);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->execute();
		$fetch = $stmt->fetchObject();
		return $fetch->Renglon;
	}

	public function create()
	{
		$result = false;

		$Renglon = $this->getRenglonMax() + 1;
		$Candidato = $this->getCandidato();
		$Empresa = $this->getEmpresa();
		$Ciudad = $this->getCiudad();

		$Giro = $this->getGiro();
		$Domicilio = $this->getDomicilio();
		$Telefono = $this->getTelefono();
		$Fecha_Ingreso = $this->getFecha_Ingreso();
		$Fecha_Baja = $this->getFecha_Baja();
		$Puesto_Inicial = $this->getPuesto_Inicial();
		$Puesto_Final = $this->getPuesto_Final();
		$Jefe = $this->getJefe();
		$Puesto_Jefe = $this->getPuesto_Jefe();
		$Motivo_Separacion = $this->getMotivo_Separacion();
		$Recontratable = $this->getRecontratable();
		$Recontratable_PorQue = $this->getRecontratable_PorQue();
		$Informante = $this->getInformante();
		$Comentarios = $this->getComentarios();
		$Calif = $this->getCalif();
		$Dopaje = $this->getDopaje();
		$Sindicalizado = $this->getSindicalizado();
		$Sindicato = $this->getSindicato();
		$Comite_Sindical = $this->getComite_Sindical();
		$Puesto_Sindical = $this->getPuesto_Sindical();
		$Funciones_Sindicato = $this->getFunciones_Sindicato();
		$Tiempo_Sindicato = $this->getTiempo_Sindicato();
		$Sitio_Web = $this->getSitio_Web();
		$Correo = $this->getCorreo();
		$Puesto_Informante = $this->getPuesto_Informante();
		$Razon_Social = $this->getRazon_Social();
		$Tipo_Recision = $this->getTipo_Recision();
		/*	$pregunta_noviable_1 = $this->getPregunta_noviable_1();
		$pregunta_noviable_2 = $this->getPregunta_noviable_2();
		$pregunta_noviable_3 = $this->getPregunta_noviable_3();
		$pregunta_noviable_4 = $this->getPregunta_noviable_4();
		$pregunta_noviable_5 = $this->getPregunta_noviable_5();
		$pregunta_noviable_6 = $this->getPregunta_noviable_6();
		$pregunta_viableobs_1 = $this->getPregunta_viableobs_1();
		$pregunta_viableobs_2 = $this->getPregunta_viableobs_2();
		$pregunta_viableobs_3 = $this->getPregunta_viableobs_3();
		$pregunta_viableobs_4 = $this->getPregunta_viableobs_4();
		$pregunta_viable_1	= $this->getPregunta_viable_1();
		$pregunta_viable_2	= $this->getPregunta_viable_2();*/
		$Tipo_Empleo = $this->getTipo_Empleo();
		$Comentario_Ejecutivo = $this->getComentario_Ejecutivo();
		$griver_1 = $this->getGriver_1();
		$griver_2 = $this->getGriver_2();
		$griver_3 = $this->getGriver_3();
		$griver_4 = $this->getGriver_4();
		$Tipo_Unidad = $this->getTipo_Unidad_Operada();
		$Tipo_carga = $this->getTipo_Carga_Transportada();
		$dotNumberCharger = $this->getUsDotNumberCharger();

	


		$stmt = $this->db->prepare("INSERT INTO rh_Candidatos_Laborales (Candidato, Renglon, Empresa, Giro, Domicilio, Telefono, Fecha_Ingreso, Fecha_Baja, Puesto_Inicial, Puesto_Final, Jefe, Puesto_Jefe, Motivo_Separacion, Comentarios, Recontratable, Recontratable_PorQue, Informante, Calif, Dopaje, Sindicalizado, Sindicato, Comite_Sindical, Puesto_Sindical, Funciones_Sindicato, Tiempo_Sindicato, Sitio_Web, Correo, Puesto_Informante, Razon_Social, Tipo_Recision, /*pregunta_noviable_1, pregunta_noviable_2, pregunta_noviable_3, pregunta_noviable_4, pregunta_noviable_5, pregunta_noviable_6, pregunta_viableobs_1, pregunta_viableobs_2, pregunta_viableobs_3, pregunta_viableobs_4, pregunta_viable_1, pregunta_viable_2,*/ Tipo_Empleo, Comentario_Ejecutivo,status,griver_1,griver_2,griver_3,griver_4,Ciudad, Ejecutivo_Referencia,Tipo_Unidad_Operada,Tipo_Carga_Transportada, Alcohol_Resultado_Mayor004, Drogas_Positivo, Se_Nego_Prueba, Violacion_Regulaciones_DOT, Reporte_Violacion_Empleador_Previo, us_dot_number_charger)
		VALUES (:Candidato, :Renglon, :Empresa, :Giro, :Domicilio, :Telefono, :Fecha_Ingreso, :Fecha_Baja, :Puesto_Inicial, :Puesto_Final, :Jefe, :Puesto_Jefe, :Motivo_Separacion, :Comentarios, :Recontratable, :Recontratable_PorQue, :Informante,:Calif, :Dopaje, :Sindicalizado, :Sindicato, :Comite_Sindical, :Puesto_Sindical, :Funciones_Sindicato, :Tiempo_Sindicato, :Sitio_Web, :Correo, :Puesto_Informante, :Razon_Social, :Tipo_Recision, /*:pregunta_noviable_1, :pregunta_noviable_2, :pregunta_noviable_3, :pregunta_noviable_4, :pregunta_noviable_5, :pregunta_noviable_6, :pregunta_viableobs_1, :pregunta_viableobs_2, :pregunta_viableobs_3, :pregunta_viableobs_4, :pregunta_viable_1, :pregunta_viable_2,*/ :Tipo_Empleo, :Comentario_Ejecutivo,2,:griver_1,:griver_2,:griver_3,:griver_4,:Ciudad, 1,:Tipo_Unidad,:Tipo_carga, :Alcohol_Resultado_Mayor004, :Drogas_Positivo, :Se_Nego_Prueba, :Violacion_Regulaciones_DOT, :Reporte_Violacion_Empleador_Previo, :dotNumberCharger)");


		$stmt->bindParam(":Empresa", $Empresa, PDO::PARAM_STR);
		$stmt->bindParam(":Ciudad", $Ciudad, PDO::PARAM_STR);

		$stmt->bindParam(":Giro", $Giro, PDO::PARAM_STR);
		$stmt->bindParam(":Domicilio", $Domicilio, PDO::PARAM_STR);
		$stmt->bindParam(":Telefono", $Telefono, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_Ingreso", $Fecha_Ingreso, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_Baja", $Fecha_Baja, PDO::PARAM_STR);
		$stmt->bindParam(":Puesto_Inicial", $Puesto_Inicial, PDO::PARAM_STR);
		$stmt->bindParam(":Puesto_Final", $Puesto_Final, PDO::PARAM_STR);
		$stmt->bindParam(":Jefe", $Jefe, PDO::PARAM_STR);
		$stmt->bindParam(":Puesto_Jefe", $Puesto_Jefe, PDO::PARAM_STR);
		$stmt->bindParam(":Motivo_Separacion", $Motivo_Separacion, PDO::PARAM_STR);
		$stmt->bindParam(":Recontratable", $Recontratable, PDO::PARAM_INT);
		$stmt->bindParam(":Recontratable_PorQue", $Recontratable_PorQue, PDO::PARAM_STR);
		$stmt->bindParam(":Informante", $Informante, PDO::PARAM_STR);
		$stmt->bindParam(":Comentarios", $Comentarios, PDO::PARAM_STR);
		$stmt->bindParam(":Calif", $Calif, PDO::PARAM_INT);
		$stmt->bindParam(":Dopaje", $Dopaje, PDO::PARAM_INT);
		$stmt->bindParam(":Sindicalizado", $Sindicalizado, PDO::PARAM_INT);
		$stmt->bindParam(":Sindicato", $Sindicato, PDO::PARAM_STR);
		$stmt->bindParam(":Comite_Sindical", $Comite_Sindical, PDO::PARAM_INT);
		$stmt->bindParam(":Puesto_Sindical", $Puesto_Sindical, PDO::PARAM_STR);
		$stmt->bindParam(":Funciones_Sindicato", $Funciones_Sindicato, PDO::PARAM_STR);
		$stmt->bindParam(":Tiempo_Sindicato", $Tiempo_Sindicato, PDO::PARAM_STR);
		$stmt->bindParam(":Sitio_Web", $Sitio_Web, PDO::PARAM_STR);
		$stmt->bindParam(":Correo", $Correo, PDO::PARAM_STR);
		$stmt->bindParam(":Puesto_Informante", $Puesto_Informante, PDO::PARAM_STR);
		$stmt->bindParam(":Razon_Social", $Razon_Social, PDO::PARAM_STR);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Renglon", $Renglon, PDO::PARAM_INT);
		$stmt->bindParam(":Tipo_Recision", $Tipo_Recision, PDO::PARAM_INT);
		/*	$stmt->bindParam(":pregunta_noviable_1", $pregunta_noviable_1, PDO::PARAM_STR);
		$stmt->bindParam(":pregunta_noviable_2", $pregunta_noviable_2, PDO::PARAM_STR);
		$stmt->bindParam(":pregunta_noviable_3", $pregunta_noviable_3, PDO::PARAM_STR);
		$stmt->bindParam(":pregunta_noviable_4", $pregunta_noviable_4, PDO::PARAM_STR);
		$stmt->bindParam(":pregunta_noviable_5", $pregunta_noviable_5, PDO::PARAM_STR);
		$stmt->bindParam(":pregunta_noviable_6", $pregunta_noviable_6, PDO::PARAM_STR);
		$stmt->bindParam(":pregunta_viableobs_1", $pregunta_viableobs_1, PDO::PARAM_STR);
		$stmt->bindParam(":pregunta_viableobs_2", $pregunta_viableobs_2, PDO::PARAM_STR);
		$stmt->bindParam(":pregunta_viableobs_3", $pregunta_viableobs_3, PDO::PARAM_STR);
		$stmt->bindParam(":pregunta_viableobs_4", $pregunta_viableobs_4, PDO::PARAM_STR);
		$stmt->bindParam(":pregunta_viable_1", $pregunta_viable_1, PDO::PARAM_STR);
		$stmt->bindParam(":pregunta_viable_2", $pregunta_viable_2, PDO::PARAM_STR);*/
		$stmt->bindParam(":Tipo_Empleo", $Tipo_Empleo, PDO::PARAM_STR);
		$stmt->bindParam(":Comentario_Ejecutivo", $Comentario_Ejecutivo, PDO::PARAM_STR);
		$stmt->bindParam(":griver_1", $griver_1, PDO::PARAM_STR);
		$stmt->bindParam(":griver_2", $griver_2, PDO::PARAM_STR);
		$stmt->bindParam(":griver_3", $griver_3, PDO::PARAM_STR);
		$stmt->bindParam(":griver_4", $griver_4, PDO::PARAM_STR);
		$stmt->bindParam(":Tipo_Unidad", $Tipo_Unidad, PDO::PARAM_STR);
		$stmt->bindParam(":Tipo_carga", $Tipo_carga, PDO::PARAM_STR);
		
		
		$stmt->bindValue(":Alcohol_Resultado_Mayor004", $this->getAlcohol_Resultado_Mayor(), $this->getAlcohol_Resultado_Mayor() !== null ? PDO::PARAM_INT : PDO::PARAM_NULL);
		$stmt->bindValue(":Drogas_Positivo", $this->getDrogas_Positivo(), $this->getDrogas_Positivo() !== null ? PDO::PARAM_INT : PDO::PARAM_NULL);
		$stmt->bindValue(":Se_Nego_Prueba", $this->getSe_Nego_Prueba(), $this->getSe_Nego_Prueba() !== null ? PDO::PARAM_INT : PDO::PARAM_NULL);
		$stmt->bindValue(":Violacion_Regulaciones_DOT", $this->getViolacion_Regulaciones_DOT(), $this->getViolacion_Regulaciones_DOT() !== null ? PDO::PARAM_INT : PDO::PARAM_NULL);
		$stmt->bindValue(":Reporte_Violacion_Empleador_Previo", $this->getReporte_Violacion_Empleador_Previo(), $this->getReporte_Violacion_Empleador_Previo() !== null ? PDO::PARAM_INT : PDO::PARAM_NULL);
       $stmt->bindValue(":dotNumberCharger", $dotNumberCharger, $dotNumberCharger !== null ? PDO::PARAM_STR : PDO::PARAM_NULL);



		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
			$this->setRenglon($Renglon);
		}
		return $result;
	}

	public function update()
	{
		$result = false;

		$Renglon = $this->getRenglon();
		$Candidato = $this->getCandidato();
		$Empresa = $this->getEmpresa();
		$Ciudad = $this->getCiudad();

		$Giro = $this->getGiro();
		$Domicilio = $this->getDomicilio();
		$Telefono = $this->getTelefono();
		$Fecha_Ingreso = $this->getFecha_Ingreso();
		$Fecha_Baja = $this->getFecha_Baja();
		$Puesto_Inicial = $this->getPuesto_Inicial();
		$Puesto_Final = $this->getPuesto_Final();
		$Jefe = $this->getJefe();
		$Puesto_Jefe = $this->getPuesto_Jefe();
		$Motivo_Separacion = $this->getMotivo_Separacion();
		$Recontratable = $this->getRecontratable();
		$Recontratable_PorQue = $this->getRecontratable_PorQue();
		$Informante = $this->getInformante();
		$Comentarios = $this->getComentarios();
		$Calif = $this->getCalif();
		$Dopaje = $this->getDopaje();
		$Sindicalizado = $this->getSindicalizado();
		$Sindicato = $this->getSindicato();
		$Comite_Sindical = $this->getComite_Sindical();
		$Puesto_Sindical = $this->getPuesto_Sindical();
		$Funciones_Sindicato = $this->getFunciones_Sindicato();
		$Tiempo_Sindicato = $this->getTiempo_Sindicato();
		$Sitio_Web = $this->getSitio_Web();
		$Correo = $this->getCorreo();
		$Puesto_Informante = $this->getPuesto_Informante();
		$Razon_Social = $this->getRazon_Social();
		$Tipo_Recision = $this->getTipo_Recision();
		/*	$pregunta_noviable_1 = $this->getPregunta_noviable_1();
		$pregunta_noviable_2 = $this->getPregunta_noviable_2();
		$pregunta_noviable_3 = $this->getPregunta_noviable_3();
		$pregunta_noviable_4 = $this->getPregunta_noviable_4();
		$pregunta_noviable_5 = $this->getPregunta_noviable_5();
		$pregunta_noviable_6 = $this->getPregunta_noviable_6();
		$pregunta_viableobs_1 = $this->getPregunta_viableobs_1();
		$pregunta_viableobs_2 = $this->getPregunta_viableobs_2();
		$pregunta_viableobs_3 = $this->getPregunta_viableobs_3();
		$pregunta_viableobs_4 = $this->getPregunta_viableobs_4();
		$pregunta_viable_1	= $this->getPregunta_viable_1();
		$pregunta_viable_2	= $this->getPregunta_viable_2();*/
		$Ejecutivo_Referencia	= $this->getEjecutivo_Referencia();
		$Tipo_Empleo = $this->getTipo_Empleo();
		$Comentario_Ejecutivo = $this->getComentario_Ejecutivo();
		$griver_1 = $this->getGriver_1();
		$griver_2 = $this->getGriver_2();
		$griver_3 = $this->getGriver_3();
		$griver_4 = $this->getGriver_4();
		$Tipo_Unidad = $this->getTipo_Unidad_Operada();
		$Tipo_carga = $this->getTipo_Carga_Transportada();
		$dotNumberCharger = $this->getUsDotNumberCharger();


		$stmt = $this->db->prepare("UPDATE rh_Candidatos_Laborales
									SET Empresa = :Empresa, 
										Giro = :Giro, 
										Domicilio = :Domicilio, 
										Telefono = :Telefono, 
										Fecha_Ingreso = :Fecha_Ingreso, 
										Fecha_Baja = :Fecha_Baja, 
										Puesto_Inicial = :Puesto_Inicial, 
										Puesto_Final = :Puesto_Final, 
										Jefe = :Jefe, 
										Puesto_Jefe = :Puesto_Jefe, 
										Motivo_Separacion = :Motivo_Separacion, 
										Comentarios = :Comentarios, 
										Recontratable = :Recontratable, 
										Recontratable_PorQue = :Recontratable_PorQue, 
										Informante = :Informante,
										Calif = :Calif,
										Dopaje = :Dopaje,
										Sindicalizado = :Sindicalizado,
										Sindicato = :Sindicato,
										Comite_Sindical = :Comite_Sindical,
										Puesto_Sindical = :Puesto_Sindical,
										Funciones_Sindicato = :Funciones_Sindicato,
										Tiempo_Sindicato = :Tiempo_Sindicato,
										Sitio_Web = :Sitio_Web,
										Correo = :Correo,
										Puesto_Informante = :Puesto_Informante,
										Razon_Social = :Razon_Social,
										Tipo_Recision=:Tipo_Recision,
									/*	pregunta_noviable_1 = :pregunta_noviable_1,
										pregunta_noviable_2 = :pregunta_noviable_2,
										pregunta_noviable_3 = :pregunta_noviable_3,
										pregunta_noviable_4 = :pregunta_noviable_4,
										pregunta_noviable_5 = :pregunta_noviable_5,
										pregunta_noviable_6 = :pregunta_noviable_6,
										pregunta_viableobs_1 = :pregunta_viableobs_1,
										pregunta_viableobs_2 = :pregunta_viableobs_2,
										pregunta_viableobs_3 = :pregunta_viableobs_3,
										pregunta_viableobs_4 = :pregunta_viableobs_4,
										pregunta_viable_1 = :pregunta_viable_1,
										pregunta_viable_2 = :pregunta_viable_2,*/
										Ejecutivo_Referencia = :Ejecutivo_Referencia,
										Tipo_Empleo	= ISNULL(:Tipo_Empleo, Tipo_Empleo),
										Comentario_Ejecutivo = :Comentario_Ejecutivo,
										griver_1 = :griver_1,
										griver_2 = :griver_2,
										griver_3 = :griver_3,
										griver_4 = :griver_4,
										fecha_respuesta = GETDATE(),
										Ciudad = :Ciudad,
										Tipo_Unidad_Operada = :Tipo_Unidad,
                                        Tipo_Carga_Transportada = :Tipo_carga, 
										Alcohol_Resultado_Mayor004 = :Alcohol_Resultado_Mayor004, 
										Drogas_Positivo = :Drogas_Positivo, 
										Se_Nego_Prueba = :Se_Nego_Prueba, 
										Violacion_Regulaciones_DOT = :Violacion_Regulaciones_DOT, 
										Reporte_Violacion_Empleador_Previo = :Reporte_Violacion_Empleador_Previo,
										us_dot_number_charger= :dotNumberCharger


									WHERE Candidato = :Candidato
									AND Renglon = :Renglon");
		$stmt->bindParam(":Empresa", $Empresa, PDO::PARAM_STR);
		$stmt->bindParam(":Ciudad", $Ciudad, PDO::PARAM_STR);

		$stmt->bindParam(":Giro", $Giro, PDO::PARAM_STR);
		$stmt->bindParam(":Domicilio", $Domicilio, PDO::PARAM_STR);
		$stmt->bindParam(":Telefono", $Telefono, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_Ingreso", $Fecha_Ingreso, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_Baja", $Fecha_Baja, PDO::PARAM_STR);
		$stmt->bindParam(":Puesto_Inicial", $Puesto_Inicial, PDO::PARAM_STR);
		$stmt->bindParam(":Puesto_Final", $Puesto_Final, PDO::PARAM_STR);
		$stmt->bindParam(":Jefe", $Jefe, PDO::PARAM_STR);
		$stmt->bindParam(":Puesto_Jefe", $Puesto_Jefe, PDO::PARAM_STR);
		$stmt->bindParam(":Motivo_Separacion", $Motivo_Separacion, PDO::PARAM_STR);
		$stmt->bindParam(":Recontratable", $Recontratable, PDO::PARAM_STR);
		$stmt->bindParam(":Recontratable_PorQue", $Recontratable_PorQue, PDO::PARAM_STR);
		$stmt->bindParam(":Informante", $Informante, PDO::PARAM_STR);
		$stmt->bindParam(":Comentarios", $Comentarios, PDO::PARAM_STR);
		$stmt->bindParam(":Calif", $Calif, PDO::PARAM_INT);
		$stmt->bindParam(":Dopaje", $Dopaje, PDO::PARAM_INT);
		$stmt->bindParam(":Sindicalizado", $Sindicalizado, PDO::PARAM_INT);
		$stmt->bindParam(":Sindicato", $Sindicato, PDO::PARAM_STR);
		$stmt->bindParam(":Comite_Sindical", $Comite_Sindical, PDO::PARAM_INT);
		$stmt->bindParam(":Puesto_Sindical", $Puesto_Sindical, PDO::PARAM_STR);
		$stmt->bindParam(":Funciones_Sindicato", $Funciones_Sindicato, PDO::PARAM_STR);
		$stmt->bindParam(":Tiempo_Sindicato", $Tiempo_Sindicato, PDO::PARAM_STR);
		$stmt->bindParam(":Sitio_Web", $Sitio_Web, PDO::PARAM_STR);
		$stmt->bindParam(":Correo", $Correo, PDO::PARAM_STR);
		$stmt->bindParam(":Puesto_Informante", $Puesto_Informante, PDO::PARAM_STR);
		$stmt->bindParam(":Razon_Social", $Razon_Social, PDO::PARAM_STR);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Renglon", $Renglon, PDO::PARAM_INT);
		$stmt->bindParam(":Tipo_Recision", $Tipo_Recision, PDO::PARAM_INT);
		/*	$stmt->bindParam(":pregunta_noviable_1", $pregunta_noviable_1, PDO::PARAM_STR);
		$stmt->bindParam(":pregunta_noviable_2", $pregunta_noviable_2, PDO::PARAM_STR);
		$stmt->bindParam(":pregunta_noviable_3", $pregunta_noviable_3, PDO::PARAM_STR);
		$stmt->bindParam(":pregunta_noviable_4", $pregunta_noviable_4, PDO::PARAM_STR);
		$stmt->bindParam(":pregunta_noviable_5", $pregunta_noviable_5, PDO::PARAM_STR);
		$stmt->bindParam(":pregunta_noviable_6", $pregunta_noviable_6, PDO::PARAM_STR);
		$stmt->bindParam(":pregunta_viableobs_1", $pregunta_viableobs_1, PDO::PARAM_STR);
		$stmt->bindParam(":pregunta_viableobs_2", $pregunta_viableobs_2, PDO::PARAM_STR);
		$stmt->bindParam(":pregunta_viableobs_3", $pregunta_viableobs_3, PDO::PARAM_STR);
		$stmt->bindParam(":pregunta_viableobs_4", $pregunta_viableobs_4, PDO::PARAM_STR);
		$stmt->bindParam(":pregunta_viable_1", $pregunta_viable_1, PDO::PARAM_STR);
		$stmt->bindParam(":pregunta_viable_2", $pregunta_viable_2, PDO::PARAM_STR);*/
		$stmt->bindParam(":Ejecutivo_Referencia", $Ejecutivo_Referencia, PDO::PARAM_STR);
		$stmt->bindParam(":Tipo_Empleo", $Tipo_Empleo, PDO::PARAM_STR);
		$stmt->bindParam(":Comentario_Ejecutivo", $Comentario_Ejecutivo, PDO::PARAM_STR);
		$stmt->bindParam(":griver_1", $griver_1, PDO::PARAM_STR);
		$stmt->bindParam(":griver_2", $griver_2, PDO::PARAM_STR);
		$stmt->bindParam(":griver_3", $griver_3, PDO::PARAM_STR);
		$stmt->bindParam(":griver_4", $griver_4, PDO::PARAM_STR);
		$stmt->bindParam(":Tipo_Unidad", $Tipo_Unidad, PDO::PARAM_STR);
		$stmt->bindParam(":Tipo_carga", $Tipo_carga, PDO::PARAM_STR);
		$stmt->bindValue(":Alcohol_Resultado_Mayor004", $this->getAlcohol_Resultado_Mayor(), $this->getAlcohol_Resultado_Mayor() !== null ? PDO::PARAM_INT : PDO::PARAM_NULL);
		$stmt->bindValue(":Drogas_Positivo", $this->getDrogas_Positivo(), $this->getDrogas_Positivo() !== null ? PDO::PARAM_INT : PDO::PARAM_NULL);
		$stmt->bindValue(":Se_Nego_Prueba", $this->getSe_Nego_Prueba(), $this->getSe_Nego_Prueba() !== null ? PDO::PARAM_INT : PDO::PARAM_NULL);
		$stmt->bindValue(":Violacion_Regulaciones_DOT", $this->getViolacion_Regulaciones_DOT(), $this->getViolacion_Regulaciones_DOT() !== null ? PDO::PARAM_INT : PDO::PARAM_NULL);
		$stmt->bindValue(":Reporte_Violacion_Empleador_Previo", $this->getReporte_Violacion_Empleador_Previo(), $this->getReporte_Violacion_Empleador_Previo() !== null ? PDO::PARAM_INT : PDO::PARAM_NULL);
       $stmt->bindValue(":dotNumberCharger", $dotNumberCharger, $dotNumberCharger !== null ? PDO::PARAM_STR : PDO::PARAM_NULL);


		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}

	public function delete()
	{
		$result = false;

		$Candidato = $this->getCandidato();
		$Renglon = $this->getRenglon();

		$stmt = $this->db->prepare("DELETE FROM rh_Candidatos_Laborales WHERE Candidato=:Candidato AND Renglon=:Renglon");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Renglon", $Renglon, PDO::PARAM_INT);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}


	public function updateRenglon($RenglonCambio)
	{
		$result = false;

		$Candidato = $this->getCandidato();
		$Renglon = $this->getRenglon();

		$stmt = $this->db->prepare("UPDATE rh_Candidatos_Laborales SET Renglon=:RenglonCambio  WHERE Candidato=:Candidato AND Renglon=:Renglon");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Renglon", $Renglon, PDO::PARAM_INT);
		$stmt->bindParam(":RenglonCambio", $RenglonCambio, PDO::PARAM_INT);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}

	public function duplicate($duplicado)
	{
		$result = false;

		$Candidato = $this->getCandidato();
		$Folio = $duplicado;

		$stmt = $this->db->prepare("INSERT INTO rh_Candidatos_Laborales (Candidato, Renglon, Empresa, Giro, Domicilio, Telefono, Fecha_Ingreso, Fecha_Baja, Puesto_Inicial, Puesto_Final, Jefe, Puesto_Jefe, Motivo_Separacion, Recontratable, Recontratable_PorQue, Informante, Calif, Dopaje, Sindicalizado, Sindicato, Comite_Sindical, Puesto_Sindical, Funciones_Sindicato, Tiempo_Sindicato, Sitio_Web, Correo, Puesto_Informante, Razon_Social,Tipo_Recision, pregunta_noviable_1, pregunta_noviable_2, pregunta_noviable_3, pregunta_noviable_4, pregunta_noviable_5, pregunta_noviable_6, pregunta_viableobs_1, pregunta_viableobs_2, pregunta_viableobs_3, pregunta_viableobs_4, pregunta_viable_1, pregunta_viable_2, Estado_empleo, Salario,Comentarios,Comentario_Ejecutivo)
									SELECT 	:Candidato, Renglon, Empresa, Giro, Domicilio, Telefono, Fecha_Ingreso, Fecha_Baja, Puesto_Inicial, Puesto_Final, Jefe, Puesto_Jefe, Motivo_Separacion, Recontratable, Recontratable_PorQue, Informante,Calif, Dopaje, Sindicalizado, Sindicato, Comite_Sindical, Puesto_Sindical, Funciones_Sindicato, Tiempo_Sindicato, Sitio_Web, Correo, Puesto_Informante, Razon_Social, Tipo_Recision, pregunta_noviable_1, pregunta_noviable_2, pregunta_noviable_3, pregunta_noviable_4, pregunta_noviable_5, pregunta_noviable_6, pregunta_viableobs_1, pregunta_viableobs_2, pregunta_viableobs_3, pregunta_viableobs_4, pregunta_viable_1, pregunta_viable_2, Estado_empleo, Salario,Comentarios,Comentario_Ejecutivo
									FROM 	rh_Candidatos_Laborales 
									WHERE 	Candidato = :Folio");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Folio", $Folio, PDO::PARAM_INT);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}


	public function createEmpleoIsela()
	{
		$result = false;

		$Renglon = $this->getRenglonMax() + 1;
		$Candidato = $this->getCandidato();
		$Empresa = $this->getEmpresa();
		$Fecha_Ingreso = $this->getFecha_Ingreso();
		$Fecha_Baja = $this->getFecha_Baja();
		$Salario = $this->getSalario();
		$Estado_empleo = $this->getEstado_empleo();

		$Empresa_isela = $this->getEmpresa_isela();
		$Fecha_Ingreso_isela = $this->getFecha_Ingreso_isela();
		$Fecha_Baja_isela = $this->getFecha_Baja_isela();
		$Status = $this->getStatus();





		$stmt = $this->db->prepare("INSERT INTO rh_Candidatos_Laborales (Candidato, Renglon, Empresa,Fecha_Ingreso, Fecha_Baja,Salario ,Estado_empleo,Empresa_isela,Fecha_Ingreso_isela,Fecha_Baja_isela,Status)
		VALUES (:Candidato, :Renglon, :Empresa,  :Fecha_Ingreso, :Fecha_Baja,:Salario ,:Estado_empleo,:Empresa_isela,:Fecha_Ingreso_isela,:Fecha_Baja_isela,:Status)");

		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Renglon", $Renglon, PDO::PARAM_INT);
		$stmt->bindParam(":Empresa", $Empresa, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_Ingreso", $Fecha_Ingreso, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_Baja", $Fecha_Baja, PDO::PARAM_STR);
		$stmt->bindParam(":Salario", $Salario, PDO::PARAM_STR);
		$stmt->bindParam(":Estado_empleo", $Estado_empleo, PDO::PARAM_STR);

		$stmt->bindParam(":Empresa_isela", $Empresa_isela, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_Ingreso_isela", $Fecha_Ingreso_isela, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_Baja_isela", $Fecha_Baja_isela, PDO::PARAM_STR);
		$stmt->bindParam(":Status", $Status, PDO::PARAM_STR);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
			$this->setRenglon($Renglon);
		}
		return $result;
	}

	public function updateEmpleoIsela($Renglon)
	{
		$result = false;

		$Candidato = $this->getCandidato();
		$Fecha_Baja = $this->getFecha_Baja();
		$Fecha_Baja_isela = $this->getFecha_Baja_isela();

		$stmt = $this->db->prepare("UPDATE	rh_Candidatos_Laborales
										SET Fecha_Baja = :Fecha_Baja, 
											Fecha_Baja_isela = :Fecha_Baja_isela,
											Estado_empleo = :Estado_empleo
									WHERE 	Candidato = :Candidato
									AND 	Renglon = :Renglon
									AND		ISNULL(Fecha_Baja_isela, '') = '' ");

		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Renglon", $Renglon, PDO::PARAM_INT);
		$stmt->bindParam(":Fecha_Baja", $Fecha_Baja, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_Baja_isela", $Fecha_Baja_isela, PDO::PARAM_STR);
		$stmt->bindParam(":Estado_empleo", $Estado_empleo, PDO::PARAM_STR);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}

	public function createEmpleo()
	{
		$result = false;

		$Renglon = $this->getRenglonMax() + 1;
		$Candidato = $this->getCandidato();
		$Empresa = $this->getEmpresa();
		$Fecha_Ingreso = $this->getFecha_Ingreso();
		$Fecha_Baja = $this->getFecha_Baja();
		$Salario = $this->getSalario();
		$Estado_empleo = $this->getEstado_empleo();

		$stmt = $this->db->prepare("INSERT INTO rh_Candidatos_Laborales (Candidato, Renglon, Empresa,Fecha_Ingreso, Fecha_Baja,Salario ,Estado_empleo)
		VALUES (:Candidato, :Renglon, :Empresa,  :Fecha_Ingreso, :Fecha_Baja,:Salario ,:Estado_empleo)");

		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Renglon", $Renglon, PDO::PARAM_INT);
		$stmt->bindParam(":Empresa", $Empresa, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_Ingreso", $Fecha_Ingreso, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_Baja", $Fecha_Baja, PDO::PARAM_STR);
		$stmt->bindParam(":Salario", $Salario, PDO::PARAM_STR);
		$stmt->bindParam(":Estado_empleo", $Estado_empleo, PDO::PARAM_STR);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
			$this->setRenglon($Renglon);
		}
		return $result;
	}

	public function getAll_SP()
	{

		$Candidato = $this->getCandidato();
		$procedure = 'sp_Calculo_RegistrosLaborales';

		$stmt = $this->db->prepare("{CALL $procedure (:Candidato)}");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->execute();

		$servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
		return $servicios;
	}

	public function deleteAll()
	{
		$result = false;

		$stmt = $this->db->prepare("DELETE top(15) FROM rh_Candidatos_Laborales WHERE Candidato=:Candidato  and (Telefono=NULL or Telefono=' ')  ");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}

	public function getRegistrosReporte()
	{

		$Candidato = $this->getCandidato();
		$procedure = 'sp_Calculo_RegistrosLaborales_Reporte';

		$stmt = $this->db->prepare("{CALL $procedure (:Candidato)}");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->execute();

		$servicios = $stmt->fetchAll();
		return $servicios;
	}


	public function buscarEmpleador()
	{
		$Candidato = $this->getCandidato();
		$empresa = $this->getEmpresa();
		$fecha_ingreso = $this->getFecha_Ingreso();

		$stmt = $this->db->prepare("SELECT 	top(1) * 
									FROM 	rh_Candidatos_Laborales 
									WHERE 	REPLACE(dbo.fn_NormalizarEmpresa(ISNULL(Empresa_isela, Empresa)), ' ', '') = REPLACE(dbo.fn_NormalizarEmpresa(:empresa), ' ', '')
									AND 	Candidato = :Candidato 
									AND 	Fecha_Ingreso = :Fecha_Ingreso");

		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":empresa", $empresa, PDO::PARAM_INT);
		$stmt->bindParam(":Fecha_Ingreso", $fecha_ingreso, PDO::PARAM_INT);

		$stmt->execute();
		$resultado = $stmt->fetchObject();
		return $resultado;
	}

	public function createReferencia()
	{
		$result = false;

		$Renglon = $this->getRenglonMax() + 1;
		$Candidato = $this->getCandidato();
		$Empresa = $this->getEmpresa();
		//$Correo = $this->getCorreo();
		$Telefono = $this->getTelefono();
		$Sitio_Web = $this->getSitio_Web();
		$Razon_Social = $this->getRazon_Social();
		$Fecha_Ingreso = $this->getFecha_Ingreso();
		$Fecha_Baja = $this->getFecha_Baja();
		$Comentario_Mensaje = $this->getComentario_Mensaje();
		$ID_Documento = $this->getID_Documento();
		$Ejecutivo_Referencia = $this->getEjecutivo_Referencia();

		$stmt = $this->db->prepare("INSERT INTO rh_Candidatos_Laborales (Candidato, Renglon, Empresa, Fecha_Ingreso, Fecha_Baja, /*Correo,*/ Telefono, Sitio_Web, Razon_Social, Comentario_Mensaje, ID_Documento, Ejecutivo_Referencia, Fecha_Envio)
									VALUES (:Candidato, :Renglon, :Empresa, :Fecha_Ingreso, :Fecha_Baja, /*:Correo,*/ :Telefono, :Sitio_Web, :Razon_Social, :Comentario_Mensaje, :ID_Documento, :Ejecutivo_Referencia, GETDATE())");

		$stmt->bindParam(":Empresa", $Empresa, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_Ingreso", $Fecha_Ingreso, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_Baja", $Fecha_Baja, PDO::PARAM_STR);
		//$stmt->bindParam(":Correo", $Correo, PDO::PARAM_STR);
		$stmt->bindParam(":Telefono", $Telefono, PDO::PARAM_STR);
		$stmt->bindParam(":Sitio_Web", $Sitio_Web, PDO::PARAM_STR);
		$stmt->bindParam(":Razon_Social", $Razon_Social, PDO::PARAM_STR);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Renglon", $Renglon, PDO::PARAM_INT);
		$stmt->bindParam(":Comentario_Mensaje", $Comentario_Mensaje, PDO::PARAM_STR);
		$stmt->bindParam(":ID_Documento", $ID_Documento, PDO::PARAM_INT);
		$stmt->bindParam(":Ejecutivo_Referencia", $Ejecutivo_Referencia, PDO::PARAM_STR);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
			$this->setRenglon($Renglon);
		}
		return $result;
	}

	public function updateReferencia()
	{
		$result = false;

		$Renglon = $this->getRenglon();
		$Candidato = $this->getCandidato();
		$Empresa = $this->getEmpresa();
		//$Correo = $this->getCorreo();
		$Telefono = $this->getTelefono();
		$Sitio_Web = $this->getSitio_Web();
		$Razon_Social = $this->getRazon_Social();
		$Fecha_Ingreso = $this->getFecha_Ingreso();
		$Fecha_Baja = $this->getFecha_Baja();
		$Comentario_Mensaje = $this->getComentario_Mensaje();
		$ID_Documento = $this->getID_Documento();
		$Ejecutivo_Referencia = $this->getEjecutivo_Referencia();

		$stmt = $this->db->prepare("UPDATE rh_Candidatos_Laborales
									SET 	Empresa = :Empresa, 
											Fecha_Ingreso = :Fecha_Ingreso, 
											Fecha_Baja = :Fecha_Baja, 
										--	Correo = :Correo,
											Telefono = :Telefono,
											Sitio_Web = :Sitio_Web,
											Razon_Social = :Razon_Social,
											Comentario_Mensaje = :Comentario_Mensaje,
											ID_Documento = :ID_Documento,
											Ejecutivo_Referencia = ISNULL(:Ejecutivo_Referencia, Ejecutivo_Referencia),
											Fecha_Envio	= GETDATE()
									WHERE 	Candidato = :Candidato
									AND 	Renglon = :Renglon");
		$stmt->bindParam(":Empresa", $Empresa, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_Ingreso", $Fecha_Ingreso, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_Baja", $Fecha_Baja, PDO::PARAM_STR);
		//$stmt->bindParam(":Correo", $Correo, PDO::PARAM_STR);
		$stmt->bindParam(":Telefono", $Telefono, PDO::PARAM_STR);
		$stmt->bindParam(":Sitio_Web", $Sitio_Web, PDO::PARAM_STR);
		$stmt->bindParam(":Razon_Social", $Razon_Social, PDO::PARAM_STR);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Renglon", $Renglon, PDO::PARAM_INT);
		$stmt->bindParam(":Comentario_Mensaje", $Comentario_Mensaje, PDO::PARAM_STR);
		$stmt->bindParam(":ID_Documento", $ID_Documento, PDO::PARAM_INT);
		$stmt->bindParam(":Ejecutivo_Referencia", $Ejecutivo_Referencia, PDO::PARAM_STR);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}

	public function ReferenciasLaboralesPendientes()
	{

		$procedure = 'sp_ReenvioReferenciasLaborales';

		$stmt = $this->db->prepare("{CALL $procedure}");

		$stmt->execute();
		$resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
		return $resultado;
	}

	public function updateEjecutivoReferencia()
	{

		$result = false;

		$Renglon = $this->getRenglon();
		$Candidato = $this->getCandidato();
		$Ejecutivo_Referencia = $this->getEjecutivo_Referencia();

		$stmt = $this->db->prepare("UPDATE 	rh_Candidatos_Laborales
									SET 	Ejecutivo_Referencia = :Ejecutivo_Referencia
									WHERE 	Candidato = :Candidato
									AND 	Renglon = :Renglon");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Renglon", $Renglon, PDO::PARAM_INT);
		$stmt->bindParam(":Ejecutivo_Referencia", $Ejecutivo_Referencia, PDO::PARAM_STR);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}

	public function getComenatriosReferencias()
	{

		$Candidato = $this->getCandidato();

		$stmt = $this->db->prepare("SELECT	RL.Comentarios
									FROM	rh_Candidatos_Laborales	AS	RL
									WHERE	RL.Candidato = :Candidato
									AND		ISNULL(Comentarios, '') <> ''
									ORDER BY CASE WHEN RL.Fecha_Baja IS NULL OR RL.Fecha_Baja = '' THEN 0 ELSE 1 END, 
											RL.Fecha_Baja desc");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

		$stmt->execute();
		$resultado = $stmt->fetchAll();
		return $resultado;
	}

	public function getComenatrioGeneral()
	{

		$Candidato = $this->getCandidato();

		$stmt = $this->db->prepare("SELECT	RL.Comentario_General_il
									FROM	rh_Candidatos_Obs_Generales	AS	RL
									WHERE	RL.Candidato = :Candidato
									AND		ISNULL(Comentario_General_il, '') <> '' ");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

		$stmt->execute();
		$resultado = $stmt->fetchObject();
		return $resultado;
	}

	public function create_Viabilidad()
	{
		$result = false;

		$Candidato = $this->getCandidato();
		$Viabilidad = $this->getViabilidad();

		$stmt = $this->db->prepare("INSERT INTO rh_Candidatos_Obs_Generales(Candidato, Viabilidad)
									VALUES (:Candidato, :Viabilidad)");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
		$stmt->bindParam(":Viabilidad", $Viabilidad, PDO::PARAM_STR);
		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}



	public function updateFechas()
	{
		$Candidato = $this->getCandidato();
		$empresa = $this->getEmpresa();
		$Fecha_Ingreso = $this->getFecha_Ingreso();
		$Fecha_Baja = $this->getFecha_Baja();

		$stmt = $this->db->prepare("UPDATE rh_Candidatos_Laborales
									SET 	Fecha_Ingreso = :Fecha_Ingreso, 
											Fecha_Baja = :Fecha_Baja 
									WHERE 	Empresa=:empresa AND Candidato = :Candidato");

		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":empresa", $empresa, PDO::PARAM_INT);
		$stmt->bindParam(":Fecha_Ingreso", $Fecha_Ingreso, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_Baja", $Fecha_Baja, PDO::PARAM_STR);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}

	//buro
	public function createUtimaReferencia()
	{
		$result = false;

		$Renglon = $this->getRenglon();
		$Candidato = $this->getCandidato();
		$Empresa = $this->getEmpresa();
		$Telefono = $this->getTelefono();
		$Domicilio = $this->getDomicilio();
		$Estado = $this->getEstado();
		$Ciudad = $this->getCiudad();
		$Codigo_Postal = $this->getCodigo_Postal();

		$stmt = $this->db->prepare("INSERT INTO rh_Candidatos_Laborales (Candidato, Renglon, Empresa, Domicilio, Telefono, Estado, Ciudad, Codigo_Postal)
									VALUES (:Candidato, :Renglon, :Empresa, :Domicilio, :Telefono, :Estado, :Ciudad, :Codigo_Postal)");

		$stmt->bindParam(":Empresa", $Empresa, PDO::PARAM_STR);
		$stmt->bindParam(":Telefono", $Telefono, PDO::PARAM_STR);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Renglon", $Renglon, PDO::PARAM_INT);
		$stmt->bindParam(":Domicilio", $Domicilio, PDO::PARAM_STR);
		$stmt->bindParam(":Estado", $Estado, PDO::PARAM_STR);
		$stmt->bindParam(":Ciudad", $Ciudad, PDO::PARAM_STR);
		$stmt->bindParam(":Codigo_Postal", $Codigo_Postal, PDO::PARAM_INT);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
			$this->setRenglon($Renglon);
		}
		return $result;
	}


	public function update_referencia_buro()
	{
		$result = false;


		$Candidato = $this->getCandidato();
		$Empresa = $this->getEmpresa();
		$Telefono = $this->getTelefono();
		$Domicilio = $this->getDomicilio();
		$Estado = $this->getEstado();
		$Ciudad = $this->getCiudad();
		$Codigo_Postal = $this->getCodigo_Postal();

		$stmt = $this->db->prepare("UPDATE rh_Candidatos_Laborales
			SET 	Empresa = :Empresa, 
					Domicilio = :Domicilio, 
					Telefono = :Telefono, 
					Estado = :Estado,
					Ciudad = :Ciudad,
					Codigo_Postal = :Codigo_Postal
					
			WHERE 	Candidato = :Candidato");



		$stmt->bindParam(":Empresa", $Empresa, PDO::PARAM_STR);
		$stmt->bindParam(":Telefono", $Telefono, PDO::PARAM_STR);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Domicilio", $Domicilio, PDO::PARAM_STR);
		$stmt->bindParam(":Estado", $Estado, PDO::PARAM_STR);
		$stmt->bindParam(":Ciudad", $Ciudad, PDO::PARAM_STR);
		$stmt->bindParam(":Codigo_Postal", $Codigo_Postal, PDO::PARAM_INT);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}





	public function getReferenciasPorEmpresa()
	{


		$Candidato = $this->getCandidato();
		$Renglon = $this->getRenglon();


		$stmt = $this->db->prepare(" 

			WITH CandidatoBase AS (
													SELECT	Empresa_isela, Empresa
													FROM	rh_Candidatos_Laborales
													WHERE	candidato = :Candidato  AND Renglon = :Renglon
												)
												SELECT *
												FROM	rh_Candidatos_Laborales
												WHERE	Telefono IS NOT NULL
												AND     correo IS NOT NULL
												AND     Puesto_Informante IS NOT NULL
												AND     Empresa IS NOT NULL
												AND     Empresa <> ''


												AND     Puesto_Informante <> ''


												AND		correo LIKE '%@%._%'
												AND (	Empresa_isela LIKE '%' +  (SELECT Empresa_isela FROM CandidatoBase) + '%'
													OR	Empresa LIKE '%' + (SELECT Empresa FROM CandidatoBase)+'%'	)

											
									   ");



		$stmt->bindParam(":Renglon", $Renglon, PDO::PARAM_STR);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);


		$stmt->execute();

		$result = $stmt->fetchAll();


		return $result;
	}



	public function updateEliminarDatos()
	{

		$result = false;

		$Renglon = $this->getRenglon();
		$Candidato = $this->getCandidato();
		$stmt = $this->db->prepare("UPDATE TOP (1) rh_Candidatos_Laborales
									SET 
										Giro = '',
										Domicilio = '',
										Telefono = '',
										Puesto_Inicial = '',
										Puesto_Final = '',
										Jefe = '',
										Puesto_Jefe = '',
										Motivo_Separacion = '',
										Comentarios = '',
										Informante = '',
										Sitio_Web = '',
										Correo = '',
										Puesto_Informante = '',
										Comentario_Ejecutivo='',
										Tipo_Recision='',
										Ejecutivo_Referencia=0
									WHERE Candidato = :Candidato AND Renglon = :Renglon");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Renglon", $Renglon, PDO::PARAM_INT);

		$flag = $stmt->execute();

		return $flag;
	}

	public function Correos_ReferenciasLaborales()
	{

		$procedure = 'sp_Correos_ReferenciasLaborales';

		$stmt = $this->db->prepare("{CALL $procedure}");
		$stmt->execute();

		$servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
		return $servicios;
	}

	public function ReferenciasLab_Candidatos_AvisoPrivFirmado()
	{

		$procedure = 'sp_ReferenciasLab_Candidatos_AvisoPrivFirmado';

		$stmt = $this->db->prepare("{CALL $procedure}");
		$stmt->execute();

		$servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
		return $servicios;
	}

	public function updateReferenciaAutomaticas()
	{
		$result = false;

		$Renglon = $this->getRenglon();
		$Candidato = $this->getCandidato();

		$Ejecutivo_Referencia = $this->getEjecutivo_Referencia();

		$stmt = $this->db->prepare("UPDATE rh_Candidatos_Laborales
									SET		--Ejecutivo_Referencia = :Ejecutivo_Referencia,
											Fecha_Envio	= GETDATE()
									WHERE 	Candidato = :Candidato
									AND 	Renglon = :Renglon");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Renglon", $Renglon, PDO::PARAM_INT);
		//$stmt->bindParam(":Ejecutivo_Referencia", $Ejecutivo_Referencia, PDO::PARAM_STR);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}


	public function getreferenciasByIsela()
	{
		$Candidato = $this->getCandidato();

		$stmt = $this->db->prepare("SELECT 	top(3) l.*,
											e.Estado as id_estado,
											ID_Documento 
									FROM 	rh_Candidatos_Laborales l 
									LEFT JOIN 	rh_Candidatos_Laborales_Conceptos lc ON l.Candidato=lc.Candidato AND l.Renglon=lc.Renglon 
									LEFT JOIN 	General_Estados   e ON l.Estado=e.Estado   
									WHERE 	l.Candidato=:Candidato 
									AND 	Fecha_Baja_isela!='' ");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

		$stmt->execute();
		$fetch = $stmt->fetchAll();
		return $fetch;
	}
	public function getreferenciasByCooperacion()
	{
		$Candidato = $this->getCandidato();

		$stmt = $this->db->prepare("SELECT 	top(3) l.*,
											e.Estado as id_estado,
											ID_Documento 
									FROM 	rh_Candidatos_Laborales l 
									LEFT JOIN 	rh_Candidatos_Laborales_Conceptos lc ON l.Candidato=lc.Candidato AND l.Renglon=lc.Renglon 
									LEFT JOIN 	General_Estados   e ON l.Estado=e.Estado   
									WHERE 	l.Candidato=:Candidato 
									AND 	Fecha_Baja_isela!='' ");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

		$stmt->execute();
		$fetch = $stmt->fetchAll();
		return $fetch;
	}


	public function updateReferenciaCandidato()
	{
		$result = false;

		$Renglon = $this->getRenglon();
		$Candidato = $this->getCandidato();

		$Telefono = $this->getTelefono();

		$Puesto_Inicial = $this->getPuesto_Inicial();
		$Puesto_Final = $this->getPuesto_Final();
		$Jefe = $this->getJefe();
		$Puesto_Jefe = $this->getPuesto_Jefe();
		$Correo = $this->getCorreo();

		$Ejecutivo_Referencia = $this->getEjecutivo_Referencia();

		$stmt = $this->db->prepare("UPDATE top(1) rh_Candidatos_Laborales
									SET		Telefono = :Telefono,
											Puesto_Inicial	= :Puesto_Inicial,
											Puesto_Final	= :Puesto_Final,
											Jefe  = :Jefe,
											Puesto_Jefe  = :Puesto_Jefe,
											Ejecutivo_Referencia  = ISNULL(:Ejecutivo_Referencia, Ejecutivo_Referencia),
											Correo  = :Correo
									WHERE 	Candidato = :Candidato
									AND 	Renglon = :Renglon");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Renglon", $Renglon, PDO::PARAM_INT);
		$stmt->bindParam(":Telefono", $Telefono, PDO::PARAM_STR);
		$stmt->bindParam(":Puesto_Inicial", $Puesto_Inicial, PDO::PARAM_STR);
		$stmt->bindParam(":Puesto_Final", $Puesto_Final, PDO::PARAM_STR);
		$stmt->bindParam(":Jefe", $Jefe, PDO::PARAM_STR);
		$stmt->bindParam(":Puesto_Jefe", $Puesto_Jefe, PDO::PARAM_STR);
		$stmt->bindParam(":Correo", $Correo, PDO::PARAM_STR);
		$stmt->bindParam(":Ejecutivo_Referencia", $Ejecutivo_Referencia, PDO::PARAM_STR);


		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}



	public function createReferenciaCandidato()
	{
		$result = false;
		$Candidato = $this->getCandidato();
		$Renglon = $this->getRenglonMax() + 1;
		$Empresa = $this->getEmpresa();
		$Telefono = $this->getTelefono();
		$Fecha_Ingreso = $this->getFecha_Ingreso();
		$Fecha_Baja = $this->getFecha_Baja();
		$Puesto_Inicial = $this->getPuesto_Inicial();
		$Puesto_Final = $this->getPuesto_Final();
		$Jefe = $this->getJefe();
		$Puesto_Jefe = $this->getPuesto_Jefe();
		$Correo = $this->getCorreo();
		$prellenado_candidato = $this->getPrellenado_candidato();

		$Fecha_Ingreso_isela = $this->getFecha_Ingreso();
		$Fecha_Baja_isela = $this->getFecha_Baja();



		$stmt = $this->db->prepare("INSERT INTO rh_Candidatos_Laborales (Candidato, Renglon, Empresa,Telefono, Fecha_Ingreso, Fecha_Baja, Puesto_Inicial, Puesto_Final, Jefe, Puesto_Jefe, Correo,prellenado_candidato,Fecha_Ingreso_isela,Fecha_Baja_isela,Tipo_Empleo, status)
									VALUES (:Candidato, :Renglon, :Empresa,  :Telefono, :Fecha_Ingreso, :Fecha_Baja, :Puesto_Inicial, :Puesto_Final, :Jefe, :Puesto_Jefe, :Correo,:prellenado_candidato,:Fecha_Ingreso_isela,:Fecha_Baja_isela,'Informal', 2)");

		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Renglon", $Renglon, PDO::PARAM_INT);
		$stmt->bindParam(":Empresa", $Empresa, PDO::PARAM_STR);

		$stmt->bindParam(":Telefono", $Telefono, PDO::PARAM_STR);

		$stmt->bindParam(":Fecha_Ingreso", $Fecha_Ingreso, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_Baja", $Fecha_Baja, PDO::PARAM_STR);

		$stmt->bindParam(":Puesto_Inicial", $Puesto_Inicial, PDO::PARAM_STR);
		$stmt->bindParam(":Puesto_Final", $Puesto_Final, PDO::PARAM_STR);

		$stmt->bindParam(":Jefe", $Jefe, PDO::PARAM_STR);
		$stmt->bindParam(":Puesto_Jefe", $Puesto_Jefe, PDO::PARAM_STR);

		$stmt->bindParam(":Correo", $Correo, PDO::PARAM_STR);

		$stmt->bindParam(":prellenado_candidato", $prellenado_candidato, PDO::PARAM_INT);

		$stmt->bindParam(":Fecha_Ingreso_isela", $Fecha_Ingreso_isela, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_Baja_isela", $Fecha_Baja_isela, PDO::PARAM_STR);


		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
			$this->setRenglon($Renglon);
		}
		return $result;
	}

	public function saveFormularioServiciosTerrestres($json)
	{

		$result = false;

		$Candidato = $this->getCandidato();
		$Renglon = $this->getRenglon();

		$stmt = $this->db->prepare("UPDATE 	rh_Candidatos_Laborales
									SET 	Formulario_ServiciosTerrestres = :json
									WHERE 	Candidato = :Candidato
									AND 	Renglon = :Renglon");

		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Renglon", $Renglon, PDO::PARAM_INT);
		$stmt->bindParam(":json", $json, PDO::PARAM_STR);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}



	public function createReferenciaLaboralEntrevistador()
	{
		$result = false;

		$Renglon = $this->getRenglonMax() + 1;
		$Candidato = $this->getCandidato();
		$Empresa = $this->getEmpresa();
		$Fecha_Ingreso = $this->getFecha_Ingreso();
		$Fecha_Baja = $this->getFecha_Baja();
		$Puesto_Inicial = $this->getPuesto_Inicial();
		$Puesto_Final = $this->getPuesto_Final();
		$Jefe = $this->getJefe();
		$Puesto_Jefe = $this->getPuesto_Jefe();
		$Telefono = $this->getTelefono();
		$Correo = $this->getCorreo();
		$prellenado_entrevistador = $this->getPrellenado_entrevistador();

		$Ciudad = $this->getCiudad();
		$Motivo_Separacion =	$this->getMotivo_Separacion();
		$Tipo_Recision =	$this->getTipo_Recision();
		$Comentario_Ejecutivo =	$this->getComentario_Ejecutivo();

		$Tipo_Unidad = $this->getTipo_Unidad_Operada();
		$Tipo_carga = $this->getTipo_Carga_Transportada();
		$Validacion_Datos_Cooperacion = $this->getValidacion_Datos_Cooperacion();

		$stmt = $this->db->prepare("INSERT INTO rh_Candidatos_Laborales (Candidato, Renglon, Empresa, Fecha_Ingreso, Fecha_Baja, Puesto_Inicial, Puesto_Final, Jefe, Puesto_Jefe, Telefono, Correo, prellenado_entrevistador,Tipo_Empleo,status,Ciudad,Motivo_Separacion,Tipo_Recision,Comentario_Ejecutivo,Tipo_Unidad_operada,Tipo_Carga_Transportada, Validacion_DatosCooperacion)
										VALUES (:Candidato, :Renglon, :Empresa, :Fecha_Ingreso, :Fecha_Baja, :Puesto_Inicial, :Puesto_Final, :Jefe, :Puesto_Jefe, :Telefono, :Correo, :prellenado_entrevistador,'Informal',2,:Ciudad,:Motivo_Separacion,:Tipo_Recision,:Comentario_Ejecutivo,:Tipo_Unidad,:Tipo_carga,:Validacion_Datos_Cooperacion)");

		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Renglon", $Renglon, PDO::PARAM_INT);
		$stmt->bindParam(":Empresa", $Empresa, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_Ingreso", $Fecha_Ingreso, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_Baja", $Fecha_Baja, PDO::PARAM_STR);
		$stmt->bindParam(":Puesto_Inicial", $Puesto_Inicial, PDO::PARAM_STR);
		$stmt->bindParam(":Puesto_Final", $Puesto_Final, PDO::PARAM_STR);
		$stmt->bindParam(":Jefe", $Jefe, PDO::PARAM_STR);
		$stmt->bindParam(":Puesto_Jefe", $Puesto_Jefe, PDO::PARAM_STR);
		$stmt->bindParam(":Telefono", $Telefono, PDO::PARAM_STR);
		$stmt->bindParam(":Correo", $Correo, PDO::PARAM_STR);
		$stmt->bindParam(":prellenado_entrevistador", $prellenado_entrevistador, PDO::PARAM_INT);

		$stmt->bindParam(":Ciudad", $Ciudad, PDO::PARAM_INT);
		$stmt->bindParam(":Motivo_Separacion", $Motivo_Separacion, PDO::PARAM_INT);
		$stmt->bindParam(":Tipo_Recision", $Tipo_Recision, PDO::PARAM_INT);
		$stmt->bindParam(":Comentario_Ejecutivo", $Comentario_Ejecutivo, PDO::PARAM_INT);

		$stmt->bindParam(":Tipo_Unidad", $Tipo_Unidad, PDO::PARAM_STR);
		$stmt->bindParam(":Tipo_carga", $Tipo_carga, PDO::PARAM_STR);
		$stmt->bindParam(":Validacion_Datos_Cooperacion", $Validacion_Datos_Cooperacion, PDO::PARAM_INT);




		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
			$this->setRenglon($Renglon);
		}
		return $result;
	}

	public function updateReferenciaLaboralEntrevistador()
	{
		$result = false;

		$Renglon = $this->getRenglon();
		$Candidato = $this->getCandidato();
		$Empresa = $this->getEmpresa();
		$Fecha_Ingreso = $this->getFecha_Ingreso();
		$Fecha_Baja = $this->getFecha_Baja();
		$Puesto_Inicial = $this->getPuesto_Inicial();
		$Puesto_Final = $this->getPuesto_Final();
		$Jefe = $this->getJefe();
		$Puesto_Jefe = $this->getPuesto_Jefe();
		$Telefono = $this->getTelefono();
		$Correo = $this->getCorreo();
		$prellenado_entrevistador = $this->getPrellenado_entrevistador();

		$Ciudad = $this->getCiudad();
		$Motivo_Separacion =	$this->getMotivo_Separacion();
		$Tipo_Recision =	$this->getTipo_Recision();
		$Comentario_Ejecutivo =	$this->getComentario_Ejecutivo();
		$Tipo_Unidad = $this->getTipo_Unidad_Operada();
		$Tipo_carga = $this->getTipo_Carga_Transportada();
		$Validacion_Datos_Cooperacion = $this->getValidacion_Datos_Cooperacion();



		$stmt = $this->db->prepare("UPDATE 	rh_Candidatos_Laborales
											SET	Empresa = :Empresa, 
												Fecha_Ingreso = :Fecha_Ingreso, 
												Fecha_Baja = :Fecha_Baja, 
												Puesto_Inicial = :Puesto_Inicial, 
												Puesto_Final = :Puesto_Final, 
												Jefe = :Jefe, 
												Puesto_Jefe = :Puesto_Jefe, 
												Telefono = :Telefono, 
												Correo = :Correo,
												prellenado_entrevistador = :prellenado_entrevistador,
												Ciudad = :Ciudad,
												Motivo_Separacion = :Motivo_Separacion,
												Tipo_Recision = :Tipo_Recision,
												Comentario_Ejecutivo = :Comentario_Ejecutivo,
												Tipo_Unidad_operada = :Tipo_Unidad,
												Tipo_Carga_Transportada = :Tipo_carga,
												Validacion_DatosCooperacion = :Validacion_Datos_Cooperacion
												
										WHERE 	Candidato = :Candidato 
										AND 	Renglon = :Renglon");

		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Renglon", $Renglon, PDO::PARAM_INT);
		$stmt->bindParam(":Empresa", $Empresa, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_Ingreso", $Fecha_Ingreso, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_Baja", $Fecha_Baja, PDO::PARAM_STR);
		$stmt->bindParam(":Puesto_Inicial", $Puesto_Inicial, PDO::PARAM_STR);
		$stmt->bindParam(":Puesto_Final", $Puesto_Final, PDO::PARAM_STR);
		$stmt->bindParam(":Jefe", $Jefe, PDO::PARAM_STR);
		$stmt->bindParam(":Puesto_Jefe", $Puesto_Jefe, PDO::PARAM_STR);
		$stmt->bindParam(":Telefono", $Telefono, PDO::PARAM_STR);
		$stmt->bindParam(":Correo", $Correo, PDO::PARAM_STR);
		$stmt->bindParam(":prellenado_entrevistador", $prellenado_entrevistador, PDO::PARAM_INT);

		$stmt->bindParam(":Ciudad", $Ciudad, PDO::PARAM_INT);
		$stmt->bindParam(":Motivo_Separacion", $Motivo_Separacion, PDO::PARAM_INT);
		$stmt->bindParam(":Tipo_Recision", $Tipo_Recision, PDO::PARAM_INT);
		$stmt->bindParam(":Comentario_Ejecutivo", $Comentario_Ejecutivo, PDO::PARAM_INT);

		$stmt->bindParam(":Tipo_Unidad", $Tipo_Unidad, PDO::PARAM_STR);
		$stmt->bindParam(":Tipo_carga", $Tipo_carga, PDO::PARAM_STR);
		$stmt->bindParam(":Validacion_Datos_Cooperacion", $Validacion_Datos_Cooperacion, PDO::PARAM_INT);


		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}

	// 🛠️ ════════════════════════════════════════════════════════🛠️

	public function updateSustitucionPatronal()
	{
		$result = false;
		$Renglon = $this->getRenglon();
		$Candidato = $this->getCandidato();
		$Empresa = $this->getEmpresa();

		$stmt = $this->db->prepare("UPDATE TOP(1) rh_Candidatos_Laborales
											SET		Empresa = :Empresa
 											WHERE Candidato = :Candidato AND Renglon = :Renglon");
		$stmt->bindParam(":Empresa", $Empresa, PDO::PARAM_STR);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Renglon", $Renglon, PDO::PARAM_INT);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}

	public function getResumen_ReferenciasLaborales()
	{

		$Candidato = $this->getCandidato();
		$procedure = 'sp_getResumen_ReferenciasLaborales';

		$stmt = $this->db->prepare("{CALL $procedure (:Candidato)}");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->execute();

		$servicios = $stmt->fetchObject();
		return $servicios;
	}

	public function deleteReferenciasLaborales()
	{
		$Candidato = $this->getCandidato();

		$stmt = $this->db->prepare("DELETE top(5) rh_Candidatos_Laborales WHERE Candidato = :Candidato");

		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}

	public function getMaxInactividad()
	{
		$Candidato = $this->getCandidato();

		$stmt = $this->db->prepare("SELECT 	ISNULL(MAX(ID), 0) AS ID 
									FROM 	rh_Candidatos_Periodos_Inactividad 
									WHERE 	Candidato = :Candidato");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

		$stmt->execute();
		$fetch = $stmt->fetchObject();
		return $fetch->ID;
	}

	public function getResumen_PeriodosInactividad()
	{
		$Candidato = $this->getCandidato();
		$stmt = $this->db->prepare("SELECT * FROM rh_Candidatos_Periodos_Inactividad WHERE Candidato = :Candidato AND Activo=1");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);

		$stmt->execute();
		$fetch = $stmt->fetchAll(PDO::FETCH_ASSOC);
		return $fetch;
	}

	public function getPeriodoInactividad()
	{
		$Candidato = $this->getCandidato();
		$IdInactividad = $this->getIdPeriodoInactividad();

		$stmt = $this->db->prepare("SELECT * FROM rh_Candidatos_Periodos_Inactividad WHERE Candidato = :Candidato AND ID = :ID AND Activo=1");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
		$stmt->bindParam(":ID", $IdInactividad, PDO::PARAM_STR);
		$stmt->execute();
		$fetch = $stmt->fetch(PDO::FETCH_ASSOC);
		return $fetch;
	}

	public function updatePeriodoInactividad()
	{
		$Candidato = $this->getCandidato();
		$IdInactividad = $this->getIdPeriodoInactividad();
		$FechaInicio = $this->getFecha_Ingreso();
		$FechaFin = $this->getFecha_Baja();
		$Comentarios = $this->getComentarios();
		$user = $_SESSION['identity']->username;

		$stmt = $this->db->prepare("UPDATE rh_Candidatos_Periodos_Inactividad SET Fecha_Inicio=:FechaInicio, Fecha_Fin=:FechaFin, Comentarios=:Comentarios, Usuario=:User, Fecha_Modificacion=GETDATE() WHERE Candidato=:Candidato AND ID=:ID AND Activo=1");
		$stmt->bindParam(":FechaInicio", $FechaInicio, PDO::PARAM_STR);
		$stmt->bindParam(":FechaFin", $FechaFin, PDO::PARAM_STR);
		$stmt->bindParam(":Comentarios", $Comentarios, PDO::PARAM_STR);
		$stmt->bindParam(":User", $user, PDO::PARAM_STR);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
		$stmt->bindParam(":ID", $IdInactividad, PDO::PARAM_STR);


		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}

	public function createPeriodoInactividad()
	{
		$user = $_SESSION['identity']->username;
		$Candidato = $this->getCandidato();
		$FechaInicio = $this->getFecha_Ingreso();
		$FechaFin = $this->getFecha_Baja();
		$Comentarios = $this->getComentarios();

		$stmt = $this->db->prepare("INSERT INTO rh_Candidatos_Periodos_Inactividad (Candidato, Fecha_Inicio, Fecha_Fin, Comentarios, Usuario, Creado_por) VALUES (:Candidato, :FechaInicio, :FechaFin, :Comentarios, :User, :CreadoPor)");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
		$stmt->bindParam(":FechaInicio", $FechaInicio, PDO::PARAM_STR);
		$stmt->bindParam(":FechaFin", $FechaFin, PDO::PARAM_STR);
		$stmt->bindParam(":Comentarios", $Comentarios, PDO::PARAM_STR);
		$stmt->bindParam(":User", $user, PDO::PARAM_STR);
		$stmt->bindParam(":CreadoPor", $user, PDO::PARAM_STR);


		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
			$this->setIdPeriodoInactividad($this->getMaxInactividad());
		}

		return $result;
	}

	public function deletePeriodoInactividad()
	{
		$IdPeriodoInactividad = $this->getIdPeriodoInactividad();
		$Candidato = $this->getCandidato();

		$stmt = $this->db->prepare("UPDATE rh_Candidatos_Periodos_Inactividad SET Activo=0 WHERE ID=:IdPeriodo AND Candidato=:Candidato");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
		$stmt->bindParam(":IdPeriodo", $IdPeriodoInactividad, PDO::PARAM_STR);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}

	public function getreferenciasEstudioIA()
	{
		$Candidato = $this->getCandidato();

		$stmt = $this->db->prepare("SELECT 	top(3) *
									FROM 	rh_Candidatos_Laborales 
									WHERE 	Candidato=:Candidato order by created_at desc");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

		$stmt->execute();
		$fetch = $stmt->fetchAll();
		return $fetch;
	}


	public function updateReferenciaLaboralBorrarComentario()
	{
		$result = false;
		$Renglon = $this->getRenglon();
		$Candidato = $this->getCandidato();

		$stmt = $this->db->prepare("UPDATE 	rh_Candidatos_Laborales
										SET	Comentarios = '',
											Ejecutivo_Referencia = 0
									WHERE 	Candidato = :Candidato 
									AND 	Renglon = :Renglon");

		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Renglon", $Renglon, PDO::PARAM_INT);
		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}

	public function insertCorreosFormulario()
	{
		$result = false;
		$Candidato = $this->getCandidato();
		$Renglon = $this->getRenglon();
		$correosFormulario = $this->getCorreos_Formulario();

		$stmt = $this->db->prepare("UPDATE rh_Candidatos_Laborales SET correos_formulario=:Correos WHERE Candidato = :Candidato AND Renglon = :Renglon");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Renglon", $Renglon, PDO::PARAM_INT);
		$stmt->bindParam(":Correos", $correosFormulario, PDO::PARAM_INT);

		$flag = $stmt->execute();
		if ($flag) {
			$result = true;
		}
		return $result;
	}

	public function getCorreosFormularioLaborales($toques = 1, $horaMin = 15, $horaMax = 17)
	{
		$stmt = $this->db->prepare("SELECT	L.correos_formulario, L.toques, L.Candidato, L.Renglon, L.Empresa,
											C.Nombres, C.Apellido_Paterno, C.Apellido_Materno
									FROM	rh_Candidatos_Laborales	as	L
									INNER JOIN	rh_Candidatos_Datos	as	C	ON L.Candidato = C.Candidato
									WHERE	L.Ejecutivo_Referencia NOT IN (1,2)
									AND		L.correos_formulario IS NOT NULL
									AND		L.toques = :toques
									AND		DATEDIFF(HH, L.Fecha_Envio, GETDATE()) between :horaMin and :horaMax");

		$stmt->bindParam(":toques", $toques, PDO::PARAM_INT);
		$stmt->bindParam(":horaMin", $horaMin, PDO::PARAM_INT);
		$stmt->bindParam(":horaMax", $horaMax, PDO::PARAM_INT);

		$stmt->execute();
		return $stmt->fetchAll(PDO::FETCH_ASSOC);
	}

	public function updateToquesReferenciaLaboral()
	{
		$result = false;
		$candidato = $this->getCandidato();
		$renglon = $this->getRenglon();
		$toques = $this->getToques();

		$stmt = $this->db->prepare("UPDATE rh_Candidatos_Laborales SET toques=:toques WHERE Candidato = :Candidato AND Renglon = :Renglon");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Renglon", $Renglon, PDO::PARAM_INT);
		$stmt->bindParam(":toques", $correosFormulario, PDO::PARAM_INT);

		$flag = $stmt->execute();
		if ($flag) {
			$result = true;
		}
		return $result;
	}



	public function getReferenciasNormalizadas()
	{
		$result = false;
		$Candidato = $this->getCandidato();

		$stmt = $this->db->prepare("SELECT	DISTINCT T.Empresa_Normalizada
									FROM	(	SELECT	dbo.fn_NormalizarEmpresa(Empresa_isela)	as Empresa_Normalizada
												FROM	rh_Candidatos_Laborales
												WHERE	Candidato = :Candidato2	--@candidato
												UNION ALL
												SELECT	dbo.fn_NormalizarEmpresa(Empresa) 	as Empresa_Normalizada
												FROM	rh_Candidatos_Laborales
												WHERE	Candidato = :Candidato) as	T	
									ORDER BY T.Empresa_Normalizada");

		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Candidato2", $Candidato, PDO::PARAM_INT);

		$stmt->execute();
		$result = $stmt->fetchAll();
		return $result;
	}
	
	public function EnvioFormulario_ReferenciasLaborales($toque = 1)
	{
		$procedure = 'sp_EnvioFormulario_ReferenciasLaborales';

		$stmt = $this->db->prepare("{CALL $procedure (:toque)}");
		$stmt->bindParam(":toque", $toque, PDO::PARAM_INT);
		$stmt->execute();

		$servicios = $stmt->fetchALL(PDO::FETCH_ASSOC);
		return $servicios;
	}
	
	public function update_ByReferencia()
	{
		$result = false;

		$Renglon = $this->getRenglon();
		$Candidato = $this->getCandidato();
		$Empresa = $this->getEmpresa();
		$Telefono = $this->getTelefono();
		$Fecha_Ingreso = $this->getFecha_Ingreso();
		$Fecha_Baja = $this->getFecha_Baja();
		$Puesto_Inicial = $this->getPuesto_Inicial();
		$Puesto_Final = $this->getPuesto_Final();
		$Jefe = $this->getJefe();
		$Puesto_Jefe = $this->getPuesto_Jefe();
		$Motivo_Separacion = $this->getMotivo_Separacion();
		$Recontratable = $this->getRecontratable();
		$Informante = $this->getInformante();
		$Sitio_Web = $this->getSitio_Web();
		$Correo = $this->getCorreo();
		$Puesto_Informante = $this->getPuesto_Informante();
		$Razon_Social = $this->getRazon_Social();
		$Tipo_Recision = $this->getTipo_Recision();
		$Ejecutivo_Referencia	= $this->getEjecutivo_Referencia();
		$Comentario_Ejecutivo = $this->getComentario_Ejecutivo();

		$stmt = $this->db->prepare("UPDATE rh_Candidatos_Laborales
									SET Empresa = :Empresa, 
										Telefono = :Telefono, 
										Fecha_Ingreso = :Fecha_Ingreso, 
										Fecha_Baja = :Fecha_Baja, 
										Puesto_Inicial = :Puesto_Inicial, 
										Puesto_Final = :Puesto_Final, 
										Jefe = :Jefe, 
										Puesto_Jefe = :Puesto_Jefe, 
										Motivo_Separacion = :Motivo_Separacion, 
										Recontratable = :Recontratable, 
										Informante = :Informante,
										Sitio_Web = :Sitio_Web,
										Puesto_Informante = :Puesto_Informante,
										Correo = :Correo,
										Razon_Social = :Razon_Social,
										Tipo_Recision=:Tipo_Recision,
										Ejecutivo_Referencia = :Ejecutivo_Referencia,
										Comentario_Ejecutivo = :Comentario_Ejecutivo,
										fecha_respuesta = GETDATE()
									WHERE 	Candidato = :Candidato
									AND 	Renglon = :Renglon");
		$stmt->bindParam(":Empresa", $Empresa, PDO::PARAM_STR);
		$stmt->bindParam(":Telefono", $Telefono, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_Ingreso", $Fecha_Ingreso, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_Baja", $Fecha_Baja, PDO::PARAM_STR);
		$stmt->bindParam(":Puesto_Inicial", $Puesto_Inicial, PDO::PARAM_STR);
		$stmt->bindParam(":Puesto_Final", $Puesto_Final, PDO::PARAM_STR);
		$stmt->bindParam(":Jefe", $Jefe, PDO::PARAM_STR);
		$stmt->bindParam(":Puesto_Jefe", $Puesto_Jefe, PDO::PARAM_STR);
		$stmt->bindParam(":Motivo_Separacion", $Motivo_Separacion, PDO::PARAM_STR);
		$stmt->bindParam(":Recontratable", $Recontratable, PDO::PARAM_STR);
		$stmt->bindParam(":Informante", $Informante, PDO::PARAM_STR);
		$stmt->bindParam(":Sitio_Web", $Sitio_Web, PDO::PARAM_STR);
		$stmt->bindParam(":Puesto_Informante", $Puesto_Informante, PDO::PARAM_STR);
		$stmt->bindParam(":Correo", $Correo, PDO::PARAM_STR);
		$stmt->bindParam(":Razon_Social", $Razon_Social, PDO::PARAM_STR);
		$stmt->bindParam(":Tipo_Recision", $Tipo_Recision, PDO::PARAM_INT);
		$stmt->bindParam(":Ejecutivo_Referencia", $Ejecutivo_Referencia, PDO::PARAM_STR);
		$stmt->bindParam(":Comentario_Ejecutivo", $Comentario_Ejecutivo, PDO::PARAM_STR);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Renglon", $Renglon, PDO::PARAM_INT);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}

	public function EnvioFormulario_ReferenciasLaborales_Cuenta($toque = 2)
	{
		$procedure = 'sp_EnvioFormulario_ReferenciasLaborales_Cuenta';

		$stmt = $this->db->prepare("{CALL $procedure (:toque)}");
		$stmt->bindParam(":toque", $toque, PDO::PARAM_INT);
		$stmt->execute();

		$servicios = $stmt->fetchALL(PDO::FETCH_ASSOC);
		return $servicios;
	}
	
	public function Comentarios_ReferenciasLaborales()
	{
		$Candidato = $this->getCandidato();
		$procedure = 'sp_Comentarios_ReferenciasLaborales';

		$stmt = $this->db->prepare("{CALL $procedure (:Candidato)}");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->execute();

		$servicios = $stmt->fetchALL(PDO::FETCH_ASSOC);
		return $servicios;
	}
	
	public function getCartasLaboralesValidas()
	{
		$Candidato = $this->getCandidato();

		$stmt = $this->db->prepare("SELECT 	COUNT(*) AS Total_Cartas 
									FROM 	dbo.fn_CartasLaboralesValidas(:Candidato)");

		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

		$stmt->execute();
		$result = $stmt->fetchAll();
		return $result;
	}
	
}

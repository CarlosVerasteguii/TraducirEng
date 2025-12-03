<?php

class Investigacion_Laboral
{

	private $Candidato;
	private $Circunstancias_Laborales;
	private $Proporciono_Datos_Empleos;
	private $Motivo_No_Proporciono_Datos;
	private $Demanda_Laboral;
	private $Motivo_Demanda;
	private $No_Empleos;
	private $Tiempo_Promedio_Empleos;

	private $Sindicalizado;
	private $Sindicato;
	private $Comite_Sindical;
	private $Puesto_Sindical;
	private $Funciones_Sindicato;
	private $Tiempo_Sindicato;
	private $Trabajo_Ternium;
	private $Alta_Ternium;
	private $Veto_Ternium;

	private $Positivo_Antidoping;
	private $Sustancia_Antidoping;
	private $Accidentes_Empresa;
	private $Abandono_Unidad;
	private $Familiar_Empresa;

	private $Reingreso;

	private $Laborando;
	private $Que_Empresa;
	private $Enterado_Puesto;
	private $Comparte_Datos;
	private $Estabilidad_laboral;
	private $Numero_Registros;
	private $Periodo_Inactividad;
	private $Periodo;
	private $Informacion_Compartida;
	private $Tipo_Informacion_Compartida;
	private $Cumplimiento_Validacion;
	private $Justificacion_Cumplimiento_Validacion;
	private $empleo_mas;
	private $Ausentismo;
	private $Abandono;
	private $Desempeno;
	private $Omitio_Empleo;
	
	private $Familiar_Empresa_relacion;
	private $Familiar_Empresa_relacion_puesto;

	private $db;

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

	public function getCircunstancias_Laborales()
	{
		return $this->Circunstancias_Laborales;
	}

	public function setCircunstancias_Laborales($Circunstancias_Laborales)
	{
		$this->Circunstancias_Laborales = $Circunstancias_Laborales;
	}

	public function getProporciono_Datos_Empleos()
	{
		return $this->Proporciono_Datos_Empleos;
	}

	public function setProporciono_Datos_Empleos($Proporciono_Datos_Empleos)
	{
		$this->Proporciono_Datos_Empleos = $Proporciono_Datos_Empleos;
	}

	public function getMotivo_No_Proporciono_Datos()
	{
		return $this->Motivo_No_Proporciono_Datos;
	}

	public function setMotivo_No_Proporciono_Datos($Motivo_No_Proporciono_Datos)
	{
		$this->Motivo_No_Proporciono_Datos = $Motivo_No_Proporciono_Datos;
	}

	public function getDemanda_Laboral()
	{
		return $this->Demanda_Laboral;
	}

	public function setDemanda_Laboral($Demanda_Laboral)
	{
		$this->Demanda_Laboral = $Demanda_Laboral;
	}

	public function getMotivo_Demanda()
	{
		return $this->Motivo_Demanda;
	}

	public function setMotivo_Demanda($Motivo_Demanda)
	{
		$this->Motivo_Demanda = $Motivo_Demanda;
	}

	public function getNo_Empleos()
	{
		return $this->No_Empleos;
	}

	public function setNo_Empleos($No_Empleos)
	{
		$this->No_Empleos = $No_Empleos;
	}

	public function getTiempo_Promedio_Empleos()
	{
		return $this->Tiempo_Promedio_Empleos;
	}

	public function setTiempo_Promedio_Empleos($Tiempo_Promedio_Empleos)
	{
		$this->Tiempo_Promedio_Empleos = $Tiempo_Promedio_Empleos;
	}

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

	public function getTrabajo_Ternium()
	{
		return $this->Trabajo_Ternium;
	}

	public function setTrabajo_Ternium($Trabajo_Ternium)
	{
		$this->Trabajo_Ternium = $Trabajo_Ternium;
	}

	public function getAlta_Ternium()
	{
		return $this->Alta_Ternium;
	}

	public function setAlta_Ternium($Alta_Ternium)
	{
		$this->Alta_Ternium = $Alta_Ternium;
	}

	public function getVeto_Ternium()
	{
		return $this->Veto_Ternium;
	}

	public function setVeto_Ternium($Veto_Ternium)
	{
		$this->Veto_Ternium = $Veto_Ternium;
	}

	public function getPositivo_Antidoping()
	{
		return $this->Positivo_Antidoping;
	}

	public function setPositivo_Antidoping($Positivo_Antidoping)
	{
		$this->Positivo_Antidoping = $Positivo_Antidoping;
	}

	public function getSustancia_Antidoping()
	{
		return $this->Sustancia_Antidoping;
	}

	public function setSustancia_Antidoping($Sustancia_Antidoping)
	{
		$this->Sustancia_Antidoping = $Sustancia_Antidoping;
	}

	public function getAccidentes_Empresa()
	{
		return $this->Accidentes_Empresa;
	}

	public function setAccidentes_Empresa($Accidentes_Empresa)
	{
		$this->Accidentes_Empresa = $Accidentes_Empresa;
	}

	public function getAbandono_Unidad()
	{
		return $this->Abandono_Unidad;
	}

	public function setAbandono_Unidad($Abandono_Unidad)
	{
		$this->Abandono_Unidad = $Abandono_Unidad;
	}

	public function getFamiliar_Empresa()
	{
		return $this->Familiar_Empresa;
	}

	public function setFamiliar_Empresa($Familiar_Empresa)
	{
		$this->Familiar_Empresa = $Familiar_Empresa;
	}

	public function getReingreso()
	{
		return $this->Reingreso;
	}

	public function setReingreso($Reingreso)
	{
		$this->Reingreso = $Reingreso;
	}

	public function getLaborando()
	{
		return $this->Laborando;
	}

	public function setLaborando($Laborando)
	{
		$this->Laborando = $Laborando;
	}

	public function getQue_Empresa()
	{
		return $this->Que_Empresa;
	}

	public function setQue_Empresa($Que_Empresa)
	{
		$this->Que_Empresa = $Que_Empresa;
	}

	public function getEnterado_Puesto()
	{
		return $this->Enterado_Puesto;
	}

	public function setEnterado_Puesto($Enterado_Puesto)
	{
		$this->Enterado_Puesto = $Enterado_Puesto;
	}

	public function getComparte_Datos()
	{
		return $this->Comparte_Datos;
	}

	public function setComparte_Datos($Comparte_Datos)
	{
		$this->Comparte_Datos = $Comparte_Datos;
	}

	public function getEstabilidad_laboral()
	{
		return $this->Estabilidad_laboral;
	}

	public function setEstabilidad_laboral($Estabilidad_laboral)
	{
		$this->Estabilidad_laboral = $Estabilidad_laboral;
	}

	public function getNumero_Registros()
	{
		return $this->Numero_Registros;
	}

	public function setNumero_Registros($Numero_Registros)
	{
		$this->Numero_Registros = $Numero_Registros;
	}

	public function getPeriodo_Inactividad()
	{
		return $this->Periodo_Inactividad;
	}

	public function setPeriodo_Inactividad($Periodo_Inactividad)
	{
		$this->Periodo_Inactividad = $Periodo_Inactividad;
	}

	public function getPeriodo()
	{
		return $this->Periodo;
	}

	public function setPeriodo($Periodo)
	{
		$this->Periodo = $Periodo;
	}

	public function getInformacion_Compartida()
	{
		return $this->Informacion_Compartida;
	}

	public function setInformacion_Compartida($Informacion_Compartida)
	{
		$this->Informacion_Compartida = $Informacion_Compartida;
	}

	public function getTipo_Informacion_Compartida()
	{
		return $this->Tipo_Informacion_Compartida;
	}

	public function setTipo_Informacion_Compartida($Tipo_Informacion_Compartida)
	{
		$this->Tipo_Informacion_Compartida = $Tipo_Informacion_Compartida;
	}

	public function getCumplimiento_Validacion()
	{
		return $this->Cumplimiento_Validacion;
	}

	public function setCumplimiento_Validacion($Cumplimiento_Validacion)
	{
		$this->Cumplimiento_Validacion = $Cumplimiento_Validacion;
	}

	public function getJustificacion_Cumplimiento_Validacion()
	{
		return $this->Justificacion_Cumplimiento_Validacion;
	}

	public function setJustificacion_Cumplimiento_Validacion($Justificacion_Cumplimiento_Validacion)
	{
		$this->Justificacion_Cumplimiento_Validacion = $Justificacion_Cumplimiento_Validacion;
	}

	public function getEmpleo_mas(){
		return $this->empleo_mas;
	}

	public function setEmpleo_mas($empleo_mas){
		$this->empleo_mas = $empleo_mas;
	}

	public function getAusentismo(){
		return $this->Ausentismo;
	}

	public function setAusentismo($Ausentismo){
		$this->Ausentismo = $Ausentismo;
	}

	public function getAbandono(){
		return $this->Abandono;
	}

	public function setAbandono($Abandono){
		$this->Abandono = $Abandono;
	}

	public function getDesempeno(){
		return $this->Desempeno;
	}

	public function setDesempeno($Desempeno){
		$this->Desempeno = $Desempeno;
	}

	public function getOmitio_Empleo(){
		return $this->Omitio_Empleo;
	}

	public function setOmitio_Empleo($Omitio_Empleo){
		$this->Omitio_Empleo = $Omitio_Empleo;
	}

	public function getFamiliar_Empresa_relacion(){
		return $this->Familiar_Empresa_relacion;
	}

	public function setFamiliar_Empresa_relacion($Familiar_Empresa_relacion){
		$this->Familiar_Empresa_relacion = $Familiar_Empresa_relacion;
	}

	public function getFamiliar_Empresa_relacion_puesto(){
		return $this->Familiar_Empresa_relacion_puesto;
	}

	public function setFamiliar_Empresa_relacion_puesto($Familiar_Empresa_relacion_puesto){
		$this->Familiar_Empresa_relacion_puesto = $Familiar_Empresa_relacion_puesto;
	}

	public function getOne()
	{
		$Candidato = $this->getCandidato();
		$stmt = $this->db->prepare(
			"SELECT * FROM Investigacion_Laboral WHERE Candidato=:Candidato"
		);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->execute();
		$fetch = $stmt->fetchObject();
		return $fetch;
	}

	public function create()
	{
		$result = false;

		$Candidato = $this->getCandidato();
		$Proporciono_Datos_Empleos = $this->getProporciono_Datos_Empleos();
		$Motivo_No_Proporciono_Datos = $this->getMotivo_No_Proporciono_Datos();
		$Demanda_Laboral = $this->getDemanda_Laboral();
		$Motivo_Demanda = $this->getMotivo_Demanda();
		$No_Empleos = $this->getNo_Empleos();
		$Circunstancias_Laborales = $this->getCircunstancias_Laborales();
		$Tiempo_Promedio_Empleos = $this->getTiempo_Promedio_Empleos();

		$Sindicalizado = $this->getSindicalizado();
		$Sindicato = $this->getSindicato();
		$Comite_Sindical = $this->getComite_Sindical();
		$Puesto_Sindical = $this->getPuesto_Sindical();
		$Funciones_Sindicato = $this->getFunciones_Sindicato();
		$Tiempo_Sindicato = $this->getTiempo_Sindicato();
		$Trabajo_Ternium = $this->getTrabajo_Ternium();
		$Alta_Ternium = $this->getAlta_Ternium();
		$Veto_Ternium = $this->getVeto_Ternium();

		$Positivo_Antidoping = $this->getPositivo_Antidoping();
		$Sustancia_Antidoping = $this->getSustancia_Antidoping();
		$Accidentes_Empresa = $this->getAccidentes_Empresa();
		$Abandono_Unidad = $this->getAbandono_Unidad();

		$Familiar_Empresa = $this->getFamiliar_Empresa();

		$Reingreso = $this->getReingreso();

		$Laborando = $this->getLaborando();
		$Que_Empresa = $this->getQue_Empresa();
		$Enterado_Puesto = $this->getEnterado_Puesto();
		$Comparte_Datos = $this->getComparte_Datos();
		$Estabilidad_laboral = $this->getEstabilidad_laboral();
		$Numero_Registros = $this->getNumero_Registros();
		$Periodo_Inactividad = $this->getPeriodo_Inactividad();
		$Periodo = $this->getPeriodo();
		$Informacion_Compartida = $this->getInformacion_Compartida();
		$Tipo_Informacion_Compartida = $this->getTipo_Informacion_Compartida();
		$Cumplimiento_Validacion = $this->getCumplimiento_Validacion();
		$Empleo_mas= $this->getEmpleo_mas();
		$Ausentismo= $this->getAusentismo();
		$Abandono= $this->getAbandono();
		$Desempeno= $this->getDesempeno();
		$Omitio_Empleo= $this->getOmitio_Empleo();
		$Familiar_Empresa_relacion= $this->getFamiliar_Empresa_relacion();
		$Familiar_Empresa_relacion_puesto= $this->getFamiliar_Empresa_relacion_puesto();
	
		
		
		$stmt = $this->db->prepare("INSERT INTO Investigacion_Laboral(Candidato, Proporciono_Datos_Empleos, Motivo_No_Proporciono_Datos, 
		Demanda_Laboral, Motivo_Demanda, No_Empleos, 
		Circunstancias_Laborales, Tiempo_Promedio_Empleos, Sindicalizado, 
		Sindicato,Comite_Sindical, Puesto_Sindical, 
		Funciones_Sindicato, Tiempo_Sindicato, Trabajo_Ternium,
		Alta_Ternium,Veto_Ternium, Positivo_Antidoping,
		Sustancia_Antidoping, Accidentes_Empresa, Abandono_Unidad,
		Familiar_Empresa,Reingreso,
		Laborando,Que_Empresa,Enterado_Puesto,
		Comparte_Datos,Estabilidad_laboral,Numero_Registros,
		Periodo_Inactividad,Periodo,Informacion_Compartida,
		Tipo_Informacion_Compartida,Cumplimiento_Validacion,
		Empleo_mas,Ausentismo,Abandono,
		Desempeno,Omitio_Empleo,Familiar_Empresa_relacion,Familiar_Empresa_relacion_puesto)
		VALUES (:Candidato,:Proporciono_Datos_Empleos, :Motivo_No_Proporciono_Datos, 
		:Demanda_Laboral, :Motivo_Demanda, :No_Empleos,  
		:Circunstancias_Laborales, :Tiempo_Promedio_Empleos, :Sindicalizado, 
		:Sindicato,	:Comite_Sindical, :Puesto_Sindical, 
		:Funciones_Sindicato, :Tiempo_Sindicato, :Trabajo_Ternium,
		:Alta_Ternium,:Veto_Ternium, :Positivo_Antidoping, 
		:Sustancia_Antidoping, :Accidentes_Empresa, :Abandono_Unidad,
		:Familiar_Empresa,:Reingreso,
		:Laborando,:Que_Empresa,:Enterado_Puesto,
		:Comparte_Datos,:Estabilidad_laboral,:Numero_Registros,
		:Periodo_Inactividad,:Periodo,:Informacion_Compartida,
		:Tipo_Informacion_Compartida,:Cumplimiento_Validacion,
		:Empleo_mas,:Ausentismo,:Abandono,
		:Desempeno,:Omitio_Empleo,:Familiar_Empresa_relacion,:Familiar_Empresa_relacion_puesto)");
		
	
	
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Proporciono_Datos_Empleos", $Proporciono_Datos_Empleos, PDO::PARAM_STR);
		$stmt->bindParam(":Motivo_No_Proporciono_Datos", $Motivo_No_Proporciono_Datos, PDO::PARAM_STR);
		$stmt->bindParam(":Demanda_Laboral", $Demanda_Laboral, PDO::PARAM_STR);
		$stmt->bindParam(":Motivo_Demanda", $Motivo_Demanda, PDO::PARAM_STR);
		$stmt->bindParam(":No_Empleos", $No_Empleos, PDO::PARAM_STR);
		$stmt->bindParam(":Circunstancias_Laborales", $Circunstancias_Laborales, PDO::PARAM_STR);
		$stmt->bindParam(":Tiempo_Promedio_Empleos", $Tiempo_Promedio_Empleos, PDO::PARAM_STR);
		$stmt->bindParam(":Sindicalizado", $Sindicalizado, PDO::PARAM_INT);
		$stmt->bindParam(":Sindicato", $Sindicato, PDO::PARAM_STR);
		$stmt->bindParam(":Comite_Sindical", $Comite_Sindical, PDO::PARAM_INT);
		$stmt->bindParam(":Puesto_Sindical", $Puesto_Sindical, PDO::PARAM_STR);
		$stmt->bindParam(":Funciones_Sindicato", $Funciones_Sindicato, PDO::PARAM_STR);
		$stmt->bindParam(":Tiempo_Sindicato", $Tiempo_Sindicato, PDO::PARAM_STR);
		$stmt->bindParam(":Trabajo_Ternium", $Trabajo_Ternium, PDO::PARAM_STR);
		$stmt->bindParam(":Alta_Ternium", $Alta_Ternium, PDO::PARAM_STR);
		$stmt->bindParam(":Veto_Ternium", $Veto_Ternium, PDO::PARAM_STR);
		$stmt->bindParam(":Positivo_Antidoping", $Positivo_Antidoping, PDO::PARAM_INT);
		$stmt->bindParam(":Sustancia_Antidoping", $Sustancia_Antidoping, PDO::PARAM_STR);
		$stmt->bindParam(":Accidentes_Empresa", $Accidentes_Empresa, PDO::PARAM_INT);
		$stmt->bindParam(":Abandono_Unidad", $Abandono_Unidad, PDO::PARAM_INT);
		$stmt->bindParam(":Familiar_Empresa", $Familiar_Empresa, PDO::PARAM_INT);
		$stmt->bindParam(":Reingreso", $Reingreso, PDO::PARAM_INT);
		

		$stmt->bindParam(":Laborando", $Laborando, PDO::PARAM_STR);
		$stmt->bindParam(":Que_Empresa", $Que_Empresa, PDO::PARAM_STR);
		$stmt->bindParam(":Enterado_Puesto", $Enterado_Puesto, PDO::PARAM_STR);
		$stmt->bindParam(":Comparte_Datos", $Comparte_Datos, PDO::PARAM_STR);
		$stmt->bindParam(":Estabilidad_laboral", $Estabilidad_laboral, PDO::PARAM_STR);
		$stmt->bindParam(":Numero_Registros", $Numero_Registros, PDO::PARAM_STR);
		$stmt->bindParam(":Periodo_Inactividad", $Periodo_Inactividad, PDO::PARAM_STR);
		$stmt->bindParam(":Periodo", $Periodo, PDO::PARAM_STR);
		$stmt->bindParam(":Informacion_Compartida", $Informacion_Compartida, PDO::PARAM_STR);
		$stmt->bindParam(":Tipo_Informacion_Compartida", $Tipo_Informacion_Compartida, PDO::PARAM_STR);
		$stmt->bindParam(":Cumplimiento_Validacion", $Cumplimiento_Validacion, PDO::PARAM_STR);
		$stmt->bindParam(":Empleo_mas", $Empleo_mas, PDO::PARAM_STR);
		$stmt->bindParam(":Ausentismo", $Ausentismo, PDO::PARAM_STR);
		$stmt->bindParam(":Abandono", $Abandono, PDO::PARAM_STR);
		$stmt->bindParam(":Desempeno", $Desempeno, PDO::PARAM_STR);
		$stmt->bindParam(":Omitio_Empleo", $Omitio_Empleo, PDO::PARAM_STR);
		$stmt->bindParam(":Familiar_Empresa_relacion", $Familiar_Empresa_relacion, PDO::PARAM_STR);
		$stmt->bindParam(":Familiar_Empresa_relacion_puesto", $Familiar_Empresa_relacion_puesto, PDO::PARAM_STR);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}

	public function update()
	{
		$result = false;

		$Candidato = $this->getCandidato();
		$Proporciono_Datos_Empleos = $this->getProporciono_Datos_Empleos();
		$Motivo_No_Proporciono_Datos = $this->getMotivo_No_Proporciono_Datos();
		$Demanda_Laboral = $this->getDemanda_Laboral();
		$Motivo_Demanda = $this->getMotivo_Demanda();
		$No_Empleos = $this->getNo_Empleos();
		$Tiempo_Promedio_Empleos = "";
		$Circunstancias_Laborales = $this->getCircunstancias_Laborales();
		$Alta_Ternium = $this->getAlta_Ternium();
		$Veto_Ternium = $this->getVeto_Ternium();

		$Sindicalizado = $this->getSindicalizado();
		$Sindicato = $this->getSindicato();
		$Comite_Sindical = $this->getComite_Sindical();
		$Puesto_Sindical = $this->getPuesto_Sindical();
		$Funciones_Sindicato = $this->getFunciones_Sindicato();
		$Tiempo_Sindicato = $this->getTiempo_Sindicato();
		$Trabajo_Ternium = $this->getTrabajo_Ternium();

		$Positivo_Antidoping = $this->getPositivo_Antidoping();
		$Sustancia_Antidoping = $this->getSustancia_Antidoping();
		$Accidentes_Empresa = $this->getAccidentes_Empresa();
		$Abandono_Unidad = $this->getAbandono_Unidad();

		$Familiar_Empresa = $this->getFamiliar_Empresa();
		$Reingreso = $this->getReingreso();

		$Laborando = $this->getLaborando();
		$Que_Empresa = $this->getQue_Empresa();
		$Enterado_Puesto = $this->getEnterado_Puesto();
		$Comparte_Datos = $this->getComparte_Datos();
		$Estabilidad_laboral = $this->getEstabilidad_laboral();
		$Numero_Registros = $this->getNumero_Registros();
		$Periodo_Inactividad = $this->getPeriodo_Inactividad();
		$Periodo = $this->getPeriodo();
		$Informacion_Compartida = $this->getInformacion_Compartida();
		$Tipo_Informacion_Compartida = $this->getTipo_Informacion_Compartida();
		$Cumplimiento_Validacion = $this->getCumplimiento_Validacion();

		$Empleo_mas= $this->getEmpleo_mas();
		$Ausentismo= $this->getAusentismo();
		$Abandono= $this->getAbandono();
		$Desempeno= $this->getDesempeno();
		$Omitio_Empleo= $this->getOmitio_Empleo();

		$Familiar_Empresa_relacion= $this->getFamiliar_Empresa_relacion();
		$Familiar_Empresa_relacion_puesto= $this->getFamiliar_Empresa_relacion_puesto();
	

			$stmt = $this->db->prepare("UPDATE Investigacion_Laboral
		SET Proporciono_Datos_Empleos=:Proporciono_Datos_Empleos
			,Motivo_No_Proporciono_Datos=:Motivo_No_Proporciono_Datos
			,Demanda_Laboral=:Demanda_Laboral
			,Motivo_Demanda=:Motivo_Demanda
			,No_Empleos=:No_Empleos
			,Tiempo_Promedio_Empleos=:Tiempo_Promedio_Empleos
			,Circunstancias_Laborales=:Circunstancias_Laborales
			,Sindicalizado = :Sindicalizado,
			Sindicato = :Sindicato,
			Comite_Sindical = :Comite_Sindical,
			Puesto_Sindical = :Puesto_Sindical,
			Funciones_Sindicato = :Funciones_Sindicato,
			Tiempo_Sindicato = :Tiempo_Sindicato,
			Trabajo_Ternium = :Trabajo_Ternium,
			Alta_Ternium = :Alta_Ternium,
			Veto_Ternium = :Veto_Ternium,
			Positivo_Antidoping = :Positivo_Antidoping,
			Sustancia_Antidoping = :Sustancia_Antidoping,
			Accidentes_Empresa = :Accidentes_Empresa,
			Abandono_Unidad = :Abandono_Unidad,
			Familiar_Empresa = :Familiar_Empresa,
			Reingreso = :Reingreso,
			Laborando=:Laborando,Que_Empresa=:Que_Empresa,Enterado_Puesto=:Enterado_Puesto,
			Comparte_Datos=:Comparte_Datos,Estabilidad_laboral=:Estabilidad_laboral,Numero_Registros=:Numero_Registros,
			Periodo_Inactividad=:Periodo_Inactividad,Periodo=:Periodo,Informacion_Compartida=:Informacion_Compartida,
			Tipo_Informacion_Compartida=:Tipo_Informacion_Compartida,Cumplimiento_Validacion=:Cumplimiento_Validacion,
			Empleo_mas=:Empleo_mas,Ausentismo=:Ausentismo,Abandono=:Abandono, Desempeno=:Desempeno,Omitio_Empleo=:Omitio_Empleo,
			Familiar_Empresa_relacion=:Familiar_Empresa_relacion,Familiar_Empresa_relacion_puesto=:Familiar_Empresa_relacion_puesto
		WHERE Candidato=:Candidato");

		$stmt->bindParam(":Proporciono_Datos_Empleos", $Proporciono_Datos_Empleos, PDO::PARAM_STR);
		$stmt->bindParam(":Motivo_No_Proporciono_Datos", $Motivo_No_Proporciono_Datos, PDO::PARAM_STR);
		$stmt->bindParam(":Demanda_Laboral", $Demanda_Laboral, PDO::PARAM_STR);
		$stmt->bindParam(":Motivo_Demanda", $Motivo_Demanda, PDO::PARAM_STR);
		$stmt->bindParam(":No_Empleos", $No_Empleos, PDO::PARAM_STR);
		$stmt->bindParam(":Tiempo_Promedio_Empleos", $Tiempo_Promedio_Empleos, PDO::PARAM_STR);
		$stmt->bindParam(":Circunstancias_Laborales", $Circunstancias_Laborales, PDO::PARAM_STR);
		$stmt->bindParam(":Sindicalizado", $Sindicalizado, PDO::PARAM_INT);
		$stmt->bindParam(":Sindicato", $Sindicato, PDO::PARAM_STR);
		$stmt->bindParam(":Comite_Sindical", $Comite_Sindical, PDO::PARAM_INT);
		$stmt->bindParam(":Puesto_Sindical", $Puesto_Sindical, PDO::PARAM_STR);
		$stmt->bindParam(":Funciones_Sindicato", $Funciones_Sindicato, PDO::PARAM_STR);
		$stmt->bindParam(":Tiempo_Sindicato", $Tiempo_Sindicato, PDO::PARAM_STR);
		$stmt->bindParam(":Trabajo_Ternium", $Trabajo_Ternium, PDO::PARAM_STR);
		$stmt->bindParam(":Alta_Ternium", $Alta_Ternium, PDO::PARAM_STR);
		$stmt->bindParam(":Veto_Ternium", $Veto_Ternium, PDO::PARAM_STR);
		$stmt->bindParam(":Positivo_Antidoping", $Positivo_Antidoping, PDO::PARAM_INT);
		$stmt->bindParam(":Sustancia_Antidoping", $Sustancia_Antidoping, PDO::PARAM_STR);
		$stmt->bindParam(":Accidentes_Empresa", $Accidentes_Empresa, PDO::PARAM_INT);
		$stmt->bindParam(":Abandono_Unidad", $Abandono_Unidad, PDO::PARAM_INT);
		$stmt->bindParam(":Familiar_Empresa", $Familiar_Empresa, PDO::PARAM_INT);
		$stmt->bindParam(":Reingreso", $Reingreso, PDO::PARAM_INT);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

	$stmt->bindParam(":Laborando", $Laborando, PDO::PARAM_INT);
		$stmt->bindParam(":Que_Empresa", $Que_Empresa, PDO::PARAM_INT);
		$stmt->bindParam(":Enterado_Puesto", $Enterado_Puesto, PDO::PARAM_INT);
$stmt->bindParam(":Comparte_Datos", $Comparte_Datos, PDO::PARAM_INT);
		$stmt->bindParam(":Estabilidad_laboral", $Estabilidad_laboral, PDO::PARAM_INT);
		$stmt->bindParam(":Numero_Registros", $Numero_Registros, PDO::PARAM_INT);
		$stmt->bindParam(":Periodo_Inactividad", $Periodo_Inactividad, PDO::PARAM_INT);
		$stmt->bindParam(":Periodo", $Periodo, PDO::PARAM_INT);
		$stmt->bindParam(":Informacion_Compartida", $Informacion_Compartida, PDO::PARAM_INT);
		$stmt->bindParam(":Tipo_Informacion_Compartida", $Tipo_Informacion_Compartida, PDO::PARAM_INT);
		$stmt->bindParam(":Cumplimiento_Validacion", $Cumplimiento_Validacion, PDO::PARAM_INT);
	$stmt->bindParam(":Empleo_mas", $Empleo_mas, PDO::PARAM_STR);
	$stmt->bindParam(":Ausentismo", $Ausentismo, PDO::PARAM_STR);
		$stmt->bindParam(":Abandono", $Abandono, PDO::PARAM_STR);
		$stmt->bindParam(":Desempeno", $Desempeno, PDO::PARAM_STR);
		$stmt->bindParam(":Omitio_Empleo", $Omitio_Empleo, PDO::PARAM_STR);
		$stmt->bindParam(":Familiar_Empresa_relacion", $Familiar_Empresa_relacion, PDO::PARAM_STR);
		$stmt->bindParam(":Familiar_Empresa_relacion_puesto", $Familiar_Empresa_relacion_puesto, PDO::PARAM_STR);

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

		$stmt = $this->db->prepare("INSERT INTO Investigacion_Laboral(Candidato, 
		Proporciono_Datos_Empleos, Motivo_No_Proporciono_Datos, 
		Demanda_Laboral, Motivo_Demanda, 
		No_Empleos, 
		Circunstancias_Laborales, Tiempo_Promedio_Empleos, Sindicalizado, Sindicato,
		Comite_Sindical, Puesto_Sindical, Funciones_Sindicato, Tiempo_Sindicato, Trabajo_Ternium)
		SELECT :Candidato, 
		Proporciono_Datos_Empleos, Motivo_No_Proporciono_Datos, 
		Demanda_Laboral, Motivo_Demanda, 
		No_Empleos,  
		Circunstancias_Laborales, Tiempo_Promedio_Empleos, Sindicalizado, Sindicato,
		Comite_Sindical, Puesto_Sindical, Funciones_Sindicato, Tiempo_Sindicato, Trabajo_Ternium FROM Investigacion_Laboral WHERE Candidato=:Folio");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Folio", $Folio, PDO::PARAM_INT);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}


	public function duplicateCharger($duplicado)
	{
		$result = false;

		$Candidato = $this->getCandidato();
		$Folio = $duplicado;

		$stmt = $this->db->prepare("INSERT INTO Investigacion_Laboral(Candidato, 
		Proporciono_Datos_Empleos, Motivo_No_Proporciono_Datos, 
		Demanda_Laboral, Motivo_Demanda, 
		No_Empleos, 
		Circunstancias_Laborales, Tiempo_Promedio_Empleos, Sindicalizado, Sindicato,
		Comite_Sindical, Puesto_Sindical, Funciones_Sindicato, Tiempo_Sindicato, Trabajo_Ternium,Laborando, Que_Empresa, Enterado_Puesto, Comparte_Datos, Estabilidad_laboral, Numero_Registros, Periodo_Inactividad, Periodo, Informacion_Compartida, Tipo_Informacion_Compartida, Cumplimiento_Validacion, Justificacion_Cumplimiento_Validacion, empleo_mas, Ausentismo, Abandono, Desempeno, Omitio_Empleo)
		SELECT :Candidato, 
		Proporciono_Datos_Empleos, Motivo_No_Proporciono_Datos, 
		Demanda_Laboral, Motivo_Demanda, 
		No_Empleos,  
		Circunstancias_Laborales, Tiempo_Promedio_Empleos, Sindicalizado, Sindicato,
		Comite_Sindical, Puesto_Sindical, Funciones_Sindicato, Tiempo_Sindicato, Trabajo_Ternium,Laborando, Que_Empresa, Enterado_Puesto, Comparte_Datos, Estabilidad_laboral, Numero_Registros, Periodo_Inactividad, Periodo, Informacion_Compartida, Tipo_Informacion_Compartida, Cumplimiento_Validacion, Justificacion_Cumplimiento_Validacion, empleo_mas, Ausentismo, Abandono, Desempeno, Omitio_Empleo
		 FROM Investigacion_Laboral WHERE Candidato=:Folio");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Folio", $Folio, PDO::PARAM_INT);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}
	
	public function  updateJustificacion()
	{

		$result = false;
		$Candidato = $this->getCandidato();
		$Justificacion_Cumplimiento_Validacion = $this->getJustificacion_Cumplimiento_Validacion();

		$stmt = $this->db->prepare("UPDATE Investigacion_Laboral SET Justificacion_Cumplimiento_Validacion=:Justificacion_Cumplimiento_Validacion WHERE Candidato=:Candidato");
		$stmt->bindParam(":Justificacion_Cumplimiento_Validacion", $Justificacion_Cumplimiento_Validacion, PDO::PARAM_INT);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);



		$flag = $stmt->execute();
		if ($flag) {
			$result = true;
		}
		return $result;
	}
	
}

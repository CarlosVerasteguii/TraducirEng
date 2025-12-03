<?php
class CandidatosObsGenerales
{


	private $Candidato;
	private $Sobre_Candidato;
	private $Sobre_Familia;
	private $Sobre_Casa;
	private $Documentacion;
	private $Entorno_Familiar;
	private $Entorno_Socioeconomico;
	private $Referencias_Laborales;
	private $Comentarios_Generales;
	private $Califica_como;
	private $Viable;
	private $Comentario_General_il;
	private $Sobre_Limpieza;

	private $Comentario_Demanda;
	private $Info_Proporcionada;
	private $Info_Confiable;
	private $Conclusiones_Entrevistador;
	private $Participacion_Candidato;
	private $Referencias_Vecinales;
	private $Viabilidad;

	private $Puntualidad;
	private $Naturalidad;
	private $Respuestas_Claras;

	private $Proporciona_Contacto;
	private $Informacion_Congruente;
	private $Factor_Riesgo;
	private $Cual_Factor_Riesgo;
	private $Estabilidad_Laboral;

	private $Puntualidad_justificacion;
	private $Documentacion_justificacion;
	private $Naturalidad_justificacion;
	private $Respuestas_Claras_justificacion;

	private $optimizacion;
	private $db;
	
	private $optimizacion_comentarios;
	private $optimizacion_viabilidad;

	private $Propio_Preg1;
	private $Propio_Preg2;
	private $Rentado_Preg1;
	private $Rentado_Preg2;
	private $Rentado_Preg3;
	private $Prestado_Preg1;
	private $Prestado_Preg2;
	private $Prestado_Preg3;
	private $Nivel_Viabilidad;
	
	private $bachoco_1;
	private $bachoco_datos_1;
	private $bachoco_2;
	private $bachoco_datos_2;
	private $bachoco_3;
	private $bachoco_datos_3;
	
	private $radecTeletrabajo_1;
	private $radecTeletrabajo_2;
	private $radecTeletrabajo_3;
	private $radecTeletrabajo_4;
	private $radecTeletrabajo_5;
	
		private $laborado_decasa;

		public function getLaborado_decasa(){
		return $this->laborado_decasa;
	}

	public function setLaborado_decasa($laborado_decasa){
		$this->laborado_decasa = $laborado_decasa;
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

	public function getSobre_Candidato()
	{
		return $this->Sobre_Candidato;
	}

	public function setSobre_Candidato($Sobre_Candidato)
	{
		$this->Sobre_Candidato = $Sobre_Candidato;
	}

	public function getSobre_Familia()
	{
		return $this->Sobre_Familia;
	}

	public function setSobre_Familia($Sobre_Familia)
	{
		$this->Sobre_Familia = $Sobre_Familia;
	}

	public function getSobre_Casa()
	{
		return $this->Sobre_Casa;
	}

	public function setSobre_Casa($Sobre_Casa)
	{
		$this->Sobre_Casa = $Sobre_Casa;
	}

	public function getDocumentacion()
	{
		return $this->Documentacion;
	}

	public function setDocumentacion($Documentacion)
	{
		$this->Documentacion = $Documentacion;
	}

	public function getEntorno_Familiar()
	{
		return $this->Entorno_Familiar;
	}

	public function setEntorno_Familiar($Entorno_Familiar)
	{
		$this->Entorno_Familiar = $Entorno_Familiar;
	}

	public function getEntorno_Socioeconomico()
	{
		return $this->Entorno_Socioeconomico;
	}

	public function setEntorno_Socioeconomico($Entorno_Socioeconomico)
	{
		$this->Entorno_Socioeconomico = $Entorno_Socioeconomico;
	}

	public function getReferencias_Laborales()
	{
		return $this->Referencias_Laborales;
	}

	public function setReferencias_Laborales($Referencias_Laborales)
	{
		$this->Referencias_Laborales = $Referencias_Laborales;
	}

	public function getComentarios_Generales()
	{
		return $this->Comentarios_Generales;
	}

	public function setComentarios_Generales($Comentarios_Generales)
	{
		$this->Comentarios_Generales = $Comentarios_Generales;
	}

	public function getCalifica_como()
	{
		return $this->Califica_como;
	}

	public function setCalifica_como($Califica_como)
	{
		$this->Califica_como = $Califica_como;
	}

	public function getViable()
	{
		return $this->Viable;
	}

	public function setViable($Viable)
	{
		$this->Viable = $Viable;
	}

	public function getComentario_General_il()
	{
		return $this->Comentario_General_il;
	}

	public function setComentario_General_il($Comentario_General_il)
	{
		$this->Comentario_General_il = $Comentario_General_il;
	}

	public function getSobre_Limpieza()
	{
		return $this->Sobre_Limpieza;
	}

	public function setSobre_Limpieza($Sobre_Limpieza)
	{
		$this->Sobre_Limpieza = $Sobre_Limpieza;
	}

	public function getComentario_Demanda()
	{
		return $this->Comentario_Demanda;
	}

	public function setComentario_Demanda($Comentario_Demanda)
	{
		$this->Comentario_Demanda = $Comentario_Demanda;
	}

	public function getInfo_Proporcionada()
	{
		return $this->Info_Proporcionada;
	}

	public function setInfo_Proporcionada($Info_Proporcionada)
	{
		$this->Info_Proporcionada = $Info_Proporcionada;
	}

	public function getInfo_Confiable()
	{
		return $this->Info_Confiable;
	}

	public function setInfo_Confiable($Info_Confiable)
	{
		$this->Info_Confiable = $Info_Confiable;
	}

	public function getConclusiones_Entrevistador()
	{
		return $this->Conclusiones_Entrevistador;
	}

	public function setConclusiones_Entrevistador($Conclusiones_Entrevistador)
	{
		$this->Conclusiones_Entrevistador = $Conclusiones_Entrevistador;
	}

	public function getParticipacion_Candidato()
	{
		return $this->Participacion_Candidato;
	}

	public function setParticipacion_Candidato($Participacion_Candidato)
	{
		$this->Participacion_Candidato = $Participacion_Candidato;
	}

	public function getReferencias_Vecinales()
	{
		return $this->Referencias_Vecinales;
	}

	public function setReferencias_Vecinales($Referencias_Vecinales)
	{
		$this->Referencias_Vecinales = $Referencias_Vecinales;
	}

	public function getViabilidad()
	{
		return $this->Viabilidad;
	}

	public function setViabilidad($Viabilidad)
	{
		$this->Viabilidad = $Viabilidad;
	}

	public function getPuntualidad()
	{
		return $this->Puntualidad;
	}

	public function setPuntualidad($Puntualidad)
	{
		$this->Puntualidad = $Puntualidad;
	}

	public function getNaturalidad()
	{
		return $this->Naturalidad;
	}

	public function setNaturalidad($Naturalidad)
	{
		$this->Naturalidad = $Naturalidad;
	}

	public function getRespuestas_Claras()
	{
		return $this->Respuestas_Claras;
	}

	public function setRespuestas_Claras($Respuestas_Claras)
	{
		$this->Respuestas_Claras = $Respuestas_Claras;
	}

	public function getProporciona_Contacto()
	{
		return $this->Proporciona_Contacto;
	}

	public function setProporciona_Contacto($Proporciona_Contacto)
	{
		$this->Proporciona_Contacto = $Proporciona_Contacto;
	}

	public function getInformacion_Congruente()
	{
		return $this->Informacion_Congruente;
	}

	public function setInformacion_Congruente($Informacion_Congruente)
	{
		$this->Informacion_Congruente = $Informacion_Congruente;
	}

	public function getFactor_Riesgo()
	{
		return $this->Factor_Riesgo;
	}

	public function setFactor_Riesgo($Factor_Riesgo)
	{
		$this->Factor_Riesgo = $Factor_Riesgo;
	}

	public function getCual_Factor_Riesgo()
	{
		return $this->Cual_Factor_Riesgo;
	}

	public function setCual_Factor_Riesgo($Cual_Factor_Riesgo)
	{
		$this->Cual_Factor_Riesgo = $Cual_Factor_Riesgo;
	}

	public function getEstabilidad_Laboral()
	{
		return $this->Estabilidad_Laboral;
	}

	public function setEstabilidad_Laboral($Estabilidad_Laboral)
	{
		$this->Estabilidad_Laboral = $Estabilidad_Laboral;
	}

	public function getPuntualidad_justificacion()
	{
		return $this->Puntualidad_justificacion;
	}

	public function setPuntualidad_justificacion($Puntualidad_justificacion)
	{
		$this->Puntualidad_justificacion = $Puntualidad_justificacion;
	}

	public function getDocumentacion_justificacion()
	{
		return $this->Documentacion_justificacion;
	}

	public function setDocumentacion_justificacion($Documentacion_justificacion)
	{
		$this->Documentacion_justificacion = $Documentacion_justificacion;
	}

	public function getNaturalidad_justificacion()
	{
		return $this->Naturalidad_justificacion;
	}

	public function setNaturalidad_justificacion($Naturalidad_justificacion)
	{
		$this->Naturalidad_justificacion = $Naturalidad_justificacion;
	}

	public function getRespuestas_Claras_justificacion()
	{
		return $this->Respuestas_Claras_justificacion;
	}

	public function setRespuestas_Claras_justificacion($Respuestas_Claras_justificacion)
	{
		$this->Respuestas_Claras_justificacion = $Respuestas_Claras_justificacion;
	}

	public function getOptimizacion()
	{
		return $this->optimizacion;
	}

	public function setOptimizacion($optimizacion)
	{
		$this->optimizacion = $optimizacion;
	}
	
		public function getOptimizacion_comentarios()
	{
		return $this->optimizacion_comentarios;
	}

	public function setOptimizacion_comentarios($optimizacion_comentarios)
	{
		$this->optimizacion_comentarios = $optimizacion_comentarios;
	}

	public function getOptimizacion_viabilidad()
	{
		return $this->optimizacion_viabilidad;
	}

	public function setOptimizacion_viabilidad($optimizacion_viabilidad)
	{
		$this->optimizacion_viabilidad = $optimizacion_viabilidad;
	}

	public function getPropio_Preg1(){
		return $this->Propio_Preg1;
	}

	public function setPropio_Preg1($Propio_Preg1){
		$this->Propio_Preg1 = $Propio_Preg1;
	}

	public function getPropio_Preg2(){
		return $this->Propio_Preg2;
	}

	public function setPropio_Preg2($Propio_Preg2){
		$this->Propio_Preg2 = $Propio_Preg2;
	}

	public function getRentado_Preg1(){
		return $this->Rentado_Preg1;
	}

	public function setRentado_Preg1($Rentado_Preg1){
		$this->Rentado_Preg1 = $Rentado_Preg1;
	}

	public function getRentado_Preg2(){
		return $this->Rentado_Preg2;
	}

	public function setRentado_Preg2($Rentado_Preg2){
		$this->Rentado_Preg2 = $Rentado_Preg2;
	}

	public function getRentado_Preg3(){
		return $this->Rentado_Preg3;
	}

	public function setRentado_Preg3($Rentado_Preg3){
		$this->Rentado_Preg3 = $Rentado_Preg3;
	}

	public function getPrestado_Preg1(){
		return $this->Prestado_Preg1;
	}

	public function setPrestado_Preg1($Prestado_Preg1){
		$this->Prestado_Preg1 = $Prestado_Preg1;
	}

	public function getPrestado_Preg2(){
		return $this->Prestado_Preg2;
	}

	public function setPrestado_Preg2($Prestado_Preg2){
		$this->Prestado_Preg2 = $Prestado_Preg2;
	}

	public function getPrestado_Preg3(){
		return $this->Prestado_Preg3;
	}

	public function setPrestado_Preg3($Prestado_Preg3){
		$this->Prestado_Preg3 = $Prestado_Preg3;
	}

	public function getNivel_Viabilidad(){
		return $this->Nivel_Viabilidad;
	}

	public function setNivel_Viabilidad($Nivel_Viabilidad){
		$this->Nivel_Viabilidad = $Nivel_Viabilidad;
	}
	
		public function getBachoco_1(){
	return $this->bachoco_1;
	}

	public function setBachoco_1($bachoco_1){
		$this->bachoco_1 = $bachoco_1;
	}

	public function getBachoco_datos_1(){
		return $this->bachoco_datos_1;
	}

	public function setBachoco_datos_1($bachoco_datos_1){
		$this->bachoco_datos_1 = $bachoco_datos_1;
	}

	public function getBachoco_2(){
		return $this->bachoco_2;
	}

	public function setBachoco_2($bachoco_2){
		$this->bachoco_2 = $bachoco_2;
	}

	public function getBachoco_datos_2(){
		return $this->bachoco_datos_2;
	}

	public function setBachoco_datos_2($bachoco_datos_2){
		$this->bachoco_datos_2 = $bachoco_datos_2;
	}

	public function getBachoco_3(){
		return $this->bachoco_3;
	}

	public function setBachoco_3($bachoco_3){
		$this->bachoco_3 = $bachoco_3;
	}

	public function getBachoco_datos_3(){
		return $this->bachoco_datos_3;
	}

	public function setBachoco_datos_3($bachoco_datos_3){
		$this->bachoco_datos_3 = $bachoco_datos_3;
	}
	
	public function getRadecTeletrabajo_1(){
		return $this->radecTeletrabajo_1;
	}

	public function setRadecTeletrabajo_1($radecTeletrabajo_1){
		$this->radecTeletrabajo_1 = $radecTeletrabajo_1;
	}

	public function getRadecTeletrabajo_2(){
		return $this->radecTeletrabajo_2;
	}

	public function setRadecTeletrabajo_2($radecTeletrabajo_2){
		$this->radecTeletrabajo_2 = $radecTeletrabajo_2;
	}

	public function getRadecTeletrabajo_3(){
		return $this->radecTeletrabajo_3;
	}

	public function setRadecTeletrabajo_3($radecTeletrabajo_3){
		$this->radecTeletrabajo_3 = $radecTeletrabajo_3;
	}

	public function getRadecTeletrabajo_4(){
		return $this->radecTeletrabajo_4;
	}

	public function setRadecTeletrabajo_4($radecTeletrabajo_4){
		$this->radecTeletrabajo_4 = $radecTeletrabajo_4;
	}

	public function getRadecTeletrabajo_5(){
		return $this->radecTeletrabajo_5;
	}

	public function setRadecTeletrabajo_5($radecTeletrabajo_5){
		$this->radecTeletrabajo_5 = $radecTeletrabajo_5;
	}


	public function getObservacionesPorCandidato()
	{
		$Candidato = $this->getCandidato();
		$stmt = $this->db->prepare(
			"SELECT * FROM rh_Candidatos_Obs_Generales WHERE Candidato=:Candidato"
		);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->execute();
		$observaciones = $stmt->fetchObject();
		return $observaciones;
	}
	
	public function getObservacionesPorCandidatoyDomicilio()
	{
		$Candidato = $this->getCandidato();
		$stmt = $this->db->prepare("SELECT 	O.*, 
											V.Domicilio_es,
											V.Tiempo_Viviendo
									from	rh_Candidatos_Obs_Generales as O 
									left join rh_Candidatos_Vivienda as V	on O.Candidato = V.Candidato 
									WHERE 	O.Candidato = :Candidato");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->execute();
		$observaciones = $stmt->fetchObject();
		return $observaciones;
	}

	public function createConclusiones()
	{
		$result = false;

		$Candidato = $this->getCandidato();
		$Sobre_Candidato = $this->getSobre_Candidato();
		$Sobre_Casa = $this->getSobre_Casa();
		$Conclusiones_Entrevistador = $this->getConclusiones_Entrevistador();
		$Participacion_Candidato = $this->getParticipacion_Candidato();
		$Entorno_Familiar = $this->getEntorno_Familiar();
		$Referencias_Vecinales = $this->getReferencias_Vecinales();
		$Viabilidad = $this->getViabilidad();

		$stmt = $this->db->prepare("INSERT INTO rh_Candidatos_Obs_Generales(Candidato, 
		Sobre_Candidato, Sobre_Casa, Conclusiones_Entrevistador, Participacion_Candidato, Entorno_Familiar, 
	Referencias_Vecinales, Viabilidad)
	VALUES (:Candidato,  :Sobre_Candidato, :Sobre_Casa, :Conclusiones_Entrevistador, :Participacion_Candidato, :Entorno_Familiar, 
	:Referencias_Vecinales, :Viabilidad)");
		$stmt->bindParam(":Sobre_Candidato", $Sobre_Candidato, PDO::PARAM_STR);
		$stmt->bindParam(":Sobre_Casa", $Sobre_Casa, PDO::PARAM_STR);
		$stmt->bindParam(":Conclusiones_Entrevistador", $Conclusiones_Entrevistador, PDO::PARAM_STR);
		$stmt->bindParam(":Participacion_Candidato", $Participacion_Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Entorno_Familiar", $Entorno_Familiar, PDO::PARAM_INT);
		$stmt->bindParam(":Referencias_Vecinales", $Referencias_Vecinales, PDO::PARAM_INT);
		$stmt->bindParam(":Viabilidad", $Viabilidad, PDO::PARAM_INT);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}

	public function updateConclusiones()
	{
		$result = false;

		$Candidato = $this->getCandidato();
		$Sobre_Candidato = $this->getSobre_Candidato();
		$Sobre_Casa = $this->getSobre_Casa();
		$Conclusiones_Entrevistador = $this->getConclusiones_Entrevistador();
		$Participacion_Candidato = $this->getParticipacion_Candidato();
		$Entorno_Familiar = $this->getEntorno_Familiar();
		$Referencias_Vecinales = $this->getReferencias_Vecinales();

		$stmt = $this->db->prepare("UPDATE rh_Candidatos_Obs_Generales
		SET Sobre_Candidato=:Sobre_Candidato
			,Sobre_Casa=:Sobre_Casa
			,Conclusiones_Entrevistador=:Conclusiones_Entrevistador
			,Participacion_Candidato=:Participacion_Candidato
			,Entorno_Familiar=:Entorno_Familiar
			,Referencias_Vecinales=:Referencias_Vecinales
		WHERE Candidato=:Candidato");
		$stmt->bindParam(":Sobre_Candidato", $Sobre_Candidato, PDO::PARAM_STR);
		$stmt->bindParam(":Sobre_Casa", $Sobre_Casa, PDO::PARAM_STR);
		$stmt->bindParam(":Conclusiones_Entrevistador", $Conclusiones_Entrevistador, PDO::PARAM_STR);
		$stmt->bindParam(":Participacion_Candidato", $Participacion_Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Entorno_Familiar", $Entorno_Familiar, PDO::PARAM_INT);
		$stmt->bindParam(":Referencias_Vecinales", $Referencias_Vecinales, PDO::PARAM_INT);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}

public function createComentariosGeneralesInv()
	{
		$result = false;

		$Candidato = $this->getCandidato();
		$Info_Proporcionada = $this->getInfo_Proporcionada();
		$Referencias_Laborales = $this->getReferencias_Laborales();
		$Info_Confiable = $this->getInfo_Confiable();
		$Comentario_General_il = $this->getComentario_General_il();
		$Viable = $this->getViable();
		$Proporciona_Contacto = $this->getProporciona_Contacto();
		$Informacion_Congruente = $this->getInformacion_Congruente();
		$Factor_Riesgo = $this->getFactor_Riesgo();
		$Cual_Factor_Riesgo = $this->getCual_Factor_Riesgo();
		$Estabilidad_Laboral = $this->getEstabilidad_Laboral();



		$bachoco_1 = $this->getBachoco_1();
		$bachoco_datos_1 = $this->getBachoco_datos_1();
	
		$bachoco_2 = $this->getBachoco_2();
		$bachoco_datos_2 = $this->getBachoco_datos_2();

		$bachoco_3 = $this->getBachoco_3();
		$bachoco_datos_3 = $this->getBachoco_datos_3();


		$stmt = $this->db->prepare("INSERT INTO rh_Candidatos_Obs_Generales(Candidato, Info_Proporcionada_Candidato, Referencias_Laborales, Info_Confiable,
		Comentario_General_il, Viable, 
		Proporciona_Contacto, Informacion_Congruente, 
		Factor_Riesgo, Cual_Factor_Riesgo, 
		Estabilidad_Laboral,bachoco_1,bachoco_datos_1,bachoco_2,bachoco_datos_2,bachoco_3,bachoco_datos_3)
	VALUES (:Candidato, :Info_Proporcionada_Candidato, :Referencias_Laborales, :Info_Confiable, :Comentario_General_il, :Viable, 
		:Proporciona_Contacto, :Informacion_Congruente, 
		:Factor_Riesgo, :Cual_Factor_Riesgo, 
		:Estabilidad_Laboral,

		:bachoco_1,
		:bachoco_datos_1,
		:bachoco_2,
		:bachoco_datos_2,
		:bachoco_3,
		:bachoco_datos_3
		
		
		
		)");
		$stmt->bindParam(":Info_Proporcionada_Candidato", $Info_Proporcionada, PDO::PARAM_INT);
		$stmt->bindParam(":Referencias_Laborales", $Referencias_Laborales, PDO::PARAM_INT);
		$stmt->bindParam(":Info_Confiable", $Info_Confiable, PDO::PARAM_INT);
		$stmt->bindParam(":Comentario_General_il", $Comentario_General_il, PDO::PARAM_STR);
		$stmt->bindParam(":Viable", $Viable, PDO::PARAM_INT);
		$stmt->bindParam(":Proporciona_Contacto", $Proporciona_Contacto, PDO::PARAM_INT);
		$stmt->bindParam(":Informacion_Congruente", $Informacion_Congruente, PDO::PARAM_INT);
		$stmt->bindParam(":Factor_Riesgo", $Factor_Riesgo, PDO::PARAM_INT);
		$stmt->bindParam(":Cual_Factor_Riesgo", $Cual_Factor_Riesgo, PDO::PARAM_STR);
		$stmt->bindParam(":Estabilidad_Laboral", $Estabilidad_Laboral, PDO::PARAM_INT);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

		$stmt->bindParam(":bachoco_1", $bachoco_1, PDO::PARAM_INT);
		$stmt->bindParam(":bachoco_datos_1", $bachoco_datos_1, PDO::PARAM_INT);

		$stmt->bindParam(":bachoco_2", $bachoco_2, PDO::PARAM_INT);
		$stmt->bindParam(":bachoco_datos_2", $bachoco_datos_2, PDO::PARAM_INT);

		$stmt->bindParam(":bachoco_3", $bachoco_3, PDO::PARAM_INT);
		$stmt->bindParam(":bachoco_datos_3", $bachoco_datos_3, PDO::PARAM_INT);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}

	public function updateComentariosGeneralesInv()
	{
		$result = false;

		$Candidato = $this->getCandidato();
		$Info_Proporcionada = $this->getInfo_Proporcionada();
		$Referencias_Laborales = $this->getReferencias_Laborales();
		$Info_Confiable = $this->getInfo_Confiable();
		$Comentario_General_il = $this->getComentario_General_il();
		$Viable = $this->getViable();
		$Proporciona_Contacto = $this->getProporciona_Contacto();
		$Informacion_Congruente = $this->getInformacion_Congruente();
		$Factor_Riesgo = $this->getFactor_Riesgo();
		$Cual_Factor_Riesgo = $this->getCual_Factor_Riesgo();
		$Estabilidad_Laboral = $this->getEstabilidad_Laboral();


		$bachoco_1 = $this->getBachoco_1();
		$bachoco_datos_1 = $this->getBachoco_datos_1();
	
		$bachoco_2 = $this->getBachoco_2();
		$bachoco_datos_2 = $this->getBachoco_datos_2();

		$bachoco_3 = $this->getBachoco_3();
		$bachoco_datos_3 = $this->getBachoco_datos_3();
		$laborado_decasa = $this->getLaborado_decasa();



		$stmt = $this->db->prepare("UPDATE rh_Candidatos_Obs_Generales
		SET Info_Proporcionada_Candidato=:Info_Proporcionada_Candidato, Referencias_Laborales=:Referencias_Laborales, Info_Confiable=:Info_Confiable,  Comentario_General_il=:Comentario_General_il
			,Viable=:Viable,
			Proporciona_Contacto=:Proporciona_Contacto
			,Informacion_Congruente=:Informacion_Congruente
			,Factor_Riesgo=:Factor_Riesgo
			,Cual_Factor_Riesgo=:Cual_Factor_Riesgo
			,Estabilidad_Laboral=:Estabilidad_Laboral

			,bachoco_1=:bachoco_1
            ,bachoco_datos_1=:bachoco_datos_1
			,bachoco_2=:bachoco_2
            ,bachoco_datos_2=:bachoco_datos_2
			,bachoco_3=:bachoco_3
            ,bachoco_datos_3=:bachoco_datos_3,
			laborado_decasa=:laborado_decasa



		WHERE Candidato=:Candidato");
		$stmt->bindParam(":Info_Proporcionada_Candidato", $Info_Proporcionada, PDO::PARAM_INT);
		$stmt->bindParam(":Referencias_Laborales", $Referencias_Laborales, PDO::PARAM_INT);
		$stmt->bindParam(":Info_Confiable", $Info_Confiable, PDO::PARAM_INT);
		$stmt->bindParam(":Comentario_General_il", $Comentario_General_il, PDO::PARAM_STR);
		$stmt->bindParam(":Viable", $Viable, PDO::PARAM_INT);
		$stmt->bindParam(":Proporciona_Contacto", $Proporciona_Contacto, PDO::PARAM_INT);
		$stmt->bindParam(":Informacion_Congruente", $Informacion_Congruente, PDO::PARAM_INT);
		$stmt->bindParam(":Factor_Riesgo", $Factor_Riesgo, PDO::PARAM_INT);
		$stmt->bindParam(":Cual_Factor_Riesgo", $Cual_Factor_Riesgo, PDO::PARAM_STR);
		$stmt->bindParam(":Estabilidad_Laboral", $Estabilidad_Laboral, PDO::PARAM_INT);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);


		$stmt->bindParam(":bachoco_1", $bachoco_1, PDO::PARAM_INT);
		$stmt->bindParam(":bachoco_datos_1", $bachoco_datos_1, PDO::PARAM_INT);

		$stmt->bindParam(":bachoco_2", $bachoco_2, PDO::PARAM_INT);
		$stmt->bindParam(":bachoco_datos_2", $bachoco_datos_2, PDO::PARAM_INT);

		$stmt->bindParam(":bachoco_3", $bachoco_3, PDO::PARAM_INT);
		$stmt->bindParam(":bachoco_datos_3", $bachoco_datos_3, PDO::PARAM_INT);

		$stmt->bindParam(":laborado_decasa", $laborado_decasa, PDO::PARAM_INT);



		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}

	public function createComentariosGeneralesInv1()
	{
		$result = false;

		$Candidato = $this->getCandidato();
		$Info_Proporcionada = $this->getInfo_Proporcionada();
		$Referencias_Laborales = $this->getReferencias_Laborales();
		$Info_Confiable = $this->getInfo_Confiable();
		$Comentario_General_il = $this->getComentario_General_il();
		$Viable = $this->getViable();
		$Proporciona_Contacto = $this->getProporciona_Contacto();
		$Informacion_Congruente = $this->getInformacion_Congruente();
		$Factor_Riesgo = $this->getFactor_Riesgo();
		$Cual_Factor_Riesgo = $this->getCual_Factor_Riesgo();
		$Estabilidad_Laboral = $this->getEstabilidad_Laboral();
	    $laborado_decasa = $this->getLaborado_decasa();

		$stmt = $this->db->prepare("INSERT INTO rh_Candidatos_Obs_Generales(Candidato, Info_Proporcionada_Candidato, Referencias_Laborales, Info_Confiable,
		Comentario_General_il, Viable,laborado_decasa)
	VALUES (:Candidato, :Info_Proporcionada_Candidato, :Referencias_Laborales, :Info_Confiable, :Comentario_General_il, :Viable,:laborado_decasa)");
		$stmt->bindParam(":Info_Proporcionada_Candidato", $Info_Proporcionada, PDO::PARAM_INT);
		$stmt->bindParam(":Referencias_Laborales", $Referencias_Laborales, PDO::PARAM_INT);
		$stmt->bindParam(":Info_Confiable", $Info_Confiable, PDO::PARAM_INT);
		$stmt->bindParam(":Comentario_General_il", $Comentario_General_il, PDO::PARAM_STR);
		$stmt->bindParam(":Viable", $Viable, PDO::PARAM_INT);
		$stmt->bindParam(":Proporciona_Contacto", $Proporciona_Contacto, PDO::PARAM_INT);
		$stmt->bindParam(":Informacion_Congruente", $Informacion_Congruente, PDO::PARAM_INT);
		$stmt->bindParam(":Factor_Riesgo", $Factor_Riesgo, PDO::PARAM_INT);
		$stmt->bindParam(":Cual_Factor_Riesgo", $Cual_Factor_Riesgo, PDO::PARAM_STR);
		$stmt->bindParam(":Estabilidad_Laboral", $Estabilidad_Laboral, PDO::PARAM_INT);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":laborado_decasa", $laborado_decasa, PDO::PARAM_INT);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}

	public function updateComentariosGeneralesInv1()
	{
		$result = false;

		$Candidato = $this->getCandidato();
		$Info_Proporcionada = $this->getInfo_Proporcionada();
		$Referencias_Laborales = $this->getReferencias_Laborales();
		$Info_Confiable = $this->getInfo_Confiable();
		$Comentario_General_il = $this->getComentario_General_il();
		$Viable = $this->getViable();
		$Proporciona_Contacto = $this->getProporciona_Contacto();
		$Informacion_Congruente = $this->getInformacion_Congruente();
		$Factor_Riesgo = $this->getFactor_Riesgo();
		$Cual_Factor_Riesgo = $this->getCual_Factor_Riesgo();
		$Estabilidad_Laboral = $this->getEstabilidad_Laboral();

		$stmt = $this->db->prepare("UPDATE rh_Candidatos_Obs_Generales
		SET Info_Proporcionada_Candidato=:Info_Proporcionada_Candidato, Referencias_Laborales=:Referencias_Laborales, Info_Confiable=:Info_Confiable,  Comentario_General_il=:Comentario_General_il
			,Viable=:Viable,
			Proporciona_Contacto=:Proporciona_Contacto
			,Informacion_Congruente=:Informacion_Congruente
			,Factor_Riesgo=:Factor_Riesgo
			,Cual_Factor_Riesgo=:Cual_Factor_Riesgo
			,Estabilidad_Laboral=:Estabilidad_Laboral
		WHERE Candidato=:Candidato");
		$stmt->bindParam(":Info_Proporcionada_Candidato", $Info_Proporcionada, PDO::PARAM_INT);
		$stmt->bindParam(":Referencias_Laborales", $Referencias_Laborales, PDO::PARAM_INT);
		$stmt->bindParam(":Info_Confiable", $Info_Confiable, PDO::PARAM_INT);
		$stmt->bindParam(":Comentario_General_il", $Comentario_General_il, PDO::PARAM_STR);
		$stmt->bindParam(":Viable", $Viable, PDO::PARAM_INT);
		$stmt->bindParam(":Proporciona_Contacto", $Proporciona_Contacto, PDO::PARAM_INT);
		$stmt->bindParam(":Informacion_Congruente", $Informacion_Congruente, PDO::PARAM_INT);
		$stmt->bindParam(":Factor_Riesgo", $Factor_Riesgo, PDO::PARAM_INT);
		$stmt->bindParam(":Cual_Factor_Riesgo", $Cual_Factor_Riesgo, PDO::PARAM_STR);
		$stmt->bindParam(":Estabilidad_Laboral", $Estabilidad_Laboral, PDO::PARAM_INT);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}


	public function createComentariosGenerales()
	{
		$result = false;

		$Candidato = $this->getCandidato();
		$Comentarios_Generales = $this->getComentarios_Generales();
		$Califica_como = $this->getCalifica_como();
		$Puntualidad = $this->getPuntualidad();
		$Documentacion = $this->getDocumentacion();
		$Naturalidad = $this->getNaturalidad();
		$Respuestas_Claras = $this->getRespuestas_Claras();
		$Puntualidad_justificacion = $this->getPuntualidad_justificacion();
		$Documentacion_justificacion = $this->getDocumentacion_justificacion();
		$Naturalidad_justificacion = $this->getNaturalidad_justificacion();
		$Respuestas_Claras_justificacion = $this->getRespuestas_Claras_justificacion();

		$stmt = $this->db->prepare("INSERT INTO rh_Candidatos_Obs_Generales(Candidato, 
		Comentarios_Generales, Califica_como, Puntualidad, Documentacion, Naturalidad, Respuestas_Claras,Puntualidad_justificacion,Documentacion_justificacion,Naturalidad_justificacion,Respuestas_Claras_justificacion)
	VALUES (:Candidato, :Comentarios_Generales, :Califica_como, :Puntualidad, :Documentacion, :Naturalidad, :Respuestas_Claras,:Puntualidad_justificacion,:Documentacion_justificacion,:Naturalidad_justificacion,:Respuestas_Claras_justificacion)");
		$stmt->bindParam(":Comentarios_Generales", $Comentarios_Generales, PDO::PARAM_STR);
		$stmt->bindParam(":Califica_como", $Califica_como, PDO::PARAM_STR);
		$stmt->bindParam(":Puntualidad", $Puntualidad, PDO::PARAM_INT);
		$stmt->bindParam(":Documentacion", $Documentacion, PDO::PARAM_INT);
		$stmt->bindParam(":Naturalidad", $Naturalidad, PDO::PARAM_INT);
		$stmt->bindParam(":Respuestas_Claras", $Respuestas_Claras, PDO::PARAM_INT);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Puntualidad_justificacion", $Puntualidad_justificacion, PDO::PARAM_INT);
		$stmt->bindParam(":Documentacion_justificacion", $Documentacion_justificacion, PDO::PARAM_INT);
		$stmt->bindParam(":Naturalidad_justificacion", $Naturalidad_justificacion, PDO::PARAM_INT);
		$stmt->bindParam(":Respuestas_Claras_justificacion", $Respuestas_Claras_justificacion, PDO::PARAM_INT);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}

	public function updateComentariosGenerales()
	{
		$result = false;

	
		$Candidato = $this->getCandidato();
		$Comentarios_Generales = $this->getComentarios_Generales();
		$Califica_como = $this->getCalifica_como();
		$Viabilidad = $this->getViabilidad();
		$Puntualidad = $this->getPuntualidad();
		$Documentacion = $this->getDocumentacion();
		$Naturalidad = $this->getNaturalidad();
		$Respuestas_Claras = $this->getRespuestas_Claras();
		
		$Puntualidad_justificacion = $this->getPuntualidad_justificacion();
		$Documentacion_justificacion = $this->getDocumentacion_justificacion();
		$Naturalidad_justificacion = $this->getNaturalidad_justificacion();
		$Respuestas_Claras_justificacion = $this->getRespuestas_Claras_justificacion();

		$stmt = $this->db->prepare("UPDATE rh_Candidatos_Obs_Generales
		SET Comentarios_Generales=:Comentarios_Generales
			,Califica_como=:Califica_como, Viabilidad=:Viabilidad, Puntualidad=:Puntualidad,
			Documentacion=:Documentacion, Naturalidad=:Naturalidad, Respuestas_Claras=:Respuestas_Claras,Puntualidad_justificacion=:Puntualidad_justificacion,Documentacion_justificacion=:Documentacion_justificacion,Naturalidad_justificacion=:Naturalidad_justificacion,Respuestas_Claras_justificacion=:Respuestas_Claras_justificacion
		WHERE Candidato=:Candidato");
		$stmt->bindParam(":Comentarios_Generales", $Comentarios_Generales, PDO::PARAM_STR);
		$stmt->bindParam(":Califica_como", $Califica_como, PDO::PARAM_STR);
		$stmt->bindParam(":Viabilidad", $Viabilidad, PDO::PARAM_INT);
		$stmt->bindParam(":Puntualidad", $Puntualidad, PDO::PARAM_INT);
		$stmt->bindParam(":Documentacion", $Documentacion, PDO::PARAM_INT);
		$stmt->bindParam(":Naturalidad", $Naturalidad, PDO::PARAM_INT);
		$stmt->bindParam(":Respuestas_Claras", $Respuestas_Claras, PDO::PARAM_INT);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Puntualidad_justificacion", $Puntualidad_justificacion, PDO::PARAM_INT);
		$stmt->bindParam(":Documentacion_justificacion", $Documentacion_justificacion, PDO::PARAM_INT);
		$stmt->bindParam(":Naturalidad_justificacion", $Naturalidad_justificacion, PDO::PARAM_INT);
		$stmt->bindParam(":Respuestas_Claras_justificacion", $Respuestas_Claras_justificacion, PDO::PARAM_INT);
		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}

	public function createComentariosGenerales1()
	{
		$result = false;

		$Candidato = $this->getCandidato();
		$Comentarios_Generales = $this->getComentarios_Generales();
		$Califica_como = $this->getCalifica_como();
		$Puntualidad = $this->getPuntualidad();
		$Documentacion = $this->getDocumentacion();
		$Naturalidad = $this->getNaturalidad();
		$Respuestas_Claras = $this->getRespuestas_Claras();

		$stmt = $this->db->prepare("INSERT INTO rh_Candidatos_Obs_Generales(Candidato, 
		Comentarios_Generales, Califica_como, Puntualidad, Documentacion, Naturalidad, Respuestas_Claras)
	VALUES (:Candidato, :Comentarios_Generales, :Califica_como, :Puntualidad, :Documentacion, :Naturalidad, :Respuestas_Claras)");
		$stmt->bindParam(":Comentarios_Generales", $Comentarios_Generales, PDO::PARAM_STR);
		$stmt->bindParam(":Califica_como", $Califica_como, PDO::PARAM_STR);
		$stmt->bindParam(":Puntualidad", $Puntualidad, PDO::PARAM_INT);
		$stmt->bindParam(":Documentacion", $Documentacion, PDO::PARAM_INT);
		$stmt->bindParam(":Naturalidad", $Naturalidad, PDO::PARAM_INT);
		$stmt->bindParam(":Respuestas_Claras", $Respuestas_Claras, PDO::PARAM_INT);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}

	public function updateComentariosGenerales1()
	{
		$result = false;

		$Candidato = $this->getCandidato();
		$Comentarios_Generales = $this->getComentarios_Generales();
		$Califica_como = $this->getCalifica_como();
		$Viabilidad = $this->getViabilidad();
		$Puntualidad = $this->getPuntualidad();
		$Documentacion = $this->getDocumentacion();
		$Naturalidad = $this->getNaturalidad();
		$Respuestas_Claras = $this->getRespuestas_Claras();

		$stmt = $this->db->prepare("UPDATE rh_Candidatos_Obs_Generales
		SET Comentarios_Generales=:Comentarios_Generales
			,Califica_como=:Califica_como, Viabilidad=:Viabilidad, Puntualidad=:Puntualidad,
			Naturalidad=:Naturalidad, Respuestas_Claras=:Respuestas_Claras
		WHERE Candidato=:Candidato");
		$stmt->bindParam(":Comentarios_Generales", $Comentarios_Generales, PDO::PARAM_STR);
		$stmt->bindParam(":Califica_como", $Califica_como, PDO::PARAM_STR);
		$stmt->bindParam(":Viabilidad", $Viabilidad, PDO::PARAM_INT);
		$stmt->bindParam(":Puntualidad", $Puntualidad, PDO::PARAM_INT);
		$stmt->bindParam(":Documentacion", $Documentacion, PDO::PARAM_INT);
		$stmt->bindParam(":Naturalidad", $Naturalidad, PDO::PARAM_INT);
		$stmt->bindParam(":Respuestas_Claras", $Respuestas_Claras, PDO::PARAM_INT);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}

	public function updateViabilidadGenerales()
	{
		$result = false;
		$Candidato = $this->getCandidato();
		$Viable = $this->getViable();
		$stmt = $this->db->prepare("UPDATE rh_Candidatos_Obs_Generales SET  Viable=:Viable WHERE Candidato=:Candidato");
		$stmt->bindParam(":Viable", $Viable, PDO::PARAM_INT);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}


	public function duplicate($duplicado){
		$result = false;

		$Candidato = $this->getCandidato();
		$Folio = $duplicado;
		
        $stmt = $this->db->prepare("INSERT INTO rh_Candidatos_Obs_Generales(Candidato, Comentarios_Generales, Comentario_General_il)
		SELECT :Candidato, Comentarios_Generales, Comentario_General_il FROM rh_Candidatos_Obs_Generales WHERE Candidato=:Folio");
        $stmt->bindParam(":Folio", $Folio, PDO::PARAM_INT);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

        $flag = $stmt->execute();
		
        if ($flag) {
            $result = true;
        }
        return $result;
    }
	

	
	public function duplicateCharger($duplicado){
		$result = false;

		$Candidato = $this->getCandidato();
		$Folio = $duplicado;

        $stmt = $this->db->prepare("INSERT INTO rh_Candidatos_Obs_Generales(Candidato, Documentacion, Entorno_Familiar, Entorno_Socioeconomico, Referencias_Laborales, Comentarios_Generales, Califica_como, Viable, Comentario_Demanda, Sobre_Limpieza, Comentario_General_il, Info_Proporcionada_Candidato, Info_Confiable, Conclusiones_Entrevistador, Participacion_Candidato, Referencias_Vecinales, Viabilidad, Puntualidad, Naturalidad, Respuestas_Claras, Proporciona_Contacto, Informacion_Congruente, Factor_Riesgo, Cual_Factor_Riesgo, Estabilidad_Laboral, optimizacion, Puntualidad_justificacion, Documentacion_justificacion, Naturalidad_justificacion, Respuestas_Claras_justificacion,Propio_Preg1,Propio_Preg2,Rentado_Preg1,Rentado_Preg2,Rentado_Preg3,Prestado_Preg1,Prestado_Preg2,Prestado_Preg3)
		SELECT :Candidato, Documentacion, Entorno_Familiar, Entorno_Socioeconomico, Referencias_Laborales, Comentarios_Generales, Califica_como, Viable, Comentario_Demanda, Sobre_Limpieza, Comentario_General_il, Info_Proporcionada_Candidato, Info_Confiable, Conclusiones_Entrevistador, Participacion_Candidato, Referencias_Vecinales, Viabilidad, Puntualidad, Naturalidad, Respuestas_Claras, Proporciona_Contacto, Informacion_Congruente, Factor_Riesgo, Cual_Factor_Riesgo, Estabilidad_Laboral, optimizacion, Puntualidad_justificacion, Documentacion_justificacion, Naturalidad_justificacion, Respuestas_Claras_justificacion,Propio_Preg1,Propio_Preg2,Rentado_Preg1,Rentado_Preg2,Rentado_Preg3,Prestado_Preg1,Prestado_Preg2,Prestado_Preg3 FROM rh_Candidatos_Obs_Generales WHERE Candidato=:Folio
		");
        $stmt->bindParam(":Folio", $Folio, PDO::PARAM_INT);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

        $flag = $stmt->execute();
		
        if ($flag) {
            $result = true;
        }
        return $result;
    }
	
	
	
	
		public function updateOptimizacion()
	{
		$result = false;

		$Candidato = $this->getCandidato();
		$optimizacion = $this->getOptimizacion();

		$stmt = $this->db->prepare("UPDATE rh_Candidatos_Obs_Generales
		SET optimizacion=:optimizacion
		WHERE Candidato=:Candidato");
		$stmt->bindParam(":optimizacion", $optimizacion, PDO::PARAM_STR);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}
	
	
	public function updateOptimizacion_comentarios()
	{
		$result = false;

		$Candidato = $this->getCandidato();
		$optimizacion_comentarios = $this->getOptimizacion_comentarios();

		$stmt = $this->db->prepare("UPDATE rh_Candidatos_Obs_Generales
		SET optimizacion_comentarios=:optimizacion_comentarios
		WHERE Candidato=:Candidato");
		$stmt->bindParam(":optimizacion_comentarios", $optimizacion_comentarios, PDO::PARAM_STR);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}

	public function updateOptimizacion_viabilidad()
	{
		$result = false;

		$Candidato = $this->getCandidato();
		$optimizacion_viabilidad = $this->getOptimizacion_viabilidad();

		$stmt = $this->db->prepare("UPDATE rh_Candidatos_Obs_Generales
		SET optimizacion_viabilidad=:optimizacion_viabilidad
		WHERE Candidato=:Candidato");
		$stmt->bindParam(":optimizacion_viabilidad", $optimizacion_viabilidad, PDO::PARAM_STR);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}
	
	
	
	public function actualizar($duplicado){
		$result = false;

		$Candidato = $this->getCandidato();
		$Folio = $duplicado;

        $stmt = $this->db->prepare("INSERT INTO rh_Candidatos_Obs_Generales(Candidato, Referencias_Laborales, Califica_como, Viable, Comentario_Demanda, Sobre_Limpieza, Comentario_General_il, Info_Proporcionada_Candidato, Info_Confiable, Conclusiones_Entrevistador,   Proporciona_Contacto, Informacion_Congruente, Factor_Riesgo, Cual_Factor_Riesgo, Estabilidad_Laboral)
		SELECT :Candidato, Referencias_Laborales, Califica_como, Viable, Comentario_Demanda, Sobre_Limpieza, Comentario_General_il, Info_Proporcionada_Candidato, Info_Confiable, Conclusiones_Entrevistador,   Proporciona_Contacto, Informacion_Congruente, Factor_Riesgo, Cual_Factor_Riesgo, Estabilidad_Laboral FROM rh_Candidatos_Obs_Generales WHERE Candidato=:Folio
		");
        $stmt->bindParam(":Folio", $Folio, PDO::PARAM_INT);
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

        $flag = $stmt->execute();
		
        if ($flag) {
            $result = true;
        }
        return $result;
    }
	
	public function createArraigo_Domiciliario()
	{
		$result = false;

		$Candidato = $this->getCandidato();
		$Califica_como = $this->getCalifica_como();
		$Viabilidad = $this->getViabilidad();
		$Propio_Preg1 = $this->getPropio_Preg1();
		$Propio_Preg2 = $this->getPropio_Preg2();
		$Rentado_Preg1 = $this->getRentado_Preg1();
		$Rentado_Preg2 = $this->getRentado_Preg2();
		$Rentado_Preg3 = $this->getRentado_Preg3();
		$Prestado_Preg1 = $this->getPrestado_Preg1();
		$Prestado_Preg2 = $this->getPrestado_Preg2();
		$Prestado_Preg3 = $this->getPrestado_Preg3();
		$radecTeletrabajo_1 = $this->getRadecTeletrabajo_1();
		$radecTeletrabajo_2 = $this->getRadecTeletrabajo_2();
		$radecTeletrabajo_3 = $this->getRadecTeletrabajo_3();
		$radecTeletrabajo_4 = $this->getRadecTeletrabajo_4();
		$radecTeletrabajo_5 = $this->getRadecTeletrabajo_5();

		$stmt = $this->db->prepare("INSERT INTO rh_Candidatos_Obs_Generales(Candidato, Califica_como, Viabilidad, Propio_Preg1, Propio_Preg2, Rentado_Preg1, Rentado_Preg2, Rentado_Preg3, Prestado_Preg1, Prestado_Preg2, Prestado_Preg3, radecTeletrabajo_1, radecTeletrabajo_2, radecTeletrabajo_3, radecTeletrabajo_4, radecTeletrabajo_5)
									VALUES (:Candidato, :Califica_como, :Viabilidad, :Propio_Preg1, :Propio_Preg2, :Rentado_Preg1, :Rentado_Preg2, :Rentado_Preg3,:Prestado_Preg1, :Prestado_Preg2, :Prestado_Preg3, :radecTeletrabajo_1, :radecTeletrabajo_2, :radecTeletrabajo_3, :radecTeletrabajo_4, :radecTeletrabajo_5)");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
		$stmt->bindParam(":Califica_como", $Califica_como, PDO::PARAM_STR);
		$stmt->bindParam(":Viabilidad", $Viabilidad, PDO::PARAM_STR);
		$stmt->bindParam(":Propio_Preg1", $Propio_Preg1, PDO::PARAM_INT);
		$stmt->bindParam(":Propio_Preg2", $Propio_Preg2, PDO::PARAM_INT);
		$stmt->bindParam(":Rentado_Preg1", $Rentado_Preg1, PDO::PARAM_INT);
		$stmt->bindParam(":Rentado_Preg2", $Rentado_Preg2, PDO::PARAM_INT);
		$stmt->bindParam(":Rentado_Preg3", $Rentado_Preg3, PDO::PARAM_INT);
		$stmt->bindParam(":Prestado_Preg1", $Prestado_Preg1, PDO::PARAM_INT);
		$stmt->bindParam(":Prestado_Preg2", $Prestado_Preg2, PDO::PARAM_INT);
		$stmt->bindParam(":Prestado_Preg3", $Prestado_Preg3, PDO::PARAM_INT);
		$stmt->bindParam(":radecTeletrabajo_1", $radecTeletrabajo_1, PDO::PARAM_STR);
		$stmt->bindParam(":radecTeletrabajo_2", $radecTeletrabajo_2, PDO::PARAM_STR);
		$stmt->bindParam(":radecTeletrabajo_3", $radecTeletrabajo_3, PDO::PARAM_STR);
		$stmt->bindParam(":radecTeletrabajo_4", $radecTeletrabajo_4, PDO::PARAM_STR);
		$stmt->bindParam(":radecTeletrabajo_5", $radecTeletrabajo_5, PDO::PARAM_STR);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}

	public function updateArraigo_Domiciliario()
	{
		$result = false;

		$Candidato = $this->getCandidato();
		$Califica_como = $this->getCalifica_como();
		$Viabilidad = $this->getViabilidad();
		$Propio_Preg1 = $this->getPropio_Preg1();
		$Propio_Preg2 = $this->getPropio_Preg2();
		$Rentado_Preg1 = $this->getRentado_Preg1();
		$Rentado_Preg2 = $this->getRentado_Preg2();
		$Rentado_Preg3 = $this->getRentado_Preg3();
		$Prestado_Preg1 = $this->getPrestado_Preg1();
		$Prestado_Preg2 = $this->getPrestado_Preg2();
		$Prestado_Preg3 = $this->getPrestado_Preg3();
		$radecTeletrabajo_1 = $this->getRadecTeletrabajo_1();
		$radecTeletrabajo_2 = $this->getRadecTeletrabajo_2();
		$radecTeletrabajo_3 = $this->getRadecTeletrabajo_3();
		$radecTeletrabajo_4 = $this->getRadecTeletrabajo_4();
		$radecTeletrabajo_5 = $this->getRadecTeletrabajo_5();

		$stmt = $this->db->prepare("UPDATE 	rh_Candidatos_Obs_Generales
									SET 	Califica_como = :Califica_como,
											Viabilidad = :Viabilidad,
											Propio_Preg1 = :Propio_Preg1,
											Propio_Preg2 = :Propio_Preg2, 
											Rentado_Preg1 = :Rentado_Preg1, 
											Rentado_Preg2 = :Rentado_Preg2,
											Rentado_Preg3 = :Rentado_Preg3,
											Prestado_Preg1 = :Prestado_Preg1,
											Prestado_Preg2 = :Prestado_Preg2,
											Prestado_Preg3 = :Prestado_Preg3,
											radecTeletrabajo_1 = :radecTeletrabajo_1,
											radecTeletrabajo_2 = :radecTeletrabajo_2,
											radecTeletrabajo_3 = :radecTeletrabajo_3,
											radecTeletrabajo_4 = :radecTeletrabajo_4,
											radecTeletrabajo_5 = :radecTeletrabajo_5
									WHERE 	Candidato=:Candidato");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
		$stmt->bindParam(":Califica_como", $Califica_como, PDO::PARAM_STR);
		$stmt->bindParam(":Viabilidad", $Viabilidad, PDO::PARAM_STR);
		$stmt->bindParam(":Propio_Preg1", $Propio_Preg1, PDO::PARAM_INT);
		$stmt->bindParam(":Propio_Preg2", $Propio_Preg2, PDO::PARAM_INT);
		$stmt->bindParam(":Rentado_Preg1", $Rentado_Preg1, PDO::PARAM_INT);
		$stmt->bindParam(":Rentado_Preg2", $Rentado_Preg2, PDO::PARAM_INT);
		$stmt->bindParam(":Rentado_Preg3", $Rentado_Preg3, PDO::PARAM_INT);
		$stmt->bindParam(":Prestado_Preg1", $Prestado_Preg1, PDO::PARAM_INT);
		$stmt->bindParam(":Prestado_Preg2", $Prestado_Preg2, PDO::PARAM_INT);
		$stmt->bindParam(":Prestado_Preg3", $Prestado_Preg3, PDO::PARAM_INT);
		$stmt->bindParam(":radecTeletrabajo_1", $radecTeletrabajo_1, PDO::PARAM_STR);
		$stmt->bindParam(":radecTeletrabajo_2", $radecTeletrabajo_2, PDO::PARAM_STR);
		$stmt->bindParam(":radecTeletrabajo_3", $radecTeletrabajo_3, PDO::PARAM_STR);
		$stmt->bindParam(":radecTeletrabajo_4", $radecTeletrabajo_4, PDO::PARAM_STR);
		$stmt->bindParam(":radecTeletrabajo_5", $radecTeletrabajo_5, PDO::PARAM_STR);
		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}
	
	public function update_Viabilidad()
	{
		$result = false;

		$Candidato = $this->getCandidato();
		$Viabilidad = $this->getViabilidad();
		$Nivel_Viabilidad = $this->getNivel_Viabilidad();

		$stmt = $this->db->prepare("UPDATE 	rh_Candidatos_Obs_Generales
									SET 	Viabilidad = :Viabilidad,
											Nivel_Viabilidad = :Nivel_Viabilidad
									WHERE 	Candidato=:Candidato");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
		$stmt->bindParam(":Viabilidad", $Viabilidad, PDO::PARAM_STR);
		$stmt->bindParam(":Nivel_Viabilidad", $Nivel_Viabilidad, PDO::PARAM_STR);
		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}
	
	public function update_Comentario_General()
	{
		$result = false;

		$Candidato = $this->getCandidato();
		$Comentario = $this->getComentario_General_il();

		$stmt = $this->db->prepare("UPDATE 	rh_Candidatos_Obs_Generales
									SET 	Comentario_General_il = :Comentario
									WHERE 	Candidato = :Candidato");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
		$stmt->bindParam(":Comentario", $Comentario, PDO::PARAM_STR);
		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}

	public function create_Comentario_General()
	{
		$result = false;

		$Candidato = $this->getCandidato();
		$Comentario = $this->getComentario_General_il();

		$stmt = $this->db->prepare("INSERT INTO rh_Candidatos_Obs_Generales(Candidato, Comentario_General_il)
									VALUES (:Candidato, :Comentario)");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
		$stmt->bindParam(":Comentario", $Comentario, PDO::PARAM_STR);
		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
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
	
	public function create_Viable()
	{
		$result = false;

		$Candidato = $this->getCandidato();
		$Viable = $this->getViable();

		$stmt = $this->db->prepare("INSERT INTO rh_Candidatos_Obs_Generales(Candidato, Viable)
									VALUES (:Candidato, :Viable)");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
		$stmt->bindParam(":Viable", $Viabilidad, PDO::PARAM_STR);
		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}
}

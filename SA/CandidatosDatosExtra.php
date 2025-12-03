<?php


class CandidatosDatosExtra
{
    private $Candidato;
    private $Nivel_socioeconomico;
    private $Renta_Mensual_Estimada;
    private $Estatus_Laboral_Promedio;
    private $Ultimo_Empleador_Duracion;
    private $Salario_Cotizado;
    private $Estimado_desde_22_Anios;
    private $Agresores_Sexuales;
    private $Alertas_Internacionales;
    private $Dueda_SAT;
    private $Credito_Hipoteca;
    private $Estatus_Credito;
    private $Puntos_Credito;
    private $Subcuenta_Vivienda;
    private $Prestamo_Maximo;
    private $Descuento_Hipoteca;
    private $Derecho_ServicioMedico;
    private $Clinica;
    private $Clinica_Detalles;
    private $Finiquito;
    private $Liquidacion;
    private $Aguinaldo;
    private $Vacaciones;
    private $Historial_laboral_porcentaje;
    private $Historial_Legal_Mensaje;
    private $Promedio_Final;
    private $Grado_Demandas;
    private $Demandas_Penales_Ult_Mov;
    private $Demandas_Administrativas_Ult_Mov;
    private $Demandas_Civiles_Ult_Mov;
    private $Demandas_Familiares_Ult_Mov;
    private $Demandas_Laborales_Ult_Mov;
    private $Semanas_Descontadas_IMSS;
    private $Semanas_Descontadas_ISSSTE;
    
    private $Vivienda_Propia;
    private $Semanas_Cotizadas;
    private $Colonia;
    private $Numero_Empleos;
	
	private $rfc;
    private $cedula;
	private $cedula_manual;
    private $cedula_nombre;
    private $certificados;
    private $issste;
    private $fovissste;
    private $nss;
    private $vigencia;
    private $imss;
    private $legal;
    private $nlf;
    private $pep;
	private $finalizados;
    private $promedio_trabajos;

    private $numero_cohabitantes;
    private $numero_economia;
    private $estudio_finalizado;

	private $Semanas_Reintegradas;
	private $Total_Semanas_Cotizadas;

   

    private $db;

    public function __construct()
    {
        $this->db = Connection::connectSA();
    }
	public function getSemanas_Reintegradas(){
		return $this->Semanas_Reintegradas;
	}

	public function setSemanas_Reintegradas($Semanas_Reintegradas){
		$this->Semanas_Reintegradas = $Semanas_Reintegradas;
	}

	public function getTotal_Semanas_Cotizadas(){
		return $this->Total_Semanas_Cotizadas;
	}

	public function setTotal_Semanas_Cotizadas($Total_Semanas_Cotizadas){
		$this->Total_Semanas_Cotizadas = $Total_Semanas_Cotizadas;
	}

    public function getCandidato()
    {
        return $this->Candidato;
    }

    public function setCandidato($Candidato)
    {
        $this->Candidato = $Candidato;
    }

    public function getNivel_socioeconomico()
    {
        return $this->Nivel_socioeconomico;
    }

    public function setNivel_socioeconomico($Nivel_socioeconomico)
    {
        $this->Nivel_socioeconomico = $Nivel_socioeconomico;
    }

    public function getRenta_Mensual_Estimada()
    {
        return $this->Renta_Mensual_Estimada;
    }

    public function setRenta_Mensual_Estimada($Renta_Mensual_Estimada)
    {
        $this->Renta_Mensual_Estimada = $Renta_Mensual_Estimada;
    }

    public function getEstatus_Laboral_Promedio()
    {
        return $this->Estatus_Laboral_Promedio;
    }

    public function setEstatus_Laboral_Promedio($Estatus_Laboral_Promedio)
    {
        $this->Estatus_Laboral_Promedio = $Estatus_Laboral_Promedio;
    }

    public function getUltimo_Empleador_Duracion()
    {
        return $this->Ultimo_Empleador_Duracion;
    }

    public function setUltimo_Empleador_Duracion($Ultimo_Empleador_Duracion)
    {
        $this->Ultimo_Empleador_Duracion = $Ultimo_Empleador_Duracion;
    }

    public function getSalario_Cotizado()
    {
        return $this->Salario_Cotizado;
    }

    public function setSalario_Cotizado($Salario_Cotizado)
    {
        $this->Salario_Cotizado = $Salario_Cotizado;
    }

    public function getEstimado_desde_22_Anios()
    {
        return $this->Estimado_desde_22_Anios;
    }

    public function setEstimado_desde_22_Anios($Estimado_desde_22_Anios)
    {
        $this->Estimado_desde_22_Anios = $Estimado_desde_22_Anios;
    }

    public function getAgresores_Sexuales()
    {
        return $this->Agresores_Sexuales;
    }

    public function setAgresores_Sexuales($Agresores_Sexuales)
    {
        $this->Agresores_Sexuales = $Agresores_Sexuales;
    }

    public function getAlertas_Internacionales()
    {
        return $this->Alertas_Internacionales;
    }

    public function setAlertas_Internacionales($Alertas_Internacionales)
    {
        $this->Alertas_Internacionales = $Alertas_Internacionales;
    }

    public function getDueda_SAT()
    {
        return $this->Dueda_SAT;
    }

    public function setDueda_SAT($Dueda_SAT)
    {
        $this->Dueda_SAT = $Dueda_SAT;
    }

    public function getCredito_Hipoteca()
    {
        return $this->Credito_Hipoteca;
    }

    public function setCredito_Hipoteca($Credito_Hipoteca)
    {
        $this->Credito_Hipoteca = $Credito_Hipoteca;
    }

    public function getEstatus_Credito()
    {
        return $this->Estatus_Credito;
    }

    public function setEstatus_Credito($Estatus_Credito)
    {
        $this->Estatus_Credito = $Estatus_Credito;
    }

    public function getPuntos_Credito()
    {
        return $this->Puntos_Credito;
    }

    public function setPuntos_Credito($Puntos_Credito)
    {
        $this->Puntos_Credito = $Puntos_Credito;
    }

    public function getSubcuenta_Vivienda()
    {
        return $this->Subcuenta_Vivienda;
    }

    public function setSubcuenta_Vivienda($Subcuenta_Vivienda)
    {
        $this->Subcuenta_Vivienda = $Subcuenta_Vivienda;
    }

    public function getPrestamo_Maximo()
    {
        return $this->Prestamo_Maximo;
    }

    public function setPrestamo_Maximo($Prestamo_Maximo)
    {
        $this->Prestamo_Maximo = $Prestamo_Maximo;
    }

    public function getDescuento_Hipoteca()
    {
        return $this->Descuento_Hipoteca;
    }

    public function setDescuento_Hipoteca($Descuento_Hipoteca)
    {
        $this->Descuento_Hipoteca = $Descuento_Hipoteca;
    }

    public function getDerecho_ServicioMedico()
    {
        return $this->Derecho_ServicioMedico;
    }

    public function setDerecho_ServicioMedico($Derecho_ServicioMedico)
    {
        $this->Derecho_ServicioMedico = $Derecho_ServicioMedico;
    }

    public function getClinica()
    {
        return $this->Clinica;
    }

    public function setClinica($Clinica)
    {
        $this->Clinica = $Clinica;
    }

    public function getClinica_Detalles()
    {
        return $this->Clinica_Detalles;
    }

    public function setClinica_Detalles($Clinica_Detalles)
    {
        $this->Clinica_Detalles = $Clinica_Detalles;
    }

    public function getFiniquito()
    {
        return $this->Finiquito;
    }

    public function setFiniquito($Finiquito)
    {
        $this->Finiquito = $Finiquito;
    }

    public function getLiquidacion()
    {
        return $this->Liquidacion;
    }

    public function setLiquidacion($Liquidacion)
    {
        $this->Liquidacion = $Liquidacion;
    }

    public function getAguinaldo()
    {
        return $this->Aguinaldo;
    }

    public function setAguinaldo($Aguinaldo)
    {
        $this->Aguinaldo = $Aguinaldo;
    }

    public function getVacaciones()
    {
        return $this->Vacaciones;
    }

    public function setVacaciones($Vacaciones)
    {
        $this->Vacaciones = $Vacaciones;
    }

    public function getHistorial_laboral_porcentaje()
    {
        return $this->Historial_laboral_porcentaje;
    }

    public function setHistorial_laboral_porcentaje($Historial_laboral_porcentaje)
    {
        $this->Historial_laboral_porcentaje = $Historial_laboral_porcentaje;
    }

    public function getHistorial_Legal_Mensaje()
    {
        return $this->Historial_Legal_Mensaje;
    }

    public function setHistorial_Legal_Mensaje($Historial_Legal_Mensaje)
    {
        $this->Historial_Legal_Mensaje = $Historial_Legal_Mensaje;
    }

    public function getPromedio_Final()
    {
        return $this->Promedio_Final;
    }

    public function setPromedio_Final($Promedio_Final)
    {
        $this->Promedio_Final = $Promedio_Final;
    }

    public function getGrado_Demandas()
    {
        return $this->Grado_Demandas;
    }

    public function setGrado_Demandas($Grado_Demandas)
    {
        $this->Grado_Demandas = $Grado_Demandas;
    }

    public function getDemandas_Penales_Ult_Mov()
    {
        return $this->Demandas_Penales_Ult_Mov;
    }

    public function setDemandas_Penales_Ult_Mov($Demandas_Penales_Ult_Mov)
    {
        $this->Demandas_Penales_Ult_Mov = $Demandas_Penales_Ult_Mov;
    }

    public function getDemandas_Administrativas_Ult_Mov()
    {
        return $this->Demandas_Administrativas_Ult_Mov;
    }

    public function setDemandas_Administrativas_Ult_Mov($Demandas_Administrativas_Ult_Mov)
    {
        $this->Demandas_Administrativas_Ult_Mov = $Demandas_Administrativas_Ult_Mov;
    }

    public function getDemandas_Civiles_Ult_Mov()
    {
        return $this->Demandas_Civiles_Ult_Mov;
    }

    public function setDemandas_Civiles_Ult_Mov($Demandas_Civiles_Ult_Mov)
    {
        $this->Demandas_Civiles_Ult_Mov = $Demandas_Civiles_Ult_Mov;
    }

    public function getDemandas_Familiares_Ult_Mov()
    {
        return $this->Demandas_Familiares_Ult_Mov;
    }

    public function setDemandas_Familiares_Ult_Mov($Demandas_Familiares_Ult_Mov)
    {
        $this->Demandas_Familiares_Ult_Mov = $Demandas_Familiares_Ult_Mov;
    }

    public function getVivienda_Propia(){
		return $this->Vivienda_Propia;
	}

	public function setVivienda_Propia($Vivienda_Propia){
		$this->Vivienda_Propia = $Vivienda_Propia;
	}

	public function getSemanas_Cotizadas(){
		return $this->Semanas_Cotizadas;
	}

	public function setSemanas_Cotizadas($Semanas_Cotizadas){
		$this->Semanas_Cotizadas = $Semanas_Cotizadas;
	}

	public function getColonia(){
		return $this->Colonia;
	}

	public function setColonia($Colonia){
		$this->Colonia = $Colonia;
	}

	public function getNumero_Empleos(){
		return $this->Numero_Empleos;
	}

	public function setNumero_Empleos($Numero_Empleos){
		$this->Numero_Empleos = $Numero_Empleos;
	}

    public function getDemandas_Laborales_Ult_Mov(){
		return $this->Demandas_Laborales_Ult_Mov;
	}

	public function setDemandas_Laborales_Ult_Mov($Demandas_Laborales_Ult_Mov){
		$this->Demandas_Laborales_Ult_Mov = $Demandas_Laborales_Ult_Mov;
	}

	public function getSemanas_Descontadas_IMSS(){
		return $this->Semanas_Descontadas_IMSS;
	}

	public function setSemanas_Descontadas_IMSS($Semanas_Descontadas_IMSS){
		$this->Semanas_Descontadas_IMSS = $Semanas_Descontadas_IMSS;
	}

	public function getSemanas_Descontadas_ISSSTE(){
		return $this->Semanas_Descontadas_ISSSTE;
	}

	public function setSemanas_Descontadas_ISSSTE($Semanas_Descontadas_ISSSTE){
		$this->Semanas_Descontadas_ISSSTE = $Semanas_Descontadas_ISSSTE;
	}
	
	public function getRfc(){
		return $this->rfc;
	}

	public function setRfc($rfc){
		$this->rfc = $rfc;
	}

	public function getCedula(){
		return $this->cedula;
	}

	public function setCedula($cedula){
		$this->cedula = $cedula;
	}

	public function getCedula_manual(){
		return $this->cedula_manual;
	}

	public function setCedula_manual($cedula_manual){
		$this->cedula_manual = $cedula_manual;
	}

	public function getCedula_nombre(){
		return $this->cedula_nombre;
	}

	public function setCedula_nombre($cedula_nombre){
		$this->cedula_nombre = $cedula_nombre;
	}

	public function getCertificados(){
		return $this->certificados;
	}

	public function setCertificados($certificados){
		$this->certificados = $certificados;
	}

	public function getIssste(){
		return $this->issste;
	}

	public function setIssste($issste){
		$this->issste = $issste;
	}

	public function getFovissste(){
		return $this->fovissste;
	}

	public function setFovissste($fovissste){
		$this->fovissste = $fovissste;
	}

	public function getNss(){
		return $this->nss;
	}

	public function setNss($nss){
		$this->nss = $nss;
	}

	public function getVigencia(){
		return $this->vigencia;
	}

	public function setVigencia($vigencia){
		$this->vigencia = $vigencia;
	}

	public function getImss(){
		return $this->imss;
	}

	public function setImss($imss){
		$this->imss = $imss;
	}

	public function getLegal(){
		return $this->legal;
	}

	public function setLegal($legal){
		$this->legal = $legal;
	}

	public function getNlf(){
		return $this->nlf;
	}

	public function setNlf($nlf){
		$this->nlf = $nlf;
	}

	public function getPep(){
		return $this->pep;
	}

	public function setPep($pep){
		$this->pep = $pep;
	}
	
		public function getFinalizados(){
		return $this->finalizados;
	}

	public function setFinalizados($finalizados){
		$this->finalizados = $finalizados;
	}
	
		public function getPromedio_trabajos(){
		return $this->promedio_trabajos;
	}

	public function setPromedio_trabajos($promedio_trabajos){
		$this->promedio_trabajos = $promedio_trabajos;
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

	

    public function getOne()
	{

        $Candidato = $this->getCandidato();
		$stmt = $this->db->prepare("SELECT * FROM rh_candidatos_datos_extra WHERE Candidato=:Candidato");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->execute();
		$fetch =  $stmt->fetchObject();
		return $fetch;
	}

    public function crear_repaldo()
    {
        $Candidato = $this->getCandidato();
        $Nivel_socioeconomico = $this->getNivel_socioeconomico();
        $Renta_Mensual_Estimada = $this->getRenta_Mensual_Estimada();
        $Estatus_Laboral_Promedio = $this->getEstatus_Laboral_Promedio();
        $Ultimo_Empleador_Duracion = $this->getUltimo_Empleador_Duracion();
        $Salario_Cotizado = $this->getSalario_Cotizado();
        $Estimado_desde_22_Anios = $this->getEstimado_desde_22_Anios();
        $Agresores_Sexuales = $this->getAgresores_Sexuales();
        $Alertas_Internacionales = $this->getAlertas_Internacionales();
        $Dueda_SAT = $this->getDueda_SAT();
        $Credito_Hipoteca = $this->getCredito_Hipoteca();
        $Estatus_Credito = $this->getEstatus_Credito();
        $Puntos_Credito = $this->getPuntos_Credito();
        $Subcuenta_Vivienda = $this->getSubcuenta_Vivienda();
        $Prestamo_Maximo = $this->getPrestamo_Maximo();
        $Descuento_Hipoteca = $this->getDescuento_Hipoteca();
        $Derecho_ServicioMedico = $this->getDerecho_ServicioMedico();
        $Clinica = $this->getClinica();
        $Clinica_Detalles = $this->getClinica_Detalles();
        $Finiquito = $this->getFiniquito();
        $Liquidacion = $this->getLiquidacion();
        $Aguinaldo = $this->getAguinaldo();
        $Vacaciones = $this->getVacaciones();
        $Historial_laboral_porcentaje = $this->getHistorial_laboral_porcentaje();
        $Historial_Legal_Mensaje = $this->getHistorial_Legal_Mensaje();
        $Promedio_Final = $this->getPromedio_Final();
        $Grado_Demandas = $this->getGrado_Demandas();
        $Demandas_Penales_Ult_Mov = $this->getDemandas_Penales_Ult_Mov();
        $Demandas_Administrativas_Ult_Mov = $this->getDemandas_Administrativas_Ult_Mov();
        $Demandas_Civiles_Ult_Mov = $this->getDemandas_Civiles_Ult_Mov();
        $Demandas_Familiares_Ult_Mov = $this->getDemandas_Familiares_Ult_Mov();

        $Vivienda_Propia= $this->getVivienda_Propia();
        $Semanas_Cotizadas= $this->getSemanas_Cotizadas();
        $Colonia= $this->getColonia();
        $Numero_Empleos= $this->getNumero_Empleos();

        $Demandas_Laborales_Ult_Mov= $this->getDemandas_Laborales_Ult_Mov();
        $Semanas_Descontadas_IMSS= $this->getSemanas_Descontadas_IMSS();
        $Semanas_Descontadas_ISSSTE= $this->getSemanas_Descontadas_ISSSTE();
  

        $stmt = $this->db->prepare("INSERT INTO rh_candidatos_datos_extra(
            Candidato,
            Nivel_socioeconomico,
            Renta_Mensual_Estimada,
            Estatus_Laboral_Promedio,
            Ultimo_Empleador_Duracion,
            Salario_Cotizado,
            Estimado_desde_22_Anios,
            Agresores_Sexuales,
            Alertas_Internacionales,
            Dueda_SAT,
            Credito_Hipoteca,
            Estatus_Credito,
            Puntos_Credito,
            Subcuenta_Vivienda,
            Prestamo_Maximo,
            Descuento_Hipoteca,
            Derecho_ServicioMedico,
            Clinica,
            Clinica_Detalles,
            Finiquito,
            Liquidacion,
            Aguinaldo,
            Vacaciones,
            Historial_laboral_porcentaje,
            Historial_Legal_Mensaje,
            Promedio_Final,
            Grado_Demandas,
            Demandas_Penales_Ult_Mov,
            Demandas_Administrativas_Ult_Mov,
            Demandas_Civiles_Ult_Mov,
            Demandas_Familiares_Ult_Mov,
            Vivienda_Propia,
            Semanas_Cotizadas,
            Colonia,
            Numero_Empleos,
            Demandas_Laborales_Ult_Mov,
            Semanas_Descontadas_IMSS,
            Semanas_Descontadas_ISSSTE
        ) VALUES (
            :Candidato,
            :Nivel_socioeconomico,
            :Renta_Mensual_Estimada,
            :Estatus_Laboral_Promedio,
            :Ultimo_Empleador_Duracion,
            :Salario_Cotizado,
            :Estimado_desde_22_Anios,
            :Agresores_Sexuales,
            :Alertas_Internacionales,
            :Dueda_SAT,
            :Credito_Hipoteca,
            :Estatus_Credito,
            :Puntos_Credito,
            :Subcuenta_Vivienda,
            :Prestamo_Maximo,
            :Descuento_Hipoteca,
            :Derecho_ServicioMedico,
            :Clinica,
            :Clinica_Detalles,
            :Finiquito,
            :Liquidacion,
            :Aguinaldo,
            :Vacaciones,
            :Historial_laboral_porcentaje,
            :Historial_Legal_Mensaje,
            :Promedio_Final,
            :Grado_Demandas,
            :Demandas_Penales_Ult_Mov,
            :Demandas_Administrativas_Ult_Mov,
            :Demandas_Civiles_Ult_Mov,
            :Demandas_Familiares_Ult_Mov,
            :Vivienda_Propia,
            :Semanas_Cotizadas,
            :Colonia,
            :Numero_Empleos,
            :Demandas_Laborales_Ult_Mov,
            :Semanas_Descontadas_IMSS,
            :Semanas_Descontadas_ISSSTE
        )");


        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
        $stmt->bindParam(":Nivel_socioeconomico", $Nivel_socioeconomico, PDO::PARAM_STR);
        $stmt->bindParam(":Renta_Mensual_Estimada", $Renta_Mensual_Estimada, PDO::PARAM_STR);
        $stmt->bindParam(":Estatus_Laboral_Promedio", $Estatus_Laboral_Promedio, PDO::PARAM_STR);
        $stmt->bindParam(":Ultimo_Empleador_Duracion", $Ultimo_Empleador_Duracion, PDO::PARAM_STR);
        $stmt->bindParam(":Salario_Cotizado", $Salario_Cotizado, PDO::PARAM_STR);
        $stmt->bindParam(":Estimado_desde_22_Anios", $Estimado_desde_22_Anios, PDO::PARAM_STR);
        $stmt->bindParam(":Agresores_Sexuales", $Agresores_Sexuales, PDO::PARAM_STR);
        $stmt->bindParam(":Alertas_Internacionales", $Alertas_Internacionales, PDO::PARAM_STR);
        $stmt->bindParam(":Dueda_SAT", $Dueda_SAT, PDO::PARAM_STR);
        $stmt->bindParam(":Credito_Hipoteca", $Credito_Hipoteca, PDO::PARAM_STR);
        $stmt->bindParam(":Estatus_Credito", $Estatus_Credito, PDO::PARAM_STR);
        $stmt->bindParam(":Puntos_Credito", $Puntos_Credito, PDO::PARAM_STR);
        $stmt->bindParam(":Subcuenta_Vivienda", $Subcuenta_Vivienda, PDO::PARAM_STR);
        $stmt->bindParam(":Prestamo_Maximo", $Prestamo_Maximo, PDO::PARAM_STR);
        $stmt->bindParam(":Descuento_Hipoteca", $Descuento_Hipoteca, PDO::PARAM_STR);
        $stmt->bindParam(":Derecho_ServicioMedico", $Derecho_ServicioMedico, PDO::PARAM_STR);
        $stmt->bindParam(":Clinica", $Clinica, PDO::PARAM_STR);
        $stmt->bindParam(":Clinica_Detalles", $Clinica_Detalles, PDO::PARAM_STR);
        $stmt->bindParam(":Finiquito", $Finiquito, PDO::PARAM_STR);
        $stmt->bindParam(":Liquidacion", $Liquidacion, PDO::PARAM_STR);
        $stmt->bindParam(":Aguinaldo", $Aguinaldo, PDO::PARAM_STR);
        $stmt->bindParam(":Vacaciones", $Vacaciones, PDO::PARAM_STR);
        $stmt->bindParam(":Historial_laboral_porcentaje", $Historial_laboral_porcentaje, PDO::PARAM_STR);
        $stmt->bindParam(":Historial_Legal_Mensaje", $Historial_Legal_Mensaje, PDO::PARAM_STR);
        $stmt->bindParam(":Promedio_Final", $Promedio_Final, PDO::PARAM_STR);
        $stmt->bindParam(":Grado_Demandas", $Grado_Demandas, PDO::PARAM_STR);
        $stmt->bindParam(":Demandas_Penales_Ult_Mov", $Demandas_Penales_Ult_Mov, PDO::PARAM_STR);
        $stmt->bindParam(":Demandas_Administrativas_Ult_Mov", $Demandas_Administrativas_Ult_Mov, PDO::PARAM_STR);
        $stmt->bindParam(":Demandas_Civiles_Ult_Mov", $Demandas_Civiles_Ult_Mov, PDO::PARAM_STR);
        $stmt->bindParam(":Demandas_Familiares_Ult_Mov", $Demandas_Familiares_Ult_Mov, PDO::PARAM_STR);
        $stmt->bindParam(":Vivienda_Propia", $Vivienda_Propia, PDO::PARAM_STR);
        $stmt->bindParam(":Semanas_Cotizadas", $Semanas_Cotizadas, PDO::PARAM_STR);
        $stmt->bindParam(":Colonia", $Colonia, PDO::PARAM_STR);
        $stmt->bindParam(":Numero_Empleos", $Numero_Empleos, PDO::PARAM_STR);
        $stmt->bindParam(":Demandas_Laborales_Ult_Mov", $Demandas_Laborales_Ult_Mov, PDO::PARAM_STR);
        $stmt->bindParam(":Semanas_Descontadas_IMSS", $Semanas_Descontadas_IMSS, PDO::PARAM_STR);
        $stmt->bindParam(":Semanas_Descontadas_ISSSTE", $Semanas_Descontadas_ISSSTE, PDO::PARAM_STR);
        $flag= $stmt->execute();
		
		  if ($flag) {
            $result = true;
        }
        return $result;
    }
	
	 public function update_respaldo()
    {
        $Candidato = $this->getCandidato();
        $Nivel_socioeconomico = $this->getNivel_socioeconomico();
        $Renta_Mensual_Estimada = $this->getRenta_Mensual_Estimada();
        $Estatus_Laboral_Promedio = $this->getEstatus_Laboral_Promedio();
        $Ultimo_Empleador_Duracion = $this->getUltimo_Empleador_Duracion();
        $Salario_Cotizado = $this->getSalario_Cotizado();
        $Estimado_desde_22_Anios = $this->getEstimado_desde_22_Anios();
        $Agresores_Sexuales = $this->getAgresores_Sexuales();
        $Alertas_Internacionales = $this->getAlertas_Internacionales();
        $Dueda_SAT = $this->getDueda_SAT();
        $Credito_Hipoteca = $this->getCredito_Hipoteca();
        $Estatus_Credito = $this->getEstatus_Credito();
        $Puntos_Credito = $this->getPuntos_Credito();
        $Subcuenta_Vivienda = $this->getSubcuenta_Vivienda();
        $Prestamo_Maximo = $this->getPrestamo_Maximo();
        $Descuento_Hipoteca = $this->getDescuento_Hipoteca();
        $Derecho_ServicioMedico = $this->getDerecho_ServicioMedico();
        $Clinica = $this->getClinica();
        $Clinica_Detalles = $this->getClinica_Detalles();
        $Finiquito = $this->getFiniquito();
        $Liquidacion = $this->getLiquidacion();
        $Aguinaldo = $this->getAguinaldo();
        $Vacaciones = $this->getVacaciones();
        $Historial_laboral_porcentaje = $this->getHistorial_laboral_porcentaje();
        $Historial_Legal_Mensaje = $this->getHistorial_Legal_Mensaje();
        $Promedio_Final = $this->getPromedio_Final();
        $Grado_Demandas = $this->getGrado_Demandas();
        $Demandas_Penales_Ult_Mov = $this->getDemandas_Penales_Ult_Mov();
        $Demandas_Administrativas_Ult_Mov = $this->getDemandas_Administrativas_Ult_Mov();
        $Demandas_Civiles_Ult_Mov = $this->getDemandas_Civiles_Ult_Mov();
        $Demandas_Familiares_Ult_Mov = $this->getDemandas_Familiares_Ult_Mov();

        $Vivienda_Propia= $this->getVivienda_Propia();
        $Semanas_Cotizadas= $this->getSemanas_Cotizadas();
        $Colonia= $this->getColonia();
        $Numero_Empleos= $this->getNumero_Empleos();

        $Demandas_Laborales_Ult_Mov= $this->getDemandas_Laborales_Ult_Mov();
        $Semanas_Descontadas_IMSS= $this->getSemanas_Descontadas_IMSS();
        $Semanas_Descontadas_ISSSTE= $this->getSemanas_Descontadas_ISSSTE();
  

        $stmt = $this->db->prepare("UPDATE rh_candidatos_datos_extra SET
        Nivel_socioeconomico = :Nivel_socioeconomico,
        Renta_Mensual_Estimada = :Renta_Mensual_Estimada,
        Estatus_Laboral_Promedio = :Estatus_Laboral_Promedio,
        Ultimo_Empleador_Duracion = :Ultimo_Empleador_Duracion,
        Salario_Cotizado = :Salario_Cotizado,
        Estimado_desde_22_Anios = :Estimado_desde_22_Anios,
        Agresores_Sexuales = :Agresores_Sexuales,
        Alertas_Internacionales = :Alertas_Internacionales,
        Dueda_SAT = :Dueda_SAT,
        Credito_Hipoteca = :Credito_Hipoteca,
        Estatus_Credito = :Estatus_Credito,
        Puntos_Credito = :Puntos_Credito,
        Subcuenta_Vivienda = :Subcuenta_Vivienda,
        Prestamo_Maximo = :Prestamo_Maximo,
        Descuento_Hipoteca = :Descuento_Hipoteca,
        Derecho_ServicioMedico = :Derecho_ServicioMedico,
        Clinica = :Clinica,
        Clinica_Detalles = :Clinica_Detalles,
        Finiquito = :Finiquito,
        Liquidacion = :Liquidacion,
        Aguinaldo = :Aguinaldo,
        Vacaciones = :Vacaciones,
        Historial_laboral_porcentaje = :Historial_laboral_porcentaje,
        Historial_Legal_Mensaje = :Historial_Legal_Mensaje,
        Promedio_Final = :Promedio_Final,
        Grado_Demandas = :Grado_Demandas,
        Demandas_Penales_Ult_Mov = :Demandas_Penales_Ult_Mov,
        Demandas_Administrativas_Ult_Mov = :Demandas_Administrativas_Ult_Mov,
        Demandas_Civiles_Ult_Mov = :Demandas_Civiles_Ult_Mov,
        Demandas_Familiares_Ult_Mov = :Demandas_Familiares_Ult_Mov,
        Vivienda_Propia = :Vivienda_Propia,
        Semanas_Cotizadas = :Semanas_Cotizadas,
        Colonia = :Colonia,
        Numero_Empleos = :Numero_Empleos,
        Demandas_Laborales_Ult_Mov = :Demandas_Laborales_Ult_Mov,
        Semanas_Descontadas_IMSS = :Semanas_Descontadas_IMSS,
        Semanas_Descontadas_ISSSTE = :Semanas_Descontadas_ISSSTE
        WHERE Candidato = :Candidato");
    


        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
        $stmt->bindParam(":Nivel_socioeconomico", $Nivel_socioeconomico, PDO::PARAM_STR);
        $stmt->bindParam(":Renta_Mensual_Estimada", $Renta_Mensual_Estimada, PDO::PARAM_STR);
        $stmt->bindParam(":Estatus_Laboral_Promedio", $Estatus_Laboral_Promedio, PDO::PARAM_STR);
        $stmt->bindParam(":Ultimo_Empleador_Duracion", $Ultimo_Empleador_Duracion, PDO::PARAM_STR);
        $stmt->bindParam(":Salario_Cotizado", $Salario_Cotizado, PDO::PARAM_STR);
        $stmt->bindParam(":Estimado_desde_22_Anios", $Estimado_desde_22_Anios, PDO::PARAM_STR);
        $stmt->bindParam(":Agresores_Sexuales", $Agresores_Sexuales, PDO::PARAM_STR);
        $stmt->bindParam(":Alertas_Internacionales", $Alertas_Internacionales, PDO::PARAM_STR);
        $stmt->bindParam(":Dueda_SAT", $Dueda_SAT, PDO::PARAM_STR);
        $stmt->bindParam(":Credito_Hipoteca", $Credito_Hipoteca, PDO::PARAM_STR);
        $stmt->bindParam(":Estatus_Credito", $Estatus_Credito, PDO::PARAM_STR);
        $stmt->bindParam(":Puntos_Credito", $Puntos_Credito, PDO::PARAM_STR);
        $stmt->bindParam(":Subcuenta_Vivienda", $Subcuenta_Vivienda, PDO::PARAM_STR);
        $stmt->bindParam(":Prestamo_Maximo", $Prestamo_Maximo, PDO::PARAM_STR);
        $stmt->bindParam(":Descuento_Hipoteca", $Descuento_Hipoteca, PDO::PARAM_STR);
        $stmt->bindParam(":Derecho_ServicioMedico", $Derecho_ServicioMedico, PDO::PARAM_STR);
        $stmt->bindParam(":Clinica", $Clinica, PDO::PARAM_STR);
        $stmt->bindParam(":Clinica_Detalles", $Clinica_Detalles, PDO::PARAM_STR);
        $stmt->bindParam(":Finiquito", $Finiquito, PDO::PARAM_STR);
        $stmt->bindParam(":Liquidacion", $Liquidacion, PDO::PARAM_STR);
        $stmt->bindParam(":Aguinaldo", $Aguinaldo, PDO::PARAM_STR);
        $stmt->bindParam(":Vacaciones", $Vacaciones, PDO::PARAM_STR);
        $stmt->bindParam(":Historial_laboral_porcentaje", $Historial_laboral_porcentaje, PDO::PARAM_STR);
        $stmt->bindParam(":Historial_Legal_Mensaje", $Historial_Legal_Mensaje, PDO::PARAM_STR);
        $stmt->bindParam(":Promedio_Final", $Promedio_Final, PDO::PARAM_STR);
        $stmt->bindParam(":Grado_Demandas", $Grado_Demandas, PDO::PARAM_STR);
        $stmt->bindParam(":Demandas_Penales_Ult_Mov", $Demandas_Penales_Ult_Mov, PDO::PARAM_STR);
        $stmt->bindParam(":Demandas_Administrativas_Ult_Mov", $Demandas_Administrativas_Ult_Mov, PDO::PARAM_STR);
        $stmt->bindParam(":Demandas_Civiles_Ult_Mov", $Demandas_Civiles_Ult_Mov, PDO::PARAM_STR);
        $stmt->bindParam(":Demandas_Familiares_Ult_Mov", $Demandas_Familiares_Ult_Mov, PDO::PARAM_STR);
        $stmt->bindParam(":Vivienda_Propia", $Vivienda_Propia, PDO::PARAM_STR);
        $stmt->bindParam(":Semanas_Cotizadas", $Semanas_Cotizadas, PDO::PARAM_STR);
        $stmt->bindParam(":Colonia", $Colonia, PDO::PARAM_STR);
        $stmt->bindParam(":Numero_Empleos", $Numero_Empleos, PDO::PARAM_STR);
        $stmt->bindParam(":Demandas_Laborales_Ult_Mov", $Demandas_Laborales_Ult_Mov, PDO::PARAM_STR);
        $stmt->bindParam(":Semanas_Descontadas_IMSS", $Semanas_Descontadas_IMSS, PDO::PARAM_STR);
        $stmt->bindParam(":Semanas_Descontadas_ISSSTE", $Semanas_Descontadas_ISSSTE, PDO::PARAM_STR);
        $flag=$stmt->execute();
		   if ($flag) {
            $result = true;
        }
        return $result;
    }
	
	  public function duplicate( $candidate){
		$result = false;

		$Candidato = $this->getCandidato();
        $Folio = $candidate;
	//,numero_cohabitantes,numero_economia,estudio_finalizado   ,numero_cohabitantes,numero_economia,estudio_finalizado
		$stmt = $this->db->prepare("INSERT INTO rh_Candidatos_Datos_Extra(Candidato,Nivel_socioeconomico,Renta_Mensual_Estimada,Estatus_Laboral_Promedio,Ultimo_Empleador_Duracion,Salario_Cotizado,Estimado_desde_22_Anios,Agresores_Sexuales,Alertas_Internacionales,Dueda_SAT,Credito_Hipoteca,Estatus_Credito,Puntos_Credito,Subcuenta_Vivienda,Prestamo_Maximo,Descuento_Hipoteca,Derecho_ServicioMedico,Clinica,Clinica_Detalles,Finiquito,Liquidacion,Aguinaldo,Vacaciones,Historial_laboral_porcentaje,Historial_Legal_Mensaje,Promedio_Final,Grado_Demandas,Demandas_Penales_Ult_Mov,Demandas_Administrativas_Ult_Mov,Demandas_Civiles_Ult_Mov,Demandas_Familiares_Ult_Mov,Vivienda_Propia,Semanas_Cotizadas,Colonia,Numero_Empleos,Semanas_Descontadas_IMSS,Semanas_Descontadas_ISSSTE,Demandas_Laborales_Ult_Mov,rfc,cedula,cedula_manual,cedula_nombre,certificados,issste,fovissste,nss,vigencia,imss,legal,nlf,pep,finalizados) SELECT :Candidato,Nivel_socioeconomico,Renta_Mensual_Estimada,Estatus_Laboral_Promedio,Ultimo_Empleador_Duracion,Salario_Cotizado,Estimado_desde_22_Anios,Agresores_Sexuales,Alertas_Internacionales,Dueda_SAT,Credito_Hipoteca,Estatus_Credito,Puntos_Credito,Subcuenta_Vivienda,Prestamo_Maximo,Descuento_Hipoteca,Derecho_ServicioMedico,Clinica,Clinica_Detalles,Finiquito,Liquidacion,Aguinaldo,Vacaciones,Historial_laboral_porcentaje,Historial_Legal_Mensaje,Promedio_Final,Grado_Demandas,Demandas_Penales_Ult_Mov,Demandas_Administrativas_Ult_Mov,Demandas_Civiles_Ult_Mov,Demandas_Familiares_Ult_Mov,Vivienda_Propia,Semanas_Cotizadas,Colonia,Numero_Empleos,Semanas_Descontadas_IMSS,Semanas_Descontadas_ISSSTE,Demandas_Laborales_Ult_Mov,rfc,cedula,cedula_manual,cedula_nombre,certificados,issste,fovissste,nss,vigencia,imss,legal,nlf,pep,finalizados 
        FROM rh_Candidatos_Datos_Extra WHERE Candidato=:Folio");

        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Folio", $Folio, PDO::PARAM_INT);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }
	
		 public function UpdateDatosExtras()
    {
        $Candidato = $this->getCandidato();
        $Nivel_socioeconomico = $this->getNivel_socioeconomico();
        $Renta_Mensual_Estimada = $this->getRenta_Mensual_Estimada();
        $Estatus_Laboral_Promedio = $this->getEstatus_Laboral_Promedio();
        $Ultimo_Empleador_Duracion = $this->getUltimo_Empleador_Duracion();
        $Salario_Cotizado = $this->getSalario_Cotizado();
        $Estimado_desde_22_Anios = $this->getEstimado_desde_22_Anios();
        $Agresores_Sexuales = $this->getAgresores_Sexuales();
        $Alertas_Internacionales = $this->getAlertas_Internacionales();
        $Dueda_SAT = $this->getDueda_SAT();
        $Credito_Hipoteca = $this->getCredito_Hipoteca();
        $Estatus_Credito = $this->getEstatus_Credito();
        $Puntos_Credito = $this->getPuntos_Credito();
        $Subcuenta_Vivienda = $this->getSubcuenta_Vivienda();
        $Prestamo_Maximo = $this->getPrestamo_Maximo();
        $Descuento_Hipoteca = $this->getDescuento_Hipoteca();
        $Derecho_ServicioMedico = $this->getDerecho_ServicioMedico();
        $Clinica = $this->getClinica();
        $Clinica_Detalles = $this->getClinica_Detalles();
        $Finiquito = $this->getFiniquito();
        $Liquidacion = $this->getLiquidacion();
        $Aguinaldo = $this->getAguinaldo();
        $Vacaciones = $this->getVacaciones();
        $Historial_laboral_porcentaje = $this->getHistorial_laboral_porcentaje();
        $Historial_Legal_Mensaje = $this->getHistorial_Legal_Mensaje();
        $Promedio_Final = $this->getPromedio_Final();
        $Grado_Demandas = $this->getGrado_Demandas();
        $Vivienda_Propia= $this->getVivienda_Propia();
        $Semanas_Cotizadas= $this->getSemanas_Cotizadas();
        $Colonia= $this->getColonia();
        $Numero_Empleos= $this->getNumero_Empleos();
        $Semanas_Descontadas_IMSS= $this->getSemanas_Descontadas_IMSS();
        $Semanas_Descontadas_ISSSTE= $this->getSemanas_Descontadas_ISSSTE();
  
		
        $stmt = $this->db->prepare("UPDATE rh_candidatos_datos_extra SET
        Nivel_socioeconomico = :Nivel_socioeconomico,
        Renta_Mensual_Estimada = :Renta_Mensual_Estimada,
        Estatus_Laboral_Promedio = :Estatus_Laboral_Promedio,
        Ultimo_Empleador_Duracion = :Ultimo_Empleador_Duracion,
        Salario_Cotizado = :Salario_Cotizado,
        Estimado_desde_22_Anios = :Estimado_desde_22_Anios,
        Agresores_Sexuales = :Agresores_Sexuales,
        Alertas_Internacionales = :Alertas_Internacionales,
        Dueda_SAT = :Dueda_SAT,
        Credito_Hipoteca = :Credito_Hipoteca,
        Estatus_Credito = :Estatus_Credito,
        Puntos_Credito = :Puntos_Credito,
        Subcuenta_Vivienda = :Subcuenta_Vivienda,
        Prestamo_Maximo = :Prestamo_Maximo,
        Descuento_Hipoteca = :Descuento_Hipoteca,
        Derecho_ServicioMedico = :Derecho_ServicioMedico,
        Clinica = :Clinica,
        Clinica_Detalles = :Clinica_Detalles,
        Finiquito = :Finiquito,
        Liquidacion = :Liquidacion,
        Aguinaldo = :Aguinaldo,
        Vacaciones = :Vacaciones,
        Historial_laboral_porcentaje = :Historial_laboral_porcentaje,
        Historial_Legal_Mensaje = :Historial_Legal_Mensaje,
        Promedio_Final = :Promedio_Final,
        Grado_Demandas = :Grado_Demandas,
        Vivienda_Propia = :Vivienda_Propia,
        Semanas_Cotizadas = :Semanas_Cotizadas,
        Colonia = :Colonia,
        Numero_Empleos = :Numero_Empleos,
        Semanas_Descontadas_IMSS = :Semanas_Descontadas_IMSS,
        Semanas_Descontadas_ISSSTE = :Semanas_Descontadas_ISSSTE
        WHERE Candidato = :Candidato");
    


        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
        $stmt->bindParam(":Nivel_socioeconomico", $Nivel_socioeconomico, PDO::PARAM_STR);
        $stmt->bindParam(":Renta_Mensual_Estimada", $Renta_Mensual_Estimada, PDO::PARAM_STR);
        $stmt->bindParam(":Estatus_Laboral_Promedio", $Estatus_Laboral_Promedio, PDO::PARAM_STR);
        $stmt->bindParam(":Ultimo_Empleador_Duracion", $Ultimo_Empleador_Duracion, PDO::PARAM_STR);
        $stmt->bindParam(":Salario_Cotizado", $Salario_Cotizado, PDO::PARAM_STR);
        $stmt->bindParam(":Estimado_desde_22_Anios", $Estimado_desde_22_Anios, PDO::PARAM_STR);
        $stmt->bindParam(":Agresores_Sexuales", $Agresores_Sexuales, PDO::PARAM_STR);
        $stmt->bindParam(":Alertas_Internacionales", $Alertas_Internacionales, PDO::PARAM_STR);
        $stmt->bindParam(":Dueda_SAT", $Dueda_SAT, PDO::PARAM_STR);
        $stmt->bindParam(":Credito_Hipoteca", $Credito_Hipoteca, PDO::PARAM_STR);
        $stmt->bindParam(":Estatus_Credito", $Estatus_Credito, PDO::PARAM_STR);
        $stmt->bindParam(":Puntos_Credito", $Puntos_Credito, PDO::PARAM_STR);
        $stmt->bindParam(":Subcuenta_Vivienda", $Subcuenta_Vivienda, PDO::PARAM_STR);
        $stmt->bindParam(":Prestamo_Maximo", $Prestamo_Maximo, PDO::PARAM_STR);
        $stmt->bindParam(":Descuento_Hipoteca", $Descuento_Hipoteca, PDO::PARAM_STR);
        $stmt->bindParam(":Derecho_ServicioMedico", $Derecho_ServicioMedico, PDO::PARAM_STR);
        $stmt->bindParam(":Clinica", $Clinica, PDO::PARAM_STR);
        $stmt->bindParam(":Clinica_Detalles", $Clinica_Detalles, PDO::PARAM_STR);
        $stmt->bindParam(":Finiquito", $Finiquito, PDO::PARAM_STR);
        $stmt->bindParam(":Liquidacion", $Liquidacion, PDO::PARAM_STR);
        $stmt->bindParam(":Aguinaldo", $Aguinaldo, PDO::PARAM_STR);
        $stmt->bindParam(":Vacaciones", $Vacaciones, PDO::PARAM_STR);
        $stmt->bindParam(":Historial_laboral_porcentaje", $Historial_laboral_porcentaje, PDO::PARAM_STR);
        $stmt->bindParam(":Historial_Legal_Mensaje", $Historial_Legal_Mensaje, PDO::PARAM_STR);
        $stmt->bindParam(":Promedio_Final", $Promedio_Final, PDO::PARAM_STR);
        $stmt->bindParam(":Grado_Demandas", $Grado_Demandas, PDO::PARAM_STR);
        $stmt->bindParam(":Vivienda_Propia", $Vivienda_Propia, PDO::PARAM_STR);
        $stmt->bindParam(":Semanas_Cotizadas", $Semanas_Cotizadas, PDO::PARAM_STR);
        $stmt->bindParam(":Colonia", $Colonia, PDO::PARAM_STR);
        $stmt->bindParam(":Numero_Empleos", $Numero_Empleos, PDO::PARAM_STR);
        $stmt->bindParam(":Semanas_Descontadas_IMSS", $Semanas_Descontadas_IMSS, PDO::PARAM_STR);
        $stmt->bindParam(":Semanas_Descontadas_ISSSTE", $Semanas_Descontadas_ISSSTE, PDO::PARAM_STR);
        $stmt->execute();
		 
		 
        $flag = $stmt->execute();
        $result = false;
        if ($flag) {
            $result = true;
        }
        return $result;
    }
	
	
	///////////////////////////////////////////////gabo
	
	
	
    public function crear()
    {
        $Candidato = $this->getCandidato();
        $Nivel_socioeconomico = $this->getNivel_socioeconomico();
        $Renta_Mensual_Estimada = $this->getRenta_Mensual_Estimada();
        $Estatus_Laboral_Promedio = $this->getEstatus_Laboral_Promedio();
        $Ultimo_Empleador_Duracion = $this->getUltimo_Empleador_Duracion();
        $Salario_Cotizado = $this->getSalario_Cotizado();
        $Estimado_desde_22_Anios = $this->getEstimado_desde_22_Anios();
        $Agresores_Sexuales = $this->getAgresores_Sexuales();
        $Alertas_Internacionales = $this->getAlertas_Internacionales();
        $Dueda_SAT = $this->getDueda_SAT();
        $Credito_Hipoteca = $this->getCredito_Hipoteca();
        $Estatus_Credito = $this->getEstatus_Credito();
        $Puntos_Credito = $this->getPuntos_Credito();
        $Subcuenta_Vivienda = $this->getSubcuenta_Vivienda();
        $Prestamo_Maximo = $this->getPrestamo_Maximo();
        $Descuento_Hipoteca = $this->getDescuento_Hipoteca();
        $Derecho_ServicioMedico = $this->getDerecho_ServicioMedico();
        $Clinica = $this->getClinica();
        $Clinica_Detalles = $this->getClinica_Detalles();
        $Finiquito = $this->getFiniquito();
        $Liquidacion = $this->getLiquidacion();
        $Aguinaldo = $this->getAguinaldo();
        $Vacaciones = $this->getVacaciones();
        $Historial_laboral_porcentaje = $this->getHistorial_laboral_porcentaje();
        $Historial_Legal_Mensaje = $this->getHistorial_Legal_Mensaje();
        $Promedio_Final = $this->getPromedio_Final();
        $Grado_Demandas = $this->getGrado_Demandas();
        $Demandas_Penales_Ult_Mov = $this->getDemandas_Penales_Ult_Mov();
        $Demandas_Administrativas_Ult_Mov = $this->getDemandas_Administrativas_Ult_Mov();
        $Demandas_Civiles_Ult_Mov = $this->getDemandas_Civiles_Ult_Mov();
        $Demandas_Familiares_Ult_Mov = $this->getDemandas_Familiares_Ult_Mov();

        $Vivienda_Propia= $this->getVivienda_Propia();
        $Semanas_Cotizadas= $this->getSemanas_Cotizadas();
        $Colonia= $this->getColonia();
        $Numero_Empleos= $this->getNumero_Empleos();

        $Demandas_Laborales_Ult_Mov= $this->getDemandas_Laborales_Ult_Mov();
        $Semanas_Descontadas_IMSS= $this->getSemanas_Descontadas_IMSS();
        $Semanas_Descontadas_ISSSTE= $this->getSemanas_Descontadas_ISSSTE();
		
		$rfc=	$this->getRfc();
		$cedula=	$this->getCedula();
		$cedula_manual=	$this->getCedula_manual();
		$cedula_nombre=	$this->getCedula_nombre();
		$certificados=	$this->getCertificados();
		$issste=	$this->getIssste();
		$fovissste=	$this->getFovissste();
		$nss=	$this->getNss();
		$vigencia=	$this->getVigencia();
		$imss=	$this->getImss();
		$legal=	$this->getLegal();
		$nlf=	$this->getNlf();
		$pep=	$this->getPep();
		$finalizados=	$this->getFinalizados();
		
        $promedio_trabajos= $this->getPromedio_trabajos();
			

        $stmt = $this->db->prepare("INSERT INTO rh_candidatos_datos_extra(
            Candidato,
            Nivel_socioeconomico,
            Renta_Mensual_Estimada,
            Estatus_Laboral_Promedio,
            Ultimo_Empleador_Duracion,
            Salario_Cotizado,
            Estimado_desde_22_Anios,
            Agresores_Sexuales,
            Alertas_Internacionales,
            Dueda_SAT,
            Credito_Hipoteca,
            Estatus_Credito,
            Puntos_Credito,
            Subcuenta_Vivienda,
            Prestamo_Maximo,
            Descuento_Hipoteca,
            Derecho_ServicioMedico,
            Clinica,
            Clinica_Detalles,
            Finiquito,
            Liquidacion,
            Aguinaldo,
            Vacaciones,
            Historial_laboral_porcentaje,
            Historial_Legal_Mensaje,
            Promedio_Final,
            Grado_Demandas,
            Demandas_Penales_Ult_Mov,
            Demandas_Administrativas_Ult_Mov,
            Demandas_Civiles_Ult_Mov,
            Demandas_Familiares_Ult_Mov,
            Vivienda_Propia,
            Semanas_Cotizadas,
            Colonia,
            Numero_Empleos,
            Demandas_Laborales_Ult_Mov,
            Semanas_Descontadas_IMSS,
            Semanas_Descontadas_ISSSTE,
			rfc,
			cedula,
			cedula_manual,
			cedula_nombre,
			certificados,
			issste,
			fovissste,
			nss,
			vigencia,
			imss,
			legal,
			nlf,
			pep,
			finalizados,
			promedio_trabajos
        ) VALUES (
            :Candidato,
            :Nivel_socioeconomico,
            :Renta_Mensual_Estimada,
            :Estatus_Laboral_Promedio,
            :Ultimo_Empleador_Duracion,
            :Salario_Cotizado,
            :Estimado_desde_22_Anios,
            :Agresores_Sexuales,
            :Alertas_Internacionales,
            :Dueda_SAT,
            :Credito_Hipoteca,
            :Estatus_Credito,
            :Puntos_Credito,
            :Subcuenta_Vivienda,
            :Prestamo_Maximo,
            :Descuento_Hipoteca,
            :Derecho_ServicioMedico,
            :Clinica,
            :Clinica_Detalles,
            :Finiquito,
            :Liquidacion,
            :Aguinaldo,
            :Vacaciones,
            :Historial_laboral_porcentaje,
            :Historial_Legal_Mensaje,
            :Promedio_Final,
            :Grado_Demandas,
            :Demandas_Penales_Ult_Mov,
            :Demandas_Administrativas_Ult_Mov,
            :Demandas_Civiles_Ult_Mov,
            :Demandas_Familiares_Ult_Mov,
            :Vivienda_Propia,
            :Semanas_Cotizadas,
            :Colonia,
            :Numero_Empleos,
            :Demandas_Laborales_Ult_Mov,
            :Semanas_Descontadas_IMSS,
            :Semanas_Descontadas_ISSSTE,
			:rfc,
			:cedula,
			:cedula_manual,
			:cedula_nombre,
			:certificados,
			:issste,
			:fovissste,
			:nss,
			:vigencia,
			:imss,
			:legal,
			:nlf,
			:pep,
			:finalizados,
			:promedio_trabajos
        )");


        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
        $stmt->bindParam(":Nivel_socioeconomico", $Nivel_socioeconomico, PDO::PARAM_STR);
        $stmt->bindParam(":Renta_Mensual_Estimada", $Renta_Mensual_Estimada, PDO::PARAM_STR);
        $stmt->bindParam(":Estatus_Laboral_Promedio", $Estatus_Laboral_Promedio, PDO::PARAM_STR);
        $stmt->bindParam(":Ultimo_Empleador_Duracion", $Ultimo_Empleador_Duracion, PDO::PARAM_STR);
        $stmt->bindParam(":Salario_Cotizado", $Salario_Cotizado, PDO::PARAM_STR);
        $stmt->bindParam(":Estimado_desde_22_Anios", $Estimado_desde_22_Anios, PDO::PARAM_STR);
        $stmt->bindParam(":Agresores_Sexuales", $Agresores_Sexuales, PDO::PARAM_STR);
        $stmt->bindParam(":Alertas_Internacionales", $Alertas_Internacionales, PDO::PARAM_STR);
        $stmt->bindParam(":Dueda_SAT", $Dueda_SAT, PDO::PARAM_STR);
        $stmt->bindParam(":Credito_Hipoteca", $Credito_Hipoteca, PDO::PARAM_STR);
        $stmt->bindParam(":Estatus_Credito", $Estatus_Credito, PDO::PARAM_STR);
        $stmt->bindParam(":Puntos_Credito", $Puntos_Credito, PDO::PARAM_STR);
        $stmt->bindParam(":Subcuenta_Vivienda", $Subcuenta_Vivienda, PDO::PARAM_STR);
        $stmt->bindParam(":Prestamo_Maximo", $Prestamo_Maximo, PDO::PARAM_STR);
        $stmt->bindParam(":Descuento_Hipoteca", $Descuento_Hipoteca, PDO::PARAM_STR);
        $stmt->bindParam(":Derecho_ServicioMedico", $Derecho_ServicioMedico, PDO::PARAM_STR);
        $stmt->bindParam(":Clinica", $Clinica, PDO::PARAM_STR);
        $stmt->bindParam(":Clinica_Detalles", $Clinica_Detalles, PDO::PARAM_STR);
        $stmt->bindParam(":Finiquito", $Finiquito, PDO::PARAM_STR);
        $stmt->bindParam(":Liquidacion", $Liquidacion, PDO::PARAM_STR);
        $stmt->bindParam(":Aguinaldo", $Aguinaldo, PDO::PARAM_STR);
        $stmt->bindParam(":Vacaciones", $Vacaciones, PDO::PARAM_STR);
        $stmt->bindParam(":Historial_laboral_porcentaje", $Historial_laboral_porcentaje, PDO::PARAM_STR);
        $stmt->bindParam(":Historial_Legal_Mensaje", $Historial_Legal_Mensaje, PDO::PARAM_STR);
        $stmt->bindParam(":Promedio_Final", $Promedio_Final, PDO::PARAM_STR);
        $stmt->bindParam(":Grado_Demandas", $Grado_Demandas, PDO::PARAM_STR);
        $stmt->bindParam(":Demandas_Penales_Ult_Mov", $Demandas_Penales_Ult_Mov, PDO::PARAM_STR);
        $stmt->bindParam(":Demandas_Administrativas_Ult_Mov", $Demandas_Administrativas_Ult_Mov, PDO::PARAM_STR);
        $stmt->bindParam(":Demandas_Civiles_Ult_Mov", $Demandas_Civiles_Ult_Mov, PDO::PARAM_STR);
        $stmt->bindParam(":Demandas_Familiares_Ult_Mov", $Demandas_Familiares_Ult_Mov, PDO::PARAM_STR);
        $stmt->bindParam(":Vivienda_Propia", $Vivienda_Propia, PDO::PARAM_STR);
        $stmt->bindParam(":Semanas_Cotizadas", $Semanas_Cotizadas, PDO::PARAM_STR);
        $stmt->bindParam(":Colonia", $Colonia, PDO::PARAM_STR);
        $stmt->bindParam(":Numero_Empleos", $Numero_Empleos, PDO::PARAM_STR);
        $stmt->bindParam(":Demandas_Laborales_Ult_Mov", $Demandas_Laborales_Ult_Mov, PDO::PARAM_STR);
        $stmt->bindParam(":Semanas_Descontadas_IMSS", $Semanas_Descontadas_IMSS, PDO::PARAM_STR);
        $stmt->bindParam(":Semanas_Descontadas_ISSSTE", $Semanas_Descontadas_ISSSTE, PDO::PARAM_STR);
		
	    $stmt->bindParam(":rfc", $rfc, PDO::PARAM_STR);
        $stmt->bindParam(":cedula", $cedula, PDO::PARAM_STR);
        $stmt->bindParam(":cedula_manual", $cedula_manual, PDO::PARAM_STR);
        $stmt->bindParam(":cedula_nombre", $cedula_nombre, PDO::PARAM_STR);
        $stmt->bindParam(":certificados", $certificados, PDO::PARAM_STR);
        $stmt->bindParam(":issste", $issste, PDO::PARAM_STR);
        $stmt->bindParam(":fovissste", $fovissste, PDO::PARAM_STR);
        $stmt->bindParam(":nss", $nss, PDO::PARAM_STR);
        $stmt->bindParam(":vigencia", $vigencia, PDO::PARAM_STR);
        $stmt->bindParam(":imss", $imss, PDO::PARAM_STR);
        $stmt->bindParam(":legal", $legal, PDO::PARAM_STR);
        $stmt->bindParam(":nlf", $legal, PDO::PARAM_STR);
        $stmt->bindParam(":pep", $pep, PDO::PARAM_STR);
        $stmt->bindParam(":finalizados", $finalizados, PDO::PARAM_STR);
        $stmt->bindParam(":promedio_trabajos", $promedio_trabajos, PDO::PARAM_STR);

        $flag= $stmt->execute();
		
		  if ($flag) {
            $result = true;
        }
        return $result;
    }
	
	public function update()
	{
		$Candidato = $this->getCandidato();
		$Nivel_socioeconomico = $this->getNivel_socioeconomico();
		$Renta_Mensual_Estimada = $this->getRenta_Mensual_Estimada();
		$Estatus_Laboral_Promedio = $this->getEstatus_Laboral_Promedio();
		$Ultimo_Empleador_Duracion = $this->getUltimo_Empleador_Duracion();
		$Salario_Cotizado = $this->getSalario_Cotizado();
		$Estimado_desde_22_Anios = $this->getEstimado_desde_22_Anios();
		$Agresores_Sexuales = $this->getAgresores_Sexuales();
		$Alertas_Internacionales = $this->getAlertas_Internacionales();
		$Dueda_SAT = $this->getDueda_SAT();
		$Credito_Hipoteca = $this->getCredito_Hipoteca();
		$Estatus_Credito = $this->getEstatus_Credito();
		$Puntos_Credito = $this->getPuntos_Credito();
		$Subcuenta_Vivienda = $this->getSubcuenta_Vivienda();
		$Prestamo_Maximo = $this->getPrestamo_Maximo();
		$Descuento_Hipoteca = $this->getDescuento_Hipoteca();
		$Derecho_ServicioMedico = $this->getDerecho_ServicioMedico();
		$Clinica = $this->getClinica();
		$Clinica_Detalles = $this->getClinica_Detalles();
		$Finiquito = $this->getFiniquito();
		$Liquidacion = $this->getLiquidacion();
		$Aguinaldo = $this->getAguinaldo();
		$Vacaciones = $this->getVacaciones();
		$Historial_laboral_porcentaje = $this->getHistorial_laboral_porcentaje();
		$Historial_Legal_Mensaje = $this->getHistorial_Legal_Mensaje();
		$Promedio_Final = $this->getPromedio_Final();
		$Grado_Demandas = $this->getGrado_Demandas();
		$Demandas_Penales_Ult_Mov = $this->getDemandas_Penales_Ult_Mov();
		$Demandas_Administrativas_Ult_Mov = $this->getDemandas_Administrativas_Ult_Mov();
		$Demandas_Civiles_Ult_Mov = $this->getDemandas_Civiles_Ult_Mov();
		$Demandas_Familiares_Ult_Mov = $this->getDemandas_Familiares_Ult_Mov();

		$Vivienda_Propia = $this->getVivienda_Propia();
		$Semanas_Cotizadas = $this->getSemanas_Cotizadas();
		$Colonia = $this->getColonia();
		$Numero_Empleos = $this->getNumero_Empleos();

		$Demandas_Laborales_Ult_Mov = $this->getDemandas_Laborales_Ult_Mov();
		$Semanas_Descontadas_IMSS = $this->getSemanas_Descontadas_IMSS();
		$Semanas_Descontadas_ISSSTE = $this->getSemanas_Descontadas_ISSSTE();

		$rfc = $this->getRfc();
		$cedula = $this->getCedula();
		$cedula_manual = $this->getCedula_manual();
		$cedula_nombre = $this->getCedula_nombre();
		$certificados = $this->getCertificados();
		$issste = $this->getIssste();
		$fovissste = $this->getFovissste();
		$nss = $this->getNss();
		$vigencia = $this->getVigencia();
		$imss = $this->getImss();
		$legal = $this->getLegal();
		$nlf = $this->getNlf();  // Corrige aquí si es necesario
		$pep = $this->getPep();
		$finalizados = $this->getFinalizados();
		 $promedio_trabajos= $this->getPromedio_trabajos();

		$stmt = $this->db->prepare("UPDATE rh_candidatos_datos_extra SET
			Nivel_socioeconomico = :Nivel_socioeconomico,
			Renta_Mensual_Estimada = :Renta_Mensual_Estimada,
			Estatus_Laboral_Promedio = :Estatus_Laboral_Promedio,
			Ultimo_Empleador_Duracion = :Ultimo_Empleador_Duracion,
			Salario_Cotizado = :Salario_Cotizado,
			Estimado_desde_22_Anios = :Estimado_desde_22_Anios,
			Agresores_Sexuales = :Agresores_Sexuales,
			Alertas_Internacionales = :Alertas_Internacionales,
			Dueda_SAT = :Dueda_SAT,
			Credito_Hipoteca = :Credito_Hipoteca,
			Estatus_Credito = :Estatus_Credito,
			Puntos_Credito = :Puntos_Credito,
			Subcuenta_Vivienda = :Subcuenta_Vivienda,
			Prestamo_Maximo = :Prestamo_Maximo,
			Descuento_Hipoteca = :Descuento_Hipoteca,
			Derecho_ServicioMedico = :Derecho_ServicioMedico,
			Clinica = :Clinica,
			Clinica_Detalles = :Clinica_Detalles,
			Finiquito = :Finiquito,
			Liquidacion = :Liquidacion,
			Aguinaldo = :Aguinaldo,
			Vacaciones = :Vacaciones,
			Historial_laboral_porcentaje = :Historial_laboral_porcentaje,
			Historial_Legal_Mensaje = :Historial_Legal_Mensaje,
			Promedio_Final = :Promedio_Final,
			Grado_Demandas = :Grado_Demandas,
			Demandas_Penales_Ult_Mov = :Demandas_Penales_Ult_Mov,
			Demandas_Administrativas_Ult_Mov = :Demandas_Administrativas_Ult_Mov,
			Demandas_Civiles_Ult_Mov = :Demandas_Civiles_Ult_Mov,
			Demandas_Familiares_Ult_Mov = :Demandas_Familiares_Ult_Mov,
			Vivienda_Propia = :Vivienda_Propia,
			Semanas_Cotizadas = :Semanas_Cotizadas,
			Colonia = :Colonia,
			Numero_Empleos = :Numero_Empleos,
			Demandas_Laborales_Ult_Mov = :Demandas_Laborales_Ult_Mov,
			Semanas_Descontadas_IMSS = :Semanas_Descontadas_IMSS,
			Semanas_Descontadas_ISSSTE = :Semanas_Descontadas_ISSSTE,
			rfc = :rfc,
			cedula = :cedula,
			cedula_manual = :cedula_manual,
			cedula_nombre = :cedula_nombre,
			certificados = :certificados,
			issste = :issste,
			fovissste = :fovissste,
			nss = :nss,
			vigencia = :vigencia,
			imss = :imss,
			legal = :legal,
			nlf = :nlf,
			pep = :pep,
			finalizados = :finalizados,
			promedio_trabajos=:promedio_trabajos
			WHERE Candidato = :Candidato");

		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
		$stmt->bindParam(":Nivel_socioeconomico", $Nivel_socioeconomico, PDO::PARAM_STR);
		$stmt->bindParam(":Renta_Mensual_Estimada", $Renta_Mensual_Estimada, PDO::PARAM_STR);
		$stmt->bindParam(":Estatus_Laboral_Promedio", $Estatus_Laboral_Promedio, PDO::PARAM_STR);
		$stmt->bindParam(":Ultimo_Empleador_Duracion", $Ultimo_Empleador_Duracion, PDO::PARAM_STR);
		$stmt->bindParam(":Salario_Cotizado", $Salario_Cotizado, PDO::PARAM_STR);
		$stmt->bindParam(":Estimado_desde_22_Anios", $Estimado_desde_22_Anios, PDO::PARAM_STR);
		$stmt->bindParam(":Agresores_Sexuales", $Agresores_Sexuales, PDO::PARAM_STR);
		$stmt->bindParam(":Alertas_Internacionales", $Alertas_Internacionales, PDO::PARAM_STR);
		$stmt->bindParam(":Dueda_SAT", $Dueda_SAT, PDO::PARAM_STR);
		$stmt->bindParam(":Credito_Hipoteca", $Credito_Hipoteca, PDO::PARAM_STR);
		$stmt->bindParam(":Estatus_Credito", $Estatus_Credito, PDO::PARAM_STR);
		$stmt->bindParam(":Puntos_Credito", $Puntos_Credito, PDO::PARAM_STR);
		$stmt->bindParam(":Subcuenta_Vivienda", $Subcuenta_Vivienda, PDO::PARAM_STR);
		$stmt->bindParam(":Prestamo_Maximo", $Prestamo_Maximo, PDO::PARAM_STR);
		$stmt->bindParam(":Descuento_Hipoteca", $Descuento_Hipoteca, PDO::PARAM_STR);
		$stmt->bindParam(":Derecho_ServicioMedico", $Derecho_ServicioMedico, PDO::PARAM_STR);
		$stmt->bindParam(":Clinica", $Clinica, PDO::PARAM_STR);
		$stmt->bindParam(":Clinica_Detalles", $Clinica_Detalles, PDO::PARAM_STR);
		$stmt->bindParam(":Finiquito", $Finiquito, PDO::PARAM_STR);
		$stmt->bindParam(":Liquidacion", $Liquidacion, PDO::PARAM_STR);
		$stmt->bindParam(":Aguinaldo", $Aguinaldo, PDO::PARAM_STR);
		$stmt->bindParam(":Vacaciones", $Vacaciones, PDO::PARAM_STR);
		$stmt->bindParam(":Historial_laboral_porcentaje", $Historial_laboral_porcentaje, PDO::PARAM_STR);
		$stmt->bindParam(":Historial_Legal_Mensaje", $Historial_Legal_Mensaje, PDO::PARAM_STR);
		$stmt->bindParam(":Promedio_Final", $Promedio_Final, PDO::PARAM_STR);
		$stmt->bindParam(":Grado_Demandas", $Grado_Demandas, PDO::PARAM_STR);
		$stmt->bindParam(":Demandas_Penales_Ult_Mov", $Demandas_Penales_Ult_Mov, PDO::PARAM_STR);
		$stmt->bindParam(":Demandas_Administrativas_Ult_Mov", $Demandas_Administrativas_Ult_Mov, PDO::PARAM_STR);
		$stmt->bindParam(":Demandas_Civiles_Ult_Mov", $Demandas_Civiles_Ult_Mov, PDO::PARAM_STR);
		$stmt->bindParam(":Demandas_Familiares_Ult_Mov", $Demandas_Familiares_Ult_Mov, PDO::PARAM_STR);
		$stmt->bindParam(":Vivienda_Propia", $Vivienda_Propia, PDO::PARAM_STR);
		$stmt->bindParam(":Semanas_Cotizadas", $Semanas_Cotizadas, PDO::PARAM_STR);
		$stmt->bindParam(":Colonia", $Colonia, PDO::PARAM_STR);
		$stmt->bindParam(":Numero_Empleos", $Numero_Empleos, PDO::PARAM_STR);
		$stmt->bindParam(":Demandas_Laborales_Ult_Mov", $Demandas_Laborales_Ult_Mov, PDO::PARAM_STR);
		$stmt->bindParam(":Semanas_Descontadas_IMSS", $Semanas_Descontadas_IMSS, PDO::PARAM_STR);
		$stmt->bindParam(":Semanas_Descontadas_ISSSTE", $Semanas_Descontadas_ISSSTE, PDO::PARAM_STR);

		$stmt->bindParam(":rfc", $rfc, PDO::PARAM_STR);
		$stmt->bindParam(":cedula", $cedula, PDO::PARAM_STR);
		$stmt->bindParam(":cedula_manual", $cedula_manual, PDO::PARAM_STR);
		$stmt->bindParam(":cedula_nombre", $cedula_nombre, PDO::PARAM_STR);
		$stmt->bindParam(":certificados", $certificados, PDO::PARAM_STR);
		$stmt->bindParam(":issste", $issste, PDO::PARAM_STR);
		$stmt->bindParam(":fovissste", $fovissste, PDO::PARAM_STR);
		$stmt->bindParam(":nss", $nss, PDO::PARAM_STR);
		$stmt->bindParam(":vigencia", $vigencia, PDO::PARAM_STR);
		$stmt->bindParam(":imss", $imss, PDO::PARAM_STR);
		$stmt->bindParam(":legal", $legal, PDO::PARAM_STR);
		$stmt->bindParam(":nlf", $nlf, PDO::PARAM_STR);  // Asegúrate de usar la variable correcta
		$stmt->bindParam(":pep", $pep, PDO::PARAM_STR);
		$stmt->bindParam(":finalizados", $finalizados, PDO::PARAM_STR);
		$stmt->bindParam(":promedio_trabajos", $promedio_trabajos, PDO::PARAM_STR);


		$result = false;  // Inicializa la variable
		$flag = $stmt->execute();
		if ($flag) {
			$result = true;
		}
		return $result;
	}

	public function actualizarLegal()
    {
        $result = false;

        $legal = $this->getLegal();
        $Candidato = $this->getCandidato();

        $stmt = $this->db->prepare("UPDATE  rh_Candidatos_Datos_Extra 
                                        SET legal = :legal 
                                    WHERE   Candidato = :Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
        $stmt->bindParam(":legal", $legal, PDO::PARAM_STR);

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

        $stmt = $this->db->prepare("UPDATE  rh_Candidatos_Datos_Extra 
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
	
	
	public function hayImms(){
        $Candidato = $this->getCandidato();

        $stmt = $this->db->prepare("SELECT imss FROM rh_Candidatos_Datos_Extra WHERE Candidato = :Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);

        $stmt->execute();
		$fetch =  $stmt->fetchObject();
		return $fetch;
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
	
	    public function actualizarNSS()
    {
        $result = false;

        $nss = $this->getNss();
        $Candidato = $this->getCandidato();

        $stmt = $this->db->prepare("UPDATE  rh_Candidatos_Datos_Extra 
                                        SET nss = :nss 
                                    WHERE   Candidato = :Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
        $stmt->bindParam(":nss", $nss, PDO::PARAM_STR);

        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
        }
        return $result;
    }
	
		    public function actualizarSubdelegacion()
    {
        $result = false;

        $semanas = $this->getSemanas_Cotizadas();
		$empleos = $this->getNumero_Empleos();

        $Candidato = $this->getCandidato();

        $stmt = $this->db->prepare("UPDATE  rh_Candidatos_Datos_Extra 
                                        SET semanas_cotizadas = :semanas,
										    numero_empleos =:empleos
                                    WHERE   Candidato = :Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
        $stmt->bindParam(":semanas", $semanas, PDO::PARAM_STR);
		$stmt->bindParam(":empleos", $empleos, PDO::PARAM_STR);


        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
        }
        return $result;
    }
	
	public function actualizarImss_Semanas()
    {
        $result = false;

        $Candidato = $this->getCandidato();
        $imss = $this->getImss();
        $Semanas_Cotizadas = $this->getSemanas_Cotizadas();
        $Semanas_Descontadas = $this->getSemanas_Descontadas_IMSS();
        $Semanas_Reintegradas = $this->getSemanas_Reintegradas();
        $Total_Semanas_Cotizadas = $this->getTotal_Semanas_Cotizadas();

        $stmt = $this->db->prepare("UPDATE  rh_Candidatos_Datos_Extra 
                                        SET imss = :imss, 
                                            Semanas_Cotizadas = :Semanas_Cotizadas,
                                            Semanas_Descontadas_IMSS = :Semanas_Descontadas,
                                            Semanas_Reintegradas = :Semanas_Reintegradas,
                                            Total_Semanas_Cotizadas = :Total_Semanas_Cotizadas
                                    WHERE   Candidato = :Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":imss", $imss, PDO::PARAM_STR);
        $stmt->bindParam(":Semanas_Cotizadas", $Semanas_Cotizadas, PDO::PARAM_STR);
        $stmt->bindParam(":Semanas_Descontadas", $Semanas_Descontadas, PDO::PARAM_STR);
        $stmt->bindParam(":Semanas_Reintegradas", $Semanas_Reintegradas, PDO::PARAM_STR);
        $stmt->bindParam(":Total_Semanas_Cotizadas", $Total_Semanas_Cotizadas, PDO::PARAM_STR);

        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
        }
        return $result;
    }
	
}

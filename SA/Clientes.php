<?php

class Clientes{
 
    private $Cliente;
    private $Empresa;
    private $Nombre_Cliente;
    private $ESE;
    private $RAL;
    private $Investigacion_L;
    private $Paquetes;
    private $Plazo_Credito;
    private $Corte_Servicio;
    private $Fechas_Especificas;
    private $OC_NP;
    private $Recepcion_Facturas;
    private $Uso_Portal;
    private $Portal_Direccion;
    private $Portal_Usuario;
    private $Portal_Contraseña;
    private $Centro_Costos;
    private $Cuentas_Contacto;
    private $Cuentas_Correo;
    private $Cuentas_Telefono;
    private $Cuentas_Extension;
    private $Comentario;
    private $Fecha_Registro;
    private $Dias_Credito;
    private $Activo;
	private $Validacion_Licencia;
	private $ESE_Visita;
	private $SMART;
	private $Tiene_IL;
	private $Tiene_ESE;
	private $Tiene_SOI;
	private $Tiene_SMART;
	private $creado_por;
	private $Eliminado_por;
	private $Fecha_eliminado;
	private $años_laborando;
	private $Tiene_VISITA;
	private $Tiene_ACTUALIZAR;
    private $Representante_Legal;
	private $Tiene_HomeOffice;
	private $Tiene_ISELA;
	private $Tiene_VD;
	private $Actualizar;
	private $ISELA;
	private $VD;
	private $Tiene_buro;
	private $Buro;
	private $Ejecutivo_Cargo;
	private $SOI;
	
	private $estado_cliente;
	private $fecha_recuperacion;
	
	
    private $Tiene_Isela_VD;
	private $Tiene_Inv_VD;
	private $Tiene_Inv_Indiv;
		private $Tiene_Beca;

	private $Isela_VD;
	private $Inv_VD;
	private $Inv_Indiv;
	private $servicios_prometidos;

	private $Facturacion_Automatizada;
	private $Dia_Semana_Facturacion;
	private $Facturar_Primera_Semana;
	private $Facturar_Segunda_Semana;
	private $Facturar_Tercera_Semana;
	private $Facturar_Ultima_Semana;
	private $Monto_Maximo;
	private $Facturar_Por_Solicitante;
	private $Facturar_Por_Razon;
	private $Facturar_Por_CC;
	private $Categoria;
	private $Experiencia_Operador;
	private $Apto_Medico;
	private $Estabilidad_Operador;
	private $Licencia_Operador;
	private $Accidentes_Operador;
	private $SetAniosSoi;
	private $Experiencia_Ideal;
	private $Experiencia_Aceptable;
	private $Estabilidad_Ideal;
	private $Estabilidad_Aceptable;
	private $Anios_Estabilidad;
	private $Historial_Judicial;
	private int $Canal;

	private $db;

	public function getRepresentante_Legal()
	{
		return $this->Representante_Legal;
	}

	public function setRepresentante_Legal($Representante_Legal)
	{
		$this->Representante_Legal = $Representante_Legal;
	}


    public function __construct() {
        $this->db = Connection::connectSA();
    }
    
    public function getCliente(){
		return $this->Cliente;
	}

	public function setCliente($Cliente){
		$this->Cliente = $Cliente;
	}

	public function getEmpresa(){
		return $this->Empresa;
	}

	public function setEmpresa($Empresa){
		$this->Empresa = $Empresa;
	}

	public function getNombre_Cliente(){
		return $this->Nombre_Cliente;
	}

	public function setNombre_Cliente($Nombre_Cliente){
		$this->Nombre_Cliente = $Nombre_Cliente;
	}

	public function getESE(){
		return $this->ESE;
	}

	public function setESE($ESE){
		$this->ESE = $ESE;
	}

	public function getRAL(){
		return $this->RAL;
	}

	public function setRAL($RAL){
		$this->RAL = $RAL;
	}

	public function getInvestigacion_L(){
		return $this->Investigacion_L;
	}

	public function setInvestigacion_L($Investigacion_L){
		$this->Investigacion_L = $Investigacion_L;
	}

	public function getPaquetes(){
		return $this->Paquetes;
	}

	public function setPaquetes($Paquetes){
		$this->Paquetes = $Paquetes;
	}

	public function getPlazo_Credito(){
		return $this->Plazo_Credito;
	}

	public function setPlazo_Credito($Plazo_Credito){
		$this->Plazo_Credito = $Plazo_Credito;
	}

	public function getCorte_Servicio(){
		return $this->Corte_Servicio;
	}

	public function setCorte_Servicio($Corte_Servicio){
		$this->Corte_Servicio = $Corte_Servicio;
	}

	public function getFechas_Especificas(){
		return $this->Fechas_Especificas;
	}

	public function setFechas_Especificas($Fechas_Especificas){
		$this->Fechas_Especificas = $Fechas_Especificas;
	}

	public function getOC_NP(){
		return $this->OC_NP;
	}

	public function setOC_NP($OC_NP){
		$this->OC_NP = $OC_NP;
	}

	public function getRecepcion_Facturas(){
		return $this->Recepcion_Facturas;
	}

	public function setRecepcion_Facturas($Recepcion_Facturas){
		$this->Recepcion_Facturas = $Recepcion_Facturas;
	}

	public function getUso_Portal(){
		return $this->Uso_Portal;
	}

	public function setUso_Portal($Uso_Portal){
		$this->Uso_Portal = $Uso_Portal;
	}

	public function getPortal_Direccion(){
		return $this->Portal_Direccion;
	}

	public function setPortal_Direccion($Portal_Direccion){
		$this->Portal_Direccion = $Portal_Direccion;
	}

	public function getPortal_Usuario(){
		return $this->Portal_Usuario;
	}

	public function setPortal_Usuario($Portal_Usuario){
		$this->Portal_Usuario = $Portal_Usuario;
	}

	public function getPortal_Contraseña(){
		return $this->Portal_Contraseña;
	}

	public function setPortal_Contraseña($Portal_Contraseña){
		$this->Portal_Contraseña = $Portal_Contraseña;
	}

	public function getCentro_Costos(){
		return $this->Centro_Costos;
	}

	public function setCentro_Costos($Centro_Costos){
		$this->Centro_Costos = $Centro_Costos;
	}

	public function getCuentas_Contacto(){
		return $this->Cuentas_Contacto;
	}

	public function setCuentas_Contacto($Cuentas_Contacto){
		$this->Cuentas_Contacto = $Cuentas_Contacto;
	}

	public function getCuentas_Correo(){
		return $this->Cuentas_Correo;
	}

	public function setCuentas_Correo($Cuentas_Correo){
		$this->Cuentas_Correo = $Cuentas_Correo;
	}

	public function getCuentas_Telefono(){
		return $this->Cuentas_Telefono;
	}

	public function setCuentas_Telefono($Cuentas_Telefono){
		$this->Cuentas_Telefono = $Cuentas_Telefono;
	}

	public function getCuentas_Extension(){
		return $this->Cuentas_Extension;
	}

	public function setCuentas_Extension($Cuentas_Extension){
		$this->Cuentas_Extension = $Cuentas_Extension;
	}

	public function getComentario(){
		return $this->Comentario;
	}

	public function setComentario($Comentario){
		$this->Comentario = $Comentario;
	}

	public function getFecha_Registro(){
		return $this->Fecha_Registro;
	}

	public function setFecha_Registro($Fecha_Registro){
		$this->Fecha_Registro = $Fecha_Registro;
	}

	public function getDias_Credito(){
		return $this->Dias_Credito;
	}

	public function setDias_Credito($Dias_Credito){
		$this->Dias_Credito = $Dias_Credito;
	}

	public function getActivo(){
		return $this->Activo;
	}

	public function setActivo($Activo){
		$this->Activo = $Activo;
	}

	public function getValidacion_Licencia(){
		return $this->Validacion_Licencia;
	}

	public function setValidacion_Licencia($Validacion_Licencia){
		$this->Validacion_Licencia = $Validacion_Licencia;
	}

	public function getESE_Visita(){
		return $this->ESE_Visita;
	}

	public function setESE_Visita($ESE_Visita){
		$this->ESE_Visita = $ESE_Visita;
	}
	public function getSMART()
	{
		return $this->SMART;
	}

	public function setSMART($SMART)
	{
		$this->SMART = $SMART;
	}
	
	public function getTiene_IL(){
		return $this->Tiene_IL;
	}

	public function setTiene_IL($Tiene_IL){
		$this->Tiene_IL = $Tiene_IL;
	}

	public function getTiene_ESE(){
		return $this->Tiene_ESE;
	}

	public function setTiene_ESE($Tiene_ESE){
		$this->Tiene_ESE = $Tiene_ESE;
	}

	public function getTiene_SOI(){
		return $this->Tiene_SOI;
	}

	public function setTiene_SOI($Tiene_SOI){
		$this->Tiene_SOI = $Tiene_SOI;
	}

	public function getTiene_SMART(){
		return $this->Tiene_SMART;
	}

	public function setTiene_SMART($Tiene_SMART){
		$this->Tiene_SMART = $Tiene_SMART;
	}

	public function getCreado_por()
	{
		return $this->creado_por;
	}

	public function setCreado_por($creado_por)
	{
		$this->creado_por = $creado_por;
	}

		public function getEliminado_por(){
		return $this->Eliminado_por;
	}

	public function setEliminado_por($Eliminado_por){
		$this->Eliminado_por = $Eliminado_por;
	}

	public function getFecha_eliminado(){
		return $this->Fecha_eliminado;
	}

	public function setFecha_eliminado($Fecha_eliminado){
		$this->Fecha_eliminado = $Fecha_eliminado;
	}
	
	public function getAños_laborando()
	{
		return $this->años_laborando;
	}

	public function setAños_laborando($años_laborando)
	{
		$this->años_laborando = $años_laborando;
	}
	
		public function getTiene_VISITA(){
		return $this->Tiene_VISITA;
	}

	public function setTiene_VISITA($Tiene_VISITA){
		$this->Tiene_VISITA = $Tiene_VISITA;
	}

	public function getTiene_ACTUALIZAR(){
		return $this->Tiene_ACTUALIZAR;
	}

	public function setTiene_ACTUALIZAR($Tiene_ACTUALIZAR){
		$this->Tiene_ACTUALIZAR = $Tiene_ACTUALIZAR;
	}
	
	public function getTiene_HomeOffice(){
		return $this->Tiene_HomeOffice;
	}

	public function setTiene_HomeOffice($Tiene_HomeOffice){
		$this->Tiene_HomeOffice = $Tiene_HomeOffice;
	}
	
	public function getTiene_ISELA(){
		return $this->Tiene_ISELA;
	}

	public function setTiene_ISELA($Tiene_ISELA){
		$this->Tiene_ISELA = $Tiene_ISELA;
	}
	
	public function getTiene_VD(){
		return $this->Tiene_VD;
	}

	public function setTiene_VD($Tiene_VD){
		$this->Tiene_VD = $Tiene_VD;
	}
	
	public function getActualizar(){
		return $this->Actualizar;
	}

	public function setActualizar($Actualizar){
		$this->Actualizar = $Actualizar;
	}

	public function getISELA(){
		return $this->ISELA;
	}

	public function setISELA($ISELA){
		$this->ISELA = $ISELA;
	}

	public function getVD(){
		return $this->VD;
	}

	public function setVD($VD){
		$this->VD = $VD;
	}
	
	public function getTiene_buro(){
		return $this->Tiene_buro;
	}

	public function setTiene_buro($Tiene_buro){
		$this->Tiene_buro = $Tiene_buro;
	}
	
	public function getBuro(){
		return $this->Buro;
	}

	public function setBuro($Buro){
		$this->Buro = $Buro;
	}
	
	public function getEjecutivo_Cargo(){
		return $this->Ejecutivo_Cargo;
	}

	public function setEjecutivo_Cargo($Ejecutivo_Cargo){
		$this->Ejecutivo_Cargo = $Ejecutivo_Cargo;
	}
	
	public function getEstado_cliente(){
		return $this->estado_cliente;
	}

	public function setEstado_cliente($estado_cliente){
		$this->estado_cliente = $estado_cliente;
	}

	public function getFecha_recuperacion(){
		return $this->fecha_recuperacion;
	}

	public function setFecha_recuperacion($fecha_recuperacion){
		$this->fecha_recuperacion = $fecha_recuperacion;
	}
	
		public function getTiene_Isela_VD(){
		return $this->Tiene_Isela_VD;
	}

	public function setTiene_Isela_VD($Tiene_Isela_VD){
		$this->Tiene_Isela_VD = $Tiene_Isela_VD;
	}

	public function getTiene_Inv_VD(){
		return $this->Tiene_Inv_VD;
	}

	public function setTiene_Inv_VD($Tiene_Inv_VD){
		$this->Tiene_Inv_VD = $Tiene_Inv_VD;
	}

	public function getTiene_Inv_Indiv(){
		return $this->Tiene_Inv_Indiv;
	}

	public function setTiene_Inv_Indiv($Tiene_Inv_Indiv){
		$this->Tiene_Inv_Indiv = $Tiene_Inv_Indiv;
	}
	
		public function getIsela_VD(){
		return $this->Isela_VD;
	}

	public function setIsela_VD($Isela_VD){
		$this->Isela_VD = $Isela_VD;
	}

	public function getInv_VD(){
		return $this->Inv_VD;
	}

	public function setInv_VD($Inv_VD){
		$this->Inv_VD = $Inv_VD;
	}

	public function getInv_Indiv(){
		return $this->Inv_Indiv;
	}

	public function setInv_Indiv($Inv_Indiv){
		$this->Inv_Indiv = $Inv_Indiv;
	}
		public function getServicios_prometidos(){
		return $this->servicios_prometidos;
	}

	public function setServicios_prometidos($servicios_prometidos){
		$this->servicios_prometidos = $servicios_prometidos;
	}
	
		public function getSOI(){
		return $this->SOI;
	}

	public function setSOI($SOI){
		$this->SOI = $SOI;
	}
	
	public function getFacturacion_Automatizada(){
		return $this->Facturacion_Automatizada;
	}

	public function setFacturacion_Automatizada($Facturacion_Automatizada){
		$this->Facturacion_Automatizada = $Facturacion_Automatizada;
	}

	public function getDia_Semana_Facturacion(){
		return $this->Dia_Semana_Facturacion;
	}

	public function setDia_Semana_Facturacion($Dia_Semana_Facturacion){
		$this->Dia_Semana_Facturacion = $Dia_Semana_Facturacion;
	}

	public function getFacturar_Primera_Semana(){
		return $this->Facturar_Primera_Semana;
	}

	public function setFacturar_Primera_Semana($Facturar_Primera_Semana){
		$this->Facturar_Primera_Semana = $Facturar_Primera_Semana;
	}

	public function getFacturar_Segunda_Semana(){
		return $this->Facturar_Segunda_Semana;
	}

	public function setFacturar_Segunda_Semana($Facturar_Segunda_Semana){
		$this->Facturar_Segunda_Semana = $Facturar_Segunda_Semana;
	}

	public function getFacturar_Tercera_Semana(){
		return $this->Facturar_Tercera_Semana;
	}

	public function setFacturar_Tercera_Semana($Facturar_Tercera_Semana){
		$this->Facturar_Tercera_Semana = $Facturar_Tercera_Semana;
	}

	public function getFacturar_Ultima_Semana(){
		return $this->Facturar_Ultima_Semana;
	}

	public function setFacturar_Ultima_Semana($Facturar_Ultima_Semana){
		$this->Facturar_Ultima_Semana = $Facturar_Ultima_Semana;
	}

	public function getMonto_Maximo(){
		return $this->Monto_Maximo;
	}

	public function setMonto_Maximo($Monto_Maximo){
		$this->Monto_Maximo = $Monto_Maximo;
	}

	public function getFacturar_Por_Solicitante(){
		return $this->Facturar_Por_Solicitante;
	}

	public function setFacturar_Por_Solicitante($Facturar_Por_Solicitante){
		$this->Facturar_Por_Solicitante = $Facturar_Por_Solicitante;
	}

	public function getFacturar_Por_Razon(){
		return $this->Facturar_Por_Razon;
	}

	public function setFacturar_Por_Razon($Facturar_Por_Razon){
		$this->Facturar_Por_Razon = $Facturar_Por_Razon;
	}

	public function getFacturar_Por_CC(){
		return $this->Facturar_Por_CC;
	}

	public function setFacturar_Por_CC($Facturar_Por_CC){
		$this->Facturar_Por_CC = $Facturar_Por_CC;
	}
	
		public function getTiene_Beca(){
		return $this->Tiene_Beca;
	}

	public function setTiene_Beca($Tiene_Beca){
		$this->Tiene_Beca = $Tiene_Beca;
	}
	
	public function getCategoria(){
		return $this->Categoria;
	}

	public function setCategoria($Categoria){
		$this->Categoria = $Categoria;
	}
	
		public function getExperiencia_Operador()
	{
		return $this->Experiencia_Operador;
	}

	public function setExperiencia_Operador($Experiencia_Operador)
	{
		$this->Experiencia_Operador = $Experiencia_Operador;
	}

	public function getApto_Medico()
	{
		return $this->Apto_Medico;
	}

	public function setApto_Medico($Apto_Medico)
	{
		$this->Apto_Medico = $Apto_Medico;
	}

	public function getEstabilidad_Operador()
	{
		return $this->Estabilidad_Operador;
	}

	public function setEstabilidad_Operador($Estabilidad_Operador)
	{
		$this->Estabilidad_Operador = $Estabilidad_Operador;
	}

	public function getLicencia_Operador()
	{
		return $this->Licencia_Operador;
	}

	public function setLicencia_Operador($Licencia_Operador)
	{
		$this->Licencia_Operador = $Licencia_Operador;
	}

	public function getAccidentes_Operador()
	{
		return $this->Accidentes_Operador;
	}

	public function setAccidentes_Operador($Accidentes_Operador)
	{
		$this->Accidentes_Operador = $Accidentes_Operador;
	}

	public function setAniosSoi($SetAniosSoi)
	{
		$this->SetAniosSoi = $SetAniosSoi;
	}
	public function getAniosSoi()
	{
		return $this->SetAniosSoi;
	}
	public function setExperienciaIdeal($Experiencia_Ideal)
	{
		$this->Experiencia_Ideal = $Experiencia_Ideal;
	}
	public function getExperienciaIdeal()
	{
		return $this->Experiencia_Ideal;
	}
	public function setExperienciaAceptable($Experiencia_Aceptable)
	{
		$this->Experiencia_Aceptable = $Experiencia_Aceptable;
	}
	public function getExperienciaAceptable()
	{
		return $this->Experiencia_Aceptable;
	}
	public function setEstabilidadIdeal($Estabilidad_Ideal)
	{
		$this->Estabilidad_Ideal = $Estabilidad_Ideal;
	}
	public function getEstabilidadIdeal()
	{
		return $this->Estabilidad_Ideal;
	}
	public function setEstabilidadAceptable($Estabilidad_Aceptable)
	{
		$this->Estabilidad_Aceptable = $Estabilidad_Aceptable;
	}
	public function getEstabilidadAceptable()
	{
		return $this->Estabilidad_Aceptable;
	}
	public function setAniosEstabilidad($Anios_Estabilidad)
	{
		$this->Anios_Estabilidad = $Anios_Estabilidad;
	}
	public function getAniosEstabilidad()
	{
		return $this->Anios_Estabilidad;
	}
	public function setHistorialJudicial($Historial_Judicial)
	{
		$this->Historial_Judicial = $Historial_Judicial;
	}
	public function getHistorialJudicial()
	{
		return $this->Historial_Judicial;
	}
		public function setCanal($Canal)
	{
		$this->Canal = $Canal;
	}

	public function getCanal()
	{
		return $this->Canal;
	}

	public function getCanales()
	{
		$stmt = $this->db->prepare("
        SELECT Id,Channel
        FROM rrhhinge_Candidatos.dbo.SalesChannel
        WHERE Activo = 1
        ORDER BY Channel ASC
    ");
		$stmt->execute();
		// Devuelve solo la columna Channel como arreglo simple
		return $stmt->fetchAll(PDO::FETCH_ASSOC);
	}

  	public function getOne()
	{
		$Cliente = $this->getCliente();
		$stmt = $this->db->prepare(
			"SELECT *,c.creado_por as creadopor, c.Categoria as Categoria_Cliente FROM rh_Ventas_Alta c INNER JOIN rh_Ventas_Empresas e ON c.Empresa=e.Empresa WHERE c.Cliente=:Cliente"
		);

		$stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);
		$stmt->execute();
		$fetch = $stmt->fetchObject();
		return $fetch;
	}
	
	public function getNewCliente()
	{
		$Cliente = $this->getNombre_Cliente();
		$stmt = $this->db->prepare(
			"SELECT *,c.creado_por as creadopor, c.Categoria as Categoria_Cliente FROM rh_Ventas_Alta c INNER JOIN rh_Ventas_Empresas e ON c.Empresa=e.Empresa WHERE c.Nombre_Cliente=:Cliente"
		);

		$stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_STR);
		$stmt->execute();
		$fetch = $stmt->fetchObject();
		return $fetch;
	}

    public function getAll(){
        $stmt = $this->db->prepare("SELECT * FROM rh_Ventas_Alta WHERE Activo=1 ORDER BY Nombre_Cliente");
        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }
	
	
	public function getAllSuspender(){
        $stmt = $this->db->prepare("SELECT * FROM rh_Ventas_Alta  ORDER BY Nombre_Cliente");
        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }
	
	
	
		public function getAllSuspendidos(){
		$stmt = $this->db->prepare( "SELECT DISTINCT 
										Nombre_Cliente, 
										MAX(Fecha_Suspension) 	AS Fecha_Suspension, 
										MAX(u.username)			AS Username, 
										MAX(u.password) 		AS Pwd
									FROM rh_Ventas_Alta va
									INNER JOIN rh_Ventas_Alta_Contactos vac ON va.Empresa=vac.Empresa
									INNER JOIN reclutamiento.dbo.users u ON vac.Usuario=u.username
									WHERE u.activation=1 AND va.Activo=0 AND vac.Activo=1 AND vac.tipo_usuario=0 AND CAST(va.Fecha_Suspension as DATE)=CAST(GETDATE() AS DATE)
									GROUP BY Nombre_Cliente");
		$stmt->execute();
		$fetch = $stmt->fetchAll();

		return $fetch;
    }
	

	public function getAllClientes()
	{
		$stmt = $this->db->prepare(
			"SELECT
			RVA.creado_por,
			RVA.Fecha_Registro,
            RVE.Empresa AS ID_Empresa,
			RVE.Nombre_Empresa AS Empresa,
            RVA.Cliente,
            Nombre_Cliente,
            Centro_Costos,
			RVA.Ejecutivo_Cargo,
            (SELECT COUNT(Candidato) FROM rh_Candidatos RC WHERE MONTH(Fecha)=MONTH(GETDATE()) AND YEAR(Fecha) =YEAR(GETDATE()) AND RC.Cliente=RVA.Cliente AND RC.Ejecutivo<>'miguelcasanova'  AND RC.Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND Servicio_Solicitado=230 AND Servicio=230 AND Estado<252)) AS Servicios,
            (SELECT ISNULL(SUM(Monto), '') FROM rh_Candidatos_Facturas CF WHERE MONTH(Fecha_Emision)=MONTH(GETDATE()) AND YEAR(Fecha_Emision) = YEAR(GETDATE()) AND CF.ID_Cliente=RVA.Cliente) AS Facturacion_Mes,
            (SELECT COUNT(Cliente)/(MONTH(GETDATE())) FROM rh_Candidatos RC WHERE YEAR(Fecha) = YEAR(GETDATE()) AND RC.Cliente=RVA.Cliente AND RC.Ejecutivo<>'miguelcasanova' AND RC.Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND Servicio_Solicitado=230 AND Servicio=230 AND Estado<252)) AS Prom_Mensual,
            ROUND((SELECT ISNULL(SUM(Monto), '')/MONTH(GETDATE()) FROM rh_Candidatos_Facturas CF WHERE YEAR(Fecha_Emision) = YEAR(GETDATE()) AND CF.ID_Cliente=RVA.Cliente),2) AS Prom_Fact,
            (SELECT ISNULL(SUM(Monto), '') FROM rh_Candidatos_Facturas CF WHERE YEAR(Fecha_Emision) = YEAR(GETDATE()) AND CF.ID_Cliente=RVA.Cliente) AS Anual_Fact,
            Fecha_Ultima_Evaluacion,
            ROUND((CAST((VCE.Tiempo + VCE.Informe + VCE.Calidad + VCE.Criterio + VCE.Sistema)AS float) /5), 2) AS Calificacion
        FROM
            rh_Ventas_Alta RVA
        LEFT JOIN
            rh_Ventas_Cliente_Evaluacion VCE
        ON
            RVA.Cliente=VCE.ID_Evaluacion
        LEFT JOIN rh_Ventas_Empresas RVE ON RVE.Empresa=RVA.Empresa
        ORDER BY 
            RVA.Nombre_Cliente ASC"
		);
		$stmt->execute();
		$fetch = $stmt->fetchAll();
		return $fetch;
	}

	public function getAllClientesCreadoPor()
	{

		$creado_por=$this->getCreado_por();
		$stmt = $this->db->prepare(
			"SELECT
			RVA.creado_por,
			RVA.Fecha_Registro,
            RVE.Empresa AS ID_Empresa,
			RVE.Nombre_Empresa AS Empresa,
            RVA.Cliente,
            Nombre_Cliente,
            Centro_Costos,
			RVA.Ejecutivo_Cargo,
            (SELECT COUNT(Candidato) FROM rh_Candidatos RC WHERE MONTH(Fecha)=MONTH(GETDATE()) AND YEAR(Fecha) =YEAR(GETDATE()) AND RC.Cliente=RVA.Cliente AND RC.Ejecutivo<>'miguelcasanova'  AND RC.Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND Servicio_Solicitado=230 AND Servicio=230 AND Estado<252)) AS Servicios,
            (SELECT ISNULL(SUM(Monto), '') FROM rh_Candidatos_Facturas CF WHERE MONTH(Fecha_Emision)=MONTH(GETDATE()) AND YEAR(Fecha_Emision) = YEAR(GETDATE()) AND CF.ID_Cliente=RVA.Cliente) AS Facturacion_Mes,
            (SELECT COUNT(Cliente)/(MONTH(GETDATE())) FROM rh_Candidatos RC WHERE YEAR(Fecha) = YEAR(GETDATE()) AND RC.Cliente=RVA.Cliente AND RC.Ejecutivo<>'miguelcasanova' AND RC.Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND Servicio_Solicitado=230 AND Servicio=230 AND Estado<252)) AS Prom_Mensual,
            ROUND((SELECT ISNULL(SUM(Monto), '')/MONTH(GETDATE()) FROM rh_Candidatos_Facturas CF WHERE YEAR(Fecha_Emision) = YEAR(GETDATE()) AND CF.ID_Cliente=RVA.Cliente),2) AS Prom_Fact,
            (SELECT ISNULL(SUM(Monto), '') FROM rh_Candidatos_Facturas CF WHERE YEAR(Fecha_Emision) = YEAR(GETDATE()) AND CF.ID_Cliente=RVA.Cliente) AS Anual_Fact,
            Fecha_Ultima_Evaluacion,
            ROUND((CAST((VCE.Tiempo + VCE.Informe + VCE.Calidad + VCE.Criterio + VCE.Sistema)AS float) /5), 2) AS Calificacion
        FROM
            rh_Ventas_Alta RVA
        LEFT JOIN
            rh_Ventas_Cliente_Evaluacion VCE
        ON
            RVA.Cliente=VCE.ID_Evaluacion
        LEFT JOIN rh_Ventas_Empresas RVE ON RVE.Empresa=RVA.Empresa
		WHERE RVA.creado_por=:creado_por
        ORDER BY 
            RVA.Nombre_Cliente ASC"
		);

		$stmt->bindParam(":creado_por", $creado_por, PDO::PARAM_INT);

		$stmt->execute();
		$fetch = $stmt->fetchAll();
		return $fetch;
	}
	
	public function getDetalle(){
        $stmt = $this->db->prepare("SELECT 
		RVA.Nombre_Cliente, 
		RVA.Centro_Costos,
		RVA.RAL,
		RVA.Investigacion_L,
		RVA.ESE,
		(SELECT COUNT(Cliente) FROM rh_Candidatos RC WHERE MONTH(Fecha) = 1 AND YEAR(Fecha) = YEAR(GETDATE()) AND RC.Cliente=RVA.Cliente AND RC.Ejecutivo<>'miguelcasanova' AND RC.Estado<>257 AND RC.Estado<>258  AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND Servicio_Solicitado=230 AND Servicio=230 AND Estado<252)) AS Enero_No,
		(SELECT ISNULL(SUM(Monto), '') FROM rh_Candidatos_Facturas CF WHERE MONTH(Fecha_Emision) = 1 AND YEAR(Fecha_Emision) = YEAR(GETDATE()) AND CF.ID_Cliente=RVA.Cliente AND CF.Estado<>'Cancelada') AS Enero_Fact,

		(SELECT COUNT(Cliente) FROM rh_Candidatos RC WHERE MONTH(Fecha) = 2 AND YEAR(Fecha) = YEAR(GETDATE()) AND RC.Cliente=RVA.Cliente AND RC.Ejecutivo<>'miguelcasanova' AND RC.Estado<>257 AND RC.Estado<>258  AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND Servicio_Solicitado=230 AND Servicio=230 AND Estado<252)) AS Febrero_No,
		(SELECT ISNULL(SUM(Monto), '') FROM rh_Candidatos_Facturas CF WHERE MONTH(Fecha_Emision) = 2 AND YEAR(Fecha_Emision) = YEAR(GETDATE()) AND CF.ID_Cliente=RVA.Cliente AND CF.Estado<>'Cancelada') AS Febrero_Fact,

		(SELECT COUNT(Cliente) FROM rh_Candidatos RC WHERE MONTH(Fecha) = 3 AND YEAR(Fecha) = YEAR(GETDATE()) AND RC.Cliente=RVA.Cliente AND RC.Ejecutivo<>'miguelcasanova' AND RC.Estado<>257 AND RC.Estado<>258  AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND Servicio_Solicitado=230 AND Servicio=230 AND Estado<252)) AS Marzo_No,
		(SELECT ISNULL(SUM(Monto), '') FROM rh_Candidatos_Facturas CF WHERE MONTH(Fecha_Emision) = 3 AND YEAR(Fecha_Emision) = YEAR(GETDATE()) AND CF.ID_Cliente=RVA.Cliente AND CF.Estado<>'Cancelada') AS Marzo_Fact,

		(SELECT COUNT(Cliente) FROM rh_Candidatos RC WHERE MONTH(Fecha) = 4 AND YEAR(Fecha) = YEAR(GETDATE()) AND RC.Cliente=RVA.Cliente AND RC.Ejecutivo<>'miguelcasanova' AND RC.Estado<>257 AND RC.Estado<>258  AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND Servicio_Solicitado=230 AND Servicio=230 AND Estado<252)) AS Abril_No,
		(SELECT ISNULL(SUM(Monto), '') FROM rh_Candidatos_Facturas CF WHERE MONTH(Fecha_Emision) = 4 AND YEAR(Fecha_Emision) = YEAR(GETDATE()) AND CF.ID_Cliente=RVA.Cliente AND CF.Estado<>'Cancelada') AS Abril_Fact,

		(SELECT COUNT(Cliente) FROM rh_Candidatos RC WHERE MONTH(Fecha) = 5 AND YEAR(Fecha) = YEAR(GETDATE()) AND RC.Cliente=RVA.Cliente AND RC.Ejecutivo<>'miguelcasanova' AND RC.Estado<>257 AND RC.Estado<>258  AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND Servicio_Solicitado=230 AND Servicio=230 AND Estado<252)) AS Mayo_No,
		(SELECT ISNULL(SUM(Monto), '') FROM rh_Candidatos_Facturas CF WHERE MONTH(Fecha_Emision) = 5 AND YEAR(Fecha_Emision) = YEAR(GETDATE()) AND CF.ID_Cliente=RVA.Cliente AND CF.Estado<>'Cancelada') AS Mayo_Fact,

		(SELECT COUNT(Cliente) FROM rh_Candidatos RC WHERE MONTH(Fecha) = 6 AND YEAR(Fecha) = YEAR(GETDATE()) AND RC.Cliente=RVA.Cliente AND RC.Ejecutivo<>'miguelcasanova' AND RC.Estado<>257 AND RC.Estado<>258  AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND Servicio_Solicitado=230 AND Servicio=230 AND Estado<252)) AS Junio_No,
		(SELECT ISNULL(SUM(Monto), '') FROM rh_Candidatos_Facturas CF WHERE MONTH(Fecha_Emision) = 6 AND YEAR(Fecha_Emision) = YEAR(GETDATE()) AND CF.ID_Cliente=RVA.Cliente AND CF.Estado<>'Cancelada') AS Junio_Fact,

		(SELECT COUNT(Cliente) FROM rh_Candidatos RC WHERE MONTH(Fecha) = 7 AND YEAR(Fecha) = YEAR(GETDATE()) AND RC.Cliente=RVA.Cliente AND RC.Ejecutivo<>'miguelcasanova' AND RC.Estado<>257 AND RC.Estado<>258  AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND Servicio_Solicitado=230 AND Servicio=230 AND Estado<252)) AS Julio_No,
		(SELECT ISNULL(SUM(Monto), '') FROM rh_Candidatos_Facturas CF WHERE MONTH(Fecha_Emision) = 7 AND YEAR(Fecha_Emision) = YEAR(GETDATE()) AND CF.ID_Cliente=RVA.Cliente AND CF.Estado<>'Cancelada') AS Julio_Fact,

		(SELECT COUNT(Cliente) FROM rh_Candidatos RC WHERE MONTH(Fecha) = 8 AND YEAR(Fecha) = YEAR(GETDATE()) AND RC.Cliente=RVA.Cliente AND RC.Ejecutivo<>'miguelcasanova' AND RC.Estado<>257 AND RC.Estado<>258  AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND Servicio_Solicitado=230 AND Servicio=230 AND Estado<252)) AS Agosto_No,
		(SELECT ISNULL(SUM(Monto), '') FROM rh_Candidatos_Facturas CF WHERE MONTH(Fecha_Emision) = 8 AND YEAR(Fecha_Emision) = YEAR(GETDATE()) AND CF.ID_Cliente=RVA.Cliente AND CF.Estado<>'Cancelada') AS Agosto_Fact,

		(SELECT COUNT(Cliente) FROM rh_Candidatos RC WHERE MONTH(Fecha) = 9 AND YEAR(Fecha) = YEAR(GETDATE()) AND RC.Cliente=RVA.Cliente AND RC.Ejecutivo<>'miguelcasanova' AND RC.Estado<>257 AND RC.Estado<>258  AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND Servicio_Solicitado=230 AND Servicio=230 AND Estado<252)) AS Septiembre_No,
		(SELECT ISNULL(SUM(Monto), '') FROM rh_Candidatos_Facturas CF WHERE MONTH(Fecha_Emision) = 9 AND YEAR(Fecha_Emision) = YEAR(GETDATE()) AND CF.ID_Cliente=RVA.Cliente AND CF.Estado<>'Cancelada') AS Septiembre_Fact,

		(SELECT COUNT(Cliente) FROM rh_Candidatos RC WHERE MONTH(Fecha) = 10 AND YEAR(Fecha) = YEAR(GETDATE()) AND RC.Cliente=RVA.Cliente AND RC.Ejecutivo<>'miguelcasanova' AND RC.Estado<>257 AND RC.Estado<>258  AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND Servicio_Solicitado=230 AND Servicio=230 AND Estado<252)) AS Octubre_No,
		(SELECT ISNULL(SUM(Monto), '') FROM rh_Candidatos_Facturas CF WHERE MONTH(Fecha_Emision) = 10 AND YEAR(Fecha_Emision) = YEAR(GETDATE()) AND CF.ID_Cliente=RVA.Cliente AND CF.Estado<>'Cancelada') AS Octubre_Fact,

		(SELECT COUNT(Cliente) FROM rh_Candidatos RC WHERE MONTH(Fecha) = 11 AND YEAR(Fecha) = YEAR(GETDATE()) AND RC.Cliente=RVA.Cliente AND RC.Ejecutivo<>'miguelcasanova' AND RC.Estado<>257 AND RC.Estado<>258  AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND Servicio_Solicitado=230 AND Servicio=230 AND Estado<252)) AS Noviembre_No,
		(SELECT ISNULL(SUM(Monto), '') FROM rh_Candidatos_Facturas CF WHERE MONTH(Fecha_Emision) = 11 AND YEAR(Fecha_Emision) = YEAR(GETDATE()) AND CF.ID_Cliente=RVA.Cliente AND CF.Estado<>'Cancelada') AS Noviembre_Fact,

		(SELECT COUNT(Cliente) FROM rh_Candidatos RC WHERE MONTH(Fecha) = 12 AND YEAR(Fecha) = YEAR(GETDATE()) AND RC.Cliente=RVA.Cliente AND RC.Ejecutivo<>'miguelcasanova' AND RC.Estado<>257 AND RC.Estado<>258  AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND Servicio_Solicitado=230 AND Servicio=230 AND Estado<252)) AS Diciembre_No,
		(SELECT ISNULL(SUM(Monto), '') FROM rh_Candidatos_Facturas CF WHERE MONTH(Fecha_Emision) = 12 AND YEAR(Fecha_Emision) = YEAR(GETDATE()) AND CF.ID_Cliente=RVA.Cliente AND CF.Estado<>'Cancelada') AS Diciembre_Fact,



		(SELECT COUNT(Cliente) FROM rh_Candidatos RC WHERE YEAR(Fecha) = YEAR(GETDATE()) AND RC.Cliente=RVA.Cliente AND RC.Ejecutivo<>'miguelcasanova' AND RC.Estado<>257 AND RC.Estado<>258  AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND Servicio_Solicitado=230 AND Servicio=230 AND Estado<252)) AS Anual_No,
		(SELECT ISNULL(SUM(Monto), '') FROM rh_Candidatos_Facturas CF WHERE YEAR(Fecha_Emision) = YEAR(GETDATE()) AND CF.ID_Cliente=RVA.Cliente AND CF.Estado<>'Cancelada') AS Anual_Fact,
		(SELECT COUNT(Cliente)/(MONTH(GETDATE())) FROM rh_Candidatos RC WHERE YEAR(Fecha) = YEAR(GETDATE()) AND RC.Cliente=RVA.Cliente AND RC.Ejecutivo<>'miguelcasanova' AND RC.Estado<>257 AND RC.Estado<>258  AND Candidato NOT IN (SELECT Candidato FROM rh_Candidatos WHERE Cliente=139 AND Servicio_Solicitado=230 AND Servicio=230 AND Estado<252)) AS Prom_Mensual,
		(SELECT ISNULL(SUM(Monto), '')/MONTH(GETDATE()) FROM rh_Candidatos_Facturas CF WHERE YEAR(Fecha_Emision) = YEAR(GETDATE()) AND CF.ID_Cliente=RVA.Cliente AND CF.Estado<>'Cancelada') AS Prom_Fact
	FROM 
		rh_Ventas_Alta RVA
	ORDER BY Anual_No DESC");
        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }

	public function getClientesPorEmpresa(){
		$Empresa = $this->getEmpresa();

        $stmt = $this->db->prepare("SELECT * FROM rh_Ventas_Alta WHERE Empresa=:Empresa ORDER BY Nombre_Cliente");
		$stmt->bindParam(":Empresa", $Empresa, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }

	public function create()
	{
		$result = false;

		$Empresa = $this->getEmpresa();
		$Nombre_Cliente = $this->getNombre_Cliente();
		$ESE = $this->getESE();
		$RAL = $this->getRAL();
		$Investigacion_L = $this->getInvestigacion_L();
		$Paquetes = $this->getPaquetes();
		$Plazo_Credito = $this->getPlazo_Credito();
		$Corte_Servicio = $this->getCorte_Servicio();
		$Fechas_Especificas = $this->getFechas_Especificas();
		$OC_NP = $this->getOC_NP();
		$Recepcion_Facturas = $this->getRecepcion_Facturas();
		$Uso_Portal = $this->getUso_Portal();
		$Portal_Direccion = $this->getPortal_Direccion();
		$Portal_Usuario = $this->getPortal_Usuario();
		$Portal_Contraseña = $this->getPortal_Contraseña();
		$Centro_Costos = $this->getCentro_Costos();
		$Cuentas_Contacto = $this->getCuentas_Contacto();
		$Cuentas_Correo = $this->getCuentas_Correo();
		$Cuentas_Telefono = $this->getCuentas_Telefono();
		$Cuentas_Extension = $this->getCuentas_Extension();
		$Comentario = $this->getComentario();
		$Dias_Credito = $this->getDias_Credito();
		$Validacion_Licencia = $this->getValidacion_Licencia();
		$ESE_Visita = $this->getESE_Visita();
		$Categoria=$this->getCategoria();

		$creado_por = $this->getCreado_por();
		$Ejecutivo_Cargo = $this->getEjecutivo_Cargo();

		$stmt = $this->db->prepare("INSERT INTO rh_Ventas_Alta (Empresa, Nombre_Cliente, ESE, RAL, Investigacion_L, Paquetes, Plazo_Credito,Corte_Servicio, Fechas_Especificas, OC_NP, Recepcion_Facturas, Uso_Portal, 
		Portal_Direccion, Portal_Usuario, Portal_Contraseña, Centro_Costos, Cuentas_Contacto, Cuentas_Correo, Cuentas_Telefono, Cuentas_Extension, Comentario, Dias_Credito, Fecha_Registro, Activo, Reclutamiento, Psicometrico, Validacion_Licencia, ESE_Visita,creado_por,Ejecutivo_Cargo, Categoria) VALUES (:Empresa, :Nombre_Cliente, :ESE, :RAL, :Investigacion_L, :Paquetes, :Plazo_Credito, :Corte_Servicio, :Fechas_Especificas, :OC_NP, :Recepcion_Facturas, :Uso_Portal, :Portal_Direccion, :Portal_Usuario, :Portal_Contrasena, :Centro_Costos, :Cuentas_Contacto, :Cuentas_Correo, :Cuentas_Telefono, :Cuentas_Extension, :Comentario, :Dias_Credito, GETDATE(), 1, 0, 0, :Validacion_Licencia, :ESE_Visita, :creado_por, :Ejecutivo_Cargo, :Categoria)");
		$stmt->bindParam(":Empresa", $Empresa, PDO::PARAM_INT);
		$stmt->bindParam(":Nombre_Cliente", $Nombre_Cliente, PDO::PARAM_STR);
		$stmt->bindParam(":ESE", $ESE, PDO::PARAM_STR);
		$stmt->bindParam(":RAL", $RAL, PDO::PARAM_STR);
		$stmt->bindParam(":Investigacion_L", $Investigacion_L, PDO::PARAM_STR);
		$stmt->bindParam(":Paquetes", $Paquetes, PDO::PARAM_STR);
		$stmt->bindParam(":Plazo_Credito", $Plazo_Credito, PDO::PARAM_STR);
		$stmt->bindParam(":Corte_Servicio", $Corte_Servicio, PDO::PARAM_INT);
		$stmt->bindParam(":Fechas_Especificas", $Fechas_Especificas, PDO::PARAM_STR);
		$stmt->bindParam(":OC_NP", $OC_NP, PDO::PARAM_STR);
		$stmt->bindParam(":Recepcion_Facturas", $Recepcion_Facturas, PDO::PARAM_STR);
		$stmt->bindParam(":Uso_Portal", $Uso_Portal, PDO::PARAM_INT);
		$stmt->bindParam(":Portal_Direccion", $Portal_Direccion, PDO::PARAM_STR);
		$stmt->bindParam(":Portal_Usuario", $Portal_Usuario, PDO::PARAM_STR);
		$stmt->bindParam(":Portal_Contrasena", $Portal_Contraseña, PDO::PARAM_STR);
		$stmt->bindParam(":Centro_Costos", $Centro_Costos, PDO::PARAM_STR);
		$stmt->bindParam(":Cuentas_Contacto", $Cuentas_Contacto, PDO::PARAM_STR);
		$stmt->bindParam(":Cuentas_Correo", $Cuentas_Correo, PDO::PARAM_STR);
		$stmt->bindParam(":Cuentas_Telefono", $Cuentas_Telefono, PDO::PARAM_STR);
		$stmt->bindParam(":Cuentas_Extension", $Cuentas_Extension, PDO::PARAM_STR);
		$stmt->bindParam(":Comentario", $Comentario, PDO::PARAM_STR);
		$stmt->bindParam(":Dias_Credito", $Dias_Credito, PDO::PARAM_INT);
		$stmt->bindParam(":Validacion_Licencia", $Validacion_Licencia, PDO::PARAM_STR);
		$stmt->bindParam(":ESE_Visita", $ESE_Visita, PDO::PARAM_STR);
		$stmt->bindParam(":Categoria", $Categoria, PDO::PARAM_STR);

		$stmt->bindParam(":creado_por", $creado_por, PDO::PARAM_STR);
		$stmt->bindParam(":Ejecutivo_Cargo", $Ejecutivo_Cargo, PDO::PARAM_STR);
		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
			$this->setCliente($this->db->lastInsertId());
		}
		return $result;
	}
	
	public function updateNombreCliente()
	{
		$result = false;

		$Cliente = $this->getCliente();
		$Empresa = $this->getEmpresa();
		$Nombre_Cliente = $this->getNombre_Cliente();
		$creado_por = $this->getCreado_por();
		$años_laborando = $this->getAños_laborando();
		$Ejecutivo_Cargo = $this->getEjecutivo_Cargo();
	     $estado_cliente =$this->getEstado_cliente();
	     $fecha_recuperacion= $this->getFecha_recuperacion();
		 $Categoria=$this->getCategoria();

		$stmt = $this->db->prepare("UPDATE rh_Ventas_Alta SET Empresa=:Empresa, Nombre_Cliente=:Nombre_Cliente,creado_por=:creado_por, años_laborando=:anios_laborando,Ejecutivo_Cargo=:Ejecutivo_Cargo,estado_cliente=:estado_cliente,fecha_recuperacion=:fecha_recuperacion, Categoria=:categoria WHERE Cliente=:Cliente");
		$stmt->bindParam(":Empresa", $Empresa, PDO::PARAM_INT);
		$stmt->bindParam(":Nombre_Cliente", $Nombre_Cliente, PDO::PARAM_STR);
		$stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);
		$stmt->bindParam(":creado_por", $creado_por, PDO::PARAM_STR);
		$stmt->bindParam(":anios_laborando", $años_laborando, PDO::PARAM_STR);
		$stmt->bindParam(":Ejecutivo_Cargo", $Ejecutivo_Cargo, PDO::PARAM_STR);
		$stmt->bindParam(":estado_cliente", $estado_cliente, PDO::PARAM_STR);
		$stmt->bindParam(":fecha_recuperacion", $fecha_recuperacion, PDO::PARAM_STR);
		$stmt->bindParam(":categoria", $Categoria, PDO::PARAM_STR);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}

	public function updateServicios(){
        $result = false;

		$Cliente = $this->getCliente();
		$Tiene_IL = $this->getTiene_IL();
		$Tiene_ESE = $this->getTiene_ESE();
		$Tiene_SOI = $this->getTiene_SOI();
		$Tiene_SMART = $this->getTiene_SMART();
		$Tiene_VISITA = $this->getTiene_VISITA();
		$Tiene_ACTUALIZAR = $this->getTiene_ACTUALIZAR();
		$Tiene_HomeOffice = $this->getTiene_HomeOffice();
		$Tiene_ISELA = $this->getTiene_ISELA();
		$Tiene_VD = $this->getTiene_VD();
		$Tiene_buro = $this->getTiene_buro();
		
		$Tiene_Isela_VD = $this->getTiene_Isela_VD();
		$Tiene_Inv_VD = $this->getTiene_Inv_VD();
		$Tiene_Inv_Indiv = $this->getTiene_Inv_Indiv();
		$Tiene_Beca = $this->getTiene_Beca();

        $stmt = $this->db->prepare("UPDATE rh_Ventas_Alta SET Tiene_IL=:Tiene_IL, 
		Tiene_ESE=:Tiene_ESE, Tiene_SOI=:Tiene_SOI, 
		Tiene_SMART=:Tiene_SMART ,Tiene_VISITA=:Tiene_VISITA, 
		Tiene_ACTUALIZAR=:Tiene_ACTUALIZAR, Tiene_HomeOffice=:Tiene_HomeOffice, 
		Tiene_ISELA=:Tiene_ISELA, Tiene_VD=:Tiene_VD, 
		Tiene_buro=:Tiene_buro, Tiene_Isela_VD=:Tiene_Isela_VD,
		Tiene_Inv_VD=:Tiene_Inv_VD,Tiene_Inv_Indiv=:Tiene_Inv_Indiv, 
		Tiene_Beca=:Tiene_Beca
		WHERE Cliente=:Cliente");
        $stmt->bindParam(":Tiene_IL", $Tiene_IL, PDO::PARAM_INT);
        $stmt->bindParam(":Tiene_ESE", $Tiene_ESE, PDO::PARAM_INT);
		$stmt->bindParam(":Tiene_SOI", $Tiene_SOI, PDO::PARAM_INT);
		$stmt->bindParam(":Tiene_SMART", $Tiene_SMART, PDO::PARAM_INT);
		$stmt->bindParam(":Tiene_VISITA", $Tiene_VISITA, PDO::PARAM_INT);
		$stmt->bindParam(":Tiene_ACTUALIZAR", $Tiene_ACTUALIZAR, PDO::PARAM_INT);
		$stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);
		$stmt->bindParam(":Tiene_HomeOffice", $Tiene_HomeOffice, PDO::PARAM_INT);
		$stmt->bindParam(":Tiene_ISELA", $Tiene_ISELA, PDO::PARAM_INT);
		$stmt->bindParam(":Tiene_VD", $Tiene_VD, PDO::PARAM_INT);
		$stmt->bindParam(":Tiene_buro", $Tiene_buro, PDO::PARAM_INT);
		
		$stmt->bindParam(":Tiene_Isela_VD", $Tiene_Isela_VD, PDO::PARAM_INT);
		$stmt->bindParam(":Tiene_Inv_VD", $Tiene_Inv_VD, PDO::PARAM_INT);
		$stmt->bindParam(":Tiene_Inv_Indiv", $Tiene_Inv_Indiv, PDO::PARAM_INT);
		$stmt->bindParam(":Tiene_Beca", $Tiene_Beca, PDO::PARAM_INT);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }

	public function updateCondicionesCliente(){
        $result = false;

		$Cliente = $this->getCliente();
		$ESE = $this->getESE();
		$RAL = $this->getRAL();
		$Investigacion_L = $this->getInvestigacion_L();
		$Validacion_Licencia = $this->getValidacion_Licencia();
		$ESE_Visita = $this->getESE_Visita();
		$Paquetes = $this->getPaquetes();
		$Plazo_Credito = $this->getPlazo_Credito();
		$Dias_Credito = $this->getDias_Credito();
		$SMART = $this->getSMART();
		$ISELA = $this->getISELA();
		$Actualizar = $this->getActualizar();
		$VD = $this->getVD();
		$Buro = $this->getBuro();
		$SOI = $this->getSOI();
		
		
		$Isela_VD = $this->getIsela_VD();
		$Inv_VD = $this->getInv_VD();
		$Inv_Indiv = $this->getInv_Indiv();
		$servicios_prometidos = $this->getServicios_prometidos();


        $stmt = $this->db->prepare("UPDATE 	rh_Ventas_Alta 
									SET 	ESE=:ESE, 
											RAL=:RAL, 
											Investigacion_L=:Investigacion_L, 
											Validacion_Licencia=:Validacion_Licencia, 
											ESE_Visita=:ESE_Visita, 
											Paquetes=:Paquetes, 
											Plazo_Credito=:Plazo_Credito, 
											Dias_Credito=:Dias_Credito,
											SMART=:SMART, 
											ISELA=:ISELA,
											Actualizar=:Actualizar, 
											VD=:VD,
											Buro = :Buro,
											Isela_VD=:Isela_VD,
											Inv_VD=:Inv_VD,
											Inv_Indiv=:Inv_Indiv,
											servicios_prometidos=:servicios_prometidos,
											SOI=:SOI
											
									WHERE 	Cliente=:Cliente");
        $stmt->bindParam(":ESE", $ESE, PDO::PARAM_STR);
        $stmt->bindParam(":RAL", $RAL, PDO::PARAM_STR);
		$stmt->bindParam(":Investigacion_L", $Investigacion_L, PDO::PARAM_STR);
		$stmt->bindParam(":Validacion_Licencia", $Validacion_Licencia, PDO::PARAM_STR);
		$stmt->bindParam(":ESE_Visita", $ESE_Visita, PDO::PARAM_STR);
		$stmt->bindParam(":Paquetes", $Paquetes, PDO::PARAM_STR);
		$stmt->bindParam(":Plazo_Credito", $Plazo_Credito, PDO::PARAM_STR);
		$stmt->bindParam(":Dias_Credito", $Dias_Credito, PDO::PARAM_INT);
		$stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);
		$stmt->bindParam(":SMART", $SMART, PDO::PARAM_INT);
		$stmt->bindParam(":ISELA", $ISELA, PDO::PARAM_INT);
		$stmt->bindParam(":Actualizar", $Actualizar, PDO::PARAM_INT);
		$stmt->bindParam(":VD", $VD, PDO::PARAM_INT);
		$stmt->bindParam(":Buro", $Buro, PDO::PARAM_INT);
		$stmt->bindParam(":SOI", $SOI, PDO::PARAM_INT);
		
		$stmt->bindParam(":Isela_VD", $Isela_VD, PDO::PARAM_INT);
		$stmt->bindParam(":Inv_VD", $Inv_VD, PDO::PARAM_INT);
		$stmt->bindParam(":Inv_Indiv", $Inv_Indiv, PDO::PARAM_INT);
		$stmt->bindParam(":servicios_prometidos", $servicios_prometidos, PDO::PARAM_INT);
	


        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }

	public function updateFacturacionCliente(){
        $result = false;

		$Cliente = $this->getCliente();
		$Corte_Servicio = $this->getCorte_Servicio();
		$Fechas_Especificas = $this->getFechas_Especificas();
		$OC_NP = $this->getOC_NP();
		$Recepcion_Facturas = $this->getRecepcion_Facturas();
		$Uso_Portal = $this->getUso_Portal();
		$Portal_Direccion = $this->getPortal_Direccion();
		$Portal_Usuario = $this->getPortal_Usuario();
		$Portal_Contraseña = $this->getPortal_Contraseña();
		//$Centro_Costos = $this->getCentro_Costos();
		$Ejecutivo_Cargo= $this -> getEjecutivo_Cargo();
		
		$Facturacion_Automatizada = $this->getFacturacion_Automatizada();
		$Dia_Semana_Facturacion = $this->getDia_Semana_Facturacion();
		$Facturar_Primera_Semana = $this->getFacturar_Primera_Semana();
		$Facturar_Segunda_Semana = $this->getFacturar_Segunda_Semana();
		$Facturar_Tercera_Semana = $this->getFacturar_Tercera_Semana();
		$Facturar_Ultima_Semana = $this->getFacturar_Ultima_Semana();
		$Monto_Maximo = $this->getMonto_Maximo();
		$Facturar_Por_Solicitante = $this->getFacturar_Por_Solicitante();
		$Facturar_Por_Razon = $this->getFacturar_Por_Razon();
		$Facturar_Por_CC = $this->getFacturar_Por_CC();

        $stmt = $this->db->prepare("UPDATE rh_Ventas_Alta SET Corte_Servicio=:Corte_Servicio, Fechas_Especificas=:Fechas_Especificas, OC_NP=:OC_NP, Recepcion_Facturas=:Recepcion_Facturas, Uso_Portal=:Uso_Portal, Portal_Direccion=:Portal_Direccion, Portal_Usuario=:Portal_Usuario, Portal_Contraseña=:Portal_Contrasena, Ejecutivo_Cargo=:Ejecutivo_Cargo, Facturacion_Automatizada=:Facturacion_Automatizada, Dia_Semana_Facturacion=:Dia_Semana_Facturacion, Facturar_Primera_Semana=:Facturar_Primera_Semana, Facturar_Segunda_Semana=:Facturar_Segunda_Semana, Facturar_Tercera_Semana=:Facturar_Tercera_Semana, Facturar_Ultima_Semana=:Facturar_Ultima_Semana, Monto_Maximo=:Monto_Maximo, Facturar_Por_Solicitante=:Facturar_Por_Solicitante, Facturar_Por_Razon=:Facturar_Por_Razon, Facturar_Por_CC=:Facturar_Por_CC WHERE Cliente=:Cliente");
        $stmt->bindParam(":Corte_Servicio", $Corte_Servicio, PDO::PARAM_INT);
		$stmt->bindParam(":Fechas_Especificas", $Fechas_Especificas, PDO::PARAM_STR);
		$stmt->bindParam(":OC_NP", $OC_NP, PDO::PARAM_STR);
		$stmt->bindParam(":Recepcion_Facturas", $Recepcion_Facturas, PDO::PARAM_STR);
		$stmt->bindParam(":Uso_Portal", $Uso_Portal, PDO::PARAM_INT);
		$stmt->bindParam(":Portal_Direccion", $Portal_Direccion, PDO::PARAM_STR);
		$stmt->bindParam(":Portal_Usuario", $Portal_Usuario, PDO::PARAM_STR);
		$stmt->bindParam(":Portal_Contrasena", $Portal_Contraseña, PDO::PARAM_STR);
		//$stmt->bindParam(":Centro_Costos", $Centro_Costos, PDO::PARAM_STR);
		$stmt->bindParam(":Ejecutivo_Cargo", $Ejecutivo_Cargo, PDO::PARAM_STR);
		$stmt->bindParam(":Facturacion_Automatizada", $Facturacion_Automatizada, PDO::PARAM_INT);
		$stmt->bindParam(":Dia_Semana_Facturacion", $Dia_Semana_Facturacion, PDO::PARAM_STR);
		$stmt->bindParam(":Facturar_Primera_Semana", $Facturar_Primera_Semana, PDO::PARAM_INT);
		$stmt->bindParam(":Facturar_Segunda_Semana", $Facturar_Segunda_Semana, PDO::PARAM_INT);
		$stmt->bindParam(":Facturar_Tercera_Semana", $Facturar_Tercera_Semana, PDO::PARAM_INT);
		$stmt->bindParam(":Facturar_Ultima_Semana", $Facturar_Ultima_Semana, PDO::PARAM_INT);
		$stmt->bindParam(":Monto_Maximo", $Monto_Maximo, PDO::PARAM_INT);
		$stmt->bindParam(":Facturar_Por_Solicitante", $Facturar_Por_Solicitante, PDO::PARAM_INT);
		$stmt->bindParam(":Facturar_Por_Razon", $Facturar_Por_Razon, PDO::PARAM_INT);
		$stmt->bindParam(":Facturar_Por_CC", $Facturar_Por_CC, PDO::PARAM_INT);

		$stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }

	public function updateCuentasCliente(){
        $result = false;

		$Cliente = $this->getCliente();
		$Cuentas_Contacto = $this->getCuentas_Contacto();
		$Cuentas_Correo = $this->getCuentas_Correo();
		$Cuentas_Telefono = $this->getCuentas_Telefono();
		$Cuentas_Extension = $this->getCuentas_Extension();

        $stmt = $this->db->prepare("UPDATE rh_Ventas_Alta SET Cuentas_Contacto=:Cuentas_Contacto, Cuentas_Correo=:Cuentas_Correo, Cuentas_Telefono=:Cuentas_Telefono, Cuentas_Extension=:Cuentas_Extension WHERE Cliente=:Cliente");
        $stmt->bindParam(":Cuentas_Contacto", $Cuentas_Contacto, PDO::PARAM_STR);
		$stmt->bindParam(":Cuentas_Correo", $Cuentas_Correo, PDO::PARAM_STR);
		$stmt->bindParam(":Cuentas_Telefono", $Cuentas_Telefono, PDO::PARAM_STR);
		$stmt->bindParam(":Cuentas_Extension", $Cuentas_Extension, PDO::PARAM_STR);
		$stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }

	public function updateComentarioCliente(){
        $result = false;

		$Cliente = $this->getCliente();
		$Comentario = $this->getComentario();

        $stmt = $this->db->prepare("UPDATE rh_Ventas_Alta SET Comentario=:Comentario WHERE Cliente=:Cliente");
        $stmt->bindParam(":Comentario", $Comentario, PDO::PARAM_STR);
		$stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }
	//============================[Ulises Febrero 17]=========================================
	public function getFacturaPendienteClientePorEstatus($Estado)
	{
		$Empresa = $this->getEmpresa();
		$stmt = $this->db->prepare("SELECT va.Cliente, va.Nombre_Cliente
		FROM rh_Candidatos_Facturas cf INNER JOIN rh_Ventas_Alta va on cf.ID_Cliente=va.Cliente 
		WHERE Estado=:Estado AND va.Empresa=:Empresa GROUP BY va.Cliente, va.Nombre_Cliente");
		$stmt->bindParam(":Estado", $Estado, PDO::PARAM_STR);
		$stmt->bindParam(":Empresa", $Empresa, PDO::PARAM_STR);

		$stmt->execute();

		$fetch = $stmt->fetchAll();
		return $fetch;
	}
	//==========================================================================================


	//============================[Ulises Marzo 07]=========================================
	public function getClienteByEmpresaConPorPrefacturar()
	{
		$Empresa = $this->getEmpresa();
		$stmt = $this->db->prepare("SELECT va.Cliente, va.Nombre_Cliente
	FROM rh_Candidatos RC INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato 
						  LEFT JOIN [rh_Candidatos_Facturas] RF ON RC.Factura=rf.Folio_Factura 
						  LEFT JOIN [rh_Ventas_Alta] va on va.Cliente = rc.Cliente
						  LEFT JOIN rh_Ventas_Empresas ve on va.Empresa = ve.Empresa
						  WHERE (rc.Ejecutivo<>'miguelcasanova' and RC.Cliente<>0 ) AND RC.Estado=252 AND (Factura <>'' AND Factura not like 'F-%') AND ve.Empresa=:Empresa
	GROUP BY va.Cliente, va.Nombre_Cliente
	ORDER BY va.Nombre_Cliente");
		$stmt->bindParam(":Empresa", $Empresa, PDO::PARAM_INT);
		$stmt->execute();

		$fetch = $stmt->fetchAll();
		return $fetch;
	}

	public function getClienteByEmpresaSinPrefacturar()
	{
		$Empresa = $this->getEmpresa();
		$stmt = $this->db->prepare("SELECT va.Cliente, va.Nombre_Cliente
	FROM rh_Candidatos RC INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato 
						  LEFT JOIN [rh_Candidatos_Facturas] RF ON RC.Factura=rf.Folio_Factura 
						  LEFT JOIN [rh_Ventas_Alta] va on va.Cliente = rc.Cliente
						  LEFT JOIN rh_Ventas_Empresas ve on va.Empresa = ve.Empresa
						  WHERE (rc.Ejecutivo<>'miguelcasanova' and RC.Cliente<>0 ) AND RC.Estado=252 AND Factura ='' AND ve.Empresa=:Empresa
	GROUP BY va.Cliente, va.Nombre_Cliente
	ORDER BY va.Nombre_Cliente");
		$stmt->bindParam(":Empresa", $Empresa, PDO::PARAM_INT);
		$stmt->execute();

		$fetch = $stmt->fetchAll();
		return $fetch;
	}

	public function getPrefacutraPorCliente()
	{
		$Cliente = $this->getCliente();
		$stmt = $this->db->prepare("SELECT  RC.Factura, count(RC.Candidato) Numero_prefacturas
		FROM rh_Candidatos RC INNER JOIN [rh_Candidatos_Datos] CD on CD.Candidato=RC.Candidato 
							  LEFT JOIN [rh_Candidatos_Facturas] RF ON RC.Factura=rf.Folio_Factura 
							  LEFT JOIN [rh_Ventas_Alta] va on va.Cliente = rc.Cliente
							  LEFT JOIN rh_Ventas_Empresas ve on va.Empresa = ve.Empresa
		WHERE (rc.Ejecutivo<>'miguelcasanova' and RC.Cliente<>0 ) AND RC.Estado=252 AND (Factura <>'' AND Factura not like 'F-%') AND va.Cliente=:Cliente
		Group by  RC.Factura
		ORDER BY  RC.Factura");
		$stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);
		$stmt->execute();

		$fetch = $stmt->fetchAll();
		return $fetch;
	}
	//==========================================================================================
	
		//============================[Ulises Marzo 31 Vetar cliente]===============================
	//============================[Ulises Marzo 31 Vetar cliente]===============================
	public function updateClienteActivo($activoAnterior)
	{
		$result = false;

		$Cliente = $this->getCliente();
		$Activo = $this->getActivo();
		
		if($Activo != $activoAnterior){
			$stmt = $this->db->prepare("UPDATE top(1) rh_Ventas_Alta SET Activo=:Activo, Fecha_Suspension=getdate() WHERE Cliente=:Cliente");
		}else{
			$stmt = $this->db->prepare("UPDATE top(1) rh_Ventas_Alta SET Activo=:Activo WHERE Cliente=:Cliente");
		}

		
		$stmt->bindParam(":Activo", $Activo, PDO::PARAM_STR);
		$stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);
		


		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}


	public function updateClientesActivosAll()
	{
		$result = false;
		$stmt = $this->db->prepare("UPDATE rh_Ventas_Alta SET Activo=1");
		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}
	
	
	//==========================================================================================
	
		//====================================[Ulises 20 Junio Modulo RH]======================================================
	public function getAllClientesRH()
	{
		$stmt = $this->db->prepare(
			"SELECT
			RVA.Fecha_Registro,
			RVE.Empresa AS ID_Empresa,
			RVE.Nombre_Empresa AS Empresa,
			RVA.Cliente,
			Nombre_Cliente,
			Centro_Costos,
			RVA.Modulo_RH,
			(SELECT count(*) FROM rh_module rm WHERE rm.id_cliente=RVA.Cliente) Servicios,
			(SELECT TOP(1) p.name FROM rh_module rm INNER JOIN root.packages_RH p on rm.id_package=p.id WHERE rm.id_cliente=RVA.Cliente ORDER BY rm.id_package DESC)  Paquete,
			(SELECT TOP(1) rm.cancellation_date FROM rh_module rm WHERE rm.id_cliente=RVA.Cliente ORDER BY rm.created_at DESC) Fecha_cancelacion 
		FROM rh_Ventas_Alta RVA 
		LEFT JOIN rh_Ventas_Cliente_Evaluacion VCE 
		ON RVA.Cliente=VCE.ID_Evaluacion
		LEFT JOIN rh_Ventas_Empresas RVE 
		ON RVE.Empresa=RVA.Empresa
		ORDER BY RVA.Nombre_Cliente ASC"
		);
		$stmt->execute();
		$fetch = $stmt->fetchAll();
		return $fetch;
	}

	public function updateClienteActivoRH()
	{
		$result = false;

		$Cliente = $this->getCliente();
		$Activo = $this->getActivo();

		$stmt = $this->db->prepare("UPDATE top(1) rh_Ventas_Alta SET Modulo_RH=:Activo WHERE Cliente=:Cliente");
		$stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);
		$stmt->bindParam(":Activo", $Activo, PDO::PARAM_STR);


		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}
	//==========================================================================================
	
			public function saveClienteeliminado()
	{
		$Cliente = $this->getCliente();
		$Usuario = $this->getEliminado_por();

		$stmt = $this->db->prepare("INSERT INTO root.rh_Ventas_Alta_Eliminados (
			Cliente, Empresa, Nombre_Cliente, Reclutamiento, ESE, RAL, Investigacion_L, Psicometrico, Paquetes,
			Plazo_Credito, Corte_Servicio, Fechas_Especificas, OC_NP, Recepcion_Facturas, Uso_Portal, Portal_Direccion,
			Portal_Usuario, Portal_Contraseña, Centro_Costos, Cuentas_Contacto, Cuentas_Correo, Cuentas_Telefono,
			Cuentas_Extension, Comentario, Fecha_Registro, Dias_Credito, Activo, Validacion_Licencia, ESE_Visita,
			Representante_Legal, Modulo_RH, SMART, creado_por, Tiene_IL, Tiene_ESE, Tiene_SOI, Tiene_SMART, años_laborando,
			Tiene_VISITA, Tiene_ACTUALIZAR, Eliminado_por, Fecha_eliminado
		)  
		SELECT 
			Cliente, Empresa, Nombre_Cliente, Reclutamiento, ESE, RAL, Investigacion_L, Psicometrico, Paquetes,
			Plazo_Credito, Corte_Servicio, Fechas_Especificas, OC_NP, Recepcion_Facturas, Uso_Portal, Portal_Direccion,
			Portal_Usuario, Portal_Contraseña, Centro_Costos, Cuentas_Contacto, Cuentas_Correo, Cuentas_Telefono,
			Cuentas_Extension, Comentario, Fecha_Registro, Dias_Credito, Activo, Validacion_Licencia, ESE_Visita,
			Representante_Legal, Modulo_RH, SMART, creado_por, Tiene_IL, Tiene_ESE, Tiene_SOI, Tiene_SMART, años_laborando,
			Tiene_VISITA, Tiene_ACTUALIZAR, :Usuario, GETDATE() 
		FROM 
			rh_Ventas_Alta 
		WHERE 
			Cliente = :Cliente");
		$stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);
		$stmt->bindParam(":Usuario", $Usuario, PDO::PARAM_STR);
		$flag = $stmt->execute();

		return $flag;
	}


	public function eliminarCliente()
	{
		$Cliente = $this->getCliente();
		$stmt = $this->db->prepare("DELETE TOP(1) rh_Ventas_Alta where Cliente=:Cliente");
		$stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);
		$flag = $stmt->execute();
		return $flag;
	}
	    public function getNotasPorEmpresa()
    {
        $empresa = $this->getEmpresa();

        $stmt = $this->db->prepare("SELECT *  FROM Clientes_Notas n  INNER JOIN rh_Ventas_Alta va ON va.Cliente= n.ID_Cliente WHERE va.empresa=:empresa ORDER BY Fecha DESC");
        $stmt->bindParam(":empresa", $empresa, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }
	
		public function GetUnpaidBillRHModule()
	{
		$id_Cliente = $this->getCliente();

		$stmt = $this->db->prepare("SELECT TOP(1) *  from rh_module  rm INNER JOIN  rh_bills  rb on rm.factura=rb.factura where rm.id_cliente=:id_Cliente and rb.status='Pendiente de pago'order by rm.id desc");
		$stmt->bindParam(":id_Cliente", $id_Cliente, PDO::PARAM_INT);
		$stmt->execute();
		$fetch = $stmt->fetchAll();
		return $fetch;
	}
	
	public function getoneContact()
	{
		$id_empresa = $this->getEmpresa();

		$stmt = $this->db->prepare("SELECT top(1) * from rh_Ventas_Alta_Contactos where Empresa=:id_empresa AND Activo=1");
		$stmt->bindParam(":id_empresa", $id_empresa, PDO::PARAM_INT);
		$stmt->execute();
		$fetch = $stmt->fetchObject();
		return $fetch;
	}


	public function getAllClientesRHInActive()
	{
		$stmt = $this->db->prepare(
			"SELECT
			RVA.Fecha_Registro,
			RVE.Empresa AS ID_Empresa,
			RVE.Nombre_Empresa AS Empresa,
			RVA.Cliente,
			Nombre_Cliente,
			Centro_Costos,
			RVA.Modulo_RH,
			(SELECT count(*) FROM rh_module rm WHERE rm.id_cliente=RVA.Cliente) Servicios,
			(SELECT TOP(1) p.name FROM rh_module rm INNER JOIN root.packages_RH p on rm.id_package=p.id WHERE rm.id_cliente=RVA.Cliente ORDER BY rm.id_package DESC)  Paquete,
			(SELECT TOP(1) rm.cancellation_date FROM rh_module rm WHERE rm.id_cliente=RVA.Cliente ORDER BY rm.created_at DESC) Fecha_cancelacion ,
			            ROUND((SELECT ISNULL(SUM(Monto), '')/MONTH(GETDATE()) FROM rh_Candidatos_Facturas CF WHERE YEAR(Fecha_Emision) = YEAR(GETDATE()) AND CF.ID_Cliente=RVA.Cliente),2) AS Prom_Fact

		FROM rh_Ventas_Alta RVA 
		LEFT JOIN rh_Ventas_Cliente_Evaluacion VCE 
		ON RVA.Cliente=VCE.ID_Evaluacion
		LEFT JOIN rh_Ventas_Empresas RVE 
		ON RVE.Empresa=RVA.Empresa where Modulo_RH=0
		ORDER BY RVA.Nombre_Cliente ASC"
		);
		$stmt->execute();
		$fetch = $stmt->fetchAll();
		return $fetch;
	}
	
	
	public function saveRepresentante()
	{
		$result = false;

		$Cliente = $this->getCliente();
		$representante = $this->getRepresentante_Legal();

		$stmt = $this->db->prepare("UPDATE top(1) rh_Ventas_Alta SET Representante_Legal=:representante WHERE Cliente=:Cliente");
		$stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);
		$stmt->bindParam(":representante", $representante, PDO::PARAM_STR);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}

		public function sp_Facturacion_x_mes_ClientesSOI($anio)
    {
        
		$procedure = "sp_Facturacion_x_mes_ClientesSOI";

        $stmt = $this->db->prepare("{CALL $procedure(:anio)}");
        $stmt->bindParam(":anio", $anio, PDO::PARAM_INT);
		
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }
	
		public function sp_Facturacion_x_mes_ClientesESE($anio)
    {
        
		$procedure = "sp_Facturacion_x_mes_ClientesESE";

        $stmt = $this->db->prepare("{CALL $procedure(:anio)}");
        $stmt->bindParam(":anio", $anio, PDO::PARAM_INT);
		
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }
	
		public function getMastersByCliente()
	{
		$cliente = $this->getCliente();

		$stmt = $this->db->prepare("SELECT * FROM rh_Ventas_Alta  rva INNER JOIN rh_Ventas_Alta_Contactos rvac on rva.Empresa=rvac.Empresa where rva.Cliente=:cliente and master=1");
		$stmt->bindParam(":cliente", $cliente, PDO::PARAM_INT);
		$stmt->execute();
		$fetch = $stmt->fetchAll();
		return $fetch;
	}

	public function sp_Facturacion_x_mes_ClientesVD($anio)
    {
        
		$procedure = "sp_Facturacion_x_mes_ClientesVD";

        $stmt = $this->db->prepare("{CALL $procedure(:anio)}");
        $stmt->bindParam(":anio", $anio, PDO::PARAM_INT);
		
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }

	public function sp_Facturacion_x_mes_ClientesINV($anio)
    {
        
		$procedure = "sp_Facturacion_x_mes_ClientesINV";

        $stmt = $this->db->prepare("{CALL $procedure(:anio)}");
        $stmt->bindParam(":anio", $anio, PDO::PARAM_INT);
		
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }

	public function sp_Facturacion_x_mes_ClientesBC($anio)
    {
        
		$procedure = "sp_Facturacion_x_mes_ClientesBC";

        $stmt = $this->db->prepare("{CALL $procedure(:anio)}");
        $stmt->bindParam(":anio", $anio, PDO::PARAM_INT);
		
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }
	    public function getOneByName(){
        $Cliente=$this->getNombre_Cliente();
		$stmt = $this->db->prepare(
			"SELECT *,c.creado_por as creadopor FROM rh_Ventas_Alta c INNER JOIN rh_Ventas_Empresas e ON c.Empresa=e.Empresa WHERE Nombre_Cliente=:Cliente"
		);
		
        $stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch;
    }
	

	
	
	public function sp_Actualizar_EstadoCliente()
    {
        
		$procedure = "sp_Actualizar_EstadoCliente";

        $stmt = $this->db->prepare("{CALL $procedure()}");
		
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }

	public function getClientesCRM_Ventas($tipo)
    {
		$estado_cliente = $this->getEstado_cliente();
		$Ejecutivo_Cargo = $this->getEjecutivo_Cargo();
		
		//$procedure = "sp_CRM_Ventas";
		$procedure = "sp_CRM_Ventas_Tendencias";

        $stmt = $this->db->prepare("{CALL $procedure(:estado_cliente, :Ejecutivo_Cargo, :tipo)}");
        $stmt->bindParam(":estado_cliente", $estado_cliente, PDO::PARAM_STR);
        $stmt->bindParam(":Ejecutivo_Cargo", $Ejecutivo_Cargo, PDO::PARAM_STR);
        $stmt->bindParam(":tipo", $tipo, PDO::PARAM_INT);
		
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }
	
	public function getProspectosCRM_Ventas()
    {
		$Ejecutivo_Cargo = $this->getEjecutivo_Cargo();
		
		$procedure = "sp_CRM_Ventas_Prospectos";

        $stmt = $this->db->prepare("{CALL $procedure(:Ejecutivo_Cargo)}");
        $stmt->bindParam(":Ejecutivo_Cargo", $Ejecutivo_Cargo, PDO::PARAM_STR);
		
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }
	
	public function getCantidadClientes_x_Servicio()
    {
		$procedure = "sp_CantidadClientes_x_Servicio";

        $stmt = $this->db->prepare("{CALL $procedure}");
		
        $stmt->execute();
        $servicios = $stmt->fetchObject();
        return $servicios;
    }
	
	public function sp_ClientesNuevos_Mes($mes, $anio, $tipo)
    {
		$procedure = "sp_ClientesNuevos_Mes";

        $stmt = $this->db->prepare("{CALL $procedure(:mes, :anio, :tipo)}");
		$stmt->bindParam(":mes", $mes, PDO::PARAM_INT);
		$stmt->bindParam(":anio", $anio, PDO::PARAM_INT);
		$stmt->bindParam(":tipo", $tipo, PDO::PARAM_INT);
		
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }
	
	public function getSeguimientoCRM_Ventas($tipo)
    {
		$Ejecutivo_Cargo = $this->getEjecutivo_Cargo();
		
		$procedure = "sp_CRM_Ventas_Seguimiento";

        $stmt = $this->db->prepare("{CALL $procedure(:Ejecutivo_Cargo, :tipo)}");
        $stmt->bindParam(":Ejecutivo_Cargo", $Ejecutivo_Cargo, PDO::PARAM_STR);
        $stmt->bindParam(":tipo", $tipo, PDO::PARAM_INT);
		
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }
	
	public function getClientes_OC_Pendiente($tipo)
	{
		$procedure = "sp_Clientes_OC_Pendiente";
	
		$stmt = $this->db->prepare("{CALL $procedure(:tipo)}");
		$stmt->bindParam(":tipo", $tipo, PDO::PARAM_INT);
		
		$stmt->execute();
		$servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
		return $servicios;
	}

	public function getPrefactura_OC_Pendiente()
	{
		$Cliente = $this->getCliente();
		$procedure = "sp_Prefactura_OC_Pendiente";

		$stmt = $this->db->prepare("{CALL $procedure(:Cliente)}");
		$stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);

		$stmt->execute();
		$servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
		return $servicios;
	}

	public function getContactos_Encargados_OC()
	{
		$Cliente = $this->getCliente();
		$procedure = "sp_Contactos_Encargados_OC";

		$stmt = $this->db->prepare("{CALL $procedure(:Cliente)}");
		$stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);

		$stmt->execute();
		$servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
		return $servicios;
	}
	
	public function FiltrosClientes_Jebla($tipo){
		$procedure = "sp_FiltrosJebla";

		$stmt = $this->db->prepare("{CALL $procedure(:tipo)}");
		$stmt->bindParam(":tipo", $tipo, PDO::PARAM_INT);

		$stmt->execute();
		$servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
		return $servicios;
	}
	
	public function sp_ServiciosClientesNuevos_Mes($mes, $anio)
    {
		$procedure = "sp_ServiciosClientesNuevos_Mes";

        $stmt = $this->db->prepare("{CALL $procedure(:mes, :anio)}");
		$stmt->bindParam(":mes", $mes, PDO::PARAM_INT);
		$stmt->bindParam(":anio", $anio, PDO::PARAM_INT);
		
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }
	
	public function Reporte_Indicadores_Ventas($aux)
    {
		$procedure = "sp_Reporte_Indicadores_Ventas";

        $stmt = $this->db->prepare("{CALL $procedure(:aux)}");
		$stmt->bindParam(":aux", $aux, PDO::PARAM_INT);
		
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }
	
	public function ServiciosPendientes_Searchlook()
    {
		$procedure = "sp_ServiciosPendientes_Searchlook";

        $stmt = $this->db->prepare("{CALL $procedure}");
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }

	public function getPreciosClientes()
    {
		$procedure = "sp_PreciosClientes_SA";

        $stmt = $this->db->prepare("EXEC $procedure");
		
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }
	
	public function ActualizarCategoriasClientes()
    {
		$result = false;
		$procedure = "sp_ActualizarCategoriasClientes";

        $stmt = $this->db->prepare("{CALL $procedure}");
		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
    }
	    public function getImportancia()
		{
			$Cliente=$this->getCliente();
			$stmt = $this->db->prepare(
				"SELECT TOP(1) Cliente, Experiencia_Operador, Estabilidad, Exp_ideal, Exp_aceptable, Ref_ideal, Ref_aceptable, Licencia, Apto_Medico, Anios_Estabilidad, Accidentes_Con_Resp, Historial_judicial, Anios_SOI FROM Puntaje_Sociolaboral_Historico WHERE Cliente=:Cliente ORDER BY Fecha_Creacion DESC"
			);
			$stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);
			$stmt->execute();
			$fetch = $stmt->fetchObject();
			return $fetch;
		}
	
	public function updateImportancia()
	{
		$result = false;

		$Cliente = $this->getCliente();
		$AniosSoi = $this->getAniosSoi();
		$ExpOperador = $this->getExperiencia_Operador();
		$EstOperador = $this->getEstabilidad_Operador();
		$Licencia = $this->getLicencia_Operador();
		$AptoMedico = $this->getApto_Medico();
		$ExpIdeal = $this->getExperienciaIdeal();
		$ExpAceptable = $this->getExperienciaAceptable();
		$EstabilidadIdeal = $this->getEstabilidadIdeal();
		$EstabilidadAceptable = $this->getEstabilidadAceptable();
		$AniosEstabilidad = $this->getAniosEstabilidad();
		$AccidentesOP = $this->getAccidentes_Operador();
		$HistJudicial = $this->getHistorialJudicial();

		$stmt = $this->db->prepare("INSERT INTO Puntaje_Sociolaboral_Historico 
			(Cliente, Experiencia_Operador, Estabilidad, Licencia, Apto_Medico, Accidentes_Con_Resp, Anios_SOI, Exp_ideal, Exp_aceptable, Ref_ideal, Ref_aceptable, Anios_Estabilidad, Historial_judicial) VALUES 
			(:Cliente, :Experiencia_Operador, :Estabilidad, :Licencia, :AptoMedico, :Accidentes_con_resp, :Anios_Soi, :Exp_Ideal, :Exp_Aceptable, :Ref_Ideal, :Ref_Aceptable, :Anios_Estabilidad, :Historial_Judicial)");
		
		$stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);
		$stmt->bindParam(":Experiencia_Operador", $ExpOperador, PDO::PARAM_INT);
		$stmt->bindParam(":Estabilidad", $EstOperador, PDO::PARAM_INT);
		$stmt->bindParam(":Licencia", $Licencia, PDO::PARAM_INT);
		$stmt->bindParam(":AptoMedico", $AptoMedico, PDO::PARAM_INT);
		$stmt->bindParam(":Accidentes_con_resp", $AccidentesOP, PDO::PARAM_INT);
		$stmt->bindParam(":Anios_Soi", $AniosSoi, PDO::PARAM_INT);
		$stmt->bindParam(":Exp_Ideal", $ExpIdeal, PDO::PARAM_STR);
		$stmt->bindParam(":Exp_Aceptable", $ExpAceptable, PDO::PARAM_STR);
		$stmt->bindParam(":Ref_Ideal", $EstabilidadIdeal, PDO::PARAM_INT);
		$stmt->bindParam(":Ref_Aceptable", $EstabilidadAceptable, PDO::PARAM_INT);
		$stmt->bindParam(":Anios_Estabilidad", $AniosEstabilidad, PDO::PARAM_STR);
		$stmt->bindParam(":Historial_Judicial", $HistJudicial, PDO::PARAM_INT);


		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}
		return $result;
	}
	
	public function Reporte_cliente_canal($fechaIni, $fechaFin, $tipo)
	{
		$procedure = "sp_reporte_cliente_canal";

		// SQL Server PDO: 3 params
		$stmt = $this->db->prepare("{CALL $procedure(:fecha_ini, :fecha_fin, :tipo)}");

		// Asegúrate de mandar string 'YYYY-MM-DD' o DateTime formateado
		$stmt->bindParam(":fecha_ini", $fechaIni, PDO::PARAM_STR);
		$stmt->bindParam(":fecha_fin", $fechaFin, PDO::PARAM_STR);
		$stmt->bindParam(":tipo", $tipo, PDO::PARAM_INT);

		$stmt->execute();
		return $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
	
}
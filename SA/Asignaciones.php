<?php

class Asignaciones
{

	private $id_asignacion_ejecutivo;
	private $id_cliente;
	private $ejecutivo;
	private $id_tipo;
	private $fecha_inicio;
	private $fecha_fin;
	private $activo;
	private $fecha_creacion;
	private $usuario_creo;
	private $fecha_modificacion;
	private $usuario_modifico;

	private $db;

	public function __construct()
	{
		$this->db = Connection::connectSA();
	}

	public function getId_asignacion_ejecutivo()
	{
		return $this->id_asignacion_ejecutivo;
	}

	public function setId_asignacion_ejecutivo($id_asignacion_ejecutivo)
	{
		$this->id_asignacion_ejecutivo = $id_asignacion_ejecutivo;
	}

	public function getId_cliente()
	{
		return $this->id_cliente;
	}

	public function setId_cliente($id_cliente)
	{
		$this->id_cliente = $id_cliente;
	}

	public function getEjecutivo()
	{
		return $this->ejecutivo;
	}

	public function setEjecutivo($ejecutivo)
	{
		$this->ejecutivo = $ejecutivo;
	}

	public function getId_tipo()
	{
		return $this->id_tipo;
	}

	public function setId_tipo($id_tipo)
	{
		$this->id_tipo = $id_tipo;
	}

	public function getFecha_inicio()
	{
		return $this->fecha_inicio;
	}

	public function setFecha_inicio($fecha_inicio)
	{
		$this->fecha_inicio = $fecha_inicio;
	}

	public function getFecha_fin()
	{
		return $this->fecha_fin;
	}

	public function setFecha_fin($fecha_fin)
	{
		$this->fecha_fin = $fecha_fin;
	}

	public function getActivo()
	{
		return $this->activo;
	}

	public function setActivo($activo)
	{
		$this->activo = $activo;
	}

	public function getFecha_creacion()
	{
		return $this->fecha_creacion;
	}

	public function setFecha_creacion($fecha_creacion)
	{
		$this->fecha_creacion = $fecha_creacion;
	}

	public function getUsuario_creo()
	{
		return $this->usuario_creo;
	}

	public function setUsuario_creo($usuario_creo)
	{
		$this->usuario_creo = $usuario_creo;
	}

	public function getFecha_modificacion()
	{
		return $this->fecha_modificacion;
	}

	public function setFecha_modificacion($fecha_modificacion)
	{
		$this->fecha_modificacion = $fecha_modificacion;
	}

	public function getUsuario_modifico()
	{
		return $this->usuario_modifico;
	}

	public function setUsuario_modifico($usuario_modifico)
	{
		$this->usuario_modifico = $usuario_modifico;
	}

	// Consultas para Tipo_Asiganacion
	public function getAll_Tipo_Asignacion()
	{
		$stmt = $this->db->prepare("SELECT  *  
                                    FROM    Tipo_Asignacion");
		$stmt->execute();

		$servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
		return $servicios;
	}

	public function getOneBy_Tipo_Asignacion()
	{
		$id_tipo = $this->getId_tipo();

		$stmt = $this->db->prepare("SELECT  * 
                                    FROM    Tipo_Asignacion 
                                    WHERE   ID = :id");
		$stmt->bindParam(':id', $id_tipo, PDO::PARAM_INT);
		$stmt->execute();

		$servicios = $stmt->fetchObject();
		return $servicios;
	}

	// Consultas para Asignacion_Ejecutivo
	public function getAsignaciones_Ejecutivos()
	{
		$procedure = "sp_getAsignaciones_Ejecutivos";
		$ejecutivo = $this->getEjecutivo();

		if ($ejecutivo === null) {
			$stmt = $this->db->prepare("{CALL $procedure()}");
			$stmt->execute();
			$servicios = $stmt->fetchAll(PDO::FETCH_ASSOC); //todos los registros de los ejecutivos
		} else {
			$stmt = $this->db->prepare("{CALL $procedure(:ejecutivo)}");
			$stmt->bindParam(':ejecutivo', $ejecutivo, PDO::PARAM_STR);
			$stmt->execute();
			$servicios = $stmt->fetchAll(PDO::FETCH_ASSOC); //todos los regiostros del ejecutivo
		}

		return $servicios;
	}

	public function getUltimaAsignacion_Ejecutivo()
	{
		$ejecutivo = $this->getEjecutivo();

		$stmt = $this->db->prepare("SELECT	TOP 1 ID, 
											Ejecutivo, 
											ID_Tipo, 
											Fecha_Inicio, 
											Fecha_Fin, 
											Activo, 
											Fecha_Creacion, 
											Usuario_Creo
									FROM	Asignaciones_Ejecutivos
									WHERE	Ejecutivo = :ejecutivo
									AND		Activo = 1
									ORDER BY Fecha_Inicio DESC");
		$stmt->bindParam(':ejecutivo', $ejecutivo, PDO::PARAM_STR);
		$stmt->execute();

		$servicios = $stmt->fetchObject();
		return $servicios;
	}

	public function create()
	{
		$result = false;

		$ejecutivo = $this->getEjecutivo();
		$id_tipo = $this->getId_tipo();
		$fecha_inicio = $this->getFecha_inicio();
		$usuario_creo = $_SESSION['identity']->username;

		$stmt = $this->db->prepare("INSERT INTO Asignaciones_Ejecutivos (Ejecutivo, ID_Tipo, Fecha_Inicio, Usuario_Creo)	
									VALUES (:ejecutivo, :id_tipo, :fecha_inicio, :usuario_creo)");
		$stmt->bindParam(':ejecutivo', $ejecutivo, PDO::PARAM_STR);
		$stmt->bindParam(':id_tipo', $id_tipo, PDO::PARAM_INT);
		$stmt->bindParam(':fecha_inicio', $fecha_inicio, PDO::PARAM_STR);
		$stmt->bindParam(':usuario_creo', $usuario_creo, PDO::PARAM_STR);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
			$this->setId_asignacion_ejecutivo($this->db->lastInsertId());
		}
		return $result;
	}

	public function Ejecutivos_AsignacionNormal_x_Fecha($fecha)
	{
		$procedure = "sp_Ejecutivos_AsignacionNormal_x_Fecha";

		$stmt = $this->db->prepare("{CALL $procedure(:fecha)}");
		$stmt->bindParam(':fecha', $fecha, PDO::PARAM_STR);

		$stmt->execute();
		$servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);

		return $servicios;
	}

	// Consultas para Asignaciones_Clientes 
	public function getAsignaciones_Clientes()
	{
		$procedure = "sp_getAsignaciones_Clientes";
		$id_cliente = $this->getId_cliente();

		if ($id_cliente === null) {
			$stmt = $this->db->prepare("{CALL $procedure()}");
			$stmt->execute();
			$servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
		} else {
			$stmt = $this->db->prepare("{CALL $procedure(:id_cliente)}");
			$stmt->bindParam(':id_cliente', $id_cliente, PDO::PARAM_INT);
			$stmt->execute();
			$servicios = $stmt->fetchObject();
		}

		return $servicios;
	}

	public function update()
	{
		$result = false;

		$id_cliente = $this->getId_cliente();
		$id_tipo = $this->getId_tipo();
		$usuario_modifico = $_SESSION['identity']->username;

		$stmt = $this->db->prepare("UPDATE 	Asignaciones_Clientes 
										SET	ID_Tipo = :id_tipo,
											Fecha_Modificacion = GETDATE(),
											Usuario_Modifico = :usuario_modifico
									WHERE 	Cliente = :id_cliente");
		$stmt->bindParam(':id_cliente', $id_cliente, PDO::PARAM_INT);
		$stmt->bindParam(':id_tipo', $id_tipo, PDO::PARAM_INT);
		$stmt->bindParam(':usuario_modifico', $usuario_modifico, PDO::PARAM_STR);

		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
		}

		return $result;
	}

	// Consultas para saber disponoblidad de los ejecutivos segun el tipo de asignacion
	public function getLogisticaDisponibilidad_x_Asignacion($fecha)
	{
		$procedure = "sp_LogisticaDisponibilidad_x_Asignacion";
		$id_cliente = $this->getId_cliente();

		$stmt = $this->db->prepare("{CALL $procedure(:id_cliente, :fecha)}");
		$stmt->bindParam(':id_cliente', $id_cliente, PDO::PARAM_INT);
		$stmt->bindParam(':fecha', $fecha, PDO::PARAM_STR);

		$stmt->execute();
		$servicios = $stmt->fetchObject();

		return $servicios;
	}

	public function GenerarHorariosAsignacion()
	{
		$procedure = "sp_GenerarHorariosAsignacion";
		$id_tipo = $this->getId_tipo();

		$stmt = $this->db->prepare("{CALL $procedure(:id_tipo)}");
		$stmt->bindParam(':id_tipo', $id_tipo, PDO::PARAM_INT);

		$stmt->execute();
		$resultados = $stmt->fetchObject();

		$horarios = [];
    
		if ($resultados) {
			foreach ($resultados as $zona => $cadena) {
				$horarios[$zona] = $this->procesarCadenaHorarios($cadena);
			}
		}

		return $horarios;
	}

	private function procesarCadenaHorarios($cadenaHorarios)
	{
		if (empty($cadenaHorarios)) {
			return [];
		}
		// Eliminar cualquier texto 'array(' o ')' si existe
		$cadenaLimpia = preg_replace('/^array\(|\)$/i', '', $cadenaHorarios);
		// Eliminar espacios y comillas sobrantes
		$cadenaLimpia = trim($cadenaLimpia, " \t\n\r\0\x0B'");
		// Si la cadena está vacía después de limpiar
		if (empty($cadenaLimpia)) {
			return [];
		}
		// Dividir la cadena
		$elementos = explode("', '", $cadenaLimpia);
		// Procesar cada elemento
		$horarios = [];
		foreach ($elementos as $item) {
			$hora = trim($item, "' ");
			// Validar formato de hora (opcional)
			if (preg_match('/^\d{2}:\d{2}$/', $hora)) {
				$horarios[] = $hora;
			}
		}
		return $horarios;
	}


	
}

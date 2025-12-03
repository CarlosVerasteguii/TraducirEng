<?php

class Preguntas_Clientes {

    private $ID;
    private $Empresa;
    private $Cliente;
    private $Pregunta;
    private $Area;
    private $Tipo_Respuesta;
    private $Es_Principal;
    private $Es_Dinamica;
    private $Orden;
    private $Seccion_Investigacion;
    private $Seccion_Verificacion;
    private $Estatus; 
    private $Fecha_Creacion;

    private $db;

    public function __construct()
    {
        $this->db = Connection::connectSA();
    }

    public function getID(){
		return $this->ID;
	}

	public function setID($ID){
		$this->ID = $ID;
	}

	public function getEmpresa(){
		return $this->Empresa;
	}

	public function setEmpresa($Empresa){
		$this->Empresa = $Empresa;
	}

	public function getCliente(){
		return $this->Cliente;
	}

	public function setCliente($Cliente){
		$this->Cliente = $Cliente;
	}

	public function getPregunta(){
		return $this->Pregunta;
	}

	public function setPregunta($Pregunta){
		$this->Pregunta = $Pregunta;
	}

	public function getArea(){
		return $this->Area;
	}

	public function setArea($Area){
		$this->Area = $Area;
	}

	public function getTipo_Respuesta(){
		return $this->Tipo_Respuesta;
	}

	public function setTipo_Respuesta($Tipo_Respuesta){
		$this->Tipo_Respuesta = $Tipo_Respuesta;
	}

	public function getEs_Principal(){
		return $this->Es_Principal;
	}

	public function setEs_Principal($Es_Principal){
		$this->Es_Principal = $Es_Principal;
	}

	public function getEs_Dinamica(){
		return $this->Es_Dinamica;
	}

	public function setEs_Dinamica($Es_Dinamica){
		$this->Es_Dinamica = $Es_Dinamica;
	}

	public function getOrden(){
		return $this->Orden;
	}

	public function setOrden($Orden){
		$this->Orden = $Orden;
	}

	public function getSeccion_Investigacion(){
		return $this->Seccion_Investigacion;
	}

	public function setSeccion_Investigacion($Seccion_Investigacion){
		$this->Seccion_Investigacion = $Seccion_Investigacion;
	}

	public function getSeccion_Verificacion(){
		return $this->Seccion_Verificacion;
	}

	public function setSeccion_Verificacion($Seccion_Verificacion){
		$this->Seccion_Verificacion = $Seccion_Verificacion;
	}

	public function getEstatus(){
		return $this->Estatus;
	}

	public function setEstatus($Estatus){
		$this->Estatus = $Estatus;
	}

	public function getFecha_Creacion(){
		return $this->Fecha_Creacion;
	}

	public function setFecha_Creacion($Fecha_Creacion){
		$this->Fecha_Creacion = $Fecha_Creacion;
	}

	public function   getPreguntasByCliente($id_cliente)
    {
        $query = "SELECT * FROM dbo.Preguntas_Clientes WHERE Cliente = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id_cliente]);
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    public function getOpcionesByCliente($id_cliente, array $preguntas_ids = [])
    {
        $query = "	SELECT 	opcr.* 
					FROM 	dbo.Opciones_Respuesta opcr
					INNER JOIN dbo.Preguntas_Clientes PC ON PC.id=opcr.ID_Pregunta
					WHERE 	PC.Cliente = ?";

        $params = [$id_cliente];

		// Si se proporcionaron IDs de preguntas, añadir condición IN
		if (!empty($preguntas_ids)) {
			// Crear marcadores de posición para cada ID (?, ?, ?)
			$placeholders = implode(',', array_fill(0, count($preguntas_ids), '?'));
			
			$query .= " AND opcr.ID_Pregunta IN ($placeholders)";
			
			// Añadir los IDs al array de parámetros
			$params = array_merge($params, $preguntas_ids);
		}

		$stmt = $this->db->prepare($query);
        $stmt->execute($params);
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    public function GetCandidateAnswers($folio)
    {

        $query = "	SELECT 	c.Candidato,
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
					FROM 	Respuestas_Candidatos c
					CROSS APPLY OPENJSON(c.Respuestas_JSON) WITH (pregunta_id int '$.pregunta_id', tipo varchar(50) '$.tipo', valor varchar(500) '$.valor') AS j
					INNER JOIN 	dbo.Preguntas_Clientes p ON j.pregunta_id = p.ID
					LEFT JOIN 	dbo.Opciones_Respuesta r ON p.ID = r.ID_Pregunta AND r.ID = TRY_CAST(j.valor AS INT)
					WHERE 	c.Candidato = ?
					ORDER BY pregunta_id ASC; ";

		$stmt = $this->db->prepare($query);
		$stmt->execute([$folio]);
		$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
		return $result;
	}

    public function saveRespuestas($candidatoId, $respuestas)
    {
        $result = false;
        // Verificar si ya existe un registro para este candidato
        $query = "SELECT COUNT(*) as count FROM Respuestas_Candidatos WHERE Candidato = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$candidatoId]);
        $conteo = $stmt->fetchObject()->count;


        if (!empty($conteo)) {
            // Actualizar registro existente
            $sql = "	UPDATE 	TOP (1) Respuestas_Candidatos 
							SET Respuestas_JSON = ?, 
								Fecha_Respuesta = GETDATE() 
                        WHERE 	Candidato = ?";
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([$respuestas, $candidatoId]);
        } else {
            // Insertar nuevo registro
            $sql = "	INSERT INTO Respuestas_Candidatos (Candidato, Respuestas_JSON, Fecha_Respuesta) 
                        VALUES (?, ?, GETDATE())";
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([$candidatoId, $respuestas]);
        }

        return $result;
    }

    public function getRespuestasbyCandidato($candidatoId)
    {
        $result = false;
        // Verificar si ya existe un registro para este candidato
        $query = "SELECT Respuestas_JSON FROM Respuestas_Candidatos WHERE Candidato = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$candidatoId]);
        $result = $stmt->fetchObject();
		if($result){
			return $result->Respuestas_JSON;
		}
	
        return null;
    }

	public function TienePreguntas($id_cliente)
	{
		$stmt = $this->db->prepare("SELECT	CASE 
												WHEN COUNT(ID) > 0 THEN 1
												ELSE 0
											END AS Existe
									FROM 	Preguntas_Clientes 
									WHERE 	Cliente = :Cliente");

		$stmt->bindParam(':Cliente', $id_cliente, PDO::PARAM_INT);
		$stmt->execute();

		$result = $stmt->fetchObject()->Existe;
		return $result;
	}





    
}
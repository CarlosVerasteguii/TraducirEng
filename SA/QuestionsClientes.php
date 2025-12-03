<?php
class QuestionsClientes
{


    private $db;


    public function __construct()
    {
        $this->db = Connection::connectSA();
    }
    public function   getPreguntasByCliente($id_cliente){
        $query = "SELECT * FROM dbo.Preguntas_Clientes WHERE Cliente= ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$id_cliente]);
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    public function getOpcionesByCliente($id_cliente){
$query = "SELECT opcr.* from dbo.Opciones_Respuesta opcr
INNER JOIN dbo.Preguntas_Clientes PC ON PC.id=opcr.ID_Pregunta
WHERE PC.Cliente=?";
    $stmt = $this->db->prepare($query);
    $stmt->execute([$id_cliente]);
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $result;
    }
public function GetCandidateAnswers($folio){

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
                $sql = "UPDATE TOP (1) Respuestas_Candidatos 
                        SET Respuestas_JSON = ?, Fecha_Respuesta = GETDATE() 
                        WHERE Candidato = ?";
                        $stmt = $this->db->prepare($sql);
                        $result = $stmt->execute([$respuestas, $candidatoId]);
    }  else {
                // Insertar nuevo registro
                $sql = "INSERT INTO Respuestas_Candidatos (Candidato, Respuestas_JSON, Fecha_Respuesta) 
                        VALUES (?, ?, GETDATE())";
                        $stmt = $this->db->prepare($sql);
                        $result = $stmt->execute([$candidatoId,$respuestas]);
            }

         return $result;
        
    }
    public function getRespuestasbyCandidato($candidatoId){
        $result = false;
        // Verificar si ya existe un registro para este candidato
        $query = "SELECT Respuestas_JSON FROM Respuestas_Candidatos WHERE Candidato = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$candidatoId]);
        $result=$stmt->fetchObject()->Respuestas_JSON;
        return $result;
    }
}

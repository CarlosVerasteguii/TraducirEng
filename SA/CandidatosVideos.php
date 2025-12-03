<?php
class CandidatosVideos {
    // Atributos privados
    private $id;
    private $candidato;
    private $url;
    private $fecha_creacion;
    private $tipo;
    private $db;
    private $respuesta;
    // Constructor con conexión a la base de datos
  
	public function __construct()
	{
		$this->db = Connection::connectSA();
	}
    // Métodos setters
    public function setCandidato($candidato) {
        $this->candidato = $candidato;
    }

    public function setUrl($url) {
        $this->url = $url;
    }

    public function setFechaCreacion($fecha) {
        $this->fecha_creacion = $fecha;
    }

    // Métodos getters
    public function getId() {
        return $this->id;
    }
	
	public function setId($id) {
        $this->id = $id;
    }

    public function getCandidato() {
        return $this->candidato;
    }

    public function getUrl() {
        return $this->url;
    }

    public function getFechaCreacion() {
        return $this->fecha_creacion;
    }


    public function setTipo($tipo) {
        $this->tipo = $tipo;
    }

    public function getTipo() {
        return $this->tipo;
    }
    	public function getRespuesta(){
		return $this->respuesta;
	}

	public function setRespuesta($respuesta){
		$this->respuesta = $respuesta;
	}

    // Insertar nuevo registro
    public function insert() {

	    $candidato = $this->getCandidato();
		$url = $this->getUrl();
        $fecha = $this->getFechaCreacion();
		$tipo = $this->getTipo();
		$respuesta = $this->getRespuesta();


        $sql = "INSERT INTO rh_candidatos_videos (candidato, url, fecha_creacion,tipo,respuesta) VALUES (:candidato, :url, :fecha,:tipo,:respuesta)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':candidato', $candidato);
        $stmt->bindParam(':url', $url);
        $stmt->bindParam(':fecha', $fecha);
        $stmt->bindParam(':tipo', $tipo);
        $stmt->bindParam(':respuesta', $respuesta);

        return $stmt->execute();
    }

    // Actualizar registro por candidato
    public function update() {

        $candidato = $this->getCandidato();
		$url = $this->getUrl();
        $fecha = $this->getFechaCreacion();
		$tipo = $this->getTipo();
		$respuesta = $this->getRespuesta();


        $sql = "UPDATE rh_candidatos_videos SET url = :url, fecha_creacion = :fecha,respuesta:respuesta WHERE candidato = :candidato";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':url', $this->url);
        $stmt->bindParam(':fecha', $this->fecha_creacion);
        $stmt->bindParam(':candidato', $this->candidato);
        $stmt->bindParam(':respuesta', $respuesta);

        return $stmt->execute();
    }
	
	// Actualizar respuesta de video del candidato
    public function updateRespuesta() {

        $candidato = $this->getCandidato();
		$url = $this->getUrl();
        $fecha = $this->getFechaCreacion();
		$tipo = $this->getTipo();
		$respuesta = $this->getRespuesta();


        $sql = "UPDATE rh_candidatos_videos SET fecha_creacion = :fecha, respuesta = :respuesta WHERE candidato = :candidato AND tipo = :tipo AND [url] = :url";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':url', $url);
        $stmt->bindParam(':fecha', $fecha);
        $stmt->bindParam(':candidato', $candidato);
        $stmt->bindParam(':respuesta', $respuesta);
        $stmt->bindParam(':tipo', $tipo);

        return $stmt->execute();
    }

    // (Opcional) Obtener un registro por candidato
    public function getOne($candidato) {
        $candidato = $this->getCandidato();
        $sql = "SELECT * FROM rh_candidatos_videos WHERE candidato = :candidato";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':candidato', $candidato);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
	
	public function getOneByTipo(){
        $candidato = $this->getCandidato();
        $tipo = $this->getTipo();
        $url = $this->getUrl();

        $sql = "SELECT TOP(1) * FROM rh_candidatos_videos WHERE candidato=:candidato AND tipo=:tipo AND [url]=:enlace ORDER BY id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':candidato', $candidato);
        $stmt->bindParam(':tipo', $tipo);
        $stmt->bindParam(':enlace', $url);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllPorTipo() {
        $candidato = $this->getCandidato();
        $tipo = $this->getTipo();

        $stmt = $this->db->prepare("WITH VideosUnicos AS (
                                        SELECT	*,
                                                ROW_NUMBER() OVER (PARTITION BY [url] ORDER BY fecha_creacion DESC) AS rn
                                        FROM	rh_candidatos_videos
                                        WHERE	candidato = :candidato
                                        AND		tipo = :tipo
                                    )
                                    SELECT	id, candidato, [url], tipo, respuesta
                                    FROM	VideosUnicos
                                    WHERE	rn = 1");
                                    
        $stmt->bindParam(':candidato', $candidato, PDO::PARAM_INT);
        $stmt->bindParam(':tipo', $tipo, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
	
	public function deleteVideo(){
        $id = $this->getId();
        
        $stmt = $this->db->prepare("DELETE TOP (1) FROM rh_candidatos_videos WHERE id=:id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $flag=$stmt->execute();
		if ($flag) {
            $result = true;
        }
        return $result;
    }

}
?>

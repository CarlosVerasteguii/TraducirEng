<?php

class DocumentosSA
{

    private $id;
    private $candidato;
    private $documento;
    private $url;
    private $filepath;

    protected $db;
    protected $table = 'servicio_apoyo_documentos';

    public function __construct()
    {
        $this->db = Connection::conectAlmacenamiento();
    }

    public function getId()
    {
        return $this->id;
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    public function getCandidato()
    {
        return $this->candidato;
    }

    public function setCandidato($candidato)
    {
        $this->candidato = $candidato;
    }

    public function getDocumento()
    {
        return $this->documento;
    }
	
	public function setDocumento($documento){
		$this->documento = $documento;
	}

    public function getFilepath()
    {
        return $this->filepath;
    }

    public function setFilepath($filepath)
    {
        $this->filepath = $filepath;
    }

    public function getUrl()
    {
        return $this->url;
    }

    public function setUrl($url)
    {
        $this->url = $url;
    }

    public function getWasabi(string $filepath)
    {
        $wasabi = new Wasabi('servicio-apoyo-documents');
        $wasabi->setFile_wasabi($filepath);
        $response = $wasabi->getFileUrl();
        return $response["url"];
    }

    public function deleteUbicacionFromWasabi(string $filepath)
    {
        $wasabi = new Wasabi('servicio-apoyo-documents');
        $wasabi->setFile_wasabi($filepath);
        $response = $wasabi->deleteFile();
        return $response["status"] == 1 ? true : false;
    }

    public function create()
    {
        $result = false;
        $Candidato = $this->getCandidato();
        $Documento = $this->getDocumento();
        $Url_wasabi = $this->getUrl();
        $Filepath = $this->getFilepath();

        $stmt = $this->db->prepare("INSERT INTO {$this->table} (candidato, documento, [url], filepath) 
                                    VALUES (:Candidato, :Documento, :Url_wasabi, :Filepath)");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Documento", $Documento, PDO::PARAM_STR);
        $stmt->bindParam(":Url_wasabi", $Url_wasabi, PDO::PARAM_STR);
        $stmt->bindParam(":Filepath", $Filepath, PDO::PARAM_STR);

        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
        }

        return $result;
    }

    public function getArchivoByCandidatoDocumento()
    {
        $Candidato = $this->getCandidato();
        $Documento = $this->getDocumento();

        $stmt = $this->db->prepare("SELECT  id, candidato,
                                            documento,
                                            [url],
                                            filepath, 
                                            fecha_creacion,
                                            '' AS   Archivo
                                    FROM    {$this->table} 
                                    WHERE   candidato = :Candidato 
                                    AND     documento = :Documento");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Documento", $Documento, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetch(PDO::FETCH_OBJ);

        if ($fetch) {
            $fetch->Archivo = $this->getWasabi($fetch->filepath);
        } else
            $fetch = false;

        return $fetch;
    }


}

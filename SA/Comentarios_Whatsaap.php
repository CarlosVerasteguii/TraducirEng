<?php

class ComentariosWhatsaaap
{


    private $Id;
    private $telefono;
	private $candidato;
    private $comentario;
    private $created_at;
    private $db;


    public function __construct()
    {
        $this->db = Connection::connectSA();
    }

    public function getId()
    {
        return $this->Id;
    }
    public function setId($Id)
    {
        $this->Id = $Id;
    }

    public function setTelefono($telefono)
    {
        $this->telefono = $telefono;
    }

    public function getTelefono()
    {
        return $this->telefono;
    }


    public function getComentario()
    {
        return $this->comentario;
    }
    public function setComentario($comentario)
    {
        $this->comentario = $comentario;
    }


    public function getCreated_at()
    {
        return $this->created_at;
    }
    public function setCreated_at($created_at)
    {
        $this->created_at = $created_at;
    }

	 public function getCandidato()
    {
        return $this->candidato;
    }
    public function setCandidato($candidato)
    {
        $this->candidato = $candidato;
    }

	
	    public function getOneByTelefono()
    {

        $telefono = $this->getTelefono();

        $stmt = $this->db->prepare("SELECT * FROM comentarios_whatsaap WHERE REPLACE(telefono, ' ', '') = :telefono ");

        $stmt->bindParam(":telefono", $telefono, PDO::PARAM_INT);

        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch;
    }

	

    public function getOne()
    {

        $candidato = $this->getCandidato();

        $stmt = $this->db->prepare("SELECT * FROM comentarios_whatsaap WHERE id=:id ");

        $stmt->bindParam(":candidato", $candidato, PDO::PARAM_INT);

        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch;
    }


    public function save()
    {

      
        $telefono = $this->getTelefono();
        $comentario = $this->getComentario();
		$candidato = $this->getCandidato();

        $stmt = $this->db->prepare("INSERT INTO comentarios_whatsaap (candidato,telefono,comentario,created_at) VALUES (:candidato,:telefono,  :comentario, GETDATE())");
        $stmt->bindParam(":telefono", $telefono, PDO::PARAM_INT);
        $stmt->bindParam(":comentario", $comentario, PDO::PARAM_INT);
		 $stmt->bindParam(":candidato", $candidato, PDO::PARAM_INT);

        $flag = $stmt->execute();
        $result = false;
        if ($flag) {
            $result = true;
            $this->setID($this->db->lastInsertId());
        }
        return $result;
    }
}

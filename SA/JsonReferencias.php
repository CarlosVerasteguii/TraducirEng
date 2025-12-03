<?php

class JsonReferencias
{
    private $id;
    private $json;
    private $created_at;
    private $db;
    private $telefono;



    public function __construct()
    {
        $this->db = Connection::connectSA();
    }

    public function getId()
    {
        return $this->id;
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    public function getJson()
    {
        return $this->json;
    }

    public function setJson($json)
    {
        $this->json = $json;
    }

    public function getCreated_at()
    {
        return $this->created_at;
    }

    public function setCreated_at($created_at)
    {
        $this->created_at = $created_at;
    }
	   public function getTelefono()
    {
        return $this->telefono;
    }

    public function setTelefono($telefono)
    {
        $this->telefono = $telefono;
    }



    public function saveJson()
    {

        $result = false;

        $json = $this->getJson();
        $telefono = $this->getTelefono();


        $stmt = $this->db->prepare("INSERT INTO json_referencias (json,created_at,telefono) values(:json,GETDATE(),:telefono)  ");

        $stmt->bindParam(":json", $json, PDO::PARAM_STR);
		$stmt->bindParam(":telefono", $telefono, PDO::PARAM_STR);

   


        $flag = $stmt->execute();
        if ($flag) {
            $this->setId($this->db->lastInsertId());
        }
        return $result;
    }
}
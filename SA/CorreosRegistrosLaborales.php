<?php

class CorreosRegistrosLaborales
{

    private $ID;
    private $Candidato;
    private $Renglon;
    private $Asunto;
    private $Correos;
    private $Area;
    private $Toque;
    private $Empresa;
    private $Enviado_Por;
    private $Fecha_Envio;

    private $db;

    public function __construct()
    {
        $this->db = Connection::connectLogs();
    }

    public function getID()
    {
        return $this->ID;
    }

    public function setID($ID)
    {
        $this->ID = $ID;
    }

    public function getCandidato()
    {
        return $this->Candidato;
    }

    public function setCandidato($Candidato)
    {
        $this->Candidato = $Candidato;
    }

    public function getRenglon()
    {
        return $this->Renglon;
    }

    public function setRenglon($Renglon)
    {
        $this->Renglon = $Renglon;
    }

    public function getAsunto()
    {
        return $this->Asunto;
    }

    public function setAsunto($Asunto)
    {
        $this->Asunto = $Asunto;
    }

    public function getCorreos()
    {
        return $this->Correos;
    }

    public function setCorreos($Correos)
    {
        $this->Correos = $Correos;
    }

    public function getArea()
    {
        return $this->Area;
    }

    public function setArea($Area)
    {
        $this->Area = $Area;
    }

    public function getToque()
    {
        return $this->Toque;
    }

    public function setToque($Toque)
    {
        $this->Toque = $Toque;
    }

    public function getEmpresa()
    {
        return $this->Empresa;
    }

    public function setEmpresa($Empresa)
    {
        $this->Empresa = $Empresa;
    }

    public function getEnviado_Por()
    {
        return $this->Enviado_Por;
    }

    public function setEnviado_Por($Enviado_Por)
    {
        $this->Enviado_Por = $Enviado_Por;
    }

    public function getFecha_Envio()
    {
        return $this->Fecha_Envio;
    }

    public function setFecha_Envio($Fecha_Envio)
    {
        $this->Fecha_Envio = $Fecha_Envio;
    }

    public function save()
    {
        $result = false;

        $Candidato = $this->getCandidato();
        $Renglon = $this->getRenglon();
        $Asunto = $this->getAsunto();
        $Correos = $this->getCorreos();
        $Area = $this->getArea();
        $Toque = $this->getToque();
        $Empresa = $this->getEmpresa();
        $Enviado_Por = $this->getEnviado_Por();

        $stmt = $this->db->prepare("INSERT INTO registros_Correos_ReferenciasLaborales (Candidato, Renglon, Asunto, Correos, Area, Toque, Empresa, Enviado_Por) 
                                    VALUES (:Candidato, :Renglon, :Asunto, :Correos, :Area, :Toque, :Empresa, :Enviado_Por)");

        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Renglon", $Renglon, PDO::PARAM_INT);
        $stmt->bindParam(":Asunto", $Asunto, PDO::PARAM_STR);
        $stmt->bindParam(":Correos", $Correos, PDO::PARAM_STR);
        $stmt->bindParam(":Area", $Area, PDO::PARAM_STR);
        $stmt->bindParam(":Toque", $Toque, PDO::PARAM_STR);
        $stmt->bindParam(":Empresa", $Empresa, PDO::PARAM_STR);
        $stmt->bindParam(":Enviado_Por", $Enviado_Por, PDO::PARAM_STR);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }

        return $result;
    }

    public function getCorreos_x_Toque()
    {
        $Candidato = $this->getCandidato();
        $Renglon = $this->getRenglon();
        $toque = $this->getToque();
        $Area = $this->getArea();

        $stmt = $this->db->prepare("SELECT  * 
                                    FROM    registros_Correos_ReferenciasLaborales 
                                    WHERE   Candidato = :Candidato
                                    AND     Renglon = :Renglon
                                    AND     Toque = :toque
                                    AND     Area = :Area;");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Renglon", $Renglon, PDO::PARAM_INT);
        $stmt->bindParam(":toque", $toque, PDO::PARAM_INT);
        $stmt->bindParam(":Area", $Area, PDO::PARAM_STR);

        $stmt->execute();

        $response = $stmt->fetchObject();
        return $response;
    }

	  public function getCorreos_Enviados_ReferenciaLaborales()
    {
        $Candidato = $this->getCandidato();

        $procedure = 'sp_Correos_Enviados_ReferenciaLaborales';

        $stmt = $this->db->prepare("{CALL $procedure(:Candidato)}");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);

        $stmt->execute();
        $response = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $response;
    }
	
	
	
    public function getRenglonToquesPorCandidato()
    {
        $Candidato = $this->getCandidato();
        $Renglon = $this->getRenglon();
        $toque = $this->getToque();
        $Area = $this->getArea();

        $stmt = $this->db->prepare("SELECT Candidato, Renglon 
									FROM registros_Correos_ReferenciasLaborales 
									WHERE  Candidato = :Candidato
									GROUP BY Candidato,Renglon");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->execute();

        $response = $stmt->fetchAll();
        return $response;
    }

    
}

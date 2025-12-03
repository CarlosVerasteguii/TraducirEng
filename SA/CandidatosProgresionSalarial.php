<?php

class CandidatosProgresionSalarial
{
    private $Candidato;
    private $Renglon;
    private $Anio;
    private $Porcentaje;
    private $Salario;
    private $Empresa;
    private $db;

    public function __construct() {
        $this->db = Connection::connectSA();
    }

    // Métodos getter y setter para Candidato
    public function getCandidato()
    {
        return $this->Candidato;
    }

    public function setCandidato($Candidato)
    {
        $this->Candidato = $Candidato;
    }

    // Métodos getter y setter para Renglon
    public function getRenglon()
    {
        return $this->Renglon;
    }

    public function setRenglon($Renglon)
    {
        $this->Renglon = $Renglon;
    }

    // Métodos getter y setter para Anio
    public function getAnio()
    {
        return $this->Anio;
    }

    public function setAnio($Anio)
    {
        $this->Anio = $Anio;
    }

    // Métodos getter y setter para Porcentaje
    public function getPorcentaje()
    {
        return $this->Porcentaje;
    }

    public function setPorcentaje($Porcentaje)
    {
        $this->Porcentaje = $Porcentaje;
    }

    // Métodos getter y setter para Salario
    public function getSalario()
    {
        return $this->Salario;
    }

    public function setSalario($Salario)
    {
        $this->Salario = $Salario;
    }

    // Métodos getter y setter para Empresa
    public function getEmpresa()
    {
        return $this->Empresa;
    }

    public function setEmpresa($Empresa)
    {
        $this->Empresa = $Empresa;
    }

    public function create()
    {
        $result = false;

        $Renglon = $this->getRenglonMax() + 1;
        $Candidato = $this->getCandidato();
        $Anio = $this->getAnio();
        $Porcentaje = $this->getPorcentaje();
        $Salario = $this->getSalario();
        $Empresa = $this->getEmpresa();

        $stmt = $this->db->prepare("INSERT INTO root.rh_Candidatos_Progresion_Salarial (Candidato, Renglon, Anio, Porcentaje, Salario, Empresa) VALUES (:Candidato, :Renglon, :Anio, :Porcentaje, :Salario, :Empresa)");

        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":Renglon", $Renglon, PDO::PARAM_INT);
        $stmt->bindParam(":Anio", $Anio, PDO::PARAM_STR);
        $stmt->bindParam(":Porcentaje", $Porcentaje, PDO::PARAM_STR);
        $stmt->bindParam(":Salario", $Salario, PDO::PARAM_STR);
        $stmt->bindParam(":Empresa", $Empresa, PDO::PARAM_STR);
        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
            $this->setRenglon($Renglon);
        }
        return $result;
    }

    public function getRenglonMax()
    {
        $Candidato = $this->getCandidato();
        $stmt = $this->db->prepare(
            "SELECT ISNULL(MAX(Renglon), 0) AS Renglon FROM root.rh_Candidatos_Progresion_Salarial WHERE Candidato=:Candidato"
        );
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->Renglon;
    }
	
	public function getAll()
    {
        $Candidato = $this->getCandidato();
        $stmt = $this->db->prepare("SELECT * FROM root.rh_Candidatos_Progresion_Salarial WHERE Candidato=:Candidato");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
	}
	
	public function deleteAll()
    {
		$Candidato = $this->getCandidato();
		$stmt = $this->db->prepare("DELETE  from root.rh_Candidatos_Progresion_Salarial WHERE Candidato=:Candidato");
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$result =$stmt->execute();
		return $result;
    }
	
	public function duplicate($duplicado){
		$result = false;

		$Candidato = $this->getCandidato();
		$Folio = $duplicado;

        $stmt = $this->db->prepare("INSERT  INTO root.rh_Candidatos_Progresion_Salarial(Candidato, Renglon, Anio, Porcentaje, Salario, Empresa)
                                    SELECT  :Candidato, Renglon, Anio, Porcentaje, Salario, Empresa
                                    FROM    root.rh_Candidatos_Progresion_Salarial 
                                    WHERE   Candidato = :Folio");
		
		$stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
		$stmt->bindParam(":Folio", $Folio, PDO::PARAM_INT);

        $flag = $stmt->execute();
		
        if ($flag) {
            $result = true;
        }
        return $result;
    }
	
	 public function deleteRenglon()
    {
        $Candidato = $this->getCandidato();
        $renglon = $this->getRenglon();


        $stmt = $this->db->prepare("DELETE top(1) from root.rh_Candidatos_Progresion_Salarial WHERE Candidato=:Candidato and Renglon=:renglon");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":renglon", $renglon, PDO::PARAM_INT);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        } else {
            $result = false;
        }
        return $result;
    }
	
}

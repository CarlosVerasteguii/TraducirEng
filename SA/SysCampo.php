<?php

class SysCampo
{
    private $Campo;
    private $Descripcion;
    private $Tabla;
    private $Usuario;
    private $Activo;
    private $Pais;

    private $db;


    public function __construct()
    {
        $this->db = Connection::connectSA();
    }

    public function getCampo()
    {
        return $this->Campo;
    }

    public function setCampo($Campo)
    {
        $this->Campo = $Campo;
    }

    public function getDescripcion()
    {
        return $this->Descripcion;
    }

    public function setDescripcion($Descripcion)
    {
        $this->Descripcion = $Descripcion;
    }

    public function getTabla()
    {
        return $this->Tabla;
    }

    public function setTabla($Tabla)
    {
        $this->Tabla = $Tabla;
    }

    public function getUsuario()
    {
        return $this->Usuario;
    }

    public function setUsuario($Usuario)
    {
        $this->Usuario = $Usuario;
    }

    public function getActivo()
    {
        return $this->Activo;
    }

    public function setActivo($Activo)
    {
        $this->Activo = $Activo;
    }


    public function getPais()
    {
        return $this->Pais;
    }

    public function setPais($Pais)
    {
        $this->Pais = $Pais;
    }



    public function getCamposByTabla()
    {
        $Tabla = $this->getTabla();
        $stmt = $this->db->prepare("SELECT * FROM sys_Campos WHERE Tabla=:Tabla AND Campo not in (298,310,328,299,300,324) ORDER BY Campo");
        $stmt->bindParam(":Tabla", $Tabla, PDO::PARAM_INT);
        $stmt->execute();
        $campos = $stmt->fetchAll();
        return $campos;
    }

	    public function getCamposByUbicacion()
    {
        $Tabla = $this->getTabla();
        $stmt = $this->db->prepare("SELECT * FROM sys_Campos WHERE Tabla=:Tabla AND Campo in (160,161,162,337) ORDER BY Campo");
        $stmt->bindParam(":Tabla", $Tabla, PDO::PARAM_INT);
        $stmt->execute();
        $campos = $stmt->fetchAll();
        return $campos;
    }

	
    public function getEstadosPorPais()
    {
        $Pais = $this->getPais();
        $stmt = $this->db->prepare("SELECT * FROM General_Estados WHERE Modo=:Pais ORDER BY Descripcion");
        $stmt->bindParam(":Pais", $Pais, PDO::PARAM_INT);
        $stmt->execute();
        $estados = $stmt->fetchAll();
        return $estados;
    }

    public function getEstados(){
        $stmt = $this->db->prepare("SELECT * FROM General_Estados WHERE Modo=1  ORDER BY Descripcion");
        $stmt->execute();
        $estados = $stmt->fetchAll();
        return $estados;
    }
	
	 public function getEstadosPorDescripcion(){
        $Descripcion = $this->getDescripcion();
        $stmt = $this->db->prepare("SELECT * FROM General_Estados WHERE Descripcion=:Descripcion ");
        $stmt->bindParam(":Descripcion", $Descripcion, PDO::PARAM_INT);

        $stmt->execute();
        $estados = $stmt->fetchObject();
        return $estados;
    }
	
    //++
public function getDocumentoSeleccionado(){
    $Campo = $this->getCampo();
    $stmt = $this->db->prepare("SELECT Descripcion FROM sys_Campos WHERE Campo = :Campo");
    $stmt->bindParam(":Campo", $Campo, PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_OBJ);
    return $result->Descripcion;
}
//++
}

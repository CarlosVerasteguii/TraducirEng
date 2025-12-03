<?php

class ContactoFacturacionEmpresa
{

    private $Id;
    private $Id_Empresa;
    private $Nombre;
    private $Correo;
	private $created_by;
	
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

    public function getId_Empresa()
    {
        return $this->Id_Empresa;
    }

    public function setId_Empresa($Id_Empresa)
    {
        $this->Id_Empresa = $Id_Empresa;
    }

    public function getNombre()
    {
        return $this->Nombre;
    }

    public function setNombre($Nombre)
    {
        $this->Nombre = $Nombre;
    }

    public function getCorreo()
    {
        return $this->Correo;
    }

    public function setCorreo($Correo)
    {
        $this->Correo = $Correo;
    }

    public function getCreated_by()
    {
        return $this->created_by;
    }

    public function setCreated_by($created_by)
    {
        $this->created_by = $created_by;
    }

	public function create()
	{
		$result = false;

		$Id_Empresa = $this->getId_Empresa();
		$Nombre = $this->getNombre();
		$Correo = $this->getCorreo();
		
		$stmt = $this->db->prepare("INSERT INTO rh_Ventas_Alta_Contactos_Facturacion (Id_Empresa, Nombre, Correo, created_by, created_at, modified_at) VALUES (:Id_Empresa, :Nombre, :Correo, :created_by, GETDATE(), GETDATE())");
        $stmt->bindParam(":Id_Empresa", $Id_Empresa, PDO::PARAM_INT);
        $stmt->bindParam(":Nombre", $Nombre, PDO::PARAM_STR);
        $stmt->bindParam(":Correo", $Correo, PDO::PARAM_STR);
        $stmt->bindParam(":created_by", $created_by, PDO::PARAM_STR);
		$flag = $stmt->execute();

		if ($flag) {
			$result = true;
			$this->setID($this->db->lastInsertId());
		}

		return $result;
	}

    public function update()
    {
        $result = false;
		
		$Id = $this->getId();
    	$Id_Empresa = $this->getId_Empresa();
		$Nombre = $this->getNombre();
		$Correo = $this->getCorreo();
		
		$sql = "UPDATE rh_Ventas_Alta_Contactos_Facturacion SET Id_Empresa=:Id_Empresa, Nombre=:Nombre, Correo=:Correo, modified_at=GETDATE() WHERE Id = :Id";
        $stmt = $this->db->prepare($sql);
    	$stmt->bindParam(":Id_Empresa", $Id_Empresa, PDO::PARAM_INT);
        $stmt->bindParam(":Nombre", $Nombre, PDO::PARAM_STR);
        $stmt->bindParam(":Correo", $Correo, PDO::PARAM_STR);
		$stmt->bindParam(":Id", $Id, PDO::PARAM_INT);
        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
        }
    
        return $result;
    }


    public function getOne()
    {
        $Id = $this->getId();
        $stmt = $this->db->prepare("SELECT * FROM rh_Ventas_Alta_Contactos_Facturacion WHERE Id=:Id");
        $stmt->bindParam(":Id", $Id, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch;
    }

    public function getContactosPorEmpresa()
    {
        $Id_Empresa = $this->getId_Empresa();
		
        $stmt = $this->db->prepare("SELECT *  FROM rh_Ventas_Alta_Contactos_Facturacion WHERE Id_Empresa=:Id_Empresa ORDER BY Nombre");
        $stmt->bindParam(":Id_Empresa", $Id_Empresa, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }
	
	public function delete()
    {
        $result = false;

        $Id = $this->getId();

        $stmt = $this->db->prepare("DELETE FROM rh_Ventas_Alta_Contactos_Facturacion WHERE Id=:Id");
        $stmt->bindParam(":Id", $Id, PDO::PARAM_INT);
        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }

}
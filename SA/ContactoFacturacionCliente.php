<?php

class ContactoFacturacionCliente {
	private $Id;
	private $Id_Empresa;
	private $Id_Cliente;
	private $Id_Contacto;
	
	private $db;

    public function __construct()
    {
        $this->db = Connection::connectSA();
    }

	public function getId(){
		return $this->Id;
	}

	public function setId($Id){
		$this->Id = $Id;
	}

	public function getId_Empresa(){
		return $this->Id_Empresa;
	}

	public function setId_Empresa($Id_Empresa){
		$this->Id_Empresa = $Id_Empresa;
	}

	public function getId_Cliente(){
		return $this->Id_Cliente;
	}

	public function setId_Cliente($Id_Cliente){
		$this->Id_Cliente = $Id_Cliente;
	}

	public function getId_Contacto(){
		return $this->Id_Contacto;
	}

	public function setId_Contacto($Id_Contacto){
		$this->Id_Contacto = $Id_Contacto;
	}
	
	public function create()
	{
		$result = false;

		$Id_Empresa = $this->getId_Empresa();
		$Id_Cliente = $this->getId_Cliente();
		$Id_Contacto = $this->getId_Contacto();
		
		$stmt = $this->db->prepare("INSERT INTO rh_Ventas_Cliente_Contactos_Facturacion (Id_Empresa, Id_Cliente, Id_Contacto) VALUES (:Id_Empresa, :Id_Cliente, :Id_Contacto)");
        $stmt->bindParam(":Id_Empresa", $Id_Empresa, PDO::PARAM_INT);
        $stmt->bindParam(":Id_Cliente", $Id_Cliente, PDO::PARAM_INT);
        $stmt->bindParam(":Id_Contacto", $Id_Contacto, PDO::PARAM_INT);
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
		$Id_Cliente = $this->getId_Cliente();
		$Id_Contacto = $this->getId_Contacto();
		
		$sql = "UPDATE rh_Ventas_Cliente_Contactos_Facturacion SET Id_Empresa=:Id_Empresa, Id_Cliente=:Id_Cliente, Id_Contacto=:Id_Contacto WHERE Id = :Id";
        $stmt = $this->db->prepare($sql);
    	$stmt->bindParam(":Id_Empresa", $Id_Empresa, PDO::PARAM_INT);
        $stmt->bindParam(":Id_Cliente", $Id_Cliente, PDO::PARAM_INT);
        $stmt->bindParam(":Id_Contacto", $Id_Contacto, PDO::PARAM_INT);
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
        $stmt = $this->db->prepare("SELECT * FROM rh_Ventas_Cliente_Contactos_Facturacion WHERE Id=:Id");
        $stmt->bindParam(":Id", $Id, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch;
    }

    public function getContactosFacturacionPorCliente()
    {
        $Id_Cliente = $this->getId_Cliente();
		
        $stmt = $this->db->prepare("SELECT cf.*, ef.Nombre, ef.Correo FROM rh_Ventas_Cliente_Contactos_Facturacion cf INNER JOIN rh_Ventas_Alta_Contactos_Facturacion ef ON cf.Id_Contacto=ef.Id WHERE Id_Cliente=:Id_Cliente ORDER BY Nombre");
        $stmt->bindParam(":Id_Cliente", $Id_Cliente, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }
	
	public function deleteContactosFacturacionPorCliente()
    {
        $result = false;

        $Id_Cliente = $this->getId_Cliente();

        $stmt = $this->db->prepare("DELETE FROM rh_Ventas_Cliente_Contactos_Facturacion WHERE Id_Cliente=:Id_Cliente");
        $stmt->bindParam(":Id_Cliente", $Id_Cliente, PDO::PARAM_INT);
        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }

    public function deletePorContactoYCliente()
    {
        $result = false;

        $Id_Contacto = $this->getId_Contacto();
		$Id_Cliente = $this->getId_Cliente();

        $stmt = $this->db->prepare("DELETE FROM rh_Ventas_Cliente_Contactos_Facturacion WHERE Id_Contacto=:Id_Contacto AND Id_Cliente=:Id_Cliente");
        $stmt->bindParam(":Id_Cliente", $Id_Cliente, PDO::PARAM_INT);
        $stmt->bindParam(":Id_Contacto", $Id_Contacto, PDO::PARAM_INT);
        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }
}
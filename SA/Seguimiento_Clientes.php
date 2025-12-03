<?php
class Seguimiento_Clientes{
    private $id;              
    private $Cliente;         
    private $Customer;         
    private $Created_at;      
    private $Fecha_ultima;    
    private $Fecha_proxima;    
    private $Objetivo;        
    private $Fase;            
    private $Created_by;     
    private $Modified_at;  
    private $Modified_by; 
	private $Comentarios;
	private $Primera_Reunion;
	private $Fecha_Primera_Reunion;
	private $Estado_Cierre;
	private $Fecha_Cierre;
    private $db;

    public function __construct()
    {
        $this->db = Connection::connectSA();
    }


    public function getId(){
		return $this->id;
	}

	public function setId($id){
		$this->id = $id;
	}

	public function getCliente(){
		return $this->Cliente;
	}

	public function setCliente($Cliente){
		$this->Cliente = $Cliente;
	}

	public function getCustomer(){
		return $this->Customer;
	}

	public function setCustomer($Customer){
		$this->Customer = $Customer;
	}

	public function getCreated_at(){
		return $this->Created_at;
	}

	public function setCreated_at($Created_at){
		$this->Created_at = $Created_at;
	}

	public function getFecha_ultima(){
		return $this->Fecha_ultima;
	}

	public function setFecha_ultima($Fecha_ultima){
		$this->Fecha_ultima = $Fecha_ultima;
	}

	public function getFecha_proxima(){
		return $this->Fecha_proxima;
	}

	public function setFecha_proxima($Fecha_proxima){
		$this->Fecha_proxima = $Fecha_proxima;
	}

	public function getObjetivo(){
		return $this->Objetivo;
	}

	public function setObjetivo($Objetivo){
		$this->Objetivo = $Objetivo;
	}

	public function getFase(){
		return $this->Fase;
	}

	public function setFase($Fase){
		$this->Fase = $Fase;
	}

	public function getCreated_by(){
		return $this->Created_by;
	}

	public function setCreated_by($Created_by){
		$this->Created_by = $Created_by;
	}

	public function getModified_at(){
		return $this->Modified_at;
	}

	public function setModified_at($Modified_at){
		$this->Modified_at = $Modified_at;
	}

	public function getModified_by(){
		return $this->Modified_by;
	}

	public function setModified_by($Modified_by){
		$this->Modified_by = $Modified_by;
	}
	public function getComentarios(){
		return $this->Comentarios;
	}

	public function setComentarios($Comentarios){
		$this->Comentarios = $Comentarios;
	}
	
	public function getPrimera_Reunion(){
		return $this->Primera_Reunion;
	}

	public function setPrimera_Reunion($Primera_Reunion){
		$this->Primera_Reunion = $Primera_Reunion;
	}

	public function getFecha_Primera_Reunion(){
		return $this->Fecha_Primera_Reunion;
	}

	public function setFecha_Primera_Reunion($Fecha_Primera_Reunion){
		$this->Fecha_Primera_Reunion = $Fecha_Primera_Reunion;
	}

	public function getEstado_Cierre(){
		return $this->Estado_Cierre;
	}

	public function setEstado_Cierre($Estado_Cierre){
		$this->Estado_Cierre = $Estado_Cierre;
	}

	public function getFecha_Cierre(){
		return $this->Fecha_Cierre;
	}

	public function setFecha_Cierre($Fecha_Cierre){
		$this->Fecha_Cierre = $Fecha_Cierre;
	}

    public function getOneCliente()
    {
        $Cliente=$this->getCliente();
        $stmt = $this->db->prepare("select top 1 * from dbo.Seguimiento_Ventas_Clientes WHERE Cliente=:Cliente ORDER BY id DESC");
        $stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);
        $stmt->execute();

        $fetch = $stmt->fetchObject();
        return $fetch;
    }
	
	public function getAllByCliente()
    {
        $Cliente=$this->getCliente();
        $stmt = $this->db->prepare("select * from dbo.Seguimiento_Ventas_Clientes WHERE Cliente=:Cliente ORDER BY id DESC");
        $stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);
        $stmt->execute();

        $fetch =  $stmt->fetchAll();

        return $fetch;
    }
	
	public function getOneByClienteId()
    {
        $id = $this->getId();
        $Cliente = $this->getCliente();

        $stmt = $this->db->prepare("SELECT 	*, 
											FORMAT(Fecha_Primera_Reunion, 'yyyy-MM-dd HH:MM') as Fecha_Primera_ReunionFormat
									FROM 	Seguimiento_Ventas_Clientes 
									WHERE 	Cliente = :Cliente 
									AND		id = :id");
        $stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();

        $fetch = $stmt->fetchObject();
        return $fetch;
    }
	
	
	public function getOneCustomer()
    {
        $Customer=$this->getCustomer();
        $stmt = $this->db->prepare("select top 1 * from dbo.Seguimiento_Ventas_Clientes WHERE Customer=:Customer ORDER BY id DESC");
        $stmt->bindParam(":Customer", $Customer, PDO::PARAM_INT);
        $stmt->execute();

        $fetch = $stmt->fetchObject();
        return $fetch;
    }
	

	public function getAllByCustomer()
    {
        $Customer=$this->getCustomer();
        $stmt = $this->db->prepare("select * from dbo.Seguimiento_Ventas_Clientes WHERE Customer=:Customer ORDER BY id DESC");
        $stmt->bindParam(":Customer", $Customer, PDO::PARAM_INT);
        $stmt->execute();

        $fetch =  $stmt->fetchAll();
        return $fetch;
    }
	
	public function getOneByCustomerId()
    {
        $id = $this->getId();
        $Customer = $this->getCustomer();
		
        $stmt = $this->db->prepare("SELECT 	* , 
											FORMAT(Fecha_Primera_Reunion, 'yyyy-MM-dd HH:MM') as Fecha_Primera_ReunionFormat
									FROM 	Seguimiento_Ventas_Clientes 
									WHERE 	Customer = :Customer 
									AND		id = :id");
        $stmt->bindParam(":Customer", $Customer, PDO::PARAM_INT);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();

        $fetch = $stmt->fetchObject();
        return $fetch;
    }

	public function createCliente(){
        $result = false;

        $Cliente = $this->getCliente();
		$Fecha_ultima = $this->getFecha_ultima();
		$Fecha_proxima = $this->getFecha_proxima();
		$Objetivo = $this->getObjetivo();
		// $Fase= $this->getFase();
		$Created_by = $this->getCreated_by();
		$Comentarios = $this->getComentarios();
		$Primera_Reunion = $this->getPrimera_Reunion();
		$Fecha_Primera_Reunion = $this->getFecha_Primera_Reunion();
		$Estado_Cierre = $this->getEstado_Cierre();
		$Fecha_Cierre = $this->getFecha_Cierre();


        $stmt = $this->db->prepare("INSERT INTO Seguimiento_Ventas_Clientes(Cliente, Fecha_ultima, Fecha_proxima, Objetivo, Created_by, Comentarios, Primera_Reunion, Fecha_Primera_Reunion, Estado_Cierre, Fecha_Cierre) 
									VALUES (:Cliente, :Fecha_ultima, :Fecha_proxima, :Objetivo, :Created_by, :Comentarios, :Primera_Reunion, :Fecha_Primera_Reunion, :Estado_Cierre, :Fecha_Cierre);");

        $stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);
        $stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);
		$stmt->bindParam(":Fecha_ultima", $Fecha_ultima, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_proxima", $Fecha_proxima, PDO::PARAM_STR);
		$stmt->bindParam(":Objetivo", $Objetivo, PDO::PARAM_STR);
		// $stmt->bindParam(":Fase", $Fase, PDO::PARAM_STR);
		$stmt->bindParam(":Created_by", $Created_by, PDO::PARAM_STR);
		$stmt->bindParam(":Comentarios", $Comentarios, PDO::PARAM_STR);
		$stmt->bindParam(":Primera_Reunion", $Primera_Reunion, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_Primera_Reunion", $Fecha_Primera_Reunion, PDO::PARAM_STR);
		$stmt->bindParam(":Estado_Cierre", $Estado_Cierre, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_Cierre", $Fecha_Cierre, PDO::PARAM_STR);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
            $lastID = $this->db->lastInsertId();
			$this->setId($lastID);
            return $lastID;
        }
        return $result;
	}
	
	public function createCustomer(){        
		$result = false;

        $Customer = $this->getCustomer();
		$Fecha_ultima = $this->getFecha_ultima();
		$Fecha_proxima = $this->getFecha_proxima();
		$Objetivo = $this->getObjetivo();
		// $Fase = $this->getFase();
		$Created_by = $this->getCreated_by();
		$Comentarios = $this->getComentarios();
		$Primera_Reunion = $this->getPrimera_Reunion();
		$Fecha_Primera_Reunion = $this->getFecha_Primera_Reunion();
		$Estado_Cierre = $this->getEstado_Cierre();
		$Fecha_Cierre = $this->getFecha_Cierre();


        $stmt = $this->db->prepare("INSERT INTO Seguimiento_Ventas_Clientes(Customer, Fecha_ultima, Fecha_proxima, Objetivo, Created_by,Comentarios, Primera_Reunion, Fecha_Primera_Reunion, Estado_Cierre, Fecha_Cierre) 
									VALUES (:Customer, :Fecha_ultima, :Fecha_proxima, :Objetivo, :Created_by, :Comentarios, :Primera_Reunion, :Fecha_Primera_Reunion, :Estado_Cierre, :Fecha_Cierre);");

        $stmt->bindParam(":Customer", $Customer, PDO::PARAM_INT);
		$stmt->bindParam(":Fecha_ultima", $Fecha_ultima, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_proxima", $Fecha_proxima, PDO::PARAM_STR);
		$stmt->bindParam(":Objetivo", $Objetivo, PDO::PARAM_STR);
		// $stmt->bindParam(":Fase", $Fase, PDO::PARAM_STR);
		$stmt->bindParam(":Created_by", $Created_by, PDO::PARAM_STR);
		$stmt->bindParam(":Comentarios", $Comentarios, PDO::PARAM_STR);
		$stmt->bindParam(":Primera_Reunion", $Primera_Reunion, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_Primera_Reunion", $Fecha_Primera_Reunion, PDO::PARAM_STR);
		$stmt->bindParam(":Estado_Cierre", $Estado_Cierre, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_Cierre", $Fecha_Cierre, PDO::PARAM_STR);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
            $lastID = $this->db->lastInsertId();
			$this->setId($lastID);
            return $lastID;
        }
        return $result;
	}
	


	public function updateCliente(){
        $result = false;

		$id = $this->getId(); 
		$Cliente = $this->getCliente();
		$Fecha_ultima = $this->getFecha_ultima();
		$Fecha_proxima = $this->getFecha_proxima();
		$Objetivo = $this->getObjetivo();
		// $Fase= $this->getFase();
		// $Modified_at= $this->getModified_at();
		$Modified_by = $this->getModified_by();
		$Comentarios = $this->getComentarios();
		$Primera_Reunion = $this->getPrimera_Reunion();
		$Fecha_Primera_Reunion = $this->getFecha_Primera_Reunion();
		$Estado_Cierre = $this->getEstado_Cierre();
		$Fecha_Cierre = $this->getFecha_Cierre();

		$stmt = $this->db->prepare("UPDATE 	Seguimiento_Ventas_Clientes 
									SET 	Fecha_ultima = :Fecha_ultima,
											Fecha_proxima = :Fecha_proxima,
											Objetivo = :Objetivo,
											--Fase = :Fase,
											Modified_at = GETDATE(),
											Modified_by = :Modified_by,
											Comentarios = :Comentarios,
											Primera_Reunion = :Primera_Reunion,
											Fecha_Primera_Reunion = :Fecha_Primera_Reunion,
											Estado_Cierre = :Estado_Cierre,
											Fecha_Cierre = :Fecha_Cierre
									WHERE 	Cliente = :Cliente
									AND		id = :id");

        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->bindParam(":Cliente", $Cliente, PDO::PARAM_INT);
		$stmt->bindParam(":Fecha_ultima", $Fecha_ultima, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_proxima", $Fecha_proxima, PDO::PARAM_STR);
		$stmt->bindParam(":Objetivo", $Objetivo, PDO::PARAM_STR);
		// $stmt->bindParam(":Fase", $Fase, PDO::PARAM_STR);
		$stmt->bindParam(":Modified_by", $Modified_by, PDO::PARAM_STR);
		$stmt->bindParam(":Comentarios", $Comentarios, PDO::PARAM_STR);
		$stmt->bindParam(":Primera_Reunion", $Primera_Reunion, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_Primera_Reunion", $Fecha_Primera_Reunion, PDO::PARAM_STR);
		$stmt->bindParam(":Estado_Cierre", $Estado_Cierre, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_Cierre", $Fecha_Cierre, PDO::PARAM_STR);

	//	$stmt->bindParam(":Modified_at", $Modified_at, PDO::PARAM_STR);
        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
        }

        return $result;
	}
	
	public function updateCustomer(){
        $result = false;

		$id = $this->getId(); 
		$Customer = $this->getCustomer();
		$Fecha_ultima = $this->getFecha_ultima();
		$Fecha_proxima = $this->getFecha_proxima();
		$Objetivo = $this->getObjetivo();
		// $Fase= $this->getFase();
		// $Modified_at= $this->getModified_at();
		$Modified_by = $this->getModified_by();
		$Comentarios = $this->getComentarios();
		$Primera_Reunion = $this->getPrimera_Reunion();
		$Fecha_Primera_Reunion = $this->getFecha_Primera_Reunion();
		$Estado_Cierre = $this->getEstado_Cierre();
		$Fecha_Cierre = $this->getFecha_Cierre();

        $stmt = $this->db->prepare("UPDATE 	Seguimiento_Ventas_Clientes 
									SET 	Fecha_ultima = :Fecha_ultima,
											Fecha_proxima = :Fecha_proxima,
											Objetivo = :Objetivo,
											--Fase = :Fase,
											Modified_at = GETDATE(),
											Modified_by = :Modified_by,
											Comentarios = :Comentarios,
											Primera_Reunion = :Primera_Reunion,
											Fecha_Primera_Reunion = :Fecha_Primera_Reunion,
											Estado_Cierre = :Estado_Cierre,
											Fecha_Cierre = :Fecha_Cierre
									WHERE 	Customer = :Customer
									AND		id = :id");

		$stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->bindParam(":Customer", $Customer, PDO::PARAM_INT);
		$stmt->bindParam(":Fecha_ultima", $Fecha_ultima, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_proxima", $Fecha_proxima, PDO::PARAM_STR);
		$stmt->bindParam(":Objetivo", $Objetivo, PDO::PARAM_STR);
		// $stmt->bindParam(":Fase", $Fase, PDO::PARAM_STR);
		$stmt->bindParam(":Modified_by", $Modified_by, PDO::PARAM_STR);
		$stmt->bindParam(":Comentarios", $Comentarios, PDO::PARAM_STR);
		$stmt->bindParam(":Primera_Reunion", $Primera_Reunion, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_Primera_Reunion", $Fecha_Primera_Reunion, PDO::PARAM_STR);
		$stmt->bindParam(":Estado_Cierre", $Estado_Cierre, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha_Cierre", $Fecha_Cierre, PDO::PARAM_STR);

		//  $stmt->bindParam(":Modified_at", $Modified_at, PDO::PARAM_STR);

        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
        }

        return $result;
	}

}
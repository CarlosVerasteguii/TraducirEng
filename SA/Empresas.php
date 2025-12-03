<?php

class Empresas
{

    private $Empresa;
    private $Nombre_Empresa;
    private $Alias;
    private $Fecha_Entrega;
    private $Nuevo_Procedimiento;
    private $Especificaciones;
    private $db;
    //===[gabo 7 agosto creado por ]===
    private $creado_por;
    //===[gabo 7 agosto creado por fin===
	 private $Eliminado_por;
    private $Fecha_eliminado;
    private $categoria;
	
    public function __construct()
    {
        $this->db = Connection::connectSA();
    }

    public function getEmpresa()
    {
        return $this->Empresa;
    }

    public function setEmpresa($Empresa)
    {
        $this->Empresa = $Empresa;
    }

    public function getNombre_Empresa()
    {
        return $this->Nombre_Empresa;
    }

    public function setNombre_Empresa($Nombre_Empresa)
    {
        $this->Nombre_Empresa = $Nombre_Empresa;
    }

    public function getAlias()
    {
        return $this->Alias;
    }

    public function setAlias($Alias)
    {
        $this->Alias = $Alias;
    }

    public function getFecha_Entrega()
    {
        return $this->Fecha_Entrega;
    }

    public function setFecha_Entrega($Fecha_Entrega)
    {
        $this->Fecha_Entrega = $Fecha_Entrega;
    }

    public function getNuevo_Procedimiento()
    {
        return $this->Nuevo_Procedimiento;
    }

    public function setNuevo_Procedimiento($Nuevo_Procedimiento)
    {
        $this->Nuevo_Procedimiento = $Nuevo_Procedimiento;
    }


    public function getEspecificaciones()
    {
        return $this->Especificaciones;
    }

    public function setEspecificaciones($Especificaciones)
    {
        $this->Especificaciones = $Especificaciones;
    }

    //===[gabo 7 agosto creado por ]===
    public function getCreado_por()
    {
        return $this->creado_por;
    }

    public function setCreado_por($creado_por)
    {
        $this->creado_por = $creado_por;
    }
    //===[gabo 7 agosto creado por fin===
	
	   public function getEliminado_por()
    {
        return $this->Eliminado_por;
    }

    public function setEliminado_por($Eliminado_por)
    {
        $this->Eliminado_por = $Eliminado_por;
    }

    public function getFecha_eliminado()
    {
        return $this->Fecha_eliminado;
    }

    public function setFecha_eliminado($Fecha_eliminado)
    {
        $this->Fecha_eliminado = $Fecha_eliminado;
    }
    
    public function getCategoria()
    {
        return $this->categoria;
    }

    public function setCategoria($categoria)
    {
        $this->categoria = $categoria;
    }


    public function getOne()
    {
        $Empresa = $this->getEmpresa();
        $stmt = $this->db->prepare(
            "SELECT * FROM rh_Ventas_Empresas WHERE Empresa=:Empresa"
        );
        $stmt->bindParam(":Empresa", $Empresa, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch;
    }

    public function getAll()
    {
        $stmt = $this->db->prepare("SELECT * FROM rh_Ventas_Empresas ORDER BY Nombre_Empresa");
        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }
	
	  public function getAllByCreate()
    {
        $creado_por= $this->getCreado_por();
        $stmt = $this->db->prepare("SELECT * FROM rh_Ventas_Empresas WHERE creado_por=:creado_por ORDER BY Nombre_Empresa");
        $stmt->bindParam(":creado_por", $creado_por, PDO::PARAM_STR);

        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }
    //===[gabo 7 agosto creado por ]===
    public function create()
    {
        $result = false;

        $Nombre_Empresa = $this->getNombre_Empresa();
        $Alias = $this->getAlias();
        $Nuevo_Procedimiento = $this->getNuevo_Procedimiento();
        $Categoria=$this->getCategoria();

        $creado_por = $this->getCreado_por();

        $stmt = $this->db->prepare("INSERT INTO rh_Ventas_Empresas(Nombre_Empresa, Alias, Fecha_Entrega, Nuevo_Procedimiento,creado_por, Categoria) VALUES (:Nombre_Empresa, :Alias, GETDATE(), :Nuevo_Procedimiento,:creado_por, :Categoria)");
        $stmt->bindParam(":Nombre_Empresa", $Nombre_Empresa, PDO::PARAM_STR);
        $stmt->bindParam(":Alias", $Alias, PDO::PARAM_STR);
        $stmt->bindParam(":Nuevo_Procedimiento", $Nuevo_Procedimiento, PDO::PARAM_INT);
        $stmt->bindParam(":creado_por", $creado_por, PDO::PARAM_STR);
        $stmt->bindParam(":Categoria", $Categoria, PDO::PARAM_STR);
        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
            $this->setEmpresa($this->db->lastInsertId());
        }
        return $result;
    }

    public function update()
    {
        $result = false;

        $Empresa = $this->getEmpresa();
        $Nombre_Empresa = $this->getNombre_Empresa();
        $Alias = $this->getAlias();
        $Nuevo_Procedimiento = $this->getNuevo_Procedimiento();
        $Especificaciones = $this->getEspecificaciones();
        $Categoria=$this->getCategoria();

        $creado_por = $this->getCreado_por();

        $stmt = $this->db->prepare("UPDATE rh_Ventas_Empresas SET Nombre_Empresa=:Nombre_Empresa, Alias=:Alias, Nuevo_Procedimiento=:Nuevo_Procedimiento, Especificaciones=:Especificaciones, creado_por=:creado_por, Categoria=:Categoria WHERE Empresa=:Empresa");
        $stmt->bindParam(":Empresa", $Empresa, PDO::PARAM_INT);
        $stmt->bindParam(":Nombre_Empresa", $Nombre_Empresa, PDO::PARAM_STR);
        $stmt->bindParam(":Alias", $Alias, PDO::PARAM_STR);
        $stmt->bindParam(":Nuevo_Procedimiento", $Nuevo_Procedimiento, PDO::PARAM_INT);
        $stmt->bindParam(":Especificaciones", $Especificaciones, PDO::PARAM_STR);
        $stmt->bindParam(":creado_por", $creado_por, PDO::PARAM_STR);
        $stmt->bindParam(":Categoria", $Categoria, PDO::PARAM_STR);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }
    //===[gabo 7 agosto creado por fin===
    public function getCentroCostosPorEmpresa()
    {
        $Empresa = $this->getEmpresa();

        $stmt = $this->db->prepare("SELECT * FROM Centro_Costos_Cliente WHERE Id_Empresa=:Id_Empresa ORDER BY Centro_Costos");
        $stmt->bindParam(":Id_Empresa", $Empresa, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }
	
	    public function saveEmpresaeliminada()
    {

        $Usuario = $this->getEliminado_por();
        $empresa = $this->getEmpresa();

        $stmt = $this->db->prepare(" INSERT INTO root.rh_Ventas_Empresas_eliminadas (Empresa, Nombre_Empresa,Alias,Fecha_Entrega,Nuevo_Procedimiento,Especificaciones,creado_por,eliminado_por,Fecha_eliminado) Select *,:Usuario,GETDATE() from rh_Ventas_Empresas where Empresa=:empresa
        ");
        $stmt->bindParam(":empresa", $empresa, PDO::PARAM_INT);
        $stmt->bindParam(":Usuario", $Usuario, PDO::PARAM_STR);
        $flag = $stmt->execute();

        return $flag;
    }

    public function eliminarEmpresa()
    {
        $empresa = $this->getEmpresa();
        $stmt = $this->db->prepare("DELETE TOP(1) rh_Ventas_Empresas where Empresa=:empresa");
        $stmt->bindParam(":empresa", $empresa, PDO::PARAM_INT);
        $flag = $stmt->execute();
        return $flag;
    }
	
		public function ServiciosClientes_x_anos()
	{

		$procedure = "sp_ServiciosClientes_x_años";
        $stmt = $this->db->prepare("{CALL $procedure}");
		$stmt->execute();

		$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

	
		return $result;
	}
	
	  public function contactosCobranza()
    {
        $stmt = $this->db->prepare("SELECT e.Nombre_Empresa AS Empresa,
	   v.Nombre_Cliente AS Cliente,
	   c.Nombre,c.Correo, 
	   isnull(c.Telefono,'') AS Telefono, 
	   case when c.enviar_facturas=1 then 'SI' else 'NO' end AS EnvioFacturas, 
	   case when c.enviar_listado=1 then 'SI' else 'NO' end EnviadoListado
	FROM rh_Ventas_Alta_Contactos_Cobranza c 
	 inner join rh_Ventas_Alta v on c.id_cliente=v.Cliente
     inner join rh_Ventas_Empresas e on e.Empresa=v.Empresa
	ORDER BY e.Nombre_Empresa,v.Nombre_Cliente ,c.Nombre,c.Correo,c.Telefono");
          
		$stmt->execute();
        $fetch = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $fetch;
    }
	 public function getEmpresaByName(){
        $Nombre_Empresa = $this->getNombre_Empresa();
        $stmt = $this->db->prepare("SELECT TOP 1 * 
FROM rh_Ventas_Empresas 
WHERE Nombre_Empresa = :Nombre_Empresa 
ORDER BY Fecha_Entrega ASC;");
        $stmt->bindParam(":Nombre_Empresa", $Nombre_Empresa, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $fetch;
    }

}

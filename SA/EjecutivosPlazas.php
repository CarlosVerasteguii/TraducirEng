<?php

class EjecutivosPlazas
{
    private $ID;
    private $ID_Cliente;
    private $ID_Empresa;
    private $ID_Ejecutivo;
    private $Fecha;

    private $db;

    public function __construct()
    {
        $this->db = Connection::connectSA();
    }

    public function getID()
    {
        return $this->ID;
    }

    public function setID($ID)
    {
        $this->ID = $ID;
    }

    public function getID_Cliente()
    {
        return $this->ID_Cliente;
    }

    public function setID_Cliente($ID_Cliente)
    {
        $this->ID_Cliente = $ID_Cliente;
    }

    public function getID_Empresa()
    {
        return $this->ID_Empresa;
    }

    public function setID_Empresa($ID_Empresa)
    {
        $this->ID_Empresa = $ID_Empresa;
    }

    public function getID_Ejecutivo()
    {
        return $this->ID_Ejecutivo;
    }

    public function setID_Ejecutivo($ID_Ejecutivo)
    {
        $this->ID_Ejecutivo = $ID_Ejecutivo;
    }

    public function getFecha()
    {
        return $this->Fecha;
    }

    public function setFecha($Fecha)
    {
        $this->Fecha = $Fecha;
    }


    public function getOne()
    {
        $ID = $this->getID();
        $stmt = $this->db->prepare("SELECT * FROM rh_Candidatos_Ejecutivos_Plazas WHERE ID=:ID");
        $stmt->bindParam(":ID", $ID, PDO::PARAM_STR);

        $stmt->execute();
        $result  = $stmt->fetchObject();


        return $result;
    }

    public function getOneByIdEjecutivo()
    {
        $ID_Ejecutivo = $this->getID();
        $stmt = $this->db->prepare("SELECT * FROM rh_Candidatos_Ejecutivos_Plazas WHERE ID_Ejecutivo=:ID_Ejecutivo");
        $stmt->bindParam(":ID_Ejecutivo", $ID_Ejecutivo, PDO::PARAM_STR);

        $stmt->execute();
        $result  = $stmt->fetchObject();


        return $result;
    }

    public function getClientesSinAsignar()
    {
        $ID_Ejecutivo = $this->getID_Ejecutivo();
        $stmt = $this->db->prepare("SELECT c.* FROM rh_Ventas_Alta c WHERE Cliente NOT IN ( SELECT p.ID_Cliente FROM rh_Candidatos_Ejecutivos_Plazas p WHERE p.ID_Ejecutivo=:ID_Ejecutivo) ORDER BY Nombre_Cliente");
        $stmt->bindParam(":ID_Ejecutivo", $ID_Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $customers = $stmt->fetchAll();
        return $customers;
    }

    public function getClientesPorEjecutivo()
    {
        $ID_Ejecutivo = $this->getID_Ejecutivo();

        $stmt = $this->db->prepare("SELECT c.*,p.ID FROM rh_Ventas_Alta c INNER JOIN rh_Candidatos_Ejecutivos_Plazas p ON c.Cliente=p.ID_Cliente WHERE p.ID_Ejecutivo=:ID_Ejecutivo ORDER BY Nombre_Cliente 
        ");
        $stmt->bindParam(":ID_Ejecutivo", $ID_Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $customers = $stmt->fetchAll();
        return $customers;
    }

    public function getEjecutivosPorCliente()
    {
        $ID_Cliente = $this->getID_Cliente();

        $stmt = $this->db->prepare("SELECT s.* FROM rh_Ventas_Alta c INNER JOIN rh_Candidatos_Ejecutivos_Plazas p ON c.Cliente=p.ID_Cliente INNER JOIN reclutamiento.dbo.users s ON p.ID_Ejecutivo=s.username WHERE c.Cliente=:Cliente AND id_user_type=13 ORDER BY s.username");
        $stmt->bindParam(":Cliente", $ID_Cliente, PDO::PARAM_INT);
        $stmt->execute();
        $ejecutivos = $stmt->fetchAll();
        return $ejecutivos;
    }

    public function getEjecutivosPorClienteLogistica()
    {
        $ID_Cliente = $this->getID_Cliente();

        $stmt = $this->db->prepare("SELECT TOP 1 s.* FROM rh_Ventas_Alta c INNER JOIN rh_Candidatos_Ejecutivos_Plazas p ON c.Cliente=p.ID_Cliente INNER JOIN reclutamiento.dbo.users s ON p.ID_Ejecutivo=s.username WHERE c.Cliente=:Cliente AND id_user_type=14 ORDER BY s.username");
        $stmt->bindParam(":Cliente", $ID_Cliente, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch;
    }
	
	public function getEjectivosDelSupervisor_x_Cliente()
    {
        $ID_Cliente = $this->getID_Cliente();

        $procedure = 'sp_EjectivosDelSupervisor_x_Cliente';

        $stmt = $this->db->prepare("{CALL $procedure(:ID_Cliente)}");
        $stmt->bindParam(":ID_Cliente", $ID_Cliente, PDO::PARAM_INT);
        $stmt->execute();
        
        $fetch = $stmt->fetchAll();
        return $fetch;
    }
	
	public function getGestorDelSupervisor_x_Cliente($fecha = null)
    {
        $ID_Cliente = $this->getID_Cliente();

        if (!$fecha) {
            // Obtener la fecha actual en formato 'YYYY-MM-DD'
            $fecha = date('Y-m-d');
        }
		
        $procedure = 'sp_GestorDelSupervisor_x_Cliente';

        $stmt = $this->db->prepare("{CALL $procedure(:ID_Cliente, :fecha)}");
        $stmt->bindParam(":ID_Cliente", $ID_Cliente, PDO::PARAM_INT);
        $stmt->bindParam(":fecha", $fecha, PDO::PARAM_STR);
        $stmt->execute();
        
        $fetch = $stmt->fetchObject();
        return $fetch;
    }

    public function create()
    {
        $result = false;

        $ID_Ejecutivo = $this->getID_Ejecutivo();
        $ID_Empresa = $this->getID_Empresa();
        $ID_Cliente = $this->getID_Cliente();

        $stmt = $this->db->prepare("INSERT INTO rh_Candidatos_Ejecutivos_Plazas(ID_Ejecutivo, ID_Empresa, ID_Cliente, Fecha) VALUES (:ID_Ejecutivo, :ID_Empresa,  :ID_Cliente, GETDATE())");
        $stmt->bindParam(":ID_Ejecutivo", $ID_Ejecutivo, PDO::PARAM_STR);
        $stmt->bindParam(":ID_Empresa", $ID_Empresa, PDO::PARAM_INT);
        $stmt->bindParam(":ID_Cliente", $ID_Cliente, PDO::PARAM_INT);

        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
        }
        return $result;
    }

    public function delete()
    {
        $result = false;
        $ID = $this->getID();
        $ID_Ejecutivo = $this->getID_Ejecutivo();

        $stmt = $this->db->prepare("DELETE FROM rh_Candidatos_Ejecutivos_Plazas WHERE ID=:ID and ID_Ejecutivo=:ID_Ejecutivo");
        $stmt->bindParam(":ID", $ID, PDO::PARAM_STR);
        $stmt->bindParam(":ID_Ejecutivo", $ID_Ejecutivo, PDO::PARAM_STR);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }

    public function deleteAll()
    {
        $result = false;
        $ID_Ejecutivo = $this->getID_Ejecutivo();

        $stmt = $this->db->prepare("DELETE FROM rh_Candidatos_Ejecutivos_Plazas WHERE ID_Ejecutivo=:ID_Ejecutivo");
        $stmt->bindParam(":ID_Ejecutivo", $ID_Ejecutivo, PDO::PARAM_STR);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }


    public function getEjecutivoPorCliente()
    {
        $ID_Cliente = $this->getID_Cliente();

        $stmt = $this->db->prepare("SELECT * FROM rh_Candidatos_Ejecutivos_Plazas WHERE ID_Cliente=:Cliente");
        $stmt->bindParam(":Cliente", $ID_Cliente, PDO::PARAM_INT);
        $stmt->execute();
        $ejecutivos = $stmt->fetchAll();
        return $ejecutivos;
    }

    public function getEmpresaSinAsignar()
    {
        $ID_Ejecutivo = $this->getID_Ejecutivo();
        $stmt = $this->db->prepare("SELECT ve.Empresa,ve.Nombre_Empresa FROM rh_Ventas_Alta c inner join rh_Ventas_Empresas  ve on c.Empresa=ve.Empresa
WHERE Cliente NOT IN ( SELECT p.ID_Cliente FROM rh_Candidatos_Ejecutivos_Plazas p WHERE p.ID_Ejecutivo=:ID_Ejecutivo)
GROUP BY ve.Empresa,ve.Nombre_Empresa
ORDER BY ve.Nombre_Empresa
        ");
        $stmt->bindParam(":ID_Ejecutivo", $ID_Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $customers = $stmt->fetchAll();
        return $customers;
    }
	
	
	
    public function getEncuestasByEjecutivo($where = ' ec.Fecha <= GETDATE()')
    {
        $ejecutivo = $this->getID_Ejecutivo();
        $stmt = $this->db->prepare("SELECT rcep.*,rva.Nombre_Cliente,rve.Nombre_Empresa,ec.*, u.first_name, u.last_name  from 
        rh_Candidatos_Ejecutivos_Plazas rcep INNER JOIN rh_Ventas_Alta rva on
        rva.Cliente=rcep.ID_Cliente  INNER JOIN  rh_Ventas_Empresas rve ON 
        rva.EMpresa= rve.Empresa   INNER JOIN Encuesta_Cliente ec
        ON ec.ID_Cliente=rcep.ID_Cliente INNER JOIN  reclutamiento.dbo.users u ON ec.Usuario=u.username WHERE u.activation=1 AND rcep.ID_Ejecutivo=:ejecutivo AND " . $where . "  order by ec.fecha DESC");
        $stmt->bindParam(":ejecutivo", $ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }



    public function getAllEncuestas($where = ' ec.Fecha <= GETDATE()')
    {
        $stmt = $this->db->prepare("SELECT rcep.*,rva.Nombre_Cliente,rve.Nombre_Empresa,ec.*, u.first_name, u.last_name  from 
        rh_Candidatos_Ejecutivos_Plazas rcep INNER JOIN rh_Ventas_Alta rva on
        rva.Cliente=rcep.ID_Cliente  INNER JOIN  rh_Ventas_Empresas rve ON 
        rva.EMpresa= rve.Empresa   INNER JOIN Encuesta_Cliente ec
        ON ec.ID_Cliente=rcep.ID_Cliente INNER JOIN  reclutamiento.dbo.users u ON ec.Usuario=u.username WHERE u.activation=1 AND " . $where . " ORDER by ec.fecha DESC ");
        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }
	
	 public function getAgendados($where = '')
    {
        $ejecutivo = $this->getID_Ejecutivo();
        $Fecha = $this->getFecha();
        $stmt = $this->db->prepare("SELECT  format(Fecha_Aplicacion,'HH:mm') as Fecha_Aplicacion   from rh_Candidatos rc where Estado=250 and Ejecutivo<>'miguelcasanova' and Gestor=:ejecutivo and convert(date,Fecha_Aplicacion) like :Fecha  $where");
        $stmt->bindParam(":Fecha", $Fecha, PDO::PARAM_STR);
        $stmt->bindParam(":ejecutivo", $ejecutivo, PDO::PARAM_STR);

        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }
		 public function getAllAgendasEnSabado()
    {
        $Fecha = $this->getFecha();
        $stmt = $this->db->prepare("SELECT  format(Fecha_Aplicacion,'HH:mm') as Fecha_Aplicacion   from rh_Candidatos rc where Estado=250
and Ejecutivo<>'miguelcasanova' and convert(date,Fecha_Aplicacion) like :Fecha ");
        $stmt->bindParam(":Fecha", $Fecha, PDO::PARAM_STR);

        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }
	
	public function getOnePorTipoEjecutivoAndCliente($tipoEjecutivo){

        $ID_Cliente = $this->getID_Cliente();
        
        $stmt = $this->db->prepare("SELECT	p.ID_Cliente, u.*
                                    FROM    rh_Candidatos_Ejecutivos_Plazas as p
                                    INNER JOIN reclutamiento.dbo.users as u on p.ID_Ejecutivo = u.username
                                    WHERE	u.id_user_type  = :tipoEjecutivo
                                    AND		p.ID_Cliente	= :ID_Cliente");
        $stmt->bindParam(":ID_Cliente", $ID_Cliente, PDO::PARAM_STR);
        $stmt->bindParam(":tipoEjecutivo", $tipoEjecutivo, PDO::PARAM_STR);

        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch;
    }

	public function deletePorTipoEjecutivoAndCliente($tipoEjecutivo){

        $result = false;
        $ID_Cliente = $this->getID_Cliente();

        $stmt = $this->db->prepare("DELETE  p
                                    FROM    rh_Candidatos_Ejecutivos_Plazas as p
                                    INNER JOIN reclutamiento.dbo.users as u on p.ID_Ejecutivo = u.username
                                    WHERE   u.id_user_type  = :tipoEjecutivo
                                    AND     p.ID_Cliente    = :ID_Cliente");
        $stmt->bindParam(":tipoEjecutivo", $tipoEjecutivo, PDO::PARAM_STR);
        $stmt->bindParam(":ID_Cliente", $ID_Cliente, PDO::PARAM_STR);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;

    }
	
	public function getEjecutivosLibres_x_Supervisor($username, $fecha, $hora)
    {

        $procedure = 'sp_EjecutivosLibres_x_Supervisor';

        $stmt = $this->db->prepare("{CALL $procedure(:username, :fecha, :hora)}");
        $stmt->bindParam(":username", $username, PDO::PARAM_INT);
        $stmt->bindParam(":fecha", $fecha, PDO::PARAM_INT);
        $stmt->bindParam(":hora", $hora, PDO::PARAM_INT);
        $stmt->execute();
        
        $fetch = $stmt->fetchAll();
        return $fetch;
    }
	
	public function getVerificarDescansoUsuario($username, $fecha)
    {

        $procedure = 'sp_VerificarDescansoUsuario';

        $stmt = $this->db->prepare("{CALL $procedure(:username, :fecha)}");
        $stmt->bindParam(":username", $username, PDO::PARAM_STR);
        $stmt->bindParam(":fecha", $fecha, PDO::PARAM_STR);
        $stmt->execute();
        
        $fetch = $stmt->fetchObject();
        return $fetch;
    }
	
	public function getSupervisorByEjecutivo($ejecutivo){
        
        $stmt = $this->db->prepare("SELECT	S.*
                                    FROM	reclutamiento.dbo.users					AS	E
                                    INNER JOIN	reclutamiento.dbo.supervisor_group	AS	SG	ON	E.id = SG.id_executive
                                    INNER JOIN	reclutamiento.dbo.users				AS	S	ON	SG.id_supervisor = S.id
                                    WHERE	E.username = :ejecutivo	");
        $stmt->bindParam(":ejecutivo", $ejecutivo, PDO::PARAM_STR);

        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch;
    }
	
		public function sp_LogisticaDisponible_x_Dia($fecha)
    {
        
		$procedure = "sp_LogisticaDisponible_x_Dia";

        $stmt = $this->db->prepare("{CALL $procedure(:fecha)}");
        $stmt->bindParam(":fecha", $fecha, PDO::PARAM_INT);
		
        $stmt->execute();
        $servicios = $stmt->fetchObject();
        return $servicios;
    }
	
		 public function getAllAgendasSMARTporDia()
    {
        $Fecha = $this->getFecha();
        $stmt = $this->db->prepare("SELECT  format(Fecha_Aplicacion,'HH:mm') as Fecha_Aplicacion   from rh_Candidatos rc where Estado=250
and Ejecutivo<>'miguelcasanova' and convert(date,Fecha_Aplicacion) like :Fecha and Servicio_Solicitado=341 ");
        $stmt->bindParam(":Fecha", $Fecha, PDO::PARAM_STR);

        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }
	
	public function sp_LogisticaTarde_Disponible_x_Dia($fecha)
    {
        
		$procedure = "sp_LogisticaTarde_Disponible_x_Dia";

        $stmt = $this->db->prepare("{CALL $procedure(:fecha)}");
        $stmt->bindParam(":fecha", $fecha, PDO::PARAM_INT);
		
        $stmt->execute();
        $servicios = $stmt->fetchObject();
        return $servicios;
    }
	
	
}

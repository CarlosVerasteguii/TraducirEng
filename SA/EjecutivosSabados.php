<?php

class EjecutivosSabados
{
    private $id;
    private $ejecutivo;
    private $disponibilidad;

	private $db;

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

    public function getEjecutivo()
    {
        return $this->ejecutivo;
    }

    public function setEjecutivo($ejecutivo)
    {
        $this->ejecutivo = $ejecutivo;
    }

    public function getDisponibilidad()
    {
        return $this->disponibilidad;
    }

    public function setDisponibilidad($disponibilidad)
    {
        $this->disponibilidad = $disponibilidad;
    }


   	public function getEjecutivosSabados()
    {
        $disponibilidad = $this->getDisponibilidad();

        $stmt = $this->db->prepare("SELECT  ejecutivo,
                                            (   select  count(*)
                                                FROM    rh_candidatos
                                                where   MONTH(Fecha_Aplicacion) = Month(:disponibilidad) 
                                                and     DAY(Fecha_Aplicacion) = DAY(:disponibilidad2)
                                                and     YEAR(Fecha_Aplicacion) = YEAR(:disponibilidad3)  
                                                and     Estado = 250
                                                and     Ejecutivo <> 'miguelcasanova' 
                                                and     gestor = es.ejecutivo ) as total_agendados
                                    from ejecutivos_sabados es  
                                    where   MONTH(disponibilidad) = Month(:disponibilidad4) 
                                    and  DAY(disponibilidad) = DAY(:disponibilidad5)
                                    and  YEAR(disponibilidad) = YEAR(:disponibilidad6)
                                    group by ejecutivo,id 
                                    order by total_agendados ");

        $stmt->bindParam(":disponibilidad", $disponibilidad, PDO::PARAM_STR);
        $stmt->bindParam(":disponibilidad2", $disponibilidad, PDO::PARAM_STR);
        $stmt->bindParam(":disponibilidad3", $disponibilidad, PDO::PARAM_STR);
        $stmt->bindParam(":disponibilidad4", $disponibilidad, PDO::PARAM_STR);
        $stmt->bindParam(":disponibilidad5", $disponibilidad, PDO::PARAM_STR);
        $stmt->bindParam(":disponibilidad6", $disponibilidad, PDO::PARAM_STR);

        $flag = $stmt->execute();
        $result = $stmt->fetchAll();
        return $result;
    }
	
	
	
    public function getAllEjecutivos()
    {
        $disponibilidad = $this->getDisponibilidad();

        $stmt = $this->db->prepare("SELECT u.*,es.ejecutivo,es.disponibilidad,es.id as id_ejecutivo  
                                    FROM  rrhhinge_Candidatos.dbo.ejecutivos_sabados es LEFT 
                                    JOIN reclutamiento.dbo.users u ON u.username=es.ejecutivo 
                                    order by disponibilidad desc");

        $flag = $stmt->execute();
        $result = $stmt->fetchAll();
        return $result;
    }


    public function deleteEjecutivoSabado()
    {
        $id_ejecutivo = $this->getEjecutivo();

        $stmt = $this->db->prepare("DELETE top(1) from ejecutivos_sabados where id=:id_ejecutivo");
        $stmt->bindParam(":id_ejecutivo", $id_ejecutivo, PDO::PARAM_STR);

        $flag = $stmt->execute();
        
        return $flag;
    }



    public function getEjecutivoByUsernameYDate()
    {
        $result = false;
        $ejecutivo = $this->getEjecutivo();
        $Fecha = $this->getDisponibilidad();

        $stmt = $this->db->prepare("SELECT 	* FROM ejecutivos_sabados 
									WHERE 	ejecutivo=:ejecutivo 
									AND 	convert(date, disponibilidad) like :Fecha");

        $stmt->bindParam(":Fecha", $Fecha, PDO::PARAM_STR);
        $stmt->bindParam(":ejecutivo", $ejecutivo, PDO::PARAM_STR);

        $stmt->execute();
        $result = $stmt->fetchObject();
        return $result;
    }

    public function saveEjecutivoSabado()
    {
        $ejecutivo = $this->getEjecutivo();
        $Fecha = $this->getDisponibilidad();
        $usuario = $_SESSION['indentity']->username;

        $stmt = $this->db->prepare("INSERT INTO ejecutivos_sabados(ejecutivo, disponibilidad, nodisponibilidad, Username_Creo) 
                                    VALUES (:ejecutivo, :Fecha, DATEADD(DAY, 2, :Fecha2), :usuario)");
        $stmt->bindParam(":Fecha", $Fecha, PDO::PARAM_STR);
		$stmt->bindParam(":Fecha2", $Fecha, PDO::PARAM_STR);
        $stmt->bindParam(":ejecutivo", $ejecutivo, PDO::PARAM_STR);
        $stmt->bindParam(":usuario", $usuario, PDO::PARAM_STR);

        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
        }
        return $result;
    }
}

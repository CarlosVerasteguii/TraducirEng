<?php

class EncuestaEjecutivos
{


    private $Id;
    private $ejecutivo;
    private $candidato;
    private $comentario;
    private $evaluacion;
    private $created_at;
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

    public function setEjecutivo($ejecutivo)
    {
        $this->ejecutivo = $ejecutivo;
    }

    public function getEjecutivo()
    {
        return $this->ejecutivo;
    }

    public function getCandidato()
    {
        return $this->candidato;
    }
    public function setCandidato($candidato)
    {
        $this->candidato = $candidato;
    }
    public function getComentario()
    {
        return $this->comentario;
    }
    public function setComentario($comentario)
    {
        $this->comentario = $comentario;
    }

    public function getEvaluacion()
    {
        return $this->evaluacion;
    }
    public function setEvaluacion($evaluacion)
    {
        $this->evaluacion = $evaluacion;
    }

    public function getCreated_at()
    {
        return $this->created_at;
    }
    public function setCreated_at($created_at)
    {
        $this->created_at = $created_at;
    }



    public function getOne()
    {

        $candidato = $this->getCandidato();

        $stmt = $this->db->prepare("SELECT * FROM encuesta_ejecutivos WHERE candidato=:candidato ");

        $stmt->bindParam(":candidato", $candidato, PDO::PARAM_INT);

        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch;
    }


    public function save()
    {

        $ejecutivo = $this->getEjecutivo();
        $candidato = $this->getCandidato();
        $comentario = $this->getComentario();
        $evaluacion = $this->getEvaluacion();

        $stmt = $this->db->prepare("INSERT INTO encuesta_ejecutivos (ejecutivo,candidato,comentario,evaluacion,created_at) VALUES (:ejecutivo, :candidato, :comentario, :evaluacion,GETDATE())");
        $stmt->bindParam(":ejecutivo", $ejecutivo, PDO::PARAM_STR);
        $stmt->bindParam(":candidato", $candidato, PDO::PARAM_INT);
        $stmt->bindParam(":comentario", $comentario, PDO::PARAM_INT);
        $stmt->bindParam(":evaluacion", $evaluacion, PDO::PARAM_STR);

        $flag = $stmt->execute();
        $result = false;
        if ($flag) {
            $result = true;
            $this->setID($this->db->lastInsertId());
        }
        return $result;
    }
	
	
	   public function update()
    {

    
        $candidato = $this->getCandidato();
        $comentario = $this->getComentario();
        $evaluacion = $this->getEvaluacion();

        $stmt = $this->db->prepare("UPDATE  TOP(1)  encuesta_ejecutivos SET comentario =:comentario ,evaluacion=:evaluacion, created_at=GETDATE() WHERE Candidato=:candidato ");
        $stmt->bindParam(":candidato", $candidato, PDO::PARAM_INT);
        $stmt->bindParam(":comentario", $comentario, PDO::PARAM_INT);
        $stmt->bindParam(":evaluacion", $evaluacion, PDO::PARAM_STR);

        $flag = $stmt->execute();
        $result = false;
        if ($flag) {
            $result = true;
        }
        return $result;
    }
	
	  public function getAllEncuestas()
    {

        // $stmt = $this->db->prepare("SELECT * FROM encuesta_ejecutivos WHERE evaluacion <> 0 order by id desc");

        $stmt = $this->db->prepare("SELECT cd.Nombres,cd.Apellido_Paterno,cd.Apellido_Materno ,ee.candidato,ee.evaluacion,ee.created_at,ee.comentario,rva.Nombre_Cliente,u.first_name,u.last_name,rve.Nombre_Empresa FROM encuesta_ejecutivos ee INNER JOIN rh_Candidatos_Datos cd ON cd.Candidato=ee.candidato INNER JOIN rh_Candidatos rc
        ON rc.Candidato=ee.candidato INNER JOIN rh_ventas_Alta rva ON rva.Cliente= rc.Cliente INNER JOIN reclutamiento.dbo.users u ON u.username=ee.ejecutivo 
        INNER JOIN rh_Ventas_Empresas rve ON rve.Empresa=rva.Empresa
        WHERE evaluacion <> 0 order by ee.id desc");


        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }

	
    public function getEjecutivos()
    {

        $stmt = $this->db->prepare("SELECT  DISTINCT(ejecutivo) from encuesta_ejecutivos ");
        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }


    public function getInfoEncuestas($where = ' ee.created_at< GETDATE() ')
    {

        // ' MONTH(ee.created_at)= MONTH(GETDATE()) '

        $stmt = $this->db->prepare("SELECT COUNT(*) as total_encuestas,SUM(evaluacion) as suma_encuestas,first_name,last_name,ejecutivo, SUM(evaluacion)/COUNT(*)  as prom  from encuesta_ejecutivos ee INNER JOIN reclutamiento.dbo.users u on u.username= ee.ejecutivo WHERE   evaluacion <> 0  AND " . $where . ' group by ejecutivo,first_name,last_name order by prom desc ');
        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }


    public function getEncuestas($where)
    {

        $stmt = $this->db->prepare("SELECT  * from encuesta_ejecutivos ee INNER JOIN reclutamiento.dbo.users u on u.username= ee.ejecutivo " . $where);
        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }


    public function getTotal_Encuestas($where = ' ee.created_at <= GETDATE()')
    {

        $stmt = $this->db->prepare("SELECT  COUNT(*) as total_encuestados, SUM(evaluacion) as total_suma_encuestas from encuesta_ejecutivos ee WHERE evaluacion <> 0  AND " . $where);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch;
    }



    public function getTotal_EncuestasByEjecutivo($where = ' ee.created_at <= GETDATE()')
    {
        $ejecutivo = $this->getEjecutivo();
        $stmt = $this->db->prepare("SELECT COUNT(*) as total_encuestados,SUM(evaluacion) as total_suma_encuestas,first_name,last_name,ejecutivo, SUM(evaluacion)/COUNT(*)  as prom  from encuesta_ejecutivos ee INNER JOIN reclutamiento.dbo.users u on u.username= ee.ejecutivo WHERE ejecutivo=:ejecutivo AND  evaluacion <> 0  AND " . $where . ' group by ejecutivo,first_name,last_name order by prom desc ');
        $stmt->bindParam(":ejecutivo", $ejecutivo, PDO::PARAM_STR);

        $stmt->execute();

        $fetch = $stmt->fetchObject();
        return $fetch;
    }




    public function getComentariosByEjecutivo($where = ' ee.created_at <= GETDATE()')
    {
        $ejecutivo = $this->getEjecutivo();
        $stmt = $this->db->prepare("SELECT  ee.candidato,comentario,evaluacion,created_at,Nombres,Apellido_Paterno,Apellido_Materno  from encuesta_ejecutivos ee INNER JOIN rh_Candidatos_Datos cd ON 
        cd.Candidato=ee.Candidato WHERE ejecutivo=:ejecutivo AND evaluacion <> 0  AND " . $where);
        $stmt->bindParam(":ejecutivo", $ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }
	
	public function Total_EncuestasByEjecutivo_MesActual()
    {
        $ejecutivo = $this->getEjecutivo();
        $stmt = $this->db->prepare("SELECT  COUNT(EE.candidato) AS Total
                                    FROM	encuesta_ejecutivos AS	EE 
                                    INNER JOIN rh_Candidatos	AS	C ON C.Candidato = EE.Candidato 
                                    WHERE	EE.ejecutivo = :ejecutivo
                                    AND		EE.evaluacion <> 0  
                                    AND		CAST(C.Fecha AS DATE) BETWEEN DATEFROMPARTS(YEAR(GETDATE()), MONTH(GETDATE()), 1) AND EOMONTH(GETDATE())");

        $stmt->bindParam(":ejecutivo", $ejecutivo, PDO::PARAM_STR);

        $stmt->execute();
        $fetch = $stmt->fetchObject()->Total;
        return $fetch;
    }
	
    public function EstadisticasByEjecutivo_MesActual()
    {
        $ejecutivo = $this->getEjecutivo();
        $stmt = $this->db->prepare("SELECT	COUNT(*) AS total_encuestados,
                                            SUM(EE.evaluacion) AS total_suma_encuestas,
                                            U.first_name,
                                            U.last_name,
                                            EE.ejecutivo, 
                                            SUM(EE.evaluacion) / COUNT(*)  AS prom  
                                    FROM	encuesta_ejecutivos			AS	EE 
                                    INNER JOIN	reclutamiento.dbo.users	AS	U	ON	U.username = EE.ejecutivo 
                                    INNER JOIN	rh_Candidatos			AS	C	ON	EE.candidato = C.Candidato
                                    WHERE	EE.ejecutivo = :ejecutivo
                                    AND		EE.evaluacion <> 0  
                                    AND		CAST(C.Fecha AS DATE) BETWEEN DATEFROMPARTS(YEAR(GETDATE()), MONTH(GETDATE()), 1) AND EOMONTH(GETDATE())
                                    GROUP BY EE.ejecutivo, U.first_name, U.last_name");

        $stmt->bindParam(":ejecutivo", $ejecutivo, PDO::PARAM_STR);

        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch;
    }
	
}

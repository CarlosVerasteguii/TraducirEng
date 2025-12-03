<?php

class EncuestaCliente {

    private $Id;
    private $Experiencia;
    private $Objetivos;
    private $Asesoria;
    private $Resolucion;
    private $Comentarios;
    private $Usuario;
    private $ID_Empresa;
    private $ID_Cliente;
    private $ID_Cliente_Reclu;
    private $Fecha;
	private $Plataforma_Comentarios;
    
    public function __construct() {
        $this->db = Connection::connectSA();
        //$this->db2 = Connection::connectSA2();
		$this->db3 = Connection::connect();
    }

    public function getId(){
        return $this->Id;
    }

    public function setId($Id){
        $this->Id = $Id;
    }

    public function getExperiencia(){
        return $this->Experiencia;
    }

    public function setExperiencia($Experiencia){
        $this->Experiencia = $Experiencia;
    }

    public function getObjetivos(){
        return $this->Objetivos;
    }

    public function setObjetivos($Objetivos){
        $this->Objetivos = $Objetivos;
    }

    public function getAsesoria(){
        return $this->Asesoria;
    }

    public function setAsesoria($Asesoria){
        $this->Asesoria = $Asesoria;
    }

    public function getResolucion(){
        return $this->Resolucion;
    }

    public function setResolucion($Resolucion){
        $this->Resolucion = $Resolucion;
    }

    public function getComentarios(){
        return $this->Comentarios;
    }

    public function setComentarios($Comentarios){
        $this->Comentarios = $Comentarios;
    }

    public function getUsuario(){
        return $this->Usuario;
    }

    public function setUsuario($Usuario){
        $this->Usuario = $Usuario;
    }

    public function getID_Empresa(){
        return $this->ID_Empresa;
    }

    public function setID_Empresa($ID_Empresa){
        $this->ID_Empresa = $ID_Empresa;
    }

    public function getID_Cliente(){
        return $this->ID_Cliente;
    }

    public function setID_Cliente($ID_Cliente){
        $this->ID_Cliente = $ID_Cliente;
    }

    public function getID_Cliente_Reclu(){
        return $this->ID_Cliente_Reclu;
    }

    public function setID_Cliente_Reclu($ID_Cliente_Reclu){
        $this->ID_Cliente_Reclu = $ID_Cliente_Reclu;
    }

    public function getFecha(){
        return $this->Fecha;
    }

    public function setFecha($Fecha){
        $this->Fecha = $Fecha;
    }

    public function getPlataforma_Comentarios(){
        return $this->Plataforma_Comentarios;
    }

    public function setPlataforma_Comentarios($Plataforma_Comentarios){
        $this->Plataforma_Comentarios = $Plataforma_Comentarios;
    }

    public function getOneSA(){
        $Usuario = $this->getUsuario();
        $ID_Cliente = $this->getID_Cliente();
        $ID_Empresa = $this->getID_Empresa();
        $Mes = $this->getFecha();
        $Anio = $this->getFecha();

        $stmt = $this->db->prepare("SELECT * FROM Encuesta_Cliente WHERE Usuario=:Usuario AND ID_Cliente=:ID_Cliente AND ID_Empresa=:ID_Empresa AND YEAR(Fecha)=YEAR(:Anio) AND MONTH(Fecha)=MONTH(:Mes)");
        $stmt->bindParam(":Usuario", $Usuario, PDO::PARAM_STR);
        $stmt->bindParam(":ID_Cliente", $ID_Cliente, PDO::PARAM_INT);
        $stmt->bindParam(":ID_Empresa", $ID_Empresa, PDO::PARAM_INT);
        $stmt->bindParam(":Mes", $Mes, PDO::PARAM_STR);
        $stmt->bindParam(":Anio", $Anio, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch;
    }

    public function getOneSAByRange(){
        $Usuario = $this->getUsuario();
        $ID_Cliente = $this->getID_Cliente();
        $ID_Empresa = $this->getID_Empresa();
        $Fecha = $this->getFecha();
        $Fecha1 = $this->getId();

        $stmt = $this->db->prepare("SELECT * FROM Encuesta_Cliente WHERE Usuario=:Usuario AND ID_Cliente=:ID_Cliente AND ID_Empresa=:ID_Empresa AND CONVERT(DATE, Fecha) BETWEEN :Fecha AND :Fecha1");
        $stmt->bindParam(":Usuario", $Usuario, PDO::PARAM_STR);
        $stmt->bindParam(":ID_Cliente", $ID_Cliente, PDO::PARAM_INT);
        $stmt->bindParam(":ID_Empresa", $ID_Empresa, PDO::PARAM_INT);
        $stmt->bindParam(":Fecha", $Fecha, PDO::PARAM_STR);
        $stmt->bindParam(":Fecha1", $Fecha1, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch;
    }

    public function getOneReclu(){
        $Usuario = $this->getUsuario();
        $ID_Cliente_Reclu = $this->getID_Cliente_Reclu();
        $Mes = $this->getFecha();
        $Anio = $this->getFecha();

        $stmt = $this->db->prepare(
            "SELECT * FROM Encuesta_Cliente WHERE Usuario=:Usuario AND ID_Cliente_Reclu=:ID_Cliente_Reclu AND YEAR(Fecha)=YEAR(:Anio) AND MONTH(Fecha)=MONTH(:Mes)");
        $stmt->bindParam(":Usuario", $Usuario, PDO::PARAM_STR);
        $stmt->bindParam(":ID_Cliente_Reclu", $ID_Cliente_Reclu, PDO::PARAM_INT);
        $stmt->bindParam(":Mes", $Mes, PDO::PARAM_STR);
        $stmt->bindParam(":Anio", $Anio, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch;
    }

    public function getOneRecluByRange(){
        $Usuario = $this->getUsuario();
        $ID_Cliente_Reclu = $this->getID_Cliente_Reclu();
        $Fecha = $this->getFecha();
        $Fecha1 = $this->getFecha();

        $stmt = $this->db->prepare(
            "SELECT * FROM Encuesta_Cliente WHERE Usuario=:Usuario AND ID_Cliente_Reclu=:ID_Cliente_Reclu AND CONVERT(DATE, Fecha) BETWEEN :Fecha AND :Fecha1");
        $stmt->bindParam(":Usuario", $Usuario, PDO::PARAM_STR);
        $stmt->bindParam(":ID_Cliente_Reclu", $ID_Cliente_Reclu, PDO::PARAM_INT);
        $stmt->bindParam(":Fecha", $Fecha, PDO::PARAM_STR);
        $stmt->bindParam(":Fecha1", $Fecha1, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch;
    }

    public function getAll(){
        $stmt = $this->db2->prepare("SELECT e.id, Experiencia, Objetivos, Asesoria, Resolucion, ROUND((CAST((Experiencia + Objetivos + Asesoria + Resolucion) AS float)/4), 2) AS Promedio, Comentarios, e.Fecha, e.Usuario, first_name, last_name, email, Nombre_Empresa, Nombre_Cliente, customer, ID_Empresa, ID_Cliente, ID_Cliente_Reclu, Plataforma_Comentarios FROM rrhhinge_Candidatos.dbo.Encuesta_Cliente e LEFT JOIN reclutamiento.dbo.users u ON e.Usuario=u.username LEFT JOIN rrhhinge_Candidatos.dbo.rh_Ventas_Empresas ve ON e.ID_Empresa=ve.Empresa LEFT JOIN rrhhinge_Candidatos.dbo.rh_Ventas_Alta va ON va.Cliente=e.ID_Cliente LEFT JOIN reclutamiento.dbo.customers c ON e.ID_Cliente_Reclu=c.id where YEAR(e.Fecha)>=2023 ORDER BY Fecha DESC");
        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }

    public function create(){
		$result = false;

		$ID_Empresa = $this->getID_Empresa();
        $ID_Cliente = $this->getID_Cliente();
        $ID_Cliente_Reclu = $this->getID_Cliente_Reclu();
        $Experiencia = $this->getExperiencia();
        $Objetivos = $this->getObjetivos();
        $Asesoria = $this->getAsesoria();
        $Resolucion = $this->getResolucion();
        $Comentarios = $this->getComentarios();
        $Usuario = $this->getUsuario();
		$Plataforma_Comentarios = $this->getPlataforma_Comentarios();
		
        $stmt = $this->db->prepare("INSERT INTO Encuesta_Cliente (Comentarios, ID_Empresa, ID_Cliente, ID_Cliente_Reclu, Experiencia, Objetivos, Asesoria, Resolucion, Fecha, Usuario, Plataforma_Comentarios) VALUES (:Comentarios, :ID_Empresa, :ID_Cliente, :ID_Cliente_Reclu, :Experiencia, :Objetivos, :Asesoria, :Resolucion, GETDATE(), :Usuario, :Plataforma_Comentarios)");
		$stmt->bindParam(":Comentarios", $Comentarios, PDO::PARAM_STR);
        $stmt->bindParam(":ID_Empresa", $ID_Empresa, PDO::PARAM_INT);
        $stmt->bindParam(":ID_Cliente", $ID_Cliente, PDO::PARAM_INT);
        $stmt->bindParam(":ID_Cliente_Reclu", $ID_Cliente_Reclu, PDO::PARAM_INT);
        $stmt->bindParam(":Usuario", $Usuario, PDO::PARAM_STR);
        $stmt->bindParam(":Experiencia", $Experiencia, PDO::PARAM_INT);
        $stmt->bindParam(":Objetivos", $Objetivos, PDO::PARAM_INT);
        $stmt->bindParam(":Asesoria", $Asesoria, PDO::PARAM_INT);
        $stmt->bindParam(":Resolucion", $Resolucion, PDO::PARAM_INT);
		$stmt->bindParam(":Plataforma_Comentarios", $Plataforma_Comentarios, PDO::PARAM_STR);

        $flag = $stmt->execute();
		
        if ($flag) {
            $result = true;
			$this->setID($this->db->lastInsertId());
        }
        return $result;
    }
	
	
	   public function getAllSA($condicion = '')
    {
        $stmt = $this->db2->prepare("SELECT e.id, Experiencia, Objetivos, Asesoria, Resolucion, ROUND((CAST((Experiencia + Objetivos + Asesoria + Resolucion) AS float)/4), 2) AS Promedio, Comentarios, e.Fecha, e.Usuario, first_name, last_name, email, Nombre_Empresa, Nombre_Cliente, customer, ID_Empresa, ID_Cliente, ID_Cliente_Reclu, Plataforma_Comentarios FROM rrhhinge_Candidatos.dbo.Encuesta_Cliente e LEFT JOIN reclutamiento.dbo.users u ON e.Usuario=u.username LEFT JOIN rrhhinge_Candidatos.dbo.rh_Ventas_Empresas ve ON e.ID_Empresa=ve.Empresa LEFT JOIN rrhhinge_Candidatos.dbo.rh_Ventas_Alta va ON va.Cliente=e.ID_Cliente LEFT JOIN reclutamiento.dbo.customers c ON e.ID_Cliente_Reclu=c.id where ID_Cliente is not null AND YEAR(e.Fecha)>=2023   " . $condicion . "  ORDER BY Fecha DESC");
        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }


    public function getAllRECLU($condicion = '')
    {
        $stmt = $this->db2->prepare("SELECT e.id, Experiencia, Objetivos, Asesoria, Resolucion, ROUND((CAST((Experiencia + Objetivos + Asesoria + Resolucion) AS float)/4), 2) AS Promedio, Comentarios, e.Fecha, e.Usuario, first_name, last_name, email, Nombre_Empresa, Nombre_Cliente, customer, ID_Empresa, ID_Cliente, ID_Cliente_Reclu, Plataforma_Comentarios FROM rrhhinge_Candidatos.dbo.Encuesta_Cliente e LEFT JOIN reclutamiento.dbo.users u ON e.Usuario=u.username LEFT JOIN rrhhinge_Candidatos.dbo.rh_Ventas_Empresas ve ON e.ID_Empresa=ve.Empresa LEFT JOIN rrhhinge_Candidatos.dbo.rh_Ventas_Alta va ON va.Cliente=e.ID_Cliente LEFT JOIN reclutamiento.dbo.customers c ON e.ID_Cliente_Reclu=c.id where ID_Cliente_Reclu is not null AND YEAR(e.Fecha)>=2023  " . $condicion . "    ORDER BY Fecha DESC");
        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }
	
	public function getAllVacancy($condicion = '')
    {
        $stmt = $this->db3->prepare("SELECT	c.customer,
                                            cc.first_name,
                                            cc.last_name,
                                            sv.comment as comentario,
                                            sv.assessment as evaluacion,
                                            sv.created_at as fecha,
                                            v.vacancy,
                                            u.first_name as first_name_recruiter,
                                            u.last_name as	last_name_recruiter
                                    FROM	Satisfaction_survey		as	sv
                                    INNER JOIN vacancies			as	v	on	sv.id_vacancy = v.id
                                    INNER JOIN customers			as	c	on	v.id_customer = c.id
                                    INNER JOIN customers_contacts	as	cc	on	v.id_customer_contact = cc.id and c.id = cc.id_customer
									INNER JOIN users				as	u	on	v.id_recruiter = u.id
                                    WHERE year(sv.created_at) >= 2023 
                                    " . $condicion . "  
                                    ORDER BY sv.created_at DESC");
        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }
    
    public function getAllTalent($condicion = '')
    {
        $stmt = $this->db3->prepare("SELECT	c.customer,
                                            u.first_name,
                                            u.last_name,
                                            sv.comment as comentario,
                                            sv.assessment as evaluacion,
                                            sv.created_at as fecha,
                                            ta.job_title
                                    FROM	Satisfaction_survey		as	sv
                                    INNER JOIN talent_attraction	as	ta	on	sv.id_atraccionTalent = ta.id
                                    INNER JOIN customers			as	c	on	ta.id_customer = c.id
                                    INNER JOIN users				as	u	on	ta.created_by = u.id
                                    WHERE year(sv.created_at) >= 2023 
                                    " . $condicion . "  
                                    ORDER BY sv.created_at DESC");
        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }
	
	
}
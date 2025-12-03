<?php

class CargaMasiva
{
    private $id;
    private $Nombres;
    private $Apellido_Paterno;
    private $Apellido_Materno;
    private $Fecha_Nacimiento;
    private $Lugar_Nacimiento;
    private $Sexo;
    private $Curp;
    private $Puesto;
    //private $Cliente;
    private $Telefono;
    private $Nombre_Cliente;
    private $CC_Cliente;
    private $Razon;
    private $Servicio_Solicitado;
    private $Nivel;
    private $Comentarios;
    private $Status;

    private $created_by;
    private $Quien_Solicita;
    private $fecha_creacion;
    private $existe;
    private $curpdetails;

    public function getId()
    {
        return $this->id;
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    public function getNombres()
    {
        return $this->Nombres;
    }

    public function setNombres($Nombres)
    {
        $this->Nombres = $Nombres;
    }

    public function getApellido_Paterno()
    {
        return $this->Apellido_Paterno;
    }

    public function setApellido_Paterno($Apellido_Paterno)
    {
        $this->Apellido_Paterno = $Apellido_Paterno;
    }

    public function getApellido_Materno()
    {
        return $this->Apellido_Materno;
    }

    public function setApellido_Materno($Apellido_Materno)
    {
        $this->Apellido_Materno = $Apellido_Materno;
    }

    public function getFecha_Nacimiento()
    {
        return $this->Fecha_Nacimiento;
    }

    public function setFecha_Nacimiento($Fecha_Nacimiento)
    {
        $this->Fecha_Nacimiento = $Fecha_Nacimiento;
    }

    public function getLugar_Nacimiento()
    {
        return $this->Lugar_Nacimiento;
    }

    public function setLugar_Nacimiento($Lugar_Nacimiento)
    {
        $this->Lugar_Nacimiento = $Lugar_Nacimiento;
    }

    public function getSexo()
    {
        return $this->Sexo;
    }

    public function setSexo($Sexo)
    {
        $this->Sexo = $Sexo;
    }

    public function getCurp()
    {
        return $this->Curp;
    }

    public function setCurp($Curp)
    {
        $this->Curp = $Curp;
    }

    public function getPuesto()
    {
        return $this->Puesto;
    }

    public function setPuesto($Puesto)
    {
        $this->Puesto = $Puesto;
    }


    public function getTelefono()
    {
        return $this->Telefono;
    }

    public function setTelefono($Telefono)
    {
        $this->Telefono = $Telefono;
    }

    public function getNombre_Cliente()
    {
        return $this->Nombre_Cliente;
    }

    public function setNombre_Cliente($Nombre_Cliente)
    {
        $this->Nombre_Cliente = $Nombre_Cliente;
    }

    public function getCC_Cliente()
    {
        return $this->CC_Cliente;
    }

    public function setCC_Cliente($CC_Cliente)
    {
        $this->CC_Cliente = $CC_Cliente;
    }

    public function getRazon()
    {
        return $this->Razon;
    }

    public function setRazon($Razon)
    {
        $this->Razon = $Razon;
    }

    public function getServicio_Solicitado()
    {
        return $this->Servicio_Solicitado;
    }

    public function setServicio_Solicitado($Servicio_Solicitado)
    {
        $this->Servicio_Solicitado = $Servicio_Solicitado;
    }

    public function getNivel()
    {
        return $this->Nivel;
    }

    public function setNivel($Nivel)
    {
        $this->Nivel = $Nivel;
    }

    public function getComentarios()
    {
        return $this->Comentarios;
    }

    public function setComentarios($Comentarios)
    {
        $this->Comentarios = $Comentarios;
    }

    public function getStatus()
    {
        return $this->Status;
    }

    public function setStatus($Status)
    {
        $this->Status = $Status;
    }

    public function getCreated_by()
    {
        return $this->created_by;
    }

    public function setCreated_by($created_by)
    {
        $this->created_by = $created_by;
    }

    public function getQuien_Solicita()
    {
        return $this->Quien_Solicita;
    }

    public function setQuien_Solicita($Quien_Solicita)
    {
        $this->Quien_Solicita = $Quien_Solicita;
    }

    public function getFecha_creacion(){
		return $this->fecha_creacion;
	}

	public function setFecha_creacion($fecha_creacion){
		$this->fecha_creacion = $fecha_creacion;
	}

	public function getExiste(){
		return $this->existe;
	}

	public function setExiste($existe){
		$this->existe = $existe;
	}


    public function getGetCurpDetails(){
		return $this->curpdetails;
	}

	public function setGetCurpDetails($curpdetails){
		$this->curpdetails = $curpdetails;
	}

    public function __construct()
    {
        $this->db = Connection::connectSA();
    }

    public function create()
    {
        $result = false;

        $Nombres = $this->getNombres();
        $Apellido_Paterno = $this->getApellido_Paterno();
        $Apellido_Materno = $this->getApellido_Materno();
        $Fecha_Nacimiento = $this->getFecha_Nacimiento();
        $Lugar_Nacimiento = $this->getLugar_Nacimiento();

        $Sexo = $this->getSexo();
        $Curp = $this->getCurp();
        $Puesto = $this->getPuesto();
        $Telefono = $this->getTelefono();
        $Nombre_Cliente = $this->getNombre_Cliente();
        $CC_Cliente = $this->getCC_Cliente();
        $Razon = $this->getRazon();
        $Servicio_Solicitado = $this->getServicio_Solicitado();
        $Nivel = $this->getNivel();
        $Comentarios = $this->getComentarios();
        $Status = $this->getStatus();
        $created_by = $this->getCreated_by();
        $Quien_Solicita = $this->getQuien_Solicita();

        $stmt = $this->db->prepare("INSERT INTO Carga_Masiva(Nombres,
                                                Apellido_Paterno,
                                                Apellido_Materno,
                                                Fecha_Nacimiento,
                                                Lugar_Nacimiento,
                                                Sexo,
                                                Curp,
                                                Puesto,
                                                Telefono,
                                                Nombre_Cliente,
                                                CC_Cliente,
                                                Razon,
                                                Servicio_Solicitado,
                                                Nivel,
                                                Comentarios,
                                                Status,
                                                created_by,
                                                Quien_Solicita,
                                                fecha_creacion)         
                                        VALUES (:Nombres,
                                                :Apellido_Paterno,
                                                :Apellido_Materno,
                                                :Fecha_Nacimiento,
                                                :Lugar_Nacimiento,
                                                :Sexo,
                                                :Curp,
                                                :Puesto,                                               :Telefono,
                                                :Nombre_Cliente,
                                                :CC_Cliente,
                                                :Razon,
                                                :Servicio_Solicitado,
                                                :Nivel,
                                                :Comentarios,
                                                :Status,
                                                :created_by,
                                                :Quien_Solicita,
                                                GETDATE() )");

        $stmt->bindParam(":Nombres", $Nombres, PDO::PARAM_INT);
        $stmt->bindParam(":Apellido_Paterno", $Apellido_Paterno, PDO::PARAM_STR);
        $stmt->bindParam(":Apellido_Materno", $Apellido_Materno, PDO::PARAM_INT);
        $stmt->bindParam(":Fecha_Nacimiento", $Fecha_Nacimiento, PDO::PARAM_STR);
        $stmt->bindParam(":Lugar_Nacimiento", $Lugar_Nacimiento, PDO::PARAM_STR);

        $stmt->bindParam(":Sexo", $Sexo, PDO::PARAM_STR);
        $stmt->bindParam(":Curp", $Curp, PDO::PARAM_STR);
        $stmt->bindParam(":Puesto", $Puesto, PDO::PARAM_INT);
        $stmt->bindParam(":Telefono", $Telefono, PDO::PARAM_INT);
        $stmt->bindParam(":Nombre_Cliente", $Nombre_Cliente, PDO::PARAM_INT);
        $stmt->bindParam(":CC_Cliente", $CC_Cliente, PDO::PARAM_INT);
        $stmt->bindParam(":Razon", $Razon, PDO::PARAM_STR);
        $stmt->bindParam(":Servicio_Solicitado", $Servicio_Solicitado, PDO::PARAM_STR);
        $stmt->bindParam(":Nivel", $Nivel, PDO::PARAM_STR);
        $stmt->bindParam(":Comentarios", $Comentarios, PDO::PARAM_INT);
        $stmt->bindParam(":Status", $Status, PDO::PARAM_INT);
        $stmt->bindParam(":created_by", $created_by, PDO::PARAM_INT);
        $stmt->bindParam(":Quien_Solicita", $Quien_Solicita, PDO::PARAM_INT);


        // ===[19 de mayo 2023 estudios fin ]===
        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }


    public function getsolicitudesPorCargar()
    {
        $stmt = $this->db->prepare("SELECT top (5)	*
		FROM	Carga_Masiva
		WHERE	existe = 0 
		AND		status = 0
		ORDER BY fecha_creacion");
        $stmt->execute();
        $solicitudes = $stmt->fetchAll();
        return $solicitudes;
    }


    public function carga_masiva()
    {
        $stmt = $this->db->prepare("SELECT top (1)	*
		FROM	carga_masiva
		WHERE	existe = 1
		AND		status = 0
		ORDER BY fecha_creacion");
        $stmt->execute();
        $solicitudes = $stmt->fetchAll();
        return $solicitudes;
    }


    public function updateExiste() {
        $id = $this->getId();
        $existe = $this->getExiste();
        $curpdetails = $this->getGetCurpDetails();


        $stmt = $this->db->prepare("UPDATE top (1) Carga_Masiva SET existe=:existe,curpdetails=:curpdetails WHERE id=:id");
        $stmt->bindParam(":curpdetails", $curpdetails, PDO::PARAM_STR);
        $stmt->bindParam(":existe", $existe, PDO::PARAM_STR);
	

        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $flag = $stmt->execute();
        
        if ($flag) {
            $result = true;
        }
        
        return $result;
    }


    public function sp_carga_masiva()
    {
        $procedure ='sp_rh_carga_masiva';

        $stmt = $this->db->prepare("{CALL $procedure }");
  
        $flag = $stmt->execute();
       
        return  $flag ;
    }

    
    public function getSolicudesCargadas()
    {
        $stmt = $this->db->prepare("SELECT top (5)	*
		FROM	carga_masiva
		WHERE	existe = 1
		AND		status = 1
		ORDER BY fecha_creacion desc");
        $stmt->execute();
        $solicitudes = $stmt->fetchAll();
        return $solicitudes;
    }


      public function updateStatus() {

        $id = $this->getId();
        $status = $this->getStatus();
	
        $stmt = $this->db->prepare("UPDATE top (1)  Carga_Masiva SET status=:status WHERE id=:id");
        $stmt->bindParam(":id", $id, PDO::PARAM_STR);
        $stmt->bindParam(":status", $status, PDO::PARAM_STR);
    
        $flag = $stmt->execute();
        
        if ($flag) {
            $result = true;
        }
        
        return $result;
    }

   
  public function getSolicudesParaWhatsaap()
    {
        $stmt = $this->db->prepare("SELECT	*
		FROM	carga_masiva
		WHERE	existe = 1
		AND		status = 2
		ORDER BY fecha_creacion desc");
        $stmt->execute();
        $solicitudes = $stmt->fetchAll();
        return $solicitudes;
    }
	
	
	  public function getSolicitudesTeletrabajo()
    {
        $stmt = $this->db->prepare(" select top(25) * from Carga_Masiva where Nombre_Cliente='RADEC - TELETRABAJO' and id_candidato<>130697  ");
        $stmt->execute();
        $solicitudes = $stmt->fetchAll();
        return $solicitudes;
    }
	
	

    
	    public function sp_Respando_Searchlook_CargaMasiva()
    {
        $procedure ='sp_Respando_Searchlook_CargaMasiva';

        $stmt = $this->db->prepare("{CALL $procedure }");
  
        $flag = $stmt->execute();
       
        return  $flag ;
    }
	
	
	  public function updateStatusParaSimularQueSeCreoelCandidato()
    {
        $stmt = $this->db->prepare(" update  carga_masiva set status=1 where existe=1 and status=0");
        $flag= $stmt->execute();
        return $flag;
    }
	


}

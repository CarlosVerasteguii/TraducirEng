<?php

class ContactosEmpresa
{

    private $ID;
    private $Empresa;
    private $Nombre_Contacto;
    private $Apellido_Contacto;
    private $Puesto;
    private $Correo;
    private $Telefono;
    private $Extension;
    private $Celular;
    private $Fecha_Cumpleaños;
    private $Usuario;
    private $Activo;
	private $tipo_usuario;
    private $Master; 
	private $Crear_usuarios;
		private $lada;

    private $db;
    private $db1;

    public function __construct()
    {
        $this->db = Connection::connectSA();
       // $this->db1 = Connection::connectSA2();
    }

    public function getID()
    {
        return $this->ID;
    }

    public function setID($ID)
    {
        $this->ID = $ID;
    }

    public function getEmpresa()
    {
        return $this->Empresa;
    }

    public function setEmpresa($Empresa)
    {
        $this->Empresa = $Empresa;
    }

    public function getNombre_Contacto()
    {
        return $this->Nombre_Contacto;
    }

    public function setNombre_Contacto($Nombre_Contacto)
    {
        $this->Nombre_Contacto = $Nombre_Contacto;
    }

    public function getApellido_Contacto()
    {
        return $this->Apellido_Contacto;
    }

    public function setApellido_Contacto($Apellido_Contacto)
    {
        $this->Apellido_Contacto = $Apellido_Contacto;
    }

    public function getPuesto()
    {
        return $this->Puesto;
    }

    public function setPuesto($Puesto)
    {
        $this->Puesto = $Puesto;
    }

    public function getCorreo()
    {
        return $this->Correo;
    }

    public function setCorreo($Correo)
    {
        $this->Correo = $Correo;
    }

    public function getTelefono()
    {
        return $this->Telefono;
    }

    public function setTelefono($Telefono)
    {
        $this->Telefono = $Telefono;
    }

    public function getExtension()
    {
        return $this->Extension;
    }

    public function setExtension($Extension)
    {
        $this->Extension = $Extension;
    }

    public function getCelular()
    {
        return $this->Celular;
    }

    public function setCelular($Celular)
    {
        $this->Celular = $Celular;
    }

    public function getFecha_Cumpleaños()
    {
        return $this->Fecha_Cumpleaños;
    }

    public function setFecha_Cumpleaños($Fecha_Cumpleaños)
    {
        $this->Fecha_Cumpleaños = $Fecha_Cumpleaños;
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
	
	 public function getTipo_usuario()
    {
        return $this->tipo_usuario;
    }

    public function setTipo_usuario($tipo_usuario)
    {
        $this->tipo_usuario = $tipo_usuario;
    }

	public function getMaster(){
		return $this->Master;
	}

	public function setMaster($Master){
		$this->Master = $Master;
	}
	
	  public function getCrear_usuarios(){
		return $this->Crear_usuarios;
	}

	public function setCrear_usuarios($Crear_usuarios){
		$this->Crear_usuarios = $Crear_usuarios;
	}

	public function getLada(){
		return $this->lada;
	}

	public function setLada($lada){
		$this->lada = $lada;
	}

public function create()
{
    $result = false;

    // Obtener los valores de las propiedades
    $Empresa = $this->getEmpresa();
    $Nombre_Contacto = $this->getNombre_Contacto();
    $Apellido_Contacto = $this->getApellido_Contacto();
    $Puesto = $this->getPuesto();
    $Correo = $this->getCorreo();
    $Telefono = $this->getTelefono();
    $Extension = $this->getExtension();
    $Lada = $this->getLada(); // Agregar el campo Lada
    $Celular = $this->getCelular();
    $Fecha_Cumpleanos = $this->getFecha_Cumpleaños();
    $Usuario = $this->getUsuario();
    $tipo_usuario = $this->getTipo_usuario();
    $Master = $this->getMaster();
    $crear_usuarios = $this->getCrear_usuarios();

    // Preparar la consulta SQL con marcadores de posición (?)
    $sql = "INSERT INTO rh_Ventas_Alta_Contactos (
                Empresa, 
                Cliente, 
                Nombre_Contacto, 
                Apellido_Contacto, 
                Puesto, 
                Correo, 
                Telefono, 
                Extension, 
                lada, 
                Celular, 
                Fecha_Cumpleaños, 
                Usuario, 
                tipo_usuario, 
                Master, 
                crear_usuarios
            ) VALUES (
                ?, 
                0, 
                ?, 
                ?, 
                ?, 
                ?, 
                ?, 
                ?, 
                ?, 
                ?, 
                ?, 
                ?, 
                ?, 
                ?, 
                ?
            )";

    // Preparar la sentencia
    $stmt = $this->db->prepare($sql);

    // Ejecutar la sentencia con un array de valores
    $flag = $stmt->execute([
        $Empresa,
        $Nombre_Contacto,
        $Apellido_Contacto,
        $Puesto,
        $Correo,
        $Telefono,
        $Extension,
        $Lada, // Agregar el valor de Lada
        $Celular,
        $Fecha_Cumpleanos,
        $Usuario,
        $tipo_usuario,
        $Master,
        $crear_usuarios
    ]);

    // Verificar si la ejecución fue exitosa
    if ($flag) {
        $result = true;
        $this->setID($this->db->lastInsertId()); // Asignar el ID generado
    }

    return $result;
}

    public function update()
    {
        $result = false;
    
        // Obtener los valores de las propiedades
        $ID = $this->getID();
        $Empresa = $this->getEmpresa();
        $Nombre_Contacto = $this->getNombre_Contacto();
        $Apellido_Contacto = $this->getApellido_Contacto();
        $Puesto = $this->getPuesto();
        $Correo = $this->getCorreo();
        $Telefono = $this->getTelefono();
        $Extension = $this->getExtension();
        $Lada = $this->getLada();
        $Celular = $this->getCelular();
        $Fecha_Cumpleanos = $this->getFecha_Cumpleaños();
        $Usuario = $this->getUsuario();
        $tipo_usuario = $this->getTipo_usuario();
        $Master = $this->getMaster();
        $crear_usuarios = $this->getCrear_usuarios();
    
        // Preparar la consulta SQL con marcadores de posición (?)
        $sql = "UPDATE rh_Ventas_Alta_Contactos SET 
                Empresa = ?, 
                Nombre_Contacto = ?, 
                Apellido_Contacto = ?, 
                Puesto = ?, 
                Correo = ?, 
                Telefono = ?, 
                Extension = ?, 
                Celular = ?, 
                lada = ?, 
                Fecha_Cumpleaños = ?, 
                Usuario = ?, 
                tipo_usuario = ?, 
                Master = ?, 
                crear_usuarios = ? 
                WHERE ID = ?";
    
        // Preparar la sentencia
        $stmt = $this->db->prepare($sql);
    
        // Ejecutar la sentencia con un array de valores
        $flag = $stmt->execute([
            $Empresa,
            $Nombre_Contacto,
            $Apellido_Contacto,
            $Puesto,
            $Correo,
            $Telefono,
            $Extension,
            $Celular,
            $Lada,
            $Fecha_Cumpleanos,
            $Usuario,
            $tipo_usuario,
            $Master,
            $crear_usuarios,
            $ID
        ]);
    
        // Verificar si la ejecución fue exitosa
        if ($flag) {
            $result = true;
        }
    
        return $result;
    }


    public function getOne()
    {
        $ID = $this->getID();
        $stmt = $this->db->prepare("SELECT ce.*,  dbo.fn_Seg_Desencriptar(u.Clave) AS Contrasena FROM rh_Ventas_Alta_Contactos ce LEFT JOIN Seguridad_Usuarios u ON ce.Usuario=u.Usuario WHERE ID=:ID");
        $stmt->bindParam(":ID", $ID, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch;
    }

    public function getContactosPorEmpresa()
    {
        $Empresa = $this->getEmpresa();

              $stmt = $this->db->prepare("SELECT ac.*, ac.ID AS ID_Contacto, ct.nombre_tipo as nombre_tipo,u.password, CASE 
        WHEN COALESCE(crear_usuarios, 0) = 0 THEN 'NO'
        ELSE 'SI' END AS crear_usuarios  FROM rh_Ventas_Alta_Contactos ac INNER JOIN rh_ventaS_Contacto_tipo ct ON ac.tipo_usuario=ct.id INNER JOIN reclutamiento.dbo.users u on ac.Usuario=u.username WHERE Empresa=:Empresa AND Activo=1 ORDER BY Nombre_Contacto");

        $stmt->bindParam(":Empresa", $Empresa, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }

    public function getContactoPorUsuario()
    {
        $Usuario = $this->getUsuario();
        $stmt = $this->db->prepare(
            "SELECT * FROM rh_Ventas_Alta_Contactos WHERE Usuario=:Usuario AND Activo=1"
        );
        $stmt->bindParam(":Usuario", $Usuario, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch;
    }

    //Esta consulta es para los usarios que tengan mas de 1 empresa
    public function getContactoPorUsuario2()
    {
        $Usuario = $this->getUsuario();
        $stmt = $this->db->prepare(
            "SELECT * FROM rh_Ventas_Alta_Contactos WHERE Usuario=:Usuario AND Activo=1"
        );
        $stmt->bindParam(":Usuario", $Usuario, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }

    public function getClientesPorUsuario()
    {
        $Usuario = $this->getUsuario();
        $stmt = $this->db->prepare("SELECT c.Cliente, c.Nombre_Cliente FROM rh_Ventas_Alta c INNER JOIN rh_Ventas_Cliente_Contactos cc ON c.Cliente=cc.ID_Cliente INNER JOIN rh_Ventas_Alta_Contactos co ON cc.ID_Contacto=co.ID WHERE co.Usuario=:Usuario ORDER BY Nombre_Cliente");
        $stmt->bindParam(":Usuario", $Usuario, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }

    public function getRazonesPorUsuario()
    {
        $Usuario = $this->getUsuario();
        $stmt = $this->db->prepare("SELECT DISTINCT r.Razon FROM rh_Ventas_Alta c INNER JOIN rh_Ventas_Cliente_Contactos cc ON c.Cliente=cc.ID_Cliente INNER JOIN rh_Ventas_Alta_Contactos co ON cc.ID_Contacto=co.ID INNER JOIN rh_Ventas_Cliente_Razones cr ON c.Cliente=cr.ID_Cliente INNER JOIN rh_Ventas_Alta_Razones r ON cr.ID_Razon=r.ID WHERE co.Usuario=:Usuario ORDER BY Razon");
        $stmt->bindParam(":Usuario", $Usuario, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }

    public function getEmpresaPorUsuario()
    {
        $Usuario = $this->getUsuario();
        $stmt = $this->db->prepare(
              "SELECT e.*,c.crear_usuarios FROM rh_Ventas_Alta_Contactos c INNER JOIN rh_Ventas_Empresas e ON c.Empresa=e.Empresa WHERE Usuario=:Usuario"
        );
        $stmt->bindParam(":Usuario", $Usuario, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch;
    }

     public function getContactosPorCumpleanos()
    {
        $procedure = 'sp_Contactos_x_Cumpleanos';
        // $stmt = $this->db->prepare("SELECT e.Empresa ,Nombre_Contacto, Apellido_Contacto, Puesto, Correo, Telefono, Extension, Celular, Fecha_Cumpleaños, Nombre_Empresa, 
    //     CASE 
    //         WHEN Fecha_Cumpleaños = FORMAT (GETDATE() - 1, 'dd/MM') THEN 'Ayer' 
    //         WHEN Fecha_Cumpleaños = FORMAT (GETDATE(), 'dd/MM') THEN 'Hoy' 
    //         WHEN Fecha_Cumpleaños = FORMAT (GETDATE() + 1, 'dd/MM') THEN 'Mañana' 
    //         WHEN Fecha_Cumpleaños = FORMAT (GETDATE() + 2, 'dd/MM') THEN 'Pasado mañana' 
    //         WHEN Fecha_Cumpleaños BETWEEN FORMAT(GETDATE() + 3, 'dd/MM') AND FORMAT(GETDATE() + 5, 'dd/MM') THEN 'Próximamente' 
    //     END AS Cumple 
    // FROM rh_Ventas_Alta_Contactos c 
    // INNER JOIN rh_Ventas_Empresas e ON c.Empresa=e.Empresa 
    // WHERE  c.Activo = 1 
    // ORDER BY CONCAT(SUBSTRING(Fecha_Cumpleaños, 4, 2), SUBSTRING(Fecha_Cumpleaños, 1, 2))");
        $stmt = $this->db->prepare("{CALL $procedure}");
        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }
	
	public function getContactosPorCumpleanosProximos()
    {
        $stmt = $this->db->prepare("SELECT Nombre_Contacto, Apellido_Contacto, Puesto, Correo, Telefono, Extension, Celular, Fecha_Cumpleaños, Nombre_Empresa, CASE WHEN Fecha_Cumpleaños=FORMAT (GETDATE() - 1, 'dd/MM') THEN 'Ayer' WHEN Fecha_Cumpleaños=FORMAT (GETDATE(), 'dd/MM') THEN 'Hoy' WHEN Fecha_Cumpleaños=FORMAT (GETDATE() + 1, 'dd/MM') THEN 'Mañana' WHEN Fecha_Cumpleaños=FORMAT (GETDATE() + 2, 'dd/MM') THEN 'Pasado mañana' END AS Cumple, IIF(se.id IS NOT NULL, 'Felicitado', 'No felicitado') AS Felicitado FROM rh_Ventas_Alta_Contactos c INNER JOIN rh_Ventas_Empresas e ON c.Empresa=e.Empresa INNER JOIN reclutamiento.dbo.users u ON c.Usuario=u.username LEFT JOIN reclutamiento.dbo.sent_emails se ON u.id=se.id_user AND se.type=3 WHERE (Fecha_Cumpleaños=FORMAT (GETDATE() - 1, 'dd/MM') OR Fecha_Cumpleaños=FORMAT (GETDATE(), 'dd/MM') OR Fecha_Cumpleaños=FORMAT (GETDATE() + 1, 'dd/MM') OR Fecha_Cumpleaños=FORMAT (GETDATE()+2, 'dd/MM')) AND c.Activo=1 AND c.Empresa IN (SELECT DISTINCT v.Empresa FROM rh_Ventas_Alta v INNER JOIN rh_Candidatos c ON v.Cliente=c.Cliente WHERE Fecha_Entregado >= DATEADD(DAY, -365, GETDATE())) ORDER BY CONCAT(SUBSTRING(Fecha_Cumpleaños, 4, 2) ,SUBSTRING(Fecha_Cumpleaños, 1, 2)) ");
        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }
	
    public function getAll()
    {
        $stmt = $this->db->prepare("SELECT Nombre_Contacto, Apellido_Contacto, Puesto, Correo, Telefono, Extension, Celular, Fecha_Cumpleaños, Nombre_Empresa, Usuario, u.id AS id_user FROM rrhhinge_Candidatos.dbo.rh_Ventas_Alta_Contactos c INNER JOIN rrhhinge_Candidatos.dbo.rh_Ventas_Empresas e ON c.Empresa=e.Empresa LEFT JOIN reclutamiento.dbo.users u ON c.Usuario=u.username WHERE c.Activo=1 ORDER BY Nombre_Empresa");
        $stmt->execute();
        $fetch = $stmt->fetchAll();
        return $fetch;
    }

    public function inhabilitar()
    {
        $result = false;

        $ID = $this->getID();

        $stmt = $this->db->prepare("UPDATE rh_Ventas_Alta_Contactos SET Activo=0 WHERE ID=:ID");
        $stmt->bindParam(":ID", $ID, PDO::PARAM_INT);
        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }

    public function getContactoPorUsuarioYEmpresa()
    {  //gabo
        $Usuario = $this->getUsuario();
        $Empresa = $this->getEmpresa();
        $stmt = $this->db->prepare("SELECT * FROM rh_Ventas_Alta_Contactos WHERE Usuario=:Usuario AND Empresa=:Empresa AND Activo=1");
        $stmt->bindParam(":Usuario", $Usuario, PDO::PARAM_STR);
        $stmt->bindParam(":Empresa", $Empresa, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();


        return $fetch;
    }

    // ===[Ulises 8 junio  contactos]===
    public function getClientesPorUsuarioContacto()
    {
        $Usuario = $this->getUsuario();

        $stmt = $this->db->prepare("SELECT * FROM rh_Ventas_Cliente_Contactos  vcc inner join rh_Ventas_Alta_Contactos vac on vcc.ID_Contacto= vac.ID where  vac.Usuario=:Usuario");
        $stmt->bindParam(":Usuario", $Usuario, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchALL();

        return $fetch;
    }
	
	

    public function getOneClientesPorUsuarioContacto()
    {
        $Usuario = $this->getUsuario();

        $stmt = $this->db->prepare("SELECT * FROM rh_Ventas_Cliente_Contactos  vcc inner join rh_Ventas_Alta_Contactos vac on vcc.ID_Contacto= vac.ID where  vac.Usuario=:Usuario");
        $stmt->bindParam(":Usuario", $Usuario, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchObject();

        return $fetch;
    }

    public function getModuloRH()
    {
        $Usuario = $this->getUsuario();

        $stmt = $this->db->prepare("SELECT va.Modulo_RH, vcc.ID_Cliente
        FROM rh_Ventas_Cliente_Contactos  vcc inner join 
             rh_Ventas_Alta_Contactos vac on vcc.ID_Contacto= vac.ID 
             inner join rh_Ventas_Alta va on va.Cliente=vcc.ID_Cliente
        where  vac.Usuario=:Usuario and va.Modulo_RH=1 order by vcc.ID_Cliente asc");
        $stmt->bindParam(":Usuario", $Usuario, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchAll();

        return $fetch;
    }
	 public function getEmpresayClienteByUsername()
    {

        $username = $this->getUsuario();
        $email = $this->getCorreo();
        $stmt = $this->db->prepare("SELECT rve.Nombre_Empresa, rvac.ID as ID_Contacto,(select top (1) Nombre_Cliente from rh_Ventas_Cliente_Contactos rvcc LEFT JOIN rh_Ventas_Alta rva ON
        rvcc.ID_Cliente=rva.Cliente where rvcc.ID_Contacto=rvac.ID) as Nombre_Cliente from rh_Ventas_Alta_Contactos rvac LEFT JOIN rh_Ventas_Empresas rve
        ON rvac.Empresa=rve.Empresa where rvac.Usuario=:username or Correo=:email");
        $stmt->bindParam(":username", $username, PDO::PARAM_STR);
        $stmt->bindParam(":email", $email, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch;
    }
	
	  public function updateMaster()
    {
        $result = false;

        $ID = $this->getID();
        $Master = $this->getMaster();


        $stmt = $this->db->prepare("UPDATE rh_Ventas_Alta_Contactos SET  Master=:Master  WHERE ID=:ID");
        $stmt->bindParam(":ID", $ID, PDO::PARAM_INT);
        $stmt->bindParam(":Master", $Master, PDO::PARAM_INT);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }
	
	
	

    public function getOneByCorreo()
    {
        $correo = $this->getCorreo();

        $stmt = $this->db->prepare("SELECT * FROM rh_Ventas_Alta_Contactos where  Correo=:correo and Activo=1");
        $stmt->bindParam(":correo", $correo, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchObject();

        return $fetch;
    }


    public function getOneByUsuario()
    {
        $Usuario = $this->getUsuario();

        $stmt = $this->db->prepare("SELECT * FROM rh_Ventas_Alta_Contactos where  Usuario=:Usuario");
        $stmt->bindParam(":Usuario", $Usuario, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchObject();

        return $fetch;
    }
       public function UpdateDatosRRHH()
    {
        $result = false;
        $Nombre_Contacto = $this->getNombre_Contacto();
        $Apellido_Contacto = $this->getApellido_Contacto();
        $Puesto = $this->getPuesto();
        $Correo = $this->getCorreo();
        $Telefono = $this->getTelefono();
        $Lada = $this->getLada();
        $Celular = $this->getCelular();
        $Fecha_Cumpleanos = $this->getFecha_Cumpleaños();
        $Usuario = $this->getUsuario();

        $stmt = $this->db->prepare("UPDATE TOP (1) rh_Ventas_Alta_Contactos SET Nombre_Contacto=:Nombre_Contacto, Apellido_Contacto=:Apellido_Contacto, Puesto=:Puesto, Correo=:Correo, Telefono=:Telefono, lada=:Lada, Celular=:Celular, Fecha_Cumpleaños=:Fecha_Cumple WHERE Usuario=:Usuario");
        $stmt->bindParam(":Nombre_Contacto", $Nombre_Contacto, PDO::PARAM_STR);
        $stmt->bindParam(":Apellido_Contacto", $Apellido_Contacto, PDO::PARAM_STR);
        $stmt->bindParam(":Puesto", $Puesto, PDO::PARAM_STR);
        $stmt->bindParam(":Correo", $Correo, PDO::PARAM_STR);
        $stmt->bindParam(":Telefono", $Telefono, PDO::PARAM_STR);
        $stmt->bindParam(":Lada", $Lada, PDO::PARAM_STR);
        $stmt->bindParam(":Celular", $Celular, PDO::PARAM_STR);
        $stmt->bindParam(":Fecha_Cumple", $Fecha_Cumpleanos, PDO::PARAM_STR);
        $stmt->bindParam(":Usuario", $Usuario, PDO::PARAM_STR);
        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }
	
	public  function Reporte_Usuarios_x_Empresa()
    {
        $Empresa = $this->getEmpresa();  
        $procedure = 'sp_Reporte_Usuarios_x_Empresa';

        $stmt = $this->db->prepare("{CALL $procedure (:Empresa)}");
        $stmt->bindParam(":Empresa", $Empresa, PDO::PARAM_INT);

        $stmt->execute();
        $fetch = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $fetch;
    }
	
}


   // public function getContactosPorCumpleanos()
    // {
    //     $stmt = $this->db->prepare("SELECT e.Empresa ,Nombre_Contacto, Apellido_Contacto, Puesto, Correo, Telefono, Extension, Celular, Fecha_Cumpleaños, Nombre_Empresa, 
    //     CASE 
    //         WHEN Fecha_Cumpleaños = FORMAT (GETDATE() - 1, 'dd/MM') THEN 'Ayer' 
    //         WHEN Fecha_Cumpleaños = FORMAT (GETDATE(), 'dd/MM') THEN 'Hoy' 
    //         WHEN Fecha_Cumpleaños = FORMAT (GETDATE() + 1, 'dd/MM') THEN 'Mañana' 
    //         WHEN Fecha_Cumpleaños = FORMAT (GETDATE() + 2, 'dd/MM') THEN 'Pasado mañana' 
    //         WHEN Fecha_Cumpleaños BETWEEN FORMAT(GETDATE() + 3, 'dd/MM') AND FORMAT(GETDATE() + 5, 'dd/MM') THEN 'Próximamente' 
    //     END AS Cumple 
    // FROM rh_Ventas_Alta_Contactos c 
    // INNER JOIN rh_Ventas_Empresas e ON c.Empresa=e.Empresa 
    // WHERE (Fecha_Cumpleaños = FORMAT (GETDATE() - 1, 'dd/MM') OR 
    //        Fecha_Cumpleaños = FORMAT (GETDATE(), 'dd/MM') OR 
    //        Fecha_Cumpleaños = FORMAT (GETDATE() + 1, 'dd/MM') OR 
    //        Fecha_Cumpleaños = FORMAT (GETDATE() + 2, 'dd/MM') OR 
    //        (Fecha_Cumpleaños BETWEEN FORMAT(GETDATE() + 3, 'dd/MM') AND FORMAT(GETDATE() + 5, 'dd/MM'))
    //       ) 
    //       AND c.Activo = 1 
    // ORDER BY CONCAT(SUBSTRING(Fecha_Cumpleaños, 4, 2), SUBSTRING(Fecha_Cumpleaños, 1, 2))");
    //     $stmt->execute();
    //     $fetch = $stmt->fetchAll();
    //     return $fetch;
    // }
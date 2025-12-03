<?php


class CandidatosUbicacionForanea
{


    //rh_Candidatos_Ubicacion 
    private $Candidato;

    private $calle;
    private $exterior;
    private $interior;
    private $colonia;
    private $ciudad;
    private $estado;
    private $codigo_postal;
    private $depende_economicamente;
    private $celular;
    private $telefono;
    private $vive_padre;
    private $vive_madre;
    private $nombre_padre;
    private $nombre_madre;
    private $telefono_padre;
    private $telefono_madre;
    private $ocupacion_padre;
    private $ocupacion_madre;
    private $empresa_padre;
    private $empresa_madre;

    public function __construct()
    {
        $this->db = Connection::connectSA();
    }

    public function getCandidato()
    {
        return $this->Candidato;
    }

    public function setCandidato($Candidato)
    {
        $this->Candidato = $Candidato;
    }

    public function getCalle()
    {
        return $this->calle;
    }

    public function setCalle($calle)
    {
        $this->calle = $calle;
    }

    public function getExterior()
    {
        return $this->exterior;
    }

    public function setExterior($exterior)
    {
        $this->exterior = $exterior;
    }

    public function getInterior()
    {
        return $this->interior;
    }

    public function setInterior($interior)
    {
        $this->interior = $interior;
    }

    public function getColonia()
    {
        return $this->colonia;
    }

    public function setColonia($colonia)
    {
        $this->colonia = $colonia;
    }

    public function getCiudad()
    {
        return $this->ciudad;
    }

    public function setCiudad($ciudad)
    {
        $this->ciudad = $ciudad;
    }

    public function getEstado()
    {
        return $this->estado;
    }

    public function setEstado($estado)
    {
        $this->estado = $estado;
    }

    public function getCodigo_postal()
    {
        return $this->codigo_postal;
    }

    public function setCodigo_postal($codigo_postal)
    {
        $this->codigo_postal = $codigo_postal;
    }

    public function getDepende_economicamente()
    {
        return $this->depende_economicamente;
    }

    public function setDepende_economicamente($depende_economicamente)
    {
        $this->depende_economicamente = $depende_economicamente;
    }

    public function getCelular()
    {
        return $this->celular;
    }

    public function setCelular($celular)
    {
        $this->celular = $celular;
    }

    public function getTelefono()
    {
        return $this->telefono;
    }

    public function setTelefono($telefono)
    {
        $this->telefono = $telefono;
    }

    public function getVive_padre()
    {
        return $this->vive_padre;
    }

    public function setVive_padre($vive_padre)
    {
        $this->vive_padre = $vive_padre;
    }

    public function getVive_madre()
    {
        return $this->vive_madre;
    }

    public function setVive_madre($vive_madre)
    {
        $this->vive_madre = $vive_madre;
    }

    public function getNombre_padre()
    {
        return $this->nombre_padre;
    }

    public function setNombre_padre($nombre_padre)
    {
        $this->nombre_padre = $nombre_padre;
    }

    public function getNombre_madre()
    {
        return $this->nombre_madre;
    }

    public function setNombre_madre($nombre_madre)
    {
        $this->nombre_madre = $nombre_madre;
    }

    public function getTelefono_padre()
    {
        return $this->telefono_padre;
    }

    public function setTelefono_padre($telefono_padre)
    {
        $this->telefono_padre = $telefono_padre;
    }

    public function getTelefono_madre()
    {
        return $this->telefono_madre;
    }

    public function setTelefono_madre($telefono_madre)
    {
        $this->telefono_madre = $telefono_madre;
    }

    public function getOcupacion_padre()
    {
        return $this->ocupacion_padre;
    }

    public function setOcupacion_padre($ocupacion_padre)
    {
        $this->ocupacion_padre = $ocupacion_padre;
    }

    public function getOcupacion_madre()
    {
        return $this->ocupacion_madre;
    }

    public function setOcupacion_madre($ocupacion_madre)
    {
        $this->ocupacion_madre = $ocupacion_madre;
    }

    public function getEmpresa_padre()
    {
        return $this->empresa_padre;
    }

    public function setEmpresa_padre($empresa_padre)
    {
        $this->empresa_padre = $empresa_padre;
    }

    public function getEmpresa_madre()
    {
        return $this->empresa_madre;
    }

    public function setEmpresa_madre($empresa_madre)
    {
        $this->empresa_madre = $empresa_madre;
    }





    public function getOneForanea()
    {
        $Candidato = $this->getCandidato();
        $stmt = $this->db->prepare(
            "SELECT u.*, e.Descripcion AS Estado, u.Estado AS id_estado FROM rh_Candidatos_Ubicacion_foranea u LEFT JOIN General_Estados e ON u.Estado=e.Estado WHERE Candidato=:Candidato"
        );
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch;
    }
    public function getDomicilioCompleto()
    {
        $Candidato = $this->getCandidato();
        $stmt = $this->db->prepare(
            "SELECT CONCAT(calle,' ',exterior,' ',colonia,' ',estado) AS domicilio FROM rh_Candidatos_Ubicacion_foranea WHERE Candidato=:Candidato"
        );
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        if ($fetch)
            return $fetch->domicilio;
        else
            return $fetch;
    }

    public function create()
    {
        $result = false;


        $Candidato = $this->getCandidato();
        $calle = $this->getCalle();
        $exterior = $this->getExterior();
        $interior = $this->getInterior();
        $colonia = $this->getColonia();
        $ciudad = $this->getCiudad();
        $estado = $this->getEstado();
        $codigo_postal = $this->getCodigo_postal();
        $depende_economicamente = $this->getDepende_economicamente();
        $celular = $this->getCelular();
        $telefono = $this->getTelefono();
        $vive_padre = $this->getVive_padre();
        $vive_madre = $this->getVive_madre();
        $nombre_padre = $this->getNombre_padre();
        $nombre_madre = $this->getNombre_madre();
        $telefono_padre = $this->getTelefono_padre();
        $telefono_madre = $this->getTelefono_madre();
        $ocupacion_padre = $this->getOcupacion_padre();
        $ocupacion_madre = $this->getOcupacion_madre();
        $empresa_padre = $this->getEmpresa_padre();
        $empresa_madre = $this->getEmpresa_madre();


        $stmt = $this->db->prepare("INSERT INTO rh_Candidatos_Ubicacion_foranea (Candidato,calle,exterior,interior,colonia,ciudad,estado,codigo_postal,depende_economicamente,celular,telefono,vive_padre,vive_madre,nombre_padre,nombre_madre,telefono_padre,telefono_madre,ocupacion_padre,ocupacion_madre,empresa_padre,empresa_madre)

        VALUES (:Candidato, :calle, :exterior, :interior, :colonia, :ciudad, :estado, :codigo_postal, :depende_economicamente, :celular, :telefono, :vive_padre, :vive_madre, :nombre_padre, :nombre_madre, :telefono_padre, :telefono_madre, :ocupacion_padre, :ocupacion_madre, :empresa_padre, :empresa_madre)");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
        $stmt->bindParam(":calle", $calle, PDO::PARAM_STR);
        $stmt->bindParam(":exterior", $exterior, PDO::PARAM_STR);
        $stmt->bindParam(":interior", $interior, PDO::PARAM_STR);
        $stmt->bindParam(":colonia", $colonia, PDO::PARAM_STR);
        $stmt->bindParam(":ciudad", $ciudad, PDO::PARAM_STR);
        $stmt->bindParam(":estado", $estado, PDO::PARAM_INT);
        $stmt->bindParam(":codigo_postal", $codigo_postal, PDO::PARAM_INT);
        $stmt->bindParam(":depende_economicamente", $depende_economicamente, PDO::PARAM_STR);
        $stmt->bindParam(":celular", $celular, PDO::PARAM_STR);
        $stmt->bindParam(":telefono", $telefono, PDO::PARAM_STR);
        $stmt->bindParam(":vive_padre", $vive_padre, PDO::PARAM_STR);
        $stmt->bindParam(":vive_madre", $vive_madre, PDO::PARAM_INT);
        $stmt->bindParam(":nombre_padre", $nombre_padre, PDO::PARAM_STR);
        $stmt->bindParam(":nombre_madre", $nombre_madre, PDO::PARAM_STR);
        $stmt->bindParam(":telefono_padre", $telefono_padre, PDO::PARAM_STR);
        $stmt->bindParam(":telefono_madre", $telefono_madre, PDO::PARAM_STR);
        $stmt->bindParam(":ocupacion_padre", $ocupacion_padre, PDO::PARAM_STR);
        $stmt->bindParam(":ocupacion_madre", $ocupacion_madre, PDO::PARAM_INT);
        $stmt->bindParam(":empresa_padre", $empresa_padre, PDO::PARAM_INT);
        $stmt->bindParam(":empresa_madre", $empresa_madre, PDO::PARAM_STR);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }

    public function update()
    {
        $result = false;

        $Candidato = $this->getCandidato();
        $calle = $this->getCalle();
        $exterior = $this->getExterior();
        $interior = $this->getInterior();
        $colonia = $this->getColonia();
        $ciudad = $this->getCiudad();
        $estado = $this->getEstado();
        $codigo_postal = $this->getCodigo_postal();
        $depende_economicamente = $this->getDepende_economicamente();
        $celular = $this->getCelular();
        $telefono = $this->getTelefono();
        $vive_padre = $this->getVive_padre();
        $vive_madre = $this->getVive_madre();
        $nombre_padre = $this->getNombre_padre();
        $nombre_madre = $this->getNombre_madre();
        $telefono_padre = $this->getTelefono_padre();
        $telefono_madre = $this->getTelefono_madre();
        $ocupacion_padre = $this->getOcupacion_padre();
        $ocupacion_madre = $this->getOcupacion_madre();
        $empresa_padre = $this->getEmpresa_padre();
        $empresa_madre = $this->getEmpresa_madre();

        $stmt = $this->db->prepare("UPDATE rh_Candidatos_Ubicacion_foranea
		SET calle = :calle
			,exterior = :exterior
			,interior = :interior
			,colonia = :colonia
			,ciudad = :ciudad
			,estado = :estado
			,codigo_postal = :codigo_postal
			,depende_economicamente = :depende_economicamente
			,celular = :celular
			,telefono = :telefono
			,vive_padre = :vive_padre
            ,vive_madre = :vive_madre
            ,nombre_padre = :nombre_padre
			,nombre_madre = :nombre_madre
			,telefono_padre = :telefono_padre
			,telefono_madre = :telefono_madre
			,ocupacion_padre = :ocupacion_padre
			,ocupacion_madre = :ocupacion_madre
			,empresa_padre = :empresa_padre
			,empresa_madre = :empresa_madre
		
		WHERE Candidato = :Candidato");

        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
        $stmt->bindParam(":calle", $calle, PDO::PARAM_STR);
        $stmt->bindParam(":exterior", $exterior, PDO::PARAM_STR);
        $stmt->bindParam(":interior", $interior, PDO::PARAM_STR);
        $stmt->bindParam(":colonia", $colonia, PDO::PARAM_STR);
        $stmt->bindParam(":ciudad", $ciudad, PDO::PARAM_STR);
        $stmt->bindParam(":estado", $estado, PDO::PARAM_INT);
        $stmt->bindParam(":codigo_postal", $codigo_postal, PDO::PARAM_INT);
        $stmt->bindParam(":depende_economicamente", $depende_economicamente, PDO::PARAM_STR);
        $stmt->bindParam(":celular", $celular, PDO::PARAM_STR);
        $stmt->bindParam(":telefono", $telefono, PDO::PARAM_STR);
        $stmt->bindParam(":vive_padre", $vive_padre, PDO::PARAM_STR);
        $stmt->bindParam(":vive_madre", $vive_madre, PDO::PARAM_INT);
        $stmt->bindParam(":nombre_padre", $nombre_padre, PDO::PARAM_STR);
        $stmt->bindParam(":nombre_madre", $nombre_madre, PDO::PARAM_STR);
        $stmt->bindParam(":telefono_padre", $telefono_padre, PDO::PARAM_STR);
        $stmt->bindParam(":telefono_madre", $telefono_madre, PDO::PARAM_STR);
        $stmt->bindParam(":ocupacion_padre", $ocupacion_padre, PDO::PARAM_STR);
        $stmt->bindParam(":ocupacion_madre", $ocupacion_madre, PDO::PARAM_INT);
        $stmt->bindParam(":empresa_padre", $empresa_padre, PDO::PARAM_INT);
        $stmt->bindParam(":empresa_madre", $empresa_madre, PDO::PARAM_STR);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }
}

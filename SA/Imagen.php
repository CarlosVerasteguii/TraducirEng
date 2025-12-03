<?php

require_once 'models/Wasabi.php';

class Imagen
{
    private $id;
    private $imagen;
    private $tabla;
    private $folio;
    private $folio_origen;
    private $candidato;
    private $url;
    private $filepath;

    protected $db;
    protected $table = 'servicio_apoyo_imagenes';


    public function __construct()
    {
        $this->db = Connection::conectAlmacenamiento();
		
		$host = $_SERVER['HTTP_HOST'] ?? '';

        if (str_contains($host, 'test')) {
            $this->dbPrefix = 'rrhhinge_Candidatosespejo.dbo.';
        } else {
            $this->dbPrefix = 'rrhhinge_Candidatos.dbo.';
        }
    }
	
	public function getWasabi(string $filepath)
    {
        $wasabi = new Wasabi('servicio-apoyo-imgs');
        $wasabi->setFile_wasabi($filepath);
        $response = $wasabi->getFileUrl();
        return $response["url"];
    }

    public function deleteUbicacionFromWasabi(string $filepath)
    {
        $wasabi = new Wasabi('servicio-apoyo-imgs');
        $wasabi->setFile_wasabi($filepath);
        $response = $wasabi->deleteFile();
        return $response["status"] == 1 ? true : false;
    }

    public function getNextImagenId()
    {
        try {
            $this->db->beginTransaction();

            // Incrementar primero
            $stmt = $this->db->prepare("UPDATE Configuracion_ID SET id_imagen = id_imagen + 1");
            $update = $stmt->execute();

            if (!$update) {
                $this->db->rollBack();
                return false;
            }

            // Obtener valor actualizado
            $stmt = $this->db->prepare("SELECT id_imagen FROM Configuracion_ID");
            $stmt->execute();
            $nextId = (int) $stmt->fetchColumn();

            $this->db->commit();
            return $nextId;

        } catch (Throwable $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function getOneImagenes(int $Folio_Origen, int $Candidato, string $Tabla)
    {
        $stmt = $this->db->prepare("SELECT  filepath, imagen, id,
                                            RIGHT(filepath, CHARINDEX('.', REVERSE(filepath)) - 1) AS Extension
                                    FROM    {$this->table} 
                                    WHERE   Tabla = :Tabla 
                                    AND     Candidato = :Candidato 
                                    AND     Folio_Origen = :Folio_Origen");
        $stmt->bindParam(':Candidato', $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(':Folio_Origen', $Folio_Origen, PDO::PARAM_INT);
        $stmt->bindParam(':Tabla', $Tabla, PDO::PARAM_STR);
        $stmt->execute();

        $fetch = $stmt->fetchObject();
        if (!$fetch) {
            $fetch = false;
        }
        return $fetch;
    }

    public function deleteImagenBD(int $Folio_Origen, int $Candidato, string $Tabla)
    {
        $result = false;

        $stmt = $this->db->prepare("DELETE  FROM {$this->table} 
                                    WHERE   Tabla = :Tabla 
                                    AND     Candidato = :Candidato 
                                    AND     Folio_Origen = :Folio_Origen");
        $stmt->bindParam(':Candidato', $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(':Folio_Origen', $Folio_Origen, PDO::PARAM_INT);
        $stmt->bindParam(':Tabla', $Tabla, PDO::PARAM_STR);
        $flag = $stmt->execute();
        
        if ($flag) {
            $result = true;
        }
        return $result;
    }

    public function getImagenUrl()
    {
        $Folio_Origen = $this->getFolio_Origen();
        $Candidato = $this->getCandidato();
        $Tabla = $this->getTabla();

        $fetch = $this->getOneImagenes($Folio_Origen, $Candidato, $Tabla);
        if ($fetch) {
            $fetch = $this->getWasabi($fetch->filepath);
        } else
            $fetch = false;

        return $fetch;
    }

    public function getImagenID()
    {
        $Folio_Origen = $this->getFolio_Origen();
        $Candidato = $this->getCandidato();
        $Tabla = $this->getTabla();

        $fetch = $this->getOneImagenes($Folio_Origen, $Candidato, $Tabla);
        return $fetch ? $fetch->imagen : null;
    }

    public function getImagenUrlAndType()
    {
        $Folio_Origen = $this->getFolio_Origen();
        $Candidato = $this->getCandidato();
        $Tabla = $this->getTabla();

        $fetch = $this->getOneImagenes($Folio_Origen, $Candidato, $Tabla);
        if ($fetch) {
            $url = $this->getWasabi($fetch->filepath);
            $extension = isset($fetch->Extension) ? $fetch->Extension : 'png';
            return [$url, $extension];
        } else {
            return false;
        }
    }

    public function delete()
    {
        $result = false;
        $Folio_Origen = $this->getFolio_Origen();
        $Candidato = $this->getCandidato();
        $Tabla = $this->getTabla();

        $data = $this->getOneImagenes($Folio_Origen, $Candidato, $Tabla);
        if (!$data) {
            return $result;
        }

        $wasabi = $this->deleteUbicacionFromWasabi($data->filepath);
        if (!$wasabi) {
            return $result;
        }

        $delete = $this->deleteImagenBD($Folio_Origen, $Candidato, $Tabla);
        if ($delete) {
            $result = true;
        }
        return $result;
    }

    public function getImagenesByCandidato()
    {
        $Candidato = $this->getCandidato();
        $tabla = $this->getTabla();

        $stmt = $this->db->prepare("SELECT  imagen, tabla, folio_origen, candidato, folio, filepath, [url],
                                            RIGHT(filepath, CHARINDEX('/', REVERSE(filepath)) - 1) AS Archivo
                                    FROM    {$this->table}
                                    WHERE   Tabla = :tabla 
                                    AND     Candidato = :Candidato 
                                    ORDER BY Folio");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->bindParam(":tabla", $tabla, PDO::PARAM_STR);

        $stmt->execute();
        $capturas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $capturas;
    }

    public function getDocumentosFaltantesPorCandidato()
    {
        $Candidato = $this->getCandidato();

        $stmt = $this->db->prepare("SELECT  c.Campo, c.Descripcion 
                                    FROM	{$this->dbPrefix}sys_Campos AS c
                                    LEFT JOIN ( SELECT  Folio_Origen 
                                                FROM    {$this->table} 
                                                WHERE   Tabla = 'Documentos'
                                                AND     Candidato = :Candidato) AS e ON e.Folio_Origen = c.Campo 
                                    WHERE   c.Tabla = 104
                                    AND     e.Folio_origen IS NULL 
                                    ORDER BY c.Descripcion");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $fetch;
    }

    public function getDocumentosPorCandidato()
    {
        $Candidato = $this->getCandidato();
		
		
        $stmt = $this->db->prepare("SELECT	D.Candidato,
                                            D.Documento AS Documento, 
                                            D.Imagen    AS Imagen,
                                            C.Descripcion, 
                                            Cfg.folio   AS Folio, 
                                            Cfg.imagen  AS Foto
                                    FROM	{$this->dbPrefix}rh_candidatos_documentos	AS	D
                                    INNER JOIN	{$this->dbPrefix}sys_campos	    AS	C	ON  D.documento = C.campo
                                    INNER JOIN	almacenamiento.dbo.{$this->table} 	AS	Cfg	ON  D.documento = Cfg.folio_origen 
                                                                        AND D.candidato = Cfg.candidato
                                    WHERE	D.Candidato = :Candidato
                                    ORDER BY C.campo ASC");
		
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchAll(PDO::FETCH_ASSOC);
		

		
        return $fetch;
    }

    public function getIdFotosViviendaFromCandidato()
    {
        $Candidato = $this->getCandidato();

        $stmt = $this->db->prepare("SELECT  img1.Imagen		AS ImagenFachada,
                                            img2.Imagen		AS ImagenNumDomicilio,
                                            img3.Imagen		AS ImagenInteriorVivienda
                                    FROM    (SELECT :Candidato AS CandidatoID) AS base
                                    LEFT JOIN {$this->table} img1
                                        ON  img1.Folio_Origen = 0 
                                        AND img1.Tabla = 'Candidatos_Ubicacion' 
                                        AND img1.Candidato = base.CandidatoID
                                    LEFT JOIN {$this->table} img2
                                        ON  img2.Folio_Origen = 1 
                                        AND img2.Tabla = 'Candidatos_Ubicacion' 
                                        AND img2.Candidato = base.CandidatoID
                                    LEFT JOIN {$this->table} img3
                                        ON  img3.Folio_Origen = 0 
                                        AND img3.Tabla = 'Candidatos_Vivienda'
                                        AND img3.Candidato = base.CandidatoID  ");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_STR);
        $stmt->execute();
        $fetch = $stmt->fetchObject();

        return $fetch;
    }

    public function create()
    {
        $result = false;
        $imagen = $this->getImagen();
        $tabla = $this->getTabla();
        $folio = $this->getFolio();
        $folio_origen = $this->getFolio_origen();
        $candidato = $this->getCandidato();
        $url = $this->getUrl();
        $filepath = $this->getFilepath();

        $stmt = $this->db->prepare("INSERT INTO {$this->table} (imagen, tabla, folio, folio_origen, candidato, [url], filepath)
                                    VALUES (:imagen, :tabla, :folio, :folio_origen, :candidato, :urlwasabi, :filepath)");
        $stmt->bindParam(':imagen', $imagen, PDO::PARAM_INT);
        $stmt->bindParam(':tabla', $tabla, PDO::PARAM_STR);
        $stmt->bindParam(':folio', $folio, PDO::PARAM_INT);
        $stmt->bindParam(':folio_origen', $folio_origen, PDO::PARAM_INT);
        $stmt->bindParam(':candidato', $candidato, PDO::PARAM_INT);
        $stmt->bindParam(':urlwasabi', $url, PDO::PARAM_STR);
        $stmt->bindParam(':filepath', $filepath, PDO::PARAM_STR);

        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
        }

        return $result;
    }

    public function getOneByImagen()
    {
        $Imagen = $this->getImagen();

        $stmt = $this->db->prepare("SELECT  id, imagen, tabla, folio_origen, candidato, folio, filepath, [url],
                                            RIGHT(filepath, CHARINDEX('/', REVERSE(filepath)) - 1) AS Archivo,
                                            '' AS Objeto, 
                                            RIGHT(filepath, CHARINDEX('.', REVERSE(filepath)) - 1) AS Extension
                                    FROM    {$this->table} 
                                    WHERE   Imagen = :Imagen");

        $stmt->bindParam(":Imagen", $Imagen, PDO::PARAM_INT);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        if ($fetch) {
            $fetch->Objeto = $this->getWasabi($fetch->filepath);
        } else {
            $fetch = false;
        }

        return $fetch;
    }

    public function updateNuevoFolio($Nuevo_Folio_Origen)
    {
        $result = false;

        $Imagen = $this->getImagen();
        $Folio_Origen = $this->getFolio_Origen();

        $stmt = $this->db->prepare("UPDATE  {$this->table} 
                                        SET Folio_Origen = :Nuevo_Folio_Origen 
                                    WHERE   Imagen = :Imagen
                                    AND     Folio_Origen = :Folio_Origen");

        $stmt->bindParam(":Nuevo_Folio_Origen", $Nuevo_Folio_Origen, PDO::PARAM_INT);
        $stmt->bindParam(":Folio_Origen", $Folio_Origen, PDO::PARAM_INT);
        $stmt->bindParam(":Imagen", $Imagen, PDO::PARAM_INT);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }
        return $result;
    }

    public function getDocumentosAdjuntos()
    {
        $Candidato = $this->getCandidato();

        $stmt = $this->db->prepare("SELECT  folio_origen 
                                    FROM    {$this->table} 
                                    WHERE   candidato = :Candidato 
                                    AND     folio_origen IN (269, 278, 271, 283, 285, 282, 295)");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->execute();
        $documentos = $stmt->fetchAll(PDO::FETCH_COLUMN);

        return $documentos;
    }

    public function getImagenesRALByCandidato()
    {
        $Candidato = $this->getCandidato();

        $stmt = $this->db->prepare("SELECT  filepath 
                                    FROM    {$this->table} 
                                    WHERE   Tabla = 'RAL' 
                                    AND     Candidato = :Candidato 
                                    ORDER BY Folio");
        $stmt->bindParam(":Candidato", $Candidato, PDO::PARAM_INT);
        $stmt->execute();
        $capturas = $stmt->fetchAll(PDO::FETCH_COLUMN);
        $urls = [];

        foreach ($capturas as $filepath) {
            $url = $this->getWasabi($filepath);
            $urls[] = $url;
        }

        return $urls;
    }
	
	

    public function getAll()
    {
        $query = "SELECT * FROM {$this->table}";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllGroupByCandidato()
    {
        $query = "SELECT top(5000)
                img.candidato AS 'ID Candidato',
                rh.Nombres AS 'Nombre',
                rh.Apellido_Paterno AS 'A. Paterno',
                rh.Apellido_Materno AS 'A. Materno',
				count(*) AS 'Imagenes'
            FROM
                {$this->table} img
                LEFT JOIN rrhhinge_Candidatos.dbo.rh_Candidatos_Datos rh ON img.candidato = rh.Candidato
           GROUP BY
                img.candidato,
                rh.Nombres,
                rh.Apellido_Paterno,
                rh.Apellido_Materno
            ORDER BY
                img.candidato DESC;";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByCandidato()
    {
        $query = "SELECT
                img.*,
                rh.Nombres,
                rh.Apellido_Paterno,
                rh.Apellido_Materno
            FROM
                servicio_apoyo_imagenes img
                LEFT JOIN rrhhinge_Candidatos.dbo.rh_Candidatos_Datos rh ON img.candidato = rh.Candidato
            WHERE
                img.candidato = ?
            ";

        $candidato = $this->getCandidato();
        $stmt = $this->db->prepare($query);
        $stmt->execute([$candidato]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByImagen()
    {
        $query = "SELECT
                img.*,
                rh.Nombres,
                rh.Apellido_Paterno,
                rh.Apellido_Materno
            FROM
                servicio_apoyo_imagenes img
                LEFT JOIN rrhhinge_Candidatos.dbo.rh_Candidatos_Datos rh ON img.candidato = rh.Candidato
            WHERE
                img.imagen = ?";

        $imagen = $this->getImagen();
        $stmt = $this->db->prepare($query);
        $stmt->execute([$imagen]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // =============================================
    // Getters y Setters
    // =============================================

    public function getId()
    {
        return $this->id;
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    public function getImagen()
    {
        return $this->imagen;
    }

    public function setImagen($imagen)
    {
        $this->imagen = $imagen;
    }

    public function getTabla()
    {
        return $this->tabla;
    }

    public function setTabla($tabla)
    {
        $this->tabla = $tabla;
    }

    public function getFolio()
    {
        return $this->folio;
    }

    public function setFolio($folio)
    {
        $this->folio = $folio;
    }

    public function getFolio_origen()
    {
        return $this->folio_origen;
    }

    public function setFolio_origen($folio_origen)
    {
        $this->folio_origen = $folio_origen;
    }

    public function getCandidato()
    {
        return $this->candidato;
    }

    public function setCandidato($candidato)
    {
        $this->candidato = $candidato;
    }

    public function getUrl()
    {
        return $this->url;
    }

    public function setUrl($url)
    {
        $this->url = $url;
    }

    public function getFilepath()
    {
        return $this->filepath;
    }

    public function setFilepath($filepath)
    {
        $this->filepath = $filepath;
    }
}

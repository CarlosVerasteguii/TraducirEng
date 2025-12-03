<?php

class Prospecto
{
    private $ID;
    private $Nombre_Empresa;
    private $Giro_Empresa;
    private $Fecha_Alta;
    private $Nombre_Contacto;
    private $Cargo_Contacto;
    private $Correo_Contacto;
    private $Telefono_Contacto;
    private $Mercado_Ubicacion;
    private $Pagina_Web_Empresa;
    private $Nombre_Ejecutivo;
    private $Seguimiento_Ejecutivo;
    private $Folio_Campana;
    private $Canal_Contactacion;
    private $Mes_Primer_Contacto;
    private $Estado_Contactacion;
    private $Accion_Implementar;
    private $Primera_Reunion;
    private $Fecha_Primera_Reunion;
    private $Necesidad;
    private $Servicio_Ofrecido;
    private $Propuesta;
    private $Monto_Propuesta;
    private $Numero_Operaciones;
    private $Valor_Propuesta;
    private $Fecha_Envio_Propuesta;
    private $Segunda_Reunion;
    private $Fecha_Segunda_Reunion;
    private $Estado_Cierre;
    private $Fecha_Cierre;
    private $Comentarios;
    private $Activo;

    private $Cuota_Reclutamiento;
    private $Garantia_Renuncia;
    private $Precio_Atraccion;
    private $Precio_Psicometria;
    private $Precio_RAL;
    private $Precio_INV;
	private $Seguimiento;
    private $Fecha_Seguimiento;
    private $Valor_Servicio;
    private $Tamanio;
    private $Motivo_Segunda_Reunion;
	private $Califica;
	    private $fecha_contacto;

    protected $db;
    // private $SQLTableName = rh_Ventas_Prospectos;

    protected $SQLgetOne = "SELECT *
        FROM rh_Ventas_Prospectos
        WHERE ID=:id;";

    protected $SQLgetTotalProspectosMesActual = "SELECT
            COUNT(Nombre_Empresa) AS total
        FROM rh_Ventas_Prospectos
        WHERE MONTH(Fecha_Alta)=MONTH(GETDATE())
        AND Activo=1;";

    protected $SQLgetTotalProspectosMesesAnteriores = "SELECT
            COUNT(Nombre_Empresa) AS total
        FROM rh_Ventas_Prospectos
        WHERE
            YEAR(Fecha_Alta)=YEAR(GETDATE())
            AND MONTH(Fecha_Alta) <> MONTH(GETDATE())
            AND Activo=1";

    protected $SQLgetProspectosPorEjecutivo = "SELECT *
        FROM rh_Ventas_Prospectos
        WHERE
            (UPPER(Nombre_Ejecutivo)=:Nombre_Ejecutivo
            OR UPPER(Seguimiento_Ejecutivo)=:Seguimiento_Ejecutivo)
            AND Activo=1
        ORDER BY
            ID DESC;";

    protected $SQLcreate = "INSERT INTO rh_Ventas_Prospectos(
            Nombre_Empresa,
            Giro_Empresa,
            Fecha_Alta,
            Nombre_Contacto,
            Cargo_Contacto,
            Correo_Contacto,
            Telefono_Contacto,
            Mercado_Ubicacion,
            Pagina_Web_Empresa,
            Nombre_Ejecutivo,
            Seguimiento_Ejecutivo,
            Folio_Campana,
            Canal_Contactacion,
            Mes_Primer_Contacto,
            Estado_Contactacion,
            Accion_Implementar,
            Primera_Reunion,
            Fecha_Primera_Reunion,
            Necesidad,
            Servicio_Ofrecido,
            Propuesta,
            Monto_Propuesta,
            Numero_Operaciones,
            Valor_Propuesta,
            Fecha_Envio_Propuesta,
            Segunda_Reunion,
            Fecha_Segunda_Reunion,
            Estado_Cierre,
            Fecha_Cierre,
            Comentarios,
			Valor_Servicio,
            Tamanio,
            Motivo_segunda_reunion, 
			Califica,
			fecha_contacto)
        VALUES (
            :Nombre_Empresa,
            :Giro_Empresa,
            GETDATE(),
            :Nombre_Contacto,
            :Cargo_Contacto,
            :Correo_Contacto,
            :Telefono_Contacto,
            :Mercado_Ubicacion,
            :Pagina_Web_Empresa,
            :Nombre_Ejecutivo,
            :Seguimiento_Ejecutivo,
            :Folio_Campana,
            :Canal_Contactacion,
            :Mes_Primer_Contacto,
            :Estado_Contactacion,
            :Accion_Implementar,
            :Primera_Reunion,
            :Fecha_Primera_Reunion,
            :Necesidad,
            :Servicio_Ofrecido,
            :Propuesta,
            :Monto_Propuesta,
            :Numero_Operaciones,
            :Valor_Propuesta,
            :Fecha_Envio_Propuesta,
            :Segunda_Reunion,
            :Fecha_Segunda_Reunion,
            :Estado_Cierre,
            :Fecha_Cierre,
            :Comentarios,
            :Valor_Servicio,
            :Tamanio,
            :Motivo_Segunda_Reunion,
			:Califica,
            :fecha_contacto)";

    protected $SQLupdate = "UPDATE rh_Ventas_Prospectos
        SET
            Nombre_Empresa=:Nombre_Empresa,
            Giro_Empresa=:Giro_Empresa,
            Fecha_Alta=:Fecha_Alta,
            Nombre_Contacto=:Nombre_Contacto,
            Cargo_Contacto=:Cargo_Contacto,
            Correo_Contacto=:Correo_Contacto,
            Telefono_Contacto=:Telefono_Contacto,
            Mercado_Ubicacion=:Mercado_Ubicacion,
            Pagina_Web_Empresa=:Pagina_Web_Empresa,
            Nombre_Ejecutivo=:Nombre_Ejecutivo,
            Seguimiento_Ejecutivo=:Seguimiento_Ejecutivo,
            Folio_Campana=:Folio_Campana,
            Canal_Contactacion=:Canal_Contactacion,
            Mes_Primer_Contacto=:Mes_Primer_Contacto,
            Estado_Contactacion=:Estado_Contactacion,
            Accion_Implementar=:Accion_Implementar,
            Primera_Reunion=:Primera_Reunion,
            Fecha_Primera_Reunion=:Fecha_Primera_Reunion,
            Necesidad=:Necesidad,
            Servicio_Ofrecido=:Servicio_Ofrecido,
            Propuesta=:Propuesta,
            Monto_Propuesta=:Monto_Propuesta,
            Numero_Operaciones=:Numero_Operaciones,
            Valor_Propuesta=:Valor_Propuesta,
            Fecha_Envio_Propuesta=:Fecha_Envio_Propuesta,
            Segunda_Reunion=:Segunda_Reunion,
            Fecha_Segunda_Reunion=:Fecha_Segunda_Reunion,
            Estado_Cierre=:Estado_Cierre,
            Fecha_Cierre=:Fecha_Cierre,
            Comentarios=:Comentarios,
            Valor_Servicio=:Valor_Servicio,
            Tamanio=:Tamanio,
            Motivo_segunda_reunion=:Motivo_Segunda_Reunion,
			Califica=:Califica,
            fecha_contacto=:fecha_contacto
        WHERE ID=:ID";

    protected $SQLcreateProspectoByWork = "INSERT INTO rh_Ventas_Prospectos (
            Nombre_Empresa,
            Giro_Empresa,
            Fecha_Alta,
            Nombre_Contacto,
            Cargo_Contacto,
            Correo_Contacto,
            Telefono_Contacto,
            Mercado_Ubicacion,
            Pagina_Web_Empresa,
            Nombre_Ejecutivo,
            Seguimiento_Ejecutivo,
            Folio_Campana,
            Canal_Contactacion,
            Mes_Primer_Contacto,
            Estado_Contactacion,
            Accion_Implementar,
            Primera_Reunion,
            Fecha_Primera_Reunion,
            Necesidad,
            Servicio_Ofrecido,
            Propuesta,
            Monto_Propuesta,
            Numero_Operaciones,
            Valor_Propuesta,
            Fecha_Envio_Propuesta,
            Segunda_Reunion,
            Fecha_Segunda_Reunion,
            Estado_Cierre,
            Fecha_Cierre,
            Comentarios,
            Cuota_Reclutamiento,
            Garantia_Renuncia,
            Precio_Atraccion,
            Precio_Psicometria,
            Precio_RAL,
            Precio_INV,
			Precio_ESE)
        (SELECT
            Nombre_Empresa,
            Giro_Empresa,
            Fecha_Alta,
            Nombre_Contacto,
            Cargo_Contacto,
            Correo_Contacto,
            Telefono_Contacto,
            Mercado_Ubicacion,
            Pagina_Web_Empresa,
            Nombre_Ejecutivo,
            Seguimiento_Ejecutivo,
            Folio_Campana,
            Canal_Contactacion,
            Mes_Primer_Contacto,
            Estado_Contactacion,
            Accion_Implementar,
            Primera_Reunion,
            Fecha_Primera_Reunion,
            Necesidad,
            Servicio_Ofrecido,
            Propuesta,
            Monto_Propuesta,
            Numero_Operaciones,
            Valor_Propuesta,
            Fecha_Envio_Propuesta,
            Segunda_Reunion,
            Fecha_Segunda_Reunion,
            Estado_Cierre,
            Fecha_Cierre,
            Comentarios,
            Cuota_Reclutamiento,
            Garantia_Renuncia,
            Precio_Atraccion,
            Precio_Psicometria,
            Precio_RAL,
            Precio_INV,
			Precio_ESE
        FROM rh_Ventas_Prospectos
        WHERE ID=:ID)";

    protected $SQLupdateWork = "UPDATE rh_Ventas_Prospectos
        SET
            Nombre_Contacto=:Nombre_Contacto,
            Cargo_Contacto=:Cargo_Contacto,
            Correo_Contacto=:Correo_Contacto,
            Primera_Reunion=:Primera_Reunion,
            Fecha_Primera_Reunion=:Fecha_Primera_Reunion,
            Necesidad=:Necesidad,
            Servicio_Ofrecido=:Servicio_Ofrecido,
            Propuesta=:Propuesta,
            Monto_Propuesta=:Monto_Propuesta,
            Numero_Operaciones=:Numero_Operaciones,
            Valor_Propuesta=:Valor_Propuesta,
            Fecha_Envio_Propuesta=:Fecha_Envio_Propuesta,
            Segunda_Reunion=:Segunda_Reunion,
            Fecha_Segunda_Reunion=:Fecha_Segunda_Reunion,
            Estado_Cierre=:Estado_Cierre,
            Fecha_Cierre=:Fecha_Cierre,
            Comentarios=:Comentarios,
            Seguimiento_Ejecutivo=:Seguimiento_Ejecutivo,
            Estado_Contactacion=:Estado_Contactacion,
            Accion_Implementar=:Accion_Implementar
        WHERE ID=:ID";

    protected $SQLupdateCuotaReclutamiento = "UPDATE rh_Ventas_Prospectos
        SET
            Cuota_Reclutamiento=:Cuota_Reclutamiento,
            Garantia_Renuncia=:Garantia_Renuncia
        WHERE ID=:ID";


    protected $SQLgetProspectosReunionesHoy = "SELECT *
        FROM rh_Ventas_Prospectos
        WHERE
            Activo=1
            AND (CAST(Fecha_Primera_Reunion AS DATE) = CAST(getdate() AS DATE)
            OR CAST(Fecha_Segunda_Reunion AS DATE) = CAST(getdate() AS DATE))";

    protected $SQLgetProspectosReunionesHoyPorEjecutivo = "SELECT *
        FROM rh_Ventas_Prospectos
        WHERE
            Activo=1
            AND UPPER(Seguimiento_Ejecutivo)=:Seguimiento_Ejecutivo
            AND (CAST(Fecha_Primera_Reunion AS DATE) = CAST(getdate() AS DATE)
            OR CAST(Fecha_Segunda_Reunion AS DATE) = CAST(getdate() AS DATE))";

    protected $SQLupdatePrecioAtraccion = "UPDATE rh_Ventas_Prospectos
        SET
            Precio_Atraccion=:Precio_Atraccion
        WHERE ID=:ID";

    protected $SQLupdatePrecioPsicometria = "UPDATE rh_Ventas_Prospectos
        SET
            Precio_Psicometria=:Precio_Psicometria
        WHERE ID=:ID";

    protected $SQLupdatePreciosSA = "UPDATE rh_Ventas_Prospectos
        SET
            Precio_RAL=:Precio_RAL,
            Precio_INV=:Precio_INV,
			Precio_ESE=:Precio_ESE
        WHERE ID=:ID";

    protected $SQLgetAll = "SELECT *
        FROM rh_Ventas_Prospectos
        WHERE Activo=1
        ORDER BY ID DESC;";


    protected $SQLdelete = "UPDATE TOP(1) rh_Ventas_Prospectos
        SET Activo=0 WHERE ID=:ID";

    protected $SQLgetExcelDataReport = "SELECT
            CASE
                    WHEN a.Nombre_Ejecutivo IS NULL THEN 'No definido'
                    WHEN a.Nombre_Ejecutivo='' THEN 'No definido'
                    WHEN a.Nombre_Ejecutivo!='No definido' THEN CONCAT(b.first_name, ' ', b.last_name)
                    ELSE a.Nombre_Ejecutivo
            END AS Nombre_Ejecutivo,
            CASE
                    WHEN a.Seguimiento_Ejecutivo IS NULL THEN 'No definido'
                    WHEN a.Seguimiento_Ejecutivo='' THEN 'No definido'
                    WHEN a.Seguimiento_Ejecutivo!='No definido' THEN CONCAT(c.first_name, ' ', c.last_name)
                    ELSE a.Seguimiento_Ejecutivo
            END AS Seguimiento_Ejecutivo,
            a.Nombre_Empresa,
            a.Nombre_Contacto,
            a.Telefono_Contacto,
            a.Correo_Contacto,
            a.Pagina_Web_Empresa,
            a.Giro_Empresa,
            a.Cargo_Contacto,
            a.Mercado_Ubicacion,
            a.Canal_Contactacion,
            a.Folio_Campana,
            a.Mes_Primer_Contacto,
            a.Estado_Contactacion,
            a.Accion_Implementar,
            a.Primera_Reunion,
            a.Fecha_Primera_Reunion,
            a.Necesidad,
            a.Servicio_Ofrecido,
            a.Propuesta,
            a.Monto_Propuesta,
            a.Fecha_Envio_Propuesta,
            a.Segunda_Reunion,
            a.Fecha_Segunda_Reunion,
            a.Estado_Cierre,
            a.Fecha_Cierre,
            a.Comentarios,
            a.Numero_Operaciones,
            a.Valor_Propuesta
        FROM rh_Ventas_Prospectos a
        LEFT JOIN reclutamiento.dbo.users b ON a.Nombre_Ejecutivo=b.username
        LEFT JOIN reclutamiento.dbo.users c ON a.Seguimiento_Ejecutivo=c.username
        WHERE a.Activo=1";

    protected $SQLgetExcelDataReportByDate = "SELECT
            CASE
                    WHEN a.Nombre_Ejecutivo IS NULL THEN 'No definido'
                    WHEN a.Nombre_Ejecutivo='' THEN 'No definido'
                    WHEN a.Nombre_Ejecutivo!='No definido' THEN CONCAT(b.first_name, ' ', b.last_name)
                    ELSE a.Nombre_Ejecutivo
            END AS Nombre_Ejecutivo,
            CASE
                    WHEN a.Seguimiento_Ejecutivo IS NULL THEN 'No definido'
                    WHEN a.Seguimiento_Ejecutivo='' THEN 'No definido'
                    WHEN a.Seguimiento_Ejecutivo!='No definido' THEN CONCAT(c.first_name, ' ', c.last_name)
                    ELSE a.Seguimiento_Ejecutivo
            END AS Seguimiento_Ejecutivo,
            a.Nombre_Empresa,
            a.Nombre_Contacto,
            a.Telefono_Contacto,
            a.Correo_Contacto,
            a.Pagina_Web_Empresa,
            a.Giro_Empresa,
            a.Cargo_Contacto,
            a.Mercado_Ubicacion,
            a.Canal_Contactacion,
            a.Folio_Campana,
            a.Mes_Primer_Contacto,
            a.Estado_Contactacion,
            a.Accion_Implementar,
            a.Primera_Reunion,
            a.Fecha_Primera_Reunion,
            a.Necesidad,
            a.Servicio_Ofrecido,
            a.Propuesta,
            a.Monto_Propuesta,
            a.Fecha_Envio_Propuesta,
            a.Segunda_Reunion,
            a.Fecha_Segunda_Reunion,
            a.Estado_Cierre,
            a.Fecha_Cierre,
            a.Comentarios,
            a.Numero_Operaciones,
            a.Valor_Propuesta
        FROM rh_Ventas_Prospectos a
        LEFT JOIN reclutamiento.dbo.users b ON a.Nombre_Ejecutivo=b.username
        LEFT JOIN reclutamiento.dbo.users c ON a.Seguimiento_Ejecutivo=c.username
        WHERE
            Activo=1
            AND CONVERT(DATE, a.Fecha_Alta) BETWEEN :start_date AND :end_date";

    protected $SQLgetExcelDataReportByEjecutivo = "SELECT
            CASE
                    WHEN a.Nombre_Ejecutivo IS NULL THEN 'No definido'
                    WHEN a.Nombre_Ejecutivo='' THEN 'No definido'
                    WHEN a.Nombre_Ejecutivo!='No definido' THEN CONCAT(b.first_name, ' ', b.last_name)
                    ELSE a.Nombre_Ejecutivo
            END AS Nombre_Ejecutivo,
            CASE
                    WHEN a.Seguimiento_Ejecutivo IS NULL THEN 'No definido'
                    WHEN a.Seguimiento_Ejecutivo='' THEN 'No definido'
                    WHEN a.Seguimiento_Ejecutivo!='No definido' THEN CONCAT(c.first_name, ' ', c.last_name)
                    ELSE a.Seguimiento_Ejecutivo
            END AS Seguimiento_Ejecutivo,
            a.Nombre_Empresa,
            a.Nombre_Contacto,
            a.Telefono_Contacto,
            a.Correo_Contacto,
            a.Pagina_Web_Empresa,
            a.Giro_Empresa,
            a.Cargo_Contacto,
            a.Mercado_Ubicacion,
            a.Canal_Contactacion,
            a.Folio_Campana,
            a.Mes_Primer_Contacto,
            a.Estado_Contactacion,
            a.Accion_Implementar,
            a.Primera_Reunion,
            a.Fecha_Primera_Reunion,
            a.Necesidad,
            a.Servicio_Ofrecido,
            a.Propuesta,
            a.Monto_Propuesta,
            a.Fecha_Envio_Propuesta,
            a.Segunda_Reunion,
            a.Fecha_Segunda_Reunion,
            a.Estado_Cierre,
            a.Fecha_Cierre,
            a.Comentarios,
            a.Numero_Operaciones,
            a.Valor_Propuesta,
			a.Califica
        FROM rh_Ventas_Prospectos a
        LEFT JOIN reclutamiento.dbo.users b ON a.Nombre_Ejecutivo=b.username
        LEFT JOIN reclutamiento.dbo.users c ON a.Seguimiento_Ejecutivo=c.username
        WHERE ((:Nombre = 'celinaramos' OR :Seguimiento = 'celinaramos')
			OR (a.Nombre_Ejecutivo = :Nombre_Ejecutivo OR a.Seguimiento_Ejecutivo = :Seguimiento_Ejecutivo))
        AND		a.Activo=1";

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

    public function getNombre_Empresa()
    {
        return $this->Nombre_Empresa;
    }

    public function setNombre_Empresa($Nombre_Empresa)
    {
        $this->Nombre_Empresa = $Nombre_Empresa;
    }

    public function getGiro_Empresa()
    {
        return $this->Giro_Empresa;
    }

    public function setGiro_Empresa($Giro_Empresa)
    {
        $this->Giro_Empresa = $Giro_Empresa;
    }

    public function getFecha_Alta()
    {
        return $this->Fecha_Alta;
    }

    public function setFecha_Alta($Fecha_Alta)
    {
        $this->Fecha_Alta = $Fecha_Alta;
    }

    public function getNombre_Contacto()
    {
        return $this->Nombre_Contacto;
    }

    public function setNombre_Contacto($Nombre_Contacto)
    {
        $this->Nombre_Contacto = $Nombre_Contacto;
    }

    public function getCargo_Contacto()
    {
        return $this->Cargo_Contacto;
    }

    public function setCargo_Contacto($Cargo_Contacto)
    {
        $this->Cargo_Contacto = $Cargo_Contacto;
    }

    public function getCorreo_Contacto()
    {
        return $this->Correo_Contacto;
    }

    public function setCorreo_Contacto($Correo_Contacto)
    {
        $this->Correo_Contacto = $Correo_Contacto;
    }

    public function getTelefono_Contacto()
    {
        return $this->Telefono_Contacto;
    }

    public function setTelefono_Contacto($Telefono_Contacto)
    {
        $this->Telefono_Contacto = $Telefono_Contacto;
    }

    public function getMercado_Ubicacion()
    {
        return $this->Mercado_Ubicacion;
    }

    public function setMercado_Ubicacion($Mercado_Ubicacion)
    {
        $this->Mercado_Ubicacion = $Mercado_Ubicacion;
    }

    public function getPagina_Web_Empresa()
    {
        return $this->Pagina_Web_Empresa;
    }

    public function setPagina_Web_Empresa($Pagina_Web_Empresa)
    {
        $this->Pagina_Web_Empresa = $Pagina_Web_Empresa;
    }

    public function getNombre_Ejecutivo()
    {
        return $this->Nombre_Ejecutivo;
    }

    public function setNombre_Ejecutivo($Nombre_Ejecutivo)
    {
        $this->Nombre_Ejecutivo = $Nombre_Ejecutivo;
    }

    public function getSeguimiento_Ejecutivo()
    {
        return $this->Seguimiento_Ejecutivo;
    }

    public function setSeguimiento_Ejecutivo($Seguimiento_Ejecutivo)
    {
        $this->Seguimiento_Ejecutivo = $Seguimiento_Ejecutivo;
    }

    public function getFolio_Campana()
    {
        return $this->Folio_Campana;
    }

    public function setFolio_Campana($Folio_Campana)
    {
        $this->Folio_Campana = $Folio_Campana;
    }

    public function getCanal_Contactacion()
    {
        return $this->Canal_Contactacion;
    }

    public function setCanal_Contactacion($Canal_Contactacion)
    {
        $this->Canal_Contactacion = $Canal_Contactacion;
    }

    public function getMes_Primer_Contacto()
    {
        return $this->Mes_Primer_Contacto;
    }

    public function setMes_Primer_Contacto($Mes_Primer_Contacto)
    {
        $this->Mes_Primer_Contacto = $Mes_Primer_Contacto;
    }

    public function getEstado_Contactacion()
    {
        return $this->Estado_Contactacion;
    }

    public function setEstado_Contactacion($Estado_Contactacion)
    {
        $this->Estado_Contactacion = $Estado_Contactacion;
    }

    public function getAccion_Implementar()
    {
        return $this->Accion_Implementar;
    }

    public function setAccion_Implementar($Accion_Implementar)
    {
        $this->Accion_Implementar = $Accion_Implementar;
    }

    public function getPrimera_Reunion()
    {
        return $this->Primera_Reunion;
    }

    public function setPrimera_Reunion($Primera_Reunion)
    {
        $this->Primera_Reunion = $Primera_Reunion;
    }

    public function getFecha_Primera_Reunion()
    {
        return $this->Fecha_Primera_Reunion;
    }

    public function setFecha_Primera_Reunion($Fecha_Primera_Reunion)
    {
        if ($Fecha_Primera_Reunion == '') {
            $this->Fecha_Primera_Reunion = null;
        } else {
            $this->Fecha_Primera_Reunion = date('Y-m-d H:i:s', strtotime($Fecha_Primera_Reunion));
        }
    }

    public function getNecesidad()
    {
        return $this->Necesidad;
    }

    public function setNecesidad($Necesidad)
    {
        $this->Necesidad = $Necesidad;
    }

    public function getServicio_Ofrecido()
    {
        return $this->Servicio_Ofrecido;
    }

    public function setServicio_Ofrecido($Servicio_Ofrecido)
    {
        $this->Servicio_Ofrecido = $Servicio_Ofrecido;
    }

    public function getPropuesta()
    {
        return $this->Propuesta;
    }

    public function setPropuesta($Propuesta)
    {
        $this->Propuesta = $Propuesta;
    }

    public function getMonto_Propuesta()
    {
        return $this->Monto_Propuesta;
    }

    public function setMonto_Propuesta($Monto_Propuesta)
    {
        $this->Monto_Propuesta = $Monto_Propuesta;
    }

    public function getNumero_Operaciones()
    {
        return $this->Numero_Operaciones;
    }

    public function setNumero_Operaciones($Numero_Operaciones)
    {
        $this->Numero_Operaciones = $Numero_Operaciones;
    }

    public function getValor_Propuesta()
    {
        return $this->Valor_Propuesta;
    }

    public function setValor_Propuesta($Valor_Propuesta)
    {
        $this->Valor_Propuesta = $Valor_Propuesta;
    }

    public function getFecha_Envio_Propuesta()
    {
        return $this->Fecha_Envio_Propuesta;
    }

    public function setFecha_Envio_Propuesta($Fecha_Envio_Propuesta)
    {
        if ($Fecha_Envio_Propuesta == '') {
            $this->Fecha_Envio_Propuesta = null;
        } else {
            $this->Fecha_Envio_Propuesta = date('Y-m-d H:i:s', strtotime($Fecha_Envio_Propuesta));
        }
    }

    public function getSegunda_Reunion()
    {
        return $this->Segunda_Reunion;
    }

    public function setSegunda_Reunion($Segunda_Reunion)
    {
        $this->Segunda_Reunion = $Segunda_Reunion;
    }

    public function getFecha_Segunda_Reunion()
    {
        return $this->Fecha_Segunda_Reunion;
    }

    public function setFecha_Segunda_Reunion($Fecha_Segunda_Reunion)
    {
        if ($Fecha_Segunda_Reunion == '') {
            $this->Fecha_Segunda_Reunion = null;
        } else {
            $this->Fecha_Segunda_Reunion = date('Y-m-d H:i:s', strtotime($Fecha_Segunda_Reunion));
        }
    }

    public function getEstado_Cierre()
    {
        return $this->Estado_Cierre;
    }

    public function setEstado_Cierre($Estado_Cierre)
    {
        $this->Estado_Cierre = $Estado_Cierre;
    }

    public function getFecha_Cierre()
    {
        return $this->Fecha_Cierre;
    }

    public function setFecha_Cierre($Fecha_Cierre)
    {
        if ($Fecha_Cierre == '') {
            $this->Fecha_Cierre = null;
        } else {
            $this->Fecha_Cierre = date('Y-m-d H:i:s', strtotime($Fecha_Cierre));
        }
    }

    public function getComentarios()
    {
        return $this->Comentarios;
    }

    public function setComentarios($Comentarios)
    {
        $this->Comentarios = $Comentarios;
    }

    public function getCuota_Reclutamiento()
    {
        return $this->Cuota_Reclutamiento;
    }

    public function setCuota_Reclutamiento($Cuota_Reclutamiento)
    {
        $this->Cuota_Reclutamiento = $Cuota_Reclutamiento;
    }

    public function getGarantia_Renuncia()
    {
        return $this->Garantia_Renuncia;
    }

    public function setGarantia_Renuncia($Garantia_Renuncia)
    {
        $this->Garantia_Renuncia = $Garantia_Renuncia;
    }

    public function getPrecio_Atraccion()
    {
        return $this->Precio_Atraccion;
    }

    public function setPrecio_Atraccion($Precio_Atraccion)
    {
        $this->Precio_Atraccion = $Precio_Atraccion;
    }

    public function getPrecio_Psicometria()
    {
        return $this->Precio_Psicometria;
    }

    public function setPrecio_Psicometria($Precio_Psicometria)
    {
        $this->Precio_Psicometria = $Precio_Psicometria;
    }

    public function getPrecio_RAL()
    {
        return $this->Precio_RAL;
    }

    public function setPrecio_RAL($Precio_RAL)
    {
        $this->Precio_RAL = $Precio_RAL;
    }

    public function getPrecio_INV()
    {
        return $this->Precio_INV;
    }

    public function setPrecio_INV($Precio_INV)
    {
        $this->Precio_INV = $Precio_INV;
    }
	
	public function getPrecio_ESE(){
		return $this->Precio_ESE;
	}

	public function setPrecio_ESE($Precio_ESE){
		$this->Precio_ESE = $Precio_ESE;
	}
	
	public function getSeguimiento(){
		return $this->Seguimiento;
	}

	public function setSeguimiento($Seguimiento){
		$this->Seguimiento = $Seguimiento;
	}

	public function getFecha_Seguimiento(){
		return $this->Fecha_Seguimiento;
	}

	public function setFecha_Seguimiento($Fecha_Seguimiento){
		$this->Fecha_Seguimiento = $Fecha_Seguimiento;
	}
	public function getValor_Servicio(){
		return $this->Valor_Servicio;
	}

	public function setValor_Servicio($Valor_Servicio){
		$this->Valor_Servicio = $Valor_Servicio;
	}

	public function getTamanio(){
		return $this->Tamanio;
	}

	public function setTamanio($Tamanio){
		$this->Tamanio = $Tamanio;
	}

	public function getMotivo_Segunda_Reunion(){
		return $this->Motivo_Segunda_Reunion;
	}
	public function getCalifica(){
		return $this->Califica;
	}

	public function setCalifica($Califica){
		$this->Califica = $Califica;
	}
	public function setMotivo_Segunda_Reunion($Motivo_Segunda_Reunion){
		$this->Motivo_Segunda_Reunion = $Motivo_Segunda_Reunion;
	}
   public function getFecha_contacto(){
		return $this->fecha_contacto;
	}

	public function setFecha_contacto($fecha_contacto){
		$this->fecha_contacto = $fecha_contacto;
	}
    public function getOne()
    {
        $id = $this->getID();
        $stmt = $this->db->prepare($this->SQLgetOne);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();

        $fetch = $stmt->fetchObject();
        return $fetch;
    }

    public function getTotalProspectosMesActual()
    {
        $stmt = $this->db->prepare($this->SQLgetTotalProspectosMesActual);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }

    public function getTotalProspectosMesesAnteriores()
    {
        $stmt = $this->db->prepare($this->SQLgetTotalProspectosMesesAnteriores);
        $stmt->execute();
        $fetch = $stmt->fetchObject();
        return $fetch->total;
    }

    public function getAll()
    {
        $stmt = $this->db->prepare($this->SQLgetAll);
        $stmt->execute();
        $prospectos = $stmt->fetchAll();
        return $prospectos;
    }

    public function getProspectosPorEjecutivo()
    {
        $Nombre_Ejecutivo = $this->getNombre_Ejecutivo();
        $Seguimiento_Ejecutivo = $this->getSeguimiento_Ejecutivo();
        $stmt = $this->db->prepare($this->SQLgetProspectosPorEjecutivo);
        $stmt->bindParam(":Nombre_Ejecutivo", $Nombre_Ejecutivo, PDO::PARAM_STR);
        $stmt->bindParam(":Seguimiento_Ejecutivo", $Seguimiento_Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $prospectos = $stmt->fetchAll();
        return $prospectos;
    }

    public function getProspectosReunionesHoy(){
        $stmt = $this->db->prepare($this->SQLgetProspectosReunionesHoy);
        $stmt->execute();
        $prospectos = $stmt->fetchAll();
        return $prospectos;
    }

    public function getProspectosReunionesHoyPorEjecutivo(){
        $Seguimiento_Ejecutivo = $this->getSeguimiento_Ejecutivo();
        $stmt = $this->db->prepare($this->SQLgetProspectosReunionesHoyPorEjecutivo);
        $stmt->bindParam(":Seguimiento_Ejecutivo", $Seguimiento_Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();
        $prospectos = $stmt->fetchAll();
        return $prospectos;
    }

    public function create()
    {
        $result = false;

        $Nombre_Empresa = $this->getNombre_Empresa();
        $Giro_Empresa = $this->getGiro_Empresa();
        // $Fecha_Alta = $this->getFecha_Alta();
        $Nombre_Contacto = $this->getNombre_Contacto();
        $Cargo_Contacto = $this->getCargo_Contacto();
        $Correo_Contacto = $this->getCorreo_Contacto();
        $Telefono_Contacto = $this->getTelefono_Contacto();
        $Mercado_Ubicacion = $this->getMercado_Ubicacion();
        $Pagina_Web_Empresa = $this->getPagina_Web_Empresa();
        $Nombre_Ejecutivo = $this->getNombre_Ejecutivo();
        $Seguimiento_Ejecutivo = $this->getSeguimiento_Ejecutivo();
        $Folio_Campana = $this->getFolio_Campana();
        $Canal_Contactacion = $this->getCanal_Contactacion();
        $Mes_Primer_Contacto = $this->getMes_Primer_Contacto();
        $Estado_Contactacion = $this->getEstado_Contactacion();
        $Accion_Implementar = $this->getAccion_Implementar();
        $Primera_Reunion = $this->getPrimera_Reunion();
        $Fecha_Primera_Reunion = $this->getFecha_Primera_Reunion();
        $Necesidad = $this->getNecesidad();
        $Servicio_Ofrecido = $this->getServicio_Ofrecido();
        $Propuesta = $this->getPropuesta();
        $Monto_Propuesta = $this->getMonto_Propuesta();
        $Numero_Operaciones = $this->getNumero_Operaciones();
        $Valor_Propuesta = $this->getValor_Propuesta();
        $Fecha_Envio_Propuesta = $this->getFecha_Envio_Propuesta();
        $Segunda_Reunion = $this->getSegunda_Reunion();
        $Fecha_Segunda_Reunion = $this->getFecha_Segunda_Reunion();
        $Estado_Cierre = $this->getEstado_Cierre();
        $Fecha_Cierre = $this->getFecha_Cierre();
        $Comentarios = $this->getComentarios();
$Valor_Servicio = $this->getValor_Servicio();
        $Tamanio= $this-> getTamanio();
        $Motivo_Segunda_Reunion= $this-> getMotivo_Segunda_Reunion();
		        $Califica= $this-> getCalifica();
        $fecha_contacto=$this->getFecha_contacto();

        $stmt = $this->db->prepare($this->SQLcreate);
		
		
        $stmt->bindParam(":Nombre_Empresa", $Nombre_Empresa, PDO::PARAM_STR);
        $stmt->bindParam(":Giro_Empresa", $Giro_Empresa, PDO::PARAM_STR);
        // $stmt->bindParam(":Fecha_Alta", $Fecha_Alta, PDO::PARAM_STR);
        $stmt->bindParam(":Nombre_Contacto", $Nombre_Contacto, PDO::PARAM_STR);
        $stmt->bindParam(":Cargo_Contacto", $Cargo_Contacto, PDO::PARAM_STR);
        $stmt->bindParam(":Correo_Contacto", $Correo_Contacto, PDO::PARAM_STR);
        $stmt->bindParam(":Telefono_Contacto", $Telefono_Contacto, PDO::PARAM_STR);
        $stmt->bindParam(":Mercado_Ubicacion", $Mercado_Ubicacion, PDO::PARAM_STR);
        $stmt->bindParam(":Pagina_Web_Empresa", $Pagina_Web_Empresa, PDO::PARAM_STR);
        $stmt->bindParam(":Nombre_Ejecutivo", $Nombre_Ejecutivo, PDO::PARAM_STR);
        $stmt->bindParam(":Seguimiento_Ejecutivo", $Seguimiento_Ejecutivo, PDO::PARAM_STR);
        $stmt->bindParam(":Folio_Campana", $Folio_Campana, PDO::PARAM_STR);
        $stmt->bindParam(":Canal_Contactacion", $Canal_Contactacion, PDO::PARAM_STR);
        $stmt->bindParam(":Mes_Primer_Contacto", $Mes_Primer_Contacto, PDO::PARAM_STR);
        $stmt->bindParam(":Estado_Contactacion", $Estado_Contactacion, PDO::PARAM_STR);
        $stmt->bindParam(":Accion_Implementar", $Accion_Implementar, PDO::PARAM_STR);
        $stmt->bindParam(":Primera_Reunion", $Primera_Reunion, PDO::PARAM_STR);
        $stmt->bindParam(":Fecha_Primera_Reunion", $Fecha_Primera_Reunion, PDO::PARAM_STR);
        $stmt->bindParam(":Necesidad", $Necesidad, PDO::PARAM_STR);
        $stmt->bindParam(":Servicio_Ofrecido", $Servicio_Ofrecido, PDO::PARAM_STR);
        $stmt->bindParam(":Propuesta", $Propuesta, PDO::PARAM_STR);
        $stmt->bindParam(":Monto_Propuesta", $Monto_Propuesta, PDO::PARAM_INT);
        $stmt->bindParam(":Numero_Operaciones", $Numero_Operaciones, PDO::PARAM_INT);
        $stmt->bindParam(":Valor_Propuesta", $Valor_Propuesta, PDO::PARAM_INT);
        $stmt->bindParam(":Fecha_Envio_Propuesta", $Fecha_Envio_Propuesta, PDO::PARAM_STR);
        $stmt->bindParam(":Segunda_Reunion", $Segunda_Reunion, PDO::PARAM_STR);
        $stmt->bindParam(":Fecha_Segunda_Reunion", $Fecha_Segunda_Reunion, PDO::PARAM_STR);
        $stmt->bindParam(":Estado_Cierre", $Estado_Cierre, PDO::PARAM_STR);
        $stmt->bindParam(":Fecha_Cierre", $Fecha_Cierre, PDO::PARAM_STR);
        $stmt->bindParam(":Comentarios", $Comentarios, PDO::PARAM_STR);
		$stmt->bindParam(":Valor_Servicio", $Valor_Servicio, PDO::PARAM_STR);
        $stmt->bindParam(":Tamanio", $Tamanio, PDO::PARAM_STR);
        $stmt->bindParam(":Motivo_Segunda_Reunion", $Motivo_Segunda_Reunion, PDO::PARAM_STR);
        $stmt->bindParam(":Califica", $Califica, PDO::PARAM_STR);
        $stmt->bindParam(":fecha_contacto", $fecha_contacto, PDO::PARAM_STR);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
			$lastID = $this->db->lastInsertId();
            $this->setID($lastID);
        }
        return $result;
    }

    public function update()
    {
        $result = false;

        $ID = $this->getID();
        $Nombre_Empresa = $this->getNombre_Empresa();
        $Giro_Empresa = $this->getGiro_Empresa();
        $Fecha_Alta = $this->getFecha_Alta();
        $Nombre_Contacto = $this->getNombre_Contacto();
        $Cargo_Contacto = $this->getCargo_Contacto();
        $Correo_Contacto = $this->getCorreo_Contacto();
        $Telefono_Contacto = $this->getTelefono_Contacto();
        $Mercado_Ubicacion = $this->getMercado_Ubicacion();
        $Pagina_Web_Empresa = $this->getPagina_Web_Empresa();
        $Nombre_Ejecutivo = $this->getNombre_Ejecutivo();
        $Seguimiento_Ejecutivo = $this->getSeguimiento_Ejecutivo();
        $Folio_Campana = $this->getFolio_Campana();
        $Canal_Contactacion = $this->getCanal_Contactacion();
        $Mes_Primer_Contacto = $this->getMes_Primer_Contacto();
        $Estado_Contactacion = $this->getEstado_Contactacion();
        $Accion_Implementar = $this->getAccion_Implementar();
        $Primera_Reunion = $this->getPrimera_Reunion();
        $Fecha_Primera_Reunion = $this->getFecha_Primera_Reunion();
        $Necesidad = $this->getNecesidad();
        $Servicio_Ofrecido = $this->getServicio_Ofrecido();
        $Propuesta = $this->getPropuesta();
        $Monto_Propuesta = $this->getMonto_Propuesta();
        $Numero_Operaciones = $this->getNumero_Operaciones();
        $Valor_Propuesta = $this->getValor_Propuesta();
        $Fecha_Envio_Propuesta = $this->getFecha_Envio_Propuesta();
        $Segunda_Reunion = $this->getSegunda_Reunion();
        $Fecha_Segunda_Reunion = $this->getFecha_Segunda_Reunion();
        $Estado_Cierre = $this->getEstado_Cierre();
        $Fecha_Cierre = $this->getFecha_Cierre();
        $Comentarios = $this->getComentarios();
		 $Valor_Servicio = $this->getValor_Servicio();
        $Tamanio= $this-> getTamanio();
        $Motivo_Segunda_Reunion= $this-> getMotivo_Segunda_Reunion();
		        $Califica= $this-> getCalifica();
        $fecha_contacto=$this->getFecha_contacto();

        $stmt = $this->db->prepare($this->SQLupdate);
        $stmt->bindParam(":ID", $ID, PDO::PARAM_INT);
        $stmt->bindParam(":Nombre_Empresa", $Nombre_Empresa, PDO::PARAM_STR);
        $stmt->bindParam(":Giro_Empresa", $Giro_Empresa, PDO::PARAM_STR);
        $stmt->bindParam(":Fecha_Alta", $Fecha_Alta, PDO::PARAM_STR);
        $stmt->bindParam(":Nombre_Contacto", $Nombre_Contacto, PDO::PARAM_STR);
        $stmt->bindParam(":Cargo_Contacto", $Cargo_Contacto, PDO::PARAM_STR);
        $stmt->bindParam(":Correo_Contacto", $Correo_Contacto, PDO::PARAM_STR);
        $stmt->bindParam(":Mercado_Ubicacion", $Mercado_Ubicacion, PDO::PARAM_STR);
        $stmt->bindParam(":Telefono_Contacto", $Telefono_Contacto, PDO::PARAM_STR);
        $stmt->bindParam(":Pagina_Web_Empresa", $Pagina_Web_Empresa, PDO::PARAM_STR);
        $stmt->bindParam(":Nombre_Ejecutivo", $Nombre_Ejecutivo, PDO::PARAM_STR);
        $stmt->bindParam(":Seguimiento_Ejecutivo", $Seguimiento_Ejecutivo, PDO::PARAM_STR);
        $stmt->bindParam(":Folio_Campana", $Folio_Campana, PDO::PARAM_STR);
        $stmt->bindParam(":Canal_Contactacion", $Canal_Contactacion, PDO::PARAM_STR);
        $stmt->bindParam(":Mes_Primer_Contacto", $Mes_Primer_Contacto, PDO::PARAM_STR);
        $stmt->bindParam(":Estado_Contactacion", $Estado_Contactacion, PDO::PARAM_STR);
        $stmt->bindParam(":Accion_Implementar", $Accion_Implementar, PDO::PARAM_STR);
        $stmt->bindParam(":Primera_Reunion", $Primera_Reunion, PDO::PARAM_STR);
        $stmt->bindParam(":Fecha_Primera_Reunion", $Fecha_Primera_Reunion, PDO::PARAM_STR);
        $stmt->bindParam(":Necesidad", $Necesidad, PDO::PARAM_STR);
        $stmt->bindParam(":Servicio_Ofrecido", $Servicio_Ofrecido, PDO::PARAM_STR);
        $stmt->bindParam(":Propuesta", $Propuesta, PDO::PARAM_STR);
        $stmt->bindParam(":Monto_Propuesta", $Monto_Propuesta, PDO::PARAM_INT);
        $stmt->bindParam(":Numero_Operaciones", $Numero_Operaciones, PDO::PARAM_INT);
        $stmt->bindParam(":Valor_Propuesta", $Valor_Propuesta, PDO::PARAM_INT);
        $stmt->bindParam(":Fecha_Envio_Propuesta", $Fecha_Envio_Propuesta, PDO::PARAM_STR);
        $stmt->bindParam(":Segunda_Reunion", $Segunda_Reunion, PDO::PARAM_STR);
        $stmt->bindParam(":Fecha_Segunda_Reunion", $Fecha_Segunda_Reunion, PDO::PARAM_STR);
        $stmt->bindParam(":Estado_Cierre", $Estado_Cierre, PDO::PARAM_STR);
        $stmt->bindParam(":Fecha_Cierre", $Fecha_Cierre, PDO::PARAM_STR);
        $stmt->bindParam(":Comentarios", $Comentarios, PDO::PARAM_STR);
		  $stmt->bindParam(":Valor_Servicio", $Valor_Servicio, PDO::PARAM_STR);
        $stmt->bindParam(":Tamanio", $Tamanio, PDO::PARAM_STR);
        $stmt->bindParam(":Motivo_Segunda_Reunion", $Motivo_Segunda_Reunion, PDO::PARAM_STR);
              $stmt->bindParam(":Califica", $Califica, PDO::PARAM_STR);
        $stmt->bindParam(":fecha_contacto", $fecha_contacto, PDO::PARAM_STR);

        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
        }

        return $result;
    }

    public function createProspectoByWork(){
        $result = false;

        $id = $this->getID();
        $stmt = $this->db->prepare($this->SQLcreateProspectoByWork);
        $stmt->bindParam(":ID", $id, PDO::PARAM_INT);
        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
            $lastID = $this->db->lastInsertId();
            return $lastID;
        }
        return $result;
    }

    public function updateWork()
    {
        $result = false;

        $ID = $this->getID();
        $Nombre_Contacto = $this->getNombre_Contacto();
        $Cargo_Contacto = $this->getCargo_Contacto();
        $Correo_Contacto = $this->getCorreo_Contacto();
        $Primera_Reunion = $this->getPrimera_Reunion();
        $Fecha_Primera_Reunion = $this->getFecha_Primera_Reunion();
        $Necesidad = $this->getNecesidad();
        $Servicio_Ofrecido = $this->getServicio_Ofrecido();
        $Propuesta = $this->getPropuesta();
        $Monto_Propuesta = $this->getMonto_Propuesta();
        $Numero_Operaciones = $this->getNumero_Operaciones();
        $Valor_Propuesta = $this->getValor_Propuesta();
        $Fecha_Envio_Propuesta = $this->getFecha_Envio_Propuesta();
        $Segunda_Reunion = $this->getSegunda_Reunion();
        $Fecha_Segunda_Reunion = $this->getFecha_Segunda_Reunion();
        $Estado_Cierre = $this->getEstado_Cierre();
        $Fecha_Cierre = $this->getFecha_Cierre();
        $Comentarios = $this->getComentarios();
        $Seguimiento_Ejecutivo = $this->getSeguimiento_Ejecutivo();
        $Estado_Contactacion = $this->getEstado_Contactacion();
        $Accion_Implementar = $this->getAccion_Implementar();

        $stmt = $this->db->prepare($this->SQLupdateWork);
        $stmt->bindParam(":ID", $ID, PDO::PARAM_INT);
        $stmt->bindParam(":Nombre_Contacto", $Nombre_Contacto, PDO::PARAM_STR);
        $stmt->bindParam(":Cargo_Contacto", $Cargo_Contacto, PDO::PARAM_STR);
        $stmt->bindParam(":Correo_Contacto", $Correo_Contacto, PDO::PARAM_STR);
        $stmt->bindParam(":Primera_Reunion", $Primera_Reunion, PDO::PARAM_STR);
        $stmt->bindParam(":Fecha_Primera_Reunion", $Fecha_Primera_Reunion, PDO::PARAM_STR);
        $stmt->bindParam(":Necesidad", $Necesidad, PDO::PARAM_STR);
        $stmt->bindParam(":Servicio_Ofrecido", $Servicio_Ofrecido, PDO::PARAM_STR);
        $stmt->bindParam(":Propuesta", $Propuesta, PDO::PARAM_STR);
        $stmt->bindParam(":Monto_Propuesta", $Monto_Propuesta, PDO::PARAM_INT);
        $stmt->bindParam(":Numero_Operaciones", $Numero_Operaciones, PDO::PARAM_INT);
        $stmt->bindParam(":Valor_Propuesta", $Valor_Propuesta, PDO::PARAM_INT);
        $stmt->bindParam(":Fecha_Envio_Propuesta", $Fecha_Envio_Propuesta, PDO::PARAM_STR);
        $stmt->bindParam(":Segunda_Reunion", $Segunda_Reunion, PDO::PARAM_STR);
        $stmt->bindParam(":Fecha_Segunda_Reunion", $Fecha_Segunda_Reunion, PDO::PARAM_STR);
        $stmt->bindParam(":Estado_Cierre", $Estado_Cierre, PDO::PARAM_STR);
        $stmt->bindParam(":Fecha_Cierre", $Fecha_Cierre, PDO::PARAM_STR);
        $stmt->bindParam(":Comentarios", $Comentarios, PDO::PARAM_STR);
        $stmt->bindParam(":Seguimiento_Ejecutivo", $Seguimiento_Ejecutivo, PDO::PARAM_STR);
        $stmt->bindParam(":Estado_Contactacion", $Estado_Contactacion, PDO::PARAM_STR);
        $stmt->bindParam(":Accion_Implementar", $Accion_Implementar, PDO::PARAM_STR);
        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
        }

        return $result;
    }

    public function updateCuotaReclutamiento()
    {
        $result = false;

        $ID = $this->getID();
        $cuotaReclutamiento = $this->getCuota_Reclutamiento();
        $garantiaRenuncia = $this->getGarantia_Renuncia();

        $stmt = $this->db->prepare($this->SQLupdateCuotaReclutamiento);
        $stmt->bindParam(":ID", $ID, PDO::PARAM_INT);
        $stmt->bindParam(":Cuota_Reclutamiento", $cuotaReclutamiento, PDO::PARAM_INT);
        $stmt->bindParam(":Garantia_Renuncia", $garantiaRenuncia, PDO::PARAM_STR);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }

        return $result;
    }

    public function updatePrecioAtraccion()
    {

        $result = false;

        $id = $this->getID();
        $precio = $this->getPrecio_Atraccion();

        $stmt = $this->db->prepare($this->SQLupdatePrecioAtraccion);
        $stmt->bindParam(":ID", $id, PDO::PARAM_INT);
        $stmt->bindParam(":Precio_Atraccion", $precio, PDO::PARAM_STR);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }

        return $result;
    }

    public function updatePrecioPsicometria()
    {

        $result = false;

        $id = $this->getID();
        $precio = $this->getPrecio_Psicometria();

        $stmt = $this->db->prepare($this->SQLupdatePrecioPsicometria);
        $stmt->bindParam(":ID", $id, PDO::PARAM_INT);
        $stmt->bindParam(":Precio_Psicometria", $precio, PDO::PARAM_STR);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }

        return $result;
    }

    public function updatePreciosSA()
    {

        $result = false;

        $id = $this->getID();
        $ral = $this->getPrecio_RAL();
        $inv = $this->getPrecio_INV();
        $ese = $this->getPrecio_ESE();

        $stmt = $this->db->prepare($this->SQLupdatePreciosSA);
        $stmt->bindParam(":ID", $id, PDO::PARAM_INT);
        $stmt->bindParam(":Precio_RAL", $ral, PDO::PARAM_STR);
        $stmt->bindParam(":Precio_INV", $inv, PDO::PARAM_STR);
        $stmt->bindParam(":Precio_ESE", $ese, PDO::PARAM_STR);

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

        $stmt = $this->db->prepare($this->SQLdelete);
        $stmt->bindParam(":ID", $ID, PDO::PARAM_INT);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }

        return $result;
    }

    public function getExcelDataReport()
    {
        $stmt = $this->db->prepare($this->SQLgetExcelDataReport);
        $stmt->execute();
        $prospectos = $stmt->fetchAll();
        return $prospectos;
    }

    public function getExcelDataReportByDate($start_date, $end_date)
    {
        $stmt = $this->db->prepare($this->SQLgetExcelDataReportByDate);
        $stmt->bindParam(":start_date", $start_date, PDO::PARAM_STR);
        $stmt->bindParam(":end_date", $end_date, PDO::PARAM_STR);
        $stmt->execute();
        $prospectos = $stmt->fetchAll();
        return $prospectos;
    }

    public function getExcelDataReportByEjecutivo()
    {
        $Nombre_Ejecutivo = $this->getNombre_Ejecutivo();
        $Seguimiento_Ejecutivo = $this->getSeguimiento_Ejecutivo();

        $stmt = $this->db->prepare($this->SQLgetExcelDataReportByEjecutivo);
        $stmt->bindParam(":Nombre_Ejecutivo", $Nombre_Ejecutivo, PDO::PARAM_STR);
        $stmt->bindParam(":Seguimiento_Ejecutivo", $Seguimiento_Ejecutivo, PDO::PARAM_STR);
		$stmt->bindParam(":Nombre", $Nombre_Ejecutivo, PDO::PARAM_STR);
        $stmt->bindParam(":Seguimiento", $Seguimiento_Ejecutivo, PDO::PARAM_STR);
        $stmt->execute();

        $prospectos = $stmt->fetchAll();
        return $prospectos;
    }
	
	public function getPospectosSeguimeinto()
    {
		$procedure = "sp_Prospectos_Seguimiento";

        $stmt = $this->db->prepare("{CALL $procedure}");
		
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }

    public function updateSeguimiento(){

        $result = false;

        $id = $this->getID();
        $Seguimiento = $this->getSeguimiento();
        $Fecha_Seguimiento = $this->getFecha_Seguimiento();

        if ($Seguimiento == 7) {
            $stmt = $this->db->prepare("UPDATE  rh_Ventas_Prospectos
                                        SET     Seguimiento = :Seguimiento,
                                                Fecha_Seguimiento = :Fecha_Seguimiento,
                                                Estado_Cierre = 'Nurturing'
                                        WHERE   ID = :ID");
        } else {
            $stmt = $this->db->prepare("UPDATE  rh_Ventas_Prospectos
                                        SET     Seguimiento = :Seguimiento,
                                                Fecha_Seguimiento = :Fecha_Seguimiento
                                        WHERE   ID = :ID");
        }
        $stmt->bindParam(":ID", $id, PDO::PARAM_STR);
        $stmt->bindParam(":Seguimiento", $Seguimiento, PDO::PARAM_INT);
        $stmt->bindParam(":Fecha_Seguimiento", $Fecha_Seguimiento, PDO::PARAM_INT);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }

        return $result;
    }
	   
	public function updateEmpresaProspecto($id,$id_empresa){
        
        $result = false;
        $stmt = $this->db->prepare("UPDATE rh_Ventas_Prospectos SET Empresa=:Empresa WHERE ID=:ID");

$stmt->bindParam(":ID", $id, PDO::PARAM_INT);
$stmt->bindParam(":Empresa", $id_empresa, PDO::PARAM_INT);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }

        return $result;


    }

    public function updateClienteProspecto($id,$id_cliente){
        
        $result = false;
        $stmt = $this->db->prepare("UPDATE rh_Ventas_Prospectos SET Cliente=:Cliente WHERE ID=:ID");

$stmt->bindParam(":ID", $id, PDO::PARAM_INT);
$stmt->bindParam(":Cliente", $id_cliente, PDO::PARAM_INT);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }

        return $result;


    }

    public function updateReclutamientoProspecto($id,$id_reclutamiento){
        
        $result = false;
        $stmt = $this->db->prepare("UPDATE rh_Ventas_Prospectos SET Reclutamiento=:reclutamiento WHERE ID=:ID");

$stmt->bindParam(":ID", $id, PDO::PARAM_INT);
$stmt->bindParam(":reclutamiento", $id_reclutamiento, PDO::PARAM_INT);

        $flag = $stmt->execute();

        if ($flag) {
            $result = true;
        }

        return $result;


    }
	
	public function getServiciosOfrecidos($anio, $servicio)
    {
		$procedure = "sp_TableroGeneral";

        $stmt = $this->db->prepare("{CALL $procedure(:anio, :servicio)}");
		$stmt->bindParam(":anio", $anio, PDO::PARAM_INT);
        $stmt->bindParam(":servicio", $servicio, PDO::PARAM_STR);
        
        $stmt->execute();
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $servicios;
    }
	    public function update_seguimiento()
    {
        $result = false;

        $ID = $this->getID();
$Primera_Reunion = $this->getPrimera_Reunion();
$Fecha_Primera_Reunion = $this->getFecha_Primera_Reunion();
$Propuesta = $this->getPropuesta();
$Fecha_Envio_Propuesta = $this->getFecha_Envio_Propuesta();
$Segunda_Reunion = $this->getSegunda_Reunion();
$Fecha_Segunda_Reunion = $this->getFecha_Segunda_Reunion();
$Estado_Cierre = $this->getEstado_Cierre();
$Fecha_Cierre = $this->getFecha_Cierre();

$stmt = $this->db->prepare("UPDATE rh_Ventas_Prospectos
SET
    Primera_Reunion=:Primera_Reunion,
    Fecha_Primera_Reunion=:Fecha_Primera_Reunion,
    Propuesta=:Propuesta,
    Fecha_Envio_Propuesta=:Fecha_Envio_Propuesta,
    Segunda_Reunion=:Segunda_Reunion,
    Fecha_Segunda_Reunion=:Fecha_Segunda_Reunion,
    Estado_Cierre=:Estado_Cierre,
    Fecha_Cierre=:Fecha_Cierre
WHERE ID=:ID");

$stmt->bindParam(":ID", $ID, PDO::PARAM_INT);
$stmt->bindParam(":Primera_Reunion", $Primera_Reunion, PDO::PARAM_STR);
$stmt->bindParam(":Fecha_Primera_Reunion", $Fecha_Primera_Reunion, PDO::PARAM_STR);
$stmt->bindParam(":Propuesta", $Propuesta, PDO::PARAM_STR);
$stmt->bindParam(":Fecha_Envio_Propuesta", $Fecha_Envio_Propuesta, PDO::PARAM_STR);
$stmt->bindParam(":Segunda_Reunion", $Segunda_Reunion, PDO::PARAM_STR);
$stmt->bindParam(":Fecha_Segunda_Reunion", $Fecha_Segunda_Reunion, PDO::PARAM_STR);
$stmt->bindParam(":Estado_Cierre", $Estado_Cierre, PDO::PARAM_STR);
$stmt->bindParam(":Fecha_Cierre", $Fecha_Cierre, PDO::PARAM_STR);


        $flag = $stmt->execute();
        if ($flag) {
            $result = true;
        }

        return $result;
    }
}

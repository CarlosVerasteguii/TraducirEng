<?php

require_once 'libraries/fpdf/fpdf.php';
require_once 'helpers/FormatosSA/ESEING.php';
require_once 'helpers/FormatosSA/InvestigacionLaboraling.php';
require_once 'helpers/FormatosSA/RAL.php';
require_once 'helpers/FormatosSA/RALING.php';
require_once 'helpers/FormatosSA/ValidacionLicenciaFederalPDF.php';
require_once 'helpers/FormatosSA/ResultadoRAL.php';
require_once 'helpers/FormatosSA/ResumenResultadoRALING.php';
require_once 'helpers/FormatosSA/SOI.php';
require_once 'helpers/FormatosSA/SOIQR.php';
require_once 'helpers/FormatosSA/ISELAV2ING.php';
require_once 'helpers/DC3.php';

require_once 'models/SA/CandidatosDatos.php';
require_once 'models/SA/CandidatosFolioDocumentos.php';
require_once 'models/SA/ConociendoCandidato.php';
require_once 'models/SA/CandidatosEscolaridad.php';
require_once 'models/SA/CandidatosSalud.php';
require_once 'models/SA/CandidatosSaludSeguros.php';
require_once 'models/SA/CandidatosCohabitan.php';
require_once 'models/SA/CirculoFamiliar.php';
require_once 'models/SA/CandidatosVivienda.php';
require_once 'models/SA/CandidatosUbicacion.php';
require_once 'models/SA/Enseres.php';
require_once 'models/SA/CandidatosReferencias.php';
require_once 'models/SA/CandidatosIngresos.php';
require_once 'models/SA/CandidatosEgresos.php';
require_once 'models/SA/CandidatosCreditos.php';
require_once 'models/SA/CandidatosBancarias.php';
require_once 'models/SA/CandidatosSeguros.php';
require_once 'models/SA/CandidatosInmuebles.php';
require_once 'models/SA/CandidatosVehiculos.php';
require_once 'models/SA/Investigacion_Laboral.php';
require_once 'models/SA/CandidatosLaborales.php';
require_once 'models/SA/CandidatosObsGenerales.php';
require_once 'models/SA/CandidatosRAL.php';
require_once 'models/SA/ValidacionLicenciaFederal.php';
require_once 'models/RH/Employee_trainings.php';
require_once 'models/RAL/Busqueda_RAL.php';
require_once 'models/RAL/Expediente_RAL.php';
require_once 'models/RAL/Acuerdos_RAL.php';
require_once 'models/SA/Clientes.php';
require_once 'models/SA/CandidatosUbicacionForanea.php';
require_once 'models/AspirantesHomeOffice.php';
require_once 'models/TrabajadoresHomeOffice.php';
require_once 'models/DiasAspirantesHomeOffice.php';
require_once 'models/SA/Candidatos.php';
require_once 'models/SA/CandidatosDatosExtra.php';
require_once 'models/SA/CandidatosProgresionSalarial.php';
require_once 'models/SA/Imagen.php';
require_once 'models/Traductor.php';

class FormatoIngController
{
    public function ese()
    {
        if (!isset($_GET['candidato']) || empty($_GET['candidato'])) {
            header("location:" . base_url);
            return;
        }

        $folio = Encryption::decode($_GET['candidato']);
        Utils::CandidatoHaFirmado($folio);

        $candidatoDatosModel = new CandidatosDatos();
        $candidatoDatosModel->setCandidato($folio);
        $candidato_datos = $candidatoDatosModel->getOne();

        $candidatoObj = new Candidatos();
        $candidatoObj->setCandidato($folio);
        $candidatoObj = $candidatoObj->getOne();
        $il_finalizada = $candidatoObj->Fecha_Entregado_INV != null;
        $preguntas = $candidatoDatosModel->GetCandidateAnswers();

        $folio_segundo = isset($_GET['inv']) ? Encryption::decode($_GET['inv']) : $folio;
        Utils::isClienteVetado($candidato_datos->Cliente, $candidato_datos->Razon);

        $nombre = utf8_encode($candidato_datos->Nombres . ' ' . $candidato_datos->Apellido_Paterno . ' ' . $candidato_datos->Apellido_Materno);

        $perfil = new Imagen();
        $perfil->setFolio_Origen(0);
        $perfil->setTabla('Candidatos');
        $perfil->setCandidato($folio);
        $perfil = $perfil->getImagenUrlAndType();

        $doc = new Imagen();
        $doc->setCandidato($folio);
        $doc_adjuntos = $doc->getDocumentosAdjuntos();

        $folio_docs = new CandidatosFolioDocumentos();
        $folio_docs->setCandidato($folio);
        $docs = $folio_docs->getOne();

        $conociendo = new ConociendoCandidato();
        $conociendo->setCandidato($folio);
        $conociendo_candidato = $conociendo->getOne();

        $estudios = new CandidatosEscolaridad();
        $estudios->setCandidato($folio);
        $estudios->setRenglon(1);
        if (count($estudios->getOneFormato()) == 0) {
            $escolaridad = $estudios->getOneFormato();
        } else {
            $escolaridad = $estudios->getOneFormato();
        }

        $salud = new CandidatosSalud();
        $salud->setCandidato($folio);
        $historial_salud = $salud->getOne();

        $s_seguro = new CandidatosSaludSeguros();
        $s_seguro->setCandidato($folio);
        $salud_seguros = $s_seguro->getSaludSegurosPorCandidato();

        $cohabitan = new CandidatosCohabitan();
        $cohabitan->setCandidato($folio);
        $cohabitantes = $cohabitan->getCohabitantesPorCandidato($folio);

        $circulo = new CirculoFamiliar();
        $circulo->setCandidato($folio);
        $circulo_familiar = $circulo->getFamiliaresPorCandidato();

        $vivienda = new CandidatosVivienda();
        $vivienda->setCandidato($folio);
        $vivienda = $vivienda->getOne();

        $ubicacion = new CandidatosUbicacion();
        $ubicacion->setCandidato($folio);
        $domicilio = $ubicacion->getDomicilioCompleto();
        $ubicacion = $ubicacion->getOne();

        $enser = new Enseres();
        $enser->setCandidato($folio);
        $enseres = $enser->getOne();

        $ubicacion_exterior = new Imagen();
        $ubicacion_exterior->setFolio_Origen(0);
        $ubicacion_exterior->setTabla('Candidatos_Ubicacion');
        $ubicacion_exterior->setCandidato($folio);
        $ubicacion_exterior = $ubicacion_exterior->getImagenUrlAndType();

        $ubicacion_no_exterior = new Imagen();
        $ubicacion_no_exterior->setCandidato($folio);
        $ubicacion_no_exterior->setFolio_Origen(1);
        $ubicacion_no_exterior->setTabla('Candidatos_Ubicacion');
        $ubicacion_no_exterior = $ubicacion_no_exterior->getImagenUrlAndType();

        $ubicacion_interior = new Imagen();
        $ubicacion_interior->setFolio_Origen(0);
        $ubicacion_interior->setTabla('Candidatos_Vivienda');
        $ubicacion_interior->setCandidato($folio);
        $ubicacion_interior = $ubicacion_interior->getImagenUrlAndType();

        $ubicacion_geografica = new Imagen();
        $ubicacion_geografica->setCandidato($folio);
        $ubicacion_geografica->setFolio_Origen(289);
        $ubicacion_geografica->setTabla('Documentos');
        $ubicacion_geografica = $ubicacion_geografica->getImagenUrlAndType();

        $referencia = new CandidatosReferencias();
        $referencia->setCandidato($folio);
        $referencias = $referencia->getReferenciasPorCandidato();

        $ingreso = new CandidatosIngresos();
        $ingreso->setCandidato($folio);
        $ingresos = $ingreso->getIngresosPorCandidato();

        $egreso = new CandidatosEgresos();
        $egreso->setCandidato($folio);
        $egresos = $egreso->getEgresosPorCandidato();

        $credito = new CandidatosCreditos();
        $credito->setCandidato($folio);
        $creditos = $credito->getCreditosPorCandidato();

        $bancaria = new CandidatosBancarias();
        $bancaria->setCandidato($folio);
        $cuentas = $bancaria->getCuentasPorCandidato();

        $seguro = new CandidatosSeguros();
        $seguro->setCandidato($folio);
        $seguros = $seguro->getSegurosPorCandidato();

        $inmueble = new CandidatosInmuebles();
        $inmueble->setCandidato($folio);
        $inmuebles = $inmueble->getInmueblesPorCandidato();

        $vehiculo = new CandidatosVehiculos();
        $vehiculo->setCandidato($folio);
        $vehiculos = $vehiculo->getVehiculosPorCandidato();

        $investigacion = new Investigacion_Laboral;
        $investigacion->setCandidato($folio);
        $investigacion = $investigacion->getOne();

        $laboral = new CandidatosLaborales();
        $laboral->setCandidato($folio);
        if ($candidato_datos->Servicio == '353' || $candidato_datos->Servicio == '354' || $candidato_datos->Servicio == '355' || $candidato_datos->Servicio == '356' || $candidato_datos->Servicio == '361' || $candidato_datos->Servicio == '362' || $candidato_datos->Servicio == '231') {
            $referencias_laborales = $laboral->getRegistrosReporte();
        } else {
            $referencias_laborales = $laboral->getLaboralesPorCandidato();
        }

        $obs = new CandidatosObsGenerales();
        $obs->setCandidato($folio);
        $observaciones = $obs->getObservacionesPorCandidato();
        $observacionesViabilidad = $observaciones ? $observaciones->Viable : '';

        $ral = new CandidatosRAL();
        $ral->setCandidato($folio_segundo);
        $ral = $ral->getOne();

        $cliente = new Clientes();
        $cliente->setCliente($candidato_datos->Cliente);
        $cliente = $cliente->getOne();
        $anosLaborando = $cliente->años_laborando;

        $documento = new Imagen();
        $documento->setCandidato($folio);
        $documento->setTabla('Documentos');
        $documento->setFolio_Origen(269);
        $credencial_frente = $documento->getImagenUrlAndType();
        $documento->setFolio_Origen(270);
        $credencial_atras = $documento->getImagenUrlAndType();
        $documento->setFolio_Origen(271);
        $acta_nacimiento = $documento->getImagenUrlAndType();
        $documento->setFolio_Origen(272);
        $licencia = $documento->getImagenUrlAndType();
        $documento->setFolio_Origen(273);
        $cartilla_militar = $documento->getImagenUrlAndType();
        $documento->setFolio_Origen(274);
        $curp = $documento->getImagenUrlAndType();
        $documento->setFolio_Origen(275);
        $rfc = $documento->getImagenUrlAndType();
        $documento->setFolio_Origen(276);
        $nss = $documento->getImagenUrlAndType();
        $documento->setFolio_Origen(277);
        $afore = $documento->getImagenUrlAndType();
        $documento->setFolio_Origen(278);
        $comprobante_domicilio = $documento->getImagenUrlAndType();
        $documento->setFolio_Origen(279);
        $comprobante_estudios = $documento->getImagenUrlAndType();
        $documento->setFolio_Origen(280);
        $registro_patronal_1 = $documento->getImagenUrlAndType();
        $documento->setFolio_Origen(281);
        $registro_patronal_2 = $documento->getImagenUrlAndType();
        $documento->setFolio_Origen(296);
        $registro_patronal_3 = $documento->getImagenUrlAndType();
        $documento->setFolio_Origen(301);
        $registro_patronal_4 = $documento->getImagenUrlAndType();
        $documento->setFolio_Origen(302);
        $registro_patronal_5 = $documento->getImagenUrlAndType();
        $documento->setFolio_Origen(307);
        $registro_patronal_6 = $documento->getImagenUrlAndType();
        $documento->setFolio_Origen(308);
        $registro_patronal_7 = $documento->getImagenUrlAndType();
        $documento->setFolio_Origen(282);
        $redes_sociales = $documento->getImagenUrlAndType();
        $documento->setFolio_Origen(283);
        $carta_laboral_1 = $documento->getImagenUrlAndType();
        $documento->setFolio_Origen(284);
        $carta_laboral_2 = $documento->getImagenUrlAndType();
        $documento->setFolio_Origen(303);
        $carta_laboral_3 = $documento->getImagenUrlAndType();
        $documento->setFolio_Origen(305);
        $carta_laboral_4 = $documento->getImagenUrlAndType();
        $documento->setFolio_Origen(306);
        $carta_laboral_5 = $documento->getImagenUrlAndType();
        $documento->setFolio_Origen(285);
        $infonavit = $documento->getImagenUrlAndType();
        $documento->setFolio_Origen(295);
        $infonavitSI = $documento->getImagenUrlAndType();
        $documento->setFolio_Origen(294);
        $infonavitNO = $documento->getImagenUrlAndType();
        $documento->setFolio_Origen(322);
        $contrato_arrendamiento = $documento->getImagenUrlAndType();
        $documento->setFolio_Origen(286);
        $aviso_privacidad = $documento->getImagenUrlAndType();
        $documento->setFolio_Origen(287);
        $carta_visita_domiciliaria = $documento->getImagenUrlAndType();
        $documento->setFolio_Origen(304);
        $buro_credito = $documento->getImagenUrlAndType();

        $pdf = new ESEINGE("P", "pt", "Letter");
        require('./libraries/fpdf/makefont/makefont.php');
        $pdf->AliasNbPages();
        $pdf->AddFont('SinkinSansLight', '', 'SinkinSans-300Light.php');
        $pdf->AddFont('SinkinSans', '', 'SinkinSans-400Regular.php');
        $pdf->AddFont('SinkinSans', 'I', 'SinkinSans-400Italic.php');
        $pdf->AddFont('SinkinSans', 'B', 'SinkinSans-700Bold.php');
        $pdf->AddFont('SinkinSans', 'BI', 'SinkinSans-700BoldItalic.php');
        $pdf->AddFont('SinkinSansBold', 'B', 'SinkinSans-800Black.php');
        $pdf->SetTitle("Verificacion Domiciliaria " . utf8_decode($nombre), true);
        $pdf->SetMargins(0, 55, 0, 0);
        $pdf->tieneHeader = false;
        $pdf->AddPage();
        $pdf->nombre = $nombre;
        $pdf->id_empresa = $candidato_datos->ID_Empresa;
        $pdf->id_cliente = $candidato_datos->Cliente;

        $datos_candidato = $candidato_datos;
        if (isset($_GET['inv'])) {
            $candidato_segundo = new CandidatosDatos();
            $candidato_segundo->setCandidato($folio_segundo);
            $datos_candidato = $candidato_segundo->getOne();
            $datos_candidato->Usuario_Final_ESE = $candidato_datos->Usuario_Final_ESE;
            $datos_candidato->Verificador = $candidato_datos->Verificador;
        }

        $pdf->setPortada($datos_candidato, $observacionesViabilidad);
        $pdf->SetMargins(10, 100, 10);
        $pdf->tieneHeader = true;

        $pdf->setDatosGenerales($datos_candidato, $perfil);
        $pdf->setDatosPersonales($datos_candidato);
        $pdf->setDatosContacto($datos_candidato, $domicilio);
        if ($conociendo_candidato) {
            $pdf->setConociendoCandidato($conociendo_candidato);
        }
        $pdf->setDocumentacionPresentada($doc_adjuntos, $datos_candidato->Comentario_Documentos);
        $pdf->setEstudios($escolaridad, $datos_candidato->Comentario_Escolaridad);
        $pdf->setHistorialSalud($historial_salud);
        $pdf->setCohabitantes($cohabitantes, $datos_candidato->Comentario_Cohabitan);
        $pdf->setCirculoFamiliar($circulo_familiar);
        $pdf->setVivienda($vivienda, $ubicacion);
        $pdf->setEnseres($enseres);

        if ($ubicacion_exterior) {
            $pdf->setFotoExteriorDomicilio($ubicacion_exterior);
        }
        if ($ubicacion_interior) {
            $pdf->setFotoInteriorDomicilio($ubicacion_interior);
        }
        $pdf->setFotoUbicacionGeografica($ubicacion_geografica);
        $pdf->setReferencias($referencias);
        $pdf->setEconomiaFamiliar($ingresos, $egresos, $datos_candidato->Comentario_Economia);
        $pdf->setInformacionFamiliar($creditos, $cuentas, $seguros);
        $pdf->setInformacionPatrimonial($inmuebles, $vehiculos);
        $pdf->setConclusiones($observaciones);

        $pdf->setInvestigacionLaboral($investigacion);
        $pdf->setReferenciasLaborales($referencias_laborales);
        $pdf->setResultadoInvestigacionLaboral($observaciones);

        $pdf->setFotoCredencial($credencial_frente, $credencial_atras);
        $pdf->setFotoActaNacimiento($acta_nacimiento);
        $pdf->setFotoLicenciaConducir($licencia);
        $pdf->setFotoCartillaMilitar($cartilla_militar);
        $pdf->setFotoCURP($curp);
        $pdf->setFotoRFC($rfc);
        $pdf->setFotoNSS($nss);
        $pdf->setFotoAfore($afore);
        $pdf->setFotoComprobanteDomicilio($comprobante_domicilio);
        $pdf->setFotoComprobanteEstudios($comprobante_estudios);
        $pdf->setFotoRegistroPatronal($registro_patronal_1, 1);
        $pdf->setFotoRegistroPatronal($registro_patronal_2, 2);
        $pdf->setFotoRegistroPatronal($registro_patronal_3, 3);
        $pdf->setFotoRegistroPatronal($registro_patronal_4, 4);
        $pdf->setFotoRegistroPatronal($registro_patronal_5, 5);
        $pdf->setFotoRegistroPatronal($registro_patronal_6, 6);
        $pdf->setFotoRegistroPatronal($registro_patronal_7, 7);
        $pdf->setFotoRedesSociales($redes_sociales, $docs->Redes_Sociales);
        $pdf->setFotoCartaLaboral($carta_laboral_1, 1);
        $pdf->setFotoCartaLaboral($carta_laboral_2, 2);
        $pdf->setFotoCartaLaboral($carta_laboral_3, 3);
        $pdf->setFotoCartaLaboral($carta_laboral_4, 4);
        $pdf->setFotoCartaLaboral($carta_laboral_5, 5);
        $pdf->setFotoCartaLiberacionInfonavit($infonavit);
        $pdf->setFotoAvisoPrivacidad($aviso_privacidad);
        $pdf->setFotoCartaVD($carta_visita_domiciliaria);
        $pdf->setFotoBuroCredito($buro_credito);

        $pdf->Output('I', 'VD ' . utf8_decode($nombre) . '.pdf', true);
    }
}

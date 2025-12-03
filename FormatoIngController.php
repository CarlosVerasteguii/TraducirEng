<?php

require_once 'libraries/fpdf/fpdf.php';
//require_once 'helpers/FormatosSA/ESE.php';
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
// require_once 'models/SA/CfgImagenes.php';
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
        if (isset($_GET['candidato']) && !empty($_GET['candidato'])) {
            //$folio = $_GET['candidato'];
            $folio = Encryption::decode($_GET['candidato']);
			
		
		    Utils::CandidatoHaFirmado($folio);
			
			
            $candidato = new CandidatosDatos();
            $candidato->setCandidato($folio);
            $candidato_datos = $candidato->getOne();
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
            $escolaridad = $estudios->getEscolaridadPorCandidato();

            //if ($candidato_datos->Empresa != 'QUÁLITAS') {
            $salud = new CandidatosSalud();
            $salud->setCandidato($folio);
            $historial_salud = $salud->getOne();

            $s_seguro = new CandidatosSaludSeguros();
            $s_seguro->setCandidato($folio);
            $salud_seguros = $s_seguro->getSaludSegurosPorCandidato();
            //}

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

            //if ($candidato_datos->Empresa != 'QUÁLITAS') {
            $enser = new Enseres();
            $enser->setCandidato($folio);
            $enseres = $enser->getOne();
            //}

            $ubicacion_exterior = new Imagen();
            $ubicacion_exterior->setFolio_Origen(0);
            $ubicacion_exterior->setCandidato($folio);
            $ubicacion_exterior->setTabla('Candidatos_Ubicacion');
            $ubicacion_exterior = $ubicacion_exterior->getImagenUrlAndType();

            $ubicacion_no_exterior = new Imagen();
            $ubicacion_no_exterior->setFolio_Origen(1);
            $ubicacion_no_exterior->setCandidato($folio);
            $ubicacion_no_exterior->setTabla('Candidatos_Ubicacion');
            $ubicacion_no_exterior = $ubicacion_no_exterior->getImagenUrlAndType();

            $ubicacion_interior = new Imagen();
            $ubicacion_interior->setFolio_Origen(0);
            $ubicacion_interior->setCandidato($folio);
            $ubicacion_interior->setTabla('Candidatos_Vivienda');
            $ubicacion_interior = $ubicacion_interior->getImagenUrlAndType();

            $ubicacion_geografica = new Imagen();
            $ubicacion_geografica->setCandidato($folio);
            $ubicacion_geografica->setFolio_Origen(289);
            $ubicacion_geografica->setTabla('Documentos');
            $ubicacion_geografica = $ubicacion_geografica->getImagenUrlAndType();

            $ubicacion_calle = new Imagen();
            $ubicacion_calle->setCandidato($folio);
            $ubicacion_calle->setFolio_Origen(321);
            $ubicacion_calle->setTabla('Documentos');
            $ubicacion_calle = $ubicacion_calle->getImagenUrlAndType();

            $referencia = new CandidatosReferencias();
            $referencia->setCandidato($folio);
            $referencias = $referencia->getReferenciasPorCandidato();

            //if ($candidato_datos->Empresa != 'QUÁLITAS') {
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
            //}

            //if ($candidato_datos->ID_Empresa == 137){
            $investigacion = new Investigacion_Laboral;
            $investigacion->setCandidato($folio);
            $investigacion = $investigacion->getOne();

            $laboral = new CandidatosLaborales();
            $laboral->setCandidato($folio);
            $referencias_laborales = $laboral->getRegistrosReporte();
			
            //}


            $obs = new CandidatosObsGenerales();
            $obs->setCandidato($folio);
            $observaciones = $obs->getObservacionesPorCandidato();

            $ral = new CandidatosRAL();
            $ral->setCandidato($folio);
            $ral = $ral->getOne();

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
            $documento->setFolio_Origen(325);
            $foto_exterior_vp = $documento->getImagenUrlAndType();
            $documento->setFolio_Origen(326);
            $foto_ine_frente_vp = $documento->getImagenUrlAndType();
            $documento->setFolio_Origen(327);
            $foto_ine_detras_vp = $documento->getImagenUrlAndType();
            $documento->setFolio_Origen(290);
            $foto_gestor = $documento->getImagenUrlAndType();
			$documento->setFolio_Origen(329);
            $anexo_1 = $documento->getImagenUrlAndType();
            $documento->setFolio_Origen(330);
            $anexo_2 = $documento->getImagenUrlAndType();
            $documento->setFolio_Origen(331);
            $anexo_3 = $documento->getImagenUrlAndType();
            $documento->setFolio_Origen(332);
            $anexo_4 = $documento->getImagenUrlAndType();
            $documento->setFolio_Origen(333);
            $anexo_5 = $documento->getImagenUrlAndType();
			$registrosPatronales = $laboral->getLaboralesPorCandidatoReporteIsela();
			
			if($candidato_datos->Cliente == 2234){
				$laboral = new CandidatosLaborales();
				$laboral->setCandidato($folio);
				$laboral = $laboral->getLaboralesPorCandidatoReporteIsela();
			}

            $pdf = new ESEINGE("P", "pt", "Letter");
            require('./libraries/fpdf/makefont/makefont.php');
            $pdf->AliasNbPages();
            $pdf->AddFont('SinkinSansLight', '', 'SinkinSans-300Light.php');
            $pdf->AddFont('SinkinSans', '', 'SinkinSans-400Regular.php');
            $pdf->AddFont('SinkinSans', 'I', 'SinkinSans-400Italic.php');
            $pdf->AddFont('SinkinSans', 'B', 'SinkinSans-700Bold.php');
            $pdf->AddFont('SinkinSans', 'BI', 'SinkinSans-700BoldItalic.php');
            $pdf->AddFont('SinkinSansBold', 'B', 'SinkinSans-800Black.php');
            $pdf->SetTitle("Verificación Domiciliaria " . utf8_decode($nombre), true);
            $pdf->SetMargins(0, 55, 0, 0);
            $pdf->tieneHeader = false;
            $pdf->AddPage();
            $pdf->nombre = $nombre;
			$pdf->id_empresa = $candidato_datos->ID_Empresa;
            $pdf->id_cliente = $candidato_datos->Cliente;
			$banderaFecha = Utils::banderaFechaActualzar('2024-02-16', $candidato_datos->Creado);
            $pdf->banderaFecha = $banderaFecha;
            $pdf->setPortada($candidato_datos, $observaciones->Viable);
            $pdf->SetMargins(10, 100, 10);
            $pdf->tieneHeader = true;
			
			            if ($candidato_datos->ID_Empresa == 480 || $candidato_datos->ID_Empresa == 413) {
                $checklistCharger = new Candidatos();
                $checklistCharger->setCandidato($folio);
                $licencia = $checklistCharger->getLicencia();
							if(!empty($licencia) && $candidato_datos->Candidato != 175008){

                $checklistCharger = $checklistCharger->Checklist_Charger();
                $pdf->setChecklist($checklistCharger, $licencia);
							}
            }
			
			
			
			
            $pdf->setDatosGenerales($candidato_datos, $perfil);
            $pdf->setDatosPersonales($candidato_datos, $docs);
            $pdf->setDatosContacto($candidato_datos, $domicilio);
            if (!$conociendo_candidato) {
                $pdf->setDatosAdicionales($candidato_datos);
            }
            $pdf->setConociendoCandidato($conociendo_candidato);
            $pdf->setDocumentacionPresentada($doc_adjuntos, $candidato_datos->Comentario_Documentos);
            $pdf->setEstudios($escolaridad, $candidato_datos->Comentario_Escolaridad);
            //if ($candidato_datos->Empresa != 'QUÁLITAS') {
            $pdf->setHistorialSalud($historial_salud, $salud_seguros);
            $pdf->setSalud($historial_salud, $salud_seguros);
            //}   
            $pdf->setSociales($candidato_datos);
            $pdf->setCohabitantes($cohabitantes, $candidato_datos->Comentario_Cohabitan);
            $pdf->setCirculoFamiliar($circulo_familiar);
            $pdf->setVivienda($vivienda, $ubicacion, $candidato_datos->Comentario_Vivienda);
            //if ($candidato_datos->Empresa != 'QUÁLITAS') {
            $pdf->setEnseres($enseres);
            //}
            if ($ubicacion_exterior)
                $pdf->setFotoExteriorDomicilio($ubicacion_exterior);
            if ($ubicacion_no_exterior)
                $pdf->setFotoNoExteriorDomicilio($ubicacion_no_exterior);
            if ($ubicacion_interior)
                $pdf->setFotoInteriorDomicilio($ubicacion_interior);

            $pdf->setFotoUbicacionGeografica($ubicacion_geografica);
            $pdf->setFotoUbicacionCalle($ubicacion_calle);
            $pdf->setReferencias($referencias);
			if($candidato_datos->Cliente==2234){
				$pdf->setSemanasCotizadas($laboral);
			}
            //if ($candidato_datos->Empresa != 'QUÁLITAS') {
				if($banderaFecha!=false)
            $pdf->setEconomiaFamiliar($ingresos, $egresos, $candidato_datos->Comentario_Economia);
			

			
			
            $pdf->setInformacionFinanciera($creditos, $cuentas, $seguros, $candidato_datos->INFONAVIT);
            $pdf->setInformacionPatrimonial($inmuebles, $vehiculos);
			
            //}
            $pdf->setConclusiones($observaciones);
				
//	$pdf->setSemanasCotizadas($registrosPatronales);

            //if ($candidato_datos->ID_Empresa == 137) {
            $pdf->setInvestigacionLaboral($investigacion, $candidato_datos->ID_Empresa, $candidato_datos->Sexo);
            $pdf->setReferenciasLaborales($referencias_laborales, $candidato_datos->Cliente, $candidato_datos->ID_Empresa);
            $pdf->setResultadoInvestigacionLaboral($observaciones, $candidato_datos->ID_Empresa);
            $pdf->setNotasLegales($ral);
            //}
            $pdf->setFotoCredencial($credencial_frente, $credencial_atras);
            $pdf->setFotoActaNacimiento($acta_nacimiento);
          //  $pdf->setFotoLicenciaConducir($licencia);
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
            $pdf->setFotoCartaInfonavitSi($infonavitSI);
            $pdf->setFotoCartaInfonavitNo($infonavitNO);
            $pdf->setFotoContratoArrendamiento($contrato_arrendamiento);
            $pdf->setFotoAvisoPrivacidad($aviso_privacidad);
            $pdf->setFotoCartaVD($carta_visita_domiciliaria);
            $pdf->setFotoBuroCredito($buro_credito);
            $pdf->setFotoExteriorDomicilioGestor($foto_exterior_vp);
            $pdf->setFotoCredencialGestor($foto_ine_frente_vp, $foto_ine_detras_vp);
            $pdf->setFotoCandidatoGestor($foto_gestor);
			$pdf->setFotoAnexo($anexo_1, 1);
		
			$pdf->AddPagesFromPDF("./uploads/registro_patronal/" . $folio . ".pdf", 7); //El 7 es para el heder de registro patronal
           // $pdf->AddPagesFromPDF("./uploads/google_search/" . $folio . ".pdf", 6); //El 6 es para el heder de googl
			
			
			
			
            $pdf->Output('I', 'VD ' . utf8_decode($nombre) . '.pdf', true);
        } else {
            header("location:" . base_url);
        }
    }


    //===================================[Ulises 28/04/2023]========================
   public function ral()
    {
        if (isset($_GET['candidato']) && !empty($_GET['candidato'])) {
            $folio = Encryption::decode($_GET['candidato']);
            $candidato = new CandidatosDatos();
            $candidato->setCandidato($folio);
            $candidato_datos = $candidato->getOne();

            if ($candidato_datos->Cliente == 139) { //Grupo FH
                $nombre = strtoupper(Utils::eliminarAcentos($candidato_datos->Apellido_Paterno . ' ' . $candidato_datos->Apellido_Materno . ' ' . $candidato_datos->Nombres));
            } else {
                $nombre = utf8_encode($candidato_datos->Nombres . ' ' . $candidato_datos->Apellido_Paterno . ' ' . $candidato_datos->Apellido_Materno);
            }

            $ral = new CandidatosRAL();
            $ral->setCandidato($folio);
            $ral = $ral->getOne();
            

            $capturaral = new Imagen();
            $capturaral->setCandidato($folio);
            $capturas_RAL = $capturaral->getImagenesRALByCandidato();


            //BUSQUEDA RAL
            $ID=$candidato_datos->ID_Busqueda_RAL;
            $busq_RAL = new Busqueda_RAL();
            $busq_RAL->setID($ID);
            $busqueda_RAL = $busq_RAL->getOne();

            $exp_RAL = new Expediente_RAL();
            $exp_RAL->setID_Busqueda_RAL($ID);
            $expedientes_RAL = $exp_RAL->getExpedientesPorBusqueda();

            for ($i = 0; $i < count($expedientes_RAL); $i++) {
                $expedientes_RAL[$i]['Fecha'] = Utils::getDate($expedientes_RAL[$i]['Fecha']);
                $expedientes_RAL[$i]['PDF_RAL'] = base_url . 'formato/resultado_RAL&expediente=' . Encryption::encode($expedientes_RAL[$i]['ID']);

                $acuerdo_RAL = new Acuerdos_RAL();
                $acuerdo_RAL->setID_Expediente_RAL($expedientes_RAL[$i]['ID']);
                $acuerdos = $acuerdo_RAL->getAcuerdosPorExpediente();
                for ($j = 0; $j < count($acuerdos); $j++)
                    $acuerdos[$j]['Fecha'] = $acuerdos[$j]['Fecha'] ? Utils::getDate($acuerdos[$j]['Fecha']) : '';
                //array_push($expediente, array('acuerdos' => $acuerdos));
                $expedientes_RAL[$i]['acuerdos'] = $acuerdos;
            }


            $pdf = new ResumenResultadoRALING("P", "pt", "Letter");
            require('./libraries/fpdf/makefont/makefont.php');
            $pdf->AliasNbPages();
            $pdf->AddFont('SinkinSansLight', '', 'SinkinSans-300Light.php');
            $pdf->AddFont('SinkinSans', '', 'SinkinSans-400Regular.php');
            $pdf->AddFont('SinkinSans', 'I', 'SinkinSans-400Italic.php');
            $pdf->AddFont('SinkinSans', 'B', 'SinkinSans-700Bold.php');
            $pdf->AddFont('SinkinSans', 'BI', 'SinkinSans-700BoldItalic.php');
            $pdf->AddFont('SinkinSansBold', 'B', 'SinkinSans-800Black.php');
            $pdf->SetTitle("Registro de Antecedentes Legales " . utf8_decode($nombre), true);
            $pdf->SetMargins(0, 55, 0, 0);
            $pdf->nombre = $nombre;
            $pdf->id_cliente = $candidato_datos->Cliente;
            $pdf->SetMargins(10, 100, 10);
            $pdf->tieneHeader = true;
            $pdf->setDatosGenerales($ral, $nombre);
            if ($ral->Demandas == 2) {
                $pdf->setCapturas($capturas_RAL);
            }
			
            if (count($expedientes_RAL) == 0 || $candidato_datos->ID_Empresa==45 || $candidato_datos->ID_Empresa==35 || $candidato_datos->ID_Empresa==401|| $candidato_datos->ID_Empresa==413|| $candidato_datos->ID_Empresa==480 ) {
                $pdf->setResultados($ral);
            }

			
			$pdf->setMarcoLegal($ral->Comentarios);
            $pdf->SetTitle(utf8_encode(utf8_decode('Búsqueda de RAL de ' . $busqueda_RAL->Nombres . ' ' . $busqueda_RAL->Apellidos)), true);
            $pdf->SetMargins(10, 100, 10);
			
  			if( count($expedientes_RAL)!=0 && $candidato_datos->ID_Empresa!=45 && $candidato_datos->ID_Empresa!=35 && $candidato_datos->ID_Empresa!=401  && $candidato_datos->ID_Empresa!=413 && $candidato_datos->ID_Empresa!=480){
                $pdf->setExpedientes($busqueda_RAL, $expedientes_RAL);
            }            
			
			$pdf->Output('I', 'RAL ' . utf8_decode($nombre) . '.pdf', true);
        } else {
            header("location:" . base_url);
        }
    }


    public function investigacion_laboral()
    {
        if (isset($_GET['candidato']) && !empty($_GET['candidato'])) {
            $folio = Encryption::decode($_GET['candidato']);
			
			Utils::CandidatoHaFirmado($folio);
			
            $candidato = new CandidatosDatos();
            $candidato->setCandidato($folio);
            $candidato_datos = $candidato->getOne();

            //Cliente Vetado
            //Utils::isClienteVetado($candidato_datos->Cliente);

            if ($candidato_datos->Cliente == 139) { //Grupo FH
                $nombre = strtoupper(Utils::eliminarAcentos($candidato_datos->Apellido_Paterno . ' ' . $candidato_datos->Apellido_Materno . ' ' . $candidato_datos->Nombres));
            } else {
                $nombre = utf8_encode($candidato_datos->Nombres . ' ' . $candidato_datos->Apellido_Paterno . ' ' . $candidato_datos->Apellido_Materno);
            }

            $folio_docs = new CandidatosFolioDocumentos();
            $folio_docs->setCandidato($folio);
            $docs = $folio_docs->getOne();

            $ubicacion_geografica = new Imagen();
            $ubicacion_geografica->setCandidato($folio);
            $ubicacion_geografica->setFolio_Origen(289);
            $ubicacion_geografica->setTabla('Documentos');
            $ubicacion_geografica = $ubicacion_geografica->getImagenUrlAndType();

            $ubicacion_calle = new Imagen();
            $ubicacion_calle->setCandidato($folio);
            $ubicacion_calle->setFolio_Origen(321);
            $ubicacion_calle->setTabla('Documentos');
            $ubicacion_calle = $ubicacion_calle->getImagenUrlAndType();

            $perfil = new Imagen();
            $perfil->setFolio_Origen(0);
            $perfil->setTabla('Candidatos');
            $perfil->setCandidato($folio);
            $perfil = $perfil->getImagenUrlAndType();

            if ($candidato_datos->Tipo_Investigacion != 1) {
                $estudios = new CandidatosEscolaridad();
                $estudios->setCandidato($folio);
                $escolaridad = $estudios->getEscolaridadPorCandidato();


                $cohabitan = new CandidatosCohabitan();
                $cohabitan->setCandidato($folio);
                $cohabitantes = $cohabitan->getCohabitantesPorCandidato($folio);

                //aqui iba la referencia 

            }
            $referencia = new CandidatosReferencias();
            $referencia->setCandidato($folio);
            $referencias = $referencia->getReferenciasPorCandidato();

            $domicilio = $candidato_datos->Domicilio;

            $investigacion = new Investigacion_Laboral;
            $investigacion->setCandidato($folio);
            $investigacion = $investigacion->getOne();

            $laboral = new CandidatosLaborales();
            $laboral->setCandidato($folio);
    if ($candidato_datos->Servicio == '353' || $candidato_datos->Servicio == '354' || $candidato_datos->Servicio == '355' || $candidato_datos->Servicio == '356') {
                $referencias_laborales = $laboral->getRegistrosReporte();
            } else {
                $referencias_laborales = $laboral->getRegistrosReporte();
            }
            $obs = new CandidatosObsGenerales();
            $obs->setCandidato($folio);
            $observaciones = $obs->getObservacionesPorCandidato();

            $ral = new CandidatosRAL();
            $ral->setCandidato($folio);
            $ral = $ral->getOne();

            $documento = new Imagen();
            $documento->setCandidato($folio);
            $documento->setTabla('Documentos');
            //if ($candidato_datos->Tipo_Investigacion != 1) {
            $documento->setFolio_Origen(269);
            $credencial_frente = $documento->getImagenUrlAndType();
            $documento->setFolio_Origen(270);
            $credencial_atras = $documento->getImagenUrlAndType();
            $documento->setFolio_Origen(271);
            $acta_nacimiento = $documento->getImagenUrlAndType();
            $documento->setFolio_Origen(275);
            $rfc = $documento->getImagenUrlAndType();
            $documento->setFolio_Origen(278);
            $comprobante_domicilio = $documento->getImagenUrlAndType();
            $documento->setFolio_Origen(279);
            $comprobante_estudios = $documento->getImagenUrlAndType();
            //}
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
            $documento->setFolio_Origen(304);
            $buro_credito = $documento->getImagenUrlAndType();

            $documento->setFolio_Origen(329);
            $anexo_1 = $documento->getImagenUrlAndType();
            $documento->setFolio_Origen(330);
            $anexo_2 = $documento->getImagenUrlAndType();
            $documento->setFolio_Origen(331);
            $anexo_3 = $documento->getImagenUrlAndType();
            $documento->setFolio_Origen(332);
            $anexo_4 = $documento->getImagenUrlAndType();
            $documento->setFolio_Origen(333);
            $anexo_5 = $documento->getImagenUrlAndType();


            $pdf = new InvestigacionLaboraling("P", "pt", "Letter");
            require('./libraries/fpdf/makefont/makefont.php');
            $pdf->AliasNbPages();
            $pdf->AddFont('SinkinSansLight', '', 'SinkinSans-300Light.php');
            $pdf->AddFont('SinkinSans', '', 'SinkinSans-400Regular.php');
            $pdf->AddFont('SinkinSans', 'I', 'SinkinSans-400Italic.php');
            $pdf->AddFont('SinkinSans', 'B', 'SinkinSans-700Bold.php');
            $pdf->AddFont('SinkinSans', 'BI', 'SinkinSans-700BoldItalic.php');
            $pdf->AddFont('SinkinSansBold', 'B', 'SinkinSans-800Black.php');
            $pdf->SetTitle("Investigación laboral " . utf8_decode($nombre), true);
            $pdf->SetMargins(0, 55, 0, 0);
            $pdf->tieneHeader = false;
            $pdf->AddPage();
            $pdf->nombre = $nombre;
			$pdf->id_empresa = $candidato_datos->ID_Empresa;
            $pdf->id_cliente = $candidato_datos->Cliente;
						$banderaFecha = Utils::banderaFechaActualzar('2024-02-16', $candidato_datos->Creado);
            $pdf->setPortadaInvestigacion($candidato_datos, $observaciones->Viable);
            $pdf->SetMargins(10, 100, 10);
            $pdf->tieneHeader = true;
			
			
            if ($candidato_datos->ID_Empresa == 480 || $candidato_datos->ID_Empresa == 413) {
                $checklistCharger = new Candidatos();
                $checklistCharger->setCandidato($folio);
                $licencia = $checklistCharger->getLicencia();
				if (!empty($licencia) && $candidato_datos->Candidato != 175008){
                $checklistCharger = $checklistCharger->Checklist_Charger();
                $pdf->setChecklist($checklistCharger, $licencia);
				}
            }

			
            $pdf->setDatosGeneralesInvComp($candidato_datos, $perfil);
            if ($candidato_datos->Tipo_Investigacion != 1) {
                $pdf->setDatosPersonalesInvComp($candidato_datos);
                $pdf->setDatosContacto($candidato_datos, $domicilio);
            } else {
                $pdf->setDatosPersonalesInvOrd($candidato_datos);
                $pdf->setDatosContactoInv($candidato_datos, $domicilio);
            }
            if ($candidato_datos->ID_Empresa == 137) {
                if ($candidato_datos->Tipo_Investigacion != 1) {
                    $pdf->setEstudios($escolaridad, $candidato_datos->Comentario_Escolaridad);
                    $pdf->setCohabitantes($cohabitantes, $candidato_datos->Comentario_Cohabitan);
                    $pdf->setFotoUbicacionGeografica($ubicacion_geografica);
                    $pdf->setFotoUbicacionCalle($ubicacion_calle);
                    //aqui iba referencia
                }
            }
            $pdf->setReferencias($referencias);

            if ($candidato_datos->ID_Empresa == 35) {
                $pdf->setFotoUbicacionGeografica($ubicacion_geografica);
                $pdf->setFotoUbicacionCalle($ubicacion_calle);
            }
            $pdf->setInvestigacionLaboral($investigacion, $candidato_datos?->ID_Empresa??'', $candidato_datos?->sexo??'');
            $pdf->setReferenciasLaborales($referencias_laborales, $candidato_datos->Cliente, $candidato_datos->ID_Empresa);
            if ($observaciones)
                $pdf->setResultadoInvestigacionLaboral($observaciones, $candidato_datos->ID_Empresa);
            $pdf->setNotasLegales($ral);
            //if ($candidato_datos->Tipo_Investigacion != 1) {
            $pdf->setFotoCredencial($credencial_frente, $credencial_atras);
            $pdf->setFotoActaNacimiento($acta_nacimiento);
            $pdf->setFotoRFC($rfc);
            $pdf->setFotoComprobanteDomicilio($comprobante_domicilio);
            $pdf->setFotoComprobanteEstudios($comprobante_estudios);
            //}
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
            $pdf->setFotoBuroCredito($buro_credito);
            $pdf->setFotoAnexo($anexo_1, 1);
            $pdf->setFotoAnexo($anexo_2, 2);
            $pdf->setFotoAnexo($anexo_3, 3);
            $pdf->setFotoAnexo($anexo_4, 4);
            $pdf->setFotoAnexo($anexo_5, 5);
            $pdf->Output('I', 'IL ' . utf8_decode($nombre) . '.pdf', true);
        } else {
            header("location:" . base_url);
        }
    }

  
	 public function isela()
    {

        if (isset($_GET['candidato']) && !empty($_GET['candidato'])) {
            $Candidato = Encryption::decode($_GET['candidato']);
            //==============Consultas=========================
			
            Utils::CandidatoHaFirmado($Candidato);
			
			
            $candidatoObj = new Candidatos();
            $candidatoObj->setCandidato($Candidato);
            $candidato = $candidatoObj->getOne();

            $candidato_datos = new CandidatosDatos();
            $candidato_datos->setCandidato($Candidato);
            $datos_candidato = $candidato_datos->getOne();

            Utils::isClienteVetado($datos_candidato->Cliente);

            $nombre = utf8_encode($datos_candidato->Nombres . ' ' . $datos_candidato->Apellido_Paterno . ' ' . $datos_candidato->Apellido_Materno);



            $escolaridad = new CandidatosEscolaridad();
            $escolaridad->setCandidato($Candidato);
            $escolaridad->setRenglon(2);


            if ($escolaridad->getOne() == false) {
                $escolaridad->setRenglon(1);
                $escolaridad = $escolaridad->getOne();
            } else {
                $escolaridad = $escolaridad->getOne();
            }

            $candidatosDatosExtra = new CandidatosDatosExtra();
            $candidatosDatosExtra->setCandidato($Candidato);
            $candidatosDatosExtra = $candidatosDatosExtra->getOne();

            $busqueda_RAL = new Busqueda_RAL();
            $busqueda_RAL->setCandidato($Candidato);
            $busqueda_RAL = $busqueda_RAL->getOneByCandidato($candidatoObj);

            $candidatoRAL = new CandidatosRAL();
            $candidatoRAL->setCandidato($Candidato);
            $candidatoRAL = $candidatoRAL->getOne();


         if ($busqueda_RAL) {
				$homonymLaboral        = false;
				$homonymCivil          = false;
				$homonymFamiliar       = false;
				$homonymPenal          = false;
				$homonymAdministrativa = false;
				$homonymSinMateria     = false;

				$puntajesValidos = ['70%', '80%', '90%', '100%'];

				$exp_RAL = new Expediente_RAL();
				$exp_RAL->setID_Busqueda_RAL($busqueda_RAL->ID);

				// LABORAL
				$exp_RAL->setMateria('LABORAL');
				$exp_RAL_laboral = $exp_RAL->getAllExpedientesPorBusquedaPorMateria();
				foreach ($exp_RAL_laboral as $exp) {
					$valor = $exp['homonymScore'] ?? $exp['score'] ?? null;
					if ($valor !== null && in_array($valor, $puntajesValidos)) {
						$homonymLaboral = true;
						break;
					}
				}

				// CIVIL
				$exp_RAL->setMateria('CIVIL');
				$exp_RAL_civil = $exp_RAL->getAllExpedientesPorBusquedaPorMateria();
				foreach ($exp_RAL_civil as $exp) {
					$valor = $exp['homonymScore'] ?? $exp['score'] ?? null;
					if ($valor !== null && in_array($valor, $puntajesValidos)) {
						$homonymCivil = true;
						break;
					}
				}

				// FAMILIAR
				$exp_RAL->setMateria('FAMILIAR');
				$exp_RAL_familiar = $exp_RAL->getAllExpedientesPorBusquedaPorMateria();
				foreach ($exp_RAL_familiar as $exp) {
					$valor = $exp['homonymScore'] ?? $exp['score'] ?? null;
					if ($valor !== null && in_array($valor, $puntajesValidos)) {
						$homonymFamiliar = true;
						break;
					}
				}

				// PENAL
				$exp_RAL->setMateria('PENAL');
				$exp_RAL_penal = $exp_RAL->getAllExpedientesPorBusquedaPorMateria();
				foreach ($exp_RAL_penal as $exp) {
					$valor = $exp['homonymScore'] ?? $exp['score'] ?? null;
					if ($valor !== null && in_array($valor, $puntajesValidos)) {
						$homonymPenal = true;
						break;
					}
				}

				// ADMINISTRATIVA
				$exp_RAL->setMateria('ADMINISTRATIVA');
				$exp_RAL_administrativa = $exp_RAL->getAllExpedientesPorBusquedaPorMateria();
				foreach ($exp_RAL_administrativa as $exp) {
					$valor = $exp['homonymScore'] ?? $exp['score'] ?? null;
					if ($valor !== null && in_array($valor, $puntajesValidos)) {
						$homonymAdministrativa = true;
						break;
					}
				}

				// SIN MATERIA
				$exp_RAL_sin_materia = $exp_RAL->getAllExpedientesPorBusquedaSinMateria();
				foreach ($exp_RAL_sin_materia as $exp) {
					$valor = $exp['homonymScore'] ?? $exp['score'] ?? null;
					if ($valor !== null && in_array($valor, $puntajesValidos)) {
						$homonymSinMateria = true;
						break;
					}
				}
			 
			 
			}
            $candidatosCohabitan = new CandidatosCohabitan();
            $candidatosCohabitan->setCandidato($Candidato);
            $candidatosCohabitan = $candidatosCohabitan->getCohabitantesPorCandidato();

            $laboral = new CandidatosLaborales();
            $laboral->setCandidato($Candidato);
            $laboral = $laboral->getLaboralesPorCandidatoReporteIsela();

            $progresionSalarial = new CandidatosProgresionSalarial();
            $progresionSalarial->setCandidato($Candidato);
            $progresionSalarial = $progresionSalarial->getAll();

            //==============Modificacion de Datos=========================
            $datos_candidato->Homnimos = $candidatoRAL->Homnimos != NULL ? $candidatoRAL->Homnimos : 0;
            $datos_candidato->Nacimiento = DateTime::createFromFormat('Y-m-d', $datos_candidato->Nacimiento)->format('d/m/Y');

            if ($escolaridad) {
                $escolaridad->Vivienda_Propia = $candidatosDatosExtra->Vivienda_Propia == '' ? '---' : $candidatosDatosExtra->Vivienda_Propia;
            }
            $tipo = explode("-", $datos_candidato->semanasIMMSI_SSSTE);
            $semana_IMSS = explode("/", $tipo[0]);
            $semana_ISSSTE = explode("/", $tipo[1]);
            $lab = array('lugar' => 'IMSS', 'semanas' => $semana_IMSS[0], 'porcentaje' => $semana_IMSS[1]);
            $lab2 = array('lugar' => 'ISSSTE', 'semanas' => $semana_ISSSTE[0], 'porcentaje' => $semana_ISSSTE[1]);
            $cotizadas = array($lab, $lab2);

            $Semanas_Descontadas_IMSS = explode(" - ", $candidatosDatosExtra->Semanas_Descontadas_IMSS);
            $perin = array('Institucion' => $Semanas_Descontadas_IMSS[0], 'Semanas' => $Semanas_Descontadas_IMSS[1], 'Dias' => $Semanas_Descontadas_IMSS[2]);
            $inactividad = array($perin);

            //==============Creacion de PDF=========================

            $fpdf = new ISELAV2ING('P', 'pt', 'Letter');
            $fpdf->id_empresa = $datos_candidato->ID_Empresa;
            $fpdf->id_cliente = $datos_candidato->Cliente;

            $fpdf->AddFont('SinkinSans', '', 'SinkinSans-400Regular.php');
            $fpdf->AddFont('SinkinSans', '', 'SinkinSans-300Light.php');
            $fpdf->AddFont('SinkinSans', 'B', 'SinkinSans-700Bold.php');
            $fpdf->AddFont('SinkinSans', 'I', 'SinkinSans-400Italic.php');
            $fpdf->AddFont('SinkinSans+', 'BI', 'SinkinSans-700BoldItalic.php');
            $fpdf->SetTitle("ISELA - " . utf8_decode($nombre), true);

            $fpdf->AddPage();
            $fpdf->AliasNbPages();

            $fpdf->datos($datos_candidato);
            //Por si se necesitan
            //var_dump($candidatosDatosExtra->rfc);
            //var_dump($candidatosDatosExtra->cedula);
            //var_dump($candidatosDatosExtra->cedula_manual);
            //var_dump($candidatosDatosExtra->cedula_nombre);
            //var_dump($candidatosDatosExtra->certificados);
            //var_dump($candidatosDatosExtra->nss);
            //var_dump($candidatosDatosExtra->vigencia);	
            //var_dump($candidatosDatosExtra->nlf);

           $fecha_timestamp = strtotime($datos_candidato->Fecha); // Convierte la fecha del candidato a timestamp
$dos_dias_antes = strtotime('2 days'); // Obtiene el timestamp de dos días antes de hoy

            if (($candidatosDatosExtra->issste == 'false' ||
                    $candidatosDatosExtra->fovissste == 'false' ||
                    $candidatosDatosExtra->imss == 'false' ||
                    $candidatosDatosExtra->legal == 'false') &&
                $fecha_timestamp > $dos_dias_antes
            ) {                // && $candidatosDatosExtra->finalizados=='false'


                $fpdf->bandera_fallos($candidatosDatosExtra);
            }

			
			
		
			
			$fechaIniciobanderas = new DateTime(substr($datos_candidato->Fecha, 0, 19));
			$fechaActual = new DateTime("2024-09-09 00:00:00");
			
	
			
			if ($candidatosDatosExtra->imss == 'true' ||  $fechaIniciobanderas <= $fechaActual  ) {
				//$fpdf->informacionB($candidatosDatosExtra, $candidatosCohabitan);
			} else {
				//$fpdf->bandera_pendientes($candidatosDatosExtra, "INFORMACION BASICA");
			}
          
         //$fpdf->beneficiarios($beneficiados);
			
	
				if ($candidatosDatosExtra->imss == 'true'  ||  $fechaIniciobanderas <= $fechaActual ) {
					
					
					if($candidatosDatosExtra->Salario_Cotizado =='Acudir subdelegación' || $candidatosDatosExtra->Semanas_Cotizadas =='Acudir subdelegación' ){
				$fpdf->bandera_subdelegacion($candidatosDatosExtra);
				} else{
					$fpdf->laboral($candidatosDatosExtra, $laboral, $cotizadas, $progresionSalarial, $inactividad);
					}
					
					
					
					
				} else {
					//$fpdf->bandera_pendientes($candidatosDatosExtra, "LABORAL");
				}
			
			
			//========================[DEMANDAS]===============================================
			$arrays = [
						$exp_RAL_laboral,
						$exp_RAL_civil,
						$exp_RAL_familiar,
						$exp_RAL_penal,
						$exp_RAL_administrativa,
						$exp_RAL_sin_materia
			];

    if (is_object($candidatosDatosExtra) && 
				!empty($candidatosDatosExtra->legal) && 
				$candidatosDatosExtra->legal == 'true' || 
				$fechaIniciobanderas <= $fechaActual) {
				
                $fpdf->seccionLegal();
                $fechaComparar = substr($datos_candidato->Fecha, 0, 19);
                $fechaComparar = new DateTime($fechaComparar);
                $fechaActual = new DateTime("2024-09-01 00:00:00");
				$fechaActual_bandera_Sin_porcentaje = new DateTime("2025-06-18 00:00:00");
						

                        if ($exp_RAL_laboral) {
				if ($fechaComparar >= $fechaActual)
					$fpdf->inforLegalDemandasPorcentaje($exp_RAL_laboral, 'I. Labor Lawsuits:');
				else
                	$fpdf->inforLegalDemandas($exp_RAL_laboral, 'I. Labor Lawsuits:');
            }

            if ($exp_RAL_civil) {
				if ($fechaComparar >= $fechaActual)
                	$fpdf->inforLegalDemandasPorcentaje($exp_RAL_civil, 'II. Civil Claims:');
				else
                	$fpdf->inforLegalDemandas($exp_RAL_civil, 'II. Civil Claims:');
            }

            if ($exp_RAL_familiar) {	
				if ($fechaComparar >= $fechaActual)
                	$fpdf->inforLegalDemandasPorcentaje($exp_RAL_familiar, 'III. Family Lawsuits:');
				else
                	$fpdf->inforLegalDemandas($exp_RAL_familiar, 'III. Family Lawsuits:');
            }

            if ($exp_RAL_penal) {
				if ($fechaComparar >= $fechaActual)
                	$fpdf->inforLegalDemandasPorcentaje($exp_RAL_penal, 'IV. Criminal proceedings:');
				else
                	$fpdf->inforLegalDemandas($exp_RAL_penal, 'IV. Criminal proceedings:');
            }

            if ($exp_RAL_administrativa) {
				if ($fechaComparar >= $fechaActual)
             	   $fpdf->inforLegalDemandasPorcentaje($exp_RAL_administrativa, 'V. Administrative Claims');
				else
             	   $fpdf->inforLegalDemandas($exp_RAL_administrativa, 'V. Administrative Claims');
            }

            if ($exp_RAL_sin_materia) {
				if ($fechaComparar >= $fechaActual)
                	$fpdf->inforLegalDemandasPorcentaje($exp_RAL_sin_materia, 'VI. Demands');
				else
                	$fpdf->inforLegalDemandas($exp_RAL_sin_materia, 'VI. Demands');
            }
              //  $fpdf->inforLegal($candidatoRAL, $candidatosDatosExtra);
				
		
				$allEmpty = true;
				foreach ($arrays as $arr) {
					if (!empty(array_filter($arr))) {
						$allEmpty = false;
						break;
					}
				}
				
	

		
					
					if($allEmpty){
					$fpdf->bandera_no_demandas();
				}
					
            } else {
                $fpdf->bandera_pendientes($candidatosDatosExtra, "INFORMACION LEGAL");
            }

			



			





			



			
				
			if($datos_candidato->ID_Empresa==180){
				if ($candidatosDatosExtra->fovissste == 'true'  ||  $fechaIniciobanderas <= $fechaActual ) {
					$fpdf->inforCredVivienda($candidatosDatosExtra);
				} else {
					$fpdf->bandera_pendientes($candidatosDatosExtra, "HOUSING CREDIT INFORMATION");
				}


			   if ($candidatosDatosExtra->imss == 'true'  ||  $fechaIniciobanderas <= $fechaActual ) {
					$fpdf->inforAdicional($candidatosDatosExtra);
				} else {
					$fpdf->bandera_pendientes($candidatosDatosExtra, "ADDITIONAL INFORMATION");
				}
			}
			
	        /* 
			if ($candidatosDatosExtra->legal == 'true'  ||  $fechaIniciobanderas <= $fechaActual ) {
				$fpdf->inforLaboral($candidatosDatosExtra);
			} else {
				$fpdf->bandera_pendientes($candidatosDatosExtra, "INFORMACION LABORAL");
			}
			*/
						
			
			$fpdf->aviso();

            $fpdf->Output('I', 'ISELA - ' . utf8_decode($nombre) . '.pdf', true);
        } else {
            header("location:" . base_url);
        }
    }

       
}

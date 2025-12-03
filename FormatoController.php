<?php

require_once 'libraries/fpdf/fpdf.php';
require_once 'helpers/FormatosSA/ESE.php';
require_once 'helpers/FormatosSA/InvestigacionLaboral.php';
require_once 'helpers/FormatosSA/RAL.php';
require_once 'helpers/FormatosSA/ValidacionLicenciaFederalPDF.php';
require_once 'helpers/FormatosSA/ResultadoRAL.php';
require_once 'helpers/FormatosSA/ResumenResultadoRAL.php';
require_once 'helpers/FormatosSA/SOI.php';
require_once 'helpers/FormatosSA/SOIQR.php';
require_once 'helpers/FormatosSA/ISELA.php';
require_once 'helpers/FormatosSA/ISELAV2.php';
require_once 'helpers/FormatosSA/ISELAV2ING.php';
require_once 'helpers/FormatosSA/AssessmentApplicantReport.php';
require_once 'helpers/FormatosSA/AssessmentComparativeReport.php';

require_once 'helpers/DC3.php';
require_once 'helpers/Kardex.php';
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
require_once 'models/RH/Employees.php';
require_once 'models/RH/Positions.php';
require_once 'models/RH/Department.php';
require_once 'models/RH/EmployeeAvatar.php';
require_once 'models/RH/Employee_trainings.php';
require_once 'models/RH/EmployeeContact.php';
require_once 'models/RH/HistoryPositions.php';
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

//tabla de documentos pdf 
require_once 'models/RH/UploadGeneralDocuments.php';
require_once 'models/SA/Imagen.php';
require_once 'models/SA/DocumentosSA.php';
require_once 'models/Wasabi.php';

require_once 'models/IngeniAPI/ObtenerPdfDeCorreo.php';

require_once 'helpers/Bandera.php';
require_once 'models/SA/SOIScore.php';
require_once 'helpers/FormatosSA/SOIScorePDF.php';


class FormatoController
{

    public function ese()
    {
        if (isset($_GET['candidato']) && !empty($_GET['candidato'])) {
            $folio = Encryption::decode($_GET['candidato']);
			Utils::CandidatoHaFirmado($folio);
		
            $candidato = new CandidatosDatos();
            $candidato->setCandidato($folio);

            $candidato_datos = $candidato->getOne();
			
			$candidatoObj = new Candidatos();
            $candidatoObj->setCandidato($folio);

            $candidatoObj = $candidatoObj->getOne();
			$il_finalizada = $candidatoObj->Fecha_Entregado_INV != null;
			$preguntas = $candidato->GetCandidateAnswers();
			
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
                $estudios->setRenglon(1);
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

            $ubicacion_calle = new Imagen();
            $ubicacion_calle->setCandidato($folio);
            $ubicacion_calle->setFolio_Origen(321);
            $ubicacion_calle->setTabla('Documentos');
            $ubicacion_calle = $ubicacion_calle->getImagenUrlAndType();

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

            //Ubicacion Foranea
            $ubicacion_foranea = new CandidatosUbicacionForanea();
            $ubicacion_foranea->setCandidato($folio);
            $ubicacion_foranea = $ubicacion_foranea->getOneForanea();

            //Teletrabajo
            $encuesta = new AspirantesHomeOffice();
            $encuesta->setCandidato($folio);
            $aspirante = $encuesta->getOneByCandidato();

            $encuesta = new TrabajadoresHomeOffice();
            $encuesta->setCandidato($folio);
            $trabajador = $encuesta->getOneByCandidato();

            $diasEncuesta = new DiasAspirantesHomeOffice();
            $diasEncuesta->setCandidato($folio);
            $datos_dias = $diasEncuesta->getOneByCandidato();
			$registrosPatronales = $laboral->getLaboralesPorCandidatoReporteIsela();
			
			
			
			//Creacion de pdf 
            $pdf = new ESE("P", "pt", "Letter");
            require('./libraries/fpdf/makefont/makefont.php');
            $pdf->qr = false;
            require_once './libraries/phpqrcode/qrlib.php';

            $dir = './libraries/phpqrcode/tmp/';
            if (!file_exists($dir))
                mkdir($dir);
            $qrFile = 'qr' . uniqid() . '.png';
            $videollamada = base_url . 'ServicioApoyo/previa&candidato=' . Encryption::encode($_GET['candidato']);

            QRcode::png($videollamada, $dir . $qrFile, 'M', 8, 6);
            $pdf->qr = $dir . $qrFile;
            //$pdf->Enlace_Drive = $candidato_datos->Enlace_Drive;
            $pdf->Enlace_Drive = $videollamada;
            //}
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
            $pdf->Tiene_Beca = $candidato_datos->Tiene_Beca;

            $pdf->banderaFecha = Utils::banderaFechaActualzar('2024-02-16', $candidato_datos->Creado);
            $pdf->banderaFecha2 = Utils::banderaFechaActualzar('2024-05-17', $candidato_datos->Creado);

            if (isset($_GET['inv'])) { //========================================UNION
                $candidato_segundo = new CandidatosDatos();
                $candidato_segundo->setCandidato($folio_segundo);
                $candidato_datos_segundo = $candidato_segundo->getOne();
                $candidato_datos_segundo->Usuario_Final_ESE = $candidato_datos->Usuario_Final_ESE;
                $candidato_datos_segundo->Verificador = $candidato_datos->Verificador;

                $obs_segundo = new CandidatosObsGenerales();
                $obs_segundo->setCandidato($folio_segundo);
                $observaciones_segundo = $obs_segundo->getObservacionesPorCandidato();
                $observacionesViabilidad = $observaciones_segundo ? $observaciones_segundo->Viable : '';
            }


            $datos_candidato = isset($_GET['inv']) ? $candidato_datos_segundo : $candidato_datos;
            $pdf->setPortada($datos_candidato, $observacionesViabilidad);
			
			
			
			
						// ============== INSERTAR SOI SCORE (2 PÁGINAS) ==============
			if (Bandera::SOIScoreActivo($candidato_datos)) {
				try {
					$soi_model = new SOIScore();
					$soi_model->setCandidato($folio);
				    $soi_data = $soi_model->getSOIData();

					if (!$soi_data['error'] && $soi_data['scores'] && is_array($soi_data['plan_ia'])) {
						$temp_pdf = new SOIScorePDF("P", "pt", "Letter");
						$temp_pdf->AliasNbPages();

						if (file_exists('libraries/fpdf/font/SinkinSans-400Regular.php')) {
							@$temp_pdf->AddFont('SinkinSans', '', 'SinkinSans-400Regular.php');
						}
						if (file_exists('libraries/fpdf/font/SinkinSans-700Bold.php')) {
							@$temp_pdf->AddFont('SinkinSans', 'B', 'SinkinSans-700Bold.php');
						}
						// IMPORTANTE: Guardar plan IA antes de generar portada para usar resumen ejecutivo personalizado
						$temp_pdf->setPlan_IA($soi_data['plan_ia']);
						$temp_pdf->setPortada($candidato_datos, $soi_data['scores']);
						$temp_pdf->setPlanDeAccion($soi_data['plan_ia']);

						$temp_file = 'libraries/phpqrcode/tmp/soi_score_' . $folio . '_' . time() . '.pdf';
						$temp_pdf->Output('F', $temp_file);

						$footer_original = $pdf->tieneFooter;
						$pdf->tieneFooter = true;
						$pdf->AddPagesFromPDF($temp_file, false);
						$pdf->tieneFooter = $footer_original;

						if (file_exists($temp_file)) {
							unlink($temp_file);
						}
					} else {
						error_log("SOI Score omitido para candidato $folio: " . ($soi_data['mensaje'] ?? 'Error desconocido'));
					}
				} catch (Exception $e) {
					// Corrección: concatenar el mensaje de la excepción
					error_log("Error generando SOI Score para candidato $folio: " . $e->getMessage());
				}
			}
			// ============== FIN INSERCIÓN SOI SCORE ==============


			
			
			
            $pdf->SetMargins(10, 100, 10);
            $pdf->tieneHeader = true;

			if (Utils::todosLosPuntosSonCero($candidato_datos) && $candidato_datos->ID_Empresa != 304 && $il_finalizada && 
				
				!Bandera::SOIScoreActivo($candidato_datos)) {
				$pdf->setSistemapuntos($candidato_datos);
			}
			
			if ($candidato_datos->ID_Empresa == 480 || $candidato_datos->ID_Empresa == 413 ) {
				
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
            if ($conociendo_candidato)
                $pdf->setConociendoCandidato($conociendo_candidato);
            if (count($escolaridad) != 0)
                $pdf->setEstudios($escolaridad, $candidato_datos);

            //================INVESTIGACION=============
            if ($candidato_datos->ID_Empresa != 144 &&   $candidato_datos->ID_Empresa != 1715 && $candidato_datos->Servicio_Solicitado != 'VD' && $il_finalizada) {
                $pdf->setReferenciasLaborales($referencias_laborales, $candidato_datos->Cliente, $candidato_datos->ID_Empresa, $candidato_datos);
                $pdf->setInvestigacionLaboral($investigacion, $candidato_datos->ID_Empresa, $candidato_datos, $anosLaborando);

				if(Bandera::SOIFormatoFechaFinInv($candidato_datos) && $referencias_laborales){
					$pdf->setPreguntasSOI($referencias_laborales);
				}

								
                $pdf->setResultadoInvestigacionLaboral($observaciones, $candidato_datos->ID_Empresa, $candidato_datos);
                $pdf->setNotasLegales($ral);
            } else if (isset($_GET['inv'])) {
                ///====================UNION======================
                $investigacion_segundo = new Investigacion_Laboral;
                $investigacion_segundo->setCandidato($folio_segundo);
                $investigacion_segundo = $investigacion_segundo->getOne();

                $laboral_segundo = new CandidatosLaborales();
                $laboral_segundo->setCandidato($folio_segundo);
                $referencias_laborales_segundo = $laboral_segundo->getRegistrosReporte();

                $obs_segundo = new CandidatosObsGenerales();
                $obs_segundo->setCandidato($folio_segundo);
                $observaciones_segundo = $obs_segundo->getObservacionesPorCandidato();
                $observacionesViabilidad_segundo = $observaciones_segundo ? $observaciones_segundo->Viable : '';

                $pdf->setReferenciasLaborales($referencias_laborales_segundo, $candidato_datos->Cliente, $candidato_datos->ID_Empresa, $candidato_datos);
                $pdf->setInvestigacionLaboral($investigacion_segundo, $candidato_datos->ID_Empresa, $candidato_datos, $anosLaborando);
				
				if(Bandera::SOIFormatoFechaFinInv($candidato_datos)&& $referencias_laborales){
					$pdf->setPreguntasSOI($referencias_laborales);
				}
				
                $pdf->setResultadoInvestigacionLaboral($observaciones_segundo, $candidato_datos->ID_Empresa, $candidato_datos);
                $pdf->setNotasLegales($ral);
            }
			
			if (Utils::todosLosPuntosSonCero($candidato_datos) && $candidato_datos->ID_Empresa == 304) {
				$pdf->setSistemapuntos($candidato_datos);
			}
				


            if (!strpos($candidato_datos->Servicio_Solicitado, 'ISELA') && $candidato_datos->Servicio_Solicitado != 'VD') {
                // $pdf->setDocumentacionPresentada($doc_adjuntos, $candidato_datos);
            }
			
            $pdf->setHistorialSalud($historial_salud, $salud_seguros);
            $pdf->setSalud($historial_salud, $salud_seguros);
            $pdf->setSociales($candidato_datos);
            if ($cohabitantes || $candidato_datos->Comentario_Cohabitan){
                if($candidato_datos->Servicio_Solicitado == 'ESE SMART'){
                    $pdf->setCohabitantesESE($cohabitantes, $candidato_datos);
                } else {
                    $pdf->setCohabitantes($cohabitantes, $candidato_datos);
                }
            }
			
            $pdf->setCirculoFamiliar($circulo_familiar);
            $pdf->setVivienda($vivienda, $ubicacion, $candidato_datos->Comentario_Vivienda, $candidato_datos);

            if ($ubicacion_foranea) { //  ibero 1921
                $pdf->setUbicacionForanea($ubicacion_foranea);
            }

            $pdf->setEnseres($enseres);
            if ($ubicacion_exterior) {
                $pdf->setFotoExteriorDomicilio($ubicacion_exterior);
            }
			
            if ($ubicacion_no_exterior) {
                $pdf->setFotoNoExteriorDomicilio($ubicacion_no_exterior);
            }
			
            if ($ubicacion_interior) {
                $pdf->setFotoInteriorDomicilio($ubicacion_interior);
            }


            $pdf->setFotoUbicacionGeografica($ubicacion_geografica);
            $pdf->setFotoUbicacionCalle($ubicacion_calle);
            $pdf->setReferencias($referencias, $candidato_datos);
			
			$fechaSolicitud = new DateTime($candidato_datos->Fecha);
			$fecha_liberacion_smart = new DateTime("2025-10-16 00:00:00");

          if ($fechaSolicitud >= $fecha_liberacion_smart && $candidato_datos->Servicio_Solicitado == 'ESE SMART'){
			    $pdf->setEconomiaFamiliar($ingresos, $egresos, $candidato_datos->Comentario_Economia);

		  }
	
		

            if ($candidato_datos->Servicio_Solicitado != 'ESE SMART' ) {
                $pdf->setEconomiaFamiliar($ingresos, $egresos, $candidato_datos->Comentario_Economia);
				
			   if( $candidato_datos->Tiene_Beca != 1){
                $pdf->setInformacionFinanciera($creditos, $cuentas, $seguros, $candidato_datos->INFONAVIT);
                $pdf->setInformacionPatrimonial($inmuebles, $vehiculos);
			   }
            }
			
			
            //Participacion_Candidato,Entorno_Familiar, Referencias_Vecinales
            if (is_object($observaciones) && $observaciones->Participacion_Candidato != NULL && $observaciones->Entorno_Familiar != 0 && $observaciones->Referencias_Vecinales != NULL) {
                $pdf->setConclusiones($observaciones, $candidato_datos);
            }
            $pdf->setAnalisisVerificacion($observaciones, $candidato_datos);
						
			if($preguntas){
				$pdf->setPreguntasclientes($preguntas);
			}

            //imagenes
            $this->documentacion_imagenes($folio, $candidato_datos, $pdf);


            //Formato Homeoffice
            if ($trabajador == true  || $aspirante == true) {
                $candidato =  new CandidatosDatos();
                $candidato->setCandidato($folio);
                $datos_candidato = $candidato->getOne();

                $actividad = '';
                if (isset($aspirante) && isset($aspirante) && $aspirante->estatus == 1) {
                    $actividad .= $aspirante->actividad_actual;
                }

                if (isset($trabajador) && isset($trabajador) && $trabajador->estatus == 1) {
                    $actividad .= ' ' . $trabajador->actividad_actual;
                }

                if (isset($aspirante) && $aspirante->estatus == 1) {
					$pdf->datos($datos_candidato, $actividad);
                    $pdf->seccionUno($datos_dias, $aspirante);
                }
				
				if (isset($trabajador) && $trabajador->estatus == 1) {
					$pdf->datos($datos_candidato, $actividad);
                    $pdf->seccionDos($trabajador);
                }				
            }
			
			if($candidato_datos->Cliente==2234){
				//$pdf->setSemanasCotizadas($registrosPatronales);
			}
			
			if (in_array($candidato_datos->ID_Empresa, ['480', '413','82'], true)) {
					$this->documento_wasabi($folio, $pdf);//documento por wasabi 
			}

	

            $pdf->Output('I', 'VD ' . utf8_decode($nombre) . '.pdf', true);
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
			$preguntas = $candidato->GetCandidateAnswers();
			
			
			$candidatoObj = new Candidatos();
            $candidatoObj->setCandidato($folio);

            $candidatoObj = $candidatoObj->getOne();

            Utils::isClienteVetado($candidato_datos->Cliente, $candidato_datos->Razon);
		    

            $nombre = utf8_encode($candidato_datos->Nombres . ' ' . $candidato_datos->Apellido_Paterno . ' ' . $candidato_datos->Apellido_Materno);
            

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

            $cliente = new Clientes();
            $cliente->setCliente($candidato_datos->Cliente);
            $cliente = $cliente->getOne();
            $anosLaborando = $cliente->años_laborando;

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
            $ral->setCandidato($folio);
            $ral = $ral->getOne();

            //Teletrabajo
            $encuesta = new AspirantesHomeOffice();
            $encuesta->setCandidato($folio);
            $aspirante = $encuesta->getOneByCandidato();

            $encuesta = new TrabajadoresHomeOffice();
            $encuesta->setCandidato($folio);
            $trabajador = $encuesta->getOneByCandidato();

            $diasEncuesta = new DiasAspirantesHomeOffice();
            $diasEncuesta->setCandidato($folio);
            $datos_dias = $diasEncuesta->getOneByCandidato();

			

			
			
            $pdf = new InvestigacionLaboral("P", "pt", "Letter");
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
            $pdf->banderaFecha = Utils::banderaFechaActualzar('2024-02-16', $candidato_datos->Creado);
            $pdf->banderaFecha2 = Utils::banderaFechaActualzar('2024-05-17', $candidato_datos->Creado);
            $pdf->setPortadaInvestigacion($candidato_datos, $observacionesViabilidad);
            $pdf->SetMargins(10, 100, 10);
			
						// ============== INSERTAR SOI SCORE (2 PÁGINAS) ==============
			if (Bandera::SOIScoreActivo($candidato_datos)) {
				try {
					$soi_model = new SOIScore();
					$soi_model->setCandidato($folio);
				    $soi_data = $soi_model->getSOIData();

					if (!$soi_data['error'] && $soi_data['scores'] && is_array($soi_data['plan_ia'])) {
						$temp_pdf = new SOIScorePDF("P", "pt", "Letter");
						$temp_pdf->AliasNbPages();

						if (file_exists('libraries/fpdf/font/SinkinSans-400Regular.php')) {
							@$temp_pdf->AddFont('SinkinSans', '', 'SinkinSans-400Regular.php');
						}
						if (file_exists('libraries/fpdf/font/SinkinSans-700Bold.php')) {
							@$temp_pdf->AddFont('SinkinSans', 'B', 'SinkinSans-700Bold.php');
						}
						// IMPORTANTE: Guardar plan IA antes de generar portada para usar resumen ejecutivo personalizado
						$temp_pdf->setPlan_IA($soi_data['plan_ia']);
						$temp_pdf->setPortada($candidato_datos, $soi_data['scores']);
						$temp_pdf->setPlanDeAccion($soi_data['plan_ia']);
						
							
	

						$temp_file = 'libraries/phpqrcode/tmp/soi_score_' . $folio . '_' . time() . '.pdf';
						$temp_pdf->Output('F', $temp_file);
	
						$footer_original = $pdf->tieneFooter;
						$pdf->tieneFooter = true;
						$pdf->AddPagesFromPDF($temp_file, false);
						$pdf->tieneFooter = $footer_original;

						if (file_exists($temp_file)) {
							unlink($temp_file);
						}
					} else {
						error_log("SOI Score omitido para candidato $folio: " . ($soi_data['mensaje'] ?? 'Error desconocido'));
					}
				} catch (Exception $e) {
					// Corrección: concatenar el mensaje de la excepción
					error_log("Error generando SOI Score para candidato $folio: " . $e->getMessage());
				}
			}
			// ============== FIN INSERCIÓN SOI SCORE ==============

			
            $pdf->tieneHeader = true;
			
		
						
			if (Utils::todosLosPuntosSonCero($candidato_datos) && $candidato_datos->ID_Empresa != 304 &&!Bandera::SOIScoreActivo($candidato_datos)) {
				$pdf->setSistemapuntos($candidato_datos);
			}
			
			if ($candidato_datos->ID_Empresa == 480 || $candidato_datos->ID_Empresa == 413) {
                  $checklistCharger = new Candidatos();
                $checklistCharger->setCandidato($folio);
                $licencia = $checklistCharger->getLicencia();
								if(!empty($licencia) && $candidato_datos->Candidato != 175008){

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
                    $pdf->setEstudios($escolaridad, $candidato_datos);
                    $pdf->setCohabitantes($cohabitantes, $candidato_datos);
                    $pdf->setFotoUbicacionGeografica($ubicacion_geografica);
                    $pdf->setFotoUbicacionCalle($ubicacion_calle);
                    //aqui iba referencia
                }
            }
            $pdf->setReferencias($referencias, $candidato_datos);
            if ($candidato_datos->ID_Empresa == 35) {
                $pdf->setFotoUbicacionGeografica($ubicacion_geografica);
                $pdf->setFotoUbicacionCalle($ubicacion_calle);
            }
            $pdf->setInvestigacionLaboral($investigacion, $candidato_datos->ID_Empresa, $candidato_datos, $anosLaborando);
            $pdf->setReferenciasLaborales($referencias_laborales, $candidato_datos->Cliente, $candidato_datos->ID_Empresa, $candidato_datos);
			
			if(Bandera::SOIFormatoFechaFinInv($candidato_datos) && $referencias_laborales){
					$pdf->setPreguntasSOI($referencias_laborales);
			}

			
			if ($observaciones)
                $pdf->setResultadoInvestigacionLaboral($observaciones, $candidato_datos->ID_Empresa, $candidato_datos);
            $pdf->setNotasLegales($ral);

			if($preguntas){
				$pdf->setPreguntasclientes($preguntas);
			}
			
			
					

		
			
			if (Utils::todosLosPuntosSonCero($candidato_datos) && $candidato_datos->ID_Empresa == 304 &&!Bandera::SOIScoreActivo($candidato_datos)) {
				$pdf->setSistemapuntos($candidato_datos);
				
			
			}
            //imagenes
            $this->documentacion_imagenes($folio, $candidato_datos, $pdf);


            //Formato Homeoffice
        
 			if ($trabajador == true  || $aspirante == true) {
                $candidato =  new CandidatosDatos();
                $candidato->setCandidato($folio);
                $datos_candidato = $candidato->getOne();

                $actividad = '';
                if (isset($aspirante) && isset($aspirante) && $aspirante->estatus == 1) {
                    $actividad .= $aspirante->actividad_actual;
                }

                if (isset($trabajador) && isset($trabajador) && $trabajador->estatus == 1) {
                    $actividad .= ' ' . $trabajador->actividad_actual;
                }

				
	
                if (isset($aspirante) && $aspirante->estatus == 1) {
					$pdf->datos($datos_candidato, $actividad);
                    $pdf->seccionUno($datos_dias, $aspirante);
                }

				
				if (isset($trabajador) && $trabajador->estatus == 1) {
					$pdf->datos($datos_candidato, $actividad);
                    $pdf->seccionDos($trabajador);
                }
				
            }

			
				if (in_array($candidato_datos->ID_Empresa, ['480', '413','82'], true)) {//Charger
					$this->documento_wasabi($folio, $pdf);//documento por wasabi 
			}

            $pdf->Output('I', 'IL ' . utf8_decode($nombre) . '.pdf', true);
        } else {
            header("location:" . base_url);
        }
    }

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
            $ID = $candidato_datos->ID_Busqueda_RAL;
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


            $pdf = new ResumenResultadoRAL("P", "pt", "Letter");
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

            if (count($expedientes_RAL) == 0  || $candidato_datos->ID_Empresa == 35 || $candidato_datos->ID_Empresa == 401) {
                if ($candidato_datos->ID_Empresa != 565 && $candidato_datos->ID_Empresa != 523) {
                    $pdf->setResultados($ral);
                }
            }


            if ($candidato_datos->ID_Empresa == 565 || $candidato_datos->ID_Empresa == 523) {
                $pdf->setResultadosDemandas($ral);
            }

            $pdf->setMarcoLegal($ral->Comentarios);
            $pdf->SetTitle(utf8_encode(utf8_decode('Búsqueda de RAL de ' . $busqueda_RAL->Nombres . ' ' . $busqueda_RAL->Apellidos)), true);
            $pdf->SetMargins(10, 100, 10);

            if (count($expedientes_RAL) != 0  && $candidato_datos->ID_Empresa != 35 && $candidato_datos->ID_Empresa != 401  && $candidato_datos->ID_Empresa != 413 && $candidato_datos->ID_Empresa != 480 && $candidato_datos->ID_Empresa != 102) {
                $pdf->setExpedientes($busqueda_RAL, $expedientes_RAL);
            }

            $pdf->Output('I', 'RAL ' . utf8_decode($nombre) . '.pdf', true);
        } else {
            header("location:" . base_url);
        }
    }

    public function validacion_licencia_federal()
    {
        if (isset($_GET['candidato']) && !empty($_GET['candidato'])) {
            $folio = Encryption::decode($_GET['candidato']);

            $candidato = new CandidatosDatos();
            $candidato->setCandidato($folio);
            $candidato_datos = $candidato->getOne();

			
			$candidatoObj = new Candidatos();
            $candidatoObj->setCandidato($folio);
            $candidatoObj = $candidatoObj->getOne();

             Utils::isClienteVetado($candidato_datos->Cliente, $candidato_datos->Razon);
		    

            $nombre = utf8_encode($candidato_datos->Nombres . ' ' . $candidato_datos->Apellido_Paterno . ' ' . $candidato_datos->Apellido_Materno);

            $perfil = new Imagen();
            $perfil->setFolio_Origen(0);
            $perfil->setTabla('Candidatos');
            $perfil->setCandidato($folio);
            $perfil = $perfil->getImagenUrlAndType();

            $vlf = new ValidacionLicenciaFederal();
            $vlf->setCandidato($folio);
            $vlf = $vlf->getOne();

            $pdf = new ValidacionLicenciaFederalPDF("P", "pt", "Letter");
            require('./libraries/fpdf/makefont/makefont.php');
            $pdf->AliasNbPages();
            $pdf->AddFont('SinkinSansLight', '', 'SinkinSans-300Light.php');
            $pdf->AddFont('SinkinSans', '', 'SinkinSans-400Regular.php');
            $pdf->AddFont('SinkinSans', 'I', 'SinkinSans-400Italic.php');
            $pdf->AddFont('SinkinSans', 'B', 'SinkinSans-700Bold.php');
            $pdf->AddFont('SinkinSans', 'BI', 'SinkinSans-700BoldItalic.php');
            $pdf->AddFont('SinkinSansBold', 'B', 'SinkinSans-800Black.php');
            $pdf->SetTitle("Validación Licencia Federal " . utf8_decode($nombre), true);
            $pdf->SetMargins(0, 55, 0, 0);
            $pdf->nombre = $nombre;
            $pdf->SetMargins(10, 100, 10);
            $pdf->tieneHeader = true;
            $pdf->setDatosGenerales($vlf, $perfil);
            $pdf->Output('I', 'VLF ' . utf8_decode($nombre) . '.pdf', true);
        } else {
            header("location:" . base_url);
        }
    }

    public function resultado_RAL()
    {
        if (isset($_GET['expediente']) && !empty($_GET['expediente'])) {
            $ID = Encryption::decode($_GET['expediente']);

            $exp_RAL = new Expediente_RAL();
            $exp_RAL->setID($ID);
            $expedientes_RAL = $exp_RAL->getOne();
			
			if (!is_object($expedientes_RAL) && $expedientes_RAL == false) {
                header("location:" . base_url);
            }
            $expedientes_RAL->Fecha = Utils::validateDate($expedientes_RAL->Fecha) ? Utils::getDate($expedientes_RAL->Fecha):'';

            $acuerdo_RAL = new Acuerdos_RAL();
            $acuerdo_RAL->setID_Expediente_RAL($expedientes_RAL->ID);
            $acuerdos = $acuerdo_RAL->getAcuerdosPorExpediente();
            for ($j = 0; $j < count($acuerdos); $j++)
                $acuerdos[$j]['Fecha'] = $acuerdos[$j]['Fecha'] ? Utils::getDate($acuerdos[$j]['Fecha']) : '';
            //array_push($expediente, array('acuerdos' => $acuerdos));
            $expedientes_RAL->acuerdos = $acuerdos;

            $pdf = new ResultadoRAL("P", "pt", "Letter");
            require('./libraries/fpdf/makefont/makefont.php');
            $pdf->AliasNbPages();
            $pdf->AddFont('SinkinSansLight', '', 'SinkinSans-300Light.php');
            $pdf->AddFont('SinkinSans', '', 'SinkinSans-400Regular.php');
            $pdf->AddFont('SinkinSans', 'I', 'SinkinSans-400Italic.php');
            $pdf->AddFont('SinkinSans', 'B', 'SinkinSans-700Bold.php');
            $pdf->AddFont('SinkinSans', 'BI', 'SinkinSans-700BoldItalic.php');
            $pdf->AddFont('SinkinSansBold', 'B', 'SinkinSans-800Black.php');
            $pdf->SetTitle(utf8_encode(utf8_decode($expedientes_RAL->Actor . ' | Exp ' . $expedientes_RAL->Toca)), true);
            $pdf->SetMargins(10, 100, 10);

            $pdf->setExpediente($expedientes_RAL);
            $pdf->setAcuerdos($expedientes_RAL);
            $pdf->Output('I', utf8_decode($expedientes_RAL->Actor . ' | Exp ' . $expedientes_RAL->Toca) . '.pdf', true);
        } else {
            header("location:" . base_url);
        }
    }

    public function resumen_resultado_RAL()
    {
        if (isset($_GET['busqueda']) && !empty($_GET['busqueda'])) {
            $ID = Encryption::decode($_GET['busqueda']);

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


            $pdf = new ResumenResultadoRAL("P", "pt", "Letter");
            require('./libraries/fpdf/makefont/makefont.php');
            $pdf->AliasNbPages();
            $pdf->AddFont('SinkinSansLight', '', 'SinkinSans-300Light.php');
            $pdf->AddFont('SinkinSans', '', 'SinkinSans-400Regular.php');
            $pdf->AddFont('SinkinSans', 'I', 'SinkinSans-400Italic.php');
            $pdf->AddFont('SinkinSans', 'B', 'SinkinSans-700Bold.php');
            $pdf->AddFont('SinkinSans', 'BI', 'SinkinSans-700BoldItalic.php');
            $pdf->AddFont('SinkinSansBold', 'B', 'SinkinSans-800Black.php');
            $pdf->SetTitle(utf8_encode(utf8_decode('Búsqueda de RAL de ' . $busqueda_RAL->Nombres . ' ' . $busqueda_RAL->Apellidos)), true);
            $pdf->SetMargins(10, 100, 10);

            $pdf->setExpedientes($busqueda_RAL, $expedientes_RAL);
            $pdf->Output('I', (utf8_decode('Búsqueda de RAL de ') . utf8_decode($busqueda_RAL->Nombres) . ' ' . utf8_decode($busqueda_RAL->Apellidos) . '.pdf'), true);
        } else {
            header("location:" . base_url);
        }
    }

    public function soi()
    {
        if (isset($_GET['candidato']) && !empty($_GET['candidato'])) {
            $folio = Encryption::decode($_GET['candidato']);

            $candidato = new CandidatosDatos();
            $candidato->setCandidato($folio);
            $candidato = $candidato->getOne();

			
			$candidatoObj = new Candidatos();
            $candidatoObj->setCandidato($folio);
            $candidatoObj = $candidatoObj->getOne();

             Utils::isClienteVetado($candidato->Cliente, $candidato->Razon);

            $vl = new ValidacionLicenciaFederal();
            $vl->setCandidato($folio);
            $vl = $vl->getOne();

            $pdf = new SOI("P", "pt", "A4");
            require('./libraries/fpdf/makefont/makefont.php');
            $pdf->candidato = $candidato;
            $pdf->vl = $vl;
            $pdf->AliasNbPages();
            $pdf->AddFont('JosefinSans', '', 'JosefinSans-Regular.php');
            $pdf->AddFont('JosefinSans', 'B', 'JosefinSans-Bold.php');
            $pdf->AddFont('AmsterdamOne', '', 'AmsterdamOne-eZ12l.php');
            $pdf->AddFont('Antic', '', 'Antic-Regular.php');
            $pdf->AddFont('Sukar', '', 'Sukar Regular.php');
            $pdf->AddFont('Sukar', 'B', 'Sukar Bold.php');
            $pdf->SetTitle("SOI " . utf8_decode($candidato->Nombres . ' ' . $candidato->Apellido_Paterno . ' ' . $candidato->Apellido_Materno), true);
            $pdf->Output('I', 'SOI ' . utf8_decode($candidato->Nombres . ' ' . $candidato->Apellido_Paterno . ' ' . $candidato->Apellido_Materno) . '.pdf', true);
        } else
            header("location:" . base_url);
    }

    public function dc3()
    {
        if (isset($_GET['id']) && !empty($_GET['id'])) {
            require_once 'models/RH/WorkerRepresentative.php';


            $id = Encryption::decode($_GET['id']);
            $employee_training = new Employee_trainings();
            $employee_training->setId($id);
            $data = $employee_training->getOne();


            $representative = new WorkerRepresentative();
            $representative->setCliente($_SESSION['id_cliente']);
            $representative_worker = $representative->getOneByCliente();

            $data->Representante_Trabajadores = $representative_worker->full_name;

            $pdf = new DC3("P", "pt", "Letter");
            require('./libraries/fpdf/makefont/makefont.php');
            $pdf->AliasNbPages();
            $pdf->AddFont('Arial', '', 'arial.php');
            $pdf->AddFont('Arial', 'B', 'arialbd.php');
            $pdf->AddFont('ArialMT', '', 'arialmt.php');
            $pdf->AddFont('ArialMT-Light', '', 'arialmtlight.php');
            $pdf->SetTitle("DC3 " . utf8_encode(utf8_decode($data->first_name . ' ' . $data->surname)), true);
            $pdf->SetMargins(0, 55, 0, 0);
            $pdf->SetMargins(10, 100, 10);
            $pdf->setDatosTrabajador($data);
            $pdf->setDatosEmpresa($data);
            $pdf->setDatosCapacitacion($data);
            $pdf->setDatosFirmas($data);
            $pdf->setInstrucciones();
            $pdf->Output('I', 'DC3.pdf', true);
        } else {
            header("location:" . base_url);
        }
    }

    public function kardex()
    {
        if (isset($_GET['id']) && !empty($_GET['id'])) {
            $id = Encryption::decode($_GET['id']);
            $employee = new Employees();
            $employee->setId($id);
            $employee = $employee->getOne();

            $positionObj = new Positions();
            $positionObj->setId($employee->id_position);
            $positionObj->setStatus(1);
            $position = $positionObj->getOne();

            $department = new Department();
            $department->setId($position->id_department);
            $department = $department->getOne();

            $avatar = new EmployeeAvatar();
            $avatar->setId_employee($employee->id);
            $avatar = $avatar ? $avatar->getOneByIdEmployee()->image : $avatar;

            $employee_contacts = new EmployeeContact();
            $employee_contacts->setId_employee($id);
            $employee_contacts = $employee_contacts->getOne();

            $historyPositionsObj = new HistoryPositions();
            $historyPositionsObj->setId_employee($id);
            $employmentHistory = $historyPositionsObj->getAllByIdEmployee();

            $employee_trainingsObj = new Employee_trainings();
            $employee_trainingsObj->setId_employee($id);
            $employee_trainings = $employee_trainingsObj->getAllByIdEmployee();

            $pdf = new kardex("P", "pt", "A4");
            require('./libraries/fpdf/makefont/makefont.php');
            $pdf->AliasNbPages();
            $pdf->AddFont('OpenSansLight', '', 'OpenSans-Light.php');
            $pdf->AddFont('OpenSansExtraBold', 'B', 'OpenSans-ExtraBold.php');
            $pdf->SetTitle("Kardex " . utf8_encode(utf8_decode($employee->first_name . ' ' . $employee->surname)), true);
            $pdf->SetMargins(60, 100, 10);
            $pdf->AddPage();
            $pdf->setDatosGenerales($employee, $avatar, $department, $position);
            $pdf->setDatosPersonales($employee);
            $pdf->setDatosContacto($employee_contacts);
            $pdf->setHistorialPuestos($employmentHistory);
            $pdf->setCapacitaciones($employee_trainings);
            $pdf->setEvaluaciones($employee_trainings);
            $pdf->Output('I', 'Kardex.pdf', true);
        } else {
            header("location:" . base_url);
        }
    }

    public function soiqr()
    {
        if (isset($_GET['candidato']) && !empty($_GET['candidato'])) {
            $folio = Encryption::decode($_GET['candidato']);
            $candidato = new CandidatosDatos();
            $candidato->setCandidato($folio);
            $candidato_datos = $candidato->getOne();
            $nombre = ($candidato_datos->Nombres . ' ' . $candidato_datos->Apellido_Paterno . ' ' . $candidato_datos->Apellido_Materno);

            $vl = new ValidacionLicenciaFederal();
            $vl->setCandidato($folio);
            $vl = $vl->getOne();

            $perfil = new Imagen();
            $perfil->setFolio_Origen(0);
            $perfil->setTabla('Candidatos');
            $perfil->setCandidato($folio);
            $perfil = $perfil->getImagenUrlAndType();

            $soiImage = new SOIQR();
            $soiImage->credencial($candidato_datos, $vl, $perfil);

            header('Content-Type: image/png');
            imagepng($soiImage->image);
            imagedestroy($soiImage->image);
        } else
            header("location:" . base_url);
    }

    public function isela()
    {


        if (isset($_GET['candidato']) && !empty($_GET['candidato'])) {
            $Candidato = Encryption::decode($_GET['candidato']);
			Utils::CandidatoHaFirmado($Candidato);
	
            //==============Consultas=========================
            $candidatoObj = new Candidatos();
            $candidatoObj->setCandidato($Candidato);
            $candidato = $candidatoObj->getOne();

            $candidato_datos = new CandidatosDatos();
            $candidato_datos->setCandidato($Candidato);
            $datos_candidato = $candidato_datos->getOne();
		
             Utils::isClienteVetado($datos_candidato->Cliente, $datos_candidato->Razon);
		    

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

				$puntajesValidos = ['70%', '80%', '90%', '100%','70', '80', '90', '100'];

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
					$valor = $exp['homonymScore'] ?? $exp['score'] ?? $exp['homonymScore'];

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
            $datos_candidato->Homnimos = $candidatoRAL?->Homnimos??0;
            $datos_candidato->Nacimiento = DateTime::createFromFormat('Y-m-d', $datos_candidato->Nacimiento)->format('d/m/Y');

            if ($escolaridad) {
                $escolaridad->Vivienda_Propia = $candidatosDatosExtra?->Vivienda_Propia ?? '---';
            }
			
            $tipo = explode("-", $datos_candidato->semanasIMMSI_SSSTE);
            $semana_IMSS = !empty($tipo[0]) ? explode("/", $tipo[0]) : "/";
            $semana_ISSSTE = !empty($tipo[1]) ? explode("/", $tipo[1]) : "/";
			
            $lab = array(
                'lugar' => 'IMSS',
                'semanas' => $semana_IMSS[0] ?? '',
                'porcentaje' => $semana_IMSS[1] ?? ''
            );

            $lab2 = array(
                'lugar' => 'ISSSTE',
                'semanas' => $semana_ISSSTE[0] ?? '',
                'porcentaje' => $semana_ISSSTE[1] ?? ''
            );
            $cotizadas = array($lab, $lab2);

            $Semanas_Descontadas_IMSS = explode(" - ", $candidatosDatosExtra?->Semanas_Descontadas_IMSS??'');
            $perin = array('Institucion' => $Semanas_Descontadas_IMSS[0]??'', 
						   'Semanas' => $Semanas_Descontadas_IMSS[1]??'', 
						   'Dias' => $Semanas_Descontadas_IMSS[2]??'');
            $inactividad = array($perin);

            //==============Creacion de PDF=========================

            $fpdf = new ISELAV2('P', 'pt', 'Letter');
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
            $fecha_timestamp = strtotime($datos_candidato->Fecha); // Convierte la fecha del candidato a timestamp
            $dos_dias_antes = strtotime('2 days'); // Obtiene el timestamp de dos días antes de hoy


			if ($datos_candidato->Cliente == 2092 && $datos_candidato->Homnimos>0) {// CLIENTE EFYDE	
				 $fpdf->bandera_mensaje();
			}



            $fechaIniciobanderas = new DateTime(substr($datos_candidato->Fecha, 0, 19));
            $fechaActual = new DateTime("2024-09-09 00:00:00");

			$fechaActual = new DateTime("2024-09-09 00:00:00");
			$fechaActual_bandera_Sin_porcentaje = new DateTime("2025-06-18 00:00:00");

			
			//========================[INFORMACION DE COHABITANTES]===============================================
			/*
            if (is_object($candidatosDatosExtra) && !empty($candidatosDatosExtra->imss) && $candidatosDatosExtra->imss == 'true' ||  $fechaIniciobanderas <= $fechaActual) {
                $fpdf->informacionB($candidatosDatosExtra, $candidatosCohabitan);
            } else {
                $fpdf->bandera_pendientes($candidatosDatosExtra, "INFORMACION BASICA");
            }
            $fpdf->beneficiarios($beneficiados);
			*/

			
			
			//========================[INFORMACION DE ESCOLARIDAD]===============================================
	
			if (
				is_object($candidatosDatosExtra)  
				&& !empty($candidatosDatosExtra->cedula)
				&& $candidatosDatosExtra->cedula === 'true'
				&& $candidatosDatosExtra->cedula_nombre === 'true'
				|| $fechaIniciobanderas <= $fechaActual
			) {
				$fpdf->escolaridad($escolaridad);
            } else {
              //  $fpdf->bandera_pendientes($candidatosDatosExtra, "ESCOLARIDAD"); // ACELERADOR 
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
                  if (($fechaComparar <= $fechaActual_bandera_Sin_porcentaje && $fechaComparar >= $fechaActual) || $homonymLaboral)
                        $fpdf->inforLegalDemandasPorcentaje($exp_RAL_laboral, 'I. Demandas Laborales:');
                    else
                        $fpdf->inforLegalDemandas($exp_RAL_laboral, 'I. Demandas Laborales:');
                }

                if ($exp_RAL_civil) {
                  if (($fechaComparar <= $fechaActual_bandera_Sin_porcentaje && $fechaComparar >= $fechaActual) || $homonymCivil)
                        $fpdf->inforLegalDemandasPorcentaje($exp_RAL_civil, 'II. Demandas Civiles:');
                    else
                        $fpdf->inforLegalDemandas($exp_RAL_civil, 'II. Demandas Civiles:');
                }

                if ($exp_RAL_familiar) {
                  if (($fechaComparar <= $fechaActual_bandera_Sin_porcentaje && $fechaComparar >= $fechaActual)|| $homonymFamiliar)
                        $fpdf->inforLegalDemandasPorcentaje($exp_RAL_familiar, 'III. Demandas Familiares:');
                    else
                        $fpdf->inforLegalDemandas($exp_RAL_familiar, 'III. Demandas Familiares:');
                }

                if ($exp_RAL_penal) {
                    if (($fechaComparar >= $fechaActual) || $homonymPenal)
                        $fpdf->inforLegalDemandasPorcentaje($exp_RAL_penal, 'IV. Procesos Penales:');
                    else
                        $fpdf->inforLegalDemandas($exp_RAL_penal, 'IV. Procesos Penales:');
                }

                if ($exp_RAL_administrativa) {
                  if (($fechaComparar <= $fechaActual_bandera_Sin_porcentaje && $fechaComparar >= $fechaActual) || $homonymAdministrativa)
                        $fpdf->inforLegalDemandasPorcentaje($exp_RAL_administrativa, 'V. Demandas Administrativas');
                    else
                        $fpdf->inforLegalDemandas($exp_RAL_administrativa, 'V. Demandas Administrativas');
                }

                if ($exp_RAL_sin_materia) {					
                  if (($fechaComparar <= $fechaActual_bandera_Sin_porcentaje && $fechaComparar >= $fechaActual) || $homonymSinMateria)
                        $fpdf->inforLegalDemandasPorcentaje($exp_RAL_sin_materia, 'VI. Demandas');
                    else
                        $fpdf->inforLegalDemandas($exp_RAL_sin_materia, 'VI. Demandas');
                }
				
                $fpdf->inforLegal($candidatoRAL, $candidatosDatosExtra);
				
				
				
				$allEmpty = true;
				foreach ($arrays as $arr) {
					if($arr){
					if (!empty(array_filter($arr))) {
						$allEmpty = false;
						break;
					}
					}
				}
					
					if($allEmpty){
					// $fpdf->inforLegal($candidatoRAL, $candidatosDatosExtra);
					$fpdf->bandera_no_demandas();
				}
					
				
			
		
            } else {
                $fpdf->bandera_pendientes($candidatosDatosExtra, "INFORMACION LEGAL");
            }
			
			

            if ($datos_candidato->ID_Empresa == 180) {//ADN celeradora Empresarial No piden desde el 2024
                if ($candidatosDatosExtra->fovissste == 'true'  ||  $fechaIniciobanderas <= $fechaActual) {
                    $fpdf->inforCredVivienda($candidatosDatosExtra);
                } else {
                    $fpdf->bandera_pendientes($candidatosDatosExtra, "INFORMACION CREDITO DE VIVIENDA");
                }

                if ($candidatosDatosExtra->imss == 'true'  ||  $fechaIniciobanderas <= $fechaActual) {
                    $fpdf->inforAdicional($candidatosDatosExtra);
                } else {
                    $fpdf->bandera_pendientes($candidatosDatosExtra, "INFORMACION ADICIONAL");
                }
            }
			
			
			//========================[INFORMACION LABORAL]===============================================
				if ( $candidatosDatosExtra->Salario_Cotizado === 'Acudir subdelegación'
					|| $candidatosDatosExtra->Semanas_Cotizadas === 'Acudir subdelegación'
				) {
					
					
					$fpdf->bandera_subdelegacion($datos_candidato);
					
					
				} else {
/*
					if (
						is_object($candidatosDatosExtra)
						&& !empty($candidatosDatosExtra->imss)
						&& $candidatosDatosExtra->imss == 'false'
						|| $fechaIniciobanderas <= $fechaActual
					) {
						$fpdf->bandera_pendientes($candidatosDatosExtra, "LABORAL");
					}
*/
										
					
					if (
						is_object($candidatosDatosExtra)
						&& !empty($candidatosDatosExtra->imss)
						&& $candidatosDatosExtra->imss === 'true'
						|| $fechaIniciobanderas <= $fechaActual
					) {
						
						if(empty($laboral) && $datos_candidato->Edad >=18){
							$fpdf->bandera_no_laboral();
							//	$fpdf->laboral($candidatosDatosExtra, $laboral, $cotizadas, $progresionSalarial, $inactividad);

						}else if(count($laboral) >=1){
							
							$fpdf->laboral($candidatosDatosExtra, $laboral, $cotizadas, $progresionSalarial, $inactividad);
						}
					}
				}
         
            $fpdf->aviso();
            $fpdf->Output('I', 'ISELA - ' . utf8_decode($nombre) . '.pdf', true);
        } else {
            header("location:" . base_url);
        }
    }
	
	 public function iselaING()
    {

        if (isset($_GET['candidato']) && !empty($_GET['candidato'])) {
            $Candidato = Encryption::decode($_GET['candidato']);
            //==============Consultas=========================
            $candidatoObj = new Candidatos();
            $candidatoObj->setCandidato($Candidato);
            $candidato = $candidatoObj->getOne();

            $candidato_datos = new CandidatosDatos();
            $candidato_datos->setCandidato($Candidato);
            $datos_candidato = $candidato_datos->getOne();
             Utils::isClienteVetado($datos_candidato->Cliente,$datos_candidato->Razon);
		    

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
                $exp_RAL = new Expediente_RAL();
                $exp_RAL->setID_Busqueda_RAL($busqueda_RAL->ID);

                $exp_RAL->setMateria('LABORAL');
                $exp_RAL_laboral = $exp_RAL->getAllExpedientesPorBusquedaPorMateria();

                $exp_RAL->setMateria('CIVIL');
                $exp_RAL_civil = $exp_RAL->getAllExpedientesPorBusquedaPorMateria();

                $exp_RAL->setMateria('FAMILIAR');
                $exp_RAL_familiar = $exp_RAL->getAllExpedientesPorBusquedaPorMateria();

                $exp_RAL->setMateria('PENAL');
                $exp_RAL_penal = $exp_RAL->getAllExpedientesPorBusquedaPorMateria();

                $exp_RAL->setMateria('ADMINISTRATIVA');
                $exp_RAL_administrativa = $exp_RAL->getAllExpedientesPorBusquedaPorMateria();

                $exp_RAL_sin_materia = $exp_RAL->getAllExpedientesPorBusquedaSinMateria();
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
			
			$fechaIniciobanderas = new DateTime(substr($datos_candidato->Fecha, 0, 19));
			$fechaActual = new DateTime("2024-09-09 00:00:00");
			
	
			
			if ($candidatosDatosExtra->imss == 'true' ||  $fechaIniciobanderas <= $fechaActual  ) {
				//$fpdf->informacionB($candidatosDatosExtra, $candidatosCohabitan);
			} else {
				//$fpdf->bandera_pendientes($candidatosDatosExtra, "INFORMACION BASICA");
			}
          
         //$fpdf->beneficiarios($beneficiados);
			
		
			if ($candidatosDatosExtra->cedula == 'true' && $candidatosDatosExtra->cedula_nombre == 'true' && $candidatosDatosExtra->cedula_nombre == 'true'  ||  $fechaIniciobanderas <= $fechaActual ) {
				$fpdf->escolaridad($escolaridad);
			} else {
				$fpdf->bandera_pendientes($candidatosDatosExtra, "SCHOOLING");
			}
			
			//if($datos_candidato->ID_Empresa!=413){
				if ($candidatosDatosExtra->imss == 'true'  ||  $fechaIniciobanderas <= $fechaActual ) {
					
					
					if($candidatosDatosExtra->Salario_Cotizado =='Acudir subdelegación' || $candidatosDatosExtra->Semanas_Cotizadas =='Acudir subdelegación' ){
				$fpdf->bandera_subdelegacion($candidatosDatosExtra);
				} else{
					$fpdf->laboral($candidatosDatosExtra, $laboral, $cotizadas, $progresionSalarial, $inactividad);
					}
					
					
					
					
				} else {
					$fpdf->bandera_pendientes($candidatosDatosExtra, "LABORAL");
				}
			//}
			
			
           if ($candidatosDatosExtra->nlf == 'true'  ||  $fechaIniciobanderas <= $fechaActual ) {
            $fpdf->seccionLegal();

			
			$fechaComparar = substr($datos_candidato->Fecha, 0, 19);
			$fechaComparar = new DateTime($fechaComparar);
			$fechaActual = new DateTime("2024-09-01 00:00:00");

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

            $fpdf->inforLegal($candidatoRAL, $candidatosDatosExtra);
			      } else {
            $fpdf->bandera_pendientes($candidatosDatosExtra, "LEGAL INFORMATION");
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



    public function documentacion()
    {
        if (isset($_GET['candidato']) && !empty($_GET['candidato'])) {


            $folio = Encryption::decode($_GET['candidato']);
            $candidato = new CandidatosDatos();
            $candidato->setCandidato($folio);
            $candidato_datos = $candidato->getOne();
			
			$candidatoObj = new Candidatos();
            $candidatoObj->setCandidato($folio);
            $candidatoObj = $candidatoObj->getOne();

             Utils::isClienteVetado($candidato_datos->Cliente, $candidato_datos->Razon);
		    

			$nombre = utf8_encode($candidato_datos->Nombres . ' ' . $candidato_datos->Apellido_Paterno . ' ' . $candidato_datos->Apellido_Materno);
			
				   /*

            $doc = new Imagen();
            $doc->setCandidato($folio);
            $doc_adjuntos = $doc->getDocumentosAdjuntos();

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


            //Documentos e imagenes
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
            $documento->setFolio_Origen(345);
            $anexo_6 = $documento->getImagenUrlAndType();
            $documento->setFolio_Origen(346);
            $anexo_7 = $documento->getImagenUrlAndType();
            $documento->setFolio_Origen(347);
            $anexo_8 = $documento->getImagenUrlAndType();
            $documento->setFolio_Origen(348);
            $anexo_9 = $documento->getImagenUrlAndType();
            $documento->setFolio_Origen(349);
            $anexo_10 = $documento->getImagenUrlAndType();
			
					
			$documento->setFolio_Origen(369);
            $comprobanteValidacion = $documento->getImagenUrlAndType();
			

            $pdf = new ESE("P", "pt", "Letter");
            require('./libraries/fpdf/makefont/makefont.php');

            $pdf->AliasNbPages();
            $pdf->AddFont('SinkinSansLight', '', 'SinkinSans-300Light.php');
            $pdf->AddFont('SinkinSans', '', 'SinkinSans-400Regular.php');
            $pdf->AddFont('SinkinSans', 'I', 'SinkinSans-400Italic.php');
            $pdf->AddFont('SinkinSans', 'B', 'SinkinSans-700Bold.php');
            $pdf->AddFont('SinkinSans', 'BI', 'SinkinSans-700BoldItalic.php');
            $pdf->AddFont('SinkinSansBold', 'B', 'SinkinSans-800Black.php');
            $pdf->SetTitle("Documentacion " . utf8_decode($nombre), true);
            $pdf->SetMargins(0, 55, 0, 0);
            $pdf->tieneHeader = false;
            $pdf->SetMargins(10, 100, 10);
            $pdf->tieneHeader = true;

            $pdf->nombre = $nombre;
            $pdf->id_empresa = $candidato_datos->ID_Empresa;
            $pdf->id_cliente = $candidato_datos->Cliente;

            if ($doc_adjuntos)
                //$pdf->setDocumentacionPresentada($doc_adjuntos, $candidato_datos);


                if ($credencial_frente != false && $credencial_atras != false)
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
			
            $pdf->setFotoRedesSociales($redes_sociales, $candidate->Redes_Sociales ?? '');
            $pdf->setFotoCartaLaboral($carta_laboral_1, 1);
            $pdf->setFotoCartaLaboral($carta_laboral_2, 2);
            $pdf->setFotoCartaLaboral($carta_laboral_3, 3);
            $pdf->setFotoCartaLaboral($carta_laboral_4, 4);
            $pdf->setFotoCartaLaboral($carta_laboral_5, 5);
            $pdf->setFotoCartaLiberacionInfonavit($infonavit);
            $pdf->setFotoCartaInfonavitSi($infonavitSI);
            $pdf->setFotoCartaInfonavitNo($infonavitNO);
            if ($contrato_arrendamiento) {
                $pdf->setFotoContratoArrendamiento($contrato_arrendamiento);
            }
            $pdf->setFotoAvisoPrivacidad($aviso_privacidad);
            $pdf->setFotoCartaVD($carta_visita_domiciliaria);
            $pdf->setFotoBuroCredito($buro_credito);
            $pdf->setFotoExteriorDomicilioGestor($foto_exterior_vp);
            $pdf->setFotoCredencialGestor($foto_ine_frente_vp, $foto_ine_detras_vp);
            $pdf->setFotoCandidatoGestor($foto_gestor);
            $pdf->setFotoAnexo($anexo_1, 1);

            if ($candidato_datos->ID_Empresa == '0') {
                $pdf->setFotoAnexo($anexo_2, 2, 'FOTO EXTERIOR DE LA CASA');
                $pdf->setFotoAnexo($anexo_3, 3, 'FOTO DEL NÚMERO DEL DOMICILIO');
                $pdf->setFotoAnexo($anexo_4, 4, 'FOTO INTERIOR DE LA CASA 1');
                $pdf->setFotoAnexo($anexo_5, 5, 'FOTO INTERIOR DE LA CASA 2');
            } else {
                $pdf->setFotoAnexo($anexo_2, 2);
                $pdf->setFotoAnexo($anexo_3, 3);
                $pdf->setFotoAnexo($anexo_4, 4);
                $pdf->setFotoAnexo($anexo_5, 5);
            }

            $pdf->setFotoAnexo($anexo_6, 6);
            $pdf->setFotoAnexo($anexo_7, 7);
            $pdf->setFotoAnexo($anexo_8, 8);
            $pdf->setFotoAnexo($anexo_9, 9);
            $pdf->setFotoAnexo($anexo_10, 10);
			$pdf->setFotoAnexo($comprobanteValidacion, 11);

            $pdf->AddPagesFromPDF("./uploads/google_search/" . $folio . ".pdf", 6); //El 6 es para el heder de google
			$this->documento_wasabi($folio, $pdf);//documento por wasabi 
		
            if ($candidato_datos->ID_Document != NULL) {
                $pdf->AddPagesFromPDF('./uploads/document/' . $candidato_datos->ID_Document . '/Aviso de privacidad-Autorizacion-signed.pdf', 8);
            } else {
                $pdf->AddPagesFromPDF("./uploads/aviso_privacidad/" . $folio . ".pdf", 8); //El 6 es para el heder de aviso de privacidad
            }

            $documentsPDF = new UploadGeneralDocuments();
            $documentsPDF->setIdCandidato($folio);
            $documents = $documentsPDF->showDocumentsGeneralRoutes();
			
            foreach ($documents as $document) {
                $pdf->AddPagesFromPDF('./' . $document['routeAccess'], 0);
            }
			
            $candidato = new CandidatosDatos();
            $candidato->setCandidato($folio);
            $candidato_datos = $candidato->getOne();

            $pdf->AddPagesFromPDF('./uploads/document/' . $candidato_datos->ID_BC . '/Autorización para solicitar Reportes de Crédito-signed.pdf', 9);

            $pdf->AddPagesFromPDF('./uploads/curriculums/' . $folio . '.pdf');
			
			*/
			
			
            $pdf = new ESE("P", "pt", "Letter");
            require('./libraries/fpdf/makefont/makefont.php');

            $pdf->AliasNbPages();
            $pdf->AddFont('SinkinSansLight', '', 'SinkinSans-300Light.php');
            $pdf->AddFont('SinkinSans', '', 'SinkinSans-400Regular.php');
            $pdf->AddFont('SinkinSans', 'I', 'SinkinSans-400Italic.php');
            $pdf->AddFont('SinkinSans', 'B', 'SinkinSans-700Bold.php');
            $pdf->AddFont('SinkinSans', 'BI', 'SinkinSans-700BoldItalic.php');
            $pdf->AddFont('SinkinSansBold', 'B', 'SinkinSans-800Black.php');
            $pdf->SetTitle("Documentacion " . utf8_decode($nombre), true);
            $pdf->SetMargins(0, 55, 0, 0);
            $pdf->tieneHeader = false;
            $pdf->SetMargins(10, 100, 10);
            $pdf->tieneHeader = true;

            $pdf->nombre = $nombre;
            $pdf->id_empresa = $candidato_datos->ID_Empresa;
            $pdf->id_cliente = $candidato_datos->Cliente;

			 $this->documentacion_imagenes($folio, $candidato_datos, $pdf, true);

			
			
            $pdf->Output('I', 'Documentacion de ' . utf8_decode($nombre) . '.pdf', true);
        } else {
            header("location:" . base_url);
        }
    }
	
	
	     function documento_wasabi($folio, $pdf){
	
			$ruta_local_registro_patronal = "./uploads/registro_patronal/" . $folio . ".pdf";
			
			if (file_exists($ruta_local_registro_patronal)) {
				$pdf->AddPagesFromPDF( $ruta_local_registro_patronal , 7); //El 7 es para el heder de registro patronal
			}else{
				$ruta_temporal_registro_patronal= "./uploads/temp/documentos_SA/".$folio.'.pdf';
				$documentosSA = new DocumentosSA();
      		    $documentosSA->setCandidato($folio);
				$documentosSA->setDocumento('registro_patronal');
				$registro_patronal_doc = $documentosSA->getArchivoByCandidatoDocumento();
				
				if($registro_patronal_doc){
				$wasabi= new Wasabi('servicio-apoyo-documents');
				$wasabi->setFile_wasabi($registro_patronal_doc->filepath);
				$wasabi->setfile_server($ruta_temporal_registro_patronal);
				$aux= $wasabi->downloadFile();
				
				if($aux['status'] == 1 ){
					$pdf->AddPagesFromPDF($ruta_temporal_registro_patronal, 7);	
					if (file_exists($ruta_temporal_registro_patronal)) {
						Utils::deleteDir($ruta_temporal_registro_patronal);
					}
				}
				}
				
			}
				
	}


    public function documentacion_imagenes($folio, $candidato_datos, $pdf,$flag=false)
    {


        if (isset($candidato_datos)  && ($candidato_datos->Cliente == 61 ||$candidato_datos->Cliente == 2176 ||$candidato_datos->Cliente == 2121 || $candidato_datos->Cliente == 132)) {
			$documento = new Imagen();
            $documento->setCandidato($folio);
            $documento->setTabla('Documentos');
			
            $esquinas = [
                ['nombre' => 'HABITACION LADO A', 'folio' => 365],
                ['nombre' => 'HABITACION LADO B', 'folio' => 366],
                ['nombre' => 'HABITACION LADO C', 'folio' => 367],
                ['nombre' => 'HABITACION LADO D', 'folio' => 368],
            ];

            // Iterar sobre las esquinas para asignar documentos dinámicamente
            foreach ($esquinas as $indice => $esquina) {
                $documento->setFolio_Origen($esquina['folio']);
                $foto = $documento->getImagenUrlAndType();

                if ($foto) {
                    $pdf->setFotoAnexo($foto, 11, $esquina['nombre']);
                }
            }
        }



        if ((isset($candidato_datos) && ($candidato_datos->ID_Empresa == 1715 || $flag))||Utils::isAdmin()) {
            //Documentos e imagenes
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
            $documento->setFolio_Origen(345);
            $anexo_6 = $documento->getImagenUrlAndType();
            $documento->setFolio_Origen(346);
            $anexo_7 = $documento->getImagenUrlAndType();
            $documento->setFolio_Origen(347);
            $anexo_8 = $documento->getImagenUrlAndType();
            $documento->setFolio_Origen(348);
            $anexo_9 = $documento->getImagenUrlAndType();
            $documento->setFolio_Origen(349);
            $anexo_10 = $documento->getImagenUrlAndType();
			

            $pdf->setFotoCredencial($credencial_frente, $credencial_atras);
            $pdf->setFotoActaNacimiento($acta_nacimiento);
            $pdf->setFotoRFC($rfc);
            $pdf->setFotoComprobanteDomicilio($comprobante_domicilio);
            $pdf->setFotoComprobanteEstudios($comprobante_estudios);
            $pdf->setFotoRegistroPatronal($registro_patronal_1, 1);
            $pdf->setFotoRegistroPatronal($registro_patronal_2, 2);
            $pdf->setFotoRegistroPatronal($registro_patronal_3, 3);
            $pdf->setFotoRegistroPatronal($registro_patronal_4, 4);
            $pdf->setFotoRegistroPatronal($registro_patronal_5, 5);
            $pdf->setFotoRegistroPatronal($registro_patronal_6, 6);
            $pdf->setFotoRegistroPatronal($registro_patronal_7, 7);
            //$pdf->setFotoRedesSociales($redes_sociales, $docs->Redes_Sociales);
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
            $pdf->setFotoAnexo($anexo_6, 6);
            $pdf->setFotoAnexo($anexo_7, 7);
            $pdf->setFotoAnexo($anexo_8, 8);
            $pdf->setFotoAnexo($anexo_9, 9);
            $pdf->setFotoAnexo($anexo_10, 10);
			

            //ESQUINAS
			
			if(Utils::isAdmin()){
				$model = new ObtenerPdfDeCorreo($folio);
        		$result = $model->procesar();
			}


            $pdf->AddPagesFromPDF("./uploads/registro_patronal/" . $folio . ".pdf", 7); //El 7 es para el heder de registro patronal
            $pdf->AddPagesFromPDF("./uploads/google_search/" . $folio . ".pdf", 6); //El 7 es para el heder de registro patronal
            $pdf->AddPagesFromPDF("./uploads/aviso_privacidad/" . $folio . ".pdf", 8); //El 6 es para el heder de aviso de privacidad-
            $candidato = new CandidatosDatos();
            $candidato->setCandidato($folio);
            $candidato_datos = $candidato->getOne();

            $pdf->AddPagesFromPDF('./uploads/document/' . $candidato_datos->ID_Document . '/Aviso de privacidad-Autorizacion-signed.pdf', 8);
            $documentsPDF = new UploadGeneralDocuments();
            $documentsPDF->setIdCandidato($folio);
            $documents = $documentsPDF->showDocumentsGeneralRoutes();
			
			//EVIDENCIAS DE CORREOS EN PDF PARA CHARGER
			
			$carpeta = "uploads/temp/evidencias_toques_correo/{$folio}";

			$archivos = scandir($carpeta);

			foreach ($archivos as $archivo) {
    			if ($archivo !== "." && $archivo !== "..") {
        			$pdf->AddPagesFromPDF($carpeta . "/" . $archivo, 0);
    			}
			}
			
			$this->eliminarCarpeta($carpeta);
			//TERMINA LA PARTE DE LOS CORREOS EN PDF
			
            foreach ($documents as $document) {
                $pdf->AddPagesFromPDF('./' . $document['routeAccess'], 0);
            }
        } //if de datos

    }
	
	public function candidateAssessmentReport()
    {
        require_once ROOT_PATH . 'models/AssessmentApplicants.php';

        try{
            $id_assessment_applicant = !empty($_GET['id']) ? Encryption::decode($_GET['id']) : null;
            if(empty($id_assessment_applicant)){
                throw new Exception("ID invalido", 400);
            }

            $assessment_applicant_obj = new AssessmentApplicants();
            $assessment_applicant_obj->setId($id_assessment_applicant);
            $assessment = $assessment_applicant_obj->getById_AssessmentForReport();
            $candidato = $assessment_applicant_obj->getById_ApplicantForReport();
            $interview = $assessment_applicant_obj->getByIdAnswers();
            $psychometry = $assessment_applicant_obj->getById_PsychometryDetails();
			if(!empty($candidato['graphics'])){
				$graphics = json_decode($candidato['graphics'], true);
				if(!empty($graphics['tables'])){
					$tables = $graphics['tables'];
				}
			}			
            
            if(empty($assessment) || !in_array($assessment['status'], [3, 9])){
                throw new Exception("No tiene permisos para ver el contenido", 406);
            }

            if(empty($candidato)){
                throw new Exception("Informacion no encontrada", 404);
            }

            $pdf = new AssessmentApplicantReport("P", "pt", "Letter");
            $pdf->AliasNbPages();
            $pdf->AddFont('SinkinSansLight', '', 'SinkinSans-300Light.php');
            $pdf->AddFont('SinkinSans', '', 'SinkinSans-400Regular.php');
            $pdf->AddFont('SinkinSans', 'I', 'SinkinSans-400Italic.php');
            $pdf->AddFont('SinkinSans', 'B', 'SinkinSans-700Bold.php');
            $pdf->AddFont('SinkinSans', 'BI', 'SinkinSans-700BoldItalic.php');
            $pdf->AddFont('SinkinSansBold', 'B', 'SinkinSans-800Black.php');
            $pdf->SetTitle("Reporte Assessment - {$candidato['fullname']}.pdf", true);
        
            // $pdf->tieneHeader = false;
            $pdf->AddPage();
            
            $pdf->SetLineWidth(1);
            $pdf->portada($assessment, $candidato);
            $pdf->generalAssessment($assessment, $psychometry);
            $pdf->resumenAssessment($candidato);
			if(isset($tables)){
			//if($id_assessment_applicant == 18 and isset($tables)){
				// $pdf->habilidadesMetrica();
				//var_dump($tables);
				$pdf->graphicsTables($tables);
			}
			$pdf->analisisFinal($candidato);
            $pdf->resultadosEntrevista($candidato, $interview);
			$pdf->resultadosPsicometria($candidato);

            $pdf->Output('I', "Reporte Assessment - {$candidato['fullname']}.pdf", true);

        } catch(Throwable $e) {
            http_response_code($e->getCode());
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage(),
				'error' => $e
            ]);
			die();
            header("location:" . base_url);
            return;
        }  
    }

    public function comparativeAssessmentReport()
    {
        require_once ROOT_PATH . 'models/Assessment.php';
        require_once ROOT_PATH . 'models/AssessmentApplicants.php';

        try{
            $id_assessment = !empty($_GET['id']) ? Encryption::decode($_GET['id']) : null;
            if(empty($id_assessment)){
                throw new Exception("URL invalido", 400);
            }

            $assessment_obj = new Assessment();
            $assessment_obj->setId($id_assessment);
            $assessment = $assessment_obj->getById();

            if(empty($assessment) || !in_array($assessment['status'], [3, 9])){
                throw new Exception("No tiene permisos para ver el contenido", 406);
            }
            $comparative = json_decode($assessment['comparative'], true);

            if(empty($assessment['comparative']) || empty($comparative))  {
                throw new Exception("No es posible visualizar el reporte de comparativa debido a que no existe la informacion", 406);
            }

			$datos_empresa = $assessment_obj->getById_AssessmentCustomerData();
            $assessment_applicant_obj = new AssessmentApplicants();
            $assessment_applicant_obj->setId_assessment($id_assessment);

            $headers = ['Nombre del Candidato', 'Habilidades Tecnicas', 'Habilidades Blandas', 'Competencias', 'Compatibilidad', 'Psicometria', 'Entrevista'];
            $data_scores = [];
            foreach($comparative['Candidatos'] as $id_candidate => &$comp_cand) {
                $scores = [];
                $scores[] = $comp_cand['Nombre'];
                // Le concatenamos el % a cada score
                $comparative_scores = array_map(fn($x) => $x . '%', $comp_cand['Scores']);
                // Concatenamos al arreglo de scores, los scores comparativos
                array_splice($scores, count($scores), 0, $comparative_scores);

                $obj_applicant = new AssessmentApplicants();
                $obj_applicant->setId($id_candidate);
                $applicant = $obj_applicant->getById();
                $scores[] = ($applicant['ai_applicant_score']??'0') . '%';
                $scores[] = ($applicant['ai_interview_score']??'0') . '%';
                $scores[] = ($applicant['ai_psychometry_score']??'0') . '%';
                $data_scores[] = $scores;
            }

            $pdf = new AssessmentComparativeReport("P", "pt", "Letter");
            $pdf->AliasNbPages();
            $pdf->AddFont('SinkinSansLight', '', 'SinkinSans-300Light.php');
            $pdf->AddFont('SinkinSans', '', 'SinkinSans-400Regular.php');
            $pdf->AddFont('SinkinSans', 'I', 'SinkinSans-400Italic.php');
            $pdf->AddFont('SinkinSans', 'B', 'SinkinSans-700Bold.php');
            $pdf->AddFont('SinkinSans', 'BI', 'SinkinSans-700BoldItalic.php');
            $pdf->AddFont('SinkinSansBold', 'B', 'SinkinSans-800Black.php');
            // $pdf->SetTitle("Reporte Assessment - {$candidato['fullname']}.pdf", true);
            $pdf->SetTitle("Reporte Assessment", true);
            // $pdf->tieneHeader = false;
            $pdf->AddPage();
            $pdf->SetLineWidth(1);
            $pdf->setPortada($datos_empresa);
            $pdf->setTableComparative($headers, $data_scores);
            $pdf->setCandidatesResume($comparative['Candidatos']);
            $pdf->setConclusion($comparative['Conclusion']);
            $pdf->Output('I', "Reporte Assessment.pdf", true);

        } catch(Throwable $e) {
            http_response_code($e->getCode());
            $redirect = base_url . "assessment/index";

            Utils::renderComponent('views/components/layouts/error.php', [
                'error' => $e,
                'error_code' => $e->getCode(),
                'title' => 'Error inesperado',
                'message' => $e->getMessage(),
                'url_redirect' => $redirect,
                // 'url_redirect' => base_url,
            ]);
            return;
        }    
    }
	
function eliminarCarpeta($ruta)
{
    if (!is_dir($ruta)) return;

    $archivos = scandir($ruta);

    foreach ($archivos as $archivo) {
        if ($archivo !== "." && $archivo !== "..") {
            $path = $ruta . "/" . $archivo;

            if (is_dir($path)) {
                eliminarCarpeta($path);
            } else {
                unlink($path);
            }
        }
    }

    rmdir($ruta);
}

}

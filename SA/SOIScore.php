<?php

require_once 'config/Connection.php';
require_once 'helpers/Encryption.php';
require_once 'models/ChatGPT.php';

/**
 * Clase SOIScore
 *
 * Modelo que actúa como intermediario entre el controlador y el stored procedure + ChatGPT,
 * encapsulando toda la lógica de obtención de scores y generación del plan de IA.
 *
 * @package models\SA
 * @author Sistema RRHH
 * @version 1.0.0
 */
class SOIScore {

    /**
     * @var int ID del candidato
     */
    private $Candidato;

    /**
     * @var array Scores por bloque de evaluación
     */
    private $Scores;

    /**
     * @var array Plan de IA generado por ChatGPT (30-60-90 días)
     */
    private $Plan_IA;

    /**
     * @var PDO Conexión a base de datos SA
     */
    private $db;

    /**
     * Constructor
     * Inicializa la conexión a la base de datos SA
     */
    public function __construct() {
        $this->db = Connection::connectSA();
    }

    /**
     * Obtiene el ID del candidato
     *
     * @return int
     */
    public function getCandidato() {
        return $this->Candidato;
    }

    /**
     * Establece el ID del candidato
     *
     * @param int $Candidato ID del candidato
     * @return bool True si la validación es exitosa, false en caso contrario
     * @throws InvalidArgumentException Si el ID no es válido
     */
    public function setCandidato($Candidato) {
        // Validar que sea un entero válido y positivo
        $validated = filter_var($Candidato, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1]
        ]);

        if ($validated === false) {
            $this->logError('setCandidato', 'ID de candidato inválido', [
                'candidato_recibido' => $Candidato,
                'tipo' => gettype($Candidato)
            ]);
            throw new InvalidArgumentException('El ID del candidato debe ser un entero positivo');
        }

        $this->Candidato = $validated;
        return true;
    }

    /**
     * Obtiene los scores por bloque
     *
     * @return array|null
     */
    public function getScores() {
        return $this->Scores;
    }

    /**
     * Establece los scores por bloque
     *
     * @param array $Scores Scores por bloque
     * @return void
     */
    public function setScores($Scores) {
        $this->Scores = $Scores;
    }

    /**
     * Obtiene el plan de IA
     *
     * @return array|null
     */
    public function getPlan_IA() {
        return $this->Plan_IA;
    }

    /**
     * Establece el plan de IA
     *
     * @param array $Plan_IA Plan de IA generado por ChatGPT
     * @return void
     */
    public function setPlan_IA($Plan_IA) {
        $this->Plan_IA = $Plan_IA;
    }

    /**
     * Método principal para obtener datos completos de SOI
     *
     * Ejecuta el stored procedure, obtiene los scores y genera el plan de IA
     *
     * @return array Array con estructura:
     *               [
     *                 'error' => bool,
     *                 'mensaje' => string (solo si error),
     *                 'scores' => array|null,
     *                 'plan_ia' => array|null
     *               ]
     */
      public function getSOIData() {
        $candidato_id = $this->getCandidato();

        // Validación de entrada
        $validated_id = filter_var($candidato_id, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1]
        ]);

        if ($validated_id === false) {
            $this->logError('getSOIData', 'ID de candidato inválido', [
                'candidato_id' => $candidato_id
            ]);
            return [
                'error' => true,
                'mensaje' => 'ID de candidato inválido',
                'scores' => null,
                'plan_ia' => null
            ];
        }

        try {
            // ============================================================
            // PASO 0: VERIFICAR CACHÉ DE ANÁLISIS (antes de ejecutar SPs)
            // ============================================================
            $plan_ia_cached = $this->obtenerAnalisisCache($validated_id);

            // 1. Primero CALCULAR los puntajes (actualiza tabla Puntaje_Candidatos)
            $stmt = $this->db->prepare("EXEC sp_CalcularPuntaje_SOI @candidato = :candidato");
            $stmt->bindParam(":candidato", $validated_id, PDO::PARAM_INT);
            $stmt->execute();

            // 2. Luego OBTENER el resumen de puntajes calculados
            $stmt = $this->db->prepare("EXEC sp_ResumenPuntajeCandidatos @candidato = :candidato");
            $stmt->bindParam(":candidato", $validated_id, PDO::PARAM_INT);
            $stmt->execute();

            // 3. Obtener resultado
            // El SP retorna 19 columnas: 6 scores + 1 info + 12 parámetros de referencia
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

            // 4. Validar que se obtuvo resultado
            if (!$resultado) {
                throw new Exception("El SP no retornó datos");
            }

            // 5. Parsear datos del SP
            // OPCIÓN A: Si retorna JSON en columna 'resultado'
            if (isset($resultado['resultado'])) {
                $scores_data = json_decode($resultado['resultado'], true);

                // Validar que json_decode fue exitoso
                if (json_last_error() !== JSON_ERROR_NONE) {
                    $this->logError('getSOIData', 'Error al decodificar JSON del SP', [
                        'candidato_id' => $validated_id,
                        'json_error' => json_last_error_msg()
                    ]);
                    throw new Exception("Error al procesar la respuesta del servidor");
                }
            }
            // OPCIÓN B: Si retorna tabla tradicional (ESTE ES EL CASO REAL)
            else {
                // Mapear columnas REALES del SP a estructura esperada
               $scores_data = [

                'scores_por_bloque' => [

                    // SCORES PRINCIPALES

                    'experiencia_operador' => $resultado['Experiencia_operador_Candidato'] ?? 0,

                    'estabilidad_laboral' => $resultado['Estabilidad_Candidato'] ?? 0,

                    'licencia_vigente' => $resultado['Licencia_Candidato'] ?? 0,

                    'apto_medico_vigente' => $resultado['Apto_Medico_Candidato'] ?? 0,

                    'accidentes_con_responsabilidad' => $resultado['Accidentes_Con_Resp_Candidato'] ?? 0,

                    // 'historial_judicial' => $resultado['Historial_Judicial_Candidato'] ?? 0, // NO IMPLEMENTADO AÚN



                    // DATOS DE CONTEXTO

                    'tipo_unidad' => $resultado['Tipo_Unidad'] ?? 'Operador Indistinto',

                    'accidentes_detalle' => $resultado['accidentes_detalle'] ?? 'Sin accidentes',

                    'experiencia_anios' => $resultado['experiencia_anios'] ?? 0, // Experiencia Operador (SOI)

                    'anios_total_trabajados' => $resultado['anios_total_trabajados'] ?? 0, // Experiencia Total (Laboral)

                    'referencias_total' => $resultado['referencias_total'] ?? 0,

                    'promedio_anios_por_empleo' => ($resultado['referencias_total'] > 0) 

                        ? round(($resultado['anios_total_trabajados'] ?? 0) / $resultado['referencias_total'], 1) 

                        : 0,

                    'anios_analisis' => $resultado['Anios_SOI'] ?? 5, // <--- AQUÍ ESTÁ EL MAPEO CRÍTICO



                    // PARAMETROS DE REFERENCIA (Para que la IA tenga contexto de qué es bueno/malo)

                    'parametros_referencia' => [

                        'exp_ideal' => $resultado['Exp_ideal'] ?? 3,

                        'exp_aceptable' => $resultado['Exp_aceptable'] ?? 2,

                        'ref_ideal' => $resultado['Ref_ideal'] ?? 2,

                        'ref_aceptable' => $resultado['Ref_aceptable'] ?? 3,

                        'anios_estabilidad' => $resultado['Anios_Estabilidad'] ?? 2

                    ]

                ]

            ];
            }

            // 6. Validar estructura de datos
            if (!isset($scores_data['scores_por_bloque'])) {
                throw new Exception("Estructura de datos del SP inválida");
            }

            // 7. Verificar si el candidato fue encontrado
            if (isset($scores_data['candidato_encontrado']) && $scores_data['candidato_encontrado'] == 0) {
                return [
                    'error' => true,
                    'mensaje' => 'Candidato no encontrado en la base de datos',
                    'scores' => null,
                    'plan_ia' => null
                ];
            }

            // 8. Validar scores
            if (!$this->validarScores($scores_data['scores_por_bloque'])) {
                throw new Exception("Los scores retornados tienen un formato inválido o están fuera de rango");
            }

            // 9. Guardar scores en propiedad
            $this->setScores($scores_data['scores_por_bloque']);

            // ============================================================
            // 10. SISTEMA DE CACHÉ: Usar caché o generar nuevo plan
            // ============================================================
            if ($plan_ia_cached !== null) {
                // HAY CACHÉ VÁLIDO: Reutilizar sin llamar a ChatGPT
                $plan_ia = $plan_ia_cached;
                error_log("SOIScore: Usando plan de IA desde caché para candidato {$validated_id}");
            } else {
                // NO HAY CACHÉ: Generar nuevo plan con ChatGPT
                error_log("SOIScore: Generando nuevo plan de IA para candidato {$validated_id}");
                $plan_ia = ChatGPT::generarPlan30Dias(json_encode($scores_data['scores_por_bloque']));

                // Guardar en caché para futuras consultas
                $this->guardarAnalisisCache($validated_id, $plan_ia);
            }

            // 11. Guardar plan en propiedad
            $this->setPlan_IA($plan_ia);

            // 12. Retornar datos completos
            return [
                'error' => false,
                'scores' => $scores_data['scores_por_bloque'],
                'plan_ia' => $plan_ia
            ];

        } catch (PDOException $e) {
            // Error de base de datos - NO exponer detalles al usuario
            $this->logError('getSOIData', 'Error de base de datos', [
                'candidato_id' => $validated_id,
                'error_code' => $e->getCode(),
                'error_message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'error' => true,
                'mensaje' => 'Error al consultar la base de datos. Por favor, contacte al administrador.',
                'scores' => null,
                'plan_ia' => null
            ];

        } catch (Exception $e) {
            // Error general
            $this->logError('getSOIData', 'Error general', [
                'candidato_id' => $validated_id,
                'error_message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'error' => true,
                'mensaje' => $e->getMessage(),
                'scores' => null,
                'plan_ia' => null
            ];
        }
    }


    /**
     * Obtiene solo los scores sin generar plan de IA
     *
     * Útil para obtener datos más rápido sin llamar a ChatGPT
     *
     * @return array|null Array con scores por bloque o null en caso de error
     */
    public function getScoresOnly() {
        $candidato_id = $this->getCandidato();

        // Validación de entrada
        $validated_id = filter_var($candidato_id, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1]
        ]);

        if ($validated_id === false) {
            $this->logError('getScoresOnly', 'ID de candidato inválido', [
                'candidato_id' => $candidato_id
            ]);
            return null;
        }

        try {
            // 1. Primero CALCULAR los puntajes
            $stmt = $this->db->prepare("EXEC sp_CalcularPuntaje_SOI @candidato = :candidato");
            $stmt->bindParam(":candidato", $validated_id, PDO::PARAM_INT);
            $stmt->execute();

            // 2. Luego OBTENER el resumen
            $stmt = $this->db->prepare("EXEC sp_ResumenPuntajeCandidatos @candidato = :candidato");
            $stmt->bindParam(":candidato", $validated_id, PDO::PARAM_INT);
            $stmt->execute();

            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$resultado) {
                $this->logError('getScoresOnly', 'El SP no retornó datos', [
                    'candidato_id' => $validated_id
                ]);
                return null;
            }

            // Parsear según formato del SP
            // OPCIÓN A: Si retorna JSON en columna 'resultado'
            if (isset($resultado['resultado'])) {
                $scores_data = json_decode($resultado['resultado'], true);

                // Validar que json_decode fue exitoso
                if (json_last_error() !== JSON_ERROR_NONE) {
                    $this->logError('getScoresOnly', 'Error al decodificar JSON del SP', [
                        'candidato_id' => $validated_id,
                        'json_error' => json_last_error_msg()
                    ]);
                    return null;
                }

                return $scores_data['scores_por_bloque'] ?? null;
            }
            // OPCIÓN B: Si retorna tabla tradicional (ESTE ES EL CASO REAL)
            else {
                // Mapear columnas REALES del SP
                return [
                    'experiencia_operador' => $resultado['Experiencia_operador_Candidato'] ?? 0,
                    'estabilidad_laboral' => $resultado['Estabilidad_Candidato'] ?? 0,
                    'licencia_vigente' => $resultado['Licencia_Candidato'] ?? 0,
                    'apto_medico_vigente' => $resultado['Apto_Medico_Candidato'] ?? 0,
                    'accidentes_con_responsabilidad' => $resultado['Accidentes_Con_Resp_Candidato'] ?? 0,
                ];
            }

        } catch (PDOException $e) {
            $this->logError('getScoresOnly', 'Error de base de datos', [
                'candidato_id' => $validated_id,
                'error_code' => $e->getCode(),
                'error_message' => $e->getMessage()
            ]);
            return null;
        } catch (Exception $e) {
            $this->logError('getScoresOnly', 'Error general', [
                'candidato_id' => $validated_id,
                'error_message' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Valida que los scores tengan la estructura correcta y valores en rango
     *
     * @param array $scores Array de scores a validar
     * @return bool True si los scores son válidos, false en caso contrario
     */
    private function validarScores($scores) {
        // Verificar que sea un array
        if (!is_array($scores)) {
            $this->logError('validarScores', 'Los scores no son un array', [
                'tipo_recibido' => gettype($scores)
            ]);
            return false;
        }

        // Lista de bloques requeridos
        $bloques_requeridos = [
            'experiencia_operador',
            'estabilidad_laboral',
            'licencia_vigente',
            'apto_medico_vigente',
            'accidentes_con_responsabilidad'
        ];

        // Verificar que existan todos los bloques requeridos
        foreach ($bloques_requeridos as $bloque) {
            if (!isset($scores[$bloque])) {
                $this->logError('validarScores', 'Falta bloque requerido', [
                    'bloque_faltante' => $bloque,
                    'bloques_recibidos' => array_keys($scores)
                ]);
                return false;
            }

            // Validar que sea numérico
            if (!is_numeric($scores[$bloque])) {
                $this->logError('validarScores', 'Valor no numérico', [
                    'bloque' => $bloque,
                    'valor' => $scores[$bloque],
                    'tipo' => gettype($scores[$bloque])
                ]);
                return false;
            }

            // Convertir a float para validación precisa
            $valor = floatval($scores[$bloque]);

            // Validar rango 0-100
            if ($valor < 0 || $valor > 100) {
                $this->logError('validarScores', 'Valor fuera de rango', [
                    'bloque' => $bloque,
                    'valor' => $valor,
                    'rango_valido' => '0-100'
                ]);
                return false;
            }
        }

        return true;
    }

    /**
     * Registra errores con contexto estructurado (JSON)
     *
     * @param string $metodo Nombre del método donde ocurrió el error
     * @param string $mensaje Mensaje descriptivo del error
     * @param array $contexto Información contextual adicional
     * @return void
     */
    private function logError($metodo, $mensaje, $contexto = []) {
        $logData = [
            'timestamp' => date('Y-m-d H:i:s'),
            'clase' => 'SOIScore',
            'metodo' => $metodo,
            'mensaje' => $mensaje,
            'contexto' => $contexto
        ];

        error_log('SOIScore Error: ' . json_encode($logData, JSON_UNESCAPED_UNICODE));
    }
	
	// ========== MÉTODOS DE CACHÉ (Sistema de optimización) ==========

    /**
     * Obtiene el análisis de IA almacenado en caché (columna Analisis)
     *
     * Verifica si existe un plan de IA previamente generado para este candidato.
     * Si existe y es válido, lo retorna para evitar llamadas innecesarias a ChatGPT.
     *
     * @param int $candidato_id ID del candidato
     * @return array|null Array con el plan de IA o null si no existe/es inválido
     */
    private function obtenerAnalisisCache($candidato_id) {
        try {
            // Consulta simple y rápida a la columna Analisis
            $stmt = $this->db->prepare("
                SELECT Analisis
                FROM Puntaje_Candidatos
                WHERE Candidato = :candidato
            ");
            $stmt->bindParam(":candidato", $candidato_id, PDO::PARAM_INT);
            $stmt->execute();

            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

            // Verificar si existe y no está vacío
            if (!$resultado || empty($resultado['Analisis'])) {
                return null;
            }

            // Intentar parsear el JSON
            $plan_ia = json_decode($resultado['Analisis'], true);

            // Validar que el JSON sea válido y tenga la estructura esperada
            if (json_last_error() !== JSON_ERROR_NONE) {
                error_log("SOIScore: JSON inválido en caché para candidato {$candidato_id}: " . json_last_error_msg());
                return null;
            }

            // Validar estructura mínima del plan
            if (!is_array($plan_ia) ||
                !isset($plan_ia['estrategia']) ||
                !isset($plan_ia['recomendaciones']) ||
                !isset($plan_ia['senales_alerta'])) {
                error_log("SOIScore: Estructura de plan inválida en caché para candidato {$candidato_id}");
                return null;
            }

            // Caché válido encontrado
            return $plan_ia;

        } catch (PDOException $e) {
            // Error al consultar caché, no es crítico, simplemente retornar null
            // para que se genere un nuevo plan
            error_log("SOIScore: Error al consultar caché para candidato {$candidato_id}: " . $e->getMessage());
            return null;
        }
    }
	 /**
     * Guarda el análisis de IA en caché (columna Analisis)
     *
     * Almacena el plan generado por ChatGPT en la base de datos para
     * reutilizarlo en futuras consultas y evitar costos de API.
     *
     * @param int $candidato_id ID del candidato
     * @param array $plan_ia Plan de IA generado por ChatGPT
     * @return bool True si se guardó correctamente, false en caso de error
     */
    private function guardarAnalisisCache($candidato_id, $plan_ia) {
        try {
            // Validar que el plan sea un array válido
            if (!is_array($plan_ia)) {
                error_log("SOIScore: Intento de guardar plan inválido (no es array) para candidato {$candidato_id}");
                return false;
            }

            // Convertir el array a JSON
            $plan_json = json_encode($plan_ia, JSON_UNESCAPED_UNICODE);

            // Validar que la conversión fue exitosa
            if (json_last_error() !== JSON_ERROR_NONE) {
                error_log("SOIScore: Error al convertir plan a JSON para candidato {$candidato_id}: " . json_last_error_msg());
                return false;
            }

            // Actualizar la columna Analisis en la BD
            $stmt = $this->db->prepare("
                UPDATE Puntaje_Candidatos
                SET Analisis = :analisis
                WHERE Candidato = :candidato
            ");
            $stmt->bindParam(":analisis", $plan_json, PDO::PARAM_STR);
            $stmt->bindParam(":candidato", $candidato_id, PDO::PARAM_INT);

            $resultado = $stmt->execute();

            if ($resultado) {
                error_log("SOIScore: Plan de IA guardado en caché exitosamente para candidato {$candidato_id}");
            } else {
                error_log("SOIScore: Fallo al guardar plan de IA para candidato {$candidato_id}");
            }

            return $resultado;

        } catch (PDOException $e) {
            // Error al guardar, no es crítico pero registrarlo
            error_log("SOIScore: Error al guardar caché para candidato {$candidato_id}: " . $e->getMessage());
            return false;
        }
    }

	
}


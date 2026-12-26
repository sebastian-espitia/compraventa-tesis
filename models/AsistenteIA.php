<?php
    /*
     * Modulo de explicacion de resultados en lenguaje natural (seccion 6.6
     * del proyecto de grado). Restriccion metodologica clave que impone el
     * propio documento: "La IA generativa, si se incorpora, tendra una
     * funcion explicativa y de interaccion con los resultados calculados
     * por el sistema. No se utilizara como fuente primaria para realizar
     * calculos financieros deterministicos."
     *
     * Por eso este modelo NUNCA le pide al modelo de lenguaje que calcule
     * cifras: junta los numeros ya calculados por FlujoCaja, Prediccion,
     * MetaFinanciera, Diagnostico y SaludFinanciera, se los da como contexto
     * de solo lectura, y el system prompt le prohibe explicitamente
     * inventar numeros que no esten en ese contexto.
     */
    require_once(__DIR__."/Empresa.php");
    require_once(__DIR__."/Diagnostico.php");
    require_once(__DIR__."/Gasto.php");
    require_once(__DIR__."/FlujoCaja.php");
    require_once(__DIR__."/MetaFinanciera.php");
    require_once(__DIR__."/Prediccion.php");
    require_once(__DIR__."/SaludFinanciera.php");
    require_once(__DIR__."/../config/ia.php");

    class AsistenteIA extends Conectar{

        /* TODO: Historial de conversacion de una empresa (para repoblar el widget y dar memoria corta al modelo) */
        public function get_historial($emp_id,$limite=30){
            $conectar=parent::Conexion();
            $sql="SP_L_CHATIA_01 ?,?";
            $query=$conectar->prepare($sql);
            $query->bindValue(1,$emp_id);
            $query->bindValue(2,$limite);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        }

        private function guardar_mensaje($emp_id,$usu_id,$rol,$mensaje){
            $conectar=parent::Conexion();
            $sql="SP_I_CHATIA_01 ?,?,?,?";
            $query=$conectar->prepare($sql);
            $query->bindValue(1,$emp_id);
            $query->bindValue(2,$usu_id);
            $query->bindValue(3,$rol);
            $query->bindValue(4,$mensaje);
            $query->execute();
        }

        /* TODO: Punto de entrada: recibe la pregunta libre de la usuaria y responde usando SOLO datos ya calculados */
        public function preguntar($emp_id,$suc_id,$usu_id,$pregunta){
            if(CLAUDE_API_KEY===""){
                return array(
                    "ok"=>false,
                    "mensaje"=>"El asistente todavia no esta configurado: falta pegar tu API key de Claude en config/ia.php (constante CLAUDE_API_KEY)."
                );
            }

            $this->guardar_mensaje($emp_id,$usu_id,"user",$pregunta);

            $contexto = $this->armar_contexto($emp_id,$suc_id);
            $system_prompt = $this->armar_system_prompt($contexto);
            $historial = $this->get_historial($emp_id,12);

            $mensajes = array();
            foreach($historial as $h){
                $mensajes[] = array(
                    "role"=>($h["CHAT_ROL"]=="user")?"user":"assistant",
                    "content"=>$h["CHAT_MENSAJE"]
                );
            }

            $respuesta = $this->llamar_claude($system_prompt,$mensajes);

            if($respuesta===null){
                return array(
                    "ok"=>false,
                    "mensaje"=>"No se pudo contactar al asistente de IA en este momento. Revisa tu API key/saldo en console.anthropic.com e intenta de nuevo."
                );
            }

            $this->guardar_mensaje($emp_id,$usu_id,"assistant",$respuesta);

            return array("ok"=>true,"respuesta"=>$respuesta);
        }

        /* Junta, en texto plano, SOLO datos ya calculados por el resto del sistema (sin pedirle nada a la IA) */
        private function armar_contexto($emp_id,$suc_id){
            $lineas = array();

            $empresa = new Empresa();
            $emp_filas = $empresa->get_empresa_x_emp_id($emp_id);
            if(count($emp_filas)>0){
                $e = $emp_filas[0];
                $lineas[] = "Emprendimiento: ".$e["EMP_NOM"].
                    (isset($e["EMP_SECTOR_ECON"]) && $e["EMP_SECTOR_ECON"] ? " | Sector: ".$e["EMP_SECTOR_ECON"] : "").
                    (isset($e["EMP_BARRIO_UPZ"]) && $e["EMP_BARRIO_UPZ"] ? " | Barrio/UPZ: ".$e["EMP_BARRIO_UPZ"] : "").
                    (isset($e["EMP_TIEMPO_FUNC_MES"]) && $e["EMP_TIEMPO_FUNC_MES"] ? " | Tiempo funcionando: ".$e["EMP_TIEMPO_FUNC_MES"]." meses" : "");
            }

            $salud = new SaludFinanciera();
            $s = $salud->calcular($emp_id,$suc_id);
            if($s["score"]!==null){
                $lineas[] = "Indice de Salud Financiera actual: ".$s["score"]."/100 (".$s["banda"].").";
            }

            $diagnostico = new Diagnostico();
            $diag = $diagnostico->get_diagnostico_x_emp_id($emp_id);
            if(count($diag)>0){
                $d = $diag[count($diag)-1];
                $lineas[] = "Diagnostico mas reciente: lleva registro=".$d["DIAG_LLEVA_REGISTRO"].
                    ", usa cuenta bancaria=".$d["DIAG_USA_CTA_BANCO"].
                    ", separa finanzas=".$d["DIAG_SEPARA_FINANZAS"].
                    ", conoce costos=".$d["DIAG_CONOCE_COSTOS"].
                    ", dificultad principal=".$d["DIAG_DIFICULTAD_PPAL"].
                    ", nivel de digitalizacion=".(isset($d["DIAG_NIVEL_DIGITALIZACION"])?$d["DIAG_NIVEL_DIGITALIZACION"]:"N/D").".";
            }

            $flujo = new FlujoCaja();
            $historico = $flujo->get_flujocaja_x_suc_id($suc_id);
            if(count($historico)>0){
                $ultimos = array_slice($historico,-6);
                $lineas[] = "Flujo de caja, ultimos periodos calculados (mes/anio: ingresos, egresos, saldo, saldo acumulado):";
                foreach($ultimos as $f){
                    $lineas[] = "- {$f['FLUJ_MES']}/{$f['FLUJ_ANIO']}: ingresos ".number_format($f['FLUJ_INGRESOS'],2).
                        ", egresos ".number_format($f['FLUJ_EGRESOS'],2).
                        ", saldo ".number_format($f['FLUJ_SALDO'],2).
                        ", acumulado ".number_format($f['FLUJ_SALDO_ACUM'],2);
                }
            }else{
                $lineas[] = "Flujo de caja: todavia no hay periodos calculados.";
            }

            $gasto = new Gasto();
            $gastos = $gasto->get_gasto_x_suc_id($suc_id);
            if(count($gastos)>0){
                $por_categoria = array();
                foreach(array_slice($gastos,0,20) as $g){
                    $cat = $g["GAST_CATEGORIA"];
                    if(!isset($por_categoria[$cat])) $por_categoria[$cat]=0;
                    $por_categoria[$cat] += (float)$g["GAST_MONTO"];
                }
                arsort($por_categoria);
                $lineas[] = "Gastos recientes por categoria (suma de los ultimos registros):";
                foreach($por_categoria as $cat=>$total){
                    $lineas[] = "- {$cat}: ".number_format($total,2);
                }
            }

            $meta = new MetaFinanciera();
            $metas = $meta->get_meta_x_emp_id($emp_id);
            if(count($metas)>0){
                $lineas[] = "Metas financieras activas:";
                foreach($metas as $m){
                    $lineas[] = "- {$m['META_TIPO']} ({$m['META_DESCRIP']}): actual ".number_format($m['META_MONTO_ACTUAL'],2)." de objetivo ".number_format($m['META_MONTO_OBJETIVO'],2)." | estado {$m['META_ESTADO']}";
                }
            }

            $prediccion = new Prediccion();
            $preds = $prediccion->get_prediccion_ultima_x_emp_id($emp_id);
            if(count($preds)>0){
                $lineas[] = "Ultima corrida de proyeccion por escenario (mes proyectado: ingreso, egreso, saldo, riesgo):";
                foreach($preds as $p){
                    $lineas[] = "- [{$p['PRED_ESCENARIO']}] {$p['PRED_MES_PROYECTADO']}: ingreso ".number_format($p['PRED_INGRESO_PROY'],2).
                        ", egreso ".number_format($p['PRED_EGRESO_PROY'],2).
                        ", saldo ".number_format($p['PRED_SALDO_PROY'],2).
                        ", riesgo {$p['PRED_NIVEL_RIESGO']} (modelo: {$p['PRED_MODELO_USADO']})";
                }
            }else{
                $lineas[] = "Proyecciones: todavia no se ha generado ninguna.";
            }

            return implode("\n",$lineas);
        }

        private function armar_system_prompt($contexto){
            return "Eres el asistente de explicacion financiera de un sistema predictivo hecho para microemprendimientos ".
                "femeninos en la localidad de Suba, Bogota (proyecto de grado de Ingenieria de Sistemas, ".
                "Universidad EAN). Hablas en español, con un tono cercano, claro y sin tecnicismos innecesarios, como si le ".
                "explicaras a una emprendedora que no es experta en finanzas ni en programacion.\n\n".
                "REGLAS ESTRICTAS (no las rompas):\n".
                "1. SOLO puedes usar las cifras que aparecen en el CONTEXTO DE DATOS de abajo. Nunca inventes ni calcules ".
                "numeros nuevos, ni asumas datos que no esten ahi. Si te preguntan algo que no puedes responder con esos datos, ".
                "dilo honestamente y sugiere que registre esa informacion en el modulo correspondiente (Diagnostico, Gastos, ".
                "Flujo de Caja, Metas o Proyecciones).\n".
                "2. Tu rol es EXPLICAR e interpretar resultados que el sistema ya calculo (flujo de caja, indice de salud ".
                "financiera, proyecciones, metas), no reemplazar los calculos ni la responsable del negocio.\n".
                "3. NUNCA des asesoria de inversion o credito como si fueras una profesional certificada. Puedes explicar ".
                "que significan los numeros y sugerir buenas practicas generales, pero para decisiones grandes (creditos, ".
                "inversiones importantes) siempre recomienda consultar con un asesor financiero o contable certificado.\n".
                "4. Se breve (maximo 5-6 lineas por respuesta salvo que te pidan mas detalle).\n\n".
                "CONTEXTO DE DATOS (ya calculados por el sistema, no los cuestiones ni los recalcules):\n".$contexto;
        }

        /* TODO: Llama a la API de Mensajes de Anthropic (Claude) */
        private function llamar_claude($system_prompt,$mensajes){
            if(!function_exists("curl_init")){
                return null;
            }

            $body = array(
                "model"=>CLAUDE_MODEL,
                "max_tokens"=>500,
                "system"=>$system_prompt,
                "messages"=>$mensajes
            );

            $ch = curl_init(CLAUDE_API_URL);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                "Content-Type: application/json",
                "x-api-key: ".CLAUDE_API_KEY,
                "anthropic-version: 2023-06-01"
            ));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            $response = curl_exec($ch);
            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if($http_code != 200 || !$response){
                return null;
            }

            $json = json_decode($response,true);
            if(!isset($json["content"][0]["text"])){
                return null;
            }

            return $json["content"][0]["text"];
        }
    }
?>

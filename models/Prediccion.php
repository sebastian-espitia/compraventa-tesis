<?php
    /*
     * Motor de pronostico financiero.
     *
     * Implementa el diseño metodologico del proyecto de grado (seccion 6.5 y
     * 6.6): primero se establecen lineas base (pronostico ingenuo, promedio
     * movil, suavizamiento exponencial) y se comparan mediante validacion
     * temporal (train = periodos antiguos, test = periodos mas recientes)
     * usando MAE y RMSE. Se agrega ademas una regresion lineal simple como
     * cuarto candidato (captura tendencia, cosa que las lineas base puras no
     * hacen). El modelo con menor RMSE en la validacion se usa para producir
     * el pronostico real sobre el horizonte solicitado.
     *
     * Los modelos de aprendizaje automatico mas complejos (seccion 6.5: "se
     * evaluara regresion u otros modelos de ML si los datos presentan
     * suficiente volumen y estructura") quedan como una capa OPCIONAL y
     * avanzada: si se configura PREDICCION_API_URL apuntando a un
     * microservicio externo (ej. Python/scikit-learn), este modelo lo
     * intenta primero y usa su resultado. Si no hay microservicio
     * configurado o no responde, se usa la comparacion de lineas base de
     * abajo, que es el motor principal y siempre disponible del prototipo.
     *
     * Importante (seccion 6.6 del proyecto): este modulo NO le pide a un
     * modelo de lenguaje que "adivine" cifras. Todas las proyecciones salen
     * de funciones deterministicas y verificables. La IA generativa (ver
     * models/AsistenteIA.php) solo se usa para EXPLICAR estos resultados en
     * lenguaje natural, nunca para calcularlos.
     */
    if(!defined("PREDICCION_API_URL")){
        define("PREDICCION_API_URL", "http://localhost:5000/predict");
    }

    class Prediccion extends Conectar{
        /* TODO: Listar Registros */
        public function get_prediccion_x_emp_id($emp_id){
            $conectar=parent::Conexion();
            $sql="SP_L_PREDICCION_01 ?";
            $query=$conectar->prepare($sql);
            $query->bindValue(1,$emp_id);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        }

        /* TODO: Listar Registro por ID en especifico */
        public function get_prediccion_x_pred_id($pred_id){
            $conectar=parent::Conexion();
            $sql="SP_L_PREDICCION_02 ?";
            $query=$conectar->prepare($sql);
            $query->bindValue(1,$pred_id);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        }

        /* TODO: Ultima corrida por escenario (para el panel del Dashboard Financiero) */
        public function get_prediccion_ultima_x_emp_id($emp_id){
            $conectar=parent::Conexion();
            $sql="SP_L_PREDICCION_03 ?";
            $query=$conectar->prepare($sql);
            $query->bindValue(1,$emp_id);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        }

        /* TODO: Eliminar o cambiar estado a eliminado */
        public function delete_prediccion($pred_id){
            $conectar=parent::Conexion();
            $sql="SP_D_PREDICCION_01 ?";
            $query=$conectar->prepare($sql);
            $query->bindValue(1,$pred_id);
            $query->execute();
        }

        /* TODO: Persistir un resultado de prediccion, incluyendo que modelo gano la validacion y su error.
           @fecha_ejec se calcula UNA sola vez en generar_proyeccion() y se reusa para cada mes del
           horizonte, para que SP_L_PREDICCION_03 (agrupa por MAX(PRED_FECHA_EJEC) por escenario) trate
           los N meses de una misma corrida como un solo lote en vez de perder los primeros meses. */
        public function insert_prediccion($emp_id,$horizonte_meses,$escenario,$mes_proyectado,$ingreso_proy,$egreso_proy,$saldo_proy,$nivel_riesgo,$modelo_usado,$modelo_ingresos,$modelo_egresos,$mae_ingresos,$rmse_ingresos,$mae_egresos,$rmse_egresos,$fecha_ejec){
            $conectar=parent::Conexion();
            $sql="SP_I_PREDICCION_01 ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?";
            $query=$conectar->prepare($sql);
            $query->bindValue(1,$emp_id);
            $query->bindValue(2,$horizonte_meses);
            $query->bindValue(3,$escenario);
            $query->bindValue(4,$mes_proyectado);
            $query->bindValue(5,$ingreso_proy);
            $query->bindValue(6,$egreso_proy);
            $query->bindValue(7,$saldo_proy);
            $query->bindValue(8,$nivel_riesgo);
            $query->bindValue(9,$modelo_usado);
            $query->bindValue(10,$modelo_ingresos);
            $query->bindValue(11,$modelo_egresos);
            $query->bindValue(12,$mae_ingresos);
            $query->bindValue(13,$rmse_ingresos);
            $query->bindValue(14,$mae_egresos);
            $query->bindValue(15,$rmse_egresos);
            $query->bindValue(16,$fecha_ejec);
            $query->execute();
        }

        /* TODO: Trae el historico de flujo de caja de la sucursal, mas antiguo primero */
        private function get_historico_flujo($suc_id){
            $conectar=parent::Conexion();
            $sql="SP_L_FLUJOCAJA_01 ?";
            $query=$conectar->prepare($sql);
            $query->bindValue(1,$suc_id);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        }

        /* =====================================================================
           LINEAS BASE DE PRONOSTICO (seccion 6.5 del proyecto de grado)
        ===================================================================== */

        /* Pronostico ingenuo: repite el ultimo valor observado */
        private function modelo_naive($serie,$h){
            $ultimo = end($serie);
            return array_fill(0,$h,$ultimo);
        }

        /* Promedio movil simple sobre los ultimos N periodos (N=3 o el total si hay menos) */
        private function modelo_media_movil($serie,$h,$ventana=3){
            $n = count($serie);
            $ventana = max(1,min($ventana,$n));
            $slice = array_slice($serie,$n-$ventana,$ventana);
            $prom = array_sum($slice)/count($slice);
            return array_fill(0,$h,$prom);
        }

        /* Suavizamiento exponencial simple (SES), alpha=0.3 */
        private function modelo_suavizamiento_exponencial($serie,$h,$alpha=0.3){
            $s = $serie[0];
            for($i=1;$i<count($serie);$i++){
                $s = ($alpha*$serie[$i]) + ((1-$alpha)*$s);
            }
            return array_fill(0,$h,$s);
        }

        /* Regresion lineal simple por minimos cuadrados (cuarto candidato, capta tendencia) */
        private function coeficientes_regresion($serie){
            $n = count($serie);
            if($n < 2){
                $ultimo = $n>0 ? end($serie) : 0;
                return array("a"=>$ultimo,"b"=>0);
            }
            $sumX=0; $sumY=0; $sumXY=0; $sumX2=0;
            for($i=0;$i<$n;$i++){
                $x=$i+1; $y=$serie[$i];
                $sumX+=$x; $sumY+=$y; $sumXY+=($x*$y); $sumX2+=($x*$x);
            }
            $den = (($n*$sumX2)-($sumX*$sumX));
            $b = $den!=0 ? ((($n*$sumXY)-($sumX*$sumY))/$den) : 0;
            $a = ($sumY-($b*$sumX))/$n;
            return array("a"=>$a,"b"=>$b);
        }

        private function modelo_regresion_lineal($serie,$h){
            $coef = $this->coeficientes_regresion($serie);
            $n = count($serie);
            $out = array();
            for($i=1;$i<=$h;$i++){
                $out[] = $coef["a"] + ($coef["b"]*($n+$i));
            }
            return $out;
        }

        /* Catalogo de modelos candidatos: nombre => funcion(serie,horizonte) */
        private function candidatos(){
            $self = $this;
            return array(
                "Pronostico Ingenuo" => function($serie,$h) use ($self){ return $self->modelo_naive($serie,$h); },
                "Promedio Movil" => function($serie,$h) use ($self){ return $self->modelo_media_movil($serie,$h); },
                "Suavizamiento Exponencial" => function($serie,$h) use ($self){ return $self->modelo_suavizamiento_exponencial($serie,$h); },
                "Regresion Lineal" => function($serie,$h) use ($self){ return $self->modelo_regresion_lineal($serie,$h); }
            );
        }

        /* =====================================================================
           VALIDACION TEMPORAL: entrena con periodos antiguos, evalua con los
           mas recientes (nunca al reves), calcula MAE y RMSE por candidato y
           selecciona el de menor RMSE. Devuelve tambien una funcion lista
           para producir el pronostico final (reentrenada con toda la serie).
        ===================================================================== */
        private function comparar_modelos($serie){
            $n = count($serie);
            $k = min(3, max(1,intdiv($n,3)));

            if($n - $k < 2){
                return array(
                    "modelo"=>"Pronostico Ingenuo",
                    "mae"=>null,
                    "rmse"=>null,
                    "validado"=>false,
                    "forecast"=>$this->modelo_naive($serie, max(1,$n))
                );
            }

            $train = array_slice($serie,0,$n-$k);
            $test = array_slice($serie,$n-$k);

            $mejor = null;
            foreach($this->candidatos() as $nombre=>$fn){
                $pred = $fn($train,$k);
                $errores = array();
                for($i=0;$i<$k;$i++){
                    $errores[] = $pred[$i]-$test[$i];
                }
                $mae = array_sum(array_map("abs",$errores))/$k;
                $sumSq = 0;
                foreach($errores as $e){ $sumSq += $e*$e; }
                $rmse = sqrt($sumSq/$k);

                if($mejor===null || $rmse < $mejor["rmse"]){
                    $mejor = array("modelo"=>$nombre,"mae"=>$mae,"rmse"=>$rmse);
                }
            }
            $mejor["validado"] = true;
            return $mejor;
        }

        /* Reentrena el modelo ganador con TODA la serie disponible y proyecta el horizonte */
        private function proyectar_serie($serie,$h){
            $resultado = $this->comparar_modelos($serie);
            if(isset($resultado["forecast"])){
                // Caso de datos insuficientes: ya viene resuelto (naive)
                $forecast = $this->modelo_naive($serie,$h);
            }else{
                $fn = $this->candidatos()[$resultado["modelo"]];
                $forecast = $fn($serie,$h);
            }
            $resultado["forecast"] = $forecast;
            return $resultado;
        }

        /* =====================================================================
           ESCENARIOS (seccion 6.6 del proyecto de grado): Conservador,
           Esperado, Favorable. "Esperado" es la salida cruda del modelo
           ganador. Conservador y Favorable se derivan de la DISPERSION historica
           de cada serie: el ancho de la banda es el error de validacion (RMSE)
           relativo al promedio mensual, con piso de 3 % y tope de 20 %.
             Conservador: ingresos x (1 - banda_ing), egresos x (1 + banda_egr)
             Favorable:   ingresos x (1 + banda_ing), egresos x (1 - banda_egr)
           Si la serie no se pudo validar (muy pocos meses) se usa el ajuste fijo anterior.
        ===================================================================== */
        private function banda_escenario($res,$serie){
            if(empty($res["validado"]) || $res["rmse"]===null || count($serie)==0){ return null; }
            $media = array_sum($serie)/count($serie);
            if($media <= 0){ return null; }
            return max(0.03, min(0.20, $res["rmse"]/$media));
        }

        private function factor_escenario($escenario,$banda_ing=null,$banda_egr=null){
            if($banda_ing!==null && $banda_egr!==null){
                $factores = array(
                    "Conservador"=>array("ing"=>1-$banda_ing,"egr"=>1+$banda_egr),
                    "Esperado"=>array("ing"=>1.00,"egr"=>1.00),
                    "Favorable"=>array("ing"=>1+$banda_ing,"egr"=>1-$banda_egr)
                );
            }else{
                $factores = array(
                    "Conservador"=>array("ing"=>0.92,"egr"=>1.05),
                    "Esperado"=>array("ing"=>1.00,"egr"=>1.00),
                    "Favorable"=>array("ing"=>1.10,"egr"=>0.96)
                );
            }
            return isset($factores[$escenario]) ? $factores[$escenario] : $factores["Esperado"];
        }

        /* TODO: Intenta el microservicio Python (REST, modelos de ML avanzados); si no esta
           configurado o no responde, usa el motor de lineas base local (obligatorio del proyecto) */
        public function generar_proyeccion($emp_id,$suc_id,$horizonte_meses,$escenario){
            $historico = $this->get_historico_flujo($suc_id);

            if(count($historico) < 2){
                return array(
                    "ok"=>false,
                    "mensaje"=>"Se necesitan al menos 2 meses calculados en Flujo de Caja para poder proyectar. Ve a Flujo de Caja y calcula los periodos disponibles."
                );
            }

            $payload = array(
                "emp_id"=>(int)$emp_id,
                "horizonte_meses"=>(int)$horizonte_meses,
                "escenario"=>$escenario,
                "historico"=>array_map(function($row){
                    return array(
                        "anio"=>(int)$row["FLUJ_ANIO"],
                        "mes"=>(int)$row["FLUJ_MES"],
                        "ingresos"=>(float)$row["FLUJ_INGRESOS"],
                        "egresos"=>(float)$row["FLUJ_EGRESOS"]
                    );
                }, $historico)
            );

            $remoto = $this->llamar_microservicio($payload);
            $banda_ing = $banda_egr = null;

            $n_meses = count($historico);
            $primero = reset($historico); $ultimo_h = end($historico);
            $periodo_datos = sprintf("%04d-%02d a %04d-%02d (%d meses)",$primero["FLUJ_ANIO"],$primero["FLUJ_MES"],$ultimo_h["FLUJ_ANIO"],$ultimo_h["FLUJ_MES"],$n_meses);
            $advertencias = array();
            if($n_meses < 12){
                $advertencias[] = "Tu historial tiene {$n_meses} meses. Con menos de 12 meses el sistema no puede captar la estacionalidad de tu negocio, asi que la proyeccion es menos confiable.";
            }

            if($remoto !== null){
                $modelo_usado = "Microservicio Python (ML avanzado, REST)";
                $modelo_ingresos = $modelo_egresos = "Microservicio";
                $mae_ingresos = $rmse_ingresos = $mae_egresos = $rmse_egresos = null;
                $proyecciones = $remoto;
            }else{
                $ingresos = array_map(function($r){ return (float)$r["FLUJ_INGRESOS"]; }, $historico);
                $egresos = array_map(function($r){ return (float)$r["FLUJ_EGRESOS"]; }, $historico);

                $res_ing = $this->proyectar_serie($ingresos,(int)$horizonte_meses);
                $res_egr = $this->proyectar_serie($egresos,(int)$horizonte_meses);

                $modelo_ingresos = $res_ing["modelo"];
                $modelo_egresos = $res_egr["modelo"];
                $mae_ingresos = $res_ing["mae"];
                $rmse_ingresos = $res_ing["rmse"];
                $mae_egresos = $res_egr["mae"];
                $rmse_egresos = $res_egr["rmse"];

                $modelo_usado = "Lineas base con validacion temporal (Ingresos: {$modelo_ingresos}, Egresos: {$modelo_egresos})";

                foreach(array("ingresos"=>array($res_ing,$ingresos),"egresos"=>array($res_egr,$egresos)) as $nombre=>$par){
                    $res = $par[0]; $serie = $par[1];
                    if(empty($res["validado"])){
                        $advertencias[] = "Hay muy pocos meses para validar el modelo de {$nombre}; se uso el pronostico ingenuo (repite el ultimo valor).";
                    }elseif($res["mae"]!==null && array_sum($serie)>0){
                        $rel = $res["mae"] / (array_sum($serie)/count($serie));
                        if($rel > 0.15){
                            $advertencias[] = "El error de validacion de tus {$nombre} es alto (".round($rel*100)." % de tu promedio mensual). Toma esa proyeccion con cautela.";
                        }
                    }
                }

                $banda_ing = $this->banda_escenario($res_ing,$ingresos);
                $banda_egr = $this->banda_escenario($res_egr,$egresos);
                $proyecciones = $this->armar_proyecciones($historico,$res_ing["forecast"],$res_egr["forecast"],$escenario,$banda_ing,$banda_egr);
            }

            $fecha_ejec = date("Y-m-d H:i:s");
            foreach($proyecciones as $p){
                $this->insert_prediccion(
                    $emp_id,
                    $horizonte_meses,
                    $escenario,
                    $p["mes_proyectado"],
                    $p["ingreso_proy"],
                    $p["egreso_proy"],
                    $p["saldo_proy"],
                    $p["nivel_riesgo"],
                    $modelo_usado,
                    $modelo_ingresos,
                    $modelo_egresos,
                    $mae_ingresos,
                    $rmse_ingresos,
                    $mae_egresos,
                    $rmse_egresos,
                    $fecha_ejec
                );
            }

            $saldo_inicial = (float)$ultimo_h["FLUJ_SALDO_ACUM"];
            $meses_saldos = array();
            foreach($proyecciones as $p){ $meses_saldos[] = array("mes"=>$p["mes_proyectado"],"saldo"=>$p["saldo_proy"]); }

            return array(
                "ok"=>true,
                "periodo_datos"=>$periodo_datos,
                "advertencias"=>$advertencias,
                "punto_quiebre"=>$this->calcular_quiebre($saldo_inicial,$meses_saldos),
                "banda_ingresos"=>$banda_ing,
                "banda_egresos"=>$banda_egr,
                "modelo_usado"=>$modelo_usado,
                "modelo_ingresos"=>$modelo_ingresos,
                "modelo_egresos"=>$modelo_egresos,
                "mae_ingresos"=>$mae_ingresos,
                "rmse_ingresos"=>$rmse_ingresos,
                "mae_egresos"=>$mae_egresos,
                "rmse_egresos"=>$rmse_egresos,
                "proyecciones"=>$proyecciones
            );
        }

        /* Punto de quiebre de liquidez: primer mes en que el saldo ACUMULADO proyectado se vuelve negativo
           (parte del saldo acumulado actual). Devuelve "AAAA-MM" o null si no ocurre dentro del horizonte. */
        private function calcular_quiebre($saldo_inicial,$meses_saldos){
            $acum = (float)$saldo_inicial;
            foreach($meses_saldos as $m){
                $acum += (float)$m["saldo"];
                if($acum < 0){
                    return substr((string)$m["mes"],0,7);
                }
            }
            return null;
        }

        /* Punto de quiebre por escenario a partir de la ultima corrida guardada (para el Dashboard) */
        public function get_quiebre_ultima($emp_id,$suc_id){
            $filas = $this->get_prediccion_ultima_x_emp_id($emp_id);
            $historico = $this->get_historico_flujo($suc_id);
            $inicial = count($historico)>0 ? (float)end($historico)["FLUJ_SALDO_ACUM"] : 0;
            $por = array();
            foreach($filas as $f){
                $por[$f["PRED_ESCENARIO"]][] = array("mes"=>(string)$f["PRED_MES_PROYECTADO"],"saldo"=>$f["PRED_SALDO_PROY"]);
            }
            $out = array();
            foreach($por as $esc=>$lista){
                usort($lista,function($a,$b){ return strcmp($a["mes"],$b["mes"]); });
                $out[$esc] = $this->calcular_quiebre($inicial,$lista);
            }
            return $out;
        }

        /* Aplica el factor de escenario, calcula saldo y nivel de riesgo, arma las fechas proyectadas */
        private function armar_proyecciones($historico,$forecast_ing,$forecast_egr,$escenario,$banda_ing=null,$banda_egr=null){
            $factor = $this->factor_escenario($escenario,$banda_ing,$banda_egr);

            $ultimo = end($historico);
            $anio_base = (int)$ultimo["FLUJ_ANIO"];
            $mes_base = (int)$ultimo["FLUJ_MES"];

            $proyecciones = array();
            $h = count($forecast_ing);
            for($i=0;$i<$h;$i++){
                $ingreso_proy = max(0, $forecast_ing[$i] * $factor["ing"]);
                $egreso_proy = max(0, $forecast_egr[$i] * $factor["egr"]);
                $saldo_proy = $ingreso_proy - $egreso_proy;

                if($saldo_proy < 0){
                    $nivel_riesgo = "Alto";
                }elseif($ingreso_proy > 0 && ($saldo_proy/$ingreso_proy) < 0.10){
                    $nivel_riesgo = "Medio";
                }else{
                    $nivel_riesgo = "Bajo";
                }

                $mes_calc = $mes_base + ($i+1);
                $anio_calc = $anio_base + intdiv($mes_calc-1,12);
                $mes_calc = (($mes_calc-1)%12)+1;

                $proyecciones[] = array(
                    "mes_proyectado"=>sprintf("%04d-%02d-01",$anio_calc,$mes_calc),
                    "ingreso_proy"=>round($ingreso_proy,2),
                    "egreso_proy"=>round($egreso_proy,2),
                    "saldo_proy"=>round($saldo_proy,2),
                    "nivel_riesgo"=>$nivel_riesgo
                );
            }
            return $proyecciones;
        }

        /* TODO: POST al microservicio de prediccion (modelos de ML avanzados). Devuelve null si no
           esta desplegado o no responde: en ese caso se usa el motor de lineas base local. */
        private function llamar_microservicio($payload){
            if(!function_exists("curl_init") || PREDICCION_API_URL==""){
                return null;
            }
            $ch = curl_init(PREDICCION_API_URL);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: application/json"));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 2);
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);
            $response = curl_exec($ch);
            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error = curl_error($ch);
            curl_close($ch);

            if($error || $http_code != 200 || !$response){
                return null;
            }

            $json = json_decode($response, true);
            if(!isset($json["proyecciones"]) || !is_array($json["proyecciones"])){
                return null;
            }

            return $json["proyecciones"];
        }
    }
?>

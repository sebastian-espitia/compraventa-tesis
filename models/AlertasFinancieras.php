<?php
    /*
     * Motor de alertas y recomendaciones basado en REGLAS (no en IA): revisa
     * el diagnostico, el flujo de caja, los gastos, las metas y la ultima
     * prediccion, y devuelve mensajes en lenguaje sencillo cuando algo
     * necesita atencion. Complementa al Asistente de IA (que explica y
     * conversa) con avisos proactivos que no dependen de ninguna API de
     * pago, asi el sistema da recomendaciones utiles desde el primer dia.
     *
     * Usa UNA sola conexion (igual que SaludFinanciera) para no abrir varias
     * conexiones nuevas a SQL Server en una sola carga de pantalla.
     */
    class AlertasFinancieras extends Conectar{

        public function generar($emp_id,$suc_id){
            $conectar = parent::Conexion();
            $alertas = array();

            $this->revisar_diagnostico($conectar,$emp_id,$alertas);
            $flujo = $this->revisar_flujo_caja($conectar,$suc_id,$alertas);
            $this->revisar_gastos_fijos($conectar,$suc_id,$flujo,$alertas);
            $this->revisar_metas($conectar,$emp_id,$alertas);
            $this->revisar_prediccion($conectar,$emp_id,$alertas);

            if(count($alertas)==0){
                $alertas[] = array("nivel"=>"success","mensaje"=>"No se detectaron alertas por ahora. Sigue registrando tus datos para mantener las recomendaciones actualizadas.");
            }

            return $alertas;
        }

        private function revisar_diagnostico($conectar,$emp_id,&$alertas){
            $q = $conectar->prepare("SP_L_DIAGNOSTICO_01 ?");
            $q->bindValue(1,$emp_id);
            $q->execute();
            $filas = $q->fetchAll(PDO::FETCH_ASSOC);

            if(count($filas)==0){
                $alertas[] = array("nivel"=>"info","mensaje"=>"Aun no has llenado el Diagnostico Financiero inicial. Hazlo para recibir recomendaciones mas precisas.");
                return;
            }

            $d = $filas[count($filas)-1];
            if($d["DIAG_CONOCE_COSTOS"]=="No"){
                $alertas[] = array("nivel"=>"warning","mensaje"=>"Dijiste que no conoces bien tus costos fijos y variables. Esto dificulta poner precios que realmente te dejen ganancia.");
            }
            if($d["DIAG_SEPARA_FINANZAS"]=="No"){
                $alertas[] = array("nivel"=>"warning","mensaje"=>"No separas las finanzas personales de las del negocio. Te recomendamos abrir una cuenta o llevar un registro aparte.");
            }
            if(isset($d["DIAG_NIVEL_DIGITALIZACION"]) && $d["DIAG_NIVEL_DIGITALIZACION"]=="Ninguna"){
                $alertas[] = array("nivel"=>"info","mensaje"=>"Todavia no digitalizas tu registro. Empezar con un Excel o con esta misma app te da un historial ordenado, que es lo que el sistema necesita para proyectar.");
            }
        }

        private function revisar_flujo_caja($conectar,$suc_id,&$alertas){
            $q = $conectar->prepare("SP_L_FLUJOCAJA_01 ?");
            $q->bindValue(1,$suc_id);
            $q->execute();
            $filas = $q->fetchAll(PDO::FETCH_ASSOC);

            if(count($filas)==0){
                $alertas[] = array("nivel"=>"info","mensaje"=>"Todavia no has calculado ningun periodo en Flujo de Caja. Calcula al menos los ultimos 2-3 meses para ver tu tendencia.");
                return $filas;
            }

            $ultimo = $filas[count($filas)-1];
            if((float)$ultimo["FLUJ_SALDO"] < 0){
                $alertas[] = array("nivel"=>"danger","mensaje"=>"En el ultimo periodo calculado ({$ultimo['FLUJ_MES']}/{$ultimo['FLUJ_ANIO']}) tus egresos superaron a tus ingresos.");
            }

            if(count($filas) >= 3){
                $ultimos3 = array_slice($filas,-3);
                $saldos = array_map(function($f){ return (float)$f["FLUJ_SALDO"]; }, $ultimos3);
                if($saldos[0] > $saldos[1] && $saldos[1] > $saldos[2]){
                    $alertas[] = array("nivel"=>"warning","mensaje"=>"Tu saldo mensual lleva 3 periodos seguidos bajando. Vale la pena revisar que esta pasando antes de que se vuelva un problema mayor.");
                }
            }

            return $filas;
        }

        private function revisar_gastos_fijos($conectar,$suc_id,$flujo,&$alertas){
            if(!$flujo || count($flujo)==0){ return; }

            $ultimo = $flujo[count($flujo)-1];
            $ingresos_ultimo = (float)$ultimo["FLUJ_INGRESOS"];
            $anio = (int)$ultimo["FLUJ_ANIO"];
            $mes = (int)$ultimo["FLUJ_MES"];
            if($ingresos_ultimo <= 0){ return; }

            $q = $conectar->prepare("SP_L_GASTO_01 ?");
            $q->bindValue(1,$suc_id);
            $q->execute();
            $gastos = $q->fetchAll(PDO::FETCH_ASSOC);

            $gastos_fijos_mes = 0;
            foreach($gastos as $g){
                $fecha = (string)$g["GAST_FECHA"];
                $gy = (int)substr($fecha,0,4);
                $gm = (int)substr($fecha,5,2);
                if($g["GAST_TIPO"]=="Fijo" && $gy==$anio && $gm==$mes){
                    $gastos_fijos_mes += (float)$g["GAST_MONTO"];
                }
            }

            $proporcion = $gastos_fijos_mes / $ingresos_ultimo;
            if($proporcion > 0.4){
                $pct = round($proporcion*100);
                $alertas[] = array("nivel"=>"warning","mensaje"=>"Tus gastos fijos representan el {$pct}% de tus ingresos del ultimo mes. Lo recomendable es mantenerlos por debajo del 40%.");
            }
        }

        private function revisar_metas($conectar,$emp_id,&$alertas){
            $q = $conectar->prepare("SP_L_METAFINANCIERA_01 ?");
            $q->bindValue(1,$emp_id);
            $q->execute();
            $metas = $q->fetchAll(PDO::FETCH_ASSOC);

            $hoy = date("Y-m-d");
            foreach($metas as $m){
                if($m["META_ESTADO"]!="Cumplida" && (string)$m["META_FECHA_LIMITE"] < $hoy){
                    $alertas[] = array("nivel"=>"danger","mensaje"=>"La meta \"{$m['META_DESCRIP']}\" ya paso su fecha limite y no esta marcada como cumplida.");
                }
            }
        }

        private function revisar_prediccion($conectar,$emp_id,&$alertas){
            $q = $conectar->prepare("SP_L_PREDICCION_03 ?");
            $q->bindValue(1,$emp_id);
            $q->execute();
            $preds = $q->fetchAll(PDO::FETCH_ASSOC);

            $esperado = array_values(array_filter($preds,function($p){ return $p["PRED_ESCENARIO"]=="Esperado"; }));
            if(count($esperado)>0){
                $ultimo = end($esperado);
                if($ultimo["PRED_NIVEL_RIESGO"]=="Alto"){
                    $alertas[] = array("nivel"=>"danger","mensaje"=>"La proyeccion del escenario Esperado indica riesgo financiero Alto para los proximos meses.");
                }
            }
        }
    }
?>

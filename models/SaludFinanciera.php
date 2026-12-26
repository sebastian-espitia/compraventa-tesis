<?php
    /*
     * Indice de Salud Financiera: el punto de unificacion del modulo de
     * Finanzas. En vez de dejar Diagnostico, Gastos/Flujo de Caja, Metas y
     * Predicciones como pantallas aisladas, este modelo lee en vivo lo que
     * ya hay cargado en las cuatro y arma un solo puntaje (0-100) con su
     * desglose, para que "lo que se llena en un lado" se refleje siempre en
     * el Dashboard Financiero sin necesidad de sincronizar nada a mano.
     *
     * No persiste nada (no crea una tabla nueva): se recalcula al vuelo cada
     * vez que se consulta, asi siempre esta al dia con lo ultimo registrado.
     *
     * OJO: a proposito NO reusa los modelos Diagnostico/FlujoCaja/MetaFinanciera/
     * Prediccion (cada uno abre su propia conexion PDO nueva via Conexion()).
     * Abrir 4 conexiones nuevas a SQL Server, una tras otra, en un solo
     * request es lento (varios cientos de ms cada una); aqui se abre UNA
     * sola conexion y se reusa para las 4 consultas.
     */
    class SaludFinanciera extends Conectar{

        public function calcular($emp_id,$suc_id){
            $conectar = parent::Conexion();
            $componentes = array();

            $diag_sub = $this->subscore_diagnostico($conectar,$emp_id);
            if($diag_sub !== null){
                $componentes["Diagnostico"] = array("valor"=>$diag_sub,"peso"=>0.30);
            }

            $flujo_sub = $this->subscore_flujo_caja($conectar,$suc_id);
            if($flujo_sub !== null){
                $componentes["Flujo de Caja"] = array("valor"=>$flujo_sub,"peso"=>0.40);
            }

            $metas_sub = $this->subscore_metas($conectar,$emp_id);
            if($metas_sub !== null){
                $componentes["Metas"] = array("valor"=>$metas_sub,"peso"=>0.15);
            }

            $pred_sub = $this->subscore_prediccion($conectar,$emp_id);
            if($pred_sub !== null){
                $componentes["Prediccion"] = array("valor"=>$pred_sub,"peso"=>0.15);
            }

            if(count($componentes)==0){
                return array(
                    "score"=>null,
                    "banda"=>"Sin datos",
                    "componentes"=>array(),
                    "mensaje"=>"Registra al menos un Diagnostico o calcula un periodo en Flujo de Caja para ver tu indice."
                );
            }

            $peso_total = 0;
            foreach($componentes as $c){ $peso_total += $c["peso"]; }

            $score = 0;
            foreach($componentes as $c){
                $score += $c["valor"] * ($c["peso"]/$peso_total);
            }
            $score = round($score,1);

            if($score >= 75){ $banda = "Saludable"; }
            elseif($score >= 50){ $banda = "En Alerta"; }
            else{ $banda = "Critico"; }

            return array(
                "score"=>$score,
                "banda"=>$banda,
                "componentes"=>$componentes
            );
        }

        private function subscore_diagnostico($conectar,$emp_id){
            $query = $conectar->prepare("SP_L_DIAGNOSTICO_01 ?");
            $query->bindValue(1,$emp_id);
            $query->execute();
            $filas = $query->fetchAll(PDO::FETCH_ASSOC);
            if(count($filas)==0){ return null; }
            $d = $filas[count($filas)-1];

            $puntos = array();
            $puntos[] = ($d["DIAG_LLEVA_REGISTRO"]=="Si") ? 100 : 0;
            $puntos[] = ($d["DIAG_USA_CTA_BANCO"]=="Si") ? 100 : 0;
            $puntos[] = ($d["DIAG_SEPARA_FINANZAS"]=="Si") ? 100 : 0;
            $puntos[] = ($d["DIAG_ACCESO_CREDITO"]=="Si") ? 100 : 0;
            $puntos[] = ($d["DIAG_CONOCE_COSTOS"]=="Si") ? 100 : 0;
            $puntos[] = (isset($d["DIAG_MANEJA_INVENTARIO"]) && $d["DIAG_MANEJA_INVENTARIO"]=="Si") ? 100 : 0;
            $puntos[] = (isset($d["DIAG_REGISTRA_PEDIDOS"]) && $d["DIAG_REGISTRA_PEDIDOS"]=="Si") ? 100 : 0;

            $mapa_digital = array("Ninguna"=>0,"Basica"=>33,"Intermedia"=>66,"Avanzada"=>100);
            $nivel = isset($d["DIAG_NIVEL_DIGITALIZACION"]) ? $d["DIAG_NIVEL_DIGITALIZACION"] : null;
            $puntos[] = isset($mapa_digital[$nivel]) ? $mapa_digital[$nivel] : 0;

            return round(array_sum($puntos)/count($puntos),1);
        }

        private function subscore_flujo_caja($conectar,$suc_id){
            $query = $conectar->prepare("SP_L_FLUJOCAJA_01 ?");
            $query->bindValue(1,$suc_id);
            $query->execute();
            $filas = $query->fetchAll(PDO::FETCH_ASSOC);
            if(count($filas)==0){ return null; }
            $ultimo = $filas[count($filas)-1];

            $ingresos = (float)$ultimo["FLUJ_INGRESOS"];
            $saldo = (float)$ultimo["FLUJ_SALDO"];

            if($ingresos <= 0){ return 30.0; }

            $margen = $saldo/$ingresos;
            $valor = 50 + ($margen*150);
            return round(max(0,min(100,$valor)),1);
        }

        private function subscore_metas($conectar,$emp_id){
            $query = $conectar->prepare("SP_L_METAFINANCIERA_01 ?");
            $query->bindValue(1,$emp_id);
            $query->execute();
            $filas = $query->fetchAll(PDO::FETCH_ASSOC);
            if(count($filas)==0){ return null; }

            $avances = array();
            foreach($filas as $m){
                $objetivo = (float)$m["META_MONTO_OBJETIVO"];
                $actual = (float)$m["META_MONTO_ACTUAL"];
                if($objetivo > 0){
                    $avances[] = max(0,min(100,($actual/$objetivo)*100));
                }
            }
            if(count($avances)==0){ return null; }
            return round(array_sum($avances)/count($avances),1);
        }

        private function subscore_prediccion($conectar,$emp_id){
            $query = $conectar->prepare("SP_L_PREDICCION_03 ?");
            $query->bindValue(1,$emp_id);
            $query->execute();
            $filas = $query->fetchAll(PDO::FETCH_ASSOC);
            if(count($filas)==0){ return null; }

            $esperado = array_values(array_filter($filas,function($f){ return $f["PRED_ESCENARIO"]=="Esperado"; }));
            $referencia = count($esperado)>0 ? $esperado[count($esperado)-1] : $filas[count($filas)-1];

            $mapa_riesgo = array("Bajo"=>100,"Medio"=>60,"Alto"=>20);
            $riesgo = $referencia["PRED_NIVEL_RIESGO"];
            return isset($mapa_riesgo[$riesgo]) ? $mapa_riesgo[$riesgo] : 50;
        }
    }
?>

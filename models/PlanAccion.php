<?php
    /*
     * Plan de Accion Financiero: junta en un solo PDF descargable todo lo
     * que ya calcula el sistema para un emprendimiento (Diagnostico,
     * Indice de Salud Financiera, Flujo de Caja, Metas, Proyecciones y
     * Alertas), para que la emprendedora se lleve un reporte tangible en
     * vez de solo pantallas. Sigue el mismo patron de Dompdf que ya usa
     * models/Pdfprint.php para las facturas de venta.
     */
    require_once '../include/vendor/autoload.php';
    use Dompdf\Dompdf;
    use Dompdf\Options;

    require_once(__DIR__."/SaludFinanciera.php");
    require_once(__DIR__."/AlertasFinancieras.php");

    class PlanAccion extends Conectar{

        public function generar_pdf($emp_id,$suc_id){
            $conectar = parent::Conexion();

            $q = $conectar->prepare("SP_L_EMPRESA_02 ?");
            $q->bindValue(1,$emp_id);
            $q->execute();
            $emp_filas = $q->fetchAll(PDO::FETCH_ASSOC);
            $empresa = count($emp_filas)>0 ? $emp_filas[0] : array();

            $q = $conectar->prepare("SP_L_DIAGNOSTICO_01 ?");
            $q->bindValue(1,$emp_id);
            $q->execute();
            $diag_filas = $q->fetchAll(PDO::FETCH_ASSOC);
            $diagnostico = count($diag_filas)>0 ? end($diag_filas) : null;

            $q = $conectar->prepare("SP_L_FLUJOCAJA_01 ?");
            $q->bindValue(1,$suc_id);
            $q->execute();
            $flujo = $q->fetchAll(PDO::FETCH_ASSOC);

            $q = $conectar->prepare("SP_L_METAFINANCIERA_01 ?");
            $q->bindValue(1,$emp_id);
            $q->execute();
            $metas = $q->fetchAll(PDO::FETCH_ASSOC);

            $q = $conectar->prepare("SP_L_PREDICCION_03 ?");
            $q->bindValue(1,$emp_id);
            $q->execute();
            $predicciones = $q->fetchAll(PDO::FETCH_ASSOC);

            $salud = (new SaludFinanciera())->calcular($emp_id,$suc_id);
            $alertas = (new AlertasFinancieras())->generar($emp_id,$suc_id);

            $html = $this->armar_html($empresa,$diagnostico,$flujo,$metas,$predicciones,$salud,$alertas);

            $options = new Options();
            $options->set('isHtml5ParserEnabled', true);
            $options->set('isPhpEnabled', true);
            $options->set('isRemoteEnabled', true);

            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4','portrait');
            $dompdf->render();

            $nombre_archivo = "plan-accion-emp".$emp_id."-".date("Ymd-His").".pdf";

            header('Content-Type: application/pdf');
            header('Content-Disposition: inline; filename='.$nombre_archivo);
            header('Cache-Control: public, must-revalidate, max-age=0');
            header('Pragma: public');

            $filelocation = "../assets/pdf/planaccion/".$nombre_archivo;
            $output = $dompdf->output();
            file_put_contents($filelocation,$output);
            echo $output;

            exit();
        }

        private function fmt($v){
            return "$ ".number_format((float)$v,2,",",".");
        }

        private function nivel_color($nivel){
            $mapa = array("danger"=>"#f06548","warning"=>"#f7b84b","info"=>"#405189","success"=>"#0ab39c");
            return isset($mapa[$nivel]) ? $mapa[$nivel] : "#405189";
        }

        private function armar_html($empresa,$diagnostico,$flujo,$metas,$predicciones,$salud,$alertas){
            $emp_nom = isset($empresa["EMP_NOM"]) ? $empresa["EMP_NOM"] : "Emprendimiento";
            $emp_sector = isset($empresa["EMP_SECTOR_ECON"]) ? $empresa["EMP_SECTOR_ECON"] : "";
            $emp_barrio = isset($empresa["EMP_BARRIO_UPZ"]) ? $empresa["EMP_BARRIO_UPZ"] : "";
            $fecha_reporte = date("d/m/Y H:i");

            $score_txt = $salud["score"]!==null ? $salud["score"]."/100 (".$salud["banda"].")" : "Sin datos suficientes";
            $score_color = $this->nivel_color($salud["banda"]=="Saludable" ? "success" : ($salud["banda"]=="En Alerta" ? "warning" : "danger"));

            $componentes_html = "";
            if(!empty($salud["componentes"])){
                foreach($salud["componentes"] as $nombre=>$c){
                    $componentes_html .= "<tr><td>{$nombre}</td><td class='num'>".round($c["valor"])."/100</td></tr>";
                }
            }

            $alertas_html = "";
            foreach($alertas as $a){
                $color = $this->nivel_color($a["nivel"]);
                $alertas_html .= "<div class='alerta' style='border-left-color:{$color};'>".htmlspecialchars($a["mensaje"])."</div>";
            }

            $diag_html = "<p class='muted'>Aun no se ha registrado un diagnostico financiero.</p>";
            if($diagnostico){
                $diag_html = "
                    <table class='tabla-simple'>
                        <tr><td>Lleva registro de ingresos/gastos</td><td class='num'>{$diagnostico['DIAG_LLEVA_REGISTRO']}</td></tr>
                        <tr><td>Usa cuenta bancaria del negocio</td><td class='num'>{$diagnostico['DIAG_USA_CTA_BANCO']}</td></tr>
                        <tr><td>Separa finanzas personales</td><td class='num'>{$diagnostico['DIAG_SEPARA_FINANZAS']}</td></tr>
                        <tr><td>Ha accedido a credito formal</td><td class='num'>{$diagnostico['DIAG_ACCESO_CREDITO']}</td></tr>
                        <tr><td>Conoce sus costos</td><td class='num'>{$diagnostico['DIAG_CONOCE_COSTOS']}</td></tr>
                        <tr><td>Dificultad financiera principal</td><td class='num'>{$diagnostico['DIAG_DIFICULTAD_PPAL']}</td></tr>
                        <tr><td>Nivel de digitalizacion</td><td class='num'>".(isset($diagnostico['DIAG_NIVEL_DIGITALIZACION'])?$diagnostico['DIAG_NIVEL_DIGITALIZACION']:"N/D")."</td></tr>
                    </table>";
            }

            $flujo_html = "<p class='muted'>Aun no se ha calculado ningun periodo de Flujo de Caja.</p>";
            if(count($flujo)>0){
                $filas = "";
                foreach(array_slice($flujo,-6) as $f){
                    $filas .= "<tr>
                        <td>{$f['FLUJ_MES']}/{$f['FLUJ_ANIO']}</td>
                        <td class='num'>".$this->fmt($f['FLUJ_INGRESOS'])."</td>
                        <td class='num'>".$this->fmt($f['FLUJ_EGRESOS'])."</td>
                        <td class='num'>".$this->fmt($f['FLUJ_SALDO'])."</td>
                        <td class='num'>".$this->fmt($f['FLUJ_SALDO_ACUM'])."</td>
                    </tr>";
                }
                $flujo_html = "
                    <table class='tabla-datos'>
                        <thead><tr><th>Periodo</th><th>Ingresos</th><th>Egresos</th><th>Saldo</th><th>Acumulado</th></tr></thead>
                        <tbody>{$filas}</tbody>
                    </table>";
            }

            $metas_html = "<p class='muted'>No hay metas financieras registradas.</p>";
            if(count($metas)>0){
                $filas = "";
                foreach($metas as $m){
                    $obj = (float)$m["META_MONTO_OBJETIVO"];
                    $act = (float)$m["META_MONTO_ACTUAL"];
                    $pct = $obj>0 ? round(min(100,($act/$obj)*100)) : 0;
                    $filas .= "<tr>
                        <td>{$m['META_TIPO']}</td>
                        <td>{$m['META_DESCRIP']}</td>
                        <td class='num'>".$this->fmt($obj)."</td>
                        <td class='num'>".$this->fmt($act)."</td>
                        <td class='num'>{$pct}%</td>
                        <td>{$m['META_ESTADO']}</td>
                    </tr>";
                }
                $metas_html = "
                    <table class='tabla-datos'>
                        <thead><tr><th>Tipo</th><th>Descripcion</th><th>Objetivo</th><th>Actual</th><th>Avance</th><th>Estado</th></tr></thead>
                        <tbody>{$filas}</tbody>
                    </table>";
            }

            $pred_html = "<p class='muted'>Aun no se ha generado ninguna proyeccion.</p>";
            if(count($predicciones)>0){
                $filas = "";
                foreach($predicciones as $p){
                    $filas .= "<tr>
                        <td>{$p['PRED_ESCENARIO']}</td>
                        <td>{$p['PRED_MES_PROYECTADO']}</td>
                        <td class='num'>".$this->fmt($p['PRED_INGRESO_PROY'])."</td>
                        <td class='num'>".$this->fmt($p['PRED_EGRESO_PROY'])."</td>
                        <td class='num'>".$this->fmt($p['PRED_SALDO_PROY'])."</td>
                        <td>{$p['PRED_NIVEL_RIESGO']}</td>
                    </tr>";
                }
                $pred_html = "
                    <table class='tabla-datos'>
                        <thead><tr><th>Escenario</th><th>Mes</th><th>Ingreso Proy.</th><th>Egreso Proy.</th><th>Saldo Proy.</th><th>Riesgo</th></tr></thead>
                        <tbody>{$filas}</tbody>
                    </table>";
            }

            return "
            <!DOCTYPE html>
            <html lang='es'>
            <head>
                <meta charset='utf-8'>
                <title>Plan de Accion Financiero</title>
                <style>
                    body{ font-family: Arial, sans-serif; font-size: 11px; color:#2b1420; }
                    h1{ color:#7A2048; font-size: 20px; margin-bottom: 2px; }
                    h2{ color:#7A2048; font-size: 14px; border-bottom: 2px solid #7A2048; padding-bottom: 4px; margin-top: 22px; }
                    .subtitulo{ color:#6a6a6a; font-size: 11px; margin-top:0; }
                    .muted{ color:#8a8a8a; font-style: italic; }
                    .score-box{ text-align:center; padding: 14px; border-radius: 8px; background:#f8f7f9; margin: 10px 0; }
                    .score-num{ font-size: 30px; font-weight: bold; color: {$score_color}; }
                    table.tabla-simple, table.tabla-datos{ width:100%; border-collapse: collapse; margin-top:6px; }
                    table.tabla-simple td{ padding:4px 6px; border-bottom: 1px solid #eee; }
                    table.tabla-datos th{ background:#7A2048; color:#fff; padding:5px 6px; text-align:left; font-size:10px; }
                    table.tabla-datos td{ padding:5px 6px; border-bottom: 1px solid #eee; font-size:10px; }
                    td.num{ text-align:right; }
                    .alerta{ border-left: 4px solid #405189; background:#f8f7f9; padding: 6px 10px; margin-bottom: 6px; font-size:10.5px; }
                    .footer-nota{ margin-top: 30px; padding-top:10px; border-top: 1px solid #ccc; font-size: 9px; color:#8a8a8a; }
                </style>
            </head>
            <body>
                <h1>Plan de Accion Financiero</h1>
                <p class='subtitulo'>{$emp_nom}".($emp_sector?" &middot; {$emp_sector}":"").($emp_barrio?" &middot; {$emp_barrio}":"")." &middot; Generado el {$fecha_reporte}</p>

                <h2>Indice de Salud Financiera</h2>
                <div class='score-box'>
                    <div class='score-num'>{$score_txt}</div>
                </div>
                ".($componentes_html ? "<table class='tabla-simple'>{$componentes_html}</table>" : "")."

                <h2>Alertas y Recomendaciones</h2>
                {$alertas_html}

                <h2>Diagnostico Financiero</h2>
                {$diag_html}

                <h2>Flujo de Caja (ultimos periodos)</h2>
                {$flujo_html}

                <h2>Metas Financieras</h2>
                {$metas_html}

                <h2>Proyecciones (ultima corrida por escenario)</h2>
                {$pred_html}

                <div class='footer-nota'>
                    Este reporte fue generado automaticamente por el Sistema Predictivo de Planificacion Financiera (Tesis Mariana &amp; Sebastian, Universidad EAN),
                    a partir de la informacion registrada por la usuaria hasta la fecha indicada. No constituye asesoria financiera, contable o de inversion profesional;
                    para decisiones importantes se recomienda consultar con un asesor certificado.
                </div>
            </body>
            </html>
            ";
        }
    }
?>

<?php
    /* TODO: Llamando Clases */
    require_once("../config/conexion.php");
    requerir_sesion();
    require_once("../models/FlujoCaja.php");
    /* TODO: Inicializando clase */
    $flujocaja = new FlujoCaja();

    switch($_GET["op"]){
        /* TODO: Calcular (recalcular) el flujo de caja de un periodo */
        case "calcular":
            $flujocaja->calcular_flujocaja($_POST["suc_id"],$_POST["fluj_anio"],$_POST["fluj_mes"]);
            break;

        /* TODO: Listado de registros formato JSON para Datatable JS */
        case "listar":
            $datos=$flujocaja->get_flujocaja_x_suc_id($_POST["suc_id"]);
            $data=Array();
            foreach($datos as $row){
                $sub_array = array();
                $sub_array[] = $row["FLUJ_MES"]."/".$row["FLUJ_ANIO"];
                $sub_array[] = number_format((float)$row["FLUJ_INGRESOS"],2);
                $sub_array[] = number_format((float)$row["FLUJ_EGRESOS"],2);
                $sub_array[] = number_format((float)$row["FLUJ_SALDO"],2);
                $sub_array[] = number_format((float)$row["FLUJ_SALDO_ACUM"],2);
                $sub_array[] = '<button type="button" onClick="eliminar('.$row["FLUJ_ID"].')" id="'.$row["FLUJ_ID"].'" class="btn btn-danger btn-icon waves-effect waves-light"><i class="ri-delete-bin-5-line"></i></button>';
                $data[] = $sub_array;
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data);
            echo json_encode($results);
            break;

        /* TODO: Serie de datos lista para pintar el grafico de flujo de caja (Chart.js) */
        case "grafico":
            $datos=$flujocaja->get_flujocaja_x_suc_id($_POST["suc_id"]);
            $labels=Array(); $ingresos=Array(); $egresos=Array(); $saldo_acum=Array();
            foreach($datos as $row){
                $labels[] = $row["FLUJ_MES"]."/".$row["FLUJ_ANIO"];
                $ingresos[] = (float)$row["FLUJ_INGRESOS"];
                $egresos[] = (float)$row["FLUJ_EGRESOS"];
                $saldo_acum[] = (float)$row["FLUJ_SALDO_ACUM"];
            }
            echo json_encode(array(
                "labels"=>$labels,
                "ingresos"=>$ingresos,
                "egresos"=>$egresos,
                "saldo_acum"=>$saldo_acum
            ));
            break;

        /* TODO: Cambiar Estado a 0 del Registro */
        case "eliminar";
            $flujocaja->delete_flujocaja($_POST["fluj_id"]);
            break;
    }
?>

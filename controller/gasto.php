<?php
    /* TODO: Llamando Clases */
    require_once("../config/conexion.php");
    requerir_sesion();
    require_once("../models/Gasto.php");
    /* TODO: Inicializando clase */
    $gasto = new Gasto();

    switch($_GET["op"]){
        /* TODO: Guardar y editar, guardar cuando el ID este vacio, y Actualizar cuando se envie el ID */
        case "guardaryeditar":
            if(empty($_POST["gast_id"])){
                $gasto->insert_gasto(
                    $_POST["suc_id"],
                    $_POST["gast_tipo"],
                    $_POST["gast_categoria"],
                    $_POST["gast_descrip"],
                    $_POST["gast_monto"],
                    $_POST["mon_id"],
                    $_POST["gast_fecha"],
                    $_SESSION["USU_ID"]);
            }else{
                $gasto->update_gasto(
                    $_POST["gast_id"],
                    $_POST["gast_tipo"],
                    $_POST["gast_categoria"],
                    $_POST["gast_descrip"],
                    $_POST["gast_monto"],
                    $_POST["mon_id"],
                    $_POST["gast_fecha"]);
            }
            break;

        /* TODO: Listado de registros formato JSON para Datatable JS */
        case "listar":
            $datos=$gasto->get_gasto_x_suc_id($_POST["suc_id"]);
            $data=Array();
            foreach($datos as $row){
                $sub_array = array();
                $sub_array[] = $row["GAST_TIPO"];
                $sub_array[] = $row["GAST_CATEGORIA"];
                $sub_array[] = $row["GAST_DESCRIP"];
                $sub_array[] = number_format((float)$row["GAST_MONTO"],2);
                $sub_array[] = $row["GAST_FECHA"];
                $sub_array[] = '<button type="button" onClick="editar('.$row["GAST_ID"].')" id="'.$row["GAST_ID"].'" class="btn btn-warning btn-icon waves-effect waves-light"><i class="ri-edit-2-line"></i></button>';
                $sub_array[] = '<button type="button" onClick="eliminar('.$row["GAST_ID"].')" id="'.$row["GAST_ID"].'" class="btn btn-danger btn-icon waves-effect waves-light"><i class="ri-delete-bin-5-line"></i></button>';
                $data[] = $sub_array;
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data);
            echo json_encode($results);
            break;

        /* TODO:Mostrar informacion de registro segun su ID */
        case "mostrar":
            $datos=$gasto->get_gasto_x_gast_id($_POST["gast_id"]);
            if (is_array($datos)==true and count($datos)>0){
                foreach($datos as $row){
                    $output["GAST_ID"] = $row["GAST_ID"];
                    $output["SUC_ID"] = $row["SUC_ID"];
                    $output["GAST_TIPO"] = $row["GAST_TIPO"];
                    $output["GAST_CATEGORIA"] = $row["GAST_CATEGORIA"];
                    $output["GAST_DESCRIP"] = $row["GAST_DESCRIP"];
                    $output["GAST_MONTO"] = $row["GAST_MONTO"];
                    $output["MON_ID"] = $row["MON_ID"];
                    $output["GAST_FECHA"] = $row["GAST_FECHA"];
                }
                echo json_encode($output);
            }
            break;

        /* TODO: Cambiar Estado a 0 del Registro */
        case "eliminar";
            $gasto->delete_gasto($_POST["gast_id"]);
            break;

        /* TODO: Serie agregada por categoria, para el grafico de barras del Dashboard Financiero */
        case "grafico":
            $datos=$gasto->get_gasto_resumen_categoria($_POST["suc_id"]);
            $categorias=Array(); $totales=Array();
            foreach($datos as $row){
                $categorias[] = $row["GAST_CATEGORIA"];
                $totales[] = (float)$row["TOTAL"];
            }
            echo json_encode(array("categorias"=>$categorias,"totales"=>$totales));
            break;
    }
?>

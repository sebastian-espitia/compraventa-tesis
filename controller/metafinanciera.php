<?php
    /* TODO: Llamando Clases */
    require_once("../config/conexion.php");
    requerir_sesion();
    require_once("../models/MetaFinanciera.php");
    /* TODO: Inicializando clase */
    $meta = new MetaFinanciera();

    switch($_GET["op"]){
        /* TODO: Guardar y editar, guardar cuando el ID este vacio, y Actualizar cuando se envie el ID */
        case "guardaryeditar":
            if(empty($_POST["meta_id"])){
                $meta->insert_meta(
                    $_POST["emp_id"],
                    $_POST["meta_tipo"],
                    $_POST["meta_descrip"],
                    $_POST["meta_monto_objetivo"],
                    $_POST["meta_monto_actual"],
                    $_POST["meta_fecha_inicio"],
                    $_POST["meta_fecha_limite"]);
            }else{
                $meta->update_meta(
                    $_POST["meta_id"],
                    $_POST["meta_tipo"],
                    $_POST["meta_descrip"],
                    $_POST["meta_monto_objetivo"],
                    $_POST["meta_monto_actual"],
                    $_POST["meta_fecha_inicio"],
                    $_POST["meta_fecha_limite"],
                    $_POST["meta_estado"]);
            }
            break;

        /* TODO: Listado de registros formato JSON para Datatable JS */
        case "listar":
            $datos=$meta->get_meta_x_emp_id($_POST["emp_id"]);
            $data=Array();
            foreach($datos as $row){
                $sub_array = array();
                $sub_array[] = $row["META_TIPO"];
                $sub_array[] = $row["META_DESCRIP"];
                $sub_array[] = number_format((float)$row["META_MONTO_OBJETIVO"],2);
                $sub_array[] = number_format((float)$row["META_MONTO_ACTUAL"],2);
                $sub_array[] = $row["META_FECHA_LIMITE"];
                $sub_array[] = $row["META_ESTADO"];
                $sub_array[] = '<button type="button" onClick="editar('.$row["META_ID"].')" id="'.$row["META_ID"].'" class="btn btn-warning btn-icon waves-effect waves-light"><i class="ri-edit-2-line"></i></button>';
                $sub_array[] = '<button type="button" onClick="eliminar('.$row["META_ID"].')" id="'.$row["META_ID"].'" class="btn btn-danger btn-icon waves-effect waves-light"><i class="ri-delete-bin-5-line"></i></button>';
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
            $datos=$meta->get_meta_x_meta_id($_POST["meta_id"]);
            if (is_array($datos)==true and count($datos)>0){
                foreach($datos as $row){
                    $output["META_ID"] = $row["META_ID"];
                    $output["EMP_ID"] = $row["EMP_ID"];
                    $output["META_TIPO"] = $row["META_TIPO"];
                    $output["META_DESCRIP"] = $row["META_DESCRIP"];
                    $output["META_MONTO_OBJETIVO"] = $row["META_MONTO_OBJETIVO"];
                    $output["META_MONTO_ACTUAL"] = $row["META_MONTO_ACTUAL"];
                    $output["META_FECHA_INICIO"] = $row["META_FECHA_INICIO"];
                    $output["META_FECHA_LIMITE"] = $row["META_FECHA_LIMITE"];
                    $output["META_ESTADO"] = $row["META_ESTADO"];
                }
                echo json_encode($output);
            }
            break;

        /* TODO: Cambiar Estado a 0 del Registro */
        case "eliminar";
            $meta->delete_meta($_POST["meta_id"]);
            break;

        /* TODO: % de avance de cada meta activa, para el grafico de barras del Dashboard Financiero */
        case "grafico":
            $datos=$meta->get_meta_x_emp_id($_POST["emp_id"]);
            $labels=Array(); $avance=Array();
            foreach($datos as $row){
                $objetivo=(float)$row["META_MONTO_OBJETIVO"];
                $actual=(float)$row["META_MONTO_ACTUAL"];
                $labels[] = $row["META_DESCRIP"];
                $avance[] = $objetivo>0 ? round(min(100,($actual/$objetivo)*100),1) : 0;
            }
            echo json_encode(array("labels"=>$labels,"avance"=>$avance));
            break;
    }
?>

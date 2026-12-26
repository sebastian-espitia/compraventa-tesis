<?php
    /* TODO: Llamando Clases */
    require_once("../config/conexion.php");
    requerir_sesion();
    require_once("../models/Diagnostico.php");
    /* TODO: Inicializando clase */
    $diagnostico = new Diagnostico();

    switch($_GET["op"]){
        /* TODO: Guardar y editar, guardar cuando el ID este vacio, y Actualizar cuando se envie el ID */
        case "guardaryeditar":
            if(empty($_POST["diag_id"])){
                $diagnostico->insert_diagnostico(
                    $_POST["emp_id"],
                    $_POST["diag_lleva_registro"],
                    $_POST["diag_usa_cta_banco"],
                    $_POST["diag_separa_finanzas"],
                    $_POST["diag_acceso_credito"],
                    $_POST["diag_conoce_costos"],
                    $_POST["diag_dificultad_ppal"],
                    $_POST["diag_observaciones"],
                    $_POST["diag_nivel_digitalizacion"],
                    $_POST["diag_maneja_inventario"],
                    $_POST["diag_registra_pedidos"],
                    $_POST["diag_herramienta_actual"]);
            }else{
                $diagnostico->update_diagnostico(
                    $_POST["diag_id"],
                    $_POST["diag_lleva_registro"],
                    $_POST["diag_usa_cta_banco"],
                    $_POST["diag_separa_finanzas"],
                    $_POST["diag_acceso_credito"],
                    $_POST["diag_conoce_costos"],
                    $_POST["diag_dificultad_ppal"],
                    $_POST["diag_observaciones"],
                    $_POST["diag_nivel_digitalizacion"],
                    $_POST["diag_maneja_inventario"],
                    $_POST["diag_registra_pedidos"],
                    $_POST["diag_herramienta_actual"]);
            }
            break;

        /* TODO: Listado de registros formato JSON para Datatable JS */
        case "listar":
            $datos=$diagnostico->get_diagnostico_x_emp_id($_POST["emp_id"]);
            $data=Array();
            foreach($datos as $row){
                $sub_array = array();
                $sub_array[] = $row["DIAG_LLEVA_REGISTRO"];
                $sub_array[] = $row["DIAG_USA_CTA_BANCO"];
                $sub_array[] = $row["DIAG_SEPARA_FINANZAS"];
                $sub_array[] = $row["DIAG_ACCESO_CREDITO"];
                $sub_array[] = $row["DIAG_CONOCE_COSTOS"];
                $sub_array[] = $row["DIAG_DIFICULTAD_PPAL"];
                $sub_array[] = $row["DIAG_NIVEL_DIGITALIZACION"];
                $sub_array[] = $row["FECH_CREA"];
                $sub_array[] = '<button type="button" onClick="editar('.$row["DIAG_ID"].')" id="'.$row["DIAG_ID"].'" class="btn btn-warning btn-icon waves-effect waves-light"><i class="ri-edit-2-line"></i></button>';
                $sub_array[] = '<button type="button" onClick="eliminar('.$row["DIAG_ID"].')" id="'.$row["DIAG_ID"].'" class="btn btn-danger btn-icon waves-effect waves-light"><i class="ri-delete-bin-5-line"></i></button>';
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
            $datos=$diagnostico->get_diagnostico_x_diag_id($_POST["diag_id"]);
            if (is_array($datos)==true and count($datos)>0){
                foreach($datos as $row){
                    $output["DIAG_ID"] = $row["DIAG_ID"];
                    $output["EMP_ID"] = $row["EMP_ID"];
                    $output["DIAG_LLEVA_REGISTRO"] = $row["DIAG_LLEVA_REGISTRO"];
                    $output["DIAG_USA_CTA_BANCO"] = $row["DIAG_USA_CTA_BANCO"];
                    $output["DIAG_SEPARA_FINANZAS"] = $row["DIAG_SEPARA_FINANZAS"];
                    $output["DIAG_ACCESO_CREDITO"] = $row["DIAG_ACCESO_CREDITO"];
                    $output["DIAG_CONOCE_COSTOS"] = $row["DIAG_CONOCE_COSTOS"];
                    $output["DIAG_DIFICULTAD_PPAL"] = $row["DIAG_DIFICULTAD_PPAL"];
                    $output["DIAG_OBSERVACIONES"] = $row["DIAG_OBSERVACIONES"];
                    $output["DIAG_NIVEL_DIGITALIZACION"] = $row["DIAG_NIVEL_DIGITALIZACION"];
                    $output["DIAG_MANEJA_INVENTARIO"] = $row["DIAG_MANEJA_INVENTARIO"];
                    $output["DIAG_REGISTRA_PEDIDOS"] = $row["DIAG_REGISTRA_PEDIDOS"];
                    $output["DIAG_HERRAMIENTA_ACTUAL"] = $row["DIAG_HERRAMIENTA_ACTUAL"];
                }
                echo json_encode($output);
            }
            break;

        /* TODO: Cambiar Estado a 0 del Registro */
        case "eliminar";
            $diagnostico->delete_diagnostico($_POST["diag_id"]);
            break;
    }
?>

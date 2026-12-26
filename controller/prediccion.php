<?php
    /* TODO: Llamando Clases */
    require_once("../config/conexion.php");
    requerir_sesion();
    require_once("../models/Prediccion.php");
    /* TODO: Inicializando clase */
    $prediccion = new Prediccion();

    switch($_GET["op"]){
        /* TODO: Generar una nueva corrida de proyeccion (microservicio Python o fallback local) */
        case "generar":
            $resultado = $prediccion->generar_proyeccion(
                $_POST["emp_id"],
                $_POST["suc_id"],
                $_POST["horizonte_meses"],
                $_POST["escenario"]
            );
            echo json_encode($resultado);
            break;

        /* TODO: Listado de registros formato JSON para Datatable JS */
        case "listar":
            $datos=$prediccion->get_prediccion_x_emp_id($_POST["emp_id"]);
            $data=Array();
            foreach($datos as $row){
                $sub_array = array();
                $sub_array[] = $row["PRED_MES_PROYECTADO"];
                $sub_array[] = $row["PRED_ESCENARIO"];
                $sub_array[] = number_format((float)$row["PRED_INGRESO_PROY"],2);
                $sub_array[] = number_format((float)$row["PRED_EGRESO_PROY"],2);
                $sub_array[] = number_format((float)$row["PRED_SALDO_PROY"],2);
                $sub_array[] = $row["PRED_NIVEL_RIESGO"];
                $sub_array[] = $row["PRED_MODELO_USADO"];
                $rmse_ing = $row["PRED_RMSE_INGRESOS"]!==null ? number_format((float)$row["PRED_RMSE_INGRESOS"],2) : "-";
                $rmse_egr = $row["PRED_RMSE_EGRESOS"]!==null ? number_format((float)$row["PRED_RMSE_EGRESOS"],2) : "-";
                $sub_array[] = "Ing: {$rmse_ing} / Egr: {$rmse_egr}";
                $sub_array[] = $row["PRED_FECHA_EJEC"];
                $sub_array[] = '<button type="button" onClick="eliminar('.$row["PRED_ID"].')" id="'.$row["PRED_ID"].'" class="btn btn-danger btn-icon waves-effect waves-light"><i class="ri-delete-bin-5-line"></i></button>';
                $data[] = $sub_array;
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data);
            echo json_encode($results);
            break;

        /* TODO: Ultima corrida por escenario, usada en el Dashboard Financiero */
        case "ultima":
            $datos=$prediccion->get_prediccion_ultima_x_emp_id($_POST["emp_id"]);
            echo json_encode($datos);
            break;

        /* TODO: Punto de quiebre de liquidez por escenario (ultima corrida), usado en el Dashboard */
        case "quiebre":
            echo json_encode($prediccion->get_quiebre_ultima($_POST["emp_id"],$_POST["suc_id"]));
            break;

        /* TODO: Cambiar Estado a 0 del Registro */
        case "eliminar";
            $prediccion->delete_prediccion($_POST["pred_id"]);
            break;
    }
?>

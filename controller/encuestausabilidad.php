<?php
    /* TODO: Llamando Clases */
    require_once("../config/conexion.php");
    requerir_sesion();
    require_once("../models/EncuestaUsabilidad.php");
    /* TODO: Inicializando clase */
    $encuesta = new EncuestaUsabilidad();

    switch($_GET["op"]){
        /* TODO: Registrar una respuesta SUS completa (10 items) */
        case "guardar":
            $respuestas = array();
            for($i=1;$i<=10;$i++){
                $respuestas[$i] = isset($_POST["sus_".$i]) ? $_POST["sus_".$i] : 3;
            }
            $utilidad = array();
            for($i=1;$i<=4;$i++){
                $utilidad[$i] = isset($_POST["util_".$i]) ? (int)$_POST["util_".$i] : null;
            }
            $score = $encuesta->insert_encuesta(
                $_POST["emp_id"],
                $_SESSION["USU_ID"],
                $respuestas,
                $_POST["encu_recomendaria"],
                $_POST["encu_comentarios"],
                $utilidad
            );
            echo json_encode(array(
                "score"=>$score,
                "interpretacion"=>EncuestaUsabilidad::interpretar_sus($score)
            ));
            break;

        /* TODO: Listado de registros formato JSON para Datatable JS */
        case "listar":
            $datos=$encuesta->get_encuesta_x_emp_id($_POST["emp_id"]);
            $data=Array();
            foreach($datos as $row){
                $sub_array = array();
                $sub_array[] = number_format((float)$row["ENCU_SUS_SCORE"],1);
                $sub_array[] = EncuestaUsabilidad::interpretar_sus((float)$row["ENCU_SUS_SCORE"]);
                $sub_array[] = $row["ENCU_RECOMENDARIA"];
                $sub_array[] = $row["FECH_CREA"];
                $sub_array[] = '<button type="button" onClick="eliminar('.$row["ENCU_ID"].')" id="'.$row["ENCU_ID"].'" class="btn btn-danger btn-icon waves-effect waves-light"><i class="ri-delete-bin-5-line"></i></button>';
                $data[] = $sub_array;
            }

            $results = array(
                "sEcho"=>1,
                "iTotalRecords"=>count($data),
                "iTotalDisplayRecords"=>count($data),
                "aaData"=>$data);
            echo json_encode($results);
            break;

        /* TODO: Promedio SUS general, para el informe de validacion del prototipo (objetivo 5) */
        case "resumen":
            $datos=$encuesta->get_encuesta_resumen();
            if(count($datos)>0 && $datos[0]["TOTAL_RESPUESTAS"]>0){
                $datos[0]["INTERPRETACION"] = EncuestaUsabilidad::interpretar_sus((float)$datos[0]["PROM_SUS_SCORE"]);
            }
            echo json_encode($datos);
            break;

        /* TODO: Cambiar Estado a 0 del Registro */
        case "eliminar";
            $encuesta->delete_encuesta($_POST["encu_id"]);
            break;
    }
?>

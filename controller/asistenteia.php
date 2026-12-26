<?php
    /* TODO: Llamando Clases */
    require_once("../config/conexion.php");
    requerir_sesion();
    require_once("../models/AsistenteIA.php");
    /* TODO: Inicializando clase */
    $asistente = new AsistenteIA();

    switch($_GET["op"]){
        /* TODO: Pregunta libre al asistente (explica datos ya calculados, no inventa cifras) */
        case "preguntar":
            $resultado = $asistente->preguntar(
                $_POST["emp_id"],
                $_POST["suc_id"],
                $_SESSION["USU_ID"],
                $_POST["pregunta"]
            );
            echo json_encode($resultado);
            break;

        /* TODO: Historial de conversacion para repoblar el widget al cargar la pagina */
        case "historial":
            $datos = $asistente->get_historial($_POST["emp_id"]);
            echo json_encode($datos);
            break;
    }
?>

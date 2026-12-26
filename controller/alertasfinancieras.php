<?php
    /* TODO: Llamando Clases */
    require_once("../config/conexion.php");
    requerir_sesion();
    require_once("../models/AlertasFinancieras.php");
    /* TODO: Inicializando clase */
    $alertas = new AlertasFinancieras();

    switch($_GET["op"]){
        /* TODO: Genera las alertas/recomendaciones basadas en reglas para el Dashboard */
        case "listar":
            $datos = $alertas->generar($_POST["emp_id"],$_POST["suc_id"]);
            echo json_encode($datos);
            break;
    }
?>

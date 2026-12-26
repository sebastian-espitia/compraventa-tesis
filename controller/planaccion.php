<?php
    /* TODO: Llamando Clases */
    require_once("../config/conexion.php");
    requerir_sesion();
    require_once("../models/PlanAccion.php");
    /* TODO: Inicializando clase */
    $planaccion = new PlanAccion();

    switch($_GET["op"]){
        /* TODO: Genera y descarga el Plan de Accion Financiero en PDF */
        case "generar":
            $planaccion->generar_pdf($_GET["emp_id"],$_GET["suc_id"]);
            break;
    }
?>

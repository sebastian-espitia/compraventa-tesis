<?php
    /* TODO: Llamando Clases */
    require_once("../config/conexion.php");
    requerir_sesion();
    require_once("../models/SaludFinanciera.php");
    /* TODO: Inicializando clase */
    $salud = new SaludFinanciera();

    switch($_GET["op"]){
        /* TODO: Calcula en vivo el indice de salud financiera (unifica Diagnostico, Flujo de Caja, Metas y Prediccion) */
        case "calcular":
            $resultado = $salud->calcular($_POST["emp_id"],$_POST["suc_id"]);
            echo json_encode($resultado);
            break;
    }
?>

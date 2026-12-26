<?php
/* TODO: Inicio de Session */
session_start();

/* Hora de Colombia: evita que date() (UTC por defecto) adelante el dia de noche y desfase la fecha frente a GETDATE() de SQL Server */
date_default_timezone_set("America/Bogota");

class Conectar{
    protected $dbh;

    protected function Conexion(){
        try{
            /* TODO: Cadena de Conexion CORRECTA (SQLEXPRESS) */
            $this->dbh = new PDO(
                "sqlsrv:Server=<SERVIDOR_SQL>;Database=CompraVenta",
                "<USUARIO_SQL>",
                "<CONTRASENA_SQL>",
                array(
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::SQLSRV_ATTR_ENCODING => PDO::SQLSRV_ENCODING_UTF8
                )
            );

            return $this->dbh;

        }catch (PDOException $e){
            /* TODO: En caso de error mostrar mensaje */
            die("❌ Error Conexion BD: " . $e->getMessage());
        }
    }

    /* Normaliza la fecha de una operacion (venta/compra): "Y-m-d" valida y nunca futura; null = usar hoy en la BD */
    protected function fecha_operacion($valor){
        if($valor===null || $valor===""){ return null; }
        $d = DateTime::createFromFormat("Y-m-d",$valor);
        if(!$d || $d->format("Y-m-d")!==$valor){ return null; }
        $hoy = date("Y-m-d");
        return $valor>$hoy ? $hoy : $valor;
    }

    public static function ruta(){
        /* TODO: Ruta de acceso del Proyecto */
        return "http://localhost/PERSONAL_CompraVenta_v5/";
        /* return "https://compraventaandercode.azurewebsites.net/"; */
    }
}

/* Seguridad de controladores ---------------------------------------------------------------- */

/* Exige sesion iniciada. $ops_publicas: operaciones (?op=...) que se usan antes de iniciar sesion. */
function requerir_sesion($ops_publicas = array()){
    $op = isset($_GET["op"]) ? $_GET["op"] : "";
    if(in_array($op,$ops_publicas,true)){ return; }
    if(!isset($_SESSION["USU_ID"])){
        http_response_code(401);
        header("Content-Type: application/json; charset=utf-8");
        echo json_encode(array("error"=>"Sesion no iniciada"));
        exit();
    }
}

/* Exige sesion y que el rol del usuario tenga permiso sobre el modulo $men_identi (igual que las paginas).
   $ops_libres: operaciones que puede usar cualquier usuario con sesion. */
function requerir_permiso($men_identi, $ops_libres = array()){
    requerir_sesion();
    $op = isset($_GET["op"]) ? $_GET["op"] : "";
    if(in_array($op,$ops_libres,true)){ return; }
    require_once(dirname(__FILE__)."/../models/Rol.php");
    $rol = new Rol();
    $datos = $rol->validar_acceso_rol($_SESSION["USU_ID"],$men_identi);
    if(!is_array($datos) || count($datos)==0){
        http_response_code(403);
        header("Content-Type: application/json; charset=utf-8");
        echo json_encode(array("error"=>"Sin permiso"));
        exit();
    }
}

?>

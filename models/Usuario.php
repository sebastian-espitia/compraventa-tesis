<?php
class Usuario extends Conectar{

    /* TODO: Listar Registros */
    public function get_usuario_x_suc_id($suc_id){
        $conectar = parent::Conexion();
        $sql = "EXEC SP_L_USUARIO_01 ?";
        $query = $conectar->prepare($sql);
        $query->bindValue(1, (int)$suc_id, PDO::PARAM_INT);
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    /* TODO: Listar Registro por ID en especifico */
    public function get_usuario_x_usu_id($usu_id){
        $conectar = parent::Conexion();
        $sql = "EXEC SP_L_USUARIO_02 ?";
        $query = $conectar->prepare($sql);
        $query->bindValue(1, (int)$usu_id, PDO::PARAM_INT);
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    /* TODO: Eliminar o cambiar estado a eliminado */
    public function delete_usuario($usu_id){
        $conectar = parent::Conexion();
        $sql = "EXEC SP_D_USUARIO_01 ?";
        $query = $conectar->prepare($sql);
        $query->bindValue(1, (int)$usu_id, PDO::PARAM_INT);
        $query->execute();
    }

    /* TODO: Registro de datos */
    public function insert_usuario($suc_id,$usu_correo,$usu_nom,$usu_ape,$usu_dni,$usu_telf,$usu_pass,$rol_id,$usu_img){
        $conectar = parent::Conexion();

        require_once("Usuario.php");
        $usu = new Usuario();
        $usu_img = '';
        if($_FILES["usu_img"]["name"] != ''){
            $usu_img = $usu->upload_image();
        }

        $sql = "EXEC SP_I_USUARIO_01 ?,?,?,?,?,?,?,?,?";
        $query = $conectar->prepare($sql);
        $query->bindValue(1, (int)$suc_id, PDO::PARAM_INT);
        $query->bindValue(2, $usu_correo);
        $query->bindValue(3, $usu_nom);
        $query->bindValue(4, $usu_ape);
        $query->bindValue(5, $usu_dni);
        $query->bindValue(6, $usu_telf);
        $query->bindValue(7, $this->hash_pass($usu_pass));
        $query->bindValue(8, (int)$rol_id, PDO::PARAM_INT);
        $query->bindValue(9, $usu_img);
        $query->execute();
    }

    /* Contrasenas: se guardan como hash (bcrypt), nunca en texto plano */
    private function hash_pass($plano){
        return password_hash((string)$plano, PASSWORD_DEFAULT);
    }

    /* Verifica una contrasena contra lo almacenado: hash bcrypt, o (solo para cuentas antiguas) texto plano, que se
       convierte a hash en el mismo ingreso. */
    private function verificar_pass($ingresada,$almacenada,$usu_id){
        if($almacenada===null || $almacenada===""){ return false; }
        if(strpos($almacenada,'$2y$')===0){
            return password_verify($ingresada,$almacenada);
        }
        if(hash_equals(rtrim($almacenada),$ingresada)){
            $this->update_usuario_pass($usu_id,$ingresada);
            return true;
        }
        return false;
    }

    /* TODO:Actualizar Datos */
    public function update_usuario($usu_id,$suc_id,$usu_correo,$usu_nom,$usu_ape,$usu_dni,$usu_telf,$usu_pass,$rol_id,$usu_img){
        $conectar = parent::Conexion();

        require_once("Usuario.php");
        $usu = new Usuario();
        $usu_img = '';
        if($_FILES["usu_img"]["name"] != ''){
            $usu_img = $usu->upload_image();
        }else{
            $usu_img = $_POST["hidden_usuario_imagen"];
        }

        /* Contrasena en blanco = conservar la actual; si viene texto, se guarda su hash */
        if(trim((string)$usu_pass)===""){
            $actual = $this->get_usuario_x_usu_id($usu_id);
            $pass_guardar = (is_array($actual) && count($actual)>0) ? $actual[0]["USU_PASS"] : "";
        }else{
            $pass_guardar = $this->hash_pass($usu_pass);
        }

        $sql = "EXEC SP_U_USUARIO_01 ?,?,?,?,?,?,?,?,?,?";
        $query = $conectar->prepare($sql);
        $query->bindValue(1, (int)$usu_id, PDO::PARAM_INT);
        $query->bindValue(2, (int)$suc_id, PDO::PARAM_INT);
        $query->bindValue(3, $usu_correo);
        $query->bindValue(4, $usu_nom);
        $query->bindValue(5, $usu_ape);
        $query->bindValue(6, $usu_dni);
        $query->bindValue(7, $usu_telf);
        $query->bindValue(8, $pass_guardar);
        $query->bindValue(9, (int)$rol_id, PDO::PARAM_INT);
        $query->bindValue(10, $usu_img);
        $query->execute();
    }

    public function update_usuario_pass($usu_id,$usu_pass){
        $conectar = parent::Conexion();
        $sql = "EXEC SP_U_USUARIO_02 ?,?";
        $query = $conectar->prepare($sql);
        $query->bindValue(1, (int)$usu_id, PDO::PARAM_INT);
        $query->bindValue(2, $this->hash_pass($usu_pass));
        $query->execute();
    }

    /* TODO:Acceso al Sistema */
    public function login(){
        $conectar = parent::Conexion();
        if (isset($_POST["enviar"])){

            $sucursal = (int)$_POST["suc_id"];
            $correo   = trim($_POST["usu_correo"]);
            $pass     = trim($_POST["usu_pass"]);

            if ($sucursal === 0 || empty($correo) || empty($pass)){
                exit();
            }else{
                $sql = "EXEC SP_L_USUARIO_05 ?,?";
                $query = $conectar->prepare($sql);
                $query->bindValue(1, $sucursal, PDO::PARAM_INT);
                $query->bindValue(2, $correo, PDO::PARAM_STR);
                $query->execute();

                $resultado = $query->fetch(PDO::FETCH_ASSOC);
                $query->closeCursor();

                if (is_array($resultado) && count($resultado) > 0 && $this->verificar_pass($pass,$resultado["USU_PASS"],$resultado["USU_ID"])){
                    session_regenerate_id(true);
                    $_SESSION["USU_ID"]     = $resultado["USU_ID"];
                    $_SESSION["USU_NOM"]    = $resultado["USU_NOM"];
                    $_SESSION["USU_APE"]    = $resultado["USU_APE"];
                    $_SESSION["USU_CORREO"] = $resultado["USU_CORREO"];
                    $_SESSION["SUC_ID"]     = $resultado["SUC_ID"];
                    $_SESSION["COM_ID"]     = $resultado["COM_ID"];
                    $_SESSION["EMP_ID"]     = $resultado["EMP_ID"];
                    $_SESSION["ROL_ID"]     = $resultado["ROL_ID"];
                    $_SESSION["USU_IMG"]    = $resultado["USU_IMG"];

                    header("Location:".Conectar::ruta()."view/home/");
                    exit();
                }else{
                    usleep(700000); /* frena la fuerza bruta: cada intento fallido tarda */
                    exit();
                }
            }
        }else{
            exit();
        }
    }

    /* TODO: Subir imagen de usuario */
    public function upload_image(){
        if (isset($_FILES["usu_img"])){
            $extension = explode('.', $_FILES['usu_img']['name']);
            $new_name = rand() . '.' . $extension[1];
            $destination = '../assets/usuario/' . $new_name;
            move_uploaded_file($_FILES['usu_img']['tmp_name'], $destination);
            return $new_name;
        }
    }
}
?>

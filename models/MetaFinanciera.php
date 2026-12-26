<?php
    class MetaFinanciera extends Conectar{
        /* TODO: Listar Registros */
        public function get_meta_x_emp_id($emp_id){
            $conectar=parent::Conexion();
            $sql="SP_L_METAFINANCIERA_01 ?";
            $query=$conectar->prepare($sql);
            $query->bindValue(1,$emp_id);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        }

        /* TODO: Listar Registro por ID en especifico */
        public function get_meta_x_meta_id($meta_id){
            $conectar=parent::Conexion();
            $sql="SP_L_METAFINANCIERA_02 ?";
            $query=$conectar->prepare($sql);
            $query->bindValue(1,$meta_id);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        }

        /* TODO: Eliminar o cambiar estado a eliminado */
        public function delete_meta($meta_id){
            $conectar=parent::Conexion();
            $sql="SP_D_METAFINANCIERA_01 ?";
            $query=$conectar->prepare($sql);
            $query->bindValue(1,$meta_id);
            $query->execute();
        }

        /* TODO: Registro de datos */
        public function insert_meta($emp_id,$meta_tipo,$meta_descrip,$meta_monto_objetivo,$meta_monto_actual,$meta_fecha_inicio,$meta_fecha_limite){
            $conectar=parent::Conexion();
            $sql="SP_I_METAFINANCIERA_01 ?,?,?,?,?,?,?";
            $query=$conectar->prepare($sql);
            $query->bindValue(1,$emp_id);
            $query->bindValue(2,$meta_tipo);
            $query->bindValue(3,$meta_descrip);
            $query->bindValue(4,$meta_monto_objetivo);
            $query->bindValue(5,$meta_monto_actual);
            $query->bindValue(6,$meta_fecha_inicio);
            $query->bindValue(7,$meta_fecha_limite);
            $query->execute();
        }

        /* TODO:Actualizar Datos */
        public function update_meta($meta_id,$meta_tipo,$meta_descrip,$meta_monto_objetivo,$meta_monto_actual,$meta_fecha_inicio,$meta_fecha_limite,$meta_estado){
            $conectar=parent::Conexion();
            $sql="SP_U_METAFINANCIERA_01 ?,?,?,?,?,?,?,?";
            $query=$conectar->prepare($sql);
            $query->bindValue(1,$meta_id);
            $query->bindValue(2,$meta_tipo);
            $query->bindValue(3,$meta_descrip);
            $query->bindValue(4,$meta_monto_objetivo);
            $query->bindValue(5,$meta_monto_actual);
            $query->bindValue(6,$meta_fecha_inicio);
            $query->bindValue(7,$meta_fecha_limite);
            $query->bindValue(8,$meta_estado);
            $query->execute();
        }
    }
?>

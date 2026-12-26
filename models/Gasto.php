<?php
    class Gasto extends Conectar{
        /* TODO: Listar Registros */
        public function get_gasto_x_suc_id($suc_id){
            $conectar=parent::Conexion();
            $sql="SP_L_GASTO_01 ?";
            $query=$conectar->prepare($sql);
            $query->bindValue(1,$suc_id);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        }

        /* TODO: Listar Registro por ID en especifico */
        public function get_gasto_x_gast_id($gast_id){
            $conectar=parent::Conexion();
            $sql="SP_L_GASTO_02 ?";
            $query=$conectar->prepare($sql);
            $query->bindValue(1,$gast_id);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        }

        /* TODO: Total de gastos agrupado por categoria, para el grafico de barras del Dashboard */
        public function get_gasto_resumen_categoria($suc_id){
            $conectar=parent::Conexion();
            $sql="SP_L_GASTO_03 ?";
            $query=$conectar->prepare($sql);
            $query->bindValue(1,$suc_id);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        }

        /* TODO: Eliminar o cambiar estado a eliminado */
        public function delete_gasto($gast_id){
            $conectar=parent::Conexion();
            $sql="SP_D_GASTO_01 ?";
            $query=$conectar->prepare($sql);
            $query->bindValue(1,$gast_id);
            $query->execute();
        }

        /* TODO: Registro de datos */
        public function insert_gasto($suc_id,$gast_tipo,$gast_categoria,$gast_descrip,$gast_monto,$mon_id,$gast_fecha,$usu_id){
            $conectar=parent::Conexion();
            $sql="SP_I_GASTO_01 ?,?,?,?,?,?,?,?";
            $query=$conectar->prepare($sql);
            $query->bindValue(1,$suc_id);
            $query->bindValue(2,$gast_tipo);
            $query->bindValue(3,$gast_categoria);
            $query->bindValue(4,$gast_descrip);
            $query->bindValue(5,$gast_monto);
            $query->bindValue(6,$mon_id);
            $query->bindValue(7,$gast_fecha);
            $query->bindValue(8,$usu_id);
            $query->execute();
        }

        /* TODO:Actualizar Datos */
        public function update_gasto($gast_id,$gast_tipo,$gast_categoria,$gast_descrip,$gast_monto,$mon_id,$gast_fecha){
            $conectar=parent::Conexion();
            $sql="SP_U_GASTO_01 ?,?,?,?,?,?,?";
            $query=$conectar->prepare($sql);
            $query->bindValue(1,$gast_id);
            $query->bindValue(2,$gast_tipo);
            $query->bindValue(3,$gast_categoria);
            $query->bindValue(4,$gast_descrip);
            $query->bindValue(5,$gast_monto);
            $query->bindValue(6,$mon_id);
            $query->bindValue(7,$gast_fecha);
            $query->execute();
        }
    }
?>

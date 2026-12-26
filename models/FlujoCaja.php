<?php
    class FlujoCaja extends Conectar{
        /* TODO: Listar Registros */
        public function get_flujocaja_x_suc_id($suc_id){
            $conectar=parent::Conexion();
            $sql="SP_L_FLUJOCAJA_01 ?";
            $query=$conectar->prepare($sql);
            $query->bindValue(1,$suc_id);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        }

        /* TODO: Listar Registro por ID en especifico */
        public function get_flujocaja_x_fluj_id($fluj_id){
            $conectar=parent::Conexion();
            $sql="SP_L_FLUJOCAJA_02 ?";
            $query=$conectar->prepare($sql);
            $query->bindValue(1,$fluj_id);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        }

        /* TODO: Eliminar o cambiar estado a eliminado */
        public function delete_flujocaja($fluj_id){
            $conectar=parent::Conexion();
            $sql="SP_D_FLUJOCAJA_01 ?";
            $query=$conectar->prepare($sql);
            $query->bindValue(1,$fluj_id);
            $query->execute();
        }

        /* TODO: Recalcula el flujo de caja de un periodo (mes/anio) a partir de ventas, compras y gastos */
        public function calcular_flujocaja($suc_id,$fluj_anio,$fluj_mes){
            $conectar=parent::Conexion();
            $sql="SP_I_FLUJOCAJA_CALCULAR_01 ?,?,?";
            $query=$conectar->prepare($sql);
            $query->bindValue(1,$suc_id);
            $query->bindValue(2,$fluj_anio);
            $query->bindValue(3,$fluj_mes);
            $query->execute();
        }
    }
?>

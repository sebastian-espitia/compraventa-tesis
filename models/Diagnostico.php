<?php
    class Diagnostico extends Conectar{
        /* TODO: Listar Registros */
        public function get_diagnostico_x_emp_id($emp_id){
            $conectar=parent::Conexion();
            $sql="SP_L_DIAGNOSTICO_01 ?";
            $query=$conectar->prepare($sql);
            $query->bindValue(1,$emp_id);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        }

        /* TODO: Listar Registro por ID en especifico */
        public function get_diagnostico_x_diag_id($diag_id){
            $conectar=parent::Conexion();
            $sql="SP_L_DIAGNOSTICO_02 ?";
            $query=$conectar->prepare($sql);
            $query->bindValue(1,$diag_id);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        }

        /* TODO: Eliminar o cambiar estado a eliminado */
        public function delete_diagnostico($diag_id){
            $conectar=parent::Conexion();
            $sql="SP_D_DIAGNOSTICO_01 ?";
            $query=$conectar->prepare($sql);
            $query->bindValue(1,$diag_id);
            $query->execute();
        }

        /* TODO: Registro de datos (incluye caracterizacion de digitalizacion, objetivo 1 del proyecto) */
        public function insert_diagnostico($emp_id,$diag_lleva_registro,$diag_usa_cta_banco,$diag_separa_finanzas,$diag_acceso_credito,$diag_conoce_costos,$diag_dificultad_ppal,$diag_observaciones,$diag_nivel_digitalizacion,$diag_maneja_inventario,$diag_registra_pedidos,$diag_herramienta_actual){
            $conectar=parent::Conexion();
            $sql="SP_I_DIAGNOSTICO_01 ?,?,?,?,?,?,?,?,?,?,?,?";
            $query=$conectar->prepare($sql);
            $query->bindValue(1,$emp_id);
            $query->bindValue(2,$diag_lleva_registro);
            $query->bindValue(3,$diag_usa_cta_banco);
            $query->bindValue(4,$diag_separa_finanzas);
            $query->bindValue(5,$diag_acceso_credito);
            $query->bindValue(6,$diag_conoce_costos);
            $query->bindValue(7,$diag_dificultad_ppal);
            $query->bindValue(8,$diag_observaciones);
            $query->bindValue(9,$diag_nivel_digitalizacion);
            $query->bindValue(10,$diag_maneja_inventario);
            $query->bindValue(11,$diag_registra_pedidos);
            $query->bindValue(12,$diag_herramienta_actual);
            $query->execute();
        }

        /* TODO:Actualizar Datos */
        public function update_diagnostico($diag_id,$diag_lleva_registro,$diag_usa_cta_banco,$diag_separa_finanzas,$diag_acceso_credito,$diag_conoce_costos,$diag_dificultad_ppal,$diag_observaciones,$diag_nivel_digitalizacion,$diag_maneja_inventario,$diag_registra_pedidos,$diag_herramienta_actual){
            $conectar=parent::Conexion();
            $sql="SP_U_DIAGNOSTICO_01 ?,?,?,?,?,?,?,?,?,?,?,?";
            $query=$conectar->prepare($sql);
            $query->bindValue(1,$diag_id);
            $query->bindValue(2,$diag_lleva_registro);
            $query->bindValue(3,$diag_usa_cta_banco);
            $query->bindValue(4,$diag_separa_finanzas);
            $query->bindValue(5,$diag_acceso_credito);
            $query->bindValue(6,$diag_conoce_costos);
            $query->bindValue(7,$diag_dificultad_ppal);
            $query->bindValue(8,$diag_observaciones);
            $query->bindValue(9,$diag_nivel_digitalizacion);
            $query->bindValue(10,$diag_maneja_inventario);
            $query->bindValue(11,$diag_registra_pedidos);
            $query->bindValue(12,$diag_herramienta_actual);
            $query->execute();
        }
    }
?>

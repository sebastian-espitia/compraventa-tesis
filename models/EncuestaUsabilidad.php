<?php
    /*
     * Encuesta de usabilidad basada en la System Usability Scale (SUS),
     * Brooke (1996) - el instrumento que el proyecto de grado especifica
     * (seccion 4.5 y 6.3) para evaluar usabilidad con las participantes.
     *
     * Son 10 items en escala Likert de 1 (Totalmente en desacuerdo) a 5
     * (Totalmente de acuerdo), alternando afirmaciones positivas (impares)
     * y negativas (pares). El puntaje SUS (0-100) se calcula asi:
     *   - items impares (1,3,5,7,9): puntaje = respuesta - 1
     *   - items pares   (2,4,6,8,10): puntaje = 5 - respuesta
     *   - SUS = suma_de_los_10_puntajes * 2.5
     */
    class EncuestaUsabilidad extends Conectar{

        /* Items propios de utilidad percibida (Anexo F). NO entran en el puntaje SUS. */
        const ITEMS_UTILIDAD = array(
            1=>"Lo que la herramienta me muestra me ayuda a decidir sobre mi negocio.",
            2=>"Entiendo de donde salen los numeros que la herramienta me presenta.",
            3=>"Ver tres escenarios me resulta mas util que ver una sola cifra.",
            4=>"Confiaria en esta informacion para tomar una decision de compra o de pago."
        );

        const ITEMS_SUS = array(
            1=>"Creo que me gustaría usar este sistema con frecuencia.",
            2=>"Encontré el sistema innecesariamente complejo.",
            3=>"Pensé que el sistema era fácil de usar.",
            4=>"Creo que necesitaría el apoyo de una persona con conocimientos técnicos para poder utilizar este sistema.",
            5=>"Encontré que las diferentes funciones de este sistema estaban bien integradas.",
            6=>"Pensé que había demasiada inconsistencia en este sistema.",
            7=>"Me imagino que la mayoría de las personas aprenderían a usar este sistema muy rápidamente.",
            8=>"Encontré el sistema muy engorroso / incómodo de usar.",
            9=>"Me sentí muy segura usando el sistema.",
            10=>"Necesité aprender muchas cosas antes de poder manejar el sistema."
        );

        /* TODO: Calcula el puntaje SUS (0-100) a partir de las 10 respuestas (1-5) */
        public static function calcular_sus($respuestas){
            $suma = 0;
            for($i=1;$i<=10;$i++){
                $r = isset($respuestas[$i]) ? (int)$respuestas[$i] : 3;
                $suma += ($i % 2 !== 0) ? ($r-1) : (5-$r);
            }
            return round($suma * 2.5, 2);
        }

        /* TODO: Interpretacion cualitativa estandar del puntaje SUS (Bangor et al.) */
        public static function interpretar_sus($score){
            if($score >= 80.3) return "Excelente";
            if($score >= 68) return "Bueno";
            if($score >= 51) return "Aceptable";
            return "Deficiente";
        }

        /* TODO: Listar Registros */
        public function get_encuesta_x_emp_id($emp_id){
            $conectar=parent::Conexion();
            $sql="SP_L_ENCUESTA_01 ?";
            $query=$conectar->prepare($sql);
            $query->bindValue(1,$emp_id);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        }

        /* TODO: Listar Registro por ID en especifico */
        public function get_encuesta_x_encu_id($encu_id){
            $conectar=parent::Conexion();
            $sql="SP_L_ENCUESTA_02 ?";
            $query=$conectar->prepare($sql);
            $query->bindValue(1,$encu_id);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        }

        /* TODO: Promedio de SUS y distribucion, para el informe de validacion (objetivo 5) */
        public function get_encuesta_resumen(){
            $conectar=parent::Conexion();
            $sql="SP_L_ENCUESTA_03";
            $query=$conectar->prepare($sql);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        }

        /* TODO: Eliminar o cambiar estado a eliminado */
        public function delete_encuesta($encu_id){
            $conectar=parent::Conexion();
            $sql="SP_D_ENCUESTA_01 ?";
            $query=$conectar->prepare($sql);
            $query->bindValue(1,$encu_id);
            $query->execute();
        }

        /* TODO: Registro de una respuesta SUS completa (10 items + score calculado).
           Orden de parametros del SP: emp_id, usu_id, sus_01..sus_10, sus_score, recomendaria, comentarios */
        public function insert_encuesta($emp_id,$usu_id,$respuestas,$recomendaria,$comentarios,$utilidad=array()){
            $score = self::calcular_sus($respuestas);
            $conectar=parent::Conexion();
            $sql="SP_I_ENCUESTA_01 ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?";
            $query=$conectar->prepare($sql);
            $query->bindValue(1,$emp_id);
            $query->bindValue(2,$usu_id);
            for($i=1;$i<=10;$i++){
                $query->bindValue(2+$i,isset($respuestas[$i]) ? (int)$respuestas[$i] : null);
            }
            $query->bindValue(13,$score);
            $query->bindValue(14,$recomendaria);
            $query->bindValue(15,$comentarios);
            for($i=1;$i<=4;$i++){
                $v = isset($utilidad[$i]) ? (int)$utilidad[$i] : null;
                if($v!==null && ($v<1 || $v>5)){ $v = null; }
                $query->bindValue(15+$i,$v,$v===null ? PDO::PARAM_NULL : PDO::PARAM_INT);
            }
            $query->execute();
            return $score;
        }
    }
?>

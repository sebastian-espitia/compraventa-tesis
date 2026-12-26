<?php
    require_once("../../config/conexion.php");
    require_once("../../models/Rol.php");
    require_once("../../models/EncuestaUsabilidad.php");
    $rol = new Rol();
    $datos = $rol->validar_acceso_rol($_SESSION["USU_ID"],"mntencuesta");
    if(isset($_SESSION["USU_ID"])){
        if(is_array($datos) and count($datos)>0){
?>


<!doctype html>
<html lang="es" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none">
<head>
    <title>Tesis Mariana & Sebastián | Encuesta SUS</title>
    <?php require_once("../html/head.php"); ?>
</head>

<body>

    <div id="layout-wrapper">

        <?php require_once("../html/header.php"); ?>

        <?php require_once("../html/menu.php"); ?>

        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                <h4 class="mb-sm-0">Encuesta de Usabilidad (SUS)</h4>

                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Finanzas</a></li>
                                        <li class="breadcrumb-item active">Encuesta SUS</li>
                                    </ol>
                                </div>

                            </div>
                        </div>

                        <div class="col-lg-7">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">System Usability Scale</h4>
                                    <p class="text-muted mb-0 small">10 afirmaciones, escala Brooke (1996). Responde con la primera impresion, no hay respuestas correctas o incorrectas.</p>
                                </div>
                                <div class="card-body">
                                    <form id="encuesta_form">
                                        <?php foreach(EncuestaUsabilidad::ITEMS_SUS as $num=>$texto){ ?>
                                        <div class="mb-3 pb-2 border-bottom">
                                            <label class="form-label"><?php echo $num; ?>. <?php echo $texto; ?></label>
                                            <div class="d-flex gap-3 flex-wrap">
                                                <?php for($v=1;$v<=5;$v++){ ?>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="sus_<?php echo $num; ?>" id="sus_<?php echo $num; ?>_<?php echo $v; ?>" value="<?php echo $v; ?>" <?php echo $v==3?'checked':''; ?> required>
                                                    <label class="form-check-label" for="sus_<?php echo $num; ?>_<?php echo $v; ?>"><?php echo $v; ?></label>
                                                </div>
                                                <?php } ?>
                                            </div>
                                            <div class="d-flex justify-content-between small text-muted">
                                                <span>Totalmente en desacuerdo</span>
                                                <span>Totalmente de acuerdo</span>
                                            </div>
                                        </div>
                                        <?php } ?>

                                        <div class="mt-4 mb-2">
                                            <h5 class="mb-0">Utilidad percibida</h5>
                                            <p class="text-muted small mb-2">Cuatro afirmaciones adicionales, en la misma escala. No forman parte del puntaje SUS.</p>
                                        </div>
                                        <?php foreach(EncuestaUsabilidad::ITEMS_UTILIDAD as $num=>$texto){ ?>
                                        <div class="mb-3 pb-2 border-bottom">
                                            <label class="form-label">U<?php echo $num; ?>. <?php echo $texto; ?></label>
                                            <div class="d-flex gap-3 flex-wrap">
                                                <?php for($v=1;$v<=5;$v++){ ?>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="util_<?php echo $num; ?>" id="util_<?php echo $num; ?>_<?php echo $v; ?>" value="<?php echo $v; ?>" <?php echo $v==3?'checked':''; ?> required>
                                                    <label class="form-check-label" for="util_<?php echo $num; ?>_<?php echo $v; ?>"><?php echo $v; ?></label>
                                                </div>
                                                <?php } ?>
                                            </div>
                                            <div class="d-flex justify-content-between small text-muted">
                                                <span>Totalmente en desacuerdo</span>
                                                <span>Totalmente de acuerdo</span>
                                            </div>
                                        </div>
                                        <?php } ?>

                                        <div class="row gy-2 mt-1">
                                            <div class="col-md-12">
                                                <label class="form-label">¿Recomendaría el sistema a otra emprendedora?</label>
                                                <select class="form-control" id="encu_recomendaria" name="encu_recomendaria" required>
                                                    <option value="Si">Si</option>
                                                    <option value="No">No</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row gy-2 mt-1">
                                            <div class="col-md-12">
                                                <label class="form-label">Comentarios (opcional)</label>
                                                <textarea class="form-control" id="encu_comentarios" name="encu_comentarios" rows="3"></textarea>
                                            </div>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col-md-12">
                                                <button type="submit" class="btn btn-primary waves-effect waves-light">Enviar Respuesta</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-5">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Puntaje SUS General</h4>
                                </div>
                                <div class="card-body" id="resumen_wrapper">
                                    Cargando...
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Cómo se interpreta</h4>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted small mb-3">El SUS va de 0 a 100 (no es un porcentaje literal, es un puntaje compuesto estandarizado).</p>
                                    <div class="tms-sus-escala">
                                        <div class="tms-sus-rango tms-badge-saludable"><span>≥ 80.3</span><b>Excelente</b></div>
                                        <div class="tms-sus-rango tms-badge-bueno"><span>68 – 80.3</span><b>Bueno</b></div>
                                        <div class="tms-sus-rango tms-badge-alerta"><span>51 – 68</span><b>Aceptable</b></div>
                                        <div class="tms-sus-rango tms-badge-critico"><span>&lt; 51</span><b>Deficiente</b></div>
                                    </div>
                                    <p class="text-muted mt-3 mb-0" style="font-size:10.5px;">Referencia: Brooke, J. (1996). <i>SUS: A quick and dirty usability scale.</i></p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Respuestas de este Emprendimiento</h4>
                                </div>
                                <div class="card-body">
                                    <table id="table_data" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>Puntaje SUS</th>
                                                <th>Interpretacion</th>
                                                <th>Recomendaria</th>
                                                <th>Fecha</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <?php require_once("../html/footer.php"); ?>
        </div>

    </div>

    <?php require_once("../html/js.php"); ?>
    <script type="text/javascript" src="mntencuesta.js"></script>
    <?php require_once("../html/chatia.php"); ?>
</body>

</html>
<?php
        }else{
            header("Location:".Conectar::ruta()."view/404/");
        }
    }else{
        header("Location:".Conectar::ruta()."view/404/");
    }
?>

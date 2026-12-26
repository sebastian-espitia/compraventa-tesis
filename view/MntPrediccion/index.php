<?php
    require_once("../../config/conexion.php");
    require_once("../../models/Rol.php");
    $rol = new Rol();
    $datos = $rol->validar_acceso_rol($_SESSION["USU_ID"],"mntprediccion");
    if(isset($_SESSION["USU_ID"])){
        if(is_array($datos) and count($datos)>0){
?>


<!doctype html>
<html lang="es" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none">
<head>
    <title>Tesis Mariana & Sebastián | Proyecciones</title>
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
                                <h4 class="mb-sm-0">Proyecciones Financieras</h4>

                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Finanzas</a></li>
                                        <li class="breadcrumb-item active">Proyecciones</li>
                                    </ol>
                                </div>

                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Generar Nueva Proyeccion</h4>
                                </div>
                                <div class="card-body">
                                    <form id="generar_form" class="row gy-2 align-items-end">
                                        <div class="col-md-3">
                                            <label class="form-label">Horizonte</label>
                                            <select id="horizonte_meses" class="form-control">
                                                <option value="3" selected>3 meses</option>
                                                <option value="4">4 meses</option>
                                                <option value="5">5 meses</option>
                                                <option value="6">6 meses</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Escenario</label>
                                            <select id="escenario" class="form-control">
                                                <option value="Conservador">Conservador</option>
                                                <option value="Esperado" selected>Esperado</option>
                                                <option value="Favorable">Favorable</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <button type="submit" class="btn btn-primary waves-effect waves-light"><i class="ri-line-chart-line align-middle me-1"></i> Generar Proyeccion</button>
                                        </div>
                                        <div class="col-md-3">
                                            <span id="modelo_usado_badge" class="badge bg-secondary" style="display:none;"></span>
                                        </div>
                                    </form>
                                    <div class="tms-info-box mt-3">
                                        <div class="tms-info-icon"><i class="ri-lightbulb-flash-line"></i></div>
                                        <div>
                                            <div class="fw-semibold mb-1">¿Cómo elige el modelo?</div>
                                            <div class="d-flex flex-wrap gap-1 mb-2">
                                                <span class="badge tms-badge-modelo">Pronóstico ingenuo</span>
                                                <span class="badge tms-badge-modelo">Promedio móvil</span>
                                                <span class="badge tms-badge-modelo">Suavizamiento exponencial</span>
                                                <span class="badge tms-badge-modelo">Regresión lineal</span>
                                            </div>
                                            <p class="mb-0 small text-muted">
                                                Se comparan los 4 con <b>validación temporal</b> (entrena con los meses más antiguos, valida con los más recientes)
                                                y se usa el de menor error (RMSE). Si más adelante se conecta un microservicio externo de Machine Learning, ese se intenta primero como capa avanzada opcional.
                                            </p>
                                        </div>
                                    </div>
                                    <div id="detalle_modelos_wrapper" class="mt-2"></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Proyeccion Ingresos / Egresos / Saldo</h4>
                                </div>
                                <div class="card-body">
                                    <div class="tms-chart-box"><canvas id="grafprediccion" class="chartjs-chart" data-colors='["--vz-success-rgb, 0.8", "--vz-danger-rgb, 0.8", "--vz-primary-rgb, 0.9"]'></canvas></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Historial de Proyecciones Generadas</h4>
                                </div>
                                <div class="card-body">
                                    <table id="table_data" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>Mes Proyectado</th>
                                                <th>Escenario</th>
                                                <th>Ingreso Proy.</th>
                                                <th>Egreso Proy.</th>
                                                <th>Saldo Proy.</th>
                                                <th>Riesgo</th>
                                                <th>Modelo</th>
                                                <th>RMSE</th>
                                                <th>Fecha Ejecucion</th>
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

    <!-- Chart JS -->
    <script src="../../assets/libs/chart.js/chart.min.js"></script>
    <script src="../../assets/js/pages/chartjs.init.js"></script>

    <script type="text/javascript" src="mntprediccion.js"></script>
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

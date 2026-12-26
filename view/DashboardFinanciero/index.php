<?php
    require_once("../../config/conexion.php");
    require_once("../../models/Rol.php");
    $rol = new Rol();
    $datos = $rol->validar_acceso_rol($_SESSION["USU_ID"],"dashboardfinanciero");
    if(isset($_SESSION["USU_ID"])){
        if(is_array($datos) and count($datos)>0){
?>


<!doctype html>
<html lang="es" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none">
<head>
    <title>Tesis Mariana & Sebastián | Dashboard Financiero</title>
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
                                <h4 class="mb-sm-0">Dashboard Financiero</h4>

                                <div class="page-title-right d-flex align-items-center gap-2">
                                    <a href="../../controller/planaccion.php?op=generar&emp_id=<?php echo $_SESSION["EMP_ID"]; ?>&suc_id=<?php echo $_SESSION["SUC_ID"]; ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                                        <i class="ri-file-pdf-2-line align-middle me-1"></i> Descargar Plan de Acción (PDF)
                                    </a>
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Finanzas</a></li>
                                        <li class="breadcrumb-item active">Dashboard</li>
                                    </ol>
                                </div>

                            </div>
                        </div>

                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Alertas y Recomendaciones</h4>
                                </div>
                                <div class="card-body" id="alertas_wrapper">Cargando...</div>
                            </div>
                        </div>

                        <div class="col-xl-4">
                            <div class="card h-100">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Índice de Salud Financiera</h4>
                                </div>
                                <div class="card-body d-flex flex-column align-items-center justify-content-center">
                                    <div class="tms-salud-gauge">
                                        <canvas id="grafsaludfinanciera"></canvas>
                                        <div class="tms-salud-valor">
                                            <span class="num" id="salud_valor_num">-</span>
                                            <span class="lbl">de 100</span>
                                        </div>
                                    </div>
                                    <span id="salud_banda_badge" class="badge mt-2 fs-13">-</span>
                                    <div id="salud_detalle_wrapper" class="w-100 mt-3 small"></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-8">
                            <div class="row">
                                <div class="col-xl-6 col-md-6">
                                    <div class="card card-animate">
                                        <div class="card-body">
                                            <p class="text-uppercase fw-medium text-muted mb-0">Saldo Acumulado</p>
                                            <h4 class="mt-3 mb-0" id="kpi_saldo_acum">-</h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-md-6">
                                    <div class="card card-animate">
                                        <div class="card-body">
                                            <p class="text-uppercase fw-medium text-muted mb-0">Riesgo Proyectado (Esperado)</p>
                                            <h4 class="mt-3 mb-0" id="kpi_riesgo">-</h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-md-6">
                                    <div class="card card-animate">
                                        <div class="card-body">
                                            <p class="text-uppercase fw-medium text-muted mb-0">Ingresos Último Mes</p>
                                            <h4 class="mt-3 mb-0" id="kpi_ingresos">-</h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-md-6">
                                    <div class="card card-animate">
                                        <div class="card-body">
                                            <p class="text-uppercase fw-medium text-muted mb-0">Egresos Último Mes</p>
                                            <h4 class="mt-3 mb-0" id="kpi_egresos">-</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-8">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Flujo de Caja Histórico</h4>
                                </div>
                                <div class="card-body">
                                    <div class="tms-chart-box"><canvas id="grafflujohist" class="chartjs-chart" data-colors='["--vz-success-rgb, 0.8", "--vz-danger-rgb, 0.8", "--vz-primary-rgb, 0.9"]'></canvas></div>
                                    <p class="text-muted mt-2 mb-0">Ve a <a href="../MntFlujoCaja/">Flujo de Caja</a> para calcular un nuevo periodo.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Proyección por Escenario</h4>
                                </div>
                                <div class="card-body">
                                    <div id="proyeccion_wrapper">Cargando...</div>
                                    <p class="text-muted mt-2 mb-0">Ve a <a href="../MntPrediccion/">Proyecciones</a> para generar una nueva corrida.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-5">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Gastos por Categoría</h4>
                                </div>
                                <div class="card-body">
                                    <div class="tms-chart-box"><canvas id="grafgastocategoria"></canvas></div>
                                    <p class="text-muted mt-2 mb-0" id="gastocategoria_vacio" style="display:none;">Aún no hay gastos registrados. Ve a <a href="../MntGasto/">Gastos</a> para agregar el primero.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-7">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title mb-0">Metas: Avance hacia el Objetivo</h4>
                                </div>
                                <div class="card-body">
                                    <div class="tms-chart-box"><canvas id="grafmetas"></canvas></div>
                                    <p class="text-muted mt-2 mb-0" id="metas_vacio" style="display:none;">Aún no hay metas registradas. Ve a <a href="../MntMetaFinanciera/">Metas Financieras</a> para crear la primera.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <h5 class="mb-3 mt-2">Módulo de Finanzas</h5>
                        </div>

                        <div class="col-xl-4 col-md-6">
                            <a href="../MntDiagnostico/" class="tms-hub-card card">
                                <div class="tms-hub-icon"><i class="ri-clipboard-line"></i></div>
                                <div class="tms-hub-title">Diagnóstico Financiero</div>
                                <div class="tms-hub-desc">Caracteriza las prácticas financieras y el nivel de digitalización del negocio.</div>
                            </a>
                        </div>
                        <div class="col-xl-4 col-md-6">
                            <a href="../MntGasto/" class="tms-hub-card card">
                                <div class="tms-hub-icon"><i class="ri-wallet-3-line"></i></div>
                                <div class="tms-hub-title">Gastos</div>
                                <div class="tms-hub-desc">Registra gastos fijos y variables (telas, insumos, arriendo, transporte...).</div>
                            </a>
                        </div>
                        <div class="col-xl-4 col-md-6">
                            <a href="../MntFlujoCaja/" class="tms-hub-card card">
                                <div class="tms-hub-icon"><i class="ri-exchange-dollar-line"></i></div>
                                <div class="tms-hub-title">Flujo de Caja</div>
                                <div class="tms-hub-desc">Calcula ingresos, egresos y saldo acumulado por periodo mensual.</div>
                            </a>
                        </div>
                        <div class="col-xl-4 col-md-6">
                            <a href="../MntMetaFinanciera/" class="tms-hub-card card">
                                <div class="tms-hub-icon"><i class="ri-flag-line"></i></div>
                                <div class="tms-hub-title">Metas Financieras</div>
                                <div class="tms-hub-desc">Define y sigue metas de ahorro o capital de trabajo.</div>
                            </a>
                        </div>
                        <div class="col-xl-4 col-md-6">
                            <a href="../MntPrediccion/" class="tms-hub-card card">
                                <div class="tms-hub-icon"><i class="ri-line-chart-line"></i></div>
                                <div class="tms-hub-title">Proyecciones</div>
                                <div class="tms-hub-desc">Genera pronósticos con validación temporal y escenarios Conservador/Esperado/Favorable.</div>
                            </a>
                        </div>
                        <div class="col-xl-4 col-md-6">
                            <a href="../MntEncuesta/" class="tms-hub-card card">
                                <div class="tms-hub-icon"><i class="ri-survey-line"></i></div>
                                <div class="tms-hub-title">Encuesta SUS</div>
                                <div class="tms-hub-desc">Evalúa la usabilidad del sistema con la escala estándar SUS.</div>
                            </a>
                        </div>

                    </div>
                </div>
            </div>

            <?php require_once("../html/footer.php"); ?>
        </div>

    </div>

    <?php require_once("../html/js.php"); ?>

    <!-- Chart JS (esta pagina la usa para el indice de salud, flujo de caja, gastos y metas) -->
    <script src="../../assets/libs/chart.js/chart.min.js"></script>
    <script src="../../assets/js/pages/chartjs.init.js"></script>

    <script type="text/javascript" src="dashboardfinanciero.js"></script>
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

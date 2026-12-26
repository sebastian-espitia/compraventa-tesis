<div id="modalmantenimiento" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="lbltitulo"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> </button>
            </div>
            <form method="post" id="mantenimiento_form">
                <div class="modal-body">
                    <input type="hidden" name="diag_id" id="diag_id"/>

                    <div class="row gy-2">
                        <div class="col-md-6">
                            <div>
                                <label class="form-label">Lleva registro de ingresos/gastos</label>
                                <select class="form-control" id="diag_lleva_registro" name="diag_lleva_registro" required>
                                    <option value="Si">Si</option>
                                    <option value="No">No</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div>
                                <label class="form-label">Usa cuenta bancaria del negocio</label>
                                <select class="form-control" id="diag_usa_cta_banco" name="diag_usa_cta_banco" required>
                                    <option value="Si">Si</option>
                                    <option value="No">No</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row gy-2">
                        <div class="col-md-6">
                            <div>
                                <label class="form-label">Separa finanzas personales del negocio</label>
                                <select class="form-control" id="diag_separa_finanzas" name="diag_separa_finanzas" required>
                                    <option value="Si">Si</option>
                                    <option value="No">No</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div>
                                <label class="form-label">Ha accedido a credito formal</label>
                                <select class="form-control" id="diag_acceso_credito" name="diag_acceso_credito" required>
                                    <option value="Si">Si</option>
                                    <option value="No">No</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row gy-2">
                        <div class="col-md-12">
                            <div>
                                <label class="form-label">Conoce sus costos fijos y variables</label>
                                <select class="form-control" id="diag_conoce_costos" name="diag_conoce_costos" required>
                                    <option value="Si">Si</option>
                                    <option value="No">No</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row gy-2">
                        <div class="col-md-12">
                            <div>
                                <label class="form-label">Dificultad financiera principal</label>
                                <select class="form-control" id="diag_dificultad_ppal" name="diag_dificultad_ppal" required>
                                    <option value="Falta de liquidez">Falta de liquidez</option>
                                    <option value="Acceso a credito">Acceso a credito</option>
                                    <option value="Manejo de gastos">Manejo de gastos</option>
                                    <option value="Bajas ventas">Bajas ventas</option>
                                    <option value="Falta de conocimiento financiero">Falta de conocimiento financiero</option>
                                    <option value="Otra">Otra</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row gy-2">
                        <div class="col-md-12">
                            <div>
                                <label class="form-label">Observaciones</label>
                                <textarea class="form-control" id="diag_observaciones" name="diag_observaciones" rows="3"></textarea>
                            </div>
                        </div>
                    </div>

                    <hr>
                    <h6 class="mb-2">Digitalizacion y Operacion (Objetivo 1)</h6>

                    <div class="row gy-2">
                        <div class="col-md-6">
                            <div>
                                <label class="form-label">Nivel de digitalizacion</label>
                                <select class="form-control" id="diag_nivel_digitalizacion" name="diag_nivel_digitalizacion" required>
                                    <option value="Ninguna">Ninguna (todo en papel/memoria)</option>
                                    <option value="Basica">Basica (cuaderno o Excel)</option>
                                    <option value="Intermedia">Intermedia (app o software de terceros)</option>
                                    <option value="Avanzada">Avanzada (sistema propio o integrado)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div>
                                <label class="form-label">Herramienta que usa hoy</label>
                                <input type="text" class="form-control" id="diag_herramienta_actual" name="diag_herramienta_actual" placeholder="Cuaderno, Excel, WhatsApp, ninguna..."/>
                            </div>
                        </div>
                    </div>

                    <div class="row gy-2">
                        <div class="col-md-6">
                            <div>
                                <label class="form-label">Maneja inventario de materia prima/producto</label>
                                <select class="form-control" id="diag_maneja_inventario" name="diag_maneja_inventario" required>
                                    <option value="Si">Si</option>
                                    <option value="No">No</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div>
                                <label class="form-label">Registra pedidos</label>
                                <select class="form-control" id="diag_registra_pedidos" name="diag_registra_pedidos" required>
                                    <option value="Si">Si</option>
                                    <option value="No">No</option>
                                </select>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="reset" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" name="action" value="add" class="btn btn-primary ">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

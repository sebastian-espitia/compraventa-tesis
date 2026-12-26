<div id="modalmantenimiento" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="lbltitulo"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> </button>
            </div>
            <form method="post" id="mantenimiento_form">
                <div class="modal-body">
                    <input type="hidden" name="meta_id" id="meta_id"/>

                    <div class="row gy-2">
                        <div class="col-md-6">
                            <div>
                                <label class="form-label">Tipo de Meta</label>
                                <select class="form-control" id="meta_tipo" name="meta_tipo" required>
                                    <option value="Ahorro">Ahorro</option>
                                    <option value="Capital de Trabajo">Capital de Trabajo</option>
                                    <option value="Inversion">Inversion</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6" id="wrapper_estado" style="display:none;">
                            <div>
                                <label class="form-label">Estado</label>
                                <select class="form-control" id="meta_estado" name="meta_estado">
                                    <option value="En Progreso">En Progreso</option>
                                    <option value="Cumplida">Cumplida</option>
                                    <option value="Vencida">Vencida</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row gy-2">
                        <div class="col-md-12">
                            <div>
                                <label class="form-label">Descripcion</label>
                                <input type="text" class="form-control" id="meta_descrip" name="meta_descrip" required/>
                            </div>
                        </div>
                    </div>

                    <div class="row gy-2">
                        <div class="col-md-6">
                            <div>
                                <label class="form-label">Monto Objetivo</label>
                                <input type="number" step="0.01" min="0" class="form-control" id="meta_monto_objetivo" name="meta_monto_objetivo" required/>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div>
                                <label class="form-label">Monto Actual (ahorrado)</label>
                                <input type="number" step="0.01" min="0" class="form-control" id="meta_monto_actual" name="meta_monto_actual" required/>
                                <button type="button" id="btnusarsaldo" class="btn btn-link btn-sm p-0 mt-1"></button>
                            </div>
                        </div>
                    </div>

                    <div class="row gy-2">
                        <div class="col-md-6">
                            <div>
                                <label class="form-label">Fecha de Inicio</label>
                                <input type="date" class="form-control" id="meta_fecha_inicio" name="meta_fecha_inicio" required/>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div>
                                <label class="form-label">Fecha Limite</label>
                                <input type="date" class="form-control" id="meta_fecha_limite" name="meta_fecha_limite" required/>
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

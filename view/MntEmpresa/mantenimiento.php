<div id="modalmantenimiento" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="lbltitulo"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> </button>
            </div>
            <!-- TODO: Formulario de Mantenimiento -->
            <form method="post" id="mantenimiento_form">
                <div class="modal-body">
                    <input type="hidden" name="emp_id" id="emp_id"/>

                    <div class="row gy-2">
                        <div class="col-md-12">
                            <div>
                                <label for="valueInput" class="form-label">RUC</label>
                                <input type="text" class="form-control" id="emp_ruc" name="emp_ruc" required/>
                            </div>
                        </div>
                    </div>

                    <div class="row gy-2">
                        <div class="col-md-12">
                            <div>
                                <label for="valueInput" class="form-label">Nombre</label>
                                <input type="text" class="form-control" id="emp_nom" name="emp_nom" required/>
                            </div>
                        </div>
                    </div>

                    <div id="caracterizacion_wrapper">
                        <hr>
                        <h6 class="mb-2">Caracterizacion del Emprendimiento</h6>

                        <div class="row gy-2">
                            <div class="col-md-12">
                                <div>
                                    <label for="valueInput" class="form-label">Barrio o UPZ (Suba)</label>
                                    <input type="text" class="form-control" id="emp_barrio_upz" name="emp_barrio_upz"/>
                                </div>
                            </div>
                        </div>

                        <div class="row gy-2">
                            <div class="col-md-12">
                                <div>
                                    <label for="valueInput" class="form-label">Sector Economico</label>
                                    <input type="text" class="form-control" id="emp_sector_econ" name="emp_sector_econ" placeholder="Comercio, Servicios, Manufactura..."/>
                                </div>
                            </div>
                        </div>

                        <div class="row gy-2">
                            <div class="col-md-6">
                                <div>
                                    <label for="valueInput" class="form-label">Tiempo de Funcionamiento (meses)</label>
                                    <input type="number" min="0" class="form-control" id="emp_tiempo_func_mes" name="emp_tiempo_func_mes"/>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div>
                                    <label for="valueInput" class="form-label">Tipo de Emprendimiento</label>
                                    <select class="form-control" id="emp_tipo_emprendim" name="emp_tipo_emprendim">
                                        <option value="">Seleccionar</option>
                                        <option value="Unipersonal">Unipersonal</option>
                                        <option value="Familiar">Familiar</option>
                                        <option value="Formal">Formal</option>
                                        <option value="Informal">Informal</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <p id="caracterizacion_hint" class="text-muted small mb-0">Guarda la empresa; luego edita el registro para completar la caracterizacion.</p>

                </div>
                <div class="modal-footer">
                    <button type="reset" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" name="action" value="add" class="btn btn-primary ">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
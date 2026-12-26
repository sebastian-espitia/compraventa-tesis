<div id="modalmantenimiento" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true" style="display: none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="lbltitulo"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"> </button>
            </div>
            <form method="post" id="mantenimiento_form">
                <div class="modal-body">
                    <input type="hidden" name="gast_id" id="gast_id"/>

                    <div class="row gy-2">
                        <div class="col-md-6">
                            <div>
                                <label class="form-label">Tipo de Gasto</label>
                                <select class="form-control" id="gast_tipo" name="gast_tipo" required>
                                    <option value="Fijo">Fijo</option>
                                    <option value="Variable">Variable</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div>
                                <label class="form-label">Categoria</label>
                                <select class="form-control" id="gast_categoria" name="gast_categoria" required>
                                    <option value="Mercancia o materia prima">Mercancía o materia prima</option>
                                    <option value="Insumos y suministros">Insumos y suministros</option>
                                    <option value="Mano de obra">Mano de obra</option>
                                    <option value="Arriendo del local">Arriendo del local</option>
                                    <option value="Servicios publicos">Servicios públicos</option>
                                    <option value="Transporte y domicilios">Transporte y domicilios</option>
                                    <option value="Empaques">Empaques</option>
                                    <option value="Publicidad y redes">Publicidad y redes</option>
                                    <option value="Mantenimiento de equipos">Mantenimiento de equipos</option>
                                    <option value="Retiro personal del propietario">Retiro personal del propietario (lo que saco para la casa)</option>
                                    <option value="Otro">Otro</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row gy-2">
                        <div class="col-md-12">
                            <div>
                                <label class="form-label">Descripcion</label>
                                <input type="text" class="form-control" id="gast_descrip" name="gast_descrip" placeholder="Detalle especifico (ej: 20m de tela algodon, proveedor X)"/>
                            </div>
                        </div>
                    </div>

                    <div class="row gy-2">
                        <div class="col-md-6">
                            <div>
                                <label class="form-label">Monto</label>
                                <input type="number" step="0.01" min="0" class="form-control" id="gast_monto" name="gast_monto" required/>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div>
                                <label for="mon_id" class="form-label">Moneda</label>
                                <select id="mon_id" name="mon_id" class="form-control form-select"></select>
                            </div>
                        </div>
                    </div>

                    <div class="row gy-2">
                        <div class="col-md-12">
                            <div>
                                <label class="form-label">Fecha</label>
                                <input type="date" class="form-control" id="gast_fecha" name="gast_fecha" required/>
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

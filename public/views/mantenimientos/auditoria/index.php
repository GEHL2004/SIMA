<?php require_once "./public/views/layouts/header.php"; ?>

<div class="conatiner-fluid content-inner py-0 romper-text">
    <div class="row">
        <div class="col-md-12 col-lg-12">

            <div class="row">
                <div class="text-center mb-3 mt-2">
                    <h1 class="text-primary">Auditoría de CMA</h1>
                </div>
            </div>
            <div class="row justify-content-center mb-3">
                <div class="col-lg-12">
                    <div class="card mb-3">
                        <div class="card-body bg-light-subtle">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                </div>
                                <div class="col-5">
                                    <div class="input-group" id="tipofiltrado">
                                        <span class="input-group-text">Tipo de Filtrado:</span>
                                        <select class="form-select bg-body-secondary" id="tipo_filtrado" onchange="crearCampos();">
                                            <option value="0" selected>General</option>
                                            <option value="1">Por usuario</option>
                                            <option value="2">Por rango de fechas</option>
                                        </select>
                                    </div>
                                </div>
                                <div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center" id="contenedor">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center m-1">
                <div class="col-12 bd-example table-responsive" id="contenedorTabla">
                    <table id="tabla" class="table table-bordered table-sm mb-0" style="width:100%">
                        <thead class="align-middle">
                            <tr>
                                <th width="3%" class="text-center bg-body-tertiary">#</th>
                                <th width="10%" class="text-center bg-body-tertiary">Fecha</th>
                                <th width="10%" class="text-center bg-body-tertiary">Hora</th>
                                <th width="13%" class="text-center bg-body-tertiary">Usuario</th>
                                <th class="text-center bg-body-tertiary">Acción</th>
                                <th width="10%" class="text-center bg-body-tertiary">Detalles</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>

        </div>

    </div>
</div>

<!-- Modales de detalle -->
<?php foreach($data AS $valor) { ?>
<div class="modal fade" id="<?php echo $valor['nombreModal']; ?>" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title-detalle">Detalle de Cambio #<?php echo $valor['id_auditoria']; ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" id="btnCerrarModal"></button>
            </div>
            <div class="modal-body">
                <p id="entidad-text"><strong>Entidad: </strong><?php echo $valor['entidad_afectada']; ?></p>
                <p class="lh-lg" id="accion-text"><strong>Acción: </strong><?php echo $valor['accion']; ?></p>
                <p id="fecha-text"><strong>Fecha: </strong><?php echo $valor['fecha'] = DateTime::createFromFormat('Y-m-d', $valor['fecha'])->format('d-m-Y');; ?></p>
                <p id="hora-text"><strong>Hora: </strong><?php echo $valor['hora'] = DateTime::createFromFormat('H:i:s', $valor['hora'])->format('h:i:s A');; ?></p>
                <h6 class="text-danger"><i class="fa-regular fa-circle-left me-2"></i>Datos Anteriores</h6>
                <pre class="bg-light p-3 mt-3 rounded"><code id="valores-anteriores"></code><?php echo strval(json_encode(json_decode($valor['valores_anteriores'], true), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));?></pre>
                <h6 class="text-success"><i class="fa-regular fa-circle-right me-2"></i>Datos Nuevos</h6>
                <pre class="bg-light p-3 mt-3 rounded"><code id="valores-nuevos"></code><?php echo strval(json_encode(json_decode($valor['valores_nuevos'], true), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)); ?></pre>
            </div>
        </div>
    </div>
</div>

<?php } ?>

<?php require_once "./public/views/layouts/footer.php"; ?>

<script src="<?php echo $_ENV['APP_URL'] . $_ENV['BASE_PATH'] . $_ENV['APP_PUBLIC']; ?>/assets/js/index-auditoria.js"></script>
<script src="<?php echo $_ENV['APP_URL'] . $_ENV['BASE_PATH'] . $_ENV['APP_PUBLIC']; ?>/assets/js/filtrosAuditoria.js"></script>
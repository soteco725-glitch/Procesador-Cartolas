
<style>

/* ========================= */
/* PREVIEW CARTOLA (CON ESTRUCTURA REAL) */
/* ========================= */

.preview-card {
    background: #fff;
    border-radius: 12px;
    padding: 16px;
    margin-bottom: 16px;

    /* 🔥 borde más marcado */
    border: 1px solid #d6d6d6;

    /* sombra suave tipo sistema */
    box-shadow: 0 1px 3px rgba(0,0,0,0.06);
}

/* separación visual fuerte entre bloques */
.preview-card + .preview-card {
    border-top: 3px solid #1f4e79;
}

.preview-title {
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 14px;
    padding-bottom: 8px;

    border-bottom: 1px solid #eee;
    color: #1f4e79;
}

.preview-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
}

/* cada item como “campo” */
.preview-grid > div {
    padding: 8px 10px;
    border: 1px solid #eee;
    border-radius: 8px;
    background: #fafafa;
}

.preview-label {
    font-size: 12px;
    font-weight: 700;
    color: #666;
    text-transform: uppercase;
    letter-spacing: .5px;
}

.preview-value {
    font-size: 14px;
    color: #222;
    margin-top: 3px;
}

/* ========================= */
/* TABLA MOVIMIENTOS */
/* ========================= */

.table-container {
    flex: 1;
    min-height: 0;

    max-height: 280px;
    overflow-y: auto;

    border: 1px solid #d6d6d6;
    border-radius: 10px;
}

.table-preview {
    width: 100%;
    font-size: 13px;
    border-collapse: collapse;
}

.table-preview thead {
    background: #1f4e79;
    color: #fff;
    position: sticky;
    top: 0;
    z-index: 2;
}

.table-preview th,
.table-preview td {
    padding: 9px;
    border: 1px solid #e2e2e2;
}

.table-preview tbody tr:nth-child(even) {
    background: #f7f7f7;
}

.table-preview tbody tr:hover {
    background: #eef5ff;
}

/* columnas numéricas */
.table-preview td:nth-child(4),
.table-preview td:nth-child(5),
.table-preview td:nth-child(6) {
    text-align: right;
    font-variant-numeric: tabular-nums;
}
.badge {
    font-size: 12px;
    letter-spacing: .5px;
}


</style>


<div class="container-fluid">

    
<h2 style="font-size:24px;">Previsualización Cartola Itau</h2>
    <div id="main-card" class="card shadow-sm border-0 rounded-4">

        <div id="content-scroll" class="card-body p-4">

            <?php $c = $obtener_datos_cartola_cabecera; ?>

            <!-- ========================= -->
            <!-- CABECERA -->
            <!-- ========================= -->
            <div class="preview-card">

                <div class="preview-title">
                    Datos de la Cartola
                     <span class="badge 
                    <?= $c['estado'] == 'CONFIRMADA' ? 'bg-success' : '' ?>
                    <?= $c['estado'] == 'CANCELADA' ? 'bg-danger' : '' ?>
                    <?= $c['estado'] == 'PENDIENTE' ? 'bg-warning' : '' ?>
                    px-3 py-2 rounded-pill" style="float:right;">
                    
                    <?= esc($c['estado']) ?>
                    
                </span>
                </div>

                <div class="preview-grid">

                    <div>
                        <div class="preview-label">Cliente</div>
                        <div class="preview-value"><?= esc($c['cliente']) ?></div>
                    </div>

                    <div>
                        <div class="preview-label">Cuenta</div>
                        <div class="preview-value"><?= esc($c['cuenta']) ?></div>
                    </div>

                    <div>
                        <div class="preview-label">Saldo Inicial</div>
                        <div class="preview-value">
                            $<?= number_format($c['saldo_inicial'], 0, ',', '.') ?>
                        </div>
                    </div>

                    <div>
                        <div class="preview-label">Saldo Final</div>
                        <div class="preview-value">
                            $<?= number_format($c['saldo_final'], 0, ',', '.') ?>
                        </div>
                    </div>

                    <div>
                        <div class="preview-label">Desde</div>
                        <div class="preview-value"><?= esc($c['fecha_desde']) ?></div>
                    </div>

                    <div>
                        <div class="preview-label">Hasta</div>
                        <div class="preview-value"><?= esc($c['fecha_hasta']) ?></div>
                    </div>

                </div>
            </div>

            <!-- ========================= -->
            <!-- MOVIMIENTOS -->
            <!-- ========================= -->
            <div class="preview-card">

                <div class="preview-title">
                    Movimientos
                </div>

                <div class="table-container">

                    <table class="table-preview">

                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Documento</th>
                                <th>Descripción</th>
                                <th>Cargo</th>
                                <th>Abono</th>
                                <th>Saldo</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($obtener_movimientos_cartola as $m): ?>
                                <tr>
                                    <td><?= esc($m['fecha']) ?></td>
                                    <td><?= esc($m['documento']) ?></td>
                                    <td><?= esc($m['descripcion']) ?></td>
                                    <td>$<?= number_format($m['cargo'], 0, ',', '.') ?></td>
                                    <td>$<?= number_format($m['abono'], 0, ',', '.') ?></td>
                                    <td>$<?= number_format($m['saldo'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>

                </div>

            </div>

            <!-- ========================= -->
            <!-- ACCIONES -->
          <div class="d-flex justify-content-end gap-2">

                <form method="post" action="<?= site_url('procesador_cartolas/accion_xlsx_banco_bice') ?>">
                    
                    <input type="hidden" name="id" value="<?= $c['id'] ?>">

                    <!-- 1 = guardar -->
                    <input type="hidden" name="accion" value="GUARDAR">

                    <button type="submit"
                            class="btn btn-success rounded-3 px-4">
                        Guardar
                    </button>
                </form>

                <form method="post" action="<?= site_url('procesador_cartolas/accion_xlsx_banco_bice') ?>">

                    <input type="hidden" name="id" value="<?= $c['id'] ?>">

                    <!-- 2 = cancelar -->
                    <input type="hidden" name="accion" value="CANCELAR">

                    <button type="submit"
                            class="btn btn-danger rounded-3 px-4">
                        Cancelar
                    </button>
                </form>

            </div>

        </div>
    </div>

</div>
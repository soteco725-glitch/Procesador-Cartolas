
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
.resumen-cartola{
    margin-top: 18px;
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

/* tarjeta base */
.resumen-item{
    flex: 1;
    min-width: 200px;
    padding: 14px 16px;
    border-radius: 12px;

    background: #fff;
    border: 1px solid #e6e6e6;

    box-shadow: 0 2px 6px rgba(0,0,0,0.05);

    transition: all .2s ease;
}

.resumen-item:hover{
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(0,0,0,0.08);
}

/* textos */
.resumen-item .label{
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: .5px;
    color: #777;
    margin-bottom: 6px;
}

.resumen-item .value{
    font-size: 20px;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
}

/* colores por tipo */
.resumen-item.cargo .value{
    color: #d9534f; /* rojo */
}

.resumen-item.abono .value{
    color: #28a745; /* verde */
}

.resumen-item.saldo .value{
    color: #1f4e79; /* azul */
}
</style>


<div class="container-fluid">
<?php $c = $obtener_datos_cartola_cabecera; ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<h2 style="font-size:24px;">Detalle Cartola <?= esc($c['banco']) ?></h2>
    <div id="main-card" class="card shadow-sm border-0 rounded-4">
        <div class="d-flex justify-content-between align-items-center mb-2">
     
            

        </div>
        <div id="content-scroll" class="card-body p-4">
            <?php?>
       

            <!-- ========================= -->
            <!-- CABECERA -->
            <!-- ========================= -->
            <div class="preview-card">

               <div class="preview-title mb-0">
                Datos de la Cartola
                   <span class="badge 
                    <?= $c['estado'] == 'CONFIRMADA' ? 'bg-success' : '' ?>
                    <?= $c['estado'] == 'CANCELADA' ? 'bg-danger' : '' ?>
                    <?= $c['estado'] == 'PENDIENTE' ? 'bg-warning' : '' ?>
                    px-3 py-2 rounded-pill" style="float:right;">
                    
                    <?= esc($c['estado']) ?>
                </span>
                </div>

             
                <div class="d-flex gap-2">

                    <a href="<?= site_url('Procesador_cartolas/descargar_xlsx_banco/' . $c['id']) ?>"
                    class="btn btn-sm btn-outline-success">
                        <i class="bi bi-file-earmark-spreadsheet"></i>
                        Descargar Archivo
                    </a>

                    <?php if($c['estado'] == 'CONFIRMADA'){ ?>

                        <a href="<?= site_url('Procesador_cartolas/guardar_flexline/' . $c['id']) ?>"
                            class="btn btn-sm btn-primary"
                            onclick="return confirm('¿Desea guardar esta cartola en Flexline?');">

                                <i class="bi bi-save"></i>
                                Exportar en Flexline

                        </a>

                    <?php } ?>

                </div>
                <div class="preview-grid">
                    <div>
                        <div class="preview-label">N° Cartola</div>
                        <div class="preview-value view-mode"><?= esc($c['num_cartola']) ?></div>
                        <input type="hidden" name="id_cabecera" value="<?= $c['id'] ?>">
                        <input class="edit-mode form-control" name="num_cartola" type="text" value="<?= esc($c['num_cartola']) ?>" style="display:none;">
                    </div>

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
                             $<?= number_format((float)$c['saldo_inicial'], 0, ',', '.') ?>
                        </div>
                    </div>

                    <div>
                        <div class="preview-label">Saldo Final</div>
                        <div class="preview-value">
                            $<?= number_format((float)$c['saldo_final'], 0, ',', '.') ?>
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
                            <?php
                            

                            $saldo_total = 0;
                            $cargo_total = 0;
                            $abono_total = 0;
                            ?>
                            <?php foreach ($obtener_movimientos_cartola as $m): ?>

                            <?php
                                $cargo = floatval($m['cargo']);
                                $abono = floatval($m['abono']);
                                $saldo = $m['saldo'];

                                $cargo_total += $cargo;
                                $abono_total += $abono;

                                $saldo_total +=$saldo;
                            ?>

                            <tr>
                                <td><?= esc($m['fecha']) ?></td>
                                <td><?= esc($m['documento']) ?></td>
                                <td><?= esc($m['descripcion']) ?></td>

                                <td>$<?= number_format($cargo, 0, ',', '.') ?></td>
                                <td>$<?= number_format($abono, 0, ',', '.') ?></td>
                                <td>$<?= number_format($saldo, 0, ',', '.') ?></td>
                            </tr>

                        <?php endforeach; ?>
                        </tbody>

                    </table>
                 <div class="resumen-cartola">

                        <div class="resumen-item cargo">
                            <div class="label">Total Cargo Calculado</div>
                            <div class="value">
                                $<?= number_format($cargo_total, 0, ',', '.') ?>
                            </div>
                        </div>

                        <div class="resumen-item abono">
                            <div class="label">Total Abono Calculado</div>
                            <div class="value">
                                $<?= number_format($abono_total, 0, ',', '.') ?>
                            </div>
                        </div>

                        <div class="resumen-item saldo">
                            <div class="label">Saldo Final Calculado</div>
                            <div class="value">
                                $<?= number_format($saldo_total, 0, ',', '.') ?>
                            </div>
                        </div>

                  </div>
                </div>
               
            </div>


        </div>
    </div>

</div>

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

    max-height: 400px;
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

     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
     <h2 style="font-size:24px;">Listados Cartolas</h2>
    <div id="main-card" class="card shadow-sm border-0 rounded-4">

           <!-- ========================= -->
            <!-- MOVIMIENTOS -->
            <!-- ========================= -->
            <div class="preview-card">

                <div class="preview-title">
                    
                </div>
                <!-- ========================= -->
                <!-- FILTROS -->
                <!-- ========================= -->

                <div class="preview-card mb-3">

                    <div class="preview-title">
                        Filtros
                    </div>

                    <form method="POST"
                          action="<?= base_url('Procesador_cartolas/listado_cartolas'); ?>">

                        <div class="row g-3">

                            <!-- BANCO -->
                            <div class="col-md-4">

                                <label class="form-label fw-semibold">
                                    Banco
                                </label>


                                    <select
                                        class="form-select rounded-3"
                                        name="id_banco"        
                                        id="banco_id"                    
                                    >

                                        <option selected disabled>
                                            Seleccionar banco
                                        </option>

                                        <?php foreach($lista_bancos as $banco): ?>

                                            <option 
                                                value="<?= $banco['id']; ?>"
                                                <?= (isset($banco_id) && $banco_id == $banco['id']) ? 'selected' : ''; ?>
                                            >

                                                <?= $banco['banco']; ?>

                                            </option>

                                        <?php endforeach; ?>

                                    </select>

                            </div>

                            <!-- CUENTA -->
                            <div class="col-md-4">

                                <label class="form-label fw-semibold">
                                    N° Cuenta
                                </label>

                                <select
                                    class="form-select rounded-3"
                                    name="n_cuenta_banco"
                                    id="n_cuenta"
                                >

                                    <option value="">
                                        Todas las cuentas
                                    </option>

                                </select>

                            </div>

                            <!-- TIPO -->
                            <div class="col-md-4">

                                <label class="form-label fw-semibold">
                                    Tipo Archivo
                                </label>

                                <select
                                    class="form-select rounded-3"
                                    name="tipo_archivo"
                                >

                                    <option value="">
                                        Todos
                                    </option>

                                    <option value="xls">XLS</option>
                                    <option value="xlsx">XLSX</option>
                                    <option value="csv">CSV</option>
                                    <option value="png">PNG</option>
                                    <option value="pdf">PDF</option>

                                </select>

                            </div>

                        </div>

                        <div class="mt-3 d-flex justify-content-end gap-2">

                            <a
                                href="<?= current_url() ?>"
                                class="btn btn-outline-secondary"
                            >
                                Limpiar
                            </a>

                            <button
                                type="submit"
                                class="btn btn-primary"
                            >
                                Buscar
                            </button>

                        </div>

                    </form>

                </div>

                <div class="table-container">

                    <table class="table-preview">

                        <thead>
                            <tr>
                                <th>Cliente</th>
                                <th>Banco</th>
                                <th>Cuenta</th>
                                <th>Saldo Inicial</th>
                                <th>Saldo Final</th>
                                <th>Fecha Desde</th>
                                <th>Fecha Hasta</th>                                
                                <th>Fecha de Creación</th>
                                <th>Tipo de Archivo</th>
                                <th>Estado</th>
                                <th>Ver Detalle</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($obtener_listado_cartolas as $m): ?>
                                <tr>
                                    <td><?= esc($m['cliente']) ?></td>
                                    <td><?= esc($m['banco']) ?></td>
                                    <td><?= esc($m['cuenta']) ?></td>
                                    <td><?= esc($m['saldo_inicial']) ?></td>
                                    <td><?= esc($m['saldo_final']) ?></td>
                                    <td><?= esc($m['fecha_desde']) ?></td>
                                    <td><?= esc($m['fecha_hasta']) ?></td>                                    
                                    <td><?= esc($m['fecha_creacion']) ?></td>
                                    <td><?= esc($m['tipo_archivo']) ?></td>
                                    <td>
                                     <span class="badge
                                        <?= $m['estado'] == 'CONFIRMADA' ? 'bg-success' : '' ?>
                                        <?= $m['estado'] == 'CANCELADA' ? 'bg-danger' : '' ?>
                                        <?= $m['estado'] == 'PENDIENTE' ? 'bg-warning text-dark' : '' ?>
                                        <?= $m['estado'] == 'IMPORTADO_FLEXLINE' ? 'bg-info text-dark' : '' ?>
                                        px-3 py-2 rounded-pill">
                                        <?= esc(str_replace('_', ' ', $m['estado'])) ?>
                                     </span>
                                    </td>
                                    <td>
                                    <?php if($m['estado'] == 'PENDIENTE'){ ?>
                                    <a href="<?= site_url('Previsualizar_importancion_xlsx/mostrar_cartola_procesada/' . $m['id']) ?>"
                                    class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i>
                                        
                                    </a>
                                    <?php   }else{ ?>
                                    <a href="<?= site_url('Procesador_cartolas/detalle_xlsx_banco/' . $m['id']) ?>"
                                        class="btn btn-sm btn-primary">
                                            <i class="bi bi-eye"></i>                                        
                                        </a>
                                    <?php  }    ?>
                                    
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>

                </div>

            </div>

          
        </div>
    </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$('#banco_id').on('change', function () {

    let banco_id = $(this).val();

    console.log('🟡 Banco seleccionado:', banco_id);
    console.log('🔵 Script AJAX cargado correctamente');
    $.ajax({

        url: "<?= base_url('procesador_cartolas/n_cuentas'); ?>",
        type: "POST",
        dataType: "json",

        data: {
            banco_id: banco_id
        },

        beforeSend: function () {
            console.log('🟠 Enviando request al servidor...');
        },

        success: function (response) {

            console.log('🟢 Respuesta del servidor:', response);

            let select = $('#n_cuenta');

            // limpiar opciones
            select.html('<option selected disabled>Seleccionar cuenta</option>');

            if (!response.status) {
                console.log('⚠️ Error backend:', response.message);
                return;
            }

            // cargar data
            response.data.forEach(function (cuenta) {

                select.append(`
                    <option value="${cuenta.id}">
                        ${cuenta.numero_cuenta}
                    </option>
                `);

            });

        },

        error: function (xhr, status, error) {

            console.log('🔴 Error AJAX:');
            console.log('Status:', status);
            console.log('Error:', error);
            console.log('ResponseText:', xhr.responseText);

        }

    });

});

</script>
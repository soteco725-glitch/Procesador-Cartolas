<style>

    /* ========================= */
    /* CARD */
    /* ========================= */

    #main-card{

        max-height:650px;

        display:flex;

        flex-direction:column;
    }

    /* ========================= */
    /* SCROLL */
    /* ========================= */

    #content-scroll{

        flex:1;

        min-height:0;

        overflow-y:auto;

        overflow-x:hidden;

        padding-right:5px;
    }

    #content-scroll::-webkit-scrollbar{

        width:8px;
    }

    #content-scroll::-webkit-scrollbar-thumb{

        background:#c7c7c7;

        border-radius:10px;
    }

    /* ========================= */
    /* INPUTS */
    /* ========================= */

    .form-control,
    .form-select{

        height:38px;

        font-size:14px;
    }

    .form-label{

        font-size:13px;

        margin-bottom:6px;
    }

    /* ========================= */
    /* UPLOAD */
    /* ========================= */

    .upload-box{

        border:1px solid #e2e2e2;

        border-radius:14px;

        background:#fafafa;

        padding:18px 20px;

        transition:.2s;
    }

    .upload-box:hover{

        border-color:#198754;

        background:#f8fffb;
    }

    /* ========================= */
    /* BUTTONS */
    /* ========================= */

    .btn{

        height:38px;

        font-size:14px;
    }

    /* ========================= */
    /* TITLES */
    /* ========================= */

    .main-title{

        font-size:28px;

        font-weight:700;
    }

    .section-title{

        font-size:18px;

        font-weight:600;
    }

</style>

<div id="container" class="container-fluid">

    <!-- HEADER -->
    <div class="mb-3">

        <div class="main-title text-dark">
            Carga de Cartolas Bancarias
        </div>

        <div class="text-muted">

        </div>

    </div>

    <!-- CARD -->
    <div
        id="main-card"
        class="card shadow-sm border-0 rounded-4"
    >

        <!-- HEADER -->
        <div class="card-header bg-white border-0 py-3 px-4">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <div class="section-title">
                        Procesador de Cartolas
                    </div>

                    <div class="text-muted small">
                        Procesamiento automático de movimientos bancarios
                    </div>

                </div>

                <span class="badge bg-success rounded-pill px-3 py-2">
                    Activo
                </span>

            </div>

        </div>
        <?php if(session()->getFlashdata('error')): ?>

            <div class="alert alert-danger">

                <?= session()->getFlashdata('error'); ?>

            </div>

        <?php endif; ?>
       <div class="card-body p-4">

        <form
            method="POST"
            enctype="multipart/form-data"
            action="<?= base_url('procesador_cartolas/importar_cartola'); ?>"
            id="formImportar"
        >

            <!-- FILTROS -->
            <div class="row g-3 align-items-end">

                <!-- BANCO -->
                <div class="col-md-4">

                    <label class="form-label fw-semibold">
                        Banco
                    </label>

                    <select
                        class="form-select"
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
                        class="form-select"
                        name="n_cuenta_banco"
                        id="n_cuenta"
                    >
                        <option selected disabled>
                            Seleccionar cuenta
                        </option>
                    </select>

                </div>

                <!-- CONFIGURACION -->
             

                <!-- TIPO -->
                <div class="col-md-4">

                    <label class="form-label fw-semibold">
                        Tipo Archivo
                    </label>

                    <select
                        class="form-select"
                        name="tipo_archivo"
                        id="t_archivo"
                    >
                        <option selected disabled>
                            Seleccionar cuenta
                        </option>
                        <option value="xls">XLS</option>
                        <option value="xlsx">XLSX</option>
                        <option value="csv">CSV</option>
                        <option value="png">PNG</option>
                        <option value="pdf">PDF</option>
                        <option value="pdf">TXT</option>

                    </select>

                </div>

                <div class="col-md-4">

                    <label class="form-label fw-semibold">
                        Configuracion 
                    </label>

                    <select
                        class="form-select"
                        name="configuracion"
                        id="id_configuracion"
                    >
                        <option selected disabled>
                            Seleccionar cuenta
                        </option>
                    </select>

                </div>

            </div>

            <!-- ARCHIVO -->
            <div class="mt-4">

                <label class="form-label fw-semibold">
                    Archivo Cartola
                </label>

                <input
                    class="form-control"
                    id="archivo"
                    name="archivo_importado"
                    type="file"
                    accept=".xls,.xlsx,.csv,.png,.pdf,.txt"
                >

            </div>

            <!-- BOTONES -->
            <div class="d-flex justify-content-end gap-2 mt-4">

                <button
                    type="reset"
                    class="btn btn-outline-secondary"
                >
                    Cancelar
                </button>

                <button
                    type="submit"
                    id="procesar"
                    class="btn btn-success"
                >
                    Procesar
                </button>

            </div>

        </form>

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


            
            $('#t_archivo').prop('selectedIndex', 0);


            let select_configuracion = $('#id_configuracion');
             // limpiar opciones
            select_configuracion.html('<option selected disabled>Seleccionar cuenta</option>');

          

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
<script>
$('#t_archivo').on('change', function () {

    let n_cuenta_banco = $('#n_cuenta').val();
    let tipo_archivo   = $(this).val();

    if (!n_cuenta_banco) {

        alert('Debe seleccionar una cuenta primero');
        return;

    }

    $.ajax({

        url: "<?= base_url('obtener_configuracion/obtener_configuracion'); ?>",
        type: "POST",
        dataType: "json",

        data: {
            n_cuenta_banco: n_cuenta_banco,
            tipo_archivo: tipo_archivo
        },

        beforeSend: function () {

            console.log('🟠 Enviando request al servidor...');

        },

        success: function (response) {

            console.log('🟢 Respuesta del servidor:', response);

            let select = $('#id_configuracion');

            select.html('<option selected disabled>Seleccionar configuración</option>');

            if (!response.status) {

                alert(response.message);
                return;

            }

            // NO HAY CONFIGURACIONES
            if (!response.data || response.data.length === 0) {

                alert('No existe una configuración para esta cuenta y tipo de archivo.');

                return;

            }

            response.data.forEach(function(config) {

                select.append(`
                    <option value="${config.id}">
                        Configuración #${config.id}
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
<script>
$('#formImportar').on('submit', function(e){

  /*  const campos = [
        { id:'#banco_id', texto:'Banco' },
        { id:'#n_cuenta', texto:'Cuenta' },
        { id:'#t_archivo', texto:'Tipo de archivo' },
        { id:'#id_configuracion', texto:'Configuración' }
    ];*/

    const campos = [
        { id:'#banco_id', texto:'Banco' },
        { id:'#n_cuenta', texto:'Cuenta' },
        { id:'#t_archivo', texto:'Tipo de archivo' }
        
    ];
    
    for(let campo of campos){

        if(!$(campo.id).val()){

            alert(`Debe seleccionar ${campo.texto}`);
            e.preventDefault();
            return;

        }

    }

    if($('#archivo')[0].files.length === 0){

        alert('Debe seleccionar un archivo');
        e.preventDefault();
        return;

    }

});
</script>
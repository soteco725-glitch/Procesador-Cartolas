<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carga de Cartolas Bancarias</title>
    <style>
        /* ============================================
           ESTILO CORPORATIVO - CARGA DE CARTOLAS
           ============================================ */
        
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --primary-light: #3b82f6;
            --secondary: #6b7280;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --dark: #111827;
            --gray: #6b7280;
            --gray-light: #9ca3af;
            --light-gray: #f3f4f6;
            --border: #e5e7eb;
            --white: #ffffff;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
            --radius: 0.5rem;
            --radius-lg: 0.75rem;
        }

        /* Contenedor principal */
        #container {
            max-width: 90%;
            max-height:750px;
            margin: 0 auto;
            background: var(--white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            overflow: scroll;
            overflow-y: scroll;
            border: 1px solid var(--border);
        }

        /* Cabecera */
        .header-section {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            padding: 2rem 2rem 1.5rem 2rem;
            border-bottom: 3px solid var(--primary);
        }

        .main-title {
            color: white;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            letter-spacing: -0.01em;
        }

        .subtitle {
            color: #94a3b8;
            font-size: 0.875rem;
            font-weight: 400;
        }

        /* Fila de 3 selects */
        .selects-row {
            padding: 2rem 2rem 0 2rem;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }

        /* Campo de formulario */
        .form-field {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        /* Labels */
        .form-label {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--gray);
        }

        /* Selects e inputs */
        .form-select,
        .form-control,
        .form-input {
            width: 100%;
            padding: 0.625rem 0.875rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--dark);
            background: var(--white);
            border: 1.5px solid var(--border);
            border-radius: var(--radius);
            transition: all 0.2s ease;
            font-family: inherit;
        }

        .form-select {
            cursor: pointer;
        }

        .form-select:focus,
        .form-control:focus,
        .form-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        /* Sección Cliente */
        .cliente-section {
            margin: 1.5rem 2rem;
            background: #f8fafc;
            border-radius: var(--radius);
            border: 1px solid var(--border);
            overflow: hidden;
        }

        .section-subtitle {
            background: #e2e8f0;
            padding: 0.75rem 1.5rem;
            font-size: 0.875rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #334155;
            border-bottom: 1px solid var(--border);
        }

        /* Grid cliente */
        .cliente-grid {
            padding: 1.5rem;
            display: grid;
            grid-template-columns: 120px 1fr;
            gap: 1rem;
            align-items: center;
        }

        .cliente-label {
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--gray);
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .cliente-value {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--dark);
            padding: 0.5rem 0.75rem;
            background: white;
            border: 1px solid var(--border);
            border-radius: var(--radius);
        }

        /* Sección Saldos */
        .saldos-section {
            margin: 20px 2rem 1.5rem 2rem;
            background: #f8fafc;
            border-radius: var(--radius);
            border: 1px solid var(--border);
            overflow: hidden;
        }

        .saldos-grid {
            padding: 1.5rem;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
        }

        .saldo-field {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .saldo-label {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--gray);
        }

        .saldo-value {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--dark);
            padding: 0.625rem 0.875rem;
            background: white;
            border: 1px solid var(--border);
            border-radius: var(--radius);
        }

        /* Inputs dentro de saldos */
        .saldo-input {
            padding: 0.625rem 0.875rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--dark);
            background: white;
            border: 1.5px solid var(--border);
            border-radius: var(--radius);
            transition: all 0.2s ease;
            font-family: inherit;
        }

        .saldo-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        /* Área de archivo */
        .file-section {
            margin: 0 2rem 1.5rem 2rem;
            background: #f8fafc;
            border-radius: var(--radius);
            border: 1px solid var(--border);
            overflow: hidden;
        }

        .file-upload-area {
            margin: 1.5rem;
            border: 2px dashed var(--border);
            border-radius: var(--radius);
            padding: 1.5rem;
            text-align: center;
            background: var(--white);
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .file-upload-area:hover {
            border-color: var(--primary);
            background: #eff6ff;
        }

        .file-icon {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .file-text {
            font-size: 0.875rem;
            color: var(--gray);
            margin-bottom: 0.25rem;
        }

        .file-text strong {
            color: var(--primary);
            font-weight: 600;
        }

        .file-hint {
            font-size: 0.7rem;
            color: var(--gray-light);
        }

        .selected-file {
            margin-top: 0.75rem;
            padding: 0.5rem;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-radius: var(--radius);
            font-size: 0.75rem;
            color: #065f46;
            display: none;
        }

        .selected-file.show {
            display: block;
        }

        #archivo_cartola {
            display: none;
        }

        /* Botones */
        .button-group {
            padding: 1.5rem 2rem 2rem 2rem;
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            border-top: 1px solid var(--border);
            background: white;
        }

        .btn {
            padding: 0.625rem 1.5rem;
            font-size: 0.875rem;
            font-weight: 600;
            border-radius: var(--radius);
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
            font-family: inherit;
        }

        .btn-secondary {
            background: var(--white);
            color: var(--gray);
            border: 1.5px solid var(--border);
        }

        .btn-secondary:hover {
            background: var(--light-gray);
            border-color: var(--gray-light);
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: var(--shadow-md);
        }

        /* Responsive */
        @media (max-width: 900px) {
           
            .selects-row {
                grid-template-columns: 1fr;
                gap: 1rem;
                padding: 1.5rem 1.5rem 0 1.5rem;
            }

            .saldos-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .cliente-grid {
                grid-template-columns: 1fr;
                gap: 0.5rem;
            }

            .cliente-label {
                margin-top: 0.5rem;
            }

            .button-group {
                flex-direction: column-reverse;
                padding: 1.5rem;
            }

            .btn {
                width: 100%;
                text-align: center;
            }

            .file-section,
            .cliente-section,
            .saldos-section {
                margin-left: 1.5rem;
                margin-right: 1.5rem;
            }
        }
    </style>
</head>
<body>

<div id="container">
    <form
            method="POST"            
            action="<?= base_url('guardar_configuracion_cartola/guardar_configuracion_cartola'); ?>"
            id="formImportar"
        >
    <!-- Cabecera -->
    <div class="header-section">
        <h1 class="main-title">Crear Nueva Configuracion de Cartolas Bancarias</h1>
        
    </div>
    <?php if(session()->getFlashdata('exito')): ?>

        <div id="mensaje-exito" class="alert alert-success alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('exito'); ?>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close">
            </button>
        </div>

        <script>
            setTimeout(function() {
                const alerta = document.getElementById('mensaje-exito');

                if (alerta) {
                    alerta.classList.remove('show');

                    setTimeout(() => {
                        alerta.remove();
                    }, 150);
                }
            }, 3000); // 3 segundos
        </script>

    <?php endif; ?>
    <!-- Fila de 3 selects -->
    <div class="selects-row">
        <div class="form-field">
            <label class="form-label">Banco</label>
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

        <div class="form-field">
            <label class="form-label">N° Cuenta</label>
            <select class="form-select" name="n_cuenta_banco" id="n_cuenta">
                <option selected disabled>Seleccionar cuenta</option>               
            </select>
        </div>

        <div class="form-field">
            <label class="form-label">Tipo de Extensión Archivo</label>
            <select class="form-select" name="tipo_archivo" id="id_tipo_archivo">
                <option selected disabled>Seleccionar cuenta</option>   
             
            </select>
        </div>
    </div>

    

    <!-- Sección Saldos y Fechas -->
    <div class="saldos-section" >
        <div class="section-subtitle">DATOS CARTOLA CABECERA</div>
        <div class="saldos-grid" id="conf_cabecera">
           <div class="saldo-field">
                <label class="saldo-label">Nombre Cliente</label>
                  <input 
                        type="text" 
                        class="form-control" 
                        name="cabecera[nombre_cliente]" 
                        placeholder="Ej: B9"
                        value=""
                    >
            </div>
            <div class="saldo-field">
                <label class="saldo-label">Cuenta</label>
                <input 
                    type="text" 
                    class="form-control" 
                    name="cabecera[cuenta]" 
                    placeholder="Ej: D10"
                    value=""
                >
            </div>
            <div class="saldo-field">
                <label class="saldo-label">N° Cartola</label>
                 <input 
                    type="text" 
                    class="form-control" 
                    name="cabecera[n_cartola]" 
                    placeholder="Ej: D12"
                    value=""
                >
            </div>
            <div class="saldo-field">
                <label class="saldo-label">Saldo Inicial</label>
               <input 
                    type="text" 
                    class="form-control" 
                    name="cabecera[saldo_inicial]" 
                    placeholder="Ej: C23"
                    value=""
                >
            </div>
            <div class="saldo-field">
                <label class="saldo-label">Saldo Final</label>
                <input 
                    type="text" 
                    class="form-control" 
                    name="cabecera[saldo_final]" 
                    placeholder="Ej: G50"
                    value=""
                >
            </div>
            <div class="saldo-field">
                <label class="saldo-label">Desde</label>
                 <input 
                    type="text" 
                    class="form-control" 
                    name="cabecera[fecha_desde]" 
                    placeholder="Ej: D12"
                    value=""
                >
            </div>
            <div class="saldo-field">
                <label class="saldo-label">Hasta</label>
                 <input 
                    type="text" 
                    class="form-control" 
                    name="cabecera[fecha_hasta]" 
                    placeholder="Ej: D12"
                    value=""
                >
            </div>

        </div>
    </div>

     <!-- Sección Saldos y Fechas -->
    <div class="saldos-section">
        <div class="section-subtitle">DATOS CARTOLA MOVIMIENTOS</div>
        <div class="saldos-grid" id="conf_movimientos">
            <div class="saldo-field">
                <label class="saldo-label">Fecha</label>
                  <input 
                        type="text" 
                        class="form-control" 
                        name="movimiento[fecha]" 
                        placeholder="Ej: A"
                        value=""
                    >
            </div>
            <div class="saldo-field">
                <label class="saldo-label">Documento</label>
                <input 
                    type="text" 
                    class="form-control" 
                    name="movimiento[documento]" 
                    placeholder="Ej: B"
                    value=""
                >
            </div>
            <div class="saldo-field">
                <label class="saldo-label">Descripción</label>
               <input 
                    type="text" 
                    class="form-control" 
                    name="movimiento[descripcion]" 
                    placeholder="Ej: C"
                    value=""
                >
            </div>
            <div class="saldo-field">
                <label class="saldo-label">Cargos</label>
                <input 
                    type="text" 
                    class="form-control" 
                    name="movimiento[cargos]" 
                    placeholder="Ej: D"
                    value=""
                >
            </div>
            <div class="saldo-field">
                <label class="saldo-label">Abonos</label>
                 <input 
                    type="text" 
                    class="form-control" 
                    name="movimiento[abonos]" 
                    placeholder="Ej: E"
                    value=""
                >
            </div>
            <div class="saldo-field">
                <label class="saldo-label">Saldos contables</label>
                 <input 
                    type="text" 
                    class="form-control" 
                    name="movimiento[saldos_contables]" 
                    placeholder="Ej: F"
                    value=""
                >
            </div>
            <div class="saldo-field">
                <label class="saldo-label">Desde</label>
                 <input 
                    type="text" 
                    class="form-control" 
                    name="movimiento[desde]" 
                    placeholder="Ej: 23"
                    value=""
                >
            </div>
            
        </div>
    </div>

    
   

    <!-- Botones -->
    <div class="button-group">
        <button type="submit" class="btn btn-secondary" id="btnCancelar">Cancelar</button>
        <button type="submit" class="btn btn-primary" id="btnProcesar">Guardar</button>
    </div>
     </form>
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
<script>
    $(document).on('input', 'input[type="text"]', function() {

    this.value = this.value.toLocaleUpperCase('es-CL');

});
</script>

<script>

const extensiones = <?= json_encode($lista_extensiones); ?>;

console.log(extensiones);
$('#n_cuenta').on('change', function() {

    let select = $('#id_tipo_archivo');

    select.html('<option selected disabled>Seleccionar extensión</option>');

    extensiones.forEach(function(item) {

        select.append(`
            <option value="${item.extension}">
                ${item.extension.toUpperCase()}
            </option>
        `);

    });

});
</script>
<script>
    /*
$('#id_tipo_archivo').on('change', function () {

    let extension_id = $(this).val();
    let cuenta_id    = $('#n_cuenta').val();
    let banco_id    = $('#banco_id').val();

    console.log('Extensión:', extension_id);
    console.log('Cuenta:', cuenta_id);
    console.log('Banco:', banco_id);

   $.ajax({

    url: "<2?= base_url('configuracion_cartola/buscar_configuracion'); ?>",
    type: "POST",
    dataType: "json",

    data: {
        id_banco: $('#banco_id').val(),
        n_cuenta_banco: $('#n_cuenta').val(),
        tipo_archivo: $('#id_tipo_archivo').val()
    },

    success: function(response) {
        
        console.log(response);
       
       // const cabecera = JSON.parse(response.data.cabecera_json);
      //  const movimiento = JSON.parse(response.data.movimiento_json);

        //console.log(obj);

     

        const cabecera = response.data.cabecera_json;
        const movimientos = response.data.movimiento_json;

        // CABECERA
        let htmlCabecera = "";

        Object.entries(cabecera).forEach(([campo, config]) => {

            htmlCabecera += `
                <div class="saldo-field">
                    <label class="saldo-label">${config.label}</label>

                    <input
                        type="text"
                        class="form-control"
                        name="cabecera[${campo}]"
                        placeholder="${config.placeholder ?? ''}"
                        value=""
                    >
                </div>
            `;
        });

        $("#conf_cabecera").html(htmlCabecera);

        // MOVIMIENTOS
        let htmlMovimientos = "";

        Object.entries(movimientos).forEach(([campo, config]) => {

            htmlMovimientos += `
                <div class="saldo-field">
                    <label class="saldo-label">${config.label}</label>

                    <input
                        type="text"
                        class="form-control"
                        name="movimientos[${campo}]"
                        placeholder="${config.placeholder ?? ''}"
                        value=""
                    >
                </div>
            `;
        });

        $("#conf_movimientos").html(htmlMovimientos);


      

        if (!response.status) {
            alert(response.message);
            return;
        }

    },

    error: function(xhr) {
        console.log(xhr.responseText);
    }

});

});*/
</script>
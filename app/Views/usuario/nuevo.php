<style>
.contenedor-formulario{
    padding:20px;
    background:#f4f6f9;
    margin-top:80px;
    max-height:700px;
    

    overflow-y:auto;

    overflow-x:auto;
}

/* CARD */
.card-menu{
    background:white;
    border-radius:20px;
    padding:30px;
    max-width:950px;
    margin:auto;
    box-shadow:0 4px 15px rgba(0,0,0,0.08);
    border:1px solid #e5e5e5;
}

/* HEADER */
.header-formulario{
    margin-bottom:30px;
    border-bottom:1px solid #ececec;
    padding-bottom:20px;
}

.header-formulario h2{
    margin:0;
    color:#2a3f54;
    font-size:28px;
}

.header-formulario p{
    margin-top:8px;
    color:#777;
    font-size:14px;
}

/* BLOQUES */
.bloque-formulario{
    background:#fafafa;
    border:1px solid #ececec;
    border-radius:18px;
    padding:25px;
    margin-bottom:25px;
}

.bloque-formulario h3{
    margin-top:0;
    margin-bottom:20px;
    color:#2a3f54;
    font-size:20px;
}

/* GRID */
.grid-form{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

.full-width{
    grid-column:1 / -1;
}

/* FORM */
.form-group{
    display:flex;
    flex-direction:column;
}

.form-group label{
    margin-bottom:8px;
    font-weight:600;
    color:#444;
}

.input{
    padding:13px 15px;
    border:1px solid #dcdcdc;
    border-radius:12px;
    font-size:14px;
    transition:0.2s;
    background:white;
}

.input:focus{
    outline:none;
    border-color:#2a3f54;
    box-shadow:0 0 0 3px rgba(42,63,84,0.10);
}

/* BOTONES */
.acciones-formulario{
    margin-top:35px;
    display:flex;
    justify-content:flex-end;
    gap:12px;
}

.btn{
    padding:12px 18px;
    border-radius:12px;
    text-decoration:none;
    font-weight:600;
    border:none;
    cursor:pointer;
    transition:0.2s;
}

.btn-volver{
    background:#ececec;
    color:#333;
}

.btn-volver:hover{
    background:#dcdcdc;
}

.btn-guardar{
    background:#2a3f54;
    color:white;
}

.btn-guardar:hover{
    transform:translateY(-1px);
    opacity:0.95;
}

.btn-buscar{
    background:#17a2b8;
    color:white;
}

.btn-buscar:hover{
    opacity:0.95;
}

/* RESPONSIVE */
@media(max-width:768px){

    .grid-form{
        grid-template-columns:1fr;
    }

}
</style>

<div class="contenedor-formulario">

    <div class="card-menu">

        <div class="header-formulario">
            <div>
                <h2>👤 Nuevo Usuario</h2>
                <p>Complete la información para registrar un nuevo usuario</p>
            </div>
        </div>

        <form action="<?= base_url('usuario/buscar_usuario') ?>" method="POST">

            <!-- BUSQUEDA RUT -->
            <div class="bloque-formulario">

                <h3>🔎 Buscar Usuario por RUT</h3>

                <div class="grid-form">

                    <div class="form-group">
                        <label>Rut (sin dígito verificador)</label>

                        <input 
                            type="number"
                            name="rut"
                            class="input"
                            placeholder="Ej: 12345678"
                        >
                    </div>

                    <div class="form-group" style="justify-content:end;display:flex;">
                        
                        <button 
                            type="submit"
                            class="btn btn-buscar"
                        >
                            🔍 Buscar Usuario
                        </button>

                    </div>

                </div>

            </div>
            <?php if(!empty($datos_usuario)){
                //var_dump($datos_usuario);
            } ?>
            </form>
            <form action="<?= base_url('usuario/guardar') ?>" method="POST">
            <!-- DATOS USUARIO -->
            <div class="bloque-formulario">

                <h3>📋 Datos del Usuario</h3>

                <div class="grid-form">

                    <div class="form-group">
                        <label>Nombre Completo</label>

                        <input 
                            type="text" 
                            name="nombre" 
                            class="input"
                            placeholder="Ej: Juan Pérez"
                            style="text-transform:uppercase;"
                            required
                        >
                    </div>
                    <div class="form-group">
                        <label>Fecha Ingreso</label>

                        <input 
                            type="date" 
                            name="fecha_ingreso" 
                            class="input"
                            value="<?= date('Y-m-d') ?>"
                            readonly
                            required
                        >
                    </div>
                     <div class="form-group">
                        <label>Correo electronico</label>

                        <input 
                            type="email" 
                            name="email" 
                            class="input"
                            required
                        >
                    </div>
                    <div class="form-group">
                        <label>Rut sin digito Verificador</label>

                        <input 
                            type="number" 
                            name="rut" 
                            class="input"
                            placeholder="Ej: 12345678"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Estado</label>

                        <select name="estado" class="input" required>
                            <option value="a">Activo</option>
                            <option value="i">Inactivo</option>
                        </select>
                    </div>

                    <div class="form-group full-width">
                        <label>Perfil</label>

                        <select name="perfil_id" class="input" required>

                            <option value="">
                                Seleccione un Perfil
                            </option>

                            <?php foreach($perfiles as $p): ?>

                                <option value="<?= $p['id'] ?>">
                                    <?= $p['name'] ?>
                                </option>

                            <?php endforeach; ?>

                        </select>
                    </div>

                </div>

            </div>

            <!-- BOTONES -->
            <div class="acciones-formulario">

                <a href="<?= base_url('usuario') ?>" class="btn btn-volver">
                    ← Volver
                </a>

                <button type="submit" class="btn btn-guardar">
                    💾 Guardar Usuario
                </button>

            </div>

        </form>

    </div>

</div>
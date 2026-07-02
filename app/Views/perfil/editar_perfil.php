<style>
    .contenedor-formulario{
    padding:20px;
    background:#f4f6f9;
    margin-top:80px;
}

.card-menu{
    background:white;
    border-radius:20px;
    padding:30px;
    max-width:900px;
    margin:auto;
    box-shadow:0 4px 15px rgba(0,0,0,0.08);
    border:1px solid #e5e5e5;
}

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

.grid-form{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

.full-width{
    grid-column:1 / -1;
}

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
    background:#fafafa;
}

.input:focus{
    outline:none;
    border-color:#2a3f54;
    background:white;
    box-shadow:0 0 0 3px rgba(42,63,84,0.10);
}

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
</style>

<div class="contenedor-formulario">

    <div class="card-menu">

        <div class="header-formulario">
            <div>
                <h2>📂 Editar Perfil</h2>
                <p>Complete la información para Editar Perfil</p>
            </div>
        </div>
        
       <form action="<?= base_url('perfil/actualizar/'.$campos_perfil[0]['id']) ?>" method="POST">

                <div class="form-group">
                    <label>Nombre del Perfil</label>
                    <input 
                        type="text" 
                        name="name" 
                        class="input"
                        placeholder="Ej: Administración"
                        value="<?= $campos_perfil[0]['name']; ?>"
                        required
                    >
                </div>
               
               
            <div class="acciones-formulario">

                <a href="<?= base_url('perfil/index') ?>" class="btn btn-volver">
                    ← Volver
                </a>

                <button type="submit" class="btn btn-guardar">
                    💾 Guardar Perfil
                </button>

            </div>

        </form>

    </div>

</div>
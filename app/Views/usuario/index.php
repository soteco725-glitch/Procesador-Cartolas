<style>

.table-scroll{

    /*max-height:600px;*/
    max-height:650px;

    overflow-y:auto;

    overflow-x:auto;

    border:1px solid #ddd;

    border-radius:8px;
}

/* HEADER FIJO */
.table-scroll thead th{

    position:sticky;

    top:0;

    background:#2A3F54;

    color:#fff;

    z-index:10;
}

/* MEJOR ESPACIADO */
.table td,
.table th{

    vertical-align:middle !important;
    white-space:nowrap;
}

</style>

<div class="x_panel" style="height:100%;">

    <div class="x_title">

        <h2 style="font-size:20px !important;">
            Lista de Usuarios
        </h2>
      
        <div class="clearfix"></div>

    </div>
    <div >

       
        <a 
            href="<?= base_url('usuario/nuevo_usuario') ?>"
            style="
                display:inline-block;
                padding:10px 15px;
                background:#2a3f54;
                color:white;
                text-decoration:none;
                border-radius:10px;
                font-weight:bold;
                margin-left:18px;
            "
        >
            ➕ Nuevo Usuario
        </a>
      

    </div>
    

    <div class="x_content">

        <div class="table-scroll">

            <table class="table table-striped table-bordered">

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Login</th>     
                        <th>Perfil</th>                                  
                        <th>Creado</th>
                        <th>Modificado</th>
                        <th>Editar</th>
                        <th>Eliminar</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if(!empty($lista_usuarios)): ?>

                        <?php foreach($lista_usuarios as $usuarios): ?>

                            <tr>

                                <td>
                                    <?= $usuarios['id'] ?>
                                </td>
                                <td>
                                    <?= $usuarios['name'] ?>
                                </td>
                                <td>
                                    <?= $usuarios['login'] ?>
                                </td>
                                <td>
                                    <?= $usuarios['perfil'] ?>
                                </td>                                
                                <td>
                                    <?= $usuarios['created'] ?>
                                </td>
                                <td>
                                    <?= $usuarios['updated'] ?>
                                </td>                               
                                <td>
                                    <a href="<?= base_url('perfil/editar/'.$usuarios['id']) ?>">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                </td>
                                 <td>
                                    <a href="<?= base_url('perfil/eliminar/'.$usuarios['id']) ?>"
                                        onclick="return confirm('¿Desea eliminar este perfil?')"
                                    >
                                        <i class="fa fa-trash"></i>
                                    </a>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="6">

                                No existen perfiles registrados

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>
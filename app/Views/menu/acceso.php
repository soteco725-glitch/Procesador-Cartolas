<style>
    .border{
        border-bottom:1px solid #2a3f54;
    }
    .background-color{
       background-color:#2a3f54;
    }
    .white{
        color:white;
    }
</style>
<h1>Menu <?= $nombre_menu; ?></h1>
<div style="width:100%; margin-top:20px;">

    <!-- 🔴 NO ASIGNADOS -->
    <div style="
        display:inline-block;
        vertical-align:top;
        width:49%;
        background:#fff;
        border:1px solid #ddd;
        border-radius:10px;
        padding:15px;
        box-sizing:border-box;
        max-height:700px;
        overflow-y:auto;
    ">
        <h3>Perfiles no asignados</h3>

        <?php if (!empty($perfilesno_asignados)): ?>
            <table 
                    width="100%" 
                    cellpadding="8"
                    style="
                        border-spacing:0;
                        border-radius:20px;
                        overflow:hidden;
                        border:1px solid #2a3f54;
                    "
                >
                <thead class="border background-color">
                    <tr class="border">
                        <th class="border white">ID</th>
                        <th class="border white">Nombre</th>
                        <th class="border white">Acción</th>
                    </tr>
                </thead>

                <tbody class="border">
                    <?php foreach ($perfilesno_asignados as $p): ?>
                        <tr class="border">
                            <td class="border"> <?= $p['id'] ?></td>
                            <td class="border"><?= $p['name'] ?></td>
                            <td class="border">
                                <a href="<?= base_url('menu/asignar_perfil/'.$id_menu.'/'.$p['id']) ?>">
                                    ➕ Asignar
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No hay perfiles disponibles</p>
        <?php endif; ?>
    </div>

    <!-- 🟢 ASIGNADOS -->
    <div style="
        display:inline-block;
        vertical-align:top;
        width:49%;
        background:#fff;
        border:1px solid #ddd;
        border-radius:10px;
        padding:15px;
        box-sizing:border-box;
        max-height:700px;
        overflow-y:auto;
    ">
        <h3>Perfiles asignados</h3>

        <?php if (!empty($perfiles_asignados)): ?>
         <table 
                    width="100%" 
                    cellpadding="8"
                    style="
                        border-spacing:0;
                        border-radius:20px;
                        overflow:hidden;
                        border:1px solid #2a3f54;
                    "
                >
                <thead class="border background-color" >
                    <tr class="border">
                        <th class="border white">ID</th>
                        <th class="border white">Nombre</th>
                        <th class="border white">Acción</th>
                    </tr>
                </thead>

                <tbody class="border">
                    <?php foreach ($perfiles_asignados as $p): ?>
                        <tr class="border">
                            <td class="border"><?= $p['id'] ?></td>
                            <td class="border"><?= $p['name'] ?></td>
                            <td class="border">
                                <a href="<?= base_url('menu/quitar_perfil/'.$p['id_menu_perfil']) ?>">
                                    ❌ Quitar
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No hay perfiles asignados</p>
        <?php endif; ?>
    </div>

</div>
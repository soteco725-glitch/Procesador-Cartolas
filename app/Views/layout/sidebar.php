

<div class="col-md-3 left_col">

    <div class="left_col scroll-view">

        <div class="clearfix"></div>

        <br>

        <div class="profile clearfix" style="margin-top:20px; display:flex; align-items:center; gap:15px;">

            <div class="profile_pic" 
                style="
                    width:60px;
                    height:60px;
                    border-radius:50%;
                    background:#2a3f54;
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    border:2px solid #3f5873;
                "
            >

                <i 
                    class="fa fa-user"
                    style="
                        color:#fff;
                        font-size:28px;
                    "
                ></i>

            </div>

            <div class="profile_info">

                <span style="color:#ccc; font-size:12px;">
                    Bienvenido
                </span>

                <h2 style="margin:0; color:#fff;">
                    <?= session('login') ?>
                </h2>

            </div>

        </div>

        <br>

        <div
            id="sidebar-menu"
            class="main_menu_side hidden-print main_menu"
        >

            <div class="menu_section">

                <h3>
                    General
                </h3>

                <ul class="nav side-menu">

                    <?php foreach($menus as $menu): ?>

                      <li>

                        <?php if(!empty($menu['hijos'])): ?>

                            <a href="javascript:void(0);" class="menu-toggle">

                                <i class="fa fa-folder"></i>

                                <?= $menu['name'] ?>

                                <span class="fa fa-chevron-down"></span>

                            </a>

                            <ul class="nav child_menu" style="display:none;">

                                <?php foreach($menu['hijos'] as $hijo): ?>

                                    <li>

                                        <a href="<?= base_url($hijo['controlador'].'/'.$hijo['accion']) ?>">

                                            <?= $hijo['name'] ?>

                                        </a>

                                    </li>

                                <?php endforeach; ?>

                            </ul>

                        <?php else: ?>

                            <a href="<?= base_url($menu['controlador'].'/'.$menu['accion']) ?>">

                                <i class="fa fa-circle"></i>

                                <?= $menu['name'] ?>

                            </a>

                        <?php endif; ?>

                    </li>

                    <?php endforeach; ?>
                    <li class="logout-item">
                        <a 
                            href="<?= base_url('login/salir') ?>"
                            onclick="return confirm('¿Seguro que deseas cerrar sesión?')"
                        >

                            <i class="fa fa-power-off"></i>

                            <span>
                                Cerrar sesión
                            </span>

                        </a>

                    </li>
                </ul>

            </div>

        </div>

    </div>

</div>
<script>

document.addEventListener('DOMContentLoaded', function () {

    const toggles = document.querySelectorAll('.menu-toggle');

    toggles.forEach(function(toggle){

        toggle.addEventListener('click', function(){

            const submenu = this.nextElementSibling;

            if(submenu.style.display === 'block'){

                submenu.style.display = 'none';

            } else {

                submenu.style.display = 'block';

            }

        });

    });

});

</script>

<script>

document.addEventListener('DOMContentLoaded', function () {

    // SUBMENUS
    const toggles = document.querySelectorAll('.menu-toggle');

    toggles.forEach(function(toggle){

        toggle.addEventListener('click', function(){

            const submenu = this.nextElementSibling;

            submenu.classList.toggle('submenu-open');

        });

    });

    // SIDEBAR
    const menuToggle = document.getElementById('menu_toggle');

    menuToggle.addEventListener('click', function(e){

        e.preventDefault();

        const body = document.body;

        if(body.classList.contains('nav-md')){

            body.classList.remove('nav-md');

            body.classList.add('nav-sm');

        } else {

            body.classList.remove('nav-sm');

            body.classList.add('nav-md');

        }

    });

});

</script>
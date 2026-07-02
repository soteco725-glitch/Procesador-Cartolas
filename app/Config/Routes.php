<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
//$routes->get('/', 'Home::index');

/////////////////////////////////////////////////////////////////
///////////////RUTAS DE INGRESO//////////////////////////

$routes->get('/', 'Login::index');

$routes->post('login/auth','Login::auth');

$routes->get('dashboard','Login::dashboard');

$routes->get('login/salir', 'Login::salir');

////////////////////////////////////////////////////////////////////////
//////////////RUTAS DEL CRUD DE MENU /////////////////////////////////////
$routes->get('menu/index', 'Menu::index');

$routes->get('menu/acceso/(:num)', 'Menu::acceso/$1');

$routes->get('menu/asignar_perfil/(:num)/(:num)','Menu::asignar_perfil/$1/$2');

$routes->get('menu/quitar_perfil/(:num)','Menu::quitar_perfil/$1');

$routes->get('menu/nuevo_menu','Menu::nuevo_menu');

$routes->post('menu/guardar', 'Menu::guardar');

$routes->get('menu/editar/(:num)', 'Menu::editar_menu/$1');

$routes->post('menu/actualizar/(:num)', 'Menu::actualizar/$1');

$routes->get('menu/eliminar/(:num)', 'Menu::eliminar_menu/$1');

//////////////////////////////////////////////////////////////////////
//////////////RUTAS CRUD PERFILES /////////////////////////////////////
$routes->get('perfil', 'Perfil::index');

$routes->get('perfil/index', 'Perfil::index');

$routes->get('perfil/nuevo_perfil','Perfil::nuevo');

$routes->post('perfil/guardar', 'Perfil::guardar');

$routes->get('perfil/editar/(:num)', 'Perfil::editar_perfil/$1');

$routes->post('perfil/actualizar/(:num)', 'Perfil::actualizar/$1');

$routes->get('perfil/eliminar/(:num)', 'Perfil::eliminar_perfil/$1');

///////////////////////////////////////////////////////////////////////
/////////////RUTAS CRUD USUARIOS /////////////////////////////////////
$routes->get('usuario/index', 'Usuario::index');

$routes->get('usuario/nuevo_usuario', 'Usuario::nuevo_usuario');

$routes->post('usuario/buscar_usuario', 'Usuario::nuevo_usuario');

$routes->post('usuario/guardar', 'Usuario::guardar');

///////////////////////////////////////////////////////////////////////
/////////////RUTAS CRUD PROCESAR CARTOLAS/////////////////////////////////////
$routes->get('Procesador_cartolas/index', 'Procesador_cartolas::index');

$routes->post('procesador_cartolas/n_cuentas', 'Procesador_cartolas::n_cuentas');

$routes->post('procesador_cartolas/n_cuentas', 'Procesador_cartolas::n_cuentas');

$routes->post('obtener_configuracion/obtener_configuracion', 'Procesador_cartolas::obtener_configuracion');
///////////////////////////////////////////////////////////////////////
/////////////RUTAS  CARTOLAS BANCO BICE/////////////////////////////////////
$routes->post('procesador_cartolas/importar_cartola', 'Procesador_cartolas::importar_cartola');

$routes->get('Previsualizar_importancion_xlsx/mostrar_cartola_procesada/(:num)', 'Procesador_cartolas::previsualizar_cartola_xlsx_banco/$1');

$routes->post('procesador_cartolas/accion_xlsx_banco', 'Procesador_cartolas::accion_xlsx_banco');

$routes->get('Procesador_cartolas/detalle_xlsx_banco/(:num)', 'Procesador_cartolas::detalle_xlsx_banco/$1');

$routes->post('procesador_cartolas/actualizar_cabecera_cartola', 'Procesador_cartolas::actualizar_cabecera_cartola');

///////////////////////////////////////////////////////////////////////
/////////////RUTAS  CARTOLAS BANCO ITAU/////////////////////////////////////
$routes->get('Procesador_cartolas/descargar_xlsx_banco/(:num)', 'Procesador_cartolas::descargar_xlsx_banco/$1');
$routes->get('Procesador_cartolas/guardar_flexline/(:num)', 'Procesador_cartolas::guardar_flexline/$1');
//////////////////////////////////////////////////////////////////////////////////////////////////////////
/////////////LISTADO DE CARTOLAS ////////////////////////////////
$routes->get('Procesador_cartolas/listado_cartolas', 'Procesador_cartolas::listado_cartolas');

$routes->get('Configurador_cartola/crear', 'Configurador_cartola::crear');

$routes->post('guardar_configuracion_cartola/guardar_configuracion_cartola', 'Configurador_cartola::guardar_configuracion_cartola');

$routes->get('Configurador_cartola/listado_configuracion_cartola', 'Configurador_cartola::listado_configuracion_cartola');

$routes->get('Configurador_cartola/detalle_configuracion_cartolas/(:num)', 'Configurador_cartola::detalle_configuracion_cartolas/$1');

$routes->get('Configurador_cartola/eliminar_configuracion_cartolas/(:num)', 'Configurador_cartola::eliminar_configuracion_cartolas/$1');

$routes->get('Configurador_cartola/editar_configuracion_cartolas/(:num)', 'Configurador_cartola::editar_configuracion_cartolas/$1');

$routes->post('Configurador_cartola/actualizar_configuracion_cartola', 'Configurador_cartola::actualizar_configuracion_cartolas');

$routes->post('configuracion_cartola/buscar_configuracion','Configurador_cartola::buscar_configuracion');

$routes->get('Procesador_cartolas/leer_archivo_txt', 'Procesador_cartolas::leer_archivo_txt');
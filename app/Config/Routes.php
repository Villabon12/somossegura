<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('about-us', 'Home::about');
$routes->get('blog', 'Home::Blog');
$routes->get('contact-us', 'Home::Contact');
$routes->get('spa', 'Home::Spa');

$routes->get('pilate', 'Home::Pilate');

$routes->get('legal', 'Home::legal');
$routes->get('detalle/(:num)', 'Home::detalle_blog/$1');
$routes->get('recordar', 'Home::recordar');
$routes->get('recordarWhatsApp', 'Home::recordarWhatsApp');

$routes->post('enviarFormulario', 'Home::enviarFormulario');
$routes->post('enviarComentario', 'Home::enviarComentario');


$routes->get('login', 'Login::index');
$routes->get('registro', 'Login::registrar');
$routes->get('verificacion/(:segment)', 'Login::asignar/$1');

$routes->post('asignar-password', 'Login::procesarAsignarContrasena');
$routes->post('registrarUsuario', 'Login::registrarUsuario');
$routes->post('validaAcceso', 'Login::validaAcceso');
$routes->get('logout', 'Login::session_dest');

$routes->post('webhook', 'Home::webhook');

// Dashboard (protegido)
$routes->group('dashboard', ['filter' => 'auth'], function ($routes) {
    $routes->get('', 'Dashboard::index');
    $routes->get('perfil', 'Dashboard::perfil');
    $routes->get('perfil/seguridad', 'Dashboard::seguridad');

    $routes->post('actualizarPerfil', 'Dashboard::actualizarPerfil');
    $routes->post('upload_images', 'Dashboard::upload_images');
    $routes->post('cambiarContrasena', 'Dashboard::cambiarContrasena');
});

//Módulo admin
$routes->group('admin', ['filter' => 'auth'], function ($routes) {
    $routes->get('clientes/hoy', 'Clientes\Index::hoy');
    $routes->get('metrica/(:any)/(:any)', 'Admin\Index::metrica/$1/$2');

    $routes->get('usuarios', 'Usuarios\Index::index');
    $routes->post('usuario/listado', 'Usuarios\Index::listado');
    $routes->post('usuario/guardar', 'Usuarios\Index::guardar');
    $routes->post('usuario/eliminar', 'Usuarios\Index::eliminar');
    $routes->post('usuario/roles-disponibles', 'Usuarios\Index::obtenerRolesDisponibles');
});

// Módulo Clientes
$routes->group('clientes', ['filter' => 'auth'], function ($routes) {
    $routes->get('', 'Clientes\Index::index');
    $routes->post('listado', 'Clientes\Index::listado');
    $routes->post('guardar', 'Clientes\Index::guardar');
    $routes->post('eliminar', 'Clientes\Index::eliminar');
    $routes->post('listado-select', 'Clientes\Index::listadoSelect');
});

$routes->group('billetera', ['filter' => 'auth'], function ($routes) {
    $routes->get('recargar-cliente', 'Clientes\Billetera::index');
    $routes->get('comprar', 'Clientes\Billetera::cliente');
    $routes->get('mis-clases', 'Clientes\Billetera::clases');

    $routes->get('metodos-pago', 'Clientes\Billetera::getPaymentMethods');
    $routes->post('recargar', 'Clientes\Billetera::recargar');
    $routes->post('recargar-cliente', 'Clientes\Billetera::recargarCliente');
    $routes->post('comprar-clase', 'Clientes\Billetera::comprarClase');

    $routes->post('listado', 'Clientes\Billetera::listado');
    $routes->get('historial', 'Clientes\Billetera::historial');
    $routes->get('saldo', 'Clientes\Billetera::saldo');
    $routes->get('transacciones', 'Clientes\Billetera::transacciones');

    $routes->get('servicios-compra', 'Clientes\Billetera::serviciosCompra');
    $routes->get('clases-disponibles', 'Clientes\Billetera::clasesDisponibles');
    $routes->get('historial-redenciones', 'Clientes\Billetera::historialRedenciones');
    $routes->get('paquetes-disponibles', 'Clientes\Billetera::paquetesDisponibles');

    $routes->get('transferencia', 'Clientes\Venta::transferencia');
    $routes->post('transferencias/listado', 'Clientes\Venta::listado');
    $routes->post('transferencias/aprobar', 'Clientes\Venta::aprobar');
    $routes->post('transferencias/rechazar', 'Clientes\Venta::rechazar');
});

$routes->group('venta', ['filter' => 'auth'], function ($routes) {
    $routes->get('', 'Clientes\Venta::index');
    $routes->get('listar-servicios', 'Clientes\Venta::listarServicios');
    $routes->post('listado-clientes', 'Clientes\Venta::listadoClientes');
    $routes->get('historial-compras', 'Clientes\Venta::historialCompras');
    $routes->post('vender-clase', 'Clientes\Venta::venderClase');
});

$routes->group('barre', ['filter' => 'auth'], function ($routes) {
    $routes->get('', 'Barre\Index::index');

    $routes->post('listado', 'Barre\Index::listado');
    $routes->post('guardar', 'Barre\Index::guardar');
    $routes->post('eliminar', 'Barre\Index::eliminar');

    $routes->get('reservas', 'Barre\Clase::index');
    $routes->get('clase/disponibles', 'Barre\Clase::disponibles'); // Endpoint JSON para FullCalendar
    $routes->post('clase/reservar', 'Barre\Clase::reservar');      // Crear reserva
    $routes->get('clase/proximas', 'Barre\Clase::proximas');
    $routes->get('clase/misClases', 'Barre\Clase::misClases');
    $routes->post('clase/cancelarReserva', 'Barre\Clase::cancelarReserva');
    $routes->get('clase/gestion', 'Barre\Clase::gestionar');
    $routes->post('clase/listar', 'Barre\Clase::listar');
    $routes->get('clase/calendarioAdmin', 'Barre\Clase::calendarioAdmin');
    $routes->get('clase/asistentes', 'Barre\Clase::asistentes');

    $routes->get('instructor', 'Barre\Instructor::clases');
    $routes->get('instructor/misClases', 'Barre\Instructor::misClases');
    $routes->get('instructor/asistentes', 'Barre\Instructor::asistentes');
    $routes->get('instructor/listarInstructores', 'Barre\Instructor::listarInstructores');

    $routes->get('reservas/crear', 'Barre\Vendedor::index');
    $routes->post('reservas/buscarCliente', 'Barre\Vendedor::buscarCliente');
});

$routes->group('instructor', ['filter' => 'auth'], function ($routes) {
    $routes->get('', 'Barre\Instructor::index');

    $routes->post('listado', 'Barre\Instructor::listado');
    $routes->post('guardar', 'Barre\Instructor::guardar');
    $routes->post('eliminar', 'Barre\Instructor::eliminar');

    $routes->post('horarios', 'Barre\Instructor::horarios');
    $routes->post('serviciosDisponibles', 'Barre\Instructor::serviciosDisponibles');
    $routes->post('crearHorario', 'Barre\Instructor::crearHorario');
    $routes->post('eliminarHorario', 'Barre\Instructor::eliminarHorario');
});

$routes->group('caja', ['filter' => 'auth'], function ($routes) {
    $routes->get('', 'Caja\Index::index');

    $routes->get('listar-cajas', 'Caja\Index::listarCajas');
    $routes->post('abrir', 'Caja\Index::abrirCaja');
    $routes->post('entregar', 'Caja\Index::entregarCaja');
    $routes->post('cerrar', 'Caja\Index::cerrarCaja');
    $routes->get('resumen-dia', 'Caja\Index::resumenDia');
    $routes->get('historial-movimientos', 'Caja\Index::historialMovimientos');
    $routes->get('historial-completo', 'Caja\Index::historialCajaCompleto');
    $routes->get('historial-ventas-hoy', 'Caja\Index::historialVentasHoy');

    $routes->post('cajas-abiertas', 'Caja\Index::cajasAbiertas');

    $routes->get('reportes', 'Caja\Reportes::index');
    $routes->post('reportes/cierreCaja', 'Caja\Reportes::cierreCaja');
});

$routes->group('clases', ['filter' => 'auth'], function ($routes) {
    $routes->get('', 'Barre\Clase::gestionar');
    $routes->post('listado', 'Barre\Clase::listado');
    $routes->get('detalle/(:num)', 'Barre\Clase::detalle/$1');
    $routes->post('instructores', 'Barre\Clase::instructores');
    $routes->post('guardar', 'Barre\Clase::guardar');
    $routes->post('crear-clase-privada', 'Barre\Clase::crearClasePrivada');
    $routes->post('eliminar', 'Barre\Clase::eliminar');
});

$routes->group('salon', ['filter' => 'auth'], function ($routes) {
    $routes->get('', 'Salon\Index::index');
    $routes->post('listado', 'Salon\Index::listado');
    $routes->post('guardar', 'Salon\Index::guardar');
    $routes->post('eliminar', 'Salon\Index::eliminar');
    $routes->get('especialidades', 'Salon\Index::especialidades');
    $routes->get('servicios-especialidades/(:num)', 'Salon\Index::especialidadesServicio/$1');

    $routes->get('reservas', 'Salon\Bookings::cliente');
    $routes->get('reservas/calendario', 'Salon\Index::calendarioSalon');
    $routes->get('productos', 'Salon\Products::index');
    $routes->post('productos/listado', 'Salon\Products::listado');
    $routes->post('productos/guardar', 'Salon\Products::guardar');
    $routes->post('productos/eliminar', 'Salon\Products::eliminar');

    $routes->get('inventario/entrada', 'Salon\Inventory::entrada');
    $routes->post('inventario/guardarEntrada', 'Salon\Inventory::guardarEntrada');

    $routes->get('agendar', 'Salon\Bookings::index');
    $routes->post('bookings/reservarCita', 'Salon\Bookings::reservarCita');
    $routes->post('bookings/buscarCliente', 'Salon\Bookings::buscarCliente');
    $routes->get('bookings/serviciosDisponibles', 'Salon\Bookings::serviciosDisponibles');
    $routes->post('bookings/profesionalesDisponibles', 'Salon\Bookings::profesionalesDisponibles');
    $routes->post('bookings/horariosDisponibles', 'Salon\Bookings::horariosDisponibles');

    $routes->get('staff', 'Salon\Staff::index');
    $routes->post('staff/listado', 'Salon\Staff::listado');
    $routes->post('staff/guardar', 'Salon\Staff::guardar');
    $routes->post('staff/eliminar', 'Salon\Staff::eliminar');
    $routes->get('staff-especialidades/(:any)', 'Salon\Staff::staffEspecialidades/$1');

    $routes->get('mis-citas', 'Salon\Bookings::citas'); 
    $routes->post('bookings/misCitas', 'Salon\Bookings::misCitas');
    $routes->get('bookings/detalleCita/(:num)', 'Salon\Bookings::detalleCita/$1');
    $routes->post('bookings/cancelarCita', 'Salon\Bookings::cancelarCita');
    $routes->get('bookings/citasPendientes/(:any)', 'Salon\Bookings::citasPendientes/$1');

    $routes->get('ventas', 'Salon\Sale::index'); // carga la vista
    $routes->get('sales/productos', 'Salon\Sale::listarProductos');
    $routes->get('sales/servicios', 'Salon\Sale::listarServicios');
    $routes->post('sales/vender', 'Salon\Sale::vender');
    $routes->post('sales/obtenerCategoriasServicios', 'Salon\Sale::obtenerCategoriasServicios');
});

$routes->group('campana', ['filter' => 'auth'], function ($routes) {
    $routes->get('cupones', 'Campana\Index::index');
    $routes->post('cupones/listado', 'Campana\Index::listado');
    $routes->post('cupones/guardar', 'Campana\Index::guardar');
    $routes->post('cupones/eliminar', 'Campana\Index::eliminar');
    $routes->post('cupones/validar', 'Campana\Index::validarCupon');
    $routes->post('cupones/validarCuponCarrito', 'Campana\Index::validarCuponCarrito');
});
<!DOCTYPE html>
<html lang="en" data-layout="hoverview">

<head>

	<!-- Meta Tags -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title><?= $title ?> - CasaMume</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="author" content="CasaMume">
	<meta name="robots" content="index, follow">

	<!-- Favicon -->
	<link rel="icon" type="image/png" href="<?= base_url('assets/favicon/favicon-96x96.png') ?>" sizes="96x96" />
	<link rel="icon" type="image/svg+xml" href="<?= base_url('assets/favicon/favicon.svg') ?>" />
	<link rel="shortcut icon" href="<?= base_url('assets/favicon/favicon-96x96.png') ?>" />
	<link rel="apple-touch-icon" sizes="180x180" href="<?= base_url('assets/favicon/apple-touch-icon.png') ?>" />
	<meta name="apple-mobile-web-app-title" content="CasaMume" />
	<link rel="manifest" href="<?= base_url('assets/favicon/site.webmanifest') ?>" />

	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="<?= base_url('assets/dashboard/css/bootstrap.min.css') ?>">

	<!-- Tabler Icon CSS -->
	<link rel="stylesheet" href="<?= base_url('assets/dashboard/plugins/tabler-icons/tabler-icons.min.css') ?>">

	<!-- Simplebar CSS -->
	<link rel="stylesheet" href="<?= base_url('assets/dashboard/plugins/simplebar/simplebar.min.css') ?>">

	<!-- Datatable CSS -->
	<link rel="stylesheet"
		href="<?= base_url('assets/dashboard/plugins/datatables/css/dataTables.bootstrap5.min.css') ?>">

	<!-- Daterangepicker CSS -->
	<link rel="stylesheet" href="<?= base_url('assets/dashboard/plugins/daterangepicker/daterangepicker.css') ?>">
	<link rel="stylesheet" href="<?= base_url('assets/dashboard/plugins/select2/css/select2.min.css') ?>">

	<!-- Main CSS -->
	<link rel="stylesheet" href="<?= base_url('assets/dashboard/css/style.css') ?>" id="app-style">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
	<link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css' rel='stylesheet' />

	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.default.min.css">
	<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>

</head>

<body data-page="<?= $body ?>">
	<script>
		window.currentUser = {
			roles: <?= json_encode($role_ids) ?>,
			user_token: '<?= $user_token ?>'
		};

		function hasRole(roles) {
			if (!Array.isArray(roles)) roles = [roles];
			return window.currentUser.roles.some(r => roles.includes(parseInt(r)));
		}
	</script>
	<!-- Begin Wrapper -->
	<div class="main-wrapper">

		<!-- Topbar Start -->
		<header class="navbar-header">
			<div class="page-container topbar-menu">
				<div class="d-flex align-items-center gap-2">

					<!-- Logo -->
					<a href="#" class="logo">

						<!-- Logo Normal -->
						<span class="logo-light">
							<span class="logo-lg"><img src="<?= base_url('assets/dashboard/img/CACAO_5.webp') ?>"
									alt="logo"></span>
							<span class="logo-sm"><img src="<?= base_url('assets/dashboard/img/CACAO_6.webp') ?>"
									alt="small logo"></span>
						</span>
					</a>

					<!-- Sidebar Mobile Button -->
					<a id="mobile_btn" class="mobile-btn" href="#sidebar">
						<i class="ti ti-menu-deep fs-24"></i>
					</a>

					<button class="sidenav-toggle-btn btn border-0 p-0" id="toggle_btn2">
						<i class="ti ti-arrow-bar-to-right"></i>
					</button>
				</div>

				<div class="d-flex align-items-center">
					<!-- Minimize -->
					<div class="header-item">
						<div class="dropdown me-2">
							<a href="javascript:void(0);" class="btn topbar-link btnFullscreen"><i
									class="ti ti-maximize"></i></a>
						</div>
					</div>
					<!-- Minimize -->
					<div class="header-line"></div>

					<!-- User Dropdown -->
					<div class="dropdown profile-dropdown d-flex align-items-center justify-content-center">
						<a href="javascript:void(0);"
							class="topbar-link dropdown-toggle drop-arrow-none position-relative"
							data-bs-toggle="dropdown" data-bs-offset="0,22" aria-haspopup="false" aria-expanded="false">
							<img src="<?= base_url($user_roles[0]->photo_perfil ? $user_roles[0]->photo_perfil : 'assets/favicon/favicon-96x96.png') ?>"
								width="38" class="rounded-1 d-flex" alt="user-image">
							<span class="online text-success"><i
									class="ti ti-circle-filled d-flex bg-white rounded-circle border border-1 border-white"></i></span>
						</a>
						<div class="dropdown-menu dropdown-menu-end dropdown-menu-md p-2">

							<div class="d-flex align-items-center bg-light rounded-3 p-2 mb-2">
								<img src="<?= base_url($user_roles[0]->photo_perfil ? $user_roles[0]->photo_perfil : 'assets/favicon/favicon-96x96.png') ?>"
									class="rounded-circle" width="42" height="42" alt="Img">
								<div class="ms-2">
									<p class="fw-medium text-dark mb-0"><?= esc($user_roles[0]->full_name) ?></p>
									<span class="d-block fs-13"><?= esc($user_roles[0]->role_name) ?></span>
								</div>
							</div>

							<!-- Item-->
							<a href="<?= base_url('dashboard/perfil') ?>" class="dropdown-item">
								<i class="ti ti-settings me-1 align-middle"></i>
								<span class="align-middle">Configuración</span>
							</a>

							<!-- Item-->
							<div class="pt-2 mt-2 border-top">
								<a href="<?= base_url('logout') ?>" class="dropdown-item text-danger">
									<i class="ti ti-logout me-1 fs-17 align-middle"></i>
									<span class="align-middle">Salir</span>
								</a>
							</div>
						</div>
					</div>

				</div>
			</div>
		</header>
		<!-- Topbar End -->

		<!-- Sidenav Menu Start -->
		<div class="sidebar" id="sidebar">

			<!-- Start Logo -->
			<div class="sidebar-logo">
				<div class="container">
					<!-- Logo Normal -->
					<a href="#" class="logo logo-normal">
						<img src="<?= base_url('assets/dashboard/img/CACAO_5.webp') ?>" alt="Logo" width="120"
							height="40">
					</a>

					<!-- Logo Small -->
					<a href="#" class="logo-small">
						<img src="<?= base_url('assets/dashboard/img/CACAO_6.webp') ?>" alt="Logo" width="40"
							height="40">
					</a>

				</div>
				<button class="sidenav-toggle-btn btn border-0 p-0 active" id="toggle_btn">
					<i class="ti ti-arrow-bar-to-left"></i>
				</button>

				<!-- Sidebar Menu Close -->
				<button class="sidebar-close">
					<i class="ti ti-x align-middle"></i>
				</button>
			</div>
			<!-- End Logo -->

			<!-- Sidenav Menu -->
			<div class="sidebar-inner" data-simplebar>
				<div id="sidebar-menu" class="sidebar-menu">
					<ul>
						<li class="menu-title"><span>Menú Principal</span></li>
						<li>
							<a href="<?= base_url('dashboard') ?>">
								<i class="ti ti-dashboard"></i><span>Inicio</span>
							</a>
						</li>

						<!-- MÓDULO CLIENTES -->
						<?php if (tieneRol([1, 2, 5, 6, 7, 11, 12], $role_ids)): ?>
							<li class="submenu">
								<a href="javascript:void(0);">
									<i class="ti ti-user-up"></i><span>Clientes</span><span class="menu-arrow"></span>
								</a>
								<ul>
									<?php if (tieneRol(12, $role_ids)): // Cliente ?>
										<li><a href="<?= base_url('billetera/mis-clases') ?>">Mis clases</a></li>
									<?php endif; ?>

									<?php if (tieneRol([1, 2, 5, 6, 7, 11], $role_ids)): // Staff / Admin ?>
										<li><a href="<?= base_url('clientes') ?>">Gestión de Clientes</a></li>
									<?php endif; ?>
								</ul>
							</li>
						<?php endif; ?>

						<!-- MÓDULO CLUB BARRE -->
						<?php if (tieneRol([1, 2, 3, 4, 5, 12], $role_ids)): ?>
							<li class="submenu">
								<a href="javascript:void(0);">
									<i class="ti ti-dance-ballroom"></i><span>Club Barre</span><span
										class="menu-arrow"></span>
								</a>
								<ul>
									<?php if (tieneRol(12, $role_ids)): // Cliente ?>
										<li><a href="<?= base_url('billetera/comprar') ?>">Comprar clase</a></li>
									<?php endif; ?>
									<?php if (tieneRol(12, $role_ids)): // Cliente ?>
										<li><a href="<?= base_url('barre/reservas') ?>">Reservar Clase</a></li>
									<?php endif; ?>

									<?php if (tieneRol([3], $role_ids)): // Instructor ?>
										<li><a href="<?= base_url('barre/instructor') ?>">Mis Clases</a></li>
									<?php endif; ?>

									<?php if (tieneRol([1, 4, 5], $role_ids)): // Agendador / Vendedor ?>
										<li><a href="<?= base_url('barre/reservas/crear') ?>">Crear Reserva</a></li>
									<?php endif; ?>

									<?php if (tieneRol([1, 2], $role_ids)): // Admin Barre / Agendador ?>
										<li><a href="<?= base_url('billetera/recargar-cliente') ?>">Recargar Clases</a></li>
										<li><a href="<?= base_url('barre') ?>">Gestionar Servicios</a></li>
										<li><a href="<?= base_url('instructor') ?>">Gestionar Instructores</a></li>
										<li><a href="<?= base_url('clases') ?>">Gestionar Clases</a></li>
									<?php endif; ?>
								</ul>
							</li>
						<?php endif; ?>

						<!-- MÓDULO PELUQUERÍA Y UÑAS -->
						<?php if (tieneRol([1, 6, 7, 8, 11, 12], $role_ids)): ?>
							<li class="submenu">
								<a href="javascript:void(0);">
									<i class="ti ti-scissors"></i><span>Salón</span><span class="menu-arrow"></span>
								</a>
								<ul>
									<?php if (tieneRol(12, $role_ids)): // Cliente ?>
										<li><a href="<?= base_url('salon/reservas') ?>">Agendar Cita</a></li>
									<?php endif; ?>

									<?php if (tieneRol([1, 8, 12], $role_ids)): // Peluquero, Manicurista, Pedicurista ?>
										<li><a href="<?= base_url('salon/mis-citas') ?>">Mis Citas</a></li>
									<?php endif; ?>

									<?php if (tieneRol([1, 7, 11], $role_ids)): // Agendador / Vendedor ?>
										<li><a href="<?= base_url('salon/agendar') ?>">Crear Cita</a></li>
										<li><a href="<?= base_url('salon/ventas') ?>">Realizar Venta</a></li>
										<li><a href="<?= base_url('salon') ?>">Gestionar Servicios</a></li>
										<li><a href="<?= base_url('salon/staff') ?>">Gestionar Profesional</a></li>
									<?php endif; ?>

									<?php if (tieneRol([1, 6], $role_ids)): // Superadmin / Admin Pelu ?>
										<!-- <li><a href="<?= base_url('salon/reportes') ?>">Reportes</a></li> -->
										<li><a href="<?= base_url('salon/productos') ?>">Inventario</a></li>
									<?php endif; ?>
								</ul>
							</li>
						<?php endif; ?>

						<!-- MÓDULO CAJA -->
						<?php if (tieneRol([1, 2, 5, 6], $role_ids)): ?>
							<li class="submenu">
								<a href="javascript:void(0);">
									<i class="ti ti-report-money"></i><span>Caja</span><span class="menu-arrow"></span>
								</a>
								<ul>
									<li><a href="<?= base_url('billetera/transferencia') ?>">Pendientes de
											transferencias</a></li>
									<li><a href="<?= base_url('caja') ?>">Operaciones de caja</a></li>
									<li><a href="<?= base_url('caja/reportes') ?>">Reportes</a></li>
								</ul>
							</li>
						<?php endif; ?>

						<!-- MÓDULO CAMPAÑAS -->
						<?php if (tieneRol([1, 2, 6], $role_ids)): ?>
							<li class="submenu">
								<a href="javascript:void(0);">
									<i class="ti ti-brand-campaignmonitor"></i><span>Campañas</span><span
										class="menu-arrow"></span>
								</a>
								<ul>
									<li><a href="<?= base_url('campana/cupones') ?>">Cupones</a></li>
								</ul>
							</li>
						<?php endif; ?>

						<!-- MÓDULO USUARIOS (solo para Superadmin y Admins) -->
						<?php if (tieneRol([1, 2, 6], $role_ids)): ?>
							<li class="submenu">
								<a href="javascript:void(0);">
									<i class="ti ti-users"></i><span>Usuarios</span><span class="menu-arrow"></span>
								</a>
								<ul>
									<li><a href="<?= base_url('admin/usuarios') ?>">Gestión de Usuarios</a></li>
									<!-- <?php if (tieneRol(1, $role_ids)): ?>
										<li><a href="<?= base_url('usuarios/roles') ?>">Roles y Permisos</a></li>
										<li><a href="<?= base_url('usuarios/configuracion') ?>">Configuración Inicial</a></li>
									<?php endif; ?> -->
								</ul>
							</li>
						<?php endif; ?>

						<!-- SEPARADOR -->
						<li class="menu-title"><span>Otros</span></li>
						<li>
							<a href="<?= base_url('logout') ?>" onclick="return confirm('¿Cerrar sesión?')">
								<i class="ti ti-logout"></i><span>Cerrar Sesión</span>
							</a>
						</li>
					</ul>
				</div>
			</div>

		</div>
		<!-- Sidenav Menu End -->
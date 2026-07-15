<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Segura 360</title>

    <!-- Favicons
    ================================================== -->
    <link rel="icon" type="image/png" href="<?= base_url('assets/inicio/favicon/favicon-32x32.png') ?>" sizes="32x32" />
    <link rel="icon" type="image/png" href="<?= base_url('assets/inicio/favicon/favicon-16x16.png') ?>" sizes="16x16" />
    <link rel="icon" type="image/svg+xml" href="<?= base_url('assets/inicio/favicon/favicon.svg') ?>" />
    <link rel="shortcut icon" href="<?= base_url('assets/inicio/favicon/favicon.ico') ?>" />
    <link rel="apple-touch-icon" sizes="180x180" href="<?= base_url('assets/inicio/favicon/apple-touch-icon.png') ?>" />
    <link rel="manifest" href="<?= base_url('assets/inicio/favicon/site.webmanifest') ?>" />


    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap"
        rel="stylesheet">

    <!-- Stylesheets -->
    <link href="<?= base_url('assets/inicio/css/font-awesome-all.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/inicio/css/flaticon.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/inicio/css/owl.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/inicio/css/bootstrap.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/inicio/css/jquery.fancybox.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/inicio/css/animate.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/inicio/css/nice-select.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/inicio/css/odometer.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/inicio/css/elpath.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/inicio/css/color.css') ?>" id="jssDefault" rel="stylesheet">
    <link href="<?= base_url('assets/inicio/css/rtl.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/inicio/css/style.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/inicio/css/module-css/header.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/inicio/css/module-css/banner.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/inicio/css/module-css/about.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/inicio/css/module-css/brand.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/inicio/css/module-css/service.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/inicio/css/module-css/funfact.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/inicio/css/module-css/process.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/inicio/css/module-css/chooseus.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/inicio/css/module-css/category.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/inicio/css/module-css/faq.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/inicio/css/module-css/cta.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/inicio/css/module-css/news.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/inicio/css/module-css/subscribe.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/inicio/css/module-css/footer.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/inicio/css/responsive.css') ?>" rel="stylesheet">

</head>


<!-- page wrapper -->

<body>

    <div class="boxed_wrapper ltr">


        <!-- preloader -->
        <div class="loader-wrap">
            <div class="preloader">
                <div id="handle-preloader" class="handle-preloader">
                    <div class="animation-preloader">
                        <div class="spinner"></div>
                        <div class="txt-loading">
                            <span data-text-preloader="s" class="letters-loading">
                                s
                            </span>
                            <span data-text-preloader="e" class="letters-loading">
                                e
                            </span>
                            <span data-text-preloader="g" class="letters-loading">
                                g
                            </span>
                            <span data-text-preloader="u" class="letters-loading">
                                u
                            </span>
                            <span data-text-preloader="r" class="letters-loading">
                                r
                            </span>
                            <span data-text-preloader="a" class="letters-loading">
                                a
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- preloader end -->


        <div class="chat-icon"><button type="button" class="chat-toggler"><i class="icon-31"></i></button></div>


        <!--chat popup-->
        <div id="chat-popup" class="chat-popup">
            <div class="popup-inner">
                <div class="close-chat"><i class="far fa-times"></i></div>
                <div class="chat-form">
                    <p>Deja tu mensaje y nos pondremos en contacto contigo pronto.</p>
                    <form method="post" action="#">
                        <div class="form-group">
                            <input type="text" name="name" placeholder="Tu nombre" required>
                        </div>
                        <div class="form-group">
                            <input type="email" name="email" placeholder="Tu correo electrónico" required>
                        </div>
                        <div class="form-group">
                            <input type="text" name="phone" placeholder="Tu número de teléfono" required>
                        </div>
                        <div class="form-group">
                            <textarea name="message" placeholder="Tu mensaje"></textarea>
                        </div>
                        <div class="form-group message-btn">
                            <button type="submit" class="theme-btn btn-one">Enviar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- main header -->
        <header class="main-header">
            <!-- header-top -->
            <div class="header-top">
                <div class="auto-container">
                    <div class="top-inner">
                        <ul class="info-list">
                            <li><i class="icon-48"></i>Telefono:<a href="tel:912345432">+91 (234) 5432</a></li>
                            <li><i class="icon-47"></i>Correo:<a href="mailto:info@example.com">info@example.com</a>
                            </li>
                        </ul>
                        <div class="right-column">
                            <ul class="social-links">
                                <li><span>Redes:</span></li>
                                <li><a href="#"><i class="icon-4"></i></a></li>
                                <li><a href="#"><i class="icon-5"></i></a></li>
                                <li><a href="#"><i class="icon-6"></i></a></li>
                                <li><a href="#"><i class="icon-7"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- header-lower -->
            <div class="header-lower">
                <div class="auto-container">
                    <div class="outer-box">
                        <figure class="logo-box"><a href="<?= base_url() ?>"><img
                                    src="<?= base_url('assets/inicio/images/logo_segura.png') ?>" alt=""></a>
                        </figure>
                        <div class="menu-area">
                            <!--Mobile Navigation Toggler-->
                            <div class="mobile-nav-toggler">
                                <i class="icon-bar"></i>
                                <i class="icon-bar"></i>
                                <i class="icon-bar"></i>
                            </div>
                            <nav class="main-menu navbar-expand-md navbar-light clearfix">
                                <div class="collapse navbar-collapse show clearfix" id="navbarSupportedContent">
                                    <ul class="navigation clearfix">
                                        <li><a href="<?= base_url() ?>">Inicio</a></li>
                                        <li><a href="#">Quienes somos</a></li>
                                        <li class="dropdown"><a href="#">Servicios</a>
                                            <ul>
                                                <li><a href="#">ARL</a></li>
                                                <li><a href="#">Seguros</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="#">Contactenos</a></li>
                                        <li><a href="#">Politica de privacidad</a></li>
                                    </ul>
                                </div>
                            </nav>
                        </div>
                        <div class="menu-right-content">
                            <div class="search-toggler"><i class="icon-8"></i></div>
                            <div class="btn-box"><a href="#" class="theme-btn btn-one">Club beneficios</a></div>
                        </div>
                    </div>
                </div>
            </div>

            <!--sticky Header-->
            <div class="sticky-header">
                <div class="auto-container">
                    <div class="outer-box">
                        <figure class="logo-box"><a href="index.html"><img src="assets/images/logo.png" alt=""></a>
                        </figure>
                        <div class="menu-area">
                            <nav class="main-menu clearfix">
                                <!--Keep This Empty / Menu will come through Javascript-->
                            </nav>
                        </div>
                        <div class="menu-right-content">
                            <div class="search-toggler"><i class="icon-8"></i></div>
                            <div class="btn-box"><a href="index.html" class="theme-btn btn-one">Get a Quote</a></div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- main-header end -->


        <!-- Mobile Menu  -->
        <div class="mobile-menu">
            <div class="menu-backdrop"></div>
            <div class="close-btn"><i class="fas fa-times"></i></div>
            <nav class="menu-box">
                <div class="nav-logo"><a href="#"><img src="<?=base_url('assets/inicio/images/logo_segura.png')?>" alt="" title=""></a>
                </div>
                <div class="menu-outer"><!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
                </div>
                <div class="contact-info">
                    <h4>Información de contacto</h4>
                    <ul>
                        <li>Neiva - Huila</li>
                        <li><a href="tel:+8801682648101">+88 01682648101</a></li>
                        <li><a href="mailto:info@example.com">info@example.com</a></li>
                    </ul>
                </div>
                <div class="social-links">
                    <ul class="clearfix">
                        <li><a href="index.html"><span class="fab fa-twitter"></span></a></li>
                        <li><a href="index.html"><span class="fab fa-facebook-square"></span></a></li>
                        <li><a href="index.html"><span class="fab fa-pinterest-p"></span></a></li>
                        <li><a href="index.html"><span class="fab fa-instagram"></span></a></li>
                        <li><a href="index.html"><span class="fab fa-youtube"></span></a></li>
                    </ul>
                </div>
            </nav>
        </div>
        <!-- End Mobile Menu -->
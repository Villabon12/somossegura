<!DOCTYPE html>
<html lang="en">

<head>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?= $title ?> | CasaMume</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Lugar de inicio, para usuarios y clientes de CasaMume">
    <meta name="keywords"
        content="Advanced CRM template, customer relationship management, business CRM, sales optimization, customer support software, CRM integration, customizable CRM, business tools, enterprise CRM solutions">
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

    <!-- Main CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/dashboard/css/style.css') ?>" id="app-style">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <!-- Meta Pixel Code -->
    <script>
        !function (f, b, e, v, n, t, s) {
            if (f.fbq) return; n = f.fbq = function () {
                n.callMethod ?
                    n.callMethod.apply(n, arguments) : n.queue.push(arguments)
            };
            if (!f._fbq) f._fbq = n; n.push = n; n.loaded = !0; n.version = '2.0';
            n.queue = []; t = b.createElement(e); t.async = !0;
            t.src = v; s = b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t, s)
        }(window, document, 'script',
            'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '25003102119299941');
        fbq('track', 'PageView');
    </script>
    <noscript>
        <img height="1" width="1" style="display:none"
            src="https://www.facebook.com/tr?id=25003102119299941&ev=PageView&noscript=1" />
    </noscript>
</head>
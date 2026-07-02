<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Dashboard
    </title>

    <link
        rel="stylesheet"
        href="<?= base_url('assets/gentelella/dist/assets/style.css') ?>"
    >

    <style>

        body{
            background:#F7F7F7 !important;
            overflow-x:hidden;
        }

        /* SIDEBAR */
        .left_col{
            min-height:100vh;
        }

        /* CONTENIDO */
        .right_col{
            background:#F7F7F7;
            padding:20px;
            min-height:calc(100vh - 60px) !important;
            
        }

        /* FOOTER */
        footer{
            margin-bottom:0 !important;
        }

    </style>
    
   <style>

.logout-item{
    margin-top:20px !important;
    padding:0 10px !important;
}

.logout-item a{
    display:flex !important;
    align-items:center !important;

    background:#e74c3c !important;
    color:#fff !important;

    padding:12px 15px !important;

    border-radius:8px !important;

    font-weight:600 !important;

    text-decoration:none !important;

    transition:all .2s ease !important;
}

.logout-item a i{
    margin-right:10px !important;
    font-size:16px !important;
}

.logout-item a:hover{
    background:#c0392b !important;
    color:#fff !important;

    transform:translateX(3px);
}

/* MODO MENÚ PEQUEÑO */
.nav-sm .profile_info,
.nav-sm .menu_section h3,
.nav-sm .logout-item span{
    display:none !important;
}

/* CENTRAR PERFIL */
.nav-sm .profile{
    display:flex !important;
    justify-content:center !important;
}

/* CENTRAR LOGOUT */
.nav-sm .logout-item a{
    justify-content:center !important;
}

.nav-sm .logout-item a i{
    margin-right:0 !important;
}

</style>

</head>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<body class="nav-md">

<div class="container body">

<div class="main_container">
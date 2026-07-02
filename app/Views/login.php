<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Login</title>

    <!-- BOOTSTRAP -->

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    >

    <!-- ICONOS -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

    <style>

        body{

            margin:0;
            padding:0;

            background:#F5F7FB;

            height:100vh;

            display:flex;
            justify-content:center;
            align-items:center;

            font-family:Arial, Helvetica, sans-serif;
        }

        .login-card{

            width:100%;
            max-width:420px;

            background:#fff;

            padding:40px;

            border-radius:24px;

            box-shadow:0 10px 30px rgba(0,0,0,.08);
        }

        .title{

            font-size:32px;
            font-weight:800;

            color:#111827;

            margin-bottom:8px;
        }

        .subtitle{

            color:#6B7280;

            margin-bottom:30px;
        }

        .form-control{

            height:52px;

            border-radius:14px;
        }

        .btn-login{

            height:52px;

            border-radius:14px;

            background:#111827;
            border:none;

            font-weight:700;
        }

        .btn-login:hover{

            background:#1F2937;
        }

        .icon-box{

            width:80px;
            height:80px;

            border-radius:24px;

            background:#EFF6FF;

            display:flex;
            justify-content:center;
            align-items:center;

            margin:0 auto 25px auto;
        }

        .icon-box i{

            font-size:34px;

            color:#2563EB;
        }

    </style>

</head>

<body>

    <div class="login-card">

        <div class="icon-box">

            <i class="fa-solid fa-user"></i>

        </div>

        <h1 class="title text-center">
            Bienvenido
        </h1>

        <p class="subtitle text-center">
            Ingresa tus credenciales
        </p>
        <?php if(session()->getFlashdata('error')): ?>

            <div class="alert alert-danger">

                <?= session()->getFlashdata('error') ?>

            </div>

        <?php endif; ?>
        <form
            method="POST"
            action="<?= base_url('login/auth') ?>"
        >

            <div class="mb-3">

                <label class="form-label">
                    Usuario
                </label>

                <input
                    type="text"
                    name="username"
                    class="form-control"
                    placeholder="Ingresa usuario"
                >

            </div>

            <div class="mb-4">

                <label class="form-label">
                    Contraseña
                </label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Ingresa contraseña"
                >

            </div>

            <button
                type="submit"
                class="btn btn-dark btn-login w-100"
            >
                Iniciar sesión
            </button>

        </form>

    </div>

</body>

</html>
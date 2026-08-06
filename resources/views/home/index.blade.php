<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ElectroShop ERP</title>

    <style>

        body{
            font-family: Arial, Helvetica, sans-serif;
            background:#f5f5f5;
            margin:0;
            padding:0;
            text-align:center;
        }

        .hero{

            margin-top:120px;

        }

        h1{

            font-size:48px;
            color:#0057B8;

        }

        h2{

            color:#555;

        }

        .boton{

            display:inline-block;
            margin:10px;
            padding:15px 30px;
            background:#0057B8;
            color:white;
            text-decoration:none;
            border-radius:8px;

        }

        .boton:hover{

            background:#004090;

        }

    </style>

</head>

<body>

<div class="hero">

<h1>⚡ ElectroShop ERP</h1>

<h2>Sistema Integral para Casas de Electricidad</h2>

<p>

Proyecto desarrollado con Laravel.

</p>

<a class="boton" href="{{ route('login') }}">

Ingresar

</a>

@if (Route::has('register'))

<a class="boton" href="{{ route('register') }}">

Registrarse

</a>

@endif

</div>

</body>
</html>
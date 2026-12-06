<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>BookManager</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body{
            background-color:#0d1117;
            color:#f8f9fa;
            min-height:100vh;
        }

        .sidebar{
            min-height:100vh;
            background-color:#161b22;
            border-right:1px solid #30363d;
        }

        .sidebar .list-group-item{
            background-color:transparent;
            color:#f8f9fa;
            border:none;
            padding:15px;
            transition:.3s;
        }

        .sidebar .list-group-item:hover{
            background-color:#21262d;
            color:#58a6ff;
        }

        .navbar-custom{
            background-color:#161b22;
            border-bottom:1px solid #30363d;
        }

        .card{
            border:none;
            border-radius:12px;
            transition:0.3s;
            box-shadow:0px 4px 12px rgba(0,0,0,.25);
        }

        .card:hover{
            transform:translateY(-4px);
        }

        .table{
            border-radius:12px;
            overflow:hidden;
        }

        .table td{
            vertical-align:middle;
        }

        .content{
            padding:30px;
        }

        .brand{
            font-size:1.4rem;
            font-weight:bold;
            color:white;
            text-decoration:none;
        }

        .dashboard-title{
            margin-bottom:30px;
            font-weight:700;
        }

    </style>

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">

    <div class="container-fluid">

        <a class="brand" href="/bookmanager/index.php">

            <i class="bi bi-book-half"></i>

            BookManager

        </a>

    </div>

</nav>

<div class="container-fluid">

    <div class="row">

        <!-- SIDEBAR -->

        <div class="col-md-2 sidebar p-0">

            <div class="list-group rounded-0">

                <a
                    href="/bookmanager/index.php"
                    class="list-group-item list-group-item-action">

                    <i class="bi bi-speedometer2"></i>
                    Dashboard

                </a>

                <a
                    href="/bookmanager/views/tiendas/index.php"
                    class="list-group-item list-group-item-action">

                    <i class="bi bi-shop"></i>
                    Tiendas

                </a>

                <a
                    href="/bookmanager/views/titulos/index.php"
                    class="list-group-item list-group-item-action">

                    <i class="bi bi-book"></i>
                    Títulos

                </a>

            </div>

        </div>

        <!-- CONTENIDO -->

        <div class="col-md-10 content">
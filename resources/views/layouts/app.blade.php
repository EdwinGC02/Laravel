<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistema de Ventas')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Estilos personalizados -->
    <style>
        /* Fondo general con degradado */
        body {
            background: linear-gradient(135deg, #f7f7e8, #dddd90ff);
            min-height: 100vh;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(90deg, #343a40, #212529);
            box-shadow: 0 4px 8px rgba(0,0,0,0.3);
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.3rem;
            letter-spacing: 1px;
            color: #ffcc00 !important;
        }
        .navbar .nav-link {
            color: #f8f9fa !important;
            transition: all 0.3s ease-in-out;
            font-weight: 500;
        }
        .navbar .nav-link:hover {
            color: #ffcc00 !important;
            transform: translateY(-2px);
        }

        /* Contenedor principal */
        .container {
            margin-top: 30px;
            margin-bottom: 40px;
            background: #fff;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            animation: fadeIn 0.6s ease-in-out;
        }

        /* Tablas */
        table thead {
            background: linear-gradient(90deg, #6f42c1, #9500FF);
            color: white;
        }
        table th, table td {
            vertical-align: middle;
            text-align: center;
        }
        table tbody tr:hover {
            background-color: #f2e6ff !important;
            transition: background 0.2s ease-in-out;
        }

        /* Animación */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
                <i class="bi bi-shop me-2"></i> Sistema Ventas
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Menú de navegación">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center" href="{{ route('productos.index') }}">
                            <i class="bi bi-box-seam me-1"></i> Productos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center" href="{{ route('ventas.index') }}">
                            <i class="bi bi-cash-stack me-1"></i> Ventas
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Contenido dinámico -->
    <div class="container">
        @yield('content')
    </div>

    <!-- Bootstrap 5 JS + Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

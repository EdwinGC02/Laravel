<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Piedra, Papel o Tijeras</title>

    <!-- Estilos CSS básicos para mejorar la apariencia visual del juego -->
    <style>
        body{
            font-family: Arial, sans-serif;
            text-align: center;        /* Centrar todo el contenido */
            margin-top: 40px;          /* Separar el juego del borde superior */
            background: #f5f5f5;       /* Color de fondo gris claro */
        }

        button{
            padding: 10px 20px;        /* Tamaño de los botones */
            margin: 10px;
            border: none;
            border-radius: 8px;        /* Bordes redondeados */
            font-size: 18px;
            cursor: pointer;
            transition: transform .2s; /* Efecto de crecimiento al pasar el cursor */
        }

        button:hover{
            transform: scale(1.1);
        }

        h2{
            margin-bottom: 30px;
        }

        .resultado{
            margin-top: 35px;
            background: #fff;
            display: inline-block;
            padding: 20px 40px;
            border-radius: 10px;
            box-shadow: 0 0 8px rgba(0,0,0,.15); /* Sombra alrededor del cuadro de resultados */
        }

    </style>
</head>
<body>

    <!-- Título principal del juego -->
    <h1>Creado por Edwin Gelvez</h1>
    <h2>Juego: Piedra, Papel o Tijeras</h2>

    <!-- Formulario que envía la jugada del usuario al controlador -->
    <form action="{{ route('ppt.play') }}" method="POST">
        @csrf <!-- Token CSRF que exige Laravel para seguridad -->

        <label>Elige tu jugada:</label><br>

        <!-- Cada botón representa una jugada distinta (valor que se envía al backend) -->
        <button type="submit" name="jugada" value="Piedra">🪨 Piedra</button>
        <button type="submit" name="jugada" value="Papel">📄 Papel</button>
        <button type="submit" name="jugada" value="Tijeras">✂️ Tijeras</button>
    </form>

    <!-- Esta sección solo se muestra si existe la variable $resultado (es decir, si ya se jugó una ronda) -->
    @isset($resultado)
        <div class="resultado">
            <h3>Tu jugada: <strong>{{ $usuario }}</strong></h3>
            <h3>PC jugó: <strong>{{ $pc }}</strong></h3>
            <h2>{{ $resultado }}</h2>
        </div>
    @endisset

</body>
</html>

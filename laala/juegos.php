<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Biblioteca Gamer</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <div class="container">

        <h1>🎮 Mi Biblioteca Gamer</h1>

        <button id="btnAgregar">Agregar Juego</button>

        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Género</th>
                    <th>Plataforma</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>Minecraft</td>
                    <td>Sandbox</td>
                    <td>PC</td>
                    <td>Jugando</td>
                    <td>
                        <button class="editar">Editar</button>
                        <button class="eliminar">Eliminar</button>
                    </td>
                </tr>

                <tr>
                    <td>GTA V</td>
                    <td>Acción</td>
                    <td>PC</td>
                    <td>Terminado</td>
                    <td>
                        <button class="editar">Editar</button>
                        <button class="eliminar">Eliminar</button>
                    </td>
                </tr>
            </tbody>
        </table>

    </div>

    <script src="{{ asset('js/app.js') }}"></script>

</body>
</html>
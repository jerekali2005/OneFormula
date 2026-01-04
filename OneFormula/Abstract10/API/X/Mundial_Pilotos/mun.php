<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clasificación F1 - Selecciona el Año</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Clasificación F1 - Selecciona el Año</h1>
    </header>
    <main>
        <div class="selector">
            <label for="year-select">Selecciona el año: </label>
            <select id="year-select">
                <!-- Años dinámicos generados por JavaScript -->
            </select>
        </div>
        <table id="f1-standings">
            <thead>
                <tr>
                    <th>Posición</th>
                    <th>Piloto</th>
                    <th>Equipo</th>
                    <th>Puntos</th>
                </tr>
            </thead>
            <tbody>
                <!-- Los datos de clasificación se insertarán aquí -->
            </tbody>
        </table>
    </main>
    <script src="script.js"></script>
</body>
</html>


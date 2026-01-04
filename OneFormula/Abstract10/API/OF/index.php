<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>F1 Race Results</title>
    <link rel="stylesheet" href="styles.css"> <!-- Enlazando el archivo CSS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> <!-- Enlazando Chart.js -->
</head>
<body>
    <div class="container">
        <h1>Resultados de la Fórmula 1</h1>
        
        <!-- Selección de año y carrera -->
        <label for="yearSelect">Selecciona el año:</label>
        <select id="yearSelect" onchange="loadRaces()"></select>

        <label for="raceSelect">Selecciona la carrera:</label>
        <select id="raceSelect" onchange="loadRaceData()"></select>

        <!-- Pestañas para navegar entre los tipos de resultados -->
        <div class="tab">
            <button class="tablinks" onclick="openTab(event, 'finalResults')">Resultados Finales</button>
            <button class="tablinks" onclick="openTab(event, 'pitStops')">Paradas en Boxes</button>
            <button class="tablinks" onclick="openTab(event, 'qualifyingResults')">Resultados de Qualy</button>
            <button class="tablinks" onclick="openTab(event, 'sprintResults')">Resultados del Sprint</button>
        </div>

        <!-- Contenido de cada pestaña -->
        <div id="finalResults" class="tabcontent">
            <h2>Resultados de la carrera</h2>
            <div id="finalResults"></div>
        </div>

        <div id="pitStops" class="tabcontent">
            <h2>Paradas en Boxes</h2>
            <div id="pitStops"></div>
        </div>

        <div id="qualifyingResults" class="tabcontent">
            <h2>Resultados de la Qualy</h2>
            <div id="qualifyingResults"></div>
        </div>

        <div id="sprintResults" class="tabcontent">
            <h2>Resultados del Sprint</h2>
            <div id="sprintResults"></div>
        </div>

    </div>

    <!-- Enlazando el archivo JavaScript -->
    <script src="scripts.js"></script>
</body>
</html>

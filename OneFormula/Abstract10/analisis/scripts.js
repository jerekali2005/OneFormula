// Cargar los años desde 1996 hasta el año actual
window.onload = function() {
    const yearSelect = document.getElementById('yearSelect');
    const currentYear = new Date().getFullYear();
    for (let year = 1996; year <= currentYear; year++) {
        let option = document.createElement('option');
        option.value = year;
        option.textContent = year;
        yearSelect.appendChild(option);
    }
}

// Cargar las carreras del año seleccionado
async function loadRaces() {
    const year = document.getElementById('yearSelect').value;
    const raceSelect = document.getElementById('raceSelect');
    raceSelect.innerHTML = '<option value="">Selecciona una carrera</option>'; // Resetear

    if (year) {
        const response = await fetch(`https://ergast.com/api/f1/${year}.json`);
        const data = await response.json();
        const races = data.MRData.RaceTable.Races;

        races.forEach((race, index) => {
            let option = document.createElement('option');
            option.value = race.round;
            option.textContent = `${race.raceName} - ${race.Circuit.circuitName}`;
            raceSelect.appendChild(option);
        });
    }
}

// Cargar datos de la carrera seleccionada
async function loadRaceData() {
    const year = document.getElementById('yearSelect').value;
    const round = document.getElementById('raceSelect').value;

    if (year && round) {
        // Obtener y mostrar resultados finales
        const finalResults = await getRaceResults(year, round);
        document.getElementById('finalResults').innerHTML = formatResults(finalResults);

        // Obtener y mostrar paradas en boxes
        const pitStops = await getPitStops(year, round);
        document.getElementById('pitStops').innerHTML = formatPitStops(pitStops);

        // Obtener y mostrar resultados de Qualy
        const qualifyingResults = await getQualifyingResults(year, round);
        document.getElementById('qualifyingResults').innerHTML = formatQualifyingResults(qualifyingResults);

        // Obtener y mostrar resultados del Sprint
        const sprintResults = await getSprintResults(year, round);
        document.getElementById('sprintResults').innerHTML = formatSprintResults(sprintResults);
    }
}

// Funciones auxiliares para obtener datos de la API
async function getRaceResults(year, round) {
    const response = await fetch(`https://ergast.com/api/f1/${year}/${round}/results.json`);
    const data = await response.json();
    return data.MRData.RaceTable.Races[0].Results;
}

async function getPitStops(year, round) {
    const response = await fetch(`https://ergast.com/api/f1/${year}/${round}/pitstops.json`);
    const data = await response.json();
    return data.MRData.RaceTable.Races[0].PitStops;
}

async function getQualifyingResults(year, round) {
    const response = await fetch(`https://ergast.com/api/f1/${year}/${round}/qualifying.json`);
    const data = await response.json();
    return data.MRData.RaceTable.Races[0].QualifyingResults;
}

async function getSprintResults(year, round) {
    const response = await fetch(`https://ergast.com/api/f1/${year}/${round}/sprint.json`);
    const data = await response.json();
    return data.MRData.RaceTable.Races[0].SprintResults;
}

// Función para formatear y mostrar los resultados de la carrera en una tabla
function formatResults(results) {
    let tableHTML = `
        <table class="race-table">
            <thead>
                <tr>
                    <th>Pos</th>
                    <th>No</th>
                    <th>Driver</th>
                    <th>Constructor</th>
                    <th>Laps</th>
                    <th>Grid</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Points</th>
                </tr>
            </thead>
            <tbody>
    `;

    results.forEach((result, index) => {
        let className = '';

        // Identificar todos los casos de DNF y otros estados que indican que el piloto no terminó
        const dnfStatuses = ["Retired", "Accident", "Disqualified", "Collision", "Mechanical failure", "Collision damage", "Withdrew"];
        if (dnfStatuses.some(status => result.status.includes(status)) || result.status === "Not classified") {
            className = 'dnf'; // Marcar como DNF
        }

        // Asignar colores especiales para los podios
        if (index === 0) className += ' gold';
        else if (index === 1) className += ' silver';
        else if (index === 2) className += ' bronze';

        tableHTML += `
            <tr class="${className}">
                <td>${result.position}</td>
                <td>${result.Driver.permanentNumber}</td>
                <td>${result.Driver.givenName} ${result.Driver.familyName}</td>
                <td>${result.Constructor.name}</td>
                <td>${result.laps}</td>
                <td>${result.grid}</td>
                <td>${result.Time ? result.Time.time : 'N/A'}</td>
                <td>${result.status}</td>
                <td>${result.points}</td>
            </tr>
        `;
    });

    tableHTML += `
            </tbody>
        </table>
    `;

    return tableHTML;
}

// Formatear paradas en boxes
function formatPitStops(pitStops) {
    return pitStops.map(stop => `
        <div class="result-card">
            <p>Vuelta ${stop.lap}: Duración ${stop.duration}, Piloto: ${stop.Driver ? stop.Driver.givenName : 'N/A'} ${stop.Driver ? stop.Driver.familyName : ''}</p>
        </div>
    `).join('');
}

// Formatear resultados de Qualy
function formatQualifyingResults(results) {
    let fastestDriver = results.reduce((fastest, result) => {
        if (!fastest || result.Q3 && result.Q3 < fastest.Q3) {
            return result;
        }
        return fastest;
    }, null);

    let qualyHTML = '';
    results.forEach((result, index) => {
        let className = 'result-card';
        if (result.Driver.driverId === fastestDriver.Driver.driverId) className += ' fastest';

        // Cada dos resultados, abrimos una fila nueva
        if (index % 2 === 0) qualyHTML += '<div class="qualy-row">';

        qualyHTML += `
        <div class="${className}">
            <p><strong>Pos ${result.position}</strong> - No ${result.Driver.permanentNumber}</p>
            <p>Piloto: ${result.Driver.givenName} ${result.Driver.familyName}</p>
            <p>Constructor: ${result.Constructor.name}</p>
            <p>Q1: ${result.Q1 ? result.Q1 : 'N/A'}, Q2: ${result.Q2 ? result.Q2 : 'N/A'}, Q3: ${result.Q3 ? result.Q3 : 'N/A'}</p>
        </div>
        `;

        // Cerramos la fila cada dos elementos
        if (index % 2 === 1 || index === results.length - 1) qualyHTML += '</div>';
    });

    return qualyHTML;
}

// Formatear resultados del Sprint
function formatSprintResults(results) {
    return results.map(result => `
        <div class="result-card">
            <p>Posición ${result.position}: ${result.Driver.givenName} ${result.Driver.familyName} (${result.Constructor.name}) - Vueltas: ${result.laps}, Tiempo: ${result.Time ? result.Time.time : 'N/A'}</p>
        </div>
    `).join('');
}

// Función para manejar las pestañas
function openTab(evt, tabName) {
    var i, tabcontent, tablinks;
    tabcontent = document.getElementsByClassName("tabcontent");
    for (i = 0; i < tabcontent.length; i++) {
        tabcontent[i].style.display = "none";
    }
    tablinks = document.getElementsByClassName("tablinks");
    for (i = 0; i < tablinks.length; i++) {
        tablinks[i].className = tablinks[i].className.replace(" active", "");
    }
    document.getElementById(tabName).style.display = "block";
    evt.currentTarget.className += " active";
}

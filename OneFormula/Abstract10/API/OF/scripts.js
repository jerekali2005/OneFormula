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
        await loadSprintResults(year, round);

        // Obtener y mostrar los tiempos de vuelta
        await loadLapTimes(year, round);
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

// Formatear resultados de la carrera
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

        // Colores solo para las posiciones 1, 2, y 3
        if (index === 0) {
            className = 'gold'; // Primero en dorado
        } else if (index === 1) {
            className = 'silver'; // Segundo en plata
        } else if (index === 2) {
            className = 'bronze'; // Tercero en bronce
        }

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
    let tableHTML = `
        <table class="race-table">
            <thead>
                <tr>
                    <th>DriverId</th>
                    <th>Stop</th>
                    <th>Lap</th>
                    <th>Time</th>
                    <th>Duration</th>
                </tr>
            </thead>
            <tbody>
    `;

    pitStops.forEach(stop => {
        tableHTML += `
            <tr>
                <td>${stop.driverId}</td>
                <td>${stop.stop}</td>
                <td>${stop.lap}</td>
                <td>${stop.time}</td>
                <td>${stop.duration}</td>
            </tr>
        `;
    });
    tableHTML += `
    </tbody>
</table>
`;

return tableHTML;
}

// Formatear resultados de Qualy
function formatQualifyingResults(results) {
    let tableHTML = `
        <table class="race-table">
            <thead>
                <tr>
                    <th>Pos</th>
                    <th>No</th>
                    <th>Driver</th>
                    <th>Constructor</th>
                    <th>Q1</th>
                    <th>Q2</th>
                    <th>Q3</th>
                </tr>
            </thead>
            <tbody>
    `;

    results.forEach((result) => {
        tableHTML += `
            <tr>
                <td>${result.position}</td>
                <td>${result.Driver.permanentNumber}</td>
                <td>${result.Driver.givenName} ${result.Driver.familyName}</td>
                <td>${result.Constructor.name}</td>
                <td class="q1">${result.Q1 ? result.Q1 : 'N/A'}</td>
                <td class="${result.Q2 ? 'q2' : ''}">${result.Q2 ? result.Q2 : 'N/A'}</td>
                <td class="${result.Q3 ? 'q3' : ''}">${result.Q3 ? result.Q3 : 'N/A'}</td>
            </tr>
        `;
    });

    tableHTML += `
            </tbody>
        </table>
    `;

    return tableHTML;
}



// Obtener y mostrar resultados del Sprint
async function loadSprintResults(year, round) {
    try {
        const response = await fetch(`https://ergast.com/api/f1/${year}/${round}/sprint.json`);
        const data = await response.json();
        const race = data.MRData.RaceTable.Races[0];

        // Verificar si no hay resultados del Sprint
        if (!race || !race.SprintResults || race.SprintResults.length === 0) {
            document.getElementById('sprintResults').innerHTML = '<p>No se corrió el sprint en esta carrera.</p>';
            return;
        }

        const sprintResults = race.SprintResults;
        document.getElementById('sprintResults').innerHTML = formatSprintResults(sprintResults);
    } catch (error) {
        console.error("Error al cargar los resultados del sprint:", error);
        document.getElementById('sprintResults').innerHTML = '<p>Hubo un error al cargar los resultados del Sprint.</p>';
    }
}

// Formatear resultados del Sprint en una tabla
function formatSprintResults(results) {
    if (!results || results.length === 0) {
        return '<p>No hay resultados de Sprint disponibles.</p>';
    }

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

        // El primero es dorado, el segundo es plata, el tercero es bronce
        if (index === 0) {
            className = 'gold'; // Primero en dorado
        } else if (index === 1) {
            className = 'silver'; // Segundo en plata
        } else if (index === 2) {
            className = 'bronze'; // Tercero en bronce
        }

        tableHTML += `
            <tr class="${className}">
                <td>${result.position}</td>
                <td>${result.Driver.permanentNumber || 'N/A'}</td>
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
        await loadSprintResults(year, round);

        // Cargar todas las vueltas disponibles y mostrar los tiempos de vuelta
        await loadAllLaps(year, round);
    }
}


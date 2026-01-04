const BASE_URL = 'https://ergast.com/api/f1';
let selectedSeason = null;
let selectedRound = null;

// Función para abrir pestañas y ocultar las demás
function openTab(tabName) {
    // Ocultar todas las pestañas
    const tabs = document.getElementsByClassName('tab-content');
    for (let i = 0; i < tabs.length; i++) {
        tabs[i].style.display = 'none';
    }

    // Mostrar la pestaña seleccionada
    document.getElementById(tabName).style.display = 'block';

    // Si ya se seleccionó una temporada y una ronda, cargar la información
    if (selectedSeason && selectedRound) {
        fetchRaceData(selectedSeason, selectedRound);
    }
}

// Populate seasons dynamically
function populateSeasons() {
    fetch(`${BASE_URL}/seasons.json?limit=100`)
        .then(response => response.json())
        .then(data => {
            const seasons = data.MRData.SeasonTable.Seasons;
            const seasonSelect = document.getElementById('season');
            seasonSelect.innerHTML = '<option value="">Select Season</option>'; // Default option
            seasons.forEach(season => {
                const option = document.createElement('option');
                option.value = season.season;
                option.textContent = season.season;
                seasonSelect.appendChild(option);
            });
        })
        .catch(error => console.error('Error fetching seasons:', error));
}

// Populate rounds dynamically based on selected season
function populateRounds(season) {
    fetch(`${BASE_URL}/${season}.json`)
        .then(response => response.json())
        .then(data => {
            const rounds = data.MRData.RaceTable.Races;
            const roundSelect = document.getElementById('round');
            roundSelect.innerHTML = '<option value="">Select Round</option>'; // Default option
            rounds.forEach(race => {
                const option = document.createElement('option');
                option.value = race.round;
                option.textContent = `Round ${race.round} - ${race.raceName}`;
                roundSelect.appendChild(option);
            });
        })
        .catch(error => console.error('Error fetching rounds:', error));
}

// Automatically populate rounds when the season is changed
document.getElementById('season').addEventListener('change', (event) => {
    const selectedSeason = event.target.value;
    if (selectedSeason) {
        populateRounds(selectedSeason);
    }
});

// Save season and round, then fetch data for all sections
document.getElementById('fetch-results').addEventListener('click', () => {
    selectedSeason = document.getElementById('season').value;
    selectedRound = document.getElementById('round').value;

    if (selectedSeason && selectedRound) {
        // Fetch and display data for the selected season and round
        fetchRaceData(selectedSeason, selectedRound);
        fetchSprintResults(selectedSeason, selectedRound);  // Asegúrate de llamar a esta función
    } else {
        alert("Please select both season and round.");
    }
});


// Fetch and display all race data based on the selected season and round
function fetchRaceData(season, round) {
    // Race Results
    fetchRaceResults(season, round);
    // Pit Stops
    fetchPitStops(season, round);
    // Lap Times
    fetchLapTimes(season, round);
    // Qualifying Results
    fetchQualifyingResults(season, round);
    // Sprint Results
    fetchSprintResults(season, round);
}




// Fetch Race Results
function fetchRaceResults(season, round) {
    fetch(`${BASE_URL}/${season}/${round}/results.json`)
        .then(response => response.json())
        .then(data => {
            const raceResults = data.MRData.RaceTable.Races[0].Results;
            const raceList = document.getElementById('race-list');
            raceList.innerHTML = ''; // Clear previous results

            raceResults.forEach((result, index) => {
                const listItem = document.createElement('li');
                let classes = '';

                // Asignar colores a los tres primeros lugares
                if (index === 0) {
                    classes = 'first-place';
                } else if (index === 1) {
                    classes = 'second-place';
                } else if (index === 2) {
                    classes = 'third-place';
                }

                // Aplicar clase para pilotos que no terminaron la carrera (Retired, Accident, etc.)
                const didNotFinishStatuses = ['Retired', 'Accident', 'Engine', 'DNF', 'Collision'];
                if (didNotFinishStatuses.includes(result.status)) {
                    classes += ' dnf';
                }

                listItem.className = classes;

                listItem.innerHTML = `
                    <div class="race-driver-info">
                        <strong>${result.position}. ${result.Driver.givenName} ${result.Driver.familyName}</strong> (#${result.Driver.permanentNumber})
                    </div>
                    <div class="race-details">
                        <span>Constructor: ${result.Constructor.name}</span>
                        <span>Laps: ${result.laps}</span>
                        <span>Grid: ${result.grid}</span>
                        <span>Points: ${result.points}</span>
                    </div>
                    <div class="race-time">
                        ${result.status.includes('Lap') ? '+ ' + result.status : result.Time ? result.Time.time : result.status}
                    </div>
                `;
                raceList.appendChild(listItem);
            });
        })
        .catch(error => console.error('Error fetching race results:', error));
}



// Fetch Pit Stops
function fetchPitStops(season, round) {
    fetch(`${BASE_URL}/${season}/${round}/pitstops.json`)
        .then(response => response.json())
        .then(data => {
            const pitStopsList = document.getElementById('pit-stops-list');
            pitStopsList.innerHTML = ''; // Clear previous pit stops

            const pitStops = data.MRData.RaceTable.Races[0].PitStops;
            
            pitStops.forEach(stop => {
                const listItem = document.createElement('li');
                listItem.innerHTML = `
                    <div class="pit-stop-info">
                        <span>${stop.driverId}</span>
                        <span><strong>Lap:</strong> ${stop.lap}</span>
                        <span><strong>Duration:</strong> ${stop.duration}</span>
                        <span><strong>Time:</strong> ${stop.time}</span>
                    </div>
                `;
                pitStopsList.appendChild(listItem);
            });
        })
        .catch(error => console.error('Error fetching pit stops:', error));
}

// Fetch Lap Times
function fetchLapTimes(season, round) {
    fetch(`${BASE_URL}/${season}/${round}/laps.json`)
        .then(response => response.json())
        .then(data => {
            const lapSelect = document.getElementById('lap-select');
            const lapTimesList = document.getElementById('lap-times-list');
            lapSelect.innerHTML = ''; // Clear previous laps
            lapTimesList.innerHTML = ''; // Clear previous lap times

            const laps = data.MRData.RaceTable.Races[0].Laps;
            laps.forEach(lap => {
                const option = document.createElement('option');
                option.value = lap.number;
                option.textContent = `Lap ${lap.number}`;
                lapSelect.appendChild(option);
            });

            lapSelect.addEventListener('change', () => {
                const selectedLap = lapSelect.value;
                const lapData = laps.find(lap => lap.number == selectedLap);
                lapTimesList.innerHTML = ''; // Clear previous lap times
                lapData.Timings.forEach(timing => {
                    const listItem = document.createElement('li');
                    listItem.innerHTML = `
                        ${timing.driverId} - Time: ${timing.time}
                    `;
                    lapTimesList.appendChild(listItem);
                });
            });

            // Show times for the first lap by default
            if (laps.length > 0) {
                lapSelect.value = laps[0].number;
                const lapData = laps[0];
                lapData.Timings.forEach(timing => {
                    const listItem = document.createElement('li');
                    listItem.innerHTML = `
                        ${timing.driverId} - Time: ${timing.time}
                    `;
                    lapTimesList.appendChild(listItem);
                });
            }
        })
        .catch(error => console.error('Error fetching lap times:', error));
}

// Fetch Qualifying Results
function fetchQualifyingResults(season, round) {
    fetch(`${BASE_URL}/${season}/${round}/qualifying.json`)
        .then(response => response.json())
        .then(data => {
            const qualifyingResults = data.MRData.RaceTable.Races[0].QualifyingResults;
            const qualifyingList = document.getElementById('qualifying-list');
            qualifyingList.innerHTML = ''; // Clear previous results

            qualifyingResults.forEach((result, index) => {
                const listItem = document.createElement('li');
                let classes = '';

                // Asignar clase para el primer lugar de la clasificación
                if (index === 0) {
                    classes = 'first-qualy';
                }

                listItem.className = classes;

                listItem.innerHTML = `
                    <div class="qualifying-position">${result.position}. ${result.Driver.givenName} ${result.Driver.familyName}</div>
                    <div class="qualifying-times">
                        <span>Q1: ${result.Q1 || 'N/A'}</span>
                        <span>Q2: ${result.Q2 || 'N/A'}</span>
                        <span>Q3: ${result.Q3 || 'N/A'}</span>
                    </div>
                `;
                qualifyingList.appendChild(listItem);
            });
        })
        .catch(error => console.error('Error fetching qualifying results:', error));
}

// Fetch Sprint Results
function fetchSprintResults(season, round) {
    fetch(`${BASE_URL}/${season}/${round}/sprint.json`)
        .then(response => response.json())
        .then(data => {
            const sprintResults = data.MRData.RaceTable.Races[0].SprintResults;
            const sprintList = document.getElementById('sprint-list');
            sprintList.innerHTML = ''; // Clear previous results
            
            sprintResults.forEach(result => {
                const listItem = document.createElement('li');
                listItem.innerHTML = `
                    <div class="race-driver-info">
                        ${result.position}. ${result.Driver.givenName} ${result.Driver.familyName} - Time: ${result.Time ? result.Time.time : 'N/A'}
                    </div>
                `;
                sprintList.appendChild(listItem);
            });
        })
        .catch(error => console.error('Error fetching sprint results:', error));
}

// Save season and round, then fetch data for all sections
document.getElementById('fetch-results').addEventListener('click', () => {
    selectedSeason = document.getElementById('season').value;
    selectedRound = document.getElementById('round').value;

    if (selectedSeason && selectedRound) {
        // Fetch and display data for the selected season and round
        fetchRaceData(selectedSeason, selectedRound);
        fetchSprintResults(selectedSeason, selectedRound);  // Asegúrate de llamar a esta función
    } else {
        alert("Please select both season and round.");
    }
});

// Inicializar la selección de temporadas
populateSeasons();

// Inicializa la primera pestaña visible
document.getElementById('race-results').style.display = 'block';


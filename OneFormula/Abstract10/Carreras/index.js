document.addEventListener('DOMContentLoaded', function() {
    const raceSelect = document.getElementById('race');
    const resultsList = document.getElementById('results-list');
    const practiceList = document.getElementById('practice-list');
    const qualifyingList = document.getElementById('qualifying-list');
    let intervalId;

    function fetchRaces() {
        fetch('https://ergast.com/api/f1/current.json')
            .then(response => response.json())
            .then(data => populateRaceOptions(data))
            .catch(error => console.error('Error fetching races:', error));
    }

    function populateRaceOptions(data) {
        if (data.MRData && data.MRData.RaceTable && data.MRData.RaceTable.Races.length > 0) {
            const races = data.MRData.RaceTable.Races;
            races.forEach(race => {
                const option = document.createElement('option');
                option.value = race.round;
                option.textContent = `${race.raceName} - ${race.Circuit.circuitName}`;
                option.setAttribute('data-season', race.season);
                raceSelect.appendChild(option);
            });
        } else {
            console.error('No race data found');
        }
    }

    function fetchRaceResults(round) {
        fetch(`https://ergast.com/api/f1/current/${round}/results.json`)
            .then(response => response.json())
            .then(data => updateRaceResults(data))
            .catch(error => console.error('Error fetching race results:', error));
    }

    function fetchFreePractice(round) {
        fetch(`https://ergast.com/api/f1/current/${round}/3/driverStandings.json`) // updated endpoint for practice results
            .then(response => response.json())
            .then(data => updatePracticeResults(data))
            .catch(error => console.error('Error fetching free practice:', error));
    }

    function fetchQualifying(round) {
        fetch(`https://ergast.com/api/f1/current/${round}/qualifying.json`)
            .then(response => response.json())
            .then(data => updateQualifyingResults(data))
            .catch(error => console.error('Error fetching qualifying:', error));
    }

    function updateRaceResults(data) {
        resultsList.innerHTML = '';
        if (data.MRData && data.MRData.RaceTable && data.MRData.RaceTable.Races.length > 0) {
            const results = data.MRData.RaceTable.Races[0].Results;
            if (results.length === 0) {
                resultsList.innerHTML = '<li>Próximamente</li>';
            } else {
                results.forEach((result, index) => {
                    let placeClass = '';
                    if (index === 0) placeClass = 'first-place';
                    else if (index === 1) placeClass = 'second-place';
                    else if (index === 2) placeClass = 'third-place';
    
                    const listItem = document.createElement('li');
                    listItem.innerHTML = `
                        <div class="result-item ${placeClass}">
                            <span class="position">${result.position}</span>
                            <span class="driver-name">${result.Driver.givenName} ${result.Driver.familyName}</span>
                            <span class="constructor">${result.Constructor.name}</span>
                            <span class="points">${result.points} PTS</span>
                        </div>
                        <div class="lap-times">
                            <strong>Fastest Lap:</strong> ${result.FastestLap ? result.FastestLap.Time.time : 'N/A'}<br>
                            <strong>Grid Position:</strong> ${result.grid}<br>
                            <strong>Status:</strong> ${result.status}
                        </div>
                    `;
                    resultsList.appendChild(listItem);
                });
            }
        } else {
            resultsList.innerHTML = '<li>Próximamente</li>';
        }
    }
    

    function updatePracticeResults(data) {
        practiceList.innerHTML = '';
        if (data.MRData && data.MRData.StandingsTable && data.MRData.StandingsTable.StandingsLists.length > 0) {
            const standings = data.MRData.StandingsTable.StandingsLists[0].DriverStandings;
            standings.forEach(standing => {
                const listItem = document.createElement('li');
                listItem.innerHTML = `
                    <div class="practice-item">
                        <span class="driver-name">${standing.Driver.givenName} ${standing.Driver.familyName}</span>
                        <span class="points">${standing.points} PTS</span>
                    </div>
                `;
                practiceList.appendChild(listItem);
            });
        } else {
            practiceList.innerHTML = '<li>No hay datos disponibles</li>';
        }
    }

    function updateQualifyingResults(data) {
        
        qualifyingList.innerHTML = '';
        if (data.MRData && data.MRData.RaceTable && data.MRData.RaceTable.Races.length > 0) {
            const results = data.MRData.RaceTable.Races[0].QualifyingResults;
            results.forEach(result => {
                const listItem = document.createElement('li');
                listItem.innerHTML = `
                    <div class="qualifying-item">
                        <span class="position">${result.position}</span>
                        <span class="driver-name">${result.Driver.givenName} ${result.Driver.familyName}</span>
                        <span class="constructor">${result.Constructor.name}</span>
                        <span class="time">${result.Q3 || result.Q2 || result.Q1}</span>
                    </div>
                `;
                qualifyingList.appendChild(listItem);

                
            });
        } else {
            
            qualifyingList.innerHTML = '<li>No hay datos disponibles</li>';
        }
    }

    function startAutoUpdate(round) {
        intervalId = setInterval(function() {
            fetchRaceResults(round);
            fetchFreePractice(round);
            fetchQualifying(round);
        }, 10000);
    }

    function stopAutoUpdate() {
        clearInterval(intervalId);
    }

    raceSelect.addEventListener('change', function() {
        const selectedRound = raceSelect.value;
        if (selectedRound) {
            stopAutoUpdate();
            fetchRaceResults(selectedRound);
            fetchFreePractice(selectedRound);
            fetchQualifying(selectedRound);
            startAutoUpdate(selectedRound);
        }
    });

    fetchRaces();
});

function updateRaceResults(data) {
    resultsList.innerHTML = '';
    if (data.MRData && data.MRData.RaceTable && data.MRData.RaceTable.Races.length > 0) {
        const results = data.MRData.RaceTable.Races[0].Results;
        if (results.length === 0) {
            resultsList.innerHTML = '<li>Próximamente</li>';
        } else {
            results.forEach((result, index) => {
                let placeClass = '';
                if (index === 0) placeClass = 'first-place';
                else if (index === 1) placeClass = 'second-place';
                else if (index === 2) placeClass = 'third-place';

                const listItem = document.createElement('li');
                listItem.innerHTML = `
                    <div class="result-item ${placeClass}">
                        <span class="position">${result.position}</span>
                        <span class="driver-name">${result.Driver.givenName} ${result.Driver.familyName}</span>
                        <span class="constructor">${result.Constructor.name}</span>
                        <span class="points">${result.points} PTS</span>
                    </div>
                    <div class="lap-times">
                        <strong>Fastest Lap:</strong> ${result.FastestLap ? result.FastestLap.Time.time : 'N/A'}<br>
                        <strong>Grid Position:</strong> ${result.grid}<br>
                        <strong>Status:</strong> ${result.status}
                    </div>
                `;
                resultsList.appendChild(listItem);
            });
        }
    } else {
        resultsList.innerHTML = '<li>Próximamente</li>';
    }

    
}


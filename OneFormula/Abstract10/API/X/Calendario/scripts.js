// Mapeo de nombres de países a sus códigos ISO
const countryCodeMap = {
    "Australia": "au",
    "Bahrain": "bh",
    "Saudi Arabia": "sa",
    "Azerbaijan": "az",
    "United States": "us", // Para Miami y Austin
    "Monaco": "mc",
    "Spain": "es",
    "Canada": "ca",
    "Austria": "at",
    "UK": "gb",
    "Hungary": "hu",
    "Belgium": "be",
    "Netherlands": "nl",
    "Italy": "it",
    "Singapore": "sg",
    "Japan": "jp",
    "Qatar": "qa",
    "Mexico": "mx",
    "Brazil": "br",
    "UAE": "ae",
    "China": "cn", // China agregado
    "Austin": "us", // Austin es EE.UU.
    "USA": "us"  // Miami es EE.UU.
    // Agrega más si es necesario
};


// Obtener el calendario de la temporada 2024 usando la API de Ergast
fetch('https://ergast.com/api/f1/2024.json')
.then(response => response.json())
.then(data => {
    const races = data.MRData.RaceTable.Races;
    let raceCalendar = '';

    const currentDate = new Date(); // Fecha actual

    races.forEach(race => {
        // Obtener el código del país
        const country = race.Circuit.Location.country;
        const countryCode = countryCodeMap[country] || 'unknown'; // Usa 'unknown' si el país no está en el mapeo
        
        // URL de la bandera
        const flagUrl = `https://flagpedia.net/data/flags/w580/${countryCode}.png`;

        // Comparar la fecha de la carrera con la fecha actual
        const raceDate = new Date(race.date);
        const statusText = raceDate < currentDate ? "Ya se corrió" : "No se ha corrido";
        const statusClass = raceDate < currentDate ? "status-green" : "status-red";

        raceCalendar += `
            <div class="race-item" style="background-image: url('${flagUrl}');">
                <h3>${race.raceName}</h3>
                <p><strong>Circuito:</strong> ${race.Circuit.circuitName}</p>
                <p><strong>Localización:</strong> ${race.Circuit.Location.locality}, ${race.Circuit.Location.country}</p>
                <p><strong>Fecha:</strong> ${race.date}</p>
                <p class="${statusClass}"><strong>${statusText}</strong></p>
            </div>
        `;
    });

    document.getElementById('race-calendar').innerHTML = raceCalendar;
})
.catch(error => console.log('Error:', error));
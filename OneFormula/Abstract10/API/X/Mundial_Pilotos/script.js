document.addEventListener("DOMContentLoaded", function() {
    const currentYear = new Date().getFullYear();
    const yearSelect = document.getElementById('year-select');

    // Llenar el select con los años desde 1950 hasta el actual
    for (let year = currentYear; year >= 1950; year--) {
        const option = document.createElement('option');
        option.value = year;
        option.textContent = year;
        yearSelect.appendChild(option);
    }

    // Mapa de colores de las escuderías
    const teamColors = {
        "Red Bull": "#1e41ff",      // Azul Red Bull
        "Ferrari": "#dc0000",       // Rojo Ferrari
        "McLaren": "#ff8700",       // Naranja McLaren
        "Mercedes": "#00d2be",      // Verde Agua Mercedes
        "Aston Martin": "#006f62",  // Verde Aston Martin
        "Alpine F1 Team": "#0090ff",        // Azul Alpine
        "RB F1 Team": "#2b4562",    // Azul Oscuro AlphaTauri
        "AlphaTauri" : "#2b4562",
        "Alfa Romeo": "#900000",    // Rojo Alfa Romeo
        "Haas F1 Team": "#b6babd",          // Gris Haas
        "Williams": "#005aff",      // Azul Williams
        "Lotus": "#ffcc00",         // Amarillo Lotus (Histórico)
        "Toyota": "#ff0000",        // Rojo Toyota (Histórico)
        "Jaguar": "#006f3c",        // Verde Jaguar (Histórico)
        "Renault": "#fff500",       // Amarillo Renault (Histórico)
        "Force India": "#f596c8",   // Rosa Force India (Histórico)
        "BAR": "#ffff00",           // Amarillo BAR (Histórico)
        "Minardi": "#ff9900",       // Naranja Minardi (Histórico)
        "Jordan": "#ffcc00",        // Amarillo Jordan (Histórico)
        "Sauber": "#61ff33",        // Azul Sauber (Histórico)
        "Manor": "#ff0000",         // Rojo Manor (Histórico)
        "Toro Rosso": "#4e8dce",    // Azul Toro Rosso (Histórico)
        "Brawn GP": "#ffffff",      // Blanco Brawn GP (Histórico)
        "Honda": "#e60000",         // Rojo Honda (Histórico)
        "Super Aguri": "#ff3333",   // Rojo Super Aguri (Histórico)
        "Brabham": "#002366",       // Azul Brabham (Histórico)
        "Benetton": "#006400",      // Verde Benetton (Histórico)
        "Ligier": "#0000ff",        // Azul Ligier (Histórico)
        "Prost": "#00008b",         // Azul Oscuro Prost (Histórico)
        "Arrows": "#ffa500",        // Naranja Arrows (Histórico)
        "Spyker": "#ff5f00",        // Naranja Spyker (Histórico)
        "Pacific": "#003399",       // Azul Pacific (Histórico)
        "Simtek": "#800080",        // Púrpura Simtek (Histórico)
        "Coloni": "#ffcc00",        // Amarillo Coloni (Histórico)
        "Andrea Moda": "#000000",   // Negro Andrea Moda (Histórico)
        "Osella": "#800000",        // Rojo Oscuro Osella (Histórico)
        "Fittipaldi": "#ffd700",    // Dorado Fittipaldi (Histórico)
        "March": "#008080",         // Verde Azulado March (Histórico)
        "Shadow": "#000000",        // Negro Shadow (Histórico)
        "Ensign": "#006400",        // Verde Ensign (Histórico)
        "Theodore": "#ff0000",      // Rojo Theodore (Histórico)
        "Surtees": "#ffffff",       // Blanco Surtees (Histórico)
        "HRT": "#dcdcdc",           // Gris HRT (Histórico)
    };

    // Mapa ampliado de códigos de países desde 1950
    const countryCodes = {
        "Dutch": "nl", "British": "gb", "Monegasque": "mc", "Australian": "au", "Spanish": "es", 
        "Mexican": "mx", "German": "de", "Finnish": "fi", "French": "fr", "Canadian": "ca", 
        "Italian": "it", "Japanese": "jp", "Brazilian": "br", "Austrian": "at", "Swiss": "ch", 
        "American": "us", "Russian": "ru", "Thai": "th", "Swedish": "se", "Danish": "dk", 
        "Polish": "pl", "Argentine": "ar", "Belgian": "be", "Chinese": "cn", "Portuguese": "pt", 
        "Indian": "in", "South African": "za", "New Zealander": "nz", "Chilean": "cl", 
        "Uruguayan": "uy", "Hungarian": "hu", "Czech": "cz", "Irish": "ie", "Colombian": "co", 
        "Venezuelan": "ve", "Romanian": "ro", "Indonesian": "id", "Malaysian": "my", "Singaporean": "sg", 
        "Lebanese": "lb", "Cuban": "cu", "Paraguayan": "py", "Bulgarian": "bg", "Turkish": "tr", 
        "Luxembourgish": "lu", "Norwegian": "no", "Peruvian": "pe", "Slovak": "sk", "Serbian": "rs", 
        "Croatian": "hr", "Greek": "gr", "South Korean": "kr", "Philippine": "ph", "Moroccan": "ma", 
        "Israeli": "il", "Latvian": "lv", "Estonian": "ee", "Lithuanian": "lt", "Icelandic": "is", 
        "Nigerian": "ng", "Kenyan": "ke", "Zimbabwean": "zw", "Malian": "ml", "Egyptian": "eg", 
        "Libyan": "ly", "Tunisian": "tn", "Ecuadorian": "ec", "Bolivian": "bo", "Costa Rican": "cr", 
        "Honduran": "hn", "Guatemalan": "gt", "Panamanian": "pa", "Salvadoran": "sv", 
        "Argentinian": "ar"
        // Continúa añadiendo según sea necesario
    };

    // Función para convertir el código de país ISO a emoji de bandera
    function countryCodeToEmoji(countryCode) {
        return countryCode.toUpperCase().replace(/./g, char => 
            String.fromCodePoint(char.charCodeAt(0) + 127397)
        );
    }

    // Función para obtener los datos de clasificación de Ergast API
    function obtenerClasificacion(year, usarEmoji = false) {
        const apiUrl = `http://ergast.com/api/f1/${year}/driverStandings.json`;

        fetch(apiUrl)
            .then(response => response.json())
            .then(data => {
                const standingsList = data.MRData.StandingsTable.StandingsLists[0].DriverStandings;
                const tabla = document.getElementById('f1-standings').getElementsByTagName('tbody')[0];
                tabla.innerHTML = '';  // Limpiar la tabla antes de añadir los datos

                standingsList.forEach((driverStanding, index) => {
                    const row = tabla.insertRow();

                    // Verificar la nacionalidad del piloto para obtener la bandera
                    const nationality = driverStanding.Driver.nationality;
                    const countryCode = countryCodes[nationality] || '';  // Usamos el código de país o vacío si no existe

                    // Si usarEmoji es true, usamos emoji de bandera, si no, usamos una imagen
                    let flagDisplay = '';
                    if (usarEmoji && countryCode) {
                        flagDisplay = countryCodeToEmoji(countryCode);
                    } else if (countryCode) {
                        const flagUrl = `https://flagcdn.com/24x18/${countryCode}.png`;
                        flagDisplay = `<img src="${flagUrl}" class="flag" alt="${countryCode}">`;
                    }

                    // Nombre del equipo
                    const constructor = driverStanding.Constructors[0].name;

                    // Obtener el color del equipo
                    const teamColor = teamColors[constructor] || '#000';  // Si no hay color asignado, usa negro

                    // Crear las celdas
                    row.insertCell(0).textContent = index + 1;  // Posición
                    row.insertCell(1).innerHTML = `${flagDisplay} ${driverStanding.Driver.givenName} ${driverStanding.Driver.familyName}`;  // Piloto con bandera o emoji
                    const teamCell = row.insertCell(2);  // Celda del equipo
                    teamCell.textContent = constructor;  // Nombre del equipo

                    // Aplicar el borde del color del equipo a la celda
                    teamCell.style.borderLeft = `5px solid ${teamColor}`;  // Aplicar el color de borde
                    teamCell.style.paddingLeft = '10px';  // Añadir espacio entre el borde y el texto

                    // Puntos
                    row.insertCell(3).textContent = driverStanding.points;  // Puntos
                });
            })
            .catch(error => console.error('Error al obtener la clasificación:', error));
    }

    // Cargar los datos de clasificación cuando se cambia el año
    yearSelect.addEventListener('change', function() {
        const selectedYear = yearSelect.value;
        obtenerClasificacion(selectedYear, false);  // Cambia a true si quieres usar emojis para las banderas
    });

    // Cargar la clasificación del año actual al inicio
    obtenerClasificacion(currentYear, false);  // Cambia a true si prefieres usar emojis para las banderas
});

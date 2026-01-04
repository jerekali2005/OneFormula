document.addEventListener("DOMContentLoaded", () => {
  const baseApiUrl = 'https://api.openf1.org/v1/';

  // Helper function to fetch data from API
  async function getRaceData(endpoint) {
      try {
          const response = await fetch(baseApiUrl + endpoint);
          if (!response.ok) {
              throw new Error(`HTTP error! Status: ${response.status}`);
          }
          const data = await response.json();
          console.log(`Data from ${endpoint}:`, data);  // Verifying data in console
          return data;
      } catch (error) {
          console.error(`Error fetching data from ${endpoint}:`, error);
      }
  }

  // Fetch and display different data sets
  getRaceData('race/last/details').then(displayRaceDetails);
  getRaceData('race/last/results').then(displayFinalResults);
  getRaceData('race/last/qualifying').then(displayQualifyingResults);
  getRaceData('pit').then(displayPitStops);  // Endpoint for pit stops
  getRaceData('race/last/positions').then(displayPositionProgress);
  getRaceData('radio').then(displayTeamRadio);  // Endpoint for team radio messages

  // Display race details
  function displayRaceDetails(data) {
      if (!data) {
          console.error('No race details data');
          return;
      }
      const raceInfoDiv = document.getElementById('race-info');
      const race = data.race;
      raceInfoDiv.innerHTML = `
          <p><strong>Circuito:</strong> ${race.circuit.name}</p>
          <p><strong>Ubicación:</strong> ${race.location.city}, ${race.location.country}</p>
          <p><strong>Fecha:</strong> ${race.date}</p>
          <p><strong>Hora:</strong> ${race.time}</p>
      `;
  }

  // Display final results
  function displayFinalResults(data) {
      if (!data) {
          console.error('No final results data');
          return;
      }
      const resultsDiv = document.getElementById('race-results');
      const raceResults = data.results;
      raceResults.forEach((result, index) => {
          const resultElement = document.createElement('div');
          let color = "black";
          if (index === 0) color = "gold";        // First place
          else if (index === 1) color = "silver"; // Second place
          else if (index === 2) color = "bronze"; // Third place
          else if (result.status !== "Finished") color = "red"; // Retired

          resultElement.innerHTML = `
              <p style="color: ${color};">${result.position}: ${result.driver.name} - ${result.constructor.name}</p>
          `;
          resultsDiv.appendChild(resultElement);
      });
  }

  // Display qualifying results
  function displayQualifyingResults(data) {
      if (!data) {
          console.error('No qualifying results data');
          return;
      }
      const qualyDiv = document.getElementById('qualifying-results');
      data.qualifying.forEach(result => {
          const resultElement = document.createElement('div');
          resultElement.innerHTML = `<p>${result.position}: ${result.driver.name} - ${result.constructor.name} (${result.q3_time})</p>`;
          qualyDiv.appendChild(resultElement);
      });
  }

  // Display pit stops
  function displayPitStops(data) {
      if (!data) {
          console.error('No pit stops data');
          return;
      }
      const pitStopDiv = document.getElementById('pit-stop-details');
      data.pitstops.forEach(stop => {
          const stopElement = document.createElement('div');
          stopElement.innerHTML = `<p>${stop.driver_name}: ${stop.stops} paradas, tiempo en pits: ${stop.time}</p>`;
          pitStopDiv.appendChild(stopElement);
      });
  }

  // Display position progress graph
  function displayPositionProgress(data) {
      if (!data) {
          console.error('No position progress data');
          return;
      }
      const ctx = document.getElementById('position-chart').getContext('2d');
      const labels = data.positions.map(item => item.lap);
      const datasets = data.positions.map(item => ({
          label: item.driver.name,
          data: item.positions,
          borderColor: getRandomColor(),
          fill: false
      }));

      new Chart(ctx, {
          type: 'line',
          data: {
              labels: labels,
              datasets: datasets
          },
          options: {
              scales: {
                  y: {
                      beginAtZero: true,
                      reverse: true // To show 1st position at the top
                  }
              }
          }
      });
  }

  // Display team radio messages
  function displayTeamRadio(data) {
      if (!data) {
          console.error('No team radio data');
          return;
      }
      const radioDiv = document.getElementById('radio-messages');
      data.radio.forEach(message => {
          const messageElement = document.createElement('div');
          messageElement.innerHTML = `<p>${message.driver_name} (${message.team}): "${message.message}"</p>`;
          radioDiv.appendChild(messageElement);
      });
  }

  // Helper function to generate random colors for the chart
  function getRandomColor() {
      const letters = '0123456789ABCDEF';
      let color = '#';
      for (let i = 0; i < 6; i++) {
          color += letters[Math.floor(Math.random() * 16)];
      }
      return color;
  }
});

// Tab switching function
function openTab(evt, tabName) {
  const tabcontent = document.getElementsByClassName("tabcontent");
  for (let i = 0; i < tabcontent.length; i++) {
      tabcontent[i].classList.remove("active");
  }
  document.getElementById(tabName).classList.add("active");
}

// Function to fetch live intervals from OpenF1 API
async function getLiveIntervals() {
    try {
        const response = await fetch('https://api.openf1.org/v1/intervals?session_key=lastest&interval<0.005');
        if (!response.ok) {
            throw new Error('Error fetching intervals');
        }
        const data = await response.json();

        if (data.length === 0) {
            displayNoRaceMessage();
        } else {
            updateIntervals(data);
        }
    } catch (error) {
        console.error('Error:', error);
        displayNoRaceMessage();
    }
}

// Function to update the table with driver intervals
function updateIntervals(data) {
    const tableBody = document.getElementById('intervals-table').querySelector('tbody');
    tableBody.innerHTML = ''; // Clear the table content

    data.forEach((driver, index) => {
        const row = document.createElement('tr');
        const gapToLeader = driver.gap_to_leader ? `${driver.gap_to_leader.toFixed(3)} s` : 'Leader';

        row.innerHTML = `
            <td>${index + 1}</td>
            <td>${driver.driver_number}</td>
            <td>${driver.interval.toFixed(3)}</td>
            <td>${gapToLeader}</td>
        `;
        tableBody.appendChild(row);
    });
}

// Function to display a message when no race is active
function displayNoRaceMessage() {
    const tableBody = document.getElementById('intervals-table').querySelector('tbody');
    tableBody.innerHTML = ''; // Clear the table content

    const row = document.createElement('tr');
    row.innerHTML = `<td colspan="4">No race is currently active. Please check back during a live race.</td>`;
    tableBody.appendChild(row);
}

// Call the getLiveIntervals function every 4 seconds to update the data
setInterval(getLiveIntervals, 4000);

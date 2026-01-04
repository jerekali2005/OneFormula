// Datos de los pilotos y sus cuotas de la última carrera
const pilotos = [
    { nombre: "Lando Norris", cuota: 2.20 },
    { nombre: "Max Verstappen", cuota: 7.50 },
    { nombre: "George Russell", cuota: 17.00 },
    { nombre: "Fernando Alonso", cuota: 251.00 },
    { nombre: "Esteban Ocon", cuota: 501.00 },
    { nombre: "Nico Hulkenberg", cuota: 501.00 },
    { nombre: "Valtteri Bottas", cuota: 501.00 },
    { nombre: "Charles Leclerc", cuota: 6.00 },
    { nombre: "Carlos Sainz", cuota: 11.00 },
    { nombre: "Sergio Perez", cuota: 26.00 },
    { nombre: "Lance Stroll", cuota: 301.00 },
    { nombre: "Franco Colapinto", cuota: 501.00 },
    { nombre: "Oliver Bearman", cuota: 501.00 },
    { nombre: "Yuki Tsunoda", cuota: 501.00 },
    { nombre: "Oscar Piastri", cuota: 6.00 },
    { nombre: "Lewis Hamilton", cuota: 15.00 },
    { nombre: "Alex Albon", cuota: 251.00 },
    { nombre: "Daniel Ricciardo", cuota: 501.00 },
    { nombre: "Guanyu Zhou", cuota: 501.00 },
    { nombre: "Pierre Gasly", cuota: 501.00 }
  ];
  
  // Referencia al formulario y al selector
  const selectPiloto = document.getElementById('piloto');
  const form = document.getElementById('predictionForm');
  const resultadoDiv = document.getElementById('resultado');
  
  // Llenar el select con los pilotos y sus cuotas
  pilotos.forEach(piloto => {
    const option = document.createElement('option');
    option.value = piloto.nombre;
    option.textContent = `${piloto.nombre} - Cuota: ${piloto.cuota}`;
    selectPiloto.appendChild(option);
  });
  
  // Manejar el envío del formulario
  form.addEventListener('submit', function(event) {
    event.preventDefault();
    
    const pilotoSeleccionado = selectPiloto.value;
    const cuotaPiloto = pilotos.find(p => p.nombre === pilotoSeleccionado).cuota;
    
    resultadoDiv.textContent = `Has predicho que ${pilotoSeleccionado} ganará con una cuota de ${cuotaPiloto}. ¡Buena suerte!`;
  });
  
// Arreglo que contiene las respuestas correctas
let correctas = [1, 2, 1, 1, 2];

// Arreglo donde se guardan las respuestas del usuario
let opcion_elegida = [];

// Índice de la pregunta actual
let pregunta_actual = 0;

// Función que toma el num de pregunta y el input elegido de esa pregunta
function respuesta(num_pregunta, seleccionada) {
    // Guardo la respuesta elegida
    opcion_elegida[num_pregunta] = seleccionada.value;

    // El siguiente código es para poner en color blanco
    // el fondo de los inputs para cuando elige otra opción
    // Armo el id para seleccionar el section correspondiente
    let id = "p" + num_pregunta;

    let labels = document.getElementById(id).getElementsByTagName('label');
    for (let i = 0; i < labels.length; i++) {
        labels[i].style.backgroundColor = "White";
    }
    seleccionada.parentNode.style.backgroundColor = "#cec0fc";
}

// Función para mostrar la siguiente pregunta
function mostrarSiguiente() {
    // Verifica si se seleccionó alguna opción
    if (!opcion_elegida[pregunta_actual]) {
        alert("Por favor, selecciona una respuesta antes de continuar.");
        return;
    }

    // Ocultar la pregunta actual
    document.getElementById("p" + pregunta_actual).style.display = "none";

    // Incrementar el índice de la pregunta actual
    pregunta_actual++;

    // Mostrar la siguiente pregunta, si la hay
    if (pregunta_actual < correctas.length) {
        document.getElementById("p" + pregunta_actual).style.display = "block";
    }

    // Si es la última pregunta, ocultar el botón "Siguiente" y mostrar "CORREGIR"
    if (pregunta_actual === correctas.length - 1) {
        document.getElementById("btn-siguiente").style.display = "none";
        document.getElementById("btn-corregir").style.display = "block";
    }
}

// Función para corregir respuestas y mostrar el resultado
function corregir() {
    let correct_count = 0;

    for (let i = 0; i < correctas.length; i++) {
        if (opcion_elegida[i] == correctas[i]) {
            correct_count++;
        }
    }

    document.getElementById("resultado").innerText = correct_count;

    // Enviar el formulario al servidor
    document.getElementById('quizForm').submit();
}

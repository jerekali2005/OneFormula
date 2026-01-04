// color-picker.js

function changeColor(color) {
    if (color) {
        document.body.style.backgroundColor = color;
    }
}

// Para asegurarnos de que el código se ejecuta cuando el documento está listo.
document.addEventListener('DOMContentLoaded', function() {
    var colorPicker = document.querySelector('#color-picker select');
    if (colorPicker) {
        colorPicker.addEventListener('change', function() {
            changeColor(this.value);
        });
    }
});

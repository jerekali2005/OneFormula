let container = document.querySelector(".container");
let btn = document.getElementById("spin");
let modal = document.getElementById("modal");
let span = document.getElementsByClassName("close")[0];
let number = 0;

btn.onclick = function(event) {
    event.preventDefault(); // Evitar el recargo de la página

    // Hacer una llamada AJAX para restar monedas y girar la ruleta
    fetch('ruleta.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ spin: true })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const segmentCount = container.children.length;
            const randomDegree = Math.ceil(Math.random() * 1000);
            number += randomDegree;
            container.style.transition = "transform 5s ease-out";
            container.style.transform = "rotate(" + number + "deg)";

            setTimeout(() => {
                const actualDegree = number % 360;
                const segmentDegree = 360 / segmentCount;
                const selectedIndex = Math.floor((actualDegree + segmentDegree / 2) / segmentDegree) % segmentCount;
                const selectedSegment = container.children[selectedIndex];

                const segmentNumber = selectedSegment.textContent.trim();
                handleSegment(segmentNumber);
            }, 5000);  // 5 segundos para coincidir con la transición CSS
        } else {
            alert(data.message);
        }
    });
};

span.onclick = function() {
    modal.style.display = "none";
};

window.onclick = function(event) {
    if (event.target == modal) {
        modal.style.display = "none";
    }
};

function handleSegment(segmentNumber) {
    switch (segmentNumber) {
        case '1':
            window.location.href = 'preguntasAuto.php';
            break;
        case '2':
            alert('Re-roll');
            btn.click();
            break;
        case '3':
            modal.style.display = "flex";
            break;
        case '4':
            window.location.href = 'preguntasES.php';          
            break;
        case '5':
            window.location.href = 'preguntasHIS.php';
            break;
        case '6':
            window.location.href = 'preguntasPI.php';           
            break;
        case '7':
            window.location.href = 'preguntasCI.php';
            break;
        case '8':
            window.location.href = 'preguntasCA.php';
            break;
        default:
            alert('Número de segmento no reconocido');
    }
}


document.addEventListener("DOMContentLoaded", function() {
    const purchaseBtn = document.getElementById("purchase-btn");
    const coinsInfo = document.getElementById("coins-info");
    const coinsSpan = document.getElementById("coins");
    
    // Simulación de monedas del usuario
    let userCoins = 1000; // Este valor vendría de la base de datos
  
    updateCoins();
  
    // Función para actualizar las monedas mostradas
    function updateCoins() {
      coinsSpan.textContent = userCoins;
    }
  
    // Función para comprar el pase de batalla
    function buyBattlePass() {
      const passCost = 950; // Costo del pase de batalla
  
      if (userCoins >= passCost) {
        // Si el usuario tiene suficientes monedas, se le permite comprar el pase de batalla
        userCoins -= passCost;
        updateCoins();
        alert("¡Has comprado el Battle Pass! ¡Disfruta de tus recompensas!");
        // Aquí podrías implementar la lógica para marcar el pase de batalla como comprado en la base de datos
      } else {
        alert("No tienes suficientes monedas para comprar el Battle Pass.");
      }
    }
  
    // Evento de clic para comprar el pase de batalla
    purchaseBtn.addEventListener("click", buyBattlePass);
  });
  

  document.addEventListener("DOMContentLoaded", function() {
    const purchaseBtn = document.getElementById("purchase-btn");
    const fireworksContainer = document.getElementById("fireworks");
  
    // Lista de colores disponibles
    const colors = ["#ff0000", "#000000", "#ffffff", "#ffd700"];
  
    // Evento de clic para comprar el pase de batalla
    purchaseBtn.addEventListener("click", function() {
      // Crear y agregar muchos elementos de fuegos artificiales al contenedor
      for (let i = 0; i < 500; i++) {
        createFirework();
      }
    });
  
    // Función para crear un fuego artificial en una posición y color aleatorios
    function createFirework() {
      const firework = document.createElement("div");
      firework.classList.add("firework");
      firework.style.left = Math.random() * window.innerWidth + "px";
      firework.style.top = Math.random() * window.innerHeight + "px";
      firework.style.backgroundColor = getRandomColor();
      fireworksContainer.appendChild(firework);
  
      // Eliminar el fuego artificial después de la animación
      firework.addEventListener("animationend", function() {
        firework.remove();
      });
    }
  
    // Función para obtener un color aleatorio de la lista de colores
    function getRandomColor() {
      return colors[Math.floor(Math.random() * colors.length)];
    }
  });
  

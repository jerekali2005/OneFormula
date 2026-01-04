function showPopup(id) {
    var popup = document.getElementById(id + "-popup");
    if (popup.style.display === "none") {
      popup.style.display = "block";
    } else {
      popup.style.display = "none";
    }
  }
  
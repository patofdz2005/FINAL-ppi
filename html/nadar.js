function lanzarPez() {
  const pez = document.createElement("img");
  pez.src = pecesFondo[Math.floor(Math.random() * pecesFondo.length)];
  pez.alt = "";
  pez.className = "pez-nadador";

  // altura y duración al azar
  pez.style.top = (10 + Math.random() * 75) + "vh";
  const segundos = 12 + Math.random() * 8;

  // los peces miran a la izquierda, "nadar-der" los voltea
  const animacion = Math.random() < 0.5 ? "nadar-izq" : "nadar-der";
  pez.style.animation = animacion + " " + segundos + "s linear forwards";

  pez.addEventListener("animationend", function () {
    pez.remove();
    setTimeout(lanzarPez, 3000 + Math.random() * 7000);
  });

  document.body.appendChild(pez);
}

if (pecesFondo.length > 0) {
  setTimeout(lanzarPez, 1500);
}
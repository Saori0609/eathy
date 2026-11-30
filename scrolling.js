const contenedor = document.querySelector(".contenedor2");
const btnIzq = document.querySelector("#btn-izq");
const btnDer = document.querySelector("#btn-der");

function actualizarBotones() {
  
  btnIzq.disabled = contenedor.scrollLeft <= 0;

  const enElFinal =
    contenedor.scrollLeft + contenedor.clientWidth >= contenedor.scrollWidth - 1;
  btnDer.disabled = enElFinal;
}

const paso = 370;

btnIzq.addEventListener("click", () => {
  contenedor.scrollBy({ left: -paso, behavior: "smooth" });
});

btnDer.addEventListener("click", () => {
  contenedor.scrollBy({ left: paso, behavior: "smooth" });
});

contenedor.addEventListener("scroll", actualizarBotones);
window.addEventListener("resize", actualizarBotones);
actualizarBotones();
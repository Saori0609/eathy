document.querySelectorAll(".contenedor").forEach((wrapper) => {
  const contenedor = wrapper.querySelector(".contenedor2");
  const btnIzq = wrapper.querySelector("#btn-izq");
  const btnDer = wrapper.querySelector("#btn-der");

  function actualizarBotones() {
    const enElFinal =
      contenedor.scrollLeft + contenedor.clientWidth >=
      contenedor.scrollWidth - 1;
    btnDer.disabled = enElFinal;

    btnIzq.disabled = contenedor.scrollLeft <= 0;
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
});

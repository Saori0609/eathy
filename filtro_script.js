//copilot
document.addEventListener("DOMContentLoaded", function () {
    const categoria = document.querySelector("select#categoria.drop-filtro");
    const seccionesCategoria = document.querySelectorAll(
        ".container-squared section.contenedor-opciones"
    );

    function mostrarCategoriaSeleccionada() {
        if (!categoria) {
            return;
        }

        seccionesCategoria.forEach(function (seccion) {
            const encabezado = seccion.querySelector("h3");
            if (categoria.value == "") {
                seccion.hidden = null;
                return;
            }
            seccion.hidden = !encabezado ||
                encabezado.textContent.trim() !== categoria.value.trim();
        });
    }

    if (categoria) {
        categoria.addEventListener("change", mostrarCategoriaSeleccionada);
        mostrarCategoriaSeleccionada();
    }

    const ingredientes = document.querySelectorAll(
        ".container-squared .ingr-opt input[type='checkbox']"
    );
    const listaSeleccionados = document.querySelector(".ingr-select .ingr-list");

    if (!listaSeleccionados) {
        return;
    }

    function actualizarSeleccionados() {
        listaSeleccionados.replaceChildren();

        ingredientes.forEach(function (ingrediente) {
            if (!ingrediente.checked) {
                return;
            }

            const etiqueta = ingrediente.closest(".ingr-opt").querySelector("label");
            const elemento = document.createElement("li");
            elemento.textContent = etiqueta.textContent.trim();
            listaSeleccionados.appendChild(elemento);
        });

    }

    ingredientes.forEach(function (ingrediente) {
        ingrediente.addEventListener("change", actualizarSeleccionados);
    });

    actualizarSeleccionados();
});
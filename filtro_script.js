//copilot
document.addEventListener("DOMContentLoaded", function () {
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
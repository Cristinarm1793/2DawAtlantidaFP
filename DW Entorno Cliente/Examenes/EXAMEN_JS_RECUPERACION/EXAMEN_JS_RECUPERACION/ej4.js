lista.addEventListener("click", function (event) {
    const boton = event.target.closest(".quitar");

    if (boton) {
        const li = boton.closest("li");
        li.remove();

        cuenta.textContent = "Elementos: " + lista.querySelectorAll("li").length;
    }
});
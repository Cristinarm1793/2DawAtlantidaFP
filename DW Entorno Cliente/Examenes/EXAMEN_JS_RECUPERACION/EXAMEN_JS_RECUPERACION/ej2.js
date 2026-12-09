/* <input id="extra" type="checkbox"> Opción extra
<p id="total"></p> */

const extra = document.getElementById("extra");
const total = document.getElementById("total");

function actualizar() {
    let precio = 14;

    if (extra.checked) {
        precio += 3;
    }

    total.textContent = "Total: " + precio.toFixed(2);
}

extra.addEventListener("change", actualizar);

actualizar();
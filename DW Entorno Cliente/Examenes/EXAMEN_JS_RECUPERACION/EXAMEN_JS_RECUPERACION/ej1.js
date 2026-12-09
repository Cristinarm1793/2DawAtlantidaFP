const alta = document.getElementById("alta");
const nombre = document.getElementById("nombre");
const codigo = document.getElementById("codigo");
const plazas = document.getElementById("plazas");
const aviso = document.getElementById("aviso");

alta.addEventListener("submit", function (event) {
    event.preventDefault();

    const texto = nombre.value.trim();
    const codigoTexto = codigo.value.trim();
    const numero = plazas.valueAsNumber;
    const patron = /^FOT-[0-9]{4}$/;

    if (texto.length < 4) {
        aviso.textContent = "Nombre demasiado corto";

    } else if (!patron.test(codigoTexto)) {
        aviso.textContent = "Código no válido";

    } else if (!Number.isInteger(numero) || numero < 1 || numero > 5) {
        aviso.textContent = "Número de plazas no válido";

    } else {
        aviso.textContent = "Inscripción válida";
    }
});

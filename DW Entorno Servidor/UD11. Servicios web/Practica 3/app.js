let page = 1;
let limit = 3;
let totalPages = 1;

const catalogo = document.getElementById("catalogo");
const formulario = document.getElementById("filtros");
const mensaje = document.getElementById("mensaje");

async function cargarMuebles() {

    const title = document.getElementById("title").value;
    const company = document.getElementById("company").value;
    const price = document.getElementById("price").value;

    const parametros = new URLSearchParams();

    parametros.append("page", page);
    parametros.append("limit", limit);

    if (title !== "") {
        parametros.append("title", title);
    }

    if (company !== "") {
        parametros.append("company", company);
    }

    if (price !== "") {
        parametros.append("price", price);
    }

    try {

        const respuesta = await fetch(
            "muebles_api.php?" + parametros.toString()
        );

        const resultado = await respuesta.json();

        catalogo.innerHTML = "";
        mensaje.textContent = "";

        if (!respuesta.ok) {
            if (resultado.error.message) {
                mensaje.textContent = resultado.error.message;
            } else {
                mensaje.textContent = resultado.error;
            }
            return;
        }

        resultado.data.forEach(mueble => {

            const producto = document.createElement("div");

            const titulo = document.createElement("h2");
            titulo.textContent = mueble.title;

            const imagen = document.createElement("img");
            imagen.src = mueble.image;
            imagen.alt = mueble.title;
            imagen.width = 200;

            const empresa = document.createElement("p");
            empresa.textContent = "Empresa: " + mueble.company;

            const precio = document.createElement("p");
            precio.textContent = "Precio: " + mueble.price + " €";

            producto.appendChild(titulo);
            producto.appendChild(imagen);
            producto.appendChild(empresa);
            producto.appendChild(precio);

            catalogo.appendChild(producto);
        });

        if (resultado.data.length === 0) {
            mensaje.textContent = "No se han encontrado muebles";
        }

        totalPages = resultado.pagination.pages;

        document.getElementById("pagina").textContent ="Página " + page + " de " + totalPages;
        document.getElementById("anterior").disabled = page <= 1;
        document.getElementById("siguiente").disabled = page >= totalPages;

    } catch (error) {
        console.log(error);
        catalogo.innerHTML = "";
        mensaje.textContent = "Error: " + error.message;
    }
}

formulario.addEventListener("submit", function (event) {
    event.preventDefault();
    page = 1;
    limit = parseInt(document.getElementById("limit").value);
    cargarMuebles();
});

document.getElementById("anterior").addEventListener("click", function () {

    if (page > 1) {
        page--;
        cargarMuebles();
    }
});

document.getElementById("siguiente").addEventListener("click", function () {

    if (page < totalPages) {
        page++;
        cargarMuebles();
    }
});

cargarMuebles();
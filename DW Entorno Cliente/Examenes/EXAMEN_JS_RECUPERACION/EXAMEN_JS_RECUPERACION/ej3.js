/* <h2 id="titulo"></h2>
<ul id="lista"></ul>
<p id="cuenta"></p>
const nombres = ["Retrato", "Paisaje", "Edición"]; */

const nombres = ["Retrato", "Paisaje", "Edición"];
const titulo = document.getElementById("titulo");
const lista = document.getElementById("lista");
const cuenta = document.getElementById("cuenta");

titulo.textContent = "Talleres disponibles";

for (const nombre of nombres) {
    const li = document.createElement("li");
    const boton = document.createElement("button");

    li.textContent = nombre;
    boton.textContent = "Quitar";
    boton.classList.add("quitar");

    li.appendChild(boton);
    lista.appendChild(li);
}

cuenta.textContent = "Elementos: " + lista.querySelectorAll("li").length;
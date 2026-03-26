document.getElementById("btnBuscar").addEventListener("click", cargarUsuarios);

function cargarUsuarios() {

    let texto = document.getElementById("txtBusqueda").value;

    let url = "http://localhost/tp1_prog4/lista.php?action=BUSCAR";

    if (texto !== "") {
        url += "&usuario=" + texto;
        console.log(url)
    }

    fetch(url)
    .then(response => response.json())
    .then(data => {

        let tabla = document.querySelector("#tablaUsuarios tbody");
        tabla.innerHTML = "";

        if (data.length === 0) {
            tabla.innerHTML = "<tr><td colspan='5'>No se encontraron resultados</td></tr>";
            return;
        }

        data.forEach(usuario => { // Recorre cada usuario en el array de datos

        let boton = ""; // Variable para almacenar el botón correspondiente

        let color = usuario.bloqueado === "Y" ? "red" : "green"; // Color rojo para bloqueados, verde para no bloqueados
        
        if (usuario.bloqueado === "N") {
            boton = `<button onclick="cambiarEstado(${usuario.id}, 'Y')">Bloquear</button>`;
        } else {
        boton = `<button onclick="cambiarEstado(${usuario.id}, 'N')">Desbloquear</button>`;
        }

        let fila = `
        <tr style="background-color: ${color};">
            <td>${usuario.id}</td>
            <td>${usuario.usuario}</td>
            <td>${usuario.bloqueado}</td>
            <td>${usuario.apellido}</td>
            <td>${usuario.nombre}</td>
            <td>${boton}</td>
        </tr>
    `;

    tabla.innerHTML += fila;
});

    })
    .catch(error => {
        console.error("Error:", error);
    });
}

function cambiarEstado(id, estado) {

    let url = `http://localhost/tp1_prog4/lista.php?action=BLOQUEAR&id=${id}&estado=${estado}`;

    fetch(url)
    .then(response => response.json())
    .then(data => {

        if (data.respuesta === "OK") {

            // Recargar la tabla
            cargarUsuarios();

        } else {

            alert("Error: " + data.mje);
        }

    })
    .catch(error => {
        console.error("Error:", error);
    });
}
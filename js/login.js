document.getElementById("btnLogin").addEventListener("click", login);

function login() {

    let user = document.getElementById("user").value;
    let pass = document.getElementById("pass").value;

    // Validación básica
    if (user === "" || pass === "") {
        document.getElementById("mensaje").innerText = "Completar todos los campos";
        return;
    }

    fetch(`http://localhost/tp1_prog4/login.php?user=${user}&pass=${pass}`)
    .then(response => response.json())
    .then(data => {

        if (data.respuesta === "OK") {

            window.location.href = "lista.html";

        } else {

            document.getElementById("mensaje").innerText = data.mje;

        }

    })
    .catch(error => {
        console.error("Error:", error);
    });
}
document.addEventListener("DOMContentLoaded", () => {

    const btnAgregar = document.getElementById("btnAgregar");

    btnAgregar.addEventListener("click", () => {
        alert("Aquí se abrirá el formulario para agregar un juego.");
    });

    const botonesEliminar = document.querySelectorAll(".eliminar");

    botonesEliminar.forEach(btn => {
        btn.addEventListener("click", () => {

            const confirmar = confirm("¿Deseas eliminar este juego?");

            if(confirmar){
                alert("Juego eliminado.");
            }

        });
    });

});
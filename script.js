document.addEventListener("DOMContentLoaded", function() {
    
    // Poner el cursor automáticamente en el campo de nombre al cargar la página
    const inputNombre = document.getElementById("nombre");
    if (inputNombre) {
        inputNombre.focus();
    }

    // Prevenir el doble envío del formulario
    const form = document.querySelector("form");
    if (form) {
        form.addEventListener("submit", function() {
            const btn = form.querySelector("button[type='submit']");
            btn.disabled = true;
            btn.textContent = "Registrando...";
        });
    }
});
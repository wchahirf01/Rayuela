function mostrarCampos() {
  var rol = document.getElementById("rol").value;
  document
    .getElementById("campos-alumno")
    .classList.toggle("hidden", rol !== "alumno");
  document
    .getElementById("campos-profesor")
    .classList.toggle("hidden", rol !== "profesor");
}
mostrarCampos();

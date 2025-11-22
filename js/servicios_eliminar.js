document.addEventListener("DOMContentLoaded", function () {
  const modal = document.getElementById("modalEliminarServicio");
  const btnConfirmar = document.getElementById("btnConfirmarEliminar");

  // Cerrar modal al hacer clic en el overlay
  modal.addEventListener("click", function (e) {
    if (e.target === modal) {
      window.location.href = "servicios_listar.php";
    }
  });

  // Cerrar modal con tecla ESC
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") {
      window.location.href = "servicios_listar.php";
    }
  });

  // Animación al confirmar
  btnConfirmar.addEventListener("click", function (e) {
    this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Eliminando...';
    this.style.pointerEvents = "none";
  });
});

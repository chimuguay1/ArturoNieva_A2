// Muestra un toast suave al cargar la página de resultados
const toast = document.getElementById("toast");

function showToast() {
  if (!toast) return;
  toast.classList.add("show");
  setTimeout(() => toast.classList.remove("show"), 2500); // se oculta solo
}
// Solo mostramos el toast si al menos llegó algún dato
if ("<?= $nombre . $edad . $ciudad . $pasatiempo ?>" !== "") {
  showToast();
}

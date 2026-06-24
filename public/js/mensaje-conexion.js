function mostrarAvisoConexion(mensaje, tipo = "danger") {
  let alerta = document.getElementById("alerta-conexion");
  if (!alerta) {
    alerta = document.createElement("div");
    alerta.id = "alerta-conexion";
    document.body.prepend(alerta);
  }

  // Iconos según estado
  let icono = "";
  if (tipo === "danger") {
    icono = '<i class="ri-wifi-off-line"></i>'; // Sin conexión
  } else if (tipo === "success") {
    icono = '<i class="ri-wifi-line"></i>'; // Con conexión
  }

  // Aplicar clase + contenido
  alerta.className = `alerta-${tipo}`;
  alerta.innerHTML = `${icono} <span>${mensaje}</span>`;

  // Mostrar con animación
  alerta.style.display = "block";
  requestAnimationFrame(() => {
    alerta.classList.add("mostrar");
  });
}

function ocultarAvisoConexion() {
  const alerta = document.getElementById("alerta-conexion");
  if (alerta) {
    alerta.classList.remove("mostrar");
    // Esperar transición antes de ocultar
    setTimeout(() => {
      alerta.style.display = "none";
    }, 400);
  }
}

// Verificar al cargar la página si hay conexión
document.addEventListener("DOMContentLoaded", function () {
  if (!navigator.onLine) {
    mostrarAvisoConexion("No tienes conexión a internet");
  }
});

// Detectar pérdida de conexión
window.addEventListener("offline", function () {
  mostrarAvisoConexion("No tienes conexión a internet");
});

// Detectar reconexión
window.addEventListener("online", function () {
  mostrarAvisoConexion("Conexión restablecida", "success");
  setTimeout(ocultarAvisoConexion, 3000);
});

// ========= estilos para selectores activos =========
document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll('.selector-input').forEach(wrapper => {
    const select = wrapper.querySelector('.control-selector');
    const icon   = wrapper.querySelector('.selector-icon');
    const defaultValue = select.value; // valor inicial al cargar

    function toggleActive() {
      if (select.value !== defaultValue && select.value !== "") {
        select.classList.add('active');
        icon.classList.add('active');
      } else {
        select.classList.remove('active');
        icon.classList.remove('active');
      }
    }

    select.addEventListener('change', toggleActive);
    toggleActive(); // al cargar
  });
});
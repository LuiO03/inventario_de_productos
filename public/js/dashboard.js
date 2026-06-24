// ========== INICIALIZACIÓN ========== //
document.addEventListener("DOMContentLoaded", () => {
  aplicarEstadosIniciales();
  manejarIconosLineFill();
  registrarEventosSidebarPrincipal();
  registrarEventosSidebarUsuario();
  registrarEventosOverlay();
  registrarEventoLuces();
  manejarResponsiveSidebar();
  aplicarSubMenusGuardados();
  registrarGestosSidebars();
  actualizarIconoToggleSidebar();
  abrirSubMenuConActivo();

    // 🔽 Hacer scroll hasta la opción activa
  const activo = document.querySelector("#sidebar .sidebar-menu li.active");
  if (activo) {
    activo.scrollIntoView({
      behavior: "smooth", // animación suave
      block: "center"     // centrado vertical, "nearest" para menos movimiento
    });
  }
});
const tooltip = document.getElementById('tooltip');
const sidebarLinks = document.querySelectorAll('#sidebar a, #sidebar .dropdown-btn, #sidebar [data-tooltip]');

function isSidebarClosed() {
  return document.getElementById('sidebar').classList.contains('close');
}

function abrirSubMenuConActivo() {
  let idActivo = null;

  document.querySelectorAll(".dropdown-btn").forEach((btn) => {
    const subMenu = btn.nextElementSibling;
    if (!subMenu) return;

    if (subMenu.querySelector("li.active")) {
      subMenu.classList.add("show");
      btn.classList.add("rotate");
      idActivo = btn.getAttribute("data-id"); // guardar id del submenu activo
    } else {
      subMenu.classList.remove("show");
      btn.classList.remove("rotate");
    }
  });

  // 🔒 Guardar SOLO el que contiene el activo
  if (idActivo) {
    localStorage.setItem("submenu-abierto", idActivo);
  } else {
    localStorage.removeItem("submenu-abierto");
  }
}

sidebarLinks.forEach(link => {
  link.addEventListener('mouseenter', () => {
    if (!isSidebarClosed()) return;

    tooltip.textContent = link.dataset.label || link.dataset.tooltip;

    const rect = link.getBoundingClientRect();
    const tooltipHeight = tooltip.offsetHeight;

    tooltip.style.top = rect.top + window.scrollY + rect.height / 2 - tooltipHeight / 2 + 'px';
    tooltip.style.left = rect.right + 10 + 'px';

    tooltip.classList.add('show');
  });

  link.addEventListener('mouseleave', () => {
    tooltip.classList.remove('show');
  });

  link.addEventListener('mousemove', () => {
    if (!isSidebarClosed()) return;
    const rect = link.getBoundingClientRect();
    const tooltipHeight = tooltip.offsetHeight;

    tooltip.style.top = rect.top + window.scrollY + rect.height / 2 - tooltipHeight / 2 + 'px';
    tooltip.style.left = rect.right + 10 + 'px';
  });
});


// ========== SUBMENÚ ========== //
function toggleSubMenu(btn) {
  const subMenu = btn.nextElementSibling;
  const isOpen = subMenu.classList.contains("show");

  // 🔒 Cerrar todos los demás submenús
  document.querySelectorAll(".dropdown-btn").forEach((otherBtn) => {
    otherBtn.classList.remove("rotate");
    const otherMenu = otherBtn.nextElementSibling;
    if (otherMenu) otherMenu.classList.remove("show");
  });

  // 🔄 Alternar el menú actual
  if (!isOpen) {
    subMenu.classList.add("show");
    btn.classList.add("rotate");

    // 👉 Guardar solo este en localStorage
    const id = btn.getAttribute("data-id");
    if (id) {
      localStorage.setItem("submenu-abierto", id);
    }
  } else {
    // Si lo cierro, limpio localStorage
    subMenu.classList.remove("show");
    btn.classList.remove("rotate");
    localStorage.removeItem("submenu-abierto");
  }
}

function aplicarSubMenusGuardados() {
  const idGuardado = localStorage.getItem("submenu-abierto");
  if (!idGuardado) return;

  const btn = document.querySelector(`.dropdown-btn[data-id="${idGuardado}"]`);
  if (btn) {
    const subMenu = btn.nextElementSibling;
    subMenu.style.transition = "none";
    subMenu.classList.add("show");
    btn.classList.add("rotate");
    requestAnimationFrame(() => (subMenu.style.transition = ""));
  }
}


// ========== OVERLAY Y ESCAPE ========== //
function registrarEventosOverlay() {
  const overlay = document.getElementById("overlay");
  overlay.addEventListener("click", cerrarSidebars);
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") cerrarSidebars();
  });
}

function cerrarSidebars() {
  const sidebar = document.getElementById("sidebar");
  const userSidebar = document.getElementById("userSidebar");
  const overlay = document.getElementById("overlay");
  const userBtn = document.getElementById("user-hamburger-btn");

  sidebar.classList.remove("show");
  userSidebar.classList.remove("open");
  overlay.classList.remove("active");
  document.body.classList.remove("no-scroll");

  sidebar.style.left = "";
  userSidebar.style.right = "";
  overlay.style.opacity = "";
  // 🔄 resetear botón hamburguesa
  if (userBtn) userBtn.classList.remove("active");
}

// ========== SIDEBAR PRINCIPAL ========== //
function registrarEventosSidebarPrincipal() {
  const toggleBtn = document.getElementById("toggle-btn");
  const toggleIcon = document.getElementById("toggle-icon");

  toggleBtn?.addEventListener("click", () => {
    const sidebar = document.getElementById("sidebar");
    const overlay = document.getElementById("overlay");

    if (window.innerWidth <= 800) {
      const userSidebar = document.getElementById("userSidebar");
      userSidebar.classList.remove("open");
      userSidebar.style.right = "";

      const abierto = sidebar.classList.toggle("show");
      overlay.classList.toggle("active", abierto);
      document.body.classList.toggle("no-scroll", abierto);
      sidebar.style.left = abierto ? "0" : "";

      // Siempre mostrar flecha a la derecha en modo móvil
      if (toggleIcon) {
        toggleIcon.className = "ri-arrow-right-double-fill";
      }
    } else {
      const estaCerrado = sidebar.classList.toggle("close");

      // Actualizar clase en <html>
      document.documentElement.classList.toggle("sidebar-cerrado", estaCerrado);

      // Guardar estado en localStorage
      localStorage.setItem("sidebar-estado", estaCerrado ? "close" : "open");

      // Cambiar ícono según estado
      if (toggleIcon) {
        toggleIcon.className = estaCerrado
          ? "ri-arrow-right-double-fill"
          : "ri-arrow-left-double-fill";
      }
    }

    actualizarIconoToggleSidebar(); // 🔁 icono después de cada clic
  });
}

function actualizarIconoToggleSidebar() {
  const sidebar = document.getElementById("sidebar");
  const toggleIcon = document.getElementById("toggle-icon");

  if (!toggleIcon) return;

  if (window.innerWidth <= 800) {
    // Siempre a la derecha en móvil
    toggleIcon.className = "ri-arrow-right-double-fill";
  } else {
    // En escritorio, depende de si el sidebar está cerrado
    const estaCerrado = sidebar.classList.contains("close");
    toggleIcon.className = estaCerrado
      ? "ri-arrow-right-double-fill"
      : "ri-arrow-left-double-fill";
  }
}

// ========== SIDEBAR USUARIO ========== //
function registrarEventosSidebarUsuario() {
  const configBtn = document.querySelector(".topbar-right .user-hamburger-btn");
  const userSidebar = document.getElementById("userSidebar");
  const overlay = document.getElementById("overlay");

  const toggle = () => {
    const sidebar = document.getElementById("sidebar");
    sidebar.classList.remove("show");
    sidebar.style.left = "";

    const abierto = userSidebar.classList.toggle("open");

    if (abierto) {
      overlay.classList.add("active");
      document.body.classList.add("no-scroll");
      userSidebar.style.right = "0";
    } else {
      overlay.classList.remove("active");
      document.body.classList.remove("no-scroll");
      userSidebar.style.right = "";

      // 🔄 limpiar estilos extra del overlay
      overlay.style.opacity = "";
      overlay.style.transition = "";
    }

    // 🔄 sincronizar el botón
    if (configBtn) {
      configBtn.classList.toggle("active", abierto);
    }
  };

  configBtn?.addEventListener("click", toggle);
}

// ========== ICONOS LINE A FILL ========== //
function manejarIconosLineFill() {
  document.querySelectorAll(".icon").forEach((icono) => {
    const claseLine = [...icono.classList].find((c) => c.endsWith("-line"));
    if (!claseLine) return;

    const claseFill = claseLine.replace("-line", "-fill");
    icono.dataset.line = claseLine;
    icono.dataset.fill = claseFill;

    const li = icono.closest("li");
    if (!li) return;

    if (li.classList.contains("active")) {
      icono.classList.replace(claseLine, claseFill);
    }

    li.addEventListener("mouseenter", () => {
      if (!li.classList.contains("active")) {
        icono.classList.replace(icono.dataset.line, icono.dataset.fill);
      }
    });

    li.addEventListener("mouseleave", () => {
      if (!li.classList.contains("active")) {
        icono.classList.replace(icono.dataset.fill, icono.dataset.line);
      }
    });
  });
}

// ========== ESTADO INICIAL ========== //
function aplicarEstadosIniciales() {
  const sidebar = document.getElementById("sidebar");

  // Restaurar estado del sidebar
  const estado = localStorage.getItem("sidebar-estado");
  if (estado === "close") {
    sidebar.classList.add("close");
  } else {
    sidebar.classList.remove("close");
  }
}

// ========== TOGGLE MODO OSCURO ========== //
function registrarEventoLuces() {
  const footerContent = document.querySelector(".sidebar-footer-content");
  const darkToggle = document.getElementById("darkToggle");
  const modoIcono = document.getElementById("modoIcono");
  const modoTexto = document.getElementById("modoTexto");

  if (footerContent && darkToggle && modoIcono && modoTexto) {
    // Al hacer clic en toda el área
    footerContent.addEventListener("click", (e) => {
      if (!e.target.closest("label")) {
        darkToggle.checked = !darkToggle.checked;
        darkToggle.dispatchEvent(new Event("change"));
      }
    });

    const actualizarEstadoLuces = () => {
      const activado = darkToggle.checked;

      // ✅ APLICA LA CLASE AL <html>
      document.documentElement.classList.toggle("light-mode", activado);

      // ✅ GUARDA EN LOCALSTORAGE
      localStorage.setItem("theme", activado ? "light" : "dark");

      // Animación e íconos
      modoIcono.classList.toggle("ri-lightbulb-line", !activado);
      modoIcono.classList.toggle("ri-lightbulb-fill", activado);
      modoIcono.classList.add("rotar");
      setTimeout(() => modoIcono.classList.remove("rotar"), 400);

      modoTexto.classList.add("cambiando");
      setTimeout(() => {
        const nuevoTexto = activado ? "Apagar Luces" : "Prender Luces";
        modoTexto.textContent = nuevoTexto;
        footerContent.setAttribute("data-label", nuevoTexto);
        modoTexto.classList.remove("cambiando");
      }, 150);
    };

    // Cambiar tema al mover el switch
    darkToggle.addEventListener("change", actualizarEstadoLuces);

    // ✅ Aplicar estado guardado
    const temaGuardado = localStorage.getItem("theme");
    const debeSerClaro = temaGuardado === "light";
    darkToggle.checked = debeSerClaro;
    document.documentElement.classList.remove("light-mode");
    if (debeSerClaro) {
      document.documentElement.classList.add("light-mode");
    }
    actualizarEstadoLuces();
  }
}
// ========== MODO RESPONSIVE ========== //
function manejarResponsiveSidebar() {
  const sidebar = document.getElementById("sidebar");
  const userSidebar = document.getElementById("userSidebar");
  const overlay = document.getElementById("overlay");

  const aplicarModoResponsive = () => {
    const esMovil = window.innerWidth <= 800;
    if (esMovil) {
      sidebar.classList.remove("close");
    } else {
      sidebar.classList.remove("show");
      userSidebar.classList.remove("open");
      overlay.classList.remove("active");
      document.body.classList.remove("no-scroll");
    }
  };

  aplicarModoResponsive();
  window.addEventListener("resize", () => {
    aplicarModoResponsive();
    actualizarIconoToggleSidebar(); // 🔁 icono al cambiar tamaño
  });
}

// ========== GESTOS DESDE BORDES ========== //
let estadoInicial = { leftOpen: false, rightOpen: false };
function registrarGestosSidebars() {
  const sidebar = document.getElementById("sidebar");
  const userSidebar = document.getElementById("userSidebar");
  const overlay = document.getElementById("overlay");
  const maxSidebarWidth = 250;
  const umbral = 60;
  const bordeActivacion = 60;

  let startX = null;
  let currentX = null;
  let dragging = false;
  let tipo = null;

  document.body.addEventListener("touchstart", (e) => {
    if (window.innerWidth > 800 || e.touches.length !== 1) return;
    startX = e.touches[0].clientX;
    currentX = startX;
    dragging = true;

    estadoInicial = {
      leftOpen: sidebar.classList.contains("show"),
      rightOpen: userSidebar.classList.contains("open"),
    };
    const touchY = e.touches[0].clientY;
    const target = e.target;
    const scrollable = target.closest(".sidebar-menu"); // Asegúrate de usar el selector correcto

    if (scrollable && scrollable.scrollHeight > scrollable.clientHeight) {
      tipo = "scrolling"; // Bloquea gestos si el contenido tiene scroll vertical
      return;
    }
    if (
      target.closest("#sidebar")?.scrollHeight >
      target.closest("#sidebar")?.clientHeight
    ) {
      // Marca que estamos tocando dentro de un contenedor con scroll vertical
      tipo = "scrolling"; // ✋ Bloquea gestos laterales
      return;
    }

    if (sidebar.classList.contains("show") && startX < maxSidebarWidth) {
      tipo = "cerrar-left";
    } else if (
      userSidebar.classList.contains("open") &&
      startX > window.innerWidth - maxSidebarWidth
    ) {
      tipo = "cerrar-right";
    } else if (startX < bordeActivacion) {
      tipo = "left";
    } else if (startX > window.innerWidth - bordeActivacion) {
      tipo = "right";
    } else {
      tipo = null;
    }
  });

  document.body.addEventListener("touchmove", (e) => {
    if (!dragging || !tipo || tipo === "scrolling") return;
    currentX = e.touches[0].clientX;
    const deltaX = currentX - startX;

    overlay.classList.add("active");
    overlay.style.transition = "none";

    let progreso = Math.min(Math.abs(deltaX) / maxSidebarWidth, 1);

    if (estadoInicial.leftOpen || estadoInicial.rightOpen) {
      overlay.style.opacity = "0.8";
    } else {
      if (tipo === "left") {
        overlay.style.opacity = (progreso * 0.8).toFixed(2);
      } else if (tipo === "right") {
        overlay.style.opacity = (progreso * 0.8).toFixed(2);
      } else {
        overlay.style.opacity = "0";
      }
    }

    // 👉 solo mover sidebar según tipo
    if (tipo === "left") {
      const pos = Math.min(
        Math.max(-maxSidebarWidth + deltaX, -maxSidebarWidth),
        0
      );
      sidebar.style.transition = "none";
      sidebar.style.left = `${pos}px`;
    } else if (tipo === "right") {
      const pos = Math.min(
        Math.max(-maxSidebarWidth - deltaX, -maxSidebarWidth),
        0
      );
      userSidebar.style.transition = "none";
      userSidebar.style.right = `${pos}px`;
    } else if (tipo === "cerrar-left") {
      const pos = Math.min(Math.max(deltaX, -maxSidebarWidth), 0);
      sidebar.style.transition = "none";
      sidebar.style.left = `${pos}px`;
    } else if (tipo === "cerrar-right") {
      const pos = Math.min(Math.max(-deltaX, -maxSidebarWidth), 0);
      userSidebar.style.transition = "none";
      userSidebar.style.right = `${pos}px`;
    }
  });

  document.body.addEventListener("touchend", () => {
    if (!dragging || !tipo || tipo === "scrolling") return;
    dragging = false;

    overlay.style.transition = "opacity 0.3s ease";
    const deltaX = currentX - startX;
    const userBtn = document.getElementById("user-hamburger-btn");

    sidebar.style.transition = "left 0.2s ease";
    userSidebar.style.transition = "right 0.2s ease";

    if (tipo === "left" && deltaX > umbral) {
      userSidebar.classList.remove("open");
      userSidebar.style.right = "";

      sidebar.classList.add("show");
      sidebar.style.left = "0";
      overlay.classList.add("active");
      overlay.style.opacity = "0.8";
      document.body.classList.add("no-scroll");
    } else if (tipo === "right" && deltaX < -umbral) {
      sidebar.classList.remove("show");
      sidebar.style.left = "";

      userSidebar.classList.add("open");
      userSidebar.style.right = "0";
      overlay.classList.add("active");
      overlay.style.opacity = "0.8";
      document.body.classList.add("no-scroll");
      if (userBtn) userBtn.classList.add("active");
    } else if (tipo === "cerrar-left" && deltaX < -umbral) {
      cerrarSidebars();
    } else if (tipo === "cerrar-right" && deltaX > umbral) {
      cerrarSidebars();
    } else {
      // rebote → mantener estado
      if (tipo.startsWith("cerrar")) {
        if (tipo === "cerrar-left") {
          sidebar.style.left = "0";
          overlay.style.opacity = "0.8";
        } else if (tipo === "cerrar-right") {
          userSidebar.style.right = "0";
          overlay.style.opacity = "0.8";
        }
      } else {
        if (tipo === "left") {
          sidebar.style.left = "";
        } else if (tipo === "right") {
          userSidebar.style.right = "";
        }
        if (
          !sidebar.classList.contains("show") &&
          !userSidebar.classList.contains("open")
        ) {
          overlay.classList.remove("active");
        }
      }
    }

    tipo = null;
  });
}

// validaciones-generales.js
// ==========================
// VALIDACIÓN DE CAMPOS
// ==========================
export function validarCampo({
  id,
  iconoId,
  estadoId,
  errorId,
  label,
  min = 0,
  max = Infinity,
  esSelect = false,
  requerido = false,
  tipo = null,
}) {
  const input = document.getElementById(id);
  const icono = document.getElementById(iconoId);
  const estado = document.getElementById(estadoId);
  const error = document.getElementById(errorId);

  // Función principal de validación
  function validar() {
    const valor = input.value.trim();
    let valido = true;
    let mensaje = "";

    // Validación por tipo
    if (tipo === "correo") {
      const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (valor === "") {
        if (requerido) {
          valido = false;
          mensaje = `<i class="ri-error-warning-fill"></i>&ensp;El ${label} es obligatorio.`;
        }
      } else if (!regex.test(valor)) {
        valido = false;
        mensaje = `<i class="ri-error-warning-fill"></i>&ensp;Ingrese un ${label.toLowerCase()} válido.`;
      }
    } else if (tipo === "contrasena") {
      const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;
      if (valor === "") {
        if (requerido) {
          valido = false;
          mensaje = `<i class="ri-error-warning-fill"></i>&ensp;La ${label} es obligatoria.`;
        }
      } else if (!regex.test(valor)) {
        valido = false;
        mensaje = `<i class="ri-error-warning-fill"></i>&ensp;La ${label} debe tener mínimo 8 caracteres, mayúsculas, minúsculas, número y símbolo.`;
      }
    } else if (tipo === "contrasena-confirm") {
      const pass = document.getElementById("contrasena").value.trim();
      if (valor !== "" || pass !== "") {
        if (valor === "") {
          valido = false;
          mensaje = `<i class="ri-error-warning-fill"></i>&ensp;Debe repetir la contraseña.`;
        } else if (valor !== pass) {
          valido = false;
          mensaje = `<i class="ri-error-warning-fill"></i>&ensp;Las contraseñas no coinciden.`;
        }
      }
    } else if (tipo === "dni") {
      const regex = /^\d{8}$/;
      if (valor === "") {
        if (requerido) {
          valido = false;
          mensaje = `<i class="ri-error-warning-fill"></i>&ensp;El ${label} es obligatorio.`;
        }
      } else if (!regex.test(valor)) {
        valido = false;
        mensaje = `<i class="ri-error-warning-fill"></i>&ensp;El ${label} debe tener 8 dígitos numéricos.`;
      }
    } else if (tipo === "telefono") {
      const regex = /^\d{9,12}$/;
      const valorClean = valor.replace(/[\s-]/g, "");
      if (valorClean === "") {
        if (requerido) {
          valido = false;
          mensaje = `<i class="ri-error-warning-fill"></i>&ensp;El ${label} es obligatorio.`;
        }
      } else if (!regex.test(valorClean)) {
        valido = false;
        mensaje = `<i class="ri-error-warning-fill"></i>&ensp;El ${label} debe tener entre 9 y 12 dígitos numéricos.`;
      }
    } else {
      // Validación estándar (texto o select)
      if (esSelect) {
        if (valor === "" && requerido) {
          valido = false;
          mensaje = `<i class="ri-error-warning-fill"></i>&ensp;Debe seleccionar un ${label}.`;
        }
      } else {
        if (valor === "") {
          if (requerido) {
            valido = false;
            mensaje = `<i class="ri-error-warning-fill"></i>&ensp;${label} es obligatorio.`;
          }
        } else if (valor.length < min) {
          valido = false;
          mensaje = `<i class="ri-error-warning-fill"></i>&ensp;${label} debe tener al menos ${min} caracteres.`;
        } else if (valor.length > max) {
          valido = false;
          mensaje = `<i class="ri-error-warning-fill"></i>&ensp;${label} no puede superar ${max} caracteres.`;
        }
      }
    }

    // Mostrar estilos y mensaje
    error.innerHTML = mensaje;
    input.classList.toggle("input-error", !valido);
    input.classList.toggle("input-success", valido && valor !== "");
    icono.classList.toggle("icono-error", !valido);
    icono.classList.toggle("icono-success", valido && valor !== "");
    estado.classList.toggle("ri-close-circle-fill", !valido);
    estado.classList.toggle("ri-checkbox-circle-fill", valido && valor !== "");
    estado.style.color = valido
      ? "var(--color-success)"
      : "var(--color-danger)";
    estado.style.display = valor === "" && !requerido ? "none" : "inline-block";

    return valido;
  }

  // Evento del input
  const evento = esSelect ? "change" : "blur";
  input.addEventListener(evento, validar);
  input.addEventListener("blur", validar);

  estado.addEventListener("click", () => {
    if (estado.classList.contains("ri-close-circle-fill")) {
      input.value = "";
      input.dispatchEvent(new Event("blur"));
      input.focus();
    }
  });

  // Guardar función de validación en el input para usar en el submit
  input._validarFn = validar;
  return validar;
}

// ==========================
// VALIDACIÓN DE IMAGEN
// ==========================
export function validarImagen({ requerido = false } = {}) {
  const inputImagen = document.getElementById("imagen");
  const imgPreview = document.getElementById("preview-imagen");
  const icono = document.getElementById("upload-icon");
  const texto = document.getElementById("preview-texto");
  const errorImagen = document.getElementById("error-imagen");
  const archivo = inputImagen.files[0];

  let valido = true;
  let mensaje = "";

  if (!archivo) {
    if (requerido) {
      valido = false;
      mensaje = `<i class="ri-error-warning-fill"></i>&ensp;La imagen es obligatoria.`;
    }
  } else {
    const maxSize = 3 * 1024 * 1024; // 3MB
    const tiposPermitidos = ["image/jpeg", "image/png", "image/webp"];
    if (archivo.size > maxSize) {
      valido = false;
      mensaje = `<i class="ri-error-warning-fill"></i>&ensp;La imagen excede 3 MB.`;
    } else if (!tiposPermitidos.includes(archivo.type)) {
      valido = false;
      mensaje = `<i class="ri-error-warning-fill"></i>&ensp;Formato no permitido (JPG, PNG, WebP).`;
    }
  }

  if (!valido) {
    errorImagen.innerHTML = mensaje;
    inputImagen.classList.add("input-error");
    inputImagen.classList.remove("input-success");
    // ✅ Mantener la preview visible aunque sea inválida
    if (archivo && imgPreview.src === "") {
      const reader = new FileReader();
      reader.onload = (e) => {
        imgPreview.src = e.target.result;
        imgPreview.style.display = "block";
        icono.style.display = "none";
        texto.style.display = "none";
      };
      reader.readAsDataURL(archivo);
    }
  } else {
    errorImagen.innerHTML = "";
    inputImagen.classList.remove("input-error");
    inputImagen.classList.add("input-success");
  }

  return valido;
}

// ==========================
// VALIDACIÓN DE FORMULARIO
// ==========================
export function validarFormulario({ formSelector, campos, imagen = null }) {
  const form = document.querySelector(formSelector);
  // en validarFormulario
  if (imagen) {
    const inputImagen = document.getElementById("imagen");
    inputImagen.addEventListener("change", () => validarImagen(imagen));
  }

  form.addEventListener("submit", function (e) {
    let hayError = false;

    // Validar todos los campos
    campos.forEach(({ id }) => {
      const campo = document.getElementById(id);
      if (campo && campo._validarFn && !campo._validarFn()) {
        hayError = true;
      }
    });

    // Validar imagen (si se configuró)
    if (imagen) {
      if (!validarImagen(imagen)) hayError = true;
    }

    if (hayError) e.preventDefault();
  });
}

// ==========================
// BOTÓN LIMPIAR CAMPOS (FIX)
// ==========================
const btnLimpiar = document.getElementById("btnLimpiar");
if (btnLimpiar) {
  btnLimpiar.addEventListener("click", () => {
    // Si la página define un array `campos` (como en tus vistas), lo reutilizamos.
    // Si no existe, usamos una lista por defecto.
    const camposALimpiar =
      typeof campos !== "undefined" && Array.isArray(campos)
        ? campos.map((c) => ({
            id: c.id,
            evento: c.esSelect ? "change" : "blur",
          }))
        : [
            { id: "nombre", evento: "blur" },
            { id: "apellido", evento: "blur" },
            { id: "descripcion", evento: "blur" },
            { id: "estado", evento: "change" },
            { id: "correo", evento: "blur" },
            { id: "contrasena", evento: "blur" },
            { id: "direccion", evento: "blur" },
            { id: "dni", evento: "blur" },
            { id: "telefono", evento: "blur" },
            { id: "rol_id", evento: "change" },
          ];

    camposALimpiar.forEach(({ id, evento }) => {
      const input = document.getElementById(id);
      if (!input) return; // skip si no existe el campo en la vista actual

      if (input.tagName === "SELECT") {
        input.selectedIndex = 0;
      } else if (input.type === "checkbox" || input.type === "radio") {
        input.checked = false;
      } else {
        input.value = "";
      }

      // Disparamos el evento adecuado para que la UI y validaciones respondan
      input.dispatchEvent(new Event(evento));
    });

    // Reset de imagen — buscamos el input por su id en el DOM (si existe)
    const inputImagenEl = document.getElementById("imagen");
    if (inputImagenEl) inputImagenEl.value = "";

    const imgPreview = document.getElementById("preview-imagen");
    const icono = document.getElementById("upload-icon");
    const texto = document.getElementById("preview-texto");

    if (imgPreview) {
      imgPreview.src = "";
      imgPreview.style.display = "none";
    }
    if (icono) icono.style.display = "block";
    if (texto) texto.style.display = "block";

    // Forzar validación visual de la imagen (opcional: requerido false por defecto)
    validarImagen({ requerido: false });
  });
}

// ==========================
// GALERÍA DE IMÁGENES
// ==========================
export function initGaleria({ btnId, inputId, previewId }) {
  const btnAgregar = document.getElementById(btnId);
  const inputGaleria = document.getElementById(inputId);
  const previewGaleria = document.getElementById(previewId);
  const errorGaleria = document.getElementById("error-galeria");

  let imagenesSeleccionadas = [];

  const maxImagenes = parseInt(inputGaleria.dataset.maxImagenes) || 5;
  const maxSizeMB = parseInt(inputGaleria.dataset.maxSize) || 3;
  const requerido = inputGaleria.dataset.requerido === "true";
  const formatosPermitidos = ["image/jpeg", "image/png", "image/webp"];

  btnAgregar.addEventListener("click", () => inputGaleria.click());

  inputGaleria.addEventListener("change", (e) => {
    const files = Array.from(e.target.files);
    let mensajesError = [];
    let limiteSuperado = false;

    files.forEach((file) => {
      if (imagenesSeleccionadas.length >= maxImagenes) {
        limiteSuperado = true;
        return;
      }
      if (file.size > maxSizeMB * 1024 * 1024) {
        mensajesError.push(
          `Una imagen excede el tamaño máximo permitido de ${maxSizeMB} MB.`
        );
        return;
      }
      if (!formatosPermitidos.includes(file.type)) {
        mensajesError.push(`Una imagen tiene un formato no permitido.`);
        return;
      }

      imagenesSeleccionadas.push(file);

      const reader = new FileReader();
      // Dentro de reader.onload en initGaleria
      reader.onload = () => {
        const div = document.createElement("div");
        div.classList.add("imagen-miniatura");

        const img = document.createElement("img");
        img.src = reader.result;
        img.alt = file.name; // opcional
        img.classList.add("imagen-visoreable"); // 👈 aplicar clase
        img.setAttribute("data-lg-group", "post-galeria"); // 👈 agrupar en la misma galería
        div.appendChild(img);

        const btnEliminar = document.createElement("button");
        btnEliminar.classList.add("btn-quitar-galeria");
        btnEliminar.innerHTML = '<i class="ri-close-circle-fill"></i>';
        btnEliminar.addEventListener("click", () => {
          const index = imagenesSeleccionadas.indexOf(file);
          if (index > -1) imagenesSeleccionadas.splice(index, 1);
          div.remove();
          actualizarInput();
          actualizarError();
        });
        div.appendChild(btnEliminar);

        previewGaleria.appendChild(div);
      };
      reader.readAsDataURL(file);
    });

    if (limiteSuperado) {
      mensajesError.unshift(`No puede subir más de ${maxImagenes} imágenes.`);
    }

    inputGaleria.value = "";
    actualizarInput();
    actualizarError(mensajesError);
  });

  function actualizarInput() {
    const dataTransfer = new DataTransfer();
    imagenesSeleccionadas.forEach((file) => dataTransfer.items.add(file));
    inputGaleria.files = dataTransfer.files;
  }

  function actualizarError(mensajes = []) {
    let mensajeFinal = "";
    if (requerido && imagenesSeleccionadas.length === 0) {
      mensajeFinal = "Debe seleccionar al menos una imagen.";
    } else if (mensajes.length > 0) {
      mensajeFinal = mensajes.join("<br>");
    }
    errorGaleria.innerHTML = mensajeFinal
      ? `<i class="ri-error-warning-fill"></i>&ensp;${mensajeFinal}`
      : "";
  }

  return {
    validar: () => {
      actualizarError();
      return !errorGaleria.innerHTML;
    },
  };
}

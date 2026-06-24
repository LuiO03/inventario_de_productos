const inputImagen   = document.getElementById('imagen');
const imgPreview    = document.getElementById('preview-imagen'); // solo esta vez
const icono         = document.getElementById('upload-icon');
const texto         = document.getElementById('preview-texto');
const nombreArchivo = document.getElementById('nombre-archivo');
const inputQuitar   = document.getElementById('quitar-imagen');
const dropArea      = document.getElementById('preview-container');
const btnQuitar     = document.getElementById('btn-quitar-imagen');

const wrapper = document.createElement("div");
wrapper.id = "lightgallery-wrapper";
document.body.appendChild(wrapper);

// Inicializar visor en la imagen preview
if (imgPreview) {
  imgPreview.style.cursor = "pointer";

  imgPreview.addEventListener("click", () => {
    if (!imgPreview.src) return; // si no hay imagen cargada, no abrir

    wrapper.innerHTML = ""; // limpiar para evitar duplicados

    const link = document.createElement("a");
    link.href = imgPreview.src;
    link.dataset.subHtml = "<h4>Vista previa</h4>";
    wrapper.appendChild(link);

    const gallery = lightGallery(wrapper, {
      selector: "a",
      plugins: [lgThumbnail, lgZoom],
      thumbnail: true,
      zoom: true,
      download: false
    });

    gallery.openGallery(0);
  });
}



// Solo inicializar si existe el área de preview
if (inputImagen && imgPreview && dropArea) {
  const mostrarPreview = (archivo) => {
    const reader = new FileReader();
    reader.onload = e => {
      imgPreview.src = e.target.result;
      imgPreview.style.display = 'block';
      icono.style.display = 'none';
      texto.style.display = 'none';
      if (nombreArchivo) {
        nombreArchivo.style.display = 'block';
        nombreArchivo.textContent = archivo.name;
        nombreArchivo.title = archivo.name;
      }
      inputQuitar.value = '0';
    };
    reader.readAsDataURL(archivo);
  };

  const procesarArchivo = (archivo) => {
    if (!archivo) return;

    const maxSize = 3 * 1024 * 1024; // 3MB
    const tiposPermitidos = ['image/jpeg', 'image/png', 'image/webp'];
    const errorImagen = document.getElementById('error-imagen');

    let valido = true;
    let mensaje = '';

    if (archivo.size > maxSize) {
      valido = false;
      mensaje = `<i class="ri-error-warning-fill"></i>&ensp;La imagen excede 3 MB.`;
    } else if (!tiposPermitidos.includes(archivo.type)) {
      valido = false;
      mensaje = `<i class="ri-error-warning-fill"></i>&ensp;Formato no permitido (JPG, PNG, WebP).`;
    }

    // Mostrar preview SIEMPRE
    const reader = new FileReader();
    reader.onload = e => {
      imgPreview.src = e.target.result;
      imgPreview.style.display = 'block';
      icono.style.display = 'none';
      texto.style.display = 'none';
      if (nombreArchivo) {
        nombreArchivo.style.display = 'block';
        nombreArchivo.textContent = archivo.name;
        nombreArchivo.title = archivo.name;
      }
    };
    reader.readAsDataURL(archivo);

    // Mostrar mensaje de error si no es válido
    if (!valido) {
      errorImagen.innerHTML = mensaje;
      inputImagen.classList.add('input-error');
      inputImagen.classList.remove('input-success');
    } else {
      errorImagen.innerHTML = '';
      inputImagen.classList.remove('input-error');
      inputImagen.classList.add('input-success');
    }

    inputQuitar.value = '0';
  };

  // Selección mediante input
  inputImagen.addEventListener('change', () => {
    const archivo = inputImagen.files[0];
    procesarArchivo(archivo);
  });

  // Drag & Drop
  dropArea.addEventListener('drop', e => {
    e.preventDefault();
    const archivos = e.dataTransfer.files;
    if (archivos.length > 0) {
      inputImagen.files = archivos;
      procesarArchivo(archivos[0]);
    }
  });

  // Prevención de eventos de arrastre para estilos
  ['dragenter','dragover'].forEach(evt => {
    dropArea.addEventListener(evt, e => {
      e.preventDefault();
      dropArea.classList.add('arrastrando');
    });
  });
  ['dragleave','drop'].forEach(evt => {
    dropArea.addEventListener(evt, e => {
      e.preventDefault();
      dropArea.classList.remove('arrastrando');
    });
  });

  // Botón quitar imagen
  btnQuitar?.addEventListener('click', () => {
    imgPreview.src = '';
    imgPreview.style.display = 'none';

    if (nombreArchivo) {
      nombreArchivo.style.display = 'none';
      nombreArchivo.textContent = 'Ningún archivo seleccionado';
    }

    icono.style.display = 'block';
    texto.style.display = 'block';
    inputImagen.value = '';
    inputQuitar.value = '1';

    // Limpiar mensaje de error y estilos
    const errorImagen = document.getElementById('error-imagen');
    errorImagen.innerHTML = '';
    inputImagen.classList.remove('input-error', 'input-success');
  });
}